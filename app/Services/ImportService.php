<?php

namespace App\Services;

use App\Jobs\ProcessImportBatch;
use App\Models\AttemptAnswer;
use App\Models\ImportBatch;
use App\Models\ImportRow;
use App\Models\Question;
use App\Models\QuestionSetItem;
use App\Models\QuestionSource;
use App\Models\QuestionVersion;
use App\Models\User;
use App\Support\Audit;
use App\Support\DomainError;
use Illuminate\Support\Facades\DB;

/** Impor/ekspor pluto-question-v1: dry-run, laporan per baris, idempotensi external_id, rollback aman (§8). */
class ImportService
{
    public const REQUIRED = ['schema_version', 'external_id', 'level_code', 'grade_code', 'subject_code', 'curriculum_code', 'topic_code', 'question_type', 'bloom_level', 'stem', 'options_json', 'answer_key_json', 'explanation_json', 'source_title', 'source_locator', 'license_code', 'language_code', 'status_requested', 'source_kind'];
    public const OPTIONAL = ['level_name', 'grade_name', 'subject_name', 'topic_name', 'subtopic_code', 'semester', 'learning_outcome_code', 'assessment_track', 'tka_framework_year', 'exam_focus_tags_json', 'stimulus_external_id', 'media_json', 'score_max', 'time_seconds', 'tags_json', 'exam_name', 'exam_year', 'exam_academic_year', 'exam_paper_code', 'exam_question_number', 'official_source_url', 'source_page', 'publisher_name', 'rights_status', 'rights_basis_ref'];

    public static function columns(): array
    {
        return array_merge(self::REQUIRED, self::OPTIONAL);
    }

    public function __construct(private QuestionService $questions) {}

    /** Tahap pratinjau (dry-run): tidak menulis soal. */
    public function preview(string $path, string $filename, User $user, string $sourceCode = 'impor-editor'): ImportBatch
    {
        $size = filesize($path);
        if ($size === false || $size > config('bimbel.import_max_bytes')) {
            throw new DomainError('FILE_TOO_LARGE', 'Ukuran berkas melebihi batas.');
        }
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $head = file_get_contents($path, false, null, 0, 2048);
        if (! mb_check_encoding($head, 'UTF-8') || str_contains($head, "\0")) {
            throw new DomainError('INVALID_ENCODING', 'Berkas harus teks UTF-8.');
        }
        $format = $ext === 'json' ? 'json' : ($ext === 'csv' ? 'csv' : null);
        if (! $format) {
            throw new DomainError('UNSUPPORTED_FORMAT', 'Hanya CSV UTF-8 atau JSON pluto-question-v1.');
        }
        $stored = 'imports/'.now()->format('Ymd_His').'_'.bin2hex(random_bytes(4)).'.'.$format;
        \Storage::disk('local')->put($stored, file_get_contents($path));
        $batch = ImportBatch::create(['user_id' => $user->id, 'format' => $format, 'filename' => mb_substr($filename, 0, 200), 'file_hash' => hash_file('sha256', $path), 'stored_path' => $stored, 'status' => 'previewed']);

        $rows = $format === 'csv' ? $this->readCsv($path, $sourceCode) : $this->readJson($path, $sourceCode);
        $seen = [];
        $counts = ['create' => 0, 'update' => 0, 'skip' => 0, 'error' => 0];
        $validator = $this->questions->validator();
        foreach ($rows as [$rowNo, $payload, $parseErrors]) {
            $errors = $parseErrors;
            $warnings = [];
            $ext = $payload['external_id'] ?? null;
            if ($ext && isset($seen[$ext])) {
                $errors[] = ['code' => 'DUPLICATE_EXTERNAL_ID', 'field' => 'external_id', 'message' => "external_id sama dengan baris {$seen[$ext]}."];
            }
            if ($ext) {
                $seen[$ext] ??= $rowNo;
            }
            if (! $parseErrors) {
                $validator->validate($payload);
                $errors = array_merge($errors, $validator->errors);
                $warnings = $validator->warnings;
            }
            $action = 'error';
            $prev = null;
            if (! $errors) {
                $source = QuestionSource::where('tenant_scope', 'platform')->where('code', $payload['source_code'])->first();
                $existing = $source ? Question::where('tenant_scope', 'platform')->where('source_id', $source->id)->where('external_id', $ext)->first() : null;
                if (! $existing) {
                    $action = 'create';
                } else {
                    $before = $this->questions->toPayload($existing->currentVersion);
                    $action = $this->samePayload($before, $payload) ? 'skip' : 'update';
                    $prev = ['version_id' => $existing->current_version_id, 'status' => $existing->status];
                }
            }
            $counts[$action]++;
            $l = $validator->resolved;
            ImportRow::create(['batch_id' => $batch->id, 'row_no' => $rowNo, 'external_id' => $ext ? mb_substr($ext, 0, 96) : null, 'action' => $action,
                'errors' => array_merge($errors, array_map(fn ($w) => $w + ['warning' => true], $warnings)) ?: null,
                'preview' => ['path' => implode(' / ', array_filter([$payload['level_code'] ?? '', 'Kelas '.($payload['grade_code'] ?? ''), $payload['subject_code'] ?? '', $payload['curriculum_code'] ?? '', $payload['topic_code'] ?? '', ($payload['semester'] ?? '') ? 'Semester '.$payload['semester'] : 'Sepanjang tahun'])),
                    'type' => $payload['question_type'] ?? null, 'focus' => $payload['exam_focus_tags'] ?? [], 'source_kind' => $payload['source_kind'] ?? null,
                    'exam_year' => $payload['exam_year'] ?? null, 'rights' => $payload['rights_status'] ?? null, 'stem' => mb_substr((string) ($payload['stem'] ?? ''), 0, 140), 'prev' => $prev],
                'payload' => $action === 'error' ? null : $payload]);
        }
        $batch->update(['counts' => $counts + ['total' => array_sum($counts)]]);
        Audit::log('import.previewed', $batch, $counts, $user);

        return $batch;
    }

    private function samePayload(array $a, array $b): bool
    {
        $norm = fn ($p) => md5(json_encode([trim($p['stem'] ?? ''), $p['options'] ?? [], $p['answer_key'] ?? null, $p['explanation']['summary'] ?? '', $p['explanation']['steps'] ?? [], QuestionValidator::bloomFrom($p) ?? '', $p['topic_code'] ?? '', $p['source_title'] ?? '']));

        return $norm($a) === $norm($b);
    }

    /** CSV dibaca baris demi baris (streaming). Kolom *_json harus JSON sungguhan. */
    private function readCsv(string $path, string $sourceCode): \Generator
    {
        $fh = fopen($path, 'r');
        $header = fgetcsv($fh, 0, ',', '"', '');
        if (! $header) {
            throw new DomainError('EMPTY_FILE', 'Berkas kosong.');
        }
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);
        $header = array_map('trim', $header);
        $missing = array_diff(self::REQUIRED, $header);
        if ($missing) {
            fclose($fh);
            throw new DomainError('MISSING_COLUMNS', 'Kolom wajib tidak ada: '.implode(', ', $missing));
        }
        $rowNo = 1;
        while (($cells = fgetcsv($fh, 0, ',', '"', '')) !== false) {
            $rowNo++;
            if (count($cells) === 1 && trim((string) $cells[0]) === '') {
                continue;
            }
            $raw = [];
            foreach ($header as $i => $col) {
                $raw[$col] = isset($cells[$i]) ? trim($cells[$i]) : '';
            }
            $errors = [];
            $p = $raw;
            foreach (['options_json' => 'options', 'answer_key_json' => 'answer_key', 'explanation_json' => 'explanation', 'exam_focus_tags_json' => 'exam_focus_tags', 'media_json' => 'media', 'tags_json' => 'tags'] as $col => $key) {
                unset($p[$col]);
                $val = $raw[$col] ?? '';
                if ($val === '') {
                    $p[$key] = in_array($key, ['options', 'answer_key', 'explanation']) ? null : [];

                    continue;
                }
                $decoded = json_decode($val, true);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    $errors[] = ['code' => 'INVALID_JSON', 'field' => $col, 'message' => "$col bukan JSON yang sah (gunakan tanda kutip ganda, bukan string Python)."];
                } else {
                    $p[$key] = $decoded;
                }
            }
            $p['source_code'] = $sourceCode;
            yield [$rowNo, $p, $errors];
        }
        fclose($fh);
    }

    private function readJson(string $path, string $sourceCode): \Generator
    {
        $doc = json_decode(file_get_contents($path), true);
        if (! is_array($doc) || ($doc['schema_version'] ?? null) !== 'pluto-question-v1' || ! isset($doc['questions']) || ! is_array($doc['questions'])) {
            throw new DomainError('UNSUPPORTED_SCHEMA_VERSION', 'JSON harus objek {schema_version:"pluto-question-v1", source, questions[]}.');
        }
        $src = $doc['source']['code'] ?? $sourceCode;
        foreach ($doc['questions'] as $i => $q) {
            yield [$i + 1, (is_array($q) ? $q : []) + ['schema_version' => 'pluto-question-v1', 'source_code' => $src], is_array($q) ? [] : [['code' => 'INVALID_JSON', 'field' => 'questions', 'message' => 'Butir harus objek.']]];
        }
    }

    public function confirm(ImportBatch $batch, User $user): void
    {
        if ($batch->status !== 'previewed') {
            throw new DomainError('INVALID_STATUS', 'Batch sudah dikonfirmasi.');
        }
        $batch->update(['status' => 'queued', 'confirmed_at' => now()]);
        $n = $batch->rows()->whereIn('action', ['create', 'update'])->count();
        if ($n <= config('bimbel.import_sync_max_rows')) {
            $this->process($batch);
        } else {
            ProcessImportBatch::dispatch($batch->id);
        }
        Audit::log('import.confirmed', $batch, ['rows' => $n], $user);
    }

    /** Proses per chunk secara atomik; kegagalan satu baris tidak membatalkan baris lain. */
    public function process(ImportBatch $batch): void
    {
        $batch->update(['status' => 'processing']);
        $user = $batch->user;
        $ok = 0;
        $fail = 0;
        ImportRow::where('batch_id', $batch->id)->whereIn('action', ['create', 'update'])->whereNull('result')->orderBy('row_no')
            ->chunkById(200, function ($rows) use ($user, &$ok, &$fail) {
                foreach ($rows as $row) {
                    try {
                        DB::transaction(function () use ($row, $user) {
                            $p = $row->payload;
                            $source = QuestionSource::firstOrCreate(['tenant_scope' => 'platform', 'code' => $p['source_code']], ['name' => $p['source_title'] ?? $p['source_code'], 'license_code' => $p['license_code']]);
                            $q = $this->questions->upsert($p, $source, $user, 'import');
                            $row->update(['result' => $row->action === 'create' ? 'created' : 'updated', 'question_id' => $q->id, 'question_version_id' => $q->current_version_id]);
                        });
                        $ok++;
                    } catch (\Throwable $e) {
                        $row->update(['result' => 'failed', 'errors' => [['code' => $e instanceof DomainError ? $e->errorCode : 'PROCESSING_ERROR', 'field' => null, 'message' => mb_substr($e->getMessage(), 0, 300)]]]);
                        $fail++;
                    }
                }
            });
        $counts = $batch->counts ?? [];
        $batch->update(['status' => $fail && ! $ok ? 'failed' : 'completed', 'completed_at' => now(), 'counts' => $counts + ['processed' => $ok, 'failed' => $fail]]);
    }

    /** Rollback: entri yang belum dipakai attempt/set dihapus; yang sudah dipakai hanya diarsipkan. */
    public function rollback(ImportBatch $batch, User $user): array
    {
        if ($batch->status !== 'completed') {
            throw new DomainError('INVALID_STATUS', 'Hanya batch selesai yang dapat di-rollback.');
        }
        $stats = ['deleted' => 0, 'archived' => 0, 'reverted' => 0];
        DB::transaction(function () use ($batch, $user, &$stats) {
            foreach ($batch->rows()->whereIn('result', ['created', 'updated'])->get() as $row) {
                $q = Question::withTrashed()->find($row->question_id);
                $vid = $row->question_version_id;
                if (! $q) {
                    continue;
                }
                $used = AttemptAnswer::where('question_version_id', $vid)->exists() || QuestionSetItem::where('question_version_id', $vid)->exists();
                if ($used) {
                    $q->update(['status' => 'archived']);
                    $row->update(['result' => 'archived']);
                    $stats['archived']++;

                    continue;
                }
                if ($row->result === 'created') {
                    $q->versions()->get()->each(fn ($v) => $this->deleteVersion($v));
                    $q->tags()->delete();
                    DB::table('question_topic_map')->where('question_id', $q->id)->delete();
                    $q->forceDelete();
                    $stats['deleted']++;
                } else {
                    $prev = $row->preview['prev'] ?? null;
                    if ($prev && $prev['version_id'] !== $vid) {
                        $q->update(['current_version_id' => $prev['version_id'], 'status' => $prev['status']]);
                        $this->deleteVersion(QuestionVersion::find($vid));
                    }
                    $stats['reverted']++;
                }
                $row->update(['result' => 'rolled_back']);
            }
            $batch->update(['status' => 'rolled_back', 'rolled_back_at' => now()]);
        });
        Audit::log('import.rolled_back', $batch, $stats, $user);

        return $stats;
    }

    private function deleteVersion(?QuestionVersion $v): void
    {
        if (! $v) {
            return;
        }
        DB::table('question_reviews')->where('question_version_id', $v->id)->delete();
        DB::table('import_rows')->where('question_version_id', $v->id)->update(['question_version_id' => null]);
        $v->delete();
    }

    /** Ekspor CSV yang dapat diimpor ulang. Soal asli tanpa hak cleared tidak diekspor. */
    public function exportCsv($questions, $out): int
    {
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, self::columns(), ',', '"', '');
        $n = 0;
        foreach ($questions as $q) {
            $v = $q->currentVersion;
            if (! $v) {
                continue;
            }
            if ($q->source_kind === 'released_official_verbatim') {
                try {
                    $this->questions->assertRightsForPublish($v);
                } catch (DomainError) {
                    continue;
                }
            }
            fputcsv($out, $this->row($q, $v), ',', '"', '');
            $n++;
        }

        return $n;
    }

    public function row(Question $q, QuestionVersion $v): array
    {
        $p = $this->questions->toPayload($v);
        $j = fn ($x) => json_encode($x, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $map = [
            'schema_version' => 'pluto-question-v1', 'options_json' => $j($p['options'] ?? []), 'answer_key_json' => $j($p['answer_key']),
            'explanation_json' => $j($p['explanation']), 'exam_focus_tags_json' => $j($p['exam_focus_tags'] ?? []), 'tags_json' => $j($q->tags->pluck('tag')->all()),
            'media_json' => isset($p['media']) ? $j($p['media']) : '', 'status_requested' => 'in_review', 'level_name' => $q->level->name, 'grade_name' => $q->grade->name,
            'subject_name' => $q->subject->name, 'topic_name' => $q->topic->name, 'stimulus_external_id' => '', 'learning_outcome_code' => '',
            'subtopic_code' => '', 'rights_status' => '', 'rights_basis_ref' => '',
        ];

        return array_map(fn ($c) => (string) ($map[$c] ?? (is_array($p[$c] ?? null) ? $j($p[$c]) : ($p[$c] ?? ''))), self::columns());
    }
}
