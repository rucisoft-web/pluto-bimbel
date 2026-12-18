<?php

namespace App\Http\Controllers;

use App\Models\Curriculum;
use App\Models\Grade;
use App\Models\Question;
use App\Models\QuestionSource;
use App\Models\Subject;
use App\Models\SubjectOffering;
use App\Models\Topic;
use App\Services\QuestionService;
use App\Services\QuestionValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BankController extends Controller
{
    public function __construct(private QuestionService $questions) {}

    public function index(Request $request)
    {
        $u = $request->user();
        $f = $request->only(['q', 'grade_id', 'subject_id', 'topic_id', 'bloom', 'type', 'status', 'mine']);
        $teacherOnly = session('role') === 'teacher';
        $q = Question::query()->with('currentVersion:id,question_id,stem,media_json', 'subject:id,name,short', 'grade:id,code,name', 'topic:id,name,parent_id', 'level:id,code')
            ->when($teacherOnly, fn ($q) => $q->where(fn ($w) => $w->whereIn('status', ['approved', 'published'])->orWhere('owner_user_id', $u->id)))
            ->when($f['q'] ?? null, fn ($q, $x) => $q->where(fn ($w) => $w->where('external_id', 'like', "%$x%")->orWhereHas('currentVersion', fn ($v) => $v->where('stem', 'like', "%$x%"))))
            ->when($f['grade_id'] ?? null, fn ($q, $x) => $q->where('grade_id', $x))
            ->when($f['subject_id'] ?? null, fn ($q, $x) => $q->where('subject_id', $x))
            ->when($f['topic_id'] ?? null, fn ($q, $x) => $q->where(fn ($w) => $w->where('topic_id', $x)->orWhereIn('topic_id', Topic::where('parent_id', $x)->select('id'))))
            ->when($f['bloom'] ?? null, fn ($q, $x) => $q->where('bloom_level', $x))
            ->when($f['type'] ?? null, fn ($q, $x) => $q->where('question_type', $x))
            ->when($f['status'] ?? null, fn ($q, $x) => $q->where('status', $x))
            ->when($f['mine'] ?? null, fn ($q) => $q->where('owner_user_id', $u->id));
        $counts = (clone $q)->toBase()->reorder()->selectRaw('bloom_level, COUNT(*) n')->groupBy('bloom_level')->pluck('n', 'bloom_level');
        $items = $q->orderBy('grade_id')->orderBy('topic_id')->orderBy('external_id')->paginate(25)->withQueryString();
        $topics = ($f['grade_id'] ?? null) && ($f['subject_id'] ?? null)
            ? Topic::where('grade_id', $f['grade_id'])->where('subject_id', $f['subject_id'])->orderBy('id')->get() : collect();

        return view('bank.index', ['items' => $items, 'f' => $f, 'counts' => $counts, 'topics' => $topics,
            'grades' => Grade::with('level')->orderBy('number')->get(), 'subjects' => Subject::orderBy('name')->get(), 'teacherOnly' => $teacherOnly]);
    }

    public function show(Request $request, Question $question)
    {
        $this->authorizeView($request, $question);
        $question->load('currentVersion.options', 'currentVersion.answerKey', 'currentVersion.explanation', 'versions', 'reviews.reviewer', 'subject', 'grade', 'topic', 'level', 'curriculum', 'owner', 'source');

        return view('bank.show', ['q' => $question, 'v' => $question->currentVersion, 'canEdit' => $this->canEdit($request, $question)]);
    }

    public function create(Request $request)
    {
        return view('bank.form', $this->formData(null, $request));
    }

    public function edit(Request $request, Question $question)
    {
        abort_unless($this->canEdit($request, $question), 403);

        return view('bank.form', $this->formData($question, $request));
    }

    public function store(Request $request)
    {
        $u = $request->user();
        $teacher = session('role') === 'teacher';
        $payload = $this->payload($request, 'PB-'.($teacher ? 'GURU' : 'ED').'-'.strtoupper(Str::random(8)));
        $source = QuestionSource::where('code', $teacher ? 'teacher-import' : 'pluto-original')->firstOrFail();
        $q = $this->questions->upsert($payload, $source, $u, $teacher ? 'teacher' : 'curated', $teacher ? 'teacher:'.$u->id : 'platform', ['owner_user_id' => $u->id]);
        if ($request->boolean('submit_review')) {
            $this->questions->submitForReview($q->fresh(), $u);
        }

        return redirect()->route('bank.show', $q)->with('ok', 'Soal disimpan'.($request->boolean('submit_review') ? ' dan diajukan ke penelaah.' : ' sebagai draf.'));
    }

    public function update(Request $request, Question $question)
    {
        abort_unless($this->canEdit($request, $question), 403);
        $payload = $this->payload($request, $question->external_id);
        $this->questions->upsert($payload, $question->source, $request->user(), $question->origin, $question->tenant_scope);
        if ($request->boolean('submit_review') && in_array($question->fresh()->status, ['draft', 'rejected'])) {
            $this->questions->submitForReview($question->fresh(), $request->user());
        }

        return redirect()->route('bank.show', $question)->with('ok', 'Versi baru disimpan.');
    }

    public function submit(Request $request, Question $question)
    {
        abort_unless($this->canEdit($request, $question), 403);
        $this->questions->submitForReview($question, $request->user());

        return back()->with('ok', 'Soal diajukan ke antrean telaah.');
    }

    private function authorizeView(Request $request, Question $q): void
    {
        $u = $request->user();
        if (session('role') === 'teacher') {
            abort_unless(in_array($q->status, ['approved', 'published']) || $q->owner_user_id === $u->id, 404);
        }
    }

    private function canEdit(Request $request, Question $q): bool
    {
        $u = $request->user();
        if (in_array($q->status, ['in_review', 'archived'])) {
            return false;
        }

        return $u->hasRole('platform_admin') || (session('role') === 'editor' && $q->tenant_scope === 'platform') || $q->owner_user_id === $u->id;
    }

    private function formData(?Question $q, Request $request): array
    {
        $p = $q ? $this->questions->toPayload($q->currentVersion) : ['question_type' => 'single_choice', 'bloom_level' => 'C3', 'license_code' => 'original', 'options' => [], 'media' => []];
        $offer = SubjectOffering::where('is_active', true)->get(['subject_id', 'grade_id']);
        $topics = Topic::whereNotIn('id', Topic::whereNotNull('parent_id')->select('parent_id'))->whereIn('grade_id', $offer->pluck('grade_id'))->orderBy('id')->get(['id', 'subject_id', 'grade_id', 'code', 'name']);

        return ['q' => $q, 'p' => $p, 'grades' => Grade::with('level')->whereIn('id', $offer->pluck('grade_id'))->orderBy('number')->get(),
            'subjects' => Subject::whereIn('id', $offer->pluck('subject_id'))->orderBy('name')->get(), 'topics' => $topics, 'offer' => $offer,
            'curricula' => Curriculum::all(), 'gradeId' => $q?->grade_id ?? $request->query('grade_id'), 'subjectId' => $q?->subject_id ?? $request->query('subject_id'),
            'topicId' => $q?->topic_id, 'curriculumId' => $q?->curriculum_id];
    }

    /** Ubah isian formulir menjadi kontrak pluto-question-v1. */
    private function payload(Request $request, string $externalId): array
    {
        $d = $request->validate([
            'grade_id' => 'required|exists:grades,id', 'subject_id' => 'required|exists:subjects,id', 'topic_id' => 'required|exists:topics,id',
            'curriculum_id' => 'required|exists:curricula,id', 'question_type' => 'required|in:single_choice,true_false',
            'bloom_level' => 'required|in:'.implode(',', array_keys(QuestionValidator::BLOOM)), 'stem' => 'required|string|max:5000',
            'options' => 'array', 'options.*.text' => 'nullable|string|max:1000', 'options.*.image' => 'nullable|string', 'correct' => 'nullable|string',
            'tf_value' => 'nullable|in:true,false', 'media' => 'nullable|string',
            'summary' => 'required|string|max:2000', 'steps' => 'required|string|max:5000', 'learning_tip' => 'required|string|max:1000', 'common_mistakes' => 'nullable|string|max:2000',
            'reference_title' => 'required|string|max:255', 'reference_locator' => 'required|string|max:255',
            'source_title' => 'nullable|string|max:255', 'license_code' => 'required|in:'.implode(',', QuestionValidator::LICENSES), 'semester' => 'nullable|in:1,2',
        ], [], ['stem' => 'pertanyaan', 'summary' => 'ringkasan pembahasan', 'steps' => 'langkah penyelesaian', 'learning_tip' => 'tips belajar']);
        $grade = Grade::with('level')->find($d['grade_id']);
        $topic = Topic::find($d['topic_id']);
        $lines = fn ($s) => array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $s))));
        $options = [];
        $ids = ['A', 'B', 'C', 'D', 'E', 'F'];
        if ($d['question_type'] === 'single_choice') {
            $i = 0;
            foreach ($d['options'] ?? [] as $o) {
                $img = ! empty($o['image']) ? json_decode($o['image'], true) : null;
                if (trim((string) ($o['text'] ?? '')) === '' && ! $img) {
                    continue;
                }
                $options[] = array_filter(['id' => $ids[$i++], 'text' => trim((string) ($o['text'] ?? '')), 'image' => $img], fn ($x) => $x !== null);
            }
        }
        $media = json_decode($d['media'] ?? '[]', true) ?: [];

        return [
            'schema_version' => 'pluto-question-v1', 'external_id' => $externalId,
            'level_code' => $grade->level->code, 'grade_code' => $grade->code, 'subject_code' => Subject::find($d['subject_id'])->code,
            'curriculum_code' => Curriculum::find($d['curriculum_id'])->code, 'topic_code' => $topic->code,
            'question_type' => $d['question_type'], 'bloom_level' => $d['bloom_level'], 'semester' => $d['semester'] ?? null, 'assessment_track' => 'school',
            'stem' => $d['stem'], 'options' => $options, 'media' => $media ?: null,
            'answer_key' => $d['question_type'] === 'true_false' ? ['correct_value' => ($d['tf_value'] ?? 'true') === 'true'] : ['correct_option_ids' => [$d['correct'] ?? 'A']],
            'explanation' => ['summary' => $d['summary'], 'steps' => $lines($d['steps']), 'learning_tip' => $d['learning_tip'], 'common_mistakes' => $lines($d['common_mistakes'] ?? '') ?: null,
                'reference_type' => 'buku_teks', 'reference_title' => $d['reference_title'], 'reference_locator' => $d['reference_locator']],
            'source_title' => ($d['source_title'] ?? null) ?: 'Soal orisinal '.$request->user()->name, 'source_locator' => $topic->name,
            'license_code' => $d['license_code'], 'language_code' => 'id', 'source_kind' => 'original_practice', 'status_requested' => 'draft',
        ];
    }
}
