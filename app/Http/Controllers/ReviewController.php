<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\QuestionFlag;
use App\Models\QuestionVersion;
use App\Models\Subject;
use App\Services\AssessmentService;
use App\Services\QuestionService;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public const CHECKLIST = [
        'key' => 'Kunci jawaban benar dan tunggal',
        'explanation' => 'Pembahasan runtut dan sesuai kunci',
        'bloom' => 'Level Bloom sesuai kata kerja operasional',
        'topic' => 'Topik dan kelas sesuai kurikulum',
        'language' => 'Bahasa jelas, tidak ambigu',
        'media' => 'Gambar jelas dan memiliki teks alternatif',
        'rights' => 'Sumber dan lisensi jelas (bukan salinan naskah)',
    ];

    public function __construct(private QuestionService $questions) {}

    public function index(Request $request)
    {
        $f = $request->only(['subject_id', 'bloom', 'origin']);
        $q = Question::where('status', 'in_review')->with('currentVersion:id,question_id,stem,media_json,created_at', 'subject', 'grade', 'topic', 'owner')
            ->when($f['subject_id'] ?? null, fn ($q, $x) => $q->where('subject_id', $x))
            ->when($f['bloom'] ?? null, fn ($q, $x) => $q->where('bloom_level', $x))
            ->when($f['origin'] ?? null, fn ($q, $x) => $q->where('origin', $x));
        $items = $q->orderBy('updated_at')->paginate(25)->withQueryString();

        return view('review.index', ['items' => $items, 'f' => $f, 'subjects' => Subject::orderBy('name')->get(),
            'total' => Question::where('status', 'in_review')->count(), 'approvedWaiting' => Question::where('status', 'approved')->count()]);
    }

    public function show(Question $question)
    {
        $question->load('currentVersion.options', 'currentVersion.answerKey', 'currentVersion.explanation', 'versions', 'reviews.reviewer', 'subject', 'grade', 'topic', 'level', 'owner');
        $prev = $question->versions->where('id', '!=', $question->current_version_id)->sortByDesc('version_no')->first();
        $next = Question::where('status', 'in_review')->where('id', '!=', $question->id)->orderBy('updated_at')->value('id');

        return view('review.show', ['q' => $question, 'v' => $question->currentVersion, 'prev' => $prev, 'next' => $next, 'checklist' => self::CHECKLIST,
            'e' => app(AssessmentService::class)->explanationArray($question->currentVersion)]);
    }

    public function approve(Request $request, Question $question)
    {
        $d = $request->validate(['checks' => 'array', 'notes' => 'nullable|string|max:2000', 'publish' => 'boolean']);
        $missing = array_diff(array_keys(self::CHECKLIST), array_keys($d['checks'] ?? []));
        if (empty($question->currentVersion->media_json)) {
            $missing = array_diff($missing, ['media']);
        }
        if ($missing) {
            return back()->with('err', 'Centang semua butir daftar periksa sebelum menyetujui.');
        }
        $this->questions->approve($question, $request->user(), array_keys($d['checks']), $d['notes'] ?? null);
        if ($request->boolean('publish')) {
            $this->questions->publish($question->fresh(), $request->user());
        }

        return $this->next($question, 'Soal disetujui'.($request->boolean('publish') ? ' dan diterbitkan.' : '.'));
    }

    public function reject(Request $request, Question $question)
    {
        $d = $request->validate(['notes' => 'required|string|min:10|max:2000', 'checks' => 'array'], ['notes.required' => 'Tuliskan alasan penolakan agar penulis dapat merevisi.']);
        $this->questions->reject($question, $request->user(), $d['notes'], array_keys($d['checks'] ?? []));

        return $this->next($question, 'Soal dikembalikan ke penulis untuk revisi.');
    }

    public function publish(Request $request, Question $question)
    {
        $this->questions->publish($question, $request->user());

        return back()->with('ok', 'Soal diterbitkan.');
    }

    private function next(Question $q, string $msg)
    {
        $next = Question::where('status', 'in_review')->where('id', '!=', $q->id)->orderBy('updated_at')->first();

        return $next ? redirect()->route('review.show', $next)->with('ok', $msg.' Lanjut ke butir berikutnya.') : redirect()->route('review.index')->with('ok', $msg);
    }

    public function flags(Request $request)
    {
        $flags = QuestionFlag::with('version.question.topic', 'user')->orderByRaw("status = 'open' desc")->latest()->paginate(25);

        return view('review.flags', compact('flags'));
    }

    public function resolveFlag(Request $request, QuestionFlag $flag)
    {
        $d = $request->validate(['resolution' => 'required|string|max:500', 'status' => 'required|in:resolved,dismissed']);
        $flag->update($d);
        $flag->user?->inbox()->create(['title' => 'Laporan soal ditindaklanjuti', 'body' => $d['resolution'], 'from_user_id' => $request->user()->id]);

        return back()->with('ok', 'Laporan ditutup.');
    }
}
