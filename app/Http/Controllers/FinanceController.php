<?php

namespace App\Http\Controllers;

use App\Models\EarningLedgerEntry;
use App\Models\MembershipPlan;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentEvent;
use App\Models\PayoutRequest;
use App\Models\PlanVersion;
use App\Models\Refund;
use App\Models\TeacherEarning;
use App\Models\TutoringOffer;
use App\Models\User;
use App\Services\AccountService;
use App\Services\BillingService;
use App\Services\Payments\SimulatedProvider;
use App\Support\DomainError;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FinanceController extends Controller
{
    public function __construct(private BillingService $billing) {}

    // ───── Guru ─────
    public function earnings(Request $request)
    {
        $u = $request->user();

        return view('finance.earnings', [
            'bal' => BillingService::balances($u->id),
            'earnings' => TeacherEarning::where('teacher_id', $u->id)->with('item.order.beneficiary')->latest()->paginate(15),
            'ledger' => EarningLedgerEntry::where('teacher_id', $u->id)->latest()->limit(15)->get(),
            'payouts' => PayoutRequest::where('teacher_id', $u->id)->latest()->get(),
            'referral' => \App\Models\ReferralCode::where('teacher_id', $u->id)->first(),
            'min' => config('bimbel.payout_min_minor'),
        ]);
    }

    public function requestPayout(Request $request)
    {
        $d = $request->validate(['amount' => 'required|integer|min:'.config('bimbel.payout_min_minor'), 'idem' => 'required|string|max:100']);
        $this->billing->requestPayout($request->user(), $d['amount'], 'payout-'.$request->user()->id.'-'.$d['idem']);

        return back()->with('ok', 'Pengajuan pencairan dikirim ke tim keuangan.');
    }

    // ───── Membership & pembayaran ─────
    public function membership(Request $request)
    {
        $u = $request->user();
        $role = session('role');
        $forRole = in_array($role, ['teacher', 'guardian']) ? ($role === 'guardian' ? 'student' : 'teacher') : 'student';
        $plans = MembershipPlan::where('role', $forRole)->where('is_active', true)->with('current.entitlements')->get();
        $children = $role === 'guardian' ? AccountService::activeChildren($u) : collect();
        $subs = \App\Models\Subscription::whereIn('user_id', $children->pluck('id')->push($u->id))->where('status', 'active')->where('ends_at', '>', now())->with('planVersion.plan', 'user')->get();
        $orders = Order::where('buyer_user_id', $u->id)->with('items')->latest()->limit(10)->get();

        return view('finance.membership', compact('plans', 'children', 'subs', 'orders', 'role'));
    }

    public function buy(Request $request, PlanVersion $planVersion)
    {
        $u = $request->user();
        $beneficiary = $request->filled('child_id') ? User::findOrFail($request->input('child_id')) : $u;
        $order = $this->billing->membershipOrder($u, $beneficiary, $planVersion, 'mem-'.$u->id.'-'.$planVersion->id.'-'.$request->input('nonce', Str::random(8)));

        return redirect()->route('pay.show', $order);
    }

    public function buyTutoring(Request $request, TutoringOffer $offer)
    {
        $u = $request->user();
        $student = $request->filled('child_id') ? User::findOrFail($request->input('child_id')) : $u;
        $order = $this->billing->tutoringOrder($u, $student, $offer, 'les-'.$u->id.'-'.$offer->id.'-'.$request->input('nonce', Str::random(8)));

        return redirect()->route('pay.show', $order);
    }

    public function pay(Request $request, Order $order)
    {
        abort_unless($order->buyer_user_id === $request->user()->id, 403);

        return view('finance.pay', ['order' => $order->load('items', 'beneficiary')]);
    }

    /** Halaman bayar simulasi: mengirim webhook bertanda tangan ke endpoint yang sama dengan penyedia sungguhan. */
    public function paySimulate(Request $request, Order $order)
    {
        abort_unless($order->buyer_user_id === $request->user()->id, 403);
        if ($order->status !== 'pending_payment') {
            throw new DomainError('ORDER_CLOSED', 'Order ini sudah diproses.');
        }
        $type = $request->input('result') === 'gagal' ? 'payment.failed' : 'payment.paid';
        [$body, $headers] = SimulatedProvider::buildWebhook('sim-'.Str::ulid(), $type, $order);
        $server = collect($headers)->mapWithKeys(fn ($v, $k) => ['HTTP_'.strtoupper(str_replace('-', '_', $k)) => $v])->all();
        $r = $this->billing->handleWebhook(Request::create('/api/v1/payments/webhook', 'POST', [], [], [], $server + ['CONTENT_TYPE' => 'application/json'], $body));
        $order->refresh();

        return $order->status === 'paid'
            ? redirect()->route('membership.index')->with('ok', 'Pembayaran '.$order->number.' berhasil. Akses sudah aktif.')
            : redirect()->route('pay.show', $order)->with('err', 'Pembayaran gagal ('.$r['outcome'].'). Silakan coba lagi.');
    }

    // ───── Petugas keuangan ─────
    public function orders(Request $request)
    {
        $f = $request->only(['status', 'q']);
        $orders = Order::with('items', 'buyer', 'beneficiary')->when($f['status'] ?? null, fn ($q, $x) => $q->where('status', $x))
            ->when($f['q'] ?? null, fn ($q, $x) => $q->where('number', 'like', "%$x%"))->latest()->paginate(25)->withQueryString();
        $events = PaymentEvent::latest()->limit(8)->get();
        $sum = Order::whereIn('status', ['paid', 'partially_refunded', 'refunded'])->where('is_test', false)->selectRaw('COUNT(*) n, SUM(total_minor) t')->first();

        return view('finance.orders', compact('orders', 'events', 'f', 'sum'));
    }

    public function payouts()
    {
        $list = PayoutRequest::with('teacher', 'destination')->orderByRaw("FIELD(status,'requested','approved','paid','rejected')")->latest()->paginate(25);

        return view('finance.payouts', compact('list'));
    }

    public function payoutAction(Request $request, PayoutRequest $payout, string $action)
    {
        $u = $request->user();
        match ($action) {
            'setujui' => $this->billing->approvePayout($payout, $u),
            'bayar' => $this->billing->markPayoutPaid($payout, $u, $request->validate(['proof' => 'required|string|max:120'])['proof']),
            'tolak' => $this->billing->rejectPayout($payout, $u, $request->validate(['note' => 'required|string|max:300'])['note']),
        };

        return back()->with('ok', 'Pencairan diperbarui.');
    }

    public function refunds()
    {
        $refunds = Refund::with('order.buyer', 'item')->latest()->paginate(20);
        $refundable = OrderItem::whereHas('order', fn ($q) => $q->whereIn('status', ['paid', 'partially_refunded']))->with('order.buyer')->latest()->limit(15)->get();

        return view('finance.refunds', compact('refunds', 'refundable'));
    }

    public function refund(Request $request, OrderItem $item)
    {
        $d = $request->validate(['amount' => 'required|integer|min:1', 'reason' => 'required|string|max:300']);
        $this->billing->refund($item, $d['amount'], $d['reason'], $request->user());

        return back()->with('ok', 'Refund diproses; entri pembalik dicatat di buku besar guru.');
    }
}
