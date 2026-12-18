<?php

namespace App\Services;

use App\Models\FeatureFlag;
use App\Models\Question;
use App\Models\QuestionAnswerKey;
use App\Models\QuestionExplanation;
use App\Models\QuestionOption;
use App\Models\QuestionProvenance;
use App\Models\QuestionReview;
use App\Models\QuestionSource;
use App\Models\QuestionTag;
use App\Models\QuestionVersion;
use App\Models\User;
use App\Support\Audit;
use App\Support\DomainError;
use Illuminate\Support\Facades\DB;

/** Bank soal: versi, alur draft → in_review → approved → published → archived (§5). */
class QuestionService
{
    public function __construct(private QuestionValidator $validator) {}

    public function validator(): QuestionValidator
    {
        return $this->validator;
    }

    /** Membuat soal baru atau versi baru dari payload pluto-question-v1. */
    public function upsert(array $payload, QuestionSource $source, ?User $actor, string $origin = 'curated', ?string $tenantScope = 'platform', array $extra = []): Question
    {
        if (! $this->validator->validate($payload)) {
            throw new DomainError('VALIDATION_FAILED', 'Soal tidak valid: '.implode(', ', $this->validator->errorCodes()), 422, $this->validator->errors);
        }
        $r = $this->validator->resolved;

        return DB::transaction(function () use ($payload, $source, $actor, $origin, $tenantScope, $r, $extra) {
            $q = Question::where('tenant_scope', $tenantScope)->where('source_id', $source->id)->where('external_id', $payload['external_id'])->first();
            $attrs = [
                'level_id' => $r['level_id'], 'grade_id' => $r['grade_id'], 'subject_id' => $r['subject_id'],
                'curriculum_id' => $r['curriculum_id'], 'topic_id' => $r['topic_id'], 'subtopic_id' => $r['subtopic_id'] ?? null,
                'assessment_track' => ($payload['assessment_track'] ?? '') ?: 'school',
                'tka_framework_year' => ($payload['tka_framework_year'] ?? null) ?: null,
                'semester' => ($payload['semester'] ?? null) ?: null,
                'question_type' => $payload['question_type'], 'bloom_level' => $r['bloom_level'],
                'source_kind' => $payload['source_kind'], 'language_code' => $payload['language_code'] ?? 'id',
                'template_family_id' => ($payload['template_family_id'] ?? null) ?: null,
            ] + $extra;

            if (! $q) {
                $q = Question::create($attrs + [
                    'tenant_scope' => $tenantScope, 'source_id' => $source->id, 'external_id' => $payload['external_id'],
                    'owner_user_id' => $actor?->id, 'status' => $r['status'], 'origin' => $origin,
                ]);
                $v = $this->writeVersion($q, $payload, $r, 1, $actor, 'Versi awal');
                $q->update(['current_version_id' => $v->id]);
                Audit::log('question.created', $q, ['version' => 1, 'origin' => $origin], $actor);

                return $q->fresh();
            }

            $current = $q->currentVersion;
            if ($current && $this->sameContent($current, $payload)) {
                $q->update($attrs);

                return $q; // tidak ada perubahan isi: tidak membuat versi baru (idempoten)
            }
            if ($current && ! $current->locked_at && in_array($q->status, ['draft', 'rejected', 'in_review'])) {
                // Draf yang belum terkunci boleh disunting langsung.
                $this->replaceVersionContent($current, $payload, $r, $actor);
                $q->update($attrs + ['status' => $r['status']]);
                Audit::log('question.draft_updated', $q, ['version' => $current->version_no], $actor);

                return $q->fresh();
            }
            $no = ($q->versions()->max('version_no') ?? 0) + 1;
            $v = $this->writeVersion($q, $payload, $r, $no, $actor, $payload['change_note'] ?? 'Revisi isi');
            // Versi terbit lama tetap dipakai sampai versi baru disetujui dan diterbitkan.
            $q->update($attrs + ['current_version_id' => $v->id, 'status' => $r['status'] === 'in_review' ? 'in_review' : 'draft']);
            Audit::log('question.new_version', $q, ['version' => $no], $actor);

            return $q->fresh();
        });
    }

    private function writeVersion(Question $q, array $p, array $r, int $no, ?User $actor, string $note): QuestionVersion
    {
        $v = QuestionVersion::create([
            'question_id' => $q->id, 'version_no' => $no,
            'stem' => $r['stem'] ?? $p['stem'], 'hint' => $p['hint'] ?? null,
            'stimulus_id' => $p['stimulus_id'] ?? null, 'media_json' => $p['media'] ?? null,
            'score_max' => (int) (($p['score_max'] ?? 1) ?: 1), 'time_seconds' => ($p['time_seconds'] ?? null) ?: null,
            'source_title' => $p['source_title'], 'source_locator' => $p['source_locator'], 'license_code' => $p['license_code'],
            'change_note' => $note, 'created_by' => $actor?->id,
        ]);
        $this->writeChildren($v, $p, $r);

        return $v;
    }

    private function replaceVersionContent(QuestionVersion $v, array $p, array $r, ?User $actor): void
    {
        $v->update([
            'stem' => $r['stem'] ?? $p['stem'], 'hint' => $p['hint'] ?? null, 'media_json' => $p['media'] ?? null,
            'score_max' => (int) (($p['score_max'] ?? 1) ?: 1), 'time_seconds' => ($p['time_seconds'] ?? null) ?: null,
            'source_title' => $p['source_title'], 'source_locator' => $p['source_locator'], 'license_code' => $p['license_code'],
        ]);
        QuestionOption::where('question_version_id', $v->id)->delete();
        QuestionAnswerKey::where('question_version_id', $v->id)->delete();
        QuestionExplanation::where('question_version_id', $v->id)->delete();
        QuestionProvenance::where('question_version_id', $v->id)->delete();
        DB::table('question_exam_focus_map')->where('question_version_id', $v->id)->delete();
        $this->writeChildren($v, $p, $r);
    }

    private function writeChildren(QuestionVersion $v, array $p, array $r): void
    {
        foreach (array_values($p['options'] ?? []) as $i => $o) {
            QuestionOption::create(['question_version_id' => $v->id, 'option_id' => (string) $o['id'], 'text' => (string) ($o['text'] ?? ''), 'image_json' => ! empty($o['image']) ? $o['image'] : null, 'sort' => $i]);
        }
        $key = $p['question_type'] === 'true_false'
            ? ['correct_value' => (bool) $p['answer_key']['correct_value']]
            : ['correct_option_ids' => [(string) $p['answer_key']['correct_option_ids'][0]]];
        QuestionAnswerKey::create(['question_version_id' => $v->id, 'answer_key_json' => $key]);
        $e = $p['explanation'];
        QuestionExplanation::create([
            'question_version_id' => $v->id, 'summary' => $e['summary'], 'steps' => array_values($e['steps']),
            'reference_type' => $e['reference_type'], 'reference_title' => $e['reference_title'], 'reference_locator' => $e['reference_locator'],
            'learning_tip' => $e['learning_tip'] ?? null, 'common_mistakes' => $e['common_mistakes'] ?? [],
            'accessed_at' => $e['accessed_at'] ?? null,
        ]);
        foreach ($r['exam_focus_tags'] ?? [] as $code) {
            DB::table('question_exam_focus_map')->insert(['question_version_id' => $v->id, 'focus_code' => $code]);
        }
        if ($p['source_kind'] !== 'original_practice') {
            QuestionProvenance::create([
                'question_version_id' => $v->id, 'source_kind' => $p['source_kind'], 'archive_id' => $r['archive_id'] ?? null,
                'exam_name' => $p['exam_name'] ?? null, 'exam_year' => ($p['exam_year'] ?? null) ?: null,
                'exam_academic_year' => $p['exam_academic_year'] ?? null, 'exam_paper_code' => $p['exam_paper_code'] ?? null,
                'exam_question_number' => ($p['exam_question_number'] ?? null) ?: null, 'official_source_url' => $p['official_source_url'] ?? null,
                'source_page' => $p['source_page'] ?? null, 'publisher_name' => $p['publisher_name'] ?? null,
                'rights_status_claim' => $p['rights_status'] ?? null, 'rights_basis_ref' => $p['rights_basis_ref'] ?? null,
                'match_result' => 'unverified',
            ]);
        }
        foreach ($p['tags'] ?? [] as $tag) {
            QuestionTag::firstOrCreate(['question_id' => $v->question_id, 'tag' => mb_substr((string) $tag, 0, 48)]);
        }
    }

    private function sameContent(QuestionVersion $v, array $p): bool
    {
        return $this->fingerprint($this->toPayload($v)) === $this->fingerprint($p);
    }

    private function fingerprint(array $p): string
    {
        $e = $p['explanation'] ?? [];

        return md5(json_encode([
            trim($p['stem'] ?? ''), array_map(fn ($o) => [(string) $o['id'], trim((string) ($o['text'] ?? '')), $o['image'] ?? null], $p['options'] ?? []), $p['media'] ?? null,
            $p['answer_key'] ?? null, trim($e['summary'] ?? ''), array_map('trim', $e['steps'] ?? []),
            $e['reference_title'] ?? '', $e['reference_locator'] ?? '', $e['learning_tip'] ?? '',
            $p['source_title'] ?? '', $p['license_code'] ?? '', QuestionValidator::bloomFrom($p) ?? '', $p['topic_code'] ?? null,
        ]));
    }

    /** Payload lengkap (dengan kunci) untuk ekspor/penelaah. */
    public function toPayload(QuestionVersion $v): array
    {
        $q = $v->question;
        $v->loadMissing('options', 'answerKey', 'explanation', 'provenance');
        $e = $v->explanation;
        $prov = $v->provenance;

        return array_filter([
            'external_id' => $q->external_id,
            'level_code' => $q->level->code, 'grade_code' => $q->grade->code, 'subject_code' => $q->subject->code,
            'curriculum_code' => $q->curriculum->code, 'topic_code' => $q->topic->code,
            'question_type' => $q->question_type, 'bloom_level' => $q->bloom_level,
            'semester' => $q->semester, 'assessment_track' => $q->assessment_track, 'tka_framework_year' => $q->tka_framework_year,
            'exam_focus_tags' => $v->focusCodes(), 'source_kind' => $q->source_kind,
            'stem' => $v->stem,
            'options' => $v->options->map(fn ($o) => array_filter(['id' => $o->option_id, 'text' => $o->text, 'image' => $o->image_json], fn ($x) => $x !== null))->all(),
            'media' => $v->media_json ?: null,
            'answer_key' => $v->answerKey?->answer_key_json,
            'explanation' => $e ? array_filter([
                'summary' => $e->summary, 'steps' => $e->steps, 'learning_tip' => $e->learning_tip,
                'reference_type' => $e->reference_type, 'reference_title' => $e->reference_title,
                'reference_locator' => $e->reference_locator, 'common_mistakes' => $e->common_mistakes ?: null,
            ], fn ($x) => $x !== null) : null,
            'source_title' => $v->source_title, 'source_locator' => $v->source_locator,
            'license_code' => $v->license_code, 'language_code' => $q->language_code,
            'score_max' => $v->score_max, 'time_seconds' => $v->time_seconds,
            'exam_name' => $prov?->exam_name, 'exam_year' => $prov?->exam_year, 'exam_academic_year' => $prov?->exam_academic_year,
            'exam_paper_code' => $prov?->exam_paper_code, 'exam_question_number' => $prov?->exam_question_number,
            'official_source_url' => $prov?->official_source_url, 'source_page' => $prov?->source_page, 'publisher_name' => $prov?->publisher_name,
        ], fn ($x) => $x !== null && $x !== '');
    }

    /** Payload publik untuk pemain: tanpa kunci dan tanpa pembahasan. */
    public static function publicPayload(QuestionVersion $v, array $optionOrder = []): array
    {
        $options = $v->options->map(fn ($o) => ['id' => $o->option_id, 'text' => $o->text, 'image' => $o->image_json])->all();
        if ($optionOrder) {
            $byId = collect($options)->keyBy('id');
            $options = collect($optionOrder)->map(fn ($id) => $byId[$id] ?? null)->filter()->values()->all();
        }

        return [
            'question_version_id' => $v->id, 'type' => $v->question->question_type, 'stem' => $v->stem,
            'hint' => $v->hint, 'options' => $options, 'stimulus' => $v->stimulus?->body,
            'media' => collect($v->media_json ?? [])->filter(fn ($m) => ($m['placement'] ?? 'stem') === 'stem')->values()->all(),
        ];
    }

    public function submitForReview(Question $q, User $actor): void
    {
        if (! in_array($q->status, ['draft', 'rejected'])) {
            throw new DomainError('INVALID_STATUS', 'Hanya draf yang dapat diajukan ke telaah.');
        }
        $q->update(['status' => 'in_review']);
        Audit::log('question.submitted', $q, [], $actor);
    }

    /** Penelaah menyetujui versi terkini. Soal tanpa kunci/pembahasan/sumber tidak dapat disetujui. */
    public function approve(Question $q, User $reviewer, array $checklist = [], ?string $notes = null, bool $demoFixture = false): QuestionReview
    {
        if ($q->status !== 'in_review') {
            throw new DomainError('INVALID_STATUS', 'Soal harus berstatus in_review untuk disetujui.');
        }
        $v = $q->currentVersion()->with('answerKey', 'explanation', 'options')->first();
        if (! $v->answerKey || ! $v->explanation || trim($v->explanation->summary) === '' || empty($v->explanation->steps)
            || trim($v->source_title) === '' || trim($v->explanation->reference_title) === '') {
            throw new DomainError('INCOMPLETE_QUESTION', 'Soal tanpa kunci, pembahasan, atau sumber tidak dapat disetujui.');
        }
        $selfReview = FeatureFlag::where('key', 'allow_self_review')->value('enabled');
        if (! $selfReview && ($q->owner_user_id === $reviewer->id || $v->created_by === $reviewer->id)) {
            throw new DomainError('SELF_REVIEW_FORBIDDEN', 'Penelaah tidak boleh menyetujui soal buatannya sendiri.', 403);
        }

        return DB::transaction(function () use ($q, $v, $reviewer, $checklist, $notes, $demoFixture) {
            $v->update(['approved_at' => now(), 'approved_by' => $reviewer->id, 'locked_at' => now()]);
            $q->update(['status' => 'approved']);
            Audit::log('question.approved', $q, ['version' => $v->version_no, 'demo_fixture' => $demoFixture], $reviewer);

            return QuestionReview::create([
                'question_id' => $q->id, 'question_version_id' => $v->id, 'reviewer_id' => $reviewer->id,
                'decision' => 'approved', 'checklist' => $checklist, 'notes' => $notes, 'is_demo_fixture' => $demoFixture,
            ]);
        });
    }

    public function reject(Question $q, User $reviewer, string $notes, array $checklist = []): QuestionReview
    {
        if ($q->status !== 'in_review') {
            throw new DomainError('INVALID_STATUS', 'Soal harus berstatus in_review untuk ditolak.');
        }
        $q->update(['status' => 'rejected']);
        Audit::log('question.rejected', $q, ['notes' => $notes], $reviewer);

        return QuestionReview::create([
            'question_id' => $q->id, 'question_version_id' => $q->current_version_id, 'reviewer_id' => $reviewer->id,
            'decision' => 'rejected', 'checklist' => $checklist, 'notes' => $notes,
        ]);
    }

    /** Terbitkan versi yang disetujui. Soal asli wajib punya keputusan hak pakai cleared di server. */
    public function publish(Question $q, User $actor): void
    {
        if ($q->status !== 'approved') {
            throw new DomainError('INVALID_STATUS', 'Hanya soal approved yang dapat diterbitkan.');
        }
        $this->assertRightsForPublish($q->currentVersion);
        $q->update(['status' => 'published', 'published_version_id' => $q->current_version_id]);
        Audit::log('question.published', $q, [], $actor);
    }

    public function assertRightsForPublish(QuestionVersion $v): void
    {
        if ($v->question->source_kind !== 'released_official_verbatim') {
            return;
        }
        $prov = $v->provenance;
        if (! $prov || ! $prov->archive_id || ! $prov->exam_year) {
            throw new DomainError('OFFICIAL_SOURCE_UNVERIFIED', 'Soal asli tanpa tahun/arsip resmi tidak dapat diterbitkan.');
        }
        if ($prov->match_result !== 'matched') {
            throw new DomainError('EXAM_ITEM_MISMATCH', 'Kecocokan butir dengan arsip resmi belum diverifikasi penelaah.');
        }
        $rights = $prov->archive->latestRights;
        if (! $rights || $rights->status !== 'cleared') {
            throw new DomainError('RIGHTS_NOT_CLEARED', 'Hak pakai arsip belum cleared.');
        }
    }

    public function archive(Question $q, User $actor): void
    {
        $q->update(['status' => 'archived']);
        Audit::log('question.archived', $q, [], $actor);
    }

    /** Label asal yang boleh tampil pada kartu, pengerjaan, hasil dan ekspor (§6.4). */
    public static function originLabel(QuestionVersion $v): ?string
    {
        $q = $v->question;
        $p = $v->provenance;
        if ($q->source_kind === 'released_official_verbatim' && $p) {
            return sprintf('Soal rilis %s %s · TP %s · %s · %s · Paket %s · No. %s', $p->exam_name, $p->exam_year, $p->exam_academic_year,
                $q->level->code, $q->subject->name, $p->exam_paper_code, $p->exam_question_number);
        }
        if ($q->source_kind === 'adapted_from_exam' && $p) {
            return sprintf('Adaptasi dari %s %s', $p->exam_name, $p->exam_year);
        }
        $codes = $v->focusCodes();
        if (array_intersect($codes, ['legacy_un', 'legacy_usbn_sd'])) {
            return 'Latihan setipe '.(in_array('legacy_usbn_sd', $codes) ? 'USBN' : 'UN').' (soal orisinal, bukan soal ujian asli)';
        }

        return null;
    }
}
