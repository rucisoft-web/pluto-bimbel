<?php

namespace App\Services;

use App\Models\Curriculum;
use App\Models\EducationLevel;
use App\Models\ExamFocusFramework;
use App\Models\ExamFocusSubject;
use App\Models\Grade;
use App\Models\Subject;
use App\Models\Topic;

class Catalog
{
    private array $cache = [];

    public function level(string $code): ?EducationLevel
    {
        return $this->cache['level'][$code] ??= EducationLevel::where('code', strtoupper($code))->first();
    }

    public function grade(EducationLevel $level, string $code): ?Grade
    {
        return $this->cache['grade'][$level->id.'-'.$code] ??= Grade::where('level_id', $level->id)->where('code', $code)->first();
    }

    public function subject(string $code): ?Subject
    {
        return $this->cache['subject'][$code] ??= Subject::where('code', strtoupper($code))->first();
    }

    public function curriculum(string $code): ?Curriculum
    {
        return $this->cache['cur'][$code] ??= Curriculum::where('code', $code)->first();
    }

    public function topic(Subject $subject, Grade $grade, string $code): ?Topic
    {
        return $this->cache['topic'][$subject->id.'-'.$grade->id.'-'.$code] ??= Topic::where('subject_id', $subject->id)
            ->where('code', $code)->where(fn ($q) => $q->where('grade_id', $grade->id)->orWhereNull('grade_id'))
            ->orderByRaw('grade_id is null')->first();
    }

    /** Label fokus yang sah untuk jenjang/kelas/mapel (mis. legacy_usbn_sd hanya untuk SD). */
    public function allowedFocusCodes(int $levelId, int $gradeNumber, int $subjectId): array
    {
        $key = "$levelId-$gradeNumber-$subjectId";

        return $this->cache['focus'][$key] ??= ExamFocusSubject::query()
            ->join('exam_focus_frameworks as f', 'f.id', '=', 'exam_focus_subjects.focus_id')
            ->where('level_id', $levelId)->where('subject_id', $subjectId)
            ->where('grade_from', '<=', $gradeNumber)->where('grade_to', '>=', $gradeNumber)
            ->pluck('f.code')->unique()->values()->all();
    }

    public static function focusLabels(): array
    {
        static $labels;

        return $labels ??= ExamFocusFramework::pluck('display_label', 'code')->all();
    }

    public static function trackLabel(string $track): string
    {
        return ['school' => 'Sekolah', 'tka' => 'TKA 2026', 'tka_subject' => 'TKA 2026', 'legacy' => 'UN/USBN historis'][$track] ?? $track;
    }

    public static function bloomLabel(?string $b): string
    {
        return $b ? $b.' · '.(QuestionValidator::BLOOM[$b] ?? $b) : '—';
    }

    /** Kelas lencana per tingkat Bloom: C1–C2 berpikir tingkat rendah, C3–C4 menengah, C5–C6 HOTS. */
    public static function bloomBadge(?string $b): string
    {
        return ['C1' => 'b-gray', 'C2' => 'b-blue', 'C3' => 'b-green', 'C4' => 'b-yellow', 'C5' => 'b-purple', 'C6' => 'b-red'][$b] ?? 'b-gray';
    }

    public static function typeLabel(string $t): string
    {
        return ['single_choice' => 'Pilihan ganda', 'true_false' => 'Benar–salah'][$t] ?? $t;
    }

    public static function statusBadge(string $s): string
    {
        return ['draft' => 'b-gray', 'in_review' => 'b-yellow', 'approved' => 'b-blue', 'published' => 'b-green', 'archived' => 'b-gray', 'rejected' => 'b-red'][$s] ?? 'b-gray';
    }

    public static function statusLabel(string $s): string
    {
        return ['draft' => 'Draf', 'in_review' => 'Ditelaah', 'approved' => 'Disetujui', 'published' => 'Terbit', 'archived' => 'Arsip', 'rejected' => 'Ditolak'][$s] ?? $s;
    }

    public static function sourceKindLabel(string $k): string
    {
        return ['released_official_verbatim' => 'Soal asli rilis resmi', 'adapted_from_exam' => 'Adaptasi', 'original_practice' => 'Latihan orisinal'][$k] ?? $k;
    }
}
