<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Attempt;
use App\Models\QuestionFlag;
use App\Models\QuestionSet;
use App\Models\QuestionVersion;
use App\Models\Recommendation;
use App\Models\StudySession;
use App\Models\Subject;
use App\Models\SubjectOffering;
use App\Models\Topic;
use App\Models\TopicMastery;
use App\Services\AccountService;
use App\Services\AssessmentService;
use App\Services\QuestionService;
use App\Support\DomainError;
use Illuminate\Http\Request;

class PlayerController extends Controller
{
    public function __construct(private AssessmentService $assess) {}

    public function tasks(Request $request)
    {
        $u = $request->user();
        $list = Assignment::whereHas('targets', fn ($q) => $q->where('student_user_id', $u->id))->whereIn('kind', ['tutoring', 'school', 'home_practice'])
            ->with(['assigner', 'classroom', 'attempts' => fn ($q) => $q->where('user_id', $u->id)])->withCount('targets')->latest()->get();
        $groups = $list->groupBy(function ($a) {
            $done = $a->attempts->where('status', 'submitted')->isNotEmpty();
            $late = $a->due_at && $a->due_at->copy()->addMinutes($a->late_tolerance_minutes)->isPast();

            return $done ? 'done' : ($late ? 'late' : 'todo');
        });

        return view('player.tasks', ['groups' => $groups]);
    }

    public function start(Request $request, Assignment $assignment)
    {
        $at = $this->assess->start($assignment, $request->user());

        return redirect()->route('player.play', $at);
    }

    public function play(Request $request, Attempt $attempt)
    {
        abort_unless($attempt->user_id === $request->user()->id, 403);
        if ($attempt->status === 'submitted') {
            return redirect()->route('player.result', $attempt);
        }
        $a = $attempt->assignment()->with('setVersion')->first();
        $items = $a->setVersion->items()->with('version.options', 'version.question', 'version.stimulus')->get()->keyBy('id');
        $answers = $attempt->answers()->get()->keyBy('set_item_id');
        $rows = collect($attempt->item_order)->map(function ($o) use ($items, $answers, $attempt) {
            $it = $items[$o['item_id']];
            $ans = $answers[$it->id] ?? null;
            $fb = null;
            if ($attempt->mode === 'learning' && $ans && $ans->is_correct !== null) {
                $v = $it->version->load('answerKey', 'explanation');
                $fb = ['is_correct' => (bool) $ans->is_correct, 'answer_key' => $v->answerKey->answer_key_json, 'explanation' => $this->assess->explanationArray($v)];
            }

            return ['item_id' => $it->id, 'version_id' => $it->version->id, 'q' => QuestionService::publicPayload($it->version, $o['options']),
                'answer' => $ans ? ($ans->answer_snapshot['option_id'] ?? (isset($ans->answer_snapshot['value']) ? ($ans->answer_snapshot['value'] ? 'true' : 'false') : null)) : null, 'feedback' => $fb];
        })->values();
        $dur = $a->setVersion->duration_minutes;
        $extra = (int) $a->targets()->where('student_user_id', $attempt->user_id)->value('extra_time_minutes');
        $left = $dur ? max(0, ($dur + $extra) * 60 - (int) $attempt->started_at->diffInSeconds(now())) : null;

        return view('player.play', ['attempt' => $attempt, 'a' => $a, 'rows' => $rows, 'left' => $left]);
    }

    public function save(Request $request, Attempt $attempt)
    {
        abort_unless($attempt->user_id === $request->user()->id, 403);
        $d = $request->validate(['item_id' => 'required|integer', 'value' => 'required', 'client_seq' => 'nullable|integer', 'idempotency_key' => 'nullable|string|max:120']);

        return response()->json($this->assess->saveAnswer($attempt, $d['item_id'], $d['value'], $d['idempotency_key'] ?? null, (int) ($d['client_seq'] ?? 0)));
    }

    public function submit(Request $request, Attempt $attempt)
    {
        abort_unless($attempt->user_id === $request->user()->id, 403);
        $this->assess->submit($attempt);

        return redirect()->route('player.result', $attempt)->with('ok', 'Jawaban dikumpulkan.');
    }

    public function result(Request $request, Attempt $attempt)
    {
        $u = $request->user();
        $a = $attempt->assignment;
        $isTeacher = $a->assigned_by === $u->id && $u->hasRole('teacher');
        $allowed = $attempt->user_id === $u->id || $isTeacher || AccountService::guardianCanSee($u, $attempt->user_id);
        abort_unless($allowed, 403);
        $sheet = $this->assess->resultSheet($attempt->load('answers'), $isTeacher);

        return view('player.result', ['attempt' => $attempt, 'a' => $a, 'sheet' => $sheet, 'isOwner' => $attempt->user_id === $u->id]);
    }

    public function flag(Request $request, Attempt $attempt, QuestionVersion $version)
    {
        abort_unless($attempt->user_id === $request->user()->id, 403);
        $note = $request->validate(['note' => 'required|string|min:5|max:1000'])['note'];
        QuestionFlag::firstOrCreate(['question_version_id' => $version->id, 'user_id' => $request->user()->id, 'status' => 'open'], ['note' => $note]);

        return back()->with('ok', 'Terima kasih! Laporan dikirim ke tim penelaah.');
    }

    public function practice(Request $request)
    {
        $u = $request->user();
        $grade = $u->studentProfile?->grade;
        $subjects = Subject::whereIn('id', SubjectOffering::where('grade_id', $grade?->id)->where('is_active', true)->pluck('subject_id'))->orderBy('name')->get();
        $avail = AssessmentService::usableQuestions()->where('grade_id', $grade?->id)->selectRaw('topic_id, COUNT(*) n')->groupBy('topic_id')->pluck('n', 'topic_id');
        $topics = Topic::whereIn('id', $avail->keys())->with('parent:id,name')->orderBy('id')->get()->map(fn ($t) => ['id' => $t->id, 'subject_id' => $t->subject_id, 'name' => $t->name, 'chapter' => $t->parent?->name, 'n' => $avail[$t->id]]);
        $mastery = TopicMastery::where('user_id', $u->id)->pluck('mastery_pct', 'topic_id');
        $history = Assignment::where('kind', 'self_practice')->whereHas('targets', fn ($q) => $q->where('student_user_id', $u->id))
            ->with(['attempts' => fn ($q) => $q->where('user_id', $u->id)])->latest()->limit(10)->get();

        return view('player.practice', compact('grade', 'subjects', 'topics', 'mastery', 'history'));
    }

    public function startPractice(Request $request)
    {
        $u = $request->user();
        $d = $request->validate(['subject_id' => 'required|integer', 'grade_id' => 'nullable|integer', 'topic_id' => 'nullable|integer', 'count' => 'required|integer|min:5|max:40', 'mode' => 'required|in:learning,simulation']);
        $gradeId = $u->studentProfile?->grade_id ?? $d['grade_id'];
        $quota = \App\Services\BillingService::entitlement($u, 'student', 'practice_per_day');
        $today = Assignment::where('kind', 'self_practice')->where('assigned_by', $u->id)->where('created_at', '>=', now()->startOfDay())->count();
        if ($quota >= 0 && $today >= max(1, $quota)) {
            throw new DomainError('QUOTA_EXCEEDED', 'Kuota latihan mandiri hari ini sudah habis. Tingkatkan ke Siswa Plus untuk latihan tanpa batas.');
        }
        $a = $this->assess->selfPractice($u, $d['subject_id'], $gradeId, $d['topic_id'] ?? null, $d['count'], $d['mode']);
        $at = $this->assess->start($a, $u);

        return redirect()->route('player.play', $at);
    }

    public function packs(Request $request)
    {
        $u = $request->user();
        $grade = $u->studentProfile?->grade;
        $packs = QuestionSet::where('visibility', 'platform')->where('status', 'active')->with('subject', 'grade.level', 'currentVersion')->withCount(['assignments as takers' => fn ($q) => $q->where('kind', 'exam_pack')])
            ->orderByRaw('grade_id = ? desc', [$grade?->id])->get();
        $mine = Attempt::where('user_id', $u->id)->whereHas('assignment', fn ($q) => $q->where('kind', 'exam_pack'))->where('status', 'submitted')->with('assignment')->get()->groupBy('assignment.question_set_id');

        return view('player.packs', compact('packs', 'mine', 'grade'));
    }

    public function startPack(Request $request, QuestionSet $set)
    {
        $a = $this->assess->startPack($set, $request->user());

        return redirect()->route('player.play', $this->assess->start($a, $request->user()));
    }

    public function results(Request $request)
    {
        $list = Attempt::where('user_id', $request->user()->id)->where('status', 'submitted')->with('assignment')->latest('submitted_at')->paginate(20);

        return view('player.results', compact('list'));
    }

    public function plan(Request $request)
    {
        $u = $request->user();
        $sessions = StudySession::where('user_id', $u->id)->where('planned_at', '>=', now()->subDays(14))->with('subject')->orderBy('planned_at')->get();
        $recs = Recommendation::where('user_id', $u->id)->where('status', 'open')->with('topic.subject')->latest()->get();
        $weak = TopicMastery::where('user_id', $u->id)->with('topic')->orderBy('mastery_pct')->limit(8)->get();
        $subjects = Subject::whereIn('id', SubjectOffering::where('grade_id', $u->studentProfile?->grade_id)->pluck('subject_id'))->get();

        return view('player.plan', compact('sessions', 'recs', 'weak', 'subjects'));
    }

    public function addPlan(Request $request)
    {
        $d = $request->validate(['title' => 'required|string|max:120', 'subject_id' => 'nullable|exists:subjects,id', 'planned_at' => 'required|date', 'planned_minutes' => 'required|integer|min:10|max:240']);
        StudySession::create($d + ['user_id' => $request->user()->id, 'planned_by' => $request->user()->id, 'status' => 'planned', 'planned_at' => \Illuminate\Support\Carbon::parse($d['planned_at'], 'Asia/Jakarta')->utc()]);

        return back()->with('ok', 'Sesi belajar ditambahkan ke rencana.');
    }
}
