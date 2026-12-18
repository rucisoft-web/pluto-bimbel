<?php

namespace App\Services;

use App\Models\Classroom;
use App\Models\ClassroomMembership;
use App\Models\EarningLedgerEntry;
use App\Models\IncentiveRule;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentEvent;
use App\Models\PayoutDestination;
use App\Models\PayoutEvent;
use App\Models\PayoutItem;
use App\Models\PayoutRequest;
use App\Models\PlanVersion;
use App\Models\ReferralAttribution;
use App\Models\Refund;
use App\Models\Subscription;
use App\Models\TeacherEarning;
use App\Models\TutoringAccessGrant;
use App\Models\TutoringOffer;
use App\Models\User;
use App\Models\UserNotification;
use App\Services\Payments\PaymentProvider;
use App\Support\Audit;
use App\Support\DomainError;
use App\Support\Money;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Membership, order, webhook, refund, komisi ajakan, bagi hasil les, ledger dan pencairan (§4.2).
 * Status hak akses hanya berubah dari webhook terverifikasi, bukan dari halaman kembali pembayaran.
 */
class BillingService
{
    public function __construct(private PaymentProvider $provider) {}

    public function provider(): PaymentProvider
    {
        return $this->provider;
    }

    private function newOrder(User $buyer, User $beneficiary, int $total, string $idemKey, bool $isTest): Order
    {
        $order = Order::create([
            'number' => 'PB'.now()->format('ymd').Str::upper(Str::random(6)), 'buyer_user_id' => $buyer->id, 'beneficiary_user_id' => $beneficiary->id,
            'status' => 'pending_payment', 'total_minor' => $total, 'provider' => $this->provider->code(), 'is_test' => $isTest, 'idempotency_key' => $idemKey,
        ]);
        $charge = $this->provider->createCharge($order);
        $order->update(['provider_ref' => $charge['provider_ref']]);

        return $order;
    }

    public function membershipOrder(User $buyer, User $beneficiary, PlanVersion $pv, ?string $idemKey = null, bool $isTest = false): Order
    {
        $plan = $pv->plan;
        if ($plan->is_free || $pv->price_minor <= 0) {
            throw new DomainError('FREE_PLAN', 'Paket dasar tidak memerlukan pembayaran.');
        }
        if ($buyer->id !== $beneficiary->id && ! AccountService::guardianCanSee($buyer, $beneficiary->id)) {
            throw new DomainError('FORBIDDEN', 'Wali hanya dapat membayar untuk anak yang hubungannya sudah aktif.', 403);
        }
        if (! $beneficiary->hasRole($plan->role)) {
            throw new DomainError('ROLE_MISMATCH', 'Paket ini untuk peran lain.');
        }
        $idemKey ??= 'mem-'.$beneficiary->id.'-'.$pv->id.'-'.now()->format('YmdH');
        if ($existing = Order::where('idempotency_key', $idemKey)->first()) {
            return $existing; // pembelian ganda dengan kunci yang sama tidak membuat order baru
        }
        $pending = Order::where('beneficiary_user_id', $beneficiary->id)->where('status', 'pending_payment')
            ->whereHas('items', fn ($q) => $q->where('plan_version_id', $pv->id))->first();
        if ($pending) {
            return $pending;
        }

        return DB::transaction(function () use ($buyer, $beneficiary, $pv, $idemKey, $isTest) {
            $order = $this->newOrder($buyer, $beneficiary, $pv->price_minor, $idemKey, $isTest);
            $isRenewal = Subscription::where('user_id', $beneficiary->id)->whereIn('status', ['active', 'expired'])->whereHas('planVersion.plan', fn ($q) => $q->where('role', $pv->plan->role)->where('is_free', false))->exists();
            $attr = $pv->plan->role === 'student' ? ReferralAttribution::where('student_user_id', $beneficiary->id)->first() : null;
            $item = OrderItem::create([
                'order_id' => $order->id, 'item_type' => 'membership', 'plan_version_id' => $pv->id, 'description' => 'Membership '.$pv->plan->name,
                'amount_minor' => $pv->price_minor, 'is_renewal' => $isRenewal, 'referral_attribution_id' => $attr?->id, // atribusi dikunci pada transaksi
            ]);
            Subscription::create(['user_id' => $beneficiary->id, 'buyer_user_id' => $buyer->id, 'plan_version_id' => $pv->id, 'order_item_id' => $item->id, 'status' => 'pending_payment']);
            Audit::log('order.created', $order, ['type' => 'membership'], $buyer);

            return $order;
        });
    }

    public function tutoringOrder(User $buyer, User $student, TutoringOffer $offer, ?string $idemKey = null, bool $isTest = false): Order
    {
        if (! $offer->is_paid || $offer->status !== 'published') {
            throw new DomainError('OFFER_NOT_PURCHASABLE', 'Penawaran tidak dijual.');
        }
        if ($buyer->id !== $student->id && ! AccountService::guardianCanSee($buyer, $student->id)) {
            throw new DomainError('FORBIDDEN', 'Wali hanya dapat membayar untuk anak yang terhubung.', 403);
        }
        if ($offer->activeCount() >= $offer->capacity) {
            throw new DomainError('CAPACITY_FULL', 'Kapasitas les sudah penuh.');
        }
        if (TutoringAccessGrant::where('offer_id', $offer->id)->where('student_user_id', $student->id)->where('status', 'active')->where('ends_at', '>', now())->exists()) {
            throw new DomainError('ALREADY_HAS_ACCESS', 'Siswa masih memiliki akses les ini.');
        }
        $idemKey ??= 'les-'.$student->id.'-'.$offer->id.'-'.now()->format('YmdH');
        if ($existing = Order::where('idempotency_key', $idemKey)->first()) {
            return $existing;
        }

        return DB::transaction(function () use ($buyer, $student, $offer, $idemKey, $isTest) {
            $order = $this->newOrder($buyer, $student, $offer->price_minor, $idemKey, $isTest);
            OrderItem::create(['order_id' => $order->id, 'item_type' => 'tutoring_access', 'tutoring_offer_id' => $offer->id, 'description' => 'Akses les: '.$offer->title,
                'amount_minor' => $offer->price_minor, 'teacher_id' => $offer->teacher_id]);
            Audit::log('order.created', $order, ['type' => 'tutoring'], $buyer);

            return $order;
        });
    }

    /** Webhook: verifikasi tanda tangan, ID event unik, idempoten. */
    public function handleWebhook(Request $request): array
    {
        $payload = json_decode($request->getContent(), true) ?: [];
        $valid = $this->provider->verifyWebhook($request);
        $evt = $this->provider->parseWebhook($payload);
        if (! $valid) {
            return ['status' => 401, 'outcome' => 'invalid_signature'];
        }
        if (! $evt['event_id']) {
            return ['status' => 422, 'outcome' => 'missing_event_id'];
        }
        if (PaymentEvent::where('payment_provider', $this->provider->code())->where('provider_event_id', $evt['event_id'])->exists()) {
            return ['status' => 200, 'outcome' => 'duplicate']; // pengulangan webhook tidak menggandakan akses
        }

        return DB::transaction(function () use ($evt, $payload) {
            $order = Order::where('number', $evt['order_number'])->lockForUpdate()->first();
            $event = PaymentEvent::create(['payment_provider' => $this->provider->code(), 'provider_event_id' => $evt['event_id'], 'type' => $evt['type'], 'order_id' => $order?->id, 'payload' => $payload, 'signature_valid' => true]);
            if (! $order) {
                $event->update(['outcome' => 'order_not_found', 'processed_at' => now()]);

                return ['status' => 404, 'outcome' => 'order_not_found'];
            }
            if ($evt['amount'] !== (int) $order->total_minor) {
                $event->update(['outcome' => 'amount_mismatch', 'processed_at' => now()]);

                return ['status' => 422, 'outcome' => 'amount_mismatch'];
            }
            $outcome = match ($evt['type']) {
                'payment.paid' => $this->markPaid($order),
                'payment.failed' => $this->markFailed($order),
                default => 'ignored',
            };
            $event->update(['outcome' => $outcome, 'processed_at' => now()]);

            return ['status' => 200, 'outcome' => $outcome];
        });
    }

    public function markFailed(Order $order): string
    {
        if ($order->status !== 'pending_payment') {
            return 'ignored';
        }
        $order->update(['status' => 'failed']);
        Subscription::whereIn('order_item_id', $order->items()->pluck('id'))->update(['status' => 'cancelled', 'cancelled_at' => now()]);

        return 'failed';
    }

    public function markPaid(Order $order, ?Carbon $at = null): string
    {
        if ($order->status !== 'pending_payment') {
            return 'already_processed';
        }
        $at ??= now();
        $order->update(['status' => 'paid', 'paid_at' => $at]);
        foreach ($order->items as $item) {
            if ($item->item_type === 'membership') {
                $this->activateSubscription($item, $at);
                $this->accrueReferral($item, $order, $at);
            } else {
                $this->grantTutoring($item, $order, $at);
                $this->accrueRevenueShare($item, $order, $at);
            }
        }
        Audit::log('order.paid', $order, ['amount' => $order->total_minor], null);

        return 'paid';
    }

    private function activateSubscription(OrderItem $item, Carbon $at): void
    {
        $sub = Subscription::where('order_item_id', $item->id)->first();
        $pv = $item->planVersion;
        $current = Subscription::where('user_id', $sub->user_id)->where('status', 'active')->where('id', '!=', $sub->id)
            ->whereHas('planVersion.plan', fn ($q) => $q->where('role', $pv->plan->role)->where('is_free', false))->where('ends_at', '>', $at)->latest('ends_at')->first();
        $start = $current ? $current->ends_at->copy() : $at->copy(); // perpanjangan dimulai setelah masa aktif berjalan
        $sub->update(['status' => 'active', 'starts_at' => $start, 'ends_at' => $start->copy()->addDays($pv->duration_days)]);
    }

    private function grantTutoring(OrderItem $item, Order $order, Carbon $at): void
    {
        $offer = $item->offer;
        $classroom = $this->classroomFor($offer, $order->beneficiary);
        ClassroomMembership::updateOrCreate(['classroom_id' => $classroom->id, 'student_user_id' => $order->beneficiary_user_id], ['status' => 'active', 'source' => 'purchase', 'joined_at' => $at, 'ended_at' => null]);
        TutoringAccessGrant::create(['offer_id' => $offer->id, 'student_user_id' => $order->beneficiary_user_id, 'classroom_id' => $classroom->id, 'order_item_id' => $item->id, 'source' => 'order', 'starts_at' => $at, 'ends_at' => $at->copy()->addDays($offer->access_days)]);
        UserNotification::create(['user_id' => $offer->teacher_id, 'title' => $order->beneficiary->name.' membeli akses '.$offer->title, 'url' => route('classes.show', $classroom)]);
    }

    /** Les kelompok memakai satu ruang; les 1:1 membuat ruang privat per siswa. */
    public function classroomFor(TutoringOffer $offer, User $student): Classroom
    {
        if ($offer->mode === 'group') {
            return Classroom::firstOrCreate(['tutoring_offer_id' => $offer->id, 'classroom_type' => 'tutoring_group'], ['owner_teacher_id' => $offer->teacher_id, 'subject_id' => $offer->subject_id, 'name' => $offer->title]);
        }
        $existing = Classroom::where('tutoring_offer_id', $offer->id)->whereHas('memberships', fn ($q) => $q->where('student_user_id', $student->id))->first();

        return $existing ?? Classroom::create(['tutoring_offer_id' => $offer->id, 'classroom_type' => 'tutoring_one_to_one', 'owner_teacher_id' => $offer->teacher_id, 'subject_id' => $offer->subject_id, 'name' => $offer->title.' · '.$student->firstName()]);
    }

    /** Komisi ajakan: hanya dari pembayaran membership siswa yang sah; tidak dari pendaftaran saja. */
    private function accrueReferral(OrderItem $item, Order $order, Carbon $at): void
    {
        $attr = $item->attribution;
        if (! $attr || $order->is_test || $order->buyer_user_id === $attr->teacher_id || $order->beneficiary_user_id === $attr->teacher_id) {
            return;
        }
        $rule = $attr->rule; // versi aturan dikunci saat atribusi
        if (($rule->applies_to === 'first' && $item->is_renewal) || ($rule->applies_to === 'renewal' && ! $item->is_renewal)) {
            return;
        }
        $amount = $rule->calc === 'percent' ? Money::bp($item->amount_minor, $rule->value) : min($rule->value, $item->amount_minor);
        $this->accrue($attr->teacher_id, $item, 'referral_commission', $rule, $item->amount_minor, 0, $amount, $at);
    }

    /** Bagi hasil les berbayar: porsi guru dan platform dicatat terpisah menurut aturan saat transaksi. */
    private function accrueRevenueShare(OrderItem $item, Order $order, Carbon $at): void
    {
        if ($order->is_test || ! $item->teacher_id) {
            return;
        }
        $rule = $item->offer->rule ?? IncentiveRule::where('kind', 'tutoring_revenue_share')->where('is_current', true)->first();
        $teacher = Money::bp($item->amount_minor, $rule->value);
        $this->accrue($item->teacher_id, $item, 'tutoring_revenue_share', $rule, $item->amount_minor, $item->amount_minor - $teacher, $teacher, $at);
    }

    private function accrue(string $teacherId, OrderItem $item, string $type, IncentiveRule $rule, int $basis, int $platform, int $amount, Carbon $at): void
    {
        if ($amount <= 0 || TeacherEarning::where('order_item_id', $item->id)->where('earning_type', $type)->where('teacher_id', $teacherId)->exists()) {
            return;
        }
        $e = TeacherEarning::create(['teacher_id' => $teacherId, 'order_item_id' => $item->id, 'earning_type' => $type, 'rule_id' => $rule->id,
            'basis_minor' => $basis, 'platform_minor' => $platform, 'amount_minor' => $amount, 'status' => 'pending', 'available_at' => $at->copy()->addDays($rule->hold_days)]);
        $this->ledger($teacherId, 'accrual', 'pending', $amount, ($type === 'referral_commission' ? 'Komisi ajakan · ' : 'Bagi hasil les · ').$item->description, $e->id, null, null, $at);
    }

    public function ledger(string $teacherId, string $type, string $bucket, int $amount, string $memo, ?string $earningId = null, ?string $payoutId = null, ?string $actorId = null, ?Carbon $at = null): void
    {
        EarningLedgerEntry::create(['teacher_id' => $teacherId, 'earning_id' => $earningId, 'payout_request_id' => $payoutId, 'entry_type' => $type, 'bucket' => $bucket, 'amount_minor' => $amount, 'memo' => $memo, 'actor_id' => $actorId, 'created_at' => $at ?? now()]);
    }

    /** Memindahkan pendapatan yang melewati masa penyesuaian dari pending ke available. */
    public function releaseDueEarnings(?Carbon $now = null): int
    {
        $now ??= now();
        $count = 0;
        foreach (TeacherEarning::where('status', 'pending')->where('available_at', '<=', $now)->get() as $e) {
            DB::transaction(function () use ($e) {
                $e->update(['status' => 'available']);
                // Hanya sisa di bucket pending (refund parsial sudah dibalik dari pending).
                $left = (int) EarningLedgerEntry::where('earning_id', $e->id)->where('bucket', 'pending')->sum('amount_minor');
                if ($left > 0) {
                    $this->ledger($e->teacher_id, 'release', 'pending', -$left, 'Lewat masa penyesuaian', $e->id, null, null, $e->available_at);
                    $this->ledger($e->teacher_id, 'release', 'available', $left, 'Lewat masa penyesuaian', $e->id, null, null, $e->available_at);
                }
            });
            $count++;
        }

        return $count;
    }

    public static function balances(string $teacherId): array
    {
        $b = EarningLedgerEntry::where('teacher_id', $teacherId)->groupBy('bucket')->selectRaw('bucket, SUM(amount_minor) as total')->pluck('total', 'bucket');

        return ['pending' => (int) ($b['pending'] ?? 0), 'available' => (int) ($b['available'] ?? 0), 'processing' => (int) ($b['processing'] ?? 0), 'paid' => (int) ($b['paid'] ?? 0), 'reversed' => (int) ($b['reversed'] ?? 0)];
    }

    /** Refund: entri pembalik, tidak mengubah transaksi historis. */
    public function refund(OrderItem $item, int $amount, string $reason, User $actor, ?Carbon $at = null): Refund
    {
        $at ??= now();
        $order = $item->order;
        if (! in_array($order->status, ['paid', 'partially_refunded'])) {
            throw new DomainError('NOT_REFUNDABLE', 'Hanya order yang sudah dibayar yang dapat direfund.');
        }
        $already = Refund::where('order_item_id', $item->id)->where('status', 'processed')->sum('amount_minor');
        if ($amount <= 0 || $amount + $already > $item->amount_minor) {
            throw new DomainError('INVALID_AMOUNT', 'Nominal refund melebihi nilai item.');
        }

        return DB::transaction(function () use ($item, $order, $amount, $reason, $actor, $at, $already) {
            $refund = Refund::create(['order_id' => $order->id, 'order_item_id' => $item->id, 'amount_minor' => $amount, 'reason' => $reason, 'status' => 'processed',
                'requested_by' => $actor->id, 'approved_by' => $actor->id, 'provider_ref' => 'SIMREF-'.Str::upper(Str::random(8)), 'processed_at' => $at]);
            $full = $amount + $already >= $item->amount_minor;
            $totalRefunded = Refund::where('order_id', $order->id)->where('status', 'processed')->sum('amount_minor');
            $order->update(['status' => $totalRefunded >= $order->total_minor ? 'refunded' : 'partially_refunded']);
            foreach ($item->earnings as $e) {
                $this->reverseEarning($e, $full ? $e->amount_minor : intdiv($e->amount_minor * $amount, $item->amount_minor), 'Refund '.$order->number, $actor, $at);
            }
            if ($full) {
                Subscription::where('order_item_id', $item->id)->update(['status' => 'refunded', 'cancelled_at' => $at]);
                TutoringAccessGrant::where('order_item_id', $item->id)->update(['status' => 'refunded', 'ends_at' => $at]);
            }
            Audit::log('order.refunded', $order, ['item' => $item->id, 'amount' => $amount, 'reason' => $reason], $actor);

            return $refund;
        });
    }

    private function reverseEarning(TeacherEarning $e, int $amount, string $memo, User $actor, Carbon $at): void
    {
        if ($amount <= 0 || $e->status === 'reversed') {
            return;
        }
        // Pending dibalik dari pending; selain itu dibalik dari available (dapat negatif dan dipotong dari pendapatan berikutnya).
        $from = $e->status === 'pending' ? 'pending' : 'available';
        $this->ledger($e->teacher_id, 'reversal', $from, -$amount, $memo, $e->id, null, $actor->id, $at);
        $this->ledger($e->teacher_id, 'reversal', 'reversed', $amount, $memo, $e->id, null, $actor->id, $at);
        if ($amount >= $e->amount_minor) {
            $e->update(['status' => 'reversed']);
        }
    }

    public function requestPayout(User $teacher, int $amount, string $idemKey): PayoutRequest
    {
        if ($existing = PayoutRequest::where('idempotency_key', $idemKey)->first()) {
            return $existing;
        }
        $dest = PayoutDestination::where('teacher_id', $teacher->id)->whereNotNull('verified_at')->latest()->first();
        if (! $dest) {
            throw new DomainError('DESTINATION_UNVERIFIED', 'Rekening tujuan belum terverifikasi.');
        }
        $min = (int) config('bimbel.payout_min_minor');
        if ($amount < $min) {
            throw new DomainError('BELOW_MINIMUM', 'Minimal pencairan '.Money::idr($min).'.');
        }

        return DB::transaction(function () use ($teacher, $amount, $idemKey, $dest) {
            DB::table('users')->where('id', $teacher->id)->lockForUpdate()->first();
            $available = self::balances($teacher->id)['available'];
            if ($amount > $available) {
                throw new DomainError('INSUFFICIENT_BALANCE', 'Jumlah melebihi saldo tersedia ('.Money::idr($available).').');
            }
            $p = PayoutRequest::create(['teacher_id' => $teacher->id, 'destination_id' => $dest->id, 'amount_minor' => $amount, 'idempotency_key' => $idemKey, 'status' => 'requested']);
            $this->ledger($teacher->id, 'payout_hold', 'available', -$amount, 'Pengajuan pencairan', null, $p->id, $teacher->id);
            $this->ledger($teacher->id, 'payout_hold', 'processing', $amount, 'Pengajuan pencairan', null, $p->id, $teacher->id);
            PayoutEvent::create(['payout_request_id' => $p->id, 'type' => 'requested', 'actor_id' => $teacher->id, 'created_at' => now()]);
            Audit::log('payout.requested', $p, ['amount' => $amount], $teacher);

            return $p;
        });
    }

    public function approvePayout(PayoutRequest $p, User $finance): void
    {
        $this->assertFinance($p, $finance);
        if ($p->status !== 'requested') {
            throw new DomainError('INVALID_STATUS', 'Status pencairan tidak dapat disetujui.');
        }
        $p->update(['status' => 'approved', 'approved_by' => $finance->id, 'approved_at' => now()]);
        PayoutEvent::create(['payout_request_id' => $p->id, 'type' => 'approved', 'actor_id' => $finance->id, 'created_at' => now()]);
    }

    public function markPayoutPaid(PayoutRequest $p, User $finance, string $proof, ?Carbon $at = null): void
    {
        $this->assertFinance($p, $finance);
        if ($p->status !== 'approved') {
            throw new DomainError('INVALID_STATUS', 'Pencairan harus disetujui terlebih dahulu.');
        }
        $at ??= now();
        DB::transaction(function () use ($p, $finance, $proof, $at) {
            $p->update(['status' => 'paid', 'paid_at' => $at, 'proof_ref' => $proof]);
            $this->ledger($p->teacher_id, 'payout_paid', 'processing', -$p->amount_minor, 'Pencairan dibayar · '.$proof, null, $p->id, $finance->id, $at);
            $this->ledger($p->teacher_id, 'payout_paid', 'paid', $p->amount_minor, 'Pencairan dibayar · '.$proof, null, $p->id, $finance->id, $at);
            $remaining = $p->amount_minor;
            foreach (TeacherEarning::where('teacher_id', $p->teacher_id)->where('status', 'available')->orderBy('available_at')->get() as $e) {
                if ($remaining <= 0) {
                    break;
                }
                $left = $e->amount_minor - PayoutItem::where('earning_id', $e->id)->sum('amount_minor');
                $take = min($left, $remaining);
                if ($take > 0) {
                    PayoutItem::create(['payout_request_id' => $p->id, 'earning_id' => $e->id, 'amount_minor' => $take]);
                    $remaining -= $take;
                    if ($take === $left) {
                        $e->update(['status' => 'paid']);
                    }
                }
            }
            PayoutEvent::create(['payout_request_id' => $p->id, 'type' => 'paid', 'actor_id' => $finance->id, 'note' => $proof, 'created_at' => $at]);
            Audit::log('payout.paid', $p, ['proof' => $proof], $finance);
        });
    }

    public function rejectPayout(PayoutRequest $p, User $finance, string $note): void
    {
        $this->assertFinance($p, $finance);
        if (! in_array($p->status, ['requested', 'approved'])) {
            throw new DomainError('INVALID_STATUS', 'Pencairan tidak dapat ditolak.');
        }
        DB::transaction(function () use ($p, $finance, $note) {
            $p->update(['status' => 'rejected', 'note' => $note]);
            $this->ledger($p->teacher_id, 'payout_release', 'processing', -$p->amount_minor, 'Pencairan ditolak', null, $p->id, $finance->id);
            $this->ledger($p->teacher_id, 'payout_release', 'available', $p->amount_minor, 'Pencairan ditolak', null, $p->id, $finance->id);
            PayoutEvent::create(['payout_request_id' => $p->id, 'type' => 'rejected', 'actor_id' => $finance->id, 'note' => $note, 'created_at' => now()]);
        });
    }

    private function assertFinance(PayoutRequest $p, User $finance): void
    {
        if (! $finance->hasRole('finance') || $finance->id === $p->teacher_id) {
            throw new DomainError('FORBIDDEN', 'Persetujuan pencairan oleh petugas keuangan selain penerima.', 403);
        }
    }

    /** Menandai langganan yang habis masa berlakunya; hasil belajar tidak dihapus. */
    public function expireSubscriptions(): int
    {
        TutoringAccessGrant::where('status', 'active')->whereNotNull('ends_at')->where('ends_at', '<', now())->update(['status' => 'expired']);

        return Subscription::where('status', 'active')->whereNotNull('ends_at')->where('ends_at', '<', now())->update(['status' => 'expired']);
    }

    /** Hak akses fitur menurut paket aktif; tanpa paket berbayar memakai paket dasar. */
    public static function entitlement(User $user, string $role, string $key): int
    {
        $sub = $user->activeSubscription($role);
        $pv = $sub?->planVersion ?? \App\Models\MembershipPlan::where('role', $role)->where('is_free', true)->first()?->current;
        if (! $pv) {
            return 0;
        }

        return (int) ($pv->entitlements()->where('key', $key)->value('value') ?? 0);
    }
}
