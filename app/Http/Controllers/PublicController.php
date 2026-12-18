<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Question;
use App\Models\ReferenceBook;
use App\Models\Subject;
use App\Models\TeacherProfile;
use App\Models\TutoringOffer;
use App\Models\User;
use App\Services\AccountService;
use App\Services\ImportService;
use App\Services\TutoringService;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $stats = ['soal' => Question::whereIn('status', ['approved', 'published'])->count(), 'guru' => TeacherProfile::where('is_public', true)->count(),
            'buku' => ReferenceBook::published()->count(), 'les' => TutoringOffer::where('status', 'published')->count()];

        return view('public.home', ['stats' => $stats, 'offers' => TutoringOffer::where('status', 'published')->with('teacher.teacherProfile', 'subject', 'grades')->latest('published_at')->limit(6)->get()]);
    }

    public function guide()
    {
        $role = session('role');
        $focus = ['teacher' => 'guru', 'student' => 'siswa', 'guardian' => 'wali', 'editor' => 'konten', 'reviewer' => 'konten', 'platform_admin' => 'admin', 'finance' => 'admin'][$role] ?? 'mulai';

        return view('public.guide', ['sections' => \App\Support\Guide::sections(), 'focus' => $focus]);
    }

    public function tutors(Request $request)
    {
        $f = $request->only(['subject_id', 'grade', 'paid', 'q']);
        $offers = TutoringOffer::where('status', 'published')->with('teacher.teacherProfile', 'subject', 'grades')
            ->when($f['subject_id'] ?? null, fn ($q, $x) => $q->where('subject_id', $x))
            ->when($f['grade'] ?? null, fn ($q, $x) => $q->whereHas('grades', fn ($g) => $g->where('number', $x)))
            ->when(isset($f['paid']) && $f['paid'] !== '', fn ($q) => $q->where('is_paid', (bool) $f['paid']))
            ->when($f['q'] ?? null, fn ($q, $x) => $q->where(fn ($w) => $w->where('title', 'like', "%$x%")->orWhereHas('teacher', fn ($t) => $t->where('name', 'like', "%$x%"))))
            ->latest('published_at')->paginate(12)->withQueryString();
        $view = auth()->check() ? 'public.tutors-app' : 'public.tutors';

        return view($view, ['offers' => $offers, 'f' => $f, 'subjects' => Subject::whereIn('id', TutoringOffer::where('status', 'published')->select('subject_id'))->get()]);
    }

    public function tutor(string $slug)
    {
        $p = TeacherProfile::where('slug', $slug)->where('is_public', true)->with('user')->firstOrFail();
        $offers = TutoringOffer::where('teacher_id', $p->user_id)->where('status', 'published')->with('subject', 'grades')->get();

        return view('public.tutor', compact('p', 'offers'));
    }

    public function offer(TutoringOffer $offer)
    {
        abort_unless($offer->status === 'published' || auth()->id() === $offer->teacher_id, 404);
        $offer->load('teacher.teacherProfile', 'subject', 'grades');
        $u = auth()->user();
        $children = $u && $u->hasRole('guardian') ? AccountService::activeChildren($u) : collect();
        $myInquiry = $u ? $offer->inquiries()->where('student_user_id', $u->id)->latest()->first() : null;

        return view('public.offer', compact('offer', 'children', 'myInquiry'));
    }

    public function join(Request $request, TutoringOffer $offer, TutoringService $tutoring)
    {
        $tutoring->requestJoin($offer, $request->user(), $request->user(), $request->input('message'));

        return back()->with('ok', 'Permintaan bergabung terkirim ke guru.');
    }

    /** Templat CSV impor (UTF-8 dengan BOM agar terbaca benar di Excel). */
    public function template(string $file)
    {
        abort_unless(in_array($file, ['templat-soal.csv', 'contoh-soal.csv']), 404);
        $cols = ImportService::columns();
        $rows = [];
        if ($file === 'contoh-soal.csv') {
            $base = ['schema_version' => 'pluto-question-v1', 'level_code' => 'SMP', 'grade_code' => '9', 'subject_code' => 'MAT', 'curriculum_code' => 'K13-REV2018',
                'source_title' => 'Soal orisinal guru', 'source_locator' => 'Bab 5 Bangun Ruang', 'license_code' => 'original', 'language_code' => 'id', 'status_requested' => 'in_review', 'source_kind' => 'original_practice', 'semester' => '2'];
            $rows[] = $base + ['external_id' => 'CONTOH-001', 'topic_code' => 'MAT9-TABUNG', 'question_type' => 'single_choice', 'bloom_level' => 'C3',
                'stem' => 'Sebuah tabung berjari-jari 7 cm dan tinggi 10 cm. Volume tabung tersebut adalah … (π = 22/7)',
                'options_json' => json_encode([['id' => 'A', 'text' => '1.540 cm³'], ['id' => 'B', 'text' => '440 cm³'], ['id' => 'C', 'text' => '1.078 cm³'], ['id' => 'D', 'text' => '770 cm³']], JSON_UNESCAPED_UNICODE),
                'answer_key_json' => json_encode(['correct_option_ids' => ['A']]),
                'explanation_json' => json_encode(['summary' => 'V = πr²t = 22/7 × 49 × 10 = 1.540 cm³.', 'steps' => ['Tulis rumus V = πr²t.', 'r² = 49.', '22/7 × 49 = 154.', '154 × 10 = 1.540 cm³.'], 'learning_tip' => 'Pilih π = 22/7 bila jari-jari kelipatan 7.', 'reference_type' => 'buku_teks', 'reference_title' => 'Matematika SMP Kelas IX', 'reference_locator' => 'Bab 5 Tabung'], JSON_UNESCAPED_UNICODE)];
            $rows[] = $base + ['external_id' => 'CONTOH-002', 'topic_code' => 'MAT9-BOLA', 'question_type' => 'true_false', 'bloom_level' => 'C2',
                'stem' => 'Luas permukaan bola sama dengan empat kali luas lingkaran yang berjari-jari sama.', 'options_json' => '[]', 'answer_key_json' => json_encode(['correct_value' => true]),
                'explanation_json' => json_encode(['summary' => 'L = 4πr², yaitu 4 × luas lingkaran πr².', 'steps' => ['Luas lingkaran = πr².', 'Luas permukaan bola = 4πr².'], 'learning_tip' => 'Ingat: bola = 4 lingkaran besar.', 'reference_type' => 'buku_teks', 'reference_title' => 'Matematika SMP Kelas IX', 'reference_locator' => 'Bab 5 Bola'], JSON_UNESCAPED_UNICODE)];
        }

        return response()->streamDownload(function () use ($cols, $rows) {
            $o = fopen('php://output', 'w');
            fwrite($o, "\xEF\xBB\xBF");
            fputcsv($o, $cols, ',', '"', '');
            foreach ($rows as $r) {
                fputcsv($o, array_map(fn ($c) => $r[$c] ?? '', $cols), ',', '"', '');
            }
            fclose($o);
        }, $file, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
