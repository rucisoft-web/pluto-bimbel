<?php

namespace App\Services;

use App\Models\Classroom;
use App\Models\ClassroomMembership;
use App\Models\IncentiveRule;
use App\Models\TutoringAccessGrant;
use App\Models\TutoringInquiry;
use App\Models\TutoringOffer;
use App\Models\User;
use App\Models\UserNotification;
use App\Support\Audit;
use App\Support\DomainError;
use Illuminate\Support\Facades\DB;

/** Penawaran les 1:1/kelompok lintas sekolah dan kelas (§6.5). */
class TutoringService
{
    public function __construct(private BillingService $billing) {}

    public function saveOffer(User $teacher, array $d, ?TutoringOffer $offer = null): TutoringOffer
    {
        if ($offer && $offer->teacher_id !== $teacher->id) {
            throw new DomainError('FORBIDDEN', 'Bukan penawaran Anda.', 403);
        }
        $isPaid = (bool) ($d['is_paid'] ?? false);
        $data = [
            'teacher_id' => $teacher->id, 'title' => $d['title'], 'mode' => $d['mode'], 'subject_id' => $d['subject_id'],
            'description' => $d['description'] ?? null, 'target_topics' => $d['target_topics'] ?? null,
            'access_days' => $d['access_days'] ?? 30, 'capacity' => $d['mode'] === 'one_to_one' ? max(1, (int) ($d['capacity'] ?? 1)) : max(2, (int) ($d['capacity'] ?? 10)),
            'practice_quota' => $d['practice_quota'] ?? null, 'is_paid' => $isPaid, 'price_minor' => $isPaid ? (int) $d['price_minor'] : 0,
            'cancellation_policy' => $d['cancellation_policy'] ?? null,
            'revenue_share_rule_id' => $isPaid ? IncentiveRule::where('kind', 'tutoring_revenue_share')->where('is_current', true)->value('id') : null,
        ];
        if ($isPaid && $data['price_minor'] <= 0) {
            throw new DomainError('PRICE_REQUIRED', 'Les berbayar wajib memiliki harga.');
        }
        if ($teacher->hasRole('teacher') && ! $offer) {
            $max = BillingService::entitlement($teacher, 'teacher', 'max_offers');
            if ($max >= 0 && TutoringOffer::where('teacher_id', $teacher->id)->where('status', '!=', 'closed')->count() >= $max) {
                throw new DomainError('QUOTA_EXCEEDED', 'Kuota penawaran pada paket Anda sudah habis. Tingkatkan membership guru.');
            }
        }

        return DB::transaction(function () use ($offer, $data, $d, $teacher) {
            $offer ??= new TutoringOffer();
            $offer->fill($data)->save();
            $offer->grades()->sync($d['grade_ids'] ?? []);
            Audit::log('offer.saved', $offer, [], $teacher);

            return $offer->fresh('grades');
        });
    }

    public function publish(TutoringOffer $offer, User $teacher): void
    {
        if ($offer->teacher_id !== $teacher->id) {
            throw new DomainError('FORBIDDEN', 'Bukan penawaran Anda.', 403);
        }
        if ($offer->grades()->count() === 0) {
            throw new DomainError('GRADES_REQUIRED', 'Pilih tingkat kelas yang dilayani.');
        }
        $offer->update(['status' => 'published', 'published_at' => now()]);
        if ($offer->mode === 'group') {
            Classroom::firstOrCreate(['tutoring_offer_id' => $offer->id, 'classroom_type' => 'tutoring_group'], ['owner_teacher_id' => $teacher->id, 'subject_id' => $offer->subject_id, 'name' => $offer->title]);
        }
    }

    public function requestJoin(TutoringOffer $offer, User $student, User $requester, ?string $message = null): TutoringInquiry
    {
        if ($offer->status !== 'published') {
            throw new DomainError('OFFER_CLOSED', 'Penawaran tidak aktif.');
        }
        $gradeId = $student->studentProfile?->grade_id;
        if (! $offer->grades->pluck('id')->contains($gradeId)) {
            throw new DomainError('GRADE_NOT_SERVED', 'Tingkat kelas siswa tidak dilayani penawaran ini.');
        }
        if ($requester->id !== $student->id && ! AccountService::guardianCanSee($requester, $student->id)) {
            throw new DomainError('FORBIDDEN', 'Hanya siswa atau wali terhubung yang dapat mengajukan.', 403);
        }
        $inq = TutoringInquiry::firstOrCreate(['offer_id' => $offer->id, 'student_user_id' => $student->id, 'status' => 'pending'], ['requested_by' => $requester->id, 'message' => $message]);
        UserNotification::create(['user_id' => $offer->teacher_id, 'title' => 'Permintaan bergabung: '.$student->name, 'body' => $offer->title, 'url' => route('requests.index')]);

        return $inq;
    }

    /** Guru menerima permintaan. Les gratis langsung memberi akses; les berbayar menunggu pembayaran siswa/wali. */
    public function accept(TutoringInquiry $inq, User $teacher): ?ClassroomMembership
    {
        $offer = $inq->offer;
        if ($offer->teacher_id !== $teacher->id) {
            throw new DomainError('FORBIDDEN', 'Bukan penawaran Anda.', 403);
        }
        if ($offer->activeCount() >= $offer->capacity) {
            throw new DomainError('CAPACITY_FULL', 'Kapasitas les sudah penuh.');
        }
        $inq->update(['status' => 'accepted', 'decided_at' => now()]);
        if ($offer->is_paid) {
            UserNotification::create(['user_id' => $inq->student_user_id, 'title' => 'Permintaan diterima. Selesaikan pembayaran untuk '.$offer->title, 'url' => '/les/'.$offer->id]);

            return null;
        }
        $classroom = $this->billing->classroomFor($offer, $inq->student);
        $m = ClassroomMembership::updateOrCreate(['classroom_id' => $classroom->id, 'student_user_id' => $inq->student_user_id], ['status' => 'active', 'source' => 'join_request', 'joined_at' => now(), 'ended_at' => null]);
        TutoringAccessGrant::create(['offer_id' => $offer->id, 'student_user_id' => $inq->student_user_id, 'classroom_id' => $classroom->id, 'source' => 'free', 'starts_at' => now(), 'ends_at' => now()->addDays($offer->access_days)]);
        UserNotification::create(['user_id' => $inq->student_user_id, 'title' => 'Anda bergabung ke '.$offer->title, 'url' => route('student.tasks')]);
        Audit::log('offer.join_accepted', $inq, [], $teacher);

        return $m;
    }

    public function decline(TutoringInquiry $inq, User $teacher): void
    {
        if ($inq->offer->teacher_id !== $teacher->id) {
            throw new DomainError('FORBIDDEN', 'Bukan penawaran Anda.', 403);
        }
        $inq->update(['status' => 'declined', 'decided_at' => now()]);
    }

    /** Mengakhiri keanggotaan tanpa menghapus akun maupun riwayat belajar. */
    public function endMembership(ClassroomMembership $m, User $teacher): void
    {
        if ($m->classroom->owner_teacher_id !== $teacher->id) {
            throw new DomainError('FORBIDDEN', 'Bukan kelas Anda.', 403);
        }
        $paidActive = TutoringAccessGrant::where('classroom_id', $m->classroom_id)->where('student_user_id', $m->student_user_id)->where('source', 'order')->where('status', 'active')->where('ends_at', '>', now())->exists();
        if ($paidActive) {
            throw new DomainError('PAID_ACCESS_ACTIVE', 'Siswa masih memiliki akses berbayar; gunakan alur refund/pengalihan yang tercatat.');
        }
        $m->update(['status' => 'ended', 'ended_at' => now()]);
        Audit::log('membership.ended', $m, [], $teacher);
    }
}
