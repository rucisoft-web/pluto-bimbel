<?php

namespace App\Services;

use App\Models\Assignment;
use App\Models\Attempt;
use App\Models\AttemptAnswer;
use App\Models\Classroom;
use App\Models\ClassroomMembership;
use App\Models\EarningLedgerEntry;
use App\Models\GuardianLink;
use App\Models\ImportBatch;
use App\Models\Order;
use App\Models\PaymentEvent;
use App\Models\PayoutRequest;
use App\Models\Question;
use App\Models\QuestionFlag;
use App\Models\QuestionReview;
use App\Models\Recommendation;
use App\Models\Refund;
use App\Models\SourceRightsReview;
use App\Models\StudySession;
use App\Models\Subject;
use App\Models\Subscription;
use App\Models\TeacherEarning;
use App\Models\TopicMastery;
use App\Models\TutoringInquiry;
use App\Models\TutoringOffer;
use App\Models\User;
use App\Support\Chart;
use App\Support\Money;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/** Statistik dan grafik dashboard untuk setiap peran. */
class DashboardStats
{
    private static function weeks(int $n = 12): Collection
    {
        $start = now()->startOfWeek()->subWeeks($n - 1);

        return collect(range(0, $n - 1))->map(fn ($i) => $start->copy()->addWeeks($i));
    }

    private static function months(int $n = 6): Collection
    {
        $start = now()->startOfMonth()->subMonths($n - 1);

        return collect(range(0, $n - 1))->map(fn ($i) => $start->copy()->addMonths($i));
    }

    private static function wLabel(Carbon $d): string
    {
        return $d->copy()->timezone('Asia/Jakarta')->translatedFormat('d M');
    }

    private static function mLabel(Carbon $d): string
    {
        return $d->translatedFormat('M Y');
    }

    private static function bucketWeek(Collection $rows, string $dateField, ?callable $value = null, int $n = 12): array
    {
        $weeks = self::weeks($n);
        $out = array_fill(0, $n, 0);
        foreach ($rows as $r) {
            $d = Carbon::parse($r->{$dateField});
            $i = (int) floor($weeks[0]->diffInDays($d) / 7);
            if ($d >= $weeks[0] && $i >= 0 && $i < $n) {
                $out[$i] += $value ? $value($r) : 1;
            }
        }

        return $out;
    }

    private static function bucketMonth(Collection $rows, string $dateField, ?callable $value = null, int $n = 6): array
    {
        $months = self::months($n);
        $out = array_fill(0, $n, 0);
        foreach ($rows as $r) {
            $d = Carbon::parse($r->{$dateField});
            foreach ($months as $i => $m) {
                if ($d >= $m && $d < $m->copy()->addMonth()) {
                    $out[$i] += $value ? $value($r) : 1;
                }
            }
        }

        return $out;
    }

    // ───────────────────────── Admin platform ─────────────────────────
    public static function platformAdmin(): array
    {
        $roles = DB::table('user_roles')->join('roles', 'roles.id', '=', 'user_roles.role_id')->selectRaw('roles.code, COUNT(DISTINCT user_id) n')->groupBy('roles.code')->pluck('n', 'code');
        $regs = DB::table('users')->join('user_roles', 'user_roles.user_id', '=', 'users.id')->join('roles', 'roles.id', '=', 'user_roles.role_id')
            ->where('users.created_at', '>=', now()->subWeeks(12))->select('users.created_at', 'roles.code')->get();
        $paid = Order::whereIn('status', ['paid', 'refunded', 'partially_refunded'])->where('is_test', false)->where('paid_at', '>=', now()->subMonths(6)->startOfMonth())->with('items')->get();
        $refunds = Refund::where('status', 'processed')->where('processed_at', '>=', now()->subMonths(6)->startOfMonth())->get();
        $memRev = self::bucketMonth($paid, 'paid_at', fn ($o) => $o->items->where('item_type', 'membership')->sum('amount_minor'));
        $lesRev = self::bucketMonth($paid, 'paid_at', fn ($o) => $o->items->where('item_type', 'tutoring_access')->sum('amount_minor'));
        $subs = Subscription::where('status', 'active')->where('ends_at', '>', now())->join('plan_versions as pv', 'pv.id', '=', 'subscriptions.plan_version_id')
            ->join('membership_plans as p', 'p.id', '=', 'pv.plan_id')->selectRaw('p.name, COUNT(*) n')->groupBy('p.name')->pluck('n', 'name');
        $bank = Question::join('subjects as s', 's.id', '=', 'questions.subject_id')->selectRaw("s.name, SUM(status IN ('draft','rejected')) d, SUM(status='in_review') r, SUM(status IN ('approved','published')) a")->groupBy('s.name')->orderByDesc(DB::raw('COUNT(*)'))->limit(10)->get();
        $activeLearners = Attempt::where('started_at', '>=', now()->subDays(30))->distinct('user_id')->count('user_id');
        $attemptsWeek = self::bucketWeek(Attempt::where('started_at', '>=', now()->subWeeks(12))->get(['started_at']), 'started_at');
        $cov = CoverageReport::summary(CoverageReport::rows());
        $roleOrder = ['student' => Chart::C['blue'], 'teacher' => Chart::C['gold'], 'guardian' => Chart::C['teal']];

        return [
            'kpis' => [
                ['label' => 'Pengguna terdaftar', 'value' => number_format(User::count(), 0, ',', '.'), 'sub' => ($roles['student'] ?? 0).' siswa · '.($roles['teacher'] ?? 0).' guru · '.($roles['guardian'] ?? 0).' wali', 'icon' => 'users'],
                ['label' => 'Siswa aktif 30 hari', 'value' => $activeLearners, 'sub' => 'mengerjakan latihan/tugas', 'icon' => 'spark'],
                ['label' => 'Membership aktif', 'value' => $subs->sum(), 'sub' => 'guru dan siswa berbayar', 'icon' => 'badge'],
                ['label' => 'Pendapatan kotor 30 hari', 'value' => Money::idr($paid->where('paid_at', '>=', now()->subDays(30))->sum('total_minor')), 'sub' => 'transaksi non-uji', 'icon' => 'cash'],
                ['label' => 'Cakupan bank inti', 'value' => ($cov['target'] ? round($cov['approved'] * 100 / $cov['target']) : 0).'%', 'sub' => $cov['met'].'/'.$cov['combos'].' kombinasi memenuhi 30 approved', 'icon' => 'book'],
            ],
            'charts' => [
                'regs' => Chart::bar(self::weeks()->map(fn ($w) => self::wLabel($w))->all(), collect($roleOrder)->map(fn ($c, $code) => Chart::ds(User::ROLE_LABELS[$code], self::bucketWeek($regs->where('code', $code), 'created_at'), $c))->values()->all(), ['stacked' => true]),
                'revenue' => Chart::bar(self::months()->map(fn ($m) => self::mLabel($m))->all(), [
                    Chart::ds('Membership', $memRev, Chart::C['blue']), Chart::ds('Les privat', $lesRev, Chart::C['gold']),
                    Chart::ds('Refund', array_map(fn ($x) => -$x, self::bucketMonth($refunds, 'processed_at', fn ($r) => $r->amount_minor)), Chart::C['rose']),
                ], ['stacked' => true, 'money' => true]),
                'plans' => Chart::doughnut($subs->keys()->all(), $subs->values()->all()),
                'bank' => Chart::bar($bank->pluck('name')->all(), [Chart::ds('Approved', $bank->pluck('a')->all(), Chart::C['emerald']), Chart::ds('Ditelaah', $bank->pluck('r')->all(), Chart::C['gold']), Chart::ds('Draf', $bank->pluck('d')->all(), Chart::C['slate'])], ['stacked' => true, 'horizontal' => true]),
                'activity' => Chart::line(self::weeks()->map(fn ($w) => self::wLabel($w))->all(), [Chart::ds('Pengerjaan dimulai', $attemptsWeek, Chart::C['violet'], ['fill' => true])]),
            ],
            'coverage' => $cov,
        ];
    }

    // ───────────────────────── Guru ─────────────────────────
    public static function teacher(User $t): array
    {
        $classIds = Classroom::where('owner_teacher_id', $t->id)->pluck('id');
        $members = ClassroomMembership::whereIn('classroom_id', $classIds)->where('status', 'active')->with('student.studentProfile.grade', 'student.studentProfile.school')->get();
        $students = $members->unique('student_user_id');
        $byGrade = $students->groupBy(fn ($m) => $m->student->studentProfile?->grade?->number)->map->count()->sortKeys();
        $bySchool = $students->groupBy(fn ($m) => $m->student->studentProfile?->school?->name ?? 'Tanpa sekolah')->map->count()->sortDesc();
        $assignIds = Assignment::where('assigned_by', $t->id)->pluck('id');
        $attempts = Attempt::whereIn('assignment_id', $assignIds)->where('status', 'submitted')->where('submitted_at', '>=', now()->subWeeks(12))->get(['submitted_at', 'score_pct', 'final_score_pct']);
        $weeks = self::weeks();
        $avg = $weeks->map(function ($w) use ($attempts) {
            $s = $attempts->filter(fn ($a) => $a->submitted_at >= $w && $a->submitted_at < $w->copy()->addWeek());

            return $s->count() ? round($s->avg(fn ($a) => $a->final_score_pct ?? $a->score_pct), 1) : null;
        });
        $recent = Assignment::whereIn('id', $assignIds)->withCount('targets')->latest('opens_at')->limit(8)->get()->reverse()->values();
        $done = [];
        $prog = [];
        $none = [];
        foreach ($recent as $a) {
            $sub = Attempt::where('assignment_id', $a->id)->where('status', 'submitted')->distinct('user_id')->count('user_id');
            $ip = Attempt::where('assignment_id', $a->id)->where('status', 'in_progress')->distinct('user_id')->count('user_id');
            $done[] = $sub;
            $prog[] = $ip;
            $none[] = max(0, $a->targets_count - $sub - $ip);
        }
        $weak = TopicMastery::whereIn('user_id', $students->pluck('student_user_id'))->where('answered', '>=', 3)->join('topics as t', 't.id', '=', 'topic_mastery.topic_id')
            ->selectRaw('t.name, AVG(mastery_pct) m, COUNT(*) n')->groupBy('t.name')->orderBy('m')->limit(8)->get();
        $earn = TeacherEarning::where('teacher_earnings.teacher_id', $t->id)->join('order_items as oi', 'oi.id', '=', 'teacher_earnings.order_item_id')->join('orders as o', 'o.id', '=', 'oi.order_id')
            ->where('o.paid_at', '>=', now()->subMonths(6)->startOfMonth())->get(['teacher_earnings.*', 'o.paid_at']);
        $bal = BillingService::balances($t->id);
        $avgAll = $attempts->count() ? round($attempts->avg(fn ($a) => $a->final_score_pct ?? $a->score_pct)) : null;

        return [
            'kpis' => [
                ['label' => 'Siswa aktif', 'value' => $students->count(), 'sub' => $bySchool->count().' sekolah · '.$byGrade->count().' tingkat kelas', 'icon' => 'users'],
                ['label' => 'Les aktif', 'value' => TutoringOffer::where('teacher_id', $t->id)->where('status', 'published')->count(), 'sub' => TutoringInquiry::whereHas('offer', fn ($q) => $q->where('teacher_id', $t->id))->where('status', 'pending')->count().' permintaan menunggu', 'icon' => 'class'],
                ['label' => 'Rata-rata nilai 12 minggu', 'value' => $avgAll !== null ? $avgAll : '–', 'sub' => $attempts->count().' pengerjaan dikumpulkan', 'icon' => 'chart'],
                ['label' => 'Saldo tersedia', 'value' => Money::idr($bal['available']), 'sub' => Money::idr(max(0, $bal['pending'])).' masih pending', 'icon' => 'cash'],
            ],
            'charts' => [
                'grades' => Chart::bar($byGrade->keys()->map(fn ($g) => 'Kelas '.$g)->all(), [Chart::ds('Siswa', $byGrade->values()->all(), Chart::C['blue'])], ['rainbow' => true]),
                'schools' => Chart::doughnut($bySchool->keys()->all(), $bySchool->values()->all()),
                'scores' => Chart::line($weeks->map(fn ($w) => self::wLabel($w))->all(), [Chart::ds('Rata-rata nilai', $avg->all(), Chart::C['teal'], ['fill' => true])], ['max' => 100]),
                'completion' => Chart::bar($recent->map(fn ($a) => mb_strimwidth($a->title, 0, 22, '…'))->all(), [Chart::ds('Selesai', $done, Chart::C['emerald']), Chart::ds('Sedang', $prog, Chart::C['gold']), Chart::ds('Belum', $none, Chart::C['slate'])], ['stacked' => true]),
                'weak' => Chart::bar($weak->pluck('name')->all(), [Chart::ds('Penguasaan rata-rata (%)', $weak->map(fn ($r) => round($r->m))->all(), Chart::C['rose'])], ['horizontal' => true, 'max' => 100]),
                'earnings' => Chart::bar(self::months()->map(fn ($m) => self::mLabel($m))->all(), [
                    Chart::ds('Komisi ajakan membership', self::bucketMonth($earn->where('earning_type', 'referral_commission'), 'paid_at', fn ($e) => $e->amount_minor), Chart::C['violet']),
                    Chart::ds('Bagi hasil les', self::bucketMonth($earn->where('earning_type', 'tutoring_revenue_share'), 'paid_at', fn ($e) => $e->amount_minor), Chart::C['gold']),
                ], ['stacked' => true, 'money' => true]),
                'balance' => Chart::doughnut(['Pending', 'Tersedia', 'Diproses', 'Dibayar'], [$bal['pending'], max(0, $bal['available']), $bal['processing'], $bal['paid']], [Chart::C['gold'], Chart::C['emerald'], Chart::C['sky'], Chart::C['blue']], ['money' => true]),
            ],
            'balance' => $bal,
        ];
    }

    // ───────────────────────── Siswa ─────────────────────────
    public static function student(User $s): array
    {
        $attempts = Attempt::where('user_id', $s->id)->where('status', 'submitted')->with('assignment')->orderBy('submitted_at')->get();
        $last = $attempts->slice(-12)->values();
        $mastery = TopicMastery::where('user_id', $s->id)->with('topic', 'subject')->get();
        $bySubject = $mastery->groupBy(fn ($m) => $m->subject->name)->map(fn ($g) => round($g->sum(fn ($m) => $m->mastery_pct * $m->answered) / max(1, $g->sum('answered'))));
        if ($bySubject->count() < 3) {
            // Satu-dua mapel: radar per bab agar bentuknya bermakna.
            $parents = \App\Models\Topic::whereIn('id', $mastery->pluck('topic.parent_id')->filter())->pluck('name', 'id');
            $bySubject = $mastery->groupBy(fn ($m) => \Illuminate\Support\Str::limit(preg_replace('/^Bab\s+\w+\s+/u', '', $parents[$m->topic->parent_id] ?? $m->topic->name), 16))
                ->map(fn ($g) => round($g->sum(fn ($m) => $m->mastery_pct * $m->answered) / max(1, $g->sum('answered'))));
        }
        $answers = AttemptAnswer::join('attempts', 'attempts.id', '=', 'attempt_answers.attempt_id')->where('attempts.user_id', $s->id)->where('attempts.status', 'submitted')
            ->where('attempts.submitted_at', '>=', now()->subWeeks(8))->get(['attempts.submitted_at', 'attempt_answers.is_correct']);
        $targets = Assignment::whereHas('targets', fn ($q) => $q->where('student_user_id', $s->id))->whereIn('kind', ['tutoring', 'school', 'home_practice'])->get();
        $statusCounts = ['Selesai' => 0, 'Sedang dikerjakan' => 0, 'Belum dikerjakan' => 0, 'Terlewat' => 0];
        foreach ($targets as $a) {
            $at = Attempt::where('assignment_id', $a->id)->where('user_id', $s->id)->get();
            if ($at->where('status', 'submitted')->count()) {
                $statusCounts['Selesai']++;
            } elseif ($at->count()) {
                $statusCounts['Sedang dikerjakan']++;
            } elseif ($a->due_at && $a->due_at->isPast()) {
                $statusCounts['Terlewat']++;
            } else {
                $statusCounts['Belum dikerjakan']++;
            }
        }
        $study = StudySession::where('user_id', $s->id)->where('planned_at', '>=', now()->subWeeks(8))->get();
        $minutes = $attempts->where('submitted_at', '>=', now()->subDays(7))->sum('duration_seconds') / 60 + $study->where('status', 'done')->where('planned_at', '>=', now()->subDays(7))->sum('actual_minutes');
        $days = $attempts->pluck('submitted_at')->map(fn ($d) => $d->copy()->timezone('Asia/Jakarta')->toDateString())->unique();
        $streak = 0;
        for ($d = now('Asia/Jakarta'); $days->contains($d->toDateString()) || ($streak === 0 && $d->isToday()); $d->subDay()) {
            if ($days->contains($d->toDateString())) {
                $streak++;
            } elseif (! $d->isToday()) {
                break;
            }
            if ($streak > 60) {
                break;
            }
        }
        $w8 = self::weeks(8);

        return [
            'kpis' => [
                ['label' => 'Tugas menunggu', 'value' => $statusCounts['Belum dikerjakan'] + $statusCounts['Sedang dikerjakan'], 'sub' => 'dari semua guru yang diikuti', 'icon' => 'task'],
                ['label' => 'Rata-rata nilai', 'value' => $attempts->count() ? round($attempts->avg(fn ($a) => $a->final_score_pct ?? $a->score_pct)) : '–', 'sub' => $attempts->count().' latihan selesai', 'icon' => 'chart'],
                ['label' => 'Belajar 7 hari', 'value' => round($minutes).' mnt', 'sub' => 'latihan + sesi belajar rumah', 'icon' => 'clock'],
                ['label' => 'Hari beruntun', 'value' => $streak, 'sub' => 'hari berturut-turut berlatih', 'icon' => 'fire'],
            ],
            'charts' => [
                'trend' => Chart::line($last->map(fn ($a) => $a->submitted_at->timezone('Asia/Jakarta')->translatedFormat('d M'))->all(), [Chart::ds('Nilai', $last->map(fn ($a) => round($a->final_score_pct ?? $a->score_pct))->all(), Chart::C['blue'], ['fill' => true])], ['max' => 100, 'tooltipTitles' => $last->map(fn ($a) => $a->assignment->title)->all()]),
                'radar' => Chart::radar($bySubject->keys()->all(), [Chart::ds('Penguasaan (%)', $bySubject->values()->all(), Chart::C['violet'], ['fill' => true])], ['max' => 100]),
                'status' => Chart::doughnut(array_keys($statusCounts), array_values($statusCounts), [Chart::C['emerald'], Chart::C['gold'], Chart::C['sky'], Chart::C['rose']]),
                'weekly' => Chart::bar($w8->map(fn ($w) => self::wLabel($w))->all(), [
                    Chart::ds('Benar', self::bucketWeek($answers->where('is_correct', true), 'submitted_at', null, 8), Chart::C['emerald']),
                    Chart::ds('Salah', self::bucketWeek($answers->where('is_correct', false), 'submitted_at', null, 8), Chart::C['rose']),
                ], ['stacked' => true]),
                'topics' => Chart::bar($mastery->sortBy('mastery_pct')->take(8)->map(fn ($m) => $m->topic->name)->values()->all(), [Chart::ds('Penguasaan (%)', $mastery->sortBy('mastery_pct')->take(8)->map(fn ($m) => round($m->mastery_pct))->values()->all(), Chart::C['teal'])], ['horizontal' => true, 'max' => 100, 'threshold' => true]),
            ],
            'recommendations' => Recommendation::where('user_id', $s->id)->where('status', 'open')->with('topic.subject')->latest()->limit(5)->get(),
        ];
    }

    // ───────────────────────── Wali ─────────────────────────
    public static function guardianChild(User $child): array
    {
        $base = self::student($child);
        $study = StudySession::where('user_id', $child->id)->where('planned_at', '>=', now()->subWeeks(8))->get();
        $w8 = self::weeks(8);
        $base['charts']['study'] = Chart::bar($w8->map(fn ($w) => self::wLabel($w))->all(), [
            Chart::ds('Rencana (menit)', self::bucketWeek($study, 'planned_at', fn ($s) => $s->planned_minutes, 8), Chart::C['slate']),
            Chart::ds('Terlaksana (menit)', self::bucketWeek($study->where('status', 'done'), 'planned_at', fn ($s) => $s->actual_minutes, 8), Chart::C['gold']),
        ]);
        $base['upcoming'] = Assignment::whereHas('targets', fn ($q) => $q->where('student_user_id', $child->id))->where(fn ($q) => $q->whereNull('due_at')->orWhere('due_at', '>', now()))
            ->whereDoesntHave('attempts', fn ($q) => $q->where('user_id', $child->id)->where('status', 'submitted'))->whereIn('kind', ['tutoring', 'school', 'home_practice'])->orderBy('due_at')->limit(5)->get();

        return $base;
    }

    // ───────────────────────── Editor ─────────────────────────
    public static function editor(User $u): array
    {
        $status = Question::selectRaw('status, COUNT(*) n')->groupBy('status')->pluck('n', 'status');
        $created = Question::where('created_at', '>=', now()->subWeeks(12))->get(['created_at', 'origin']);
        $batches = ImportBatch::latest()->limit(8)->get()->reverse()->values();
        $types = Question::join('subjects as s', 's.id', '=', 'questions.subject_id')->selectRaw("s.name, SUM(question_type='single_choice') sc, SUM(question_type='true_false') tf")->groupBy('s.name')->orderByDesc(DB::raw('COUNT(*)'))->limit(8)->get();
        $origin = Question::selectRaw('origin, COUNT(*) n')->groupBy('origin')->pluck('n', 'origin');
        $originLabel = ['curated' => 'Kurasi orisinal', 'draft_generated' => 'Generator templat', 'import' => 'Impor', 'teacher' => 'Buatan guru'];
        $statusOrder = ['draft' => Chart::C['slate'], 'in_review' => Chart::C['gold'], 'approved' => Chart::C['blue'], 'published' => Chart::C['emerald'], 'rejected' => Chart::C['rose'], 'archived' => Chart::C['navy']];

        return [
            'kpis' => [
                ['label' => 'Total butir', 'value' => number_format($status->sum(), 0, ',', '.'), 'sub' => 'semua versi terkini', 'icon' => 'book'],
                ['label' => 'Draf saya', 'value' => Question::where('owner_user_id', $u->id)->whereIn('status', ['draft', 'rejected'])->count(), 'sub' => Question::where('owner_user_id', $u->id)->where('status', 'rejected')->count().' perlu revisi', 'icon' => 'edit'],
                ['label' => 'Menunggu telaah', 'value' => $status['in_review'] ?? 0, 'sub' => 'antrean penelaah', 'icon' => 'clock'],
                ['label' => 'Batch impor', 'value' => ImportBatch::count(), 'sub' => ImportBatch::where('status', 'completed')->count().' selesai · '.ImportBatch::where('status', 'rolled_back')->count().' rollback', 'icon' => 'upload'],
            ],
            'charts' => [
                'status' => Chart::doughnut(collect($statusOrder)->keys()->map(fn ($s) => Catalog::statusLabel($s))->all(), collect($statusOrder)->keys()->map(fn ($s) => $status[$s] ?? 0)->all(), array_values($statusOrder)),
                'created' => Chart::line(self::weeks()->map(fn ($w) => self::wLabel($w))->all(), collect($originLabel)->map(fn ($l, $k) => Chart::ds($l, self::bucketWeek($created->where('origin', $k), 'created_at'), [Chart::C['blue'], Chart::C['violet'], Chart::C['teal'], Chart::C['gold']][array_search($k, array_keys($originLabel))]))->values()->all()),
                'imports' => Chart::bar($batches->map(fn ($b) => mb_strimwidth($b->filename, 0, 18, '…'))->all(), [
                    Chart::ds('Baru', $batches->map(fn ($b) => $b->counts['create'] ?? 0)->all(), Chart::C['emerald']), Chart::ds('Ubah', $batches->map(fn ($b) => $b->counts['update'] ?? 0)->all(), Chart::C['blue']),
                    Chart::ds('Lewati', $batches->map(fn ($b) => $b->counts['skip'] ?? 0)->all(), Chart::C['slate']), Chart::ds('Galat', $batches->map(fn ($b) => $b->counts['error'] ?? 0)->all(), Chart::C['rose']),
                ], ['stacked' => true]),
                'types' => Chart::bar($types->pluck('name')->all(), [Chart::ds('Pilihan ganda', $types->pluck('sc')->all(), Chart::C['blue']), Chart::ds('Benar–salah', $types->pluck('tf')->all(), Chart::C['gold'])], ['stacked' => true, 'horizontal' => true]),
                'origin' => Chart::doughnut($origin->keys()->map(fn ($k) => $originLabel[$k] ?? $k)->all(), $origin->values()->all()),
            ],
        ];
    }

    // ───────────────────────── Penelaah ─────────────────────────
    public static function reviewer(User $u): array
    {
        $reviews = QuestionReview::where('created_at', '>=', now()->subWeeks(12))->get(['created_at', 'decision', 'reviewer_id']);
        $rows = collect(CoverageReport::rows());
        $rights = SourceRightsReview::selectRaw('status, COUNT(*) n')->groupBy('status')->pluck('n', 'status');
        $byBloom = Question::whereIn('status', ['approved', 'published', 'in_review'])->selectRaw('bloom_level, status, COUNT(*) n')->groupBy('bloom_level', 'status')->get();
        $bl = array_keys(QuestionValidator::BLOOM);
        $queueAge = Question::where('status', 'in_review')->get(['updated_at'])->groupBy(fn ($q) => $q->updated_at->diffInDays(now()) < 2 ? '< 2 hari' : ($q->updated_at->diffInDays(now()) < 7 ? '2–7 hari' : '> 7 hari'))->map->count();

        return [
            'kpis' => [
                ['label' => 'Antrean telaah', 'value' => Question::where('status', 'in_review')->count(), 'sub' => 'menunggu keputusan', 'icon' => 'clock'],
                ['label' => 'Telaah saya 30 hari', 'value' => QuestionReview::where('reviewer_id', $u->id)->where('created_at', '>=', now()->subDays(30))->count(), 'sub' => 'disetujui dan ditolak', 'icon' => 'check'],
                ['label' => 'Kombinasi memenuhi target', 'value' => $rows->where('shortfall', 0)->count().'/'.$rows->count(), 'sub' => 'minimal 30 approved per mapel × kelas', 'icon' => 'book'],
                ['label' => 'Laporan pembahasan', 'value' => QuestionFlag::where('status', 'open')->count(), 'sub' => 'ditandai siswa perlu dicek', 'icon' => 'flag'],
            ],
            'charts' => [
                'decisions' => Chart::bar(self::weeks()->map(fn ($w) => self::wLabel($w))->all(), [Chart::ds('Disetujui', self::bucketWeek($reviews->where('decision', 'approved'), 'created_at'), Chart::C['emerald']), Chart::ds('Ditolak', self::bucketWeek($reviews->where('decision', 'rejected'), 'created_at'), Chart::C['rose'])], ['stacked' => true]),
                'coverage' => Chart::bar($rows->map(fn ($r) => $r['subject_code'].' '.$r['grade'])->all(), [Chart::ds('Approved', $rows->map(fn ($r) => min($r['approved'], $r['target']))->all(), Chart::C['emerald']), Chart::ds('Ditelaah', $rows->pluck('in_review')->all(), Chart::C['gold']), Chart::ds('Kekurangan', $rows->map(fn ($r) => max(0, $r['shortfall'] - $r['in_review']))->all(), Chart::C['slate'])], ['stacked' => true]),
                'rights' => Chart::doughnut($rights->keys()->map(fn ($k) => ['pending' => 'Menunggu', 'cleared' => 'Cleared', 'restricted' => 'Terbatas', 'rejected' => 'Ditolak'][$k] ?? $k)->all(), $rights->values()->all(), $rights->keys()->map(fn ($k) => ['pending' => Chart::C['gold'], 'cleared' => Chart::C['emerald'], 'restricted' => Chart::C['orange'], 'rejected' => Chart::C['rose']][$k] ?? Chart::C['slate'])->all()),
                'bloom' => Chart::bar(array_map(fn ($b) => $b.' '.QuestionValidator::BLOOM[$b], $bl), [Chart::ds('Approved/terbit', array_map(fn ($b) => (int) $byBloom->where('bloom_level', $b)->whereIn('status', ['approved', 'published'])->sum('n'), $bl), Chart::C['emerald']), Chart::ds('Ditelaah', array_map(fn ($b) => (int) $byBloom->where('bloom_level', $b)->where('status', 'in_review')->sum('n'), $bl), Chart::C['gold'])], ['stacked' => true]),
                'age' => Chart::bar(['< 2 hari', '2–7 hari', '> 7 hari'], [Chart::ds('Butir', [$queueAge['< 2 hari'] ?? 0, $queueAge['2–7 hari'] ?? 0, $queueAge['> 7 hari'] ?? 0], Chart::C['gold'])], ['rainbow' => true]),
            ],
        ];
    }

    // ───────────────────────── Keuangan ─────────────────────────
    public static function finance(): array
    {
        $paid = Order::whereIn('status', ['paid', 'refunded', 'partially_refunded'])->where('is_test', false)->where('paid_at', '>=', now()->subMonths(6)->startOfMonth())->with('items')->get();
        $earn = TeacherEarning::join('order_items as oi', 'oi.id', '=', 'teacher_earnings.order_item_id')->join('orders as o', 'o.id', '=', 'oi.order_id')->where('o.paid_at', '>=', now()->subMonths(6)->startOfMonth())->get(['teacher_earnings.*', 'o.paid_at']);
        $buckets = EarningLedgerEntry::groupBy('bucket')->selectRaw('bucket, SUM(amount_minor) t')->pluck('t', 'bucket');
        $events = PaymentEvent::selectRaw('outcome, COUNT(*) n')->groupBy('outcome')->pluck('n', 'outcome');
        $payouts = PayoutRequest::selectRaw('status, COUNT(*) n, SUM(amount_minor) a')->groupBy('status')->get()->keyBy('status');
        $platformShare = self::bucketMonth($paid, 'paid_at', fn ($o) => $o->total_minor) ;
        $teacherShare = self::bucketMonth($earn, 'paid_at', fn ($e) => $e->amount_minor);

        return [
            'kpis' => [
                ['label' => 'Pendapatan kotor bulan ini', 'value' => Money::idr($paid->where('paid_at', '>=', now()->startOfMonth())->sum('total_minor')), 'sub' => $paid->where('paid_at', '>=', now()->startOfMonth())->count().' order lunas', 'icon' => 'cash'],
                ['label' => 'Kewajiban saldo guru', 'value' => Money::idr(($buckets['pending'] ?? 0) + ($buckets['available'] ?? 0) + ($buckets['processing'] ?? 0)), 'sub' => 'pending + tersedia + diproses', 'icon' => 'scale'],
                ['label' => 'Pencairan menunggu', 'value' => ($payouts['requested']->n ?? 0) + ($payouts['approved']->n ?? 0), 'sub' => Money::idr(($payouts['requested']->a ?? 0) + ($payouts['approved']->a ?? 0)), 'icon' => 'clock'],
                ['label' => 'Refund 30 hari', 'value' => Money::idr(Refund::where('status', 'processed')->where('processed_at', '>=', now()->subDays(30))->sum('amount_minor')), 'sub' => Refund::where('status', 'processed')->where('processed_at', '>=', now()->subDays(30))->count().' transaksi', 'icon' => 'undo'],
            ],
            'charts' => [
                'gmv' => Chart::bar(self::months()->map(fn ($m) => self::mLabel($m))->all(), [
                    Chart::ds('Membership siswa', self::bucketMonth($paid, 'paid_at', fn ($o) => $o->items->where('item_type', 'membership')->filter(fn ($i) => $i->planVersion?->plan?->role === 'student')->sum('amount_minor')), Chart::C['blue']),
                    Chart::ds('Membership guru', self::bucketMonth($paid, 'paid_at', fn ($o) => $o->items->where('item_type', 'membership')->filter(fn ($i) => $i->planVersion?->plan?->role === 'teacher')->sum('amount_minor')), Chart::C['navy']),
                    Chart::ds('Les privat', self::bucketMonth($paid, 'paid_at', fn ($o) => $o->items->where('item_type', 'tutoring_access')->sum('amount_minor')), Chart::C['gold']),
                ], ['stacked' => true, 'money' => true]),
                'split' => Chart::line(self::months()->map(fn ($m) => self::mLabel($m))->all(), [Chart::ds('Pendapatan kotor', $platformShare, Chart::C['blue'], ['fill' => true]), Chart::ds('Hak guru (komisi + bagi hasil)', $teacherShare, Chart::C['gold'], ['fill' => true])], ['money' => true]),
                'ledger' => Chart::doughnut(['Pending', 'Tersedia', 'Diproses', 'Dibayar', 'Dibalik'], [max(0, $buckets['pending'] ?? 0), max(0, $buckets['available'] ?? 0), $buckets['processing'] ?? 0, $buckets['paid'] ?? 0, $buckets['reversed'] ?? 0], [Chart::C['gold'], Chart::C['emerald'], Chart::C['sky'], Chart::C['blue'], Chart::C['rose']], ['money' => true]),
                'earnType' => Chart::doughnut(['Komisi ajakan', 'Bagi hasil les'], [$earn->where('earning_type', 'referral_commission')->sum('amount_minor'), $earn->where('earning_type', 'tutoring_revenue_share')->sum('amount_minor')], [Chart::C['violet'], Chart::C['gold']], ['money' => true]),
                'webhooks' => Chart::bar($events->keys()->map(fn ($k) => ['paid' => 'Lunas', 'duplicate' => 'Duplikat', 'already_processed' => 'Sudah diproses', 'failed' => 'Gagal', 'amount_mismatch' => 'Nominal beda', 'order_not_found' => 'Order tak dikenal', 'ignored' => 'Diabaikan'][$k] ?? $k)->all(), [Chart::ds('Event', $events->values()->all(), Chart::C['teal'])], ['rainbow' => true]),
            ],
        ];
    }

    // ───────────────────────── Admin sekolah ─────────────────────────
    public static function schoolAdmin(User $u): array
    {
        $tenantIds = $u->tenantIdsFor('school_admin');
        $classes = Classroom::whereIn('tenant_id', $tenantIds)->where('classroom_type', 'school_formal')->withCount('activeMembers')->get();
        $assign = Assignment::whereIn('classroom_id', $classes->pluck('id'))->get();
        $attempts = Attempt::whereIn('assignment_id', $assign->pluck('id'))->where('status', 'submitted')->get();
        $avgByClass = $classes->map(fn ($c) => round($attempts->whereIn('assignment_id', $assign->where('classroom_id', $c->id)->pluck('id'))->avg('score_pct') ?? 0));
        $dist = array_fill(0, 5, 0);
        foreach ($attempts as $a) {
            $dist[min(4, intdiv((int) ($a->final_score_pct ?? $a->score_pct), 20))]++;
        }
        $targets = DB::table('assignment_targets')->whereIn('assignment_id', $assign->pluck('id'))->count();
        $done = $attempts->unique(fn ($a) => $a->assignment_id.$a->user_id)->count();

        return [
            'kpis' => [
                ['label' => 'Kelas formal', 'value' => $classes->count(), 'sub' => 'rombel aktif', 'icon' => 'class'],
                ['label' => 'Siswa', 'value' => $classes->sum('active_members_count'), 'sub' => 'anggota kelas formal', 'icon' => 'users'],
                ['label' => 'Asesmen sekolah', 'value' => $assign->count(), 'sub' => $attempts->count().' pengerjaan', 'icon' => 'task'],
                ['label' => 'Ketuntasan', 'value' => $targets ? round($done * 100 / $targets).'%' : '–', 'sub' => 'siswa sudah mengumpulkan', 'icon' => 'check'],
            ],
            'charts' => [
                'classes' => Chart::bar($classes->pluck('name')->all(), [Chart::ds('Rata-rata nilai', $avgByClass->all(), Chart::C['blue'])], ['max' => 100, 'rainbow' => true]),
                'dist' => Chart::bar(['0–19', '20–39', '40–59', '60–79', '80–100'], [Chart::ds('Siswa', $dist, Chart::C['teal'])], ['rainbow' => true]),
                'completion' => Chart::doughnut(['Mengumpulkan', 'Belum'], [$done, max(0, $targets - $done)], [Chart::C['emerald'], Chart::C['slate']]),
            ],
            'classes' => $classes,
        ];
    }
}
