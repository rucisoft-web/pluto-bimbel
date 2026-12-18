<?php

namespace App\Services;

use App\Models\OfficialExamArchive;
use Normalizer;

/**
 * Validasi kontrak pluto-question-v1 (§5, §8). Dipakai bersama oleh editor, API dan importer.
 * Masukan: payload ter-normalisasi (options/answer_key/explanation sudah berupa array).
 */
class QuestionValidator
{
    public const LICENSES = ['original', 'cc-by-4.0', 'cc-by-sa-4.0', 'gov-release', 'licensed'];
    public const SOURCE_KINDS = ['released_official_verbatim', 'adapted_from_exam', 'original_practice'];
    public const EXAM_FIELDS = ['exam_name', 'exam_year', 'exam_academic_year', 'exam_paper_code', 'exam_question_number', 'official_source_url', 'source_page', 'publisher_name'];

    public array $errors = [];
    public array $warnings = [];
    public array $resolved = [];

    public function __construct(private Catalog $catalog) {}

    public const BLOOM = ['C1' => 'Mengingat', 'C2' => 'Memahami', 'C3' => 'Menerapkan', 'C4' => 'Menganalisis', 'C5' => 'Mengevaluasi', 'C6' => 'Mencipta'];

    /** Level Bloom dari kolom bloom_level atau tag "bloom:Cx". Kolom lama difficulty diabaikan. */
    public static function bloomFrom(array $p): ?string
    {
        $b = strtoupper(trim((string) ($p['bloom_level'] ?? '')));
        if ($b === '') {
            foreach ((array) ($p['tags'] ?? []) as $t) {
                if (preg_match('/^bloom:(C[1-6])$/i', trim((string) $t), $m)) {
                    return strtoupper($m[1]);
                }
            }

            return null;
        }

        return $b;
    }

    public function validate(array $p): bool
    {
        $this->errors = $this->warnings = $this->resolved = [];
        $p['bloom_level'] = self::bloomFrom($p);

        foreach (['stem'] as $f) {
            if (isset($p[$f]) && is_string($p[$f]) && class_exists(Normalizer::class)) {
                $p[$f] = Normalizer::normalize($p[$f], Normalizer::FORM_C);
            }
        }

        if (($p['schema_version'] ?? 'pluto-question-v1') !== 'pluto-question-v1') {
            $this->err('UNSUPPORTED_SCHEMA_VERSION', 'schema_version', 'Hanya pluto-question-v1 yang diterima.');
        }
        foreach (['external_id', 'level_code', 'grade_code', 'subject_code', 'curriculum_code', 'topic_code', 'question_type', 'bloom_level', 'stem', 'source_title', 'source_locator', 'license_code', 'language_code', 'source_kind'] as $f) {
            if (! isset($p[$f]) || trim((string) $p[$f]) === '') {
                $this->err('REQUIRED_FIELD', $f, "Kolom $f wajib diisi.");
            }
        }

        $this->catalogChecks($p);
        $this->typeChecks($p);
        $this->explanationChecks($p);
        $this->metaChecks($p);
        $this->provenanceChecks($p);
        $this->safetyChecks($p);

        $this->resolved['stem'] = $p['stem'] ?? null;

        return empty($this->errors);
    }

    private function catalogChecks(array $p): void
    {
        $level = isset($p['level_code']) ? $this->catalog->level((string) $p['level_code']) : null;
        if (! $level) {
            $this->err('LEVEL_NOT_FOUND', 'level_code', 'Jenjang tidak ditemukan di katalog.');

            return;
        }
        $grade = isset($p['grade_code']) ? $this->catalog->grade($level, (string) $p['grade_code']) : null;
        if (! $grade) {
            $this->err('GRADE_NOT_IN_LEVEL', 'grade_code', 'Kelas tidak sah untuk jenjang '.$level->code.'.');
        }
        $subject = isset($p['subject_code']) ? $this->catalog->subject((string) $p['subject_code']) : null;
        if (! $subject) {
            $this->err('SUBJECT_NOT_FOUND', 'subject_code', 'Mata pelajaran tidak ditemukan.');
        }
        $cur = isset($p['curriculum_code']) ? $this->catalog->curriculum((string) $p['curriculum_code']) : null;
        if (! $cur) {
            $this->err('CURRICULUM_NOT_FOUND', 'curriculum_code', 'Kurikulum tidak ditemukan.');
        }
        if (! $grade || ! $subject) {
            return;
        }
        $offered = \App\Models\SubjectOffering::where('subject_id', $subject->id)->where('grade_id', $grade->id)->where('is_active', true)->exists();
        if (! $offered) {
            $this->err('SUBJECT_NOT_OFFERED', 'subject_code', "Mapel {$subject->code} tidak aktif untuk kelas {$grade->code}.");
        }
        $topic = isset($p['topic_code']) ? $this->catalog->topic($subject, $grade, (string) $p['topic_code']) : null;
        if (! $topic) {
            $this->err('TOPIC_NOT_FOUND', 'topic_code', 'Topik tidak ditemukan untuk mapel dan kelas ini (importer tidak membuat topik baru).');
        }
        $subtopic = null;
        if (! empty($p['subtopic_code']) && $topic) {
            $subtopic = \App\Models\Topic::where('parent_id', $topic->id)->where('code', $p['subtopic_code'])->first();
            if (! $subtopic) {
                $this->err('TOPIC_NOT_FOUND', 'subtopic_code', 'Subtopik tidak ditemukan di bawah topik.');
            }
        }
        // Nama opsional harus selaras dengan kode.
        foreach (['level_name' => $level->name, 'subject_name' => $subject->name, 'topic_name' => $topic?->name, 'grade_name' => $grade->name] as $f => $real) {
            if (! empty($p[$f]) && $real !== null && mb_strtolower(trim($p[$f])) !== mb_strtolower($real)) {
                $this->err('CATALOG_LABEL_MISMATCH', $f, "Nama \"{$p[$f]}\" tidak cocok dengan kode (seharusnya \"$real\").");
            }
        }
        $this->resolved += [
            'level_id' => $level->id, 'grade_id' => $grade->id, 'grade_number' => $grade->number, 'subject_id' => $subject->id,
            'curriculum_id' => $cur?->id, 'topic_id' => $topic?->id, 'subtopic_id' => $subtopic?->id,
        ];

        $tags = $p['exam_focus_tags'] ?? [];
        if (! is_array($tags)) {
            $this->err('INVALID_EXAM_FOCUS', 'exam_focus_tags_json', 'exam_focus_tags_json harus array JSON.');
        } else {
            $allowed = $this->catalog->allowedFocusCodes($level->id, $grade->number, $subject->id);
            foreach ($tags as $tag) {
                if (! in_array($tag, $allowed, true)) {
                    $this->err('INVALID_EXAM_FOCUS', 'exam_focus_tags_json', "Label fokus \"$tag\" tidak sah untuk {$level->code} kelas {$grade->code} {$subject->name}.");
                }
            }
            $this->resolved['exam_focus_tags'] = array_values(array_unique($tags));
        }
    }

    private function typeChecks(array $p): void
    {
        $type = $p['question_type'] ?? null;
        if (! in_array($type, ['single_choice', 'true_false'], true)) {
            $this->err('UNSUPPORTED_QUESTION_TYPE', 'question_type', 'Versi awal hanya menerima single_choice dan true_false.');

            return;
        }
        $options = $p['options'] ?? null;
        $key = $p['answer_key'] ?? null;
        if (! is_array($options)) {
            $this->err('INVALID_OPTIONS', 'options_json', 'options_json harus array JSON.');

            return;
        }
        if (! is_array($key)) {
            $this->err('INVALID_KEY', 'answer_key_json', 'answer_key_json harus objek JSON.');

            return;
        }
        if ($type === 'single_choice') {
            if (count($options) < 2 || count($options) > 6) {
                $this->err('INVALID_OPTIONS', 'options_json', 'Pilihan ganda memerlukan 2–6 opsi.');
            }
            $ids = [];
            $texts = [];
            foreach ($options as $o) {
                $hasImg = is_array($o) && ! empty($o['image']);
                if (! is_array($o) || ! isset($o['id']) || (trim((string) ($o['text'] ?? '')) === '' && ! $hasImg) || ! preg_match('/^[A-Z0-9]{1,4}$/', (string) $o['id'])) {
                    $this->err('INVALID_OPTIONS', 'options_json', 'Setiap opsi wajib {id,text} (teks boleh kosong bila opsi bergambar); id huruf/angka 1–4 karakter.');

                    continue;
                }
                $ids[] = (string) $o['id'];
                $texts[] = mb_strtolower(trim((string) ($o['text'] ?? ''))).'|'.(is_array($o['image'] ?? null) ? ($o['image']['url'] ?? $o['image']['asset_id'] ?? '') : '');
                if ($hasImg) {
                    $this->imageCheck($o['image'], 'options_json', 'opsi '.$o['id']);
                }
            }
            if (count($ids) !== count(array_unique($ids)) || count($texts) !== count(array_unique($texts))) {
                $this->err('INVALID_OPTIONS', 'options_json', 'ID dan teks opsi harus unik.');
            }
            $correct = $key['correct_option_ids'] ?? null;
            if (! is_array($correct) || count($correct) !== 1 || ! in_array((string) $correct[0], $ids, true)) {
                $this->err('INVALID_KEY', 'answer_key_json', 'Kunci pilihan ganda harus tepat satu ID opsi yang ada.');
            }
            if (array_key_exists('correct_value', $key)) {
                $this->err('INVALID_KEY', 'answer_key_json', 'Kunci pilihan ganda tidak boleh memuat correct_value.');
            }
        } else {
            if (count($options) !== 0) {
                $this->err('INVALID_OPTIONS', 'options_json', 'Soal benar–salah harus memiliki options_json [].');
            }
            // false adalah kunci yang sah; hanya boolean sejati yang diterima.
            if (! array_key_exists('correct_value', $key) || ! is_bool($key['correct_value'])) {
                $this->err('INVALID_KEY', 'answer_key_json', 'Kunci benar–salah harus {"correct_value":true} atau {"correct_value":false}.');
            }
            if (isset($key['correct_option_ids'])) {
                $this->err('INVALID_KEY', 'answer_key_json', 'Kunci benar–salah tidak memakai correct_option_ids.');
            }
        }
    }

    private function explanationChecks(array $p): void
    {
        $e = $p['explanation'] ?? null;
        if (! is_array($e) || trim((string) ($e['summary'] ?? '')) === '' || empty($e['steps']) || ! is_array($e['steps'])) {
            $this->err('MISSING_EXPLANATION', 'explanation_json', 'Pembahasan wajib memuat summary dan steps[].');

            return;
        }
        foreach ($e['steps'] as $s) {
            if (! is_string($s) || trim($s) === '') {
                $this->err('MISSING_EXPLANATION', 'explanation_json', 'Setiap langkah pembahasan harus teks.');
                break;
            }
        }
        foreach (['reference_type', 'reference_title', 'reference_locator'] as $f) {
            if (trim((string) ($e[$f] ?? '')) === '') {
                $this->err('MISSING_REFERENCE', 'explanation_json', "Pembahasan wajib memuat $f.");
            }
        }
        if (trim((string) ($e['learning_tip'] ?? '')) === '') {
            $this->err('MISSING_EXPLANATION', 'explanation_json', 'Pembahasan wajib memuat learning_tip.');
        }
        if (isset($e['common_mistakes']) && ! is_array($e['common_mistakes'])) {
            $this->err('MISSING_EXPLANATION', 'explanation_json', 'common_mistakes harus array.');
        }
        $stem = mb_strtolower((string) ($p['stem'] ?? ''));
        $summary = mb_strtolower(trim((string) $e['summary']));
        if (mb_strlen($summary) >= 20 && str_contains($stem, $summary)) {
            $this->err('EXPLANATION_LEAK', 'stem', 'Teks pembahasan muncul di dalam soal.');
        }
    }

    public const MEDIA_PLACEMENTS = ['stem', 'explanation'];

    /** Gambar: {url|asset_id, alt, placement?, caption?}. URL hanya https:// atau /media/… (aset lokal). */
    private function imageCheck(mixed $img, string $field, string $label): void
    {
        if (! is_array($img) || (empty($img['url']) && empty($img['asset_id']))) {
            $this->err('INVALID_MEDIA', $field, "Gambar pada $label wajib memiliki url atau asset_id.");

            return;
        }
        if (! empty($img['url']) && ! preg_match('#^(https://|/media/)#', (string) $img['url'])) {
            $this->err('INVALID_MEDIA', $field, "URL gambar pada $label harus https:// atau /media/….");
        }
        if (! empty($img['url']) && preg_match('#\.(exe|js|php|html?)($|\?)#i', (string) $img['url'])) {
            $this->err('INVALID_MEDIA', $field, "Berkas gambar pada $label tidak diizinkan.");
        }
        if (trim((string) ($img['alt'] ?? '')) === '') {
            $this->err('MEDIA_ALT_REQUIRED', $field, "Gambar pada $label wajib memiliki teks alternatif (alt) untuk aksesibilitas.");
        }
    }

    private function mediaChecks(array $p): void
    {
        $media = $p['media'] ?? null;
        if ($media === null || $media === '' || $media === []) {
            return;
        }
        if (! is_array($media) || ! array_is_list($media)) {
            $this->err('INVALID_MEDIA', 'media_json', 'media_json harus array JSON berisi gambar.');

            return;
        }
        if (count($media) > 6) {
            $this->err('INVALID_MEDIA', 'media_json', 'Maksimal 6 gambar per soal.');
        }
        foreach ($media as $i => $m) {
            $this->imageCheck($m, 'media_json', 'media #'.($i + 1));
            if (isset($m['placement']) && ! in_array($m['placement'], self::MEDIA_PLACEMENTS, true)) {
                $this->err('INVALID_MEDIA', 'media_json', 'placement gambar harus stem atau explanation.');
            }
        }
    }

    private function metaChecks(array $p): void
    {
        $this->mediaChecks($p);
        if ($p['bloom_level'] !== null && $p['bloom_level'] !== '') {
            if (! isset(self::BLOOM[$p['bloom_level']])) {
                $this->err('INVALID_BLOOM_LEVEL', 'bloom_level', 'bloom_level harus salah satu dari C1, C2, C3, C4, C5, atau C6.');
            } else {
                $this->resolved['bloom_level'] = $p['bloom_level'];
            }
        }
        if (isset($p['semester']) && $p['semester'] !== '' && $p['semester'] !== null && ! in_array((string) $p['semester'], ['1', '2'], true)) {
            $this->err('INVALID_SEMESTER', 'semester', 'semester harus 1, 2, atau kosong.');
        }
        if (isset($p['license_code']) && ! in_array($p['license_code'], self::LICENSES, true)) {
            $this->err('LICENSE_UNCLEAR', 'license_code', 'Kode lisensi tidak dikenal; kolom kosong tidak berarti izin.');
        }
        $status = $p['status_requested'] ?? 'draft';
        if ($status === 'published') {
            $this->err('STATUS_NOT_ALLOWED', 'status_requested', 'Status published tidak dapat diminta lewat impor.');
        } elseif (! in_array($status, ['draft', 'in_review', 'approved', ''], true)) {
            $this->err('STATUS_NOT_ALLOWED', 'status_requested', 'status_requested harus draft atau in_review.');
        }
        $this->resolved['status'] = in_array($status, ['in_review', 'approved'], true) ? 'in_review' : 'draft';
        if ($status === 'approved') {
            $this->warnings[] = ['code' => 'APPROVAL_REQUIRES_REVIEW', 'field' => 'status_requested', 'message' => 'Permintaan approved dimasukkan ke antrean telaah.'];
        }
        $track = $p['assessment_track'] ?? 'school';
        if (! in_array($track ?: 'school', ['school', 'tka_subject'], true)) {
            $this->err('INVALID_TRACK', 'assessment_track', 'assessment_track harus school atau tka_subject.');
        }
        if (! empty($p['tka_framework_year']) && ($track ?: 'school') !== 'tka_subject') {
            $this->err('INVALID_TRACK', 'tka_framework_year', 'tka_framework_year hanya untuk assessment_track=tka_subject.');
        }
        foreach (['score_max', 'time_seconds'] as $f) {
            if (isset($p[$f]) && $p[$f] !== '' && $p[$f] !== null && (! is_numeric($p[$f]) || (int) $p[$f] < 1 || (int) $p[$f] != $p[$f])) {
                $this->err('INVALID_NUMBER', $f, "$f harus bilangan bulat positif.");
            }
        }
        if (isset($p['language_code']) && ! preg_match('/^[a-z]{2}(-[A-Z]{2})?$/', (string) $p['language_code'])) {
            $this->err('INVALID_LANGUAGE', 'language_code', 'language_code harus kode bahasa, mis. id atau en.');
        }
    }

    private function provenanceChecks(array $p): void
    {
        $kind = $p['source_kind'] ?? null;
        if (! in_array($kind, self::SOURCE_KINDS, true)) {
            if ($kind) {
                $this->err('INVALID_SOURCE_KIND', 'source_kind', 'source_kind tidak dikenal.');
            }

            return;
        }
        $levelCode = strtoupper((string) ($p['level_code'] ?? ''));
        if ($kind === 'original_practice') {
            foreach (self::EXAM_FIELDS as $f) {
                if (! empty($p[$f])) {
                    $this->err('EXAM_ITEM_MISMATCH', $f, 'Latihan orisinal tidak boleh memuat metadata ujian asli.');
                    break;
                }
            }

            return;
        }
        if (empty($p['exam_name']) || empty($p['exam_year'])) {
            $this->err('EXAM_YEAR_MISSING', 'exam_year', 'Soal asli/adaptasi wajib menyebut exam_name dan exam_year.');
        }
        if (! empty($p['exam_name'])) {
            if (! in_array($p['exam_name'], ['UN', 'USBN'], true)) {
                $this->err('EXAM_ITEM_MISMATCH', 'exam_name', 'exam_name harus UN atau USBN.');
            } elseif ($p['exam_name'] === 'USBN' && $levelCode !== 'SD') {
                $this->err('EXAM_ITEM_MISMATCH', 'exam_name', 'Label USBN hanya untuk arsip SD.');
            } elseif ($p['exam_name'] === 'UN' && $levelCode === 'SD') {
                $this->err('EXAM_ITEM_MISMATCH', 'exam_name', 'Arsip SD memakai label USBN, bukan UN.');
            }
        }
        if (! empty($p['official_source_url']) && ! preg_match('#^https://[^\s<>"]+$#i', $p['official_source_url'])) {
            $this->err('UNSAFE_URL', 'official_source_url', 'URL sumber harus https dan aman.');
        }
        if ($kind !== 'released_official_verbatim') {
            return;
        }
        foreach (['exam_academic_year', 'exam_paper_code', 'exam_question_number', 'official_source_url', 'source_page', 'publisher_name'] as $f) {
            if (empty($p[$f])) {
                $this->err('OFFICIAL_SOURCE_UNVERIFIED', $f, "Soal asli wajib memuat $f.");
            }
        }
        if (! empty($p['exam_academic_year']) && ! preg_match('/^(\d{4})\/(\d{4})$/', $p['exam_academic_year'], $m)) {
            $this->err('EXAM_YEAR_MISSING', 'exam_academic_year', 'Format tahun pelajaran YYYY/YYYY.');
        }
        if (empty($this->errors) && isset($this->resolved['subject_id'])) {
            $archive = OfficialExamArchive::where('exam_name', $p['exam_name'])->where('exam_year', (int) $p['exam_year'])
                ->where('academic_year', $p['exam_academic_year'])->where('level_id', $this->resolved['level_id'])
                ->where('subject_id', $this->resolved['subject_id'])->where('paper_code', $p['exam_paper_code'])->first();
            if (! $archive) {
                $this->err('OFFICIAL_SOURCE_UNVERIFIED', 'official_source_url', 'Tidak ada arsip resmi terverifikasi yang cocok (ujian, tahun, jenjang, mapel, paket).');
            } else {
                $this->resolved['archive_id'] = $archive->id;
                $rights = $archive->latestRights;
                if (! $rights || $rights->status !== 'cleared') {
                    $this->warnings[] = ['code' => 'RIGHTS_NOT_CLEARED', 'field' => 'rights_status', 'message' => 'Hak pakai arsip belum cleared; soal tidak dapat diterbitkan/diekspor.'];
                }
            }
        }
        if (($p['rights_status'] ?? null) === 'cleared') {
            $this->warnings[] = ['code' => 'RIGHTS_CLAIM_ONLY', 'field' => 'rights_status', 'message' => 'rights_status dari berkas hanya klaim; keputusan dibuat penelaah.'];
        }
    }

    private function safetyChecks(array $p): void
    {
        $texts = [(string) ($p['stem'] ?? '')];
        foreach (($p['options'] ?? []) as $o) {
            $texts[] = is_array($o) ? (string) ($o['text'] ?? '') : '';
        }
        $e = $p['explanation'] ?? [];
        if (is_array($e)) {
            $texts[] = (string) ($e['summary'] ?? '');
            foreach (($e['steps'] ?? []) as $s) {
                $texts[] = is_string($s) ? $s : '';
            }
        }
        foreach ($texts as $t) {
            if (preg_match('/<\s*(script|iframe|object|embed|style)|\bon\w+\s*=|javascript:/i', $t)) {
                $this->err('UNSAFE_CONTENT', 'stem', 'Konten memuat HTML/skrip yang tidak aman.');
                break;
            }
            if (preg_match('/\\\\(input|include|write18|openout)/', $t)) {
                $this->err('UNSAFE_CONTENT', 'stem', 'LaTeX memuat perintah yang tidak diizinkan.');
                break;
            }
        }
        $loc = (string) (($p['explanation']['reference_locator'] ?? '') ?? '');
        if (preg_match('#^[a-z]+:#i', $loc) && ! preg_match('#^https://#i', $loc)) {
            $this->err('UNSAFE_URL', 'explanation_json', 'reference_locator berupa URL harus https.');
        }
    }

    private function err(string $code, string $field, string $message): void
    {
        $this->errors[] = compact('code', 'field', 'message');
    }

    public function errorCodes(): array
    {
        return array_values(array_unique(array_column($this->errors, 'code')));
    }
}
