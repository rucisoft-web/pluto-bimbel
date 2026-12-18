<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Attempt;
use App\Models\Classroom;
use App\Models\Grade;
use App\Models\QuestionSet;
use App\Models\Subject;
use App\Models\SubjectOffering;
use App\Models\Topic;
use App\Services\AssessmentService;
use App\Services\QuestionValidator;
use App\Support\Chart;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SetController extends Controller
{
    public function __construct(private AssessmentService $assess) {}

    public function index(Request $request)
    {
        $sets = QuestionSet::where('owner_teacher_id', $request->user()->id)->with('subject', 'grade.level', 'currentVersion')->withCount('assignments')
            ->latest()->paginate(20);
        $counts = \App\Models\QuestionSetItem::whereIn('set_version_id', $sets->pluck('current_version_id'))->selectRaw('set_version_id, COUNT(*) n')->groupBy('set_version_id')->pluck('n', 'set_version_id');

        return view('sets.index', compact('sets', 'counts'));
    }

    /** Perakit set: guru memilih kelas & mapel, lalu memilih butir dari bank (per topik dan level Bloom). */
    public function create(Request $request)
    {
        $offer = SubjectOffering::where('is_active', true)->get(['subject_id', 'grade_id']);
        $tp = $request->user()->teacherProfile;
        $usable = AssessmentService::usableQuestions()->selectRaw('grade_id, subject_id, COUNT(*) n')->groupBy('grade_id', 'subject_id')->get();

        return view('sets.create', [
            'grades' => Grade::with('level')->whereIn('id', $offer->pluck('grade_id'))->orderBy('number')->get(),
            'subjects' => Subject::whereIn('id', $offer->pluck('subject_id'))->orderBy('name')->get(),
            'offer' => $offer, 'usable' => $usable,
            'defaults' => ['grade_id' => $request->query('grade_id', ''), 'subject_id' => $request->query('subject_id', $tp?->subject_ids[0] ?? '')],
        ]);
    }

    public function bankJson(Request $request)
    {
        $d = $request->validate(['grade_id' => 'required|integer', 'subject_id' => 'required|integer']);
        $qs = AssessmentService::usableQuestions()->where('grade_id', $d['grade_id'])->where('subject_id', $d['subject_id'])
            ->with(['currentVersion.options', 'publishedVersion.options'])->orderBy('topic_id')->orderBy('external_id')->get();
        $topicIds = $qs->pluck('topic_id')->unique();
        $topics = Topic::whereIn('id', $topicIds)->with('parent:id,name')->orderBy('id')->get();
        $bl = array_keys(QuestionValidator::BLOOM);

        return response()->json([
            'topics' => $topics->map(fn ($t) => ['id' => $t->id, 'name' => $t->name, 'chapter' => $t->parent?->name,
                'counts' => collect($bl)->mapWithKeys(fn ($b) => [$b => $qs->where('topic_id', $t->id)->where('bloom_level', $b)->count()])])->values(),
            'items' => $qs->map(function ($q) {
                $v = $q->publishedVersion ?? $q->currentVersion;

                return ['id' => $q->id, 'ext' => $q->external_id, 'topic_id' => $q->topic_id, 'bloom' => $q->bloom_level, 'type' => $q->question_type,
                    'stem' => $v->stem, 'img' => collect($v->media_json ?? [])->firstWhere('placement', 'stem')['url'] ?? null,
                    'options' => $v->options->map(fn ($o) => trim($o->text.(($o->image_json['url'] ?? null) ? ' [gambar]' : '')))->all()];
            })->values(),
        ]);
    }

    public function store(Request $request)
    {
        $d = $request->validate([
            'title' => 'required|string|max:150', 'grade_id' => 'required|exists:grades,id', 'subject_id' => 'required|exists:subjects,id',
            'purpose' => 'required|in:diagnostic,practice,homework,quiz,remedial,test_prep,school_test', 'objective' => 'nullable|string|max:500',
            'duration_minutes' => 'nullable|integer|min:5|max:300', 'explanation_release' => 'required|in:immediate,after_submit,after_due,manual',
            'shuffle_options' => 'boolean', 'question_ids' => 'required|array|min:1|max:100', 'question_ids.*' => 'string',
        ], ['question_ids.required' => 'Pilih sedikitnya satu soal dari bank.']);
        $grade = Grade::find($d['grade_id']);
        $set = $this->assess->createSet($request->user(), $d + ['level_id' => $grade->level_id, 'shuffle_options' => $request->boolean('shuffle_options'), 'status' => 'active']);

        return redirect()->route('sets.show', $set)->with('ok', 'Set "'.e($set->title).'" dibuat dengan '.count($d['question_ids']).' soal. Tugaskan ke kelas di bawah.');
    }

    public function show(Request $request, QuestionSet $set)
    {
        abort_unless($set->owner_teacher_id === $request->user()->id, 403);
        $set->load('subject', 'grade.level', 'currentVersion.items.version.question.topic', 'currentVersion.items.version.options', 'currentVersion.items.version.answerKey', 'assignments.classroom');
        $items = $set->currentVersion->items;
        $bloom = collect(array_keys(QuestionValidator::BLOOM))->mapWithKeys(fn ($b) => [$b => $items->filter(fn ($i) => $i->version->question->bloom_level === $b)->count()]);
        $byTopic = $items->groupBy(fn ($i) => $i->version->question->topic->name)->map->count();
        $classes = Classroom::where('owner_teacher_id', $request->user()->id)->where('status', 'active')->with('students:id,name')->withCount('activeMembers')->get();

        return view('sets.show', ['set' => $set, 'items' => $items, 'classes' => $classes,
            'bloomChart' => Chart::bar(array_keys($bloom->all()), [Chart::ds('Butir', array_values($bloom->all()), Chart::C['blue'])], ['rainbow' => true]),
            'topicChart' => Chart::doughnut($byTopic->keys()->all(), $byTopic->values()->all())]);
    }

    public function duplicate(Request $request, QuestionSet $set)
    {
        abort_unless($set->owner_teacher_id === $request->user()->id || $set->visibility !== 'private', 403);
        $copy = $this->assess->duplicateSet($set, $request->user());

        return redirect()->route('sets.show', $copy)->with('ok', 'Set disalin.');
    }

    public function assign(Request $request, QuestionSet $set)
    {
        abort_unless($set->owner_teacher_id === $request->user()->id, 403);
        $d = $request->validate([
            'classroom_id' => 'required|exists:classrooms,id', 'student_ids' => 'nullable|array', 'student_ids.*' => 'string',
            'title' => 'nullable|string|max:150', 'mode' => 'required|in:learning,simulation', 'due_at' => 'nullable|date|after:now',
            'max_attempts' => 'required|integer|min:1|max:5', 'release_policy' => 'required|in:immediate,after_submit,after_due,manual',
        ]);
        $c = Classroom::find($d['classroom_id']);
        $d['kind'] = $c->classroom_type === 'school_formal' ? 'school' : 'tutoring';
        if (empty($d['student_ids'])) {
            unset($d['student_ids']);
        }
        if (! empty($d['due_at'])) {
            $d['due_at'] = \Illuminate\Support\Carbon::parse($d['due_at'], 'Asia/Jakarta')->utc();
        }
        $a = $this->assess->assign($set, $request->user(), $d);
        foreach ($a->students as $s) {
            $s->inbox()->create(['from_user_id' => $request->user()->id, 'title' => 'Tugas baru: '.$a->title, 'body' => $a->subject_snapshot.' · '.$a->setVersion->items()->count().' soal'.($a->due_at ? ' · tenggat '.$a->due_at->timezone('Asia/Jakarta')->translatedFormat('d M H:i') : ''), 'url' => route('student.tasks')]);
        }

        return redirect()->route('assignments.show', $a)->with('ok', 'Tugas dikirim ke '.$a->targets()->count().' siswa.');
    }

    public function assignments(Request $request)
    {
        $list = Assignment::where('assigned_by', $request->user()->id)->whereIn('kind', ['tutoring', 'school', 'home_practice'])->with('classroom', 'set')
            ->withCount(['targets', 'attempts as submitted_count' => fn ($q) => $q->where('status', 'submitted')])
            ->withAvg(['attempts as avg_score' => fn ($q) => $q->where('status', 'submitted')], 'score_pct')->latest()->paginate(20);

        return view('sets.assignments', compact('list'));
    }

    public function assignment(Request $request, Assignment $assignment)
    {
        abort_unless($assignment->assigned_by === $request->user()->id, 403);
        $assignment->load('classroom', 'set.subject', 'students.studentProfile.grade');
        $attempts = $assignment->attempts()->with('user')->orderByDesc('submitted_at')->get();
        $best = $attempts->where('status', 'submitted')->groupBy('user_id')->map(fn ($g) => $g->sortByDesc(fn ($a) => $a->effectiveScore())->first());
        $analysis = AssessmentService::itemAnalysis($assignment);
        $scores = $best->map(fn ($a) => $a->effectiveScore())->values();
        $dist = [0, 0, 0, 0, 0];
        foreach ($scores as $s) {
            $dist[min(4, intdiv((int) $s, 20))]++;
        }

        return view('sets.assignment', ['a' => $assignment, 'attempts' => $attempts, 'best' => $best, 'analysis' => $analysis,
            'distChart' => Chart::bar(['0–19', '20–39', '40–59', '60–79', '80–100'], [Chart::ds('Siswa', $dist, Chart::C['teal'])], ['rainbow' => true]),
            'pChart' => Chart::bar(collect($analysis)->map(fn ($r) => 'No '.$r['position'])->all(), [Chart::ds('% benar', collect($analysis)->map(fn ($r) => $r['p_value'] !== null ? round($r['p_value'] * 100) : 0)->all(), Chart::C['blue'])], ['max' => 100, 'threshold' => true]),
        ]);
    }

    public function release(Request $request, Assignment $assignment)
    {
        abort_unless($assignment->assigned_by === $request->user()->id, 403);
        $this->assess->release($assignment, $request->user());

        return back()->with('ok', 'Nilai dan pembahasan dirilis ke siswa.');
    }
}
