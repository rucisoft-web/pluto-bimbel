<?php

namespace App\Services;

use App\Models\Assignment;
use App\Models\AssignmentTarget;
use App\Models\Attempt;
use App\Models\AttemptAnswer;
use App\Models\ClassroomMembership;
use App\Models\GradeModeration;
use App\Models\Question;
use App\Models\QuestionSet;
use App\Models\QuestionSetItem;
use App\Models\QuestionSetVersion;
use App\Models\QuestionVersion;
use App\Models\Recommendation;
use App\Models\ResultRelease;
use App\Models\TopicMastery;
use App\Models\User;
use App\Support\Audit;
use App\Support\DomainError;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/** Set soal guru, penugasan, pengerjaan, skor otomatis, rilis dan analitik penguasaan (§6, §12). */
class AssessmentService
{
    /** Query soal yang boleh dipakai pada paket: hanya versi approved/terbit. */
    public static function usableQuestions()
    {
        return Question::query()->where(fn ($q) => $q->whereIn('status', ['approved', 'published'])->orWhereNotNull('published_version_id'));
    }

    public function createSet(User $owner = null, array $d = []): QuestionSet
    {
        return DB::transaction(function () use ($owner, $d) {
            $set = QuestionSet::create([
                'owner_teacher_id' => $owner?->id, 'title' => $d['title'], 'subject_id' => $d['subject_id'],
                'level_id' => $d['level_id'], 'grade_id' => $d['grade_id'], 'purpose' => $d['purpose'] ?? 'practice',
                'track' => $d['track'] ?? 'school', 'objective' => $d['objective'] ?? null, 'status' => $d['status'] ?? 'active',
                'visibility' => $d['visibility'] ?? 'private', 'copied_from_id' => $d['copied_from_id'] ?? null,
            ]);
            $v = $this->writeSetVersion($set, 1, $d);
            $set->update(['current_version_id' => $v->id]);
            foreach ($d['blueprint'] ?? [] as $row) {
                $set->blueprint()->create($row);
            }
            Audit::log('set.created', $set, ['items' => count($d['question_ids'] ?? [])], $owner);

            return $set->fresh();
        });
    }

    private function writeSetVersion(QuestionSet $set, int $no, array $d): QuestionSetVersion
    {
        $v = QuestionSetVersion::create([
            'question_set_id' => $set->id, 'version_no' => $no, 'duration_minutes' => $d['duration_minutes'] ?? null,
            'explanation_release' => $d['explanation_release'] ?? 'after_submit', 'shuffle_options' => $d['shuffle_options'] ?? true,
        ]);
        $this->writeItems($v, $d['question_ids'] ?? [], $d['weights'] ?? []);

        return $v;
    }

    private function writeItems(QuestionSetVersion $v, array $questionIds, array $weights): void
    {
        $questions = self::usableQuestions()->whereIn('id', $questionIds)->get()->keyBy('id');
        $pos = 1;
        foreach ($questionIds as $qid) {
            $q = $questions[$qid] ?? null;
            if (! $q || ! $q->usableVersionId()) {
                throw new DomainError('QUESTION_NOT_APPROVED', 'Paket hanya boleh memakai soal yang sudah disetujui penelaah.');
            }
            QuestionSetItem::create(['set_version_id' => $v->id, 'question_version_id' => $q->usableVersionId(), 'position' => $pos++, 'weight' => max(1, (int) ($weights[$qid] ?? 1))]);
        }
    }

    /** Menyunting set: versi terkunci (sudah ditugaskan) tidak berubah; buat versi baru. */
    public function updateSet(QuestionSet $set, array $d, User $actor): QuestionSetVersion
    {
        return DB::transaction(function () use ($set, $d, $actor) {
            $set->update(Arr::only($d, ['title', 'objective', 'purpose', 'track']));
            $cur = $set->currentVersion;
            if ($cur && ! $cur->locked_at) {
                $cur->update(Arr::only($d, ['duration_minutes', 'explanation_release', 'shuffle_options']));
                if (isset($d['question_ids'])) {
                    $cur->items()->delete();
                    $this->writeItems($cur, $d['question_ids'], $d['weights'] ?? []);
                }

                return $cur;
            }
            $d += ['duration_minutes' => $cur?->duration_minutes, 'explanation_release' => $cur?->explanation_release, 'shuffle_options' => $cur?->shuffle_options];
            $d['question_ids'] ??= $cur->items->map(fn ($i) => $i->version->question_id)->all();
            $v = $this->writeSetVersion($set, $set->versions()->max('version_no') + 1, $d);
            $set->update(['current_version_id' => $v->id]);
            Audit::log('set.new_version', $set, ['version' => $v->version_no], $actor);

            return $v;
        });
    }

    public function duplicateSet(QuestionSet $set, User $owner, ?string $title = null): QuestionSet
    {
        $cur = $set->currentVersion()->with('items.version')->first();

        return $this->createSet($owner, [
            'title' => $title ?: $set->title.' (salinan)', 'subject_id' => $set->subject_id, 'level_id' => $set->level_id,
            'grade_id' => $set->grade_id, 'purpose' => $set->purpose, 'track' => $set->track, 'objective' => $set->objective,
            'duration_minutes' => $cur->duration_minutes, 'explanation_release' => $cur->explanation_release,
            'shuffle_options' => $cur->shuffle_options, 'copied_from_id' => $set->id, 'status' => 'draft',
            'question_ids' => $cur->items->map(fn ($i) => $i->version->question_id)->all(),
            'weights' => $cur->items->mapWithKeys(fn ($i) => [$i->version->question_id => $i->weight])->all(),
        ]);
    }

    /** Perakit acak terkendali: ambil soal approved menurut baris blueprint. */
    public function pickByBlueprint(int $gradeId, int $subjectId, array $rows, ?string $focus = null): array
    {
        $ids = [];
        foreach ($rows as $row) {
            $q = self::usableQuestions()->where('grade_id', $gradeId)->where('subject_id', $subjectId)->whereNotIn('id', $ids);
            if (! empty($row['topic_id'])) {
                $q->where('topic_id', $row['topic_id']);
            }
            foreach (['bloom_level', 'question_type'] as $f) {
                if (! empty($row[$f])) {
                    $q->where($f, $row[$f]);
                }
            }
            if ($focus) {
                $q->whereExists(fn ($s) => $s->select(DB::raw(1))->from('question_exam_focus_map as m')
                    ->whereColumn('m.question_version_id', DB::raw('COALESCE(questions.published_version_id, questions.current_version_id)'))
                    ->where('m.focus_code', $focus));
            }
            $ids = array_merge($ids, $q->inRandomOrder()->limit((int) $row['count'])->pluck('id')->all());
        }

        return $ids;
    }

    /**
     * Tugaskan set ke siswa tertentu atau seluruh anggota kelas. Guru hanya boleh menugaskan anggota aktif kelasnya.
     */
    public function assign(QuestionSet $set, User $by, array $d): Assignment
    {
        $students = collect($d['student_ids'] ?? []);
        $classroomId = $d['classroom_id'] ?? null;
        $kind = $d['kind'] ?? 'tutoring';
        if (in_array($kind, ['tutoring', 'school'])) {
            if ($classroomId) {
                $classroom = \App\Models\Classroom::findOrFail($classroomId);
                if ($classroom->owner_teacher_id !== $by->id) {
                    throw new DomainError('FORBIDDEN', 'Anda bukan pengelola kelas ini.', 403);
                }
                $members = ClassroomMembership::where('classroom_id', $classroomId)->where('status', 'active')->pluck('student_user_id');
                $students = $students->isEmpty() ? $members : $students->intersect($members);
                if ($students->count() !== count($d['student_ids'] ?? $members->all())) {
                    throw new DomainError('NOT_A_MEMBER', 'Sebagian siswa bukan anggota aktif kelas ini.', 403);
                }
            } else {
                $allowed = ClassroomMembership::whereHas('classroom', fn ($q) => $q->where('owner_teacher_id', $by->id))->where('status', 'active')->pluck('student_user_id');
                if ($students->diff($allowed)->isNotEmpty()) {
                    throw new DomainError('NOT_A_MEMBER', 'Guru hanya dapat menugaskan siswa di kelas/les miliknya.', 403);
                }
            }
        }
        if ($students->isEmpty()) {
            throw new DomainError('NO_TARGET', 'Pilih sedikitnya satu siswa.');
        }
        $v = $set->currentVersion;
        if ($v->items()->count() === 0) {
            throw new DomainError('EMPTY_SET', 'Set soal belum berisi butir.');
        }

        return DB::transaction(function () use ($set, $by, $d, $students, $classroomId, $kind, $v) {
            $v->update(['locked_at' => $v->locked_at ?? now()]);
            QuestionVersion::whereIn('id', $v->items()->pluck('question_version_id'))->whereNull('locked_at')->update(['locked_at' => now()]);
            if ($set->status === 'draft') {
                $set->update(['status' => 'active']);
            }
            $a = Assignment::create([
                'question_set_id' => $set->id, 'set_version_id' => $v->id, 'assigned_by' => $by->id, 'classroom_id' => $classroomId,
                'kind' => $kind, 'title' => $d['title'] ?? $set->title, 'mode' => $d['mode'] ?? 'simulation',
                'opens_at' => $d['opens_at'] ?? now(), 'due_at' => $d['due_at'] ?? null, 'max_attempts' => $d['max_attempts'] ?? 1,
                'late_tolerance_minutes' => $d['late_tolerance_minutes'] ?? 0,
                'release_policy' => $d['release_policy'] ?? $v->explanation_release,
                'grade_snapshot' => $set->grade->name, 'subject_snapshot' => $set->subject->name,
            ]);
            foreach ($students->unique() as $sid) {
                AssignmentTarget::create(['assignment_id' => $a->id, 'student_user_id' => $sid, 'extra_time_minutes' => (int) ($d['extra_time'][$sid] ?? 0)]);
            }
            Audit::log('assignment.created', $a, ['set_version' => $v->version_no, 'targets' => $students->count()], $by);

            return $a;
        });
    }

    public function start(Assignment $a, User $student): Attempt
    {
        if (! $a->targets()->where('student_user_id', $student->id)->exists()) {
            throw new DomainError('FORBIDDEN', 'Tugas ini tidak ditujukan kepada Anda.', 403);
        }
        $open = Attempt::where('assignment_id', $a->id)->where('user_id', $student->id)->where('status', 'in_progress')->first();
        if ($open) {
            return $open;
        }
        if ($a->opens_at && $a->opens_at->isFuture()) {
            throw new DomainError('NOT_OPEN', 'Tugas belum dibuka.');
        }
        if ($a->due_at && $a->due_at->copy()->addMinutes($a->late_tolerance_minutes)->isPast()) {
            throw new DomainError('CLOSED', 'Batas waktu tugas sudah lewat.');
        }
        $used = Attempt::where('assignment_id', $a->id)->where('user_id', $student->id)->count();
        if ($used >= $a->max_attempts) {
            throw new DomainError('NO_ATTEMPTS_LEFT', 'Kesempatan mengerjakan sudah habis.');
        }
        $items = $a->setVersion->items()->with('version.options')->get();
        $order = $items->map(function ($i) use ($a) {
            $opts = $i->version->options->pluck('option_id')->all();
            if ($a->setVersion->shuffle_options) {
                shuffle($opts); // urutan diacak tanpa mengubah ID opsi
            }

            return ['item_id' => $i->id, 'options' => $opts];
        })->all();

        return Attempt::create([
            'assignment_id' => $a->id, 'user_id' => $student->id, 'attempt_no' => $used + 1, 'mode' => $a->mode,
            'status' => 'in_progress', 'started_at' => now(), 'item_order' => $order,
            'max_score' => $items->sum(fn ($i) => $i->weight * $i->version->score_max),
        ]);
    }

    /** Autosave idempoten: kunci idempotensi sama → tidak ada perubahan; client_seq lebih kecil diabaikan. */
    public function saveAnswer(Attempt $attempt, int $itemId, $value, ?string $idemKey = null, int $clientSeq = 0): array
    {
        if ($attempt->status !== 'in_progress') {
            throw new DomainError('ATTEMPT_CLOSED', 'Pengerjaan sudah dikumpulkan.', 409);
        }
        $item = QuestionSetItem::where('set_version_id', $attempt->assignment->set_version_id)->findOrFail($itemId);
        $v = $item->version()->with('answerKey', 'explanation', 'question')->first();
        $answer = $this->normalizeAnswer($v->question->question_type, $value, $v);

        return DB::transaction(function () use ($attempt, $item, $v, $answer, $idemKey, $clientSeq) {
            $existing = AttemptAnswer::where('attempt_id', $attempt->id)->where('set_item_id', $item->id)->lockForUpdate()->first();
            if ($existing && $idemKey && $existing->idempotency_key === $idemKey) {
                return $this->ack($existing, $attempt, $v, true);
            }
            if ($existing && $clientSeq && $clientSeq < $existing->client_seq) {
                return $this->ack($existing, $attempt, $v, true);
            }
            if ($existing && $attempt->mode === 'learning' && $existing->is_correct !== null) {
                return $this->ack($existing, $attempt, $v, true); // mode belajar: jawaban terkunci setelah pembahasan tampil
            }
            $correct = $this->isCorrect($v, $answer);
            $row = AttemptAnswer::updateOrCreate(['attempt_id' => $attempt->id, 'set_item_id' => $item->id], [
                'question_version_id' => $v->id, 'answer_snapshot' => $answer,
                'is_correct' => $attempt->mode === 'learning' ? $correct : null,
                'score' => 0, 'client_seq' => $clientSeq, 'idempotency_key' => $idemKey, 'saved_at' => now(),
            ]);

            return $this->ack($row, $attempt, $v, false);
        });
    }

    private function ack(AttemptAnswer $row, Attempt $attempt, QuestionVersion $v, bool $duplicate): array
    {
        $out = ['ok' => true, 'saved_at' => $row->saved_at->toIso8601String(), 'duplicate' => $duplicate];
        if ($attempt->mode === 'learning') {
            $out['feedback'] = ['is_correct' => $this->isCorrect($v, $row->answer_snapshot), 'answer_key' => $v->answerKey->answer_key_json, 'explanation' => $this->explanationArray($v)];
        }

        return $out;
    }

    private function normalizeAnswer(string $type, $value, QuestionVersion $v): array
    {
        if ($type === 'true_false') {
            if (! in_array($value, [true, false, 'true', 'false', 1, 0, '1', '0'], true)) {
                throw new DomainError('INVALID_ANSWER', 'Jawaban benar–salah harus true atau false.');
            }

            return ['value' => in_array($value, [true, 'true', 1, '1'], true)];
        }
        $ids = $v->options()->pluck('option_id')->all();
        if (! in_array((string) $value, $ids, true)) {
            throw new DomainError('INVALID_ANSWER', 'Opsi tidak dikenal.');
        }

        return ['option_id' => (string) $value];
    }

    public function isCorrect(QuestionVersion $v, ?array $answer): bool
    {
        if (! $answer) {
            return false;
        }
        $key = $v->answerKey->answer_key_json;
        if ($v->question->question_type === 'true_false') {
            return array_key_exists('value', $answer) && $answer['value'] === $key['correct_value'];
        }

        return ($answer['option_id'] ?? null) === ($key['correct_option_ids'][0] ?? '#');
    }

    /** Kumpulkan: idempoten; skor penuh atau nol per butir, dikali bobot (§12). */
    public function submit(Attempt $attempt): Attempt
    {
        return DB::transaction(function () use ($attempt) {
            $attempt = Attempt::lockForUpdate()->find($attempt->id);
            if ($attempt->status === 'submitted') {
                return $attempt;
            }
            $items = $attempt->assignment->setVersion->items()->with('version.answerKey', 'version.question')->get();
            $answers = AttemptAnswer::where('attempt_id', $attempt->id)->get()->keyBy('set_item_id');
            $raw = 0;
            $max = 0;
            foreach ($items as $item) {
                $points = $item->weight * $item->version->score_max;
                $max += $points;
                $ans = $answers[$item->id] ?? null;
                $ok = $ans ? $this->isCorrect($item->version, $ans->answer_snapshot) : false;
                if ($ans) {
                    $ans->update(['is_correct' => $ok, 'score' => $ok ? $points : 0]);
                } else {
                    AttemptAnswer::create(['attempt_id' => $attempt->id, 'set_item_id' => $item->id, 'question_version_id' => $item->question_version_id, 'answer_snapshot' => null, 'is_correct' => false, 'score' => 0, 'saved_at' => now()]);
                }
                $raw += $ok ? $points : 0;
            }
            $now = now();
            $attempt->update([
                'status' => 'submitted', 'submitted_at' => $now, 'raw_score' => $raw, 'max_score' => $max,
                'score_pct' => $max ? round($raw * 100 / $max, 2) : 0,
                'duration_seconds' => max(1, (int) $attempt->started_at->diffInSeconds($now)),
            ]);
            $this->updateMastery($attempt->user_id, $items->pluck('version.question.topic_id')->unique()->all());

            return $attempt->fresh();
        });
    }

    public function updateMastery(string $userId, array $topicIds): void
    {
        foreach ($topicIds as $topicId) {
            $stats = AttemptAnswer::query()
                ->join('attempts', 'attempts.id', '=', 'attempt_answers.attempt_id')
                ->join('question_versions as v', 'v.id', '=', 'attempt_answers.question_version_id')
                ->join('questions as q', 'q.id', '=', 'v.question_id')
                ->where('attempts.user_id', $userId)->where('attempts.status', 'submitted')->where('q.topic_id', $topicId)
                ->selectRaw('COUNT(*) as answered, SUM(attempt_answers.is_correct = 1) as correct, COUNT(DISTINCT attempts.id) as attempts_count, MAX(attempts.submitted_at) as last_at, MAX(q.subject_id) as subject_id')
                ->first();
            if (! $stats || ! $stats->answered) {
                continue;
            }
            // Penguasaan dihaluskan (Laplace) agar satu jawaban tidak menentukan penguasaan.
            $mastery = round(((int) $stats->correct + 1) * 100 / ((int) $stats->answered + 2), 2);
            TopicMastery::updateOrCreate(['user_id' => $userId, 'topic_id' => $topicId], [
                'subject_id' => $stats->subject_id, 'answered' => $stats->answered, 'correct' => (int) $stats->correct,
                'attempts_count' => $stats->attempts_count, 'mastery_pct' => $mastery, 'last_practiced_at' => $stats->last_at,
            ]);
            if ($stats->answered >= 3 && $mastery < 60) {
                Recommendation::updateOrCreate(['user_id' => $userId, 'topic_id' => $topicId, 'status' => 'open'], [
                    'reason' => 'Penguasaan '.round($mastery).'% dari '.$stats->answered.' jawaban. Ulangi 1–3 soal topik ini, lalu cek ulang.',
                    'recheck_after' => now()->addDays(3),
                ]);
            } elseif ($mastery >= 75) {
                Recommendation::where('user_id', $userId)->where('topic_id', $topicId)->where('status', 'open')->update(['status' => 'done']);
            }
        }
    }

    public function resultsReleased(Attempt $attempt): bool
    {
        $a = $attempt->assignment;
        if ($attempt->status !== 'submitted') {
            return false;
        }

        return match ($a->release_policy) {
            'immediate', 'after_submit' => true,
            'after_due' => ! $a->due_at || $a->due_at->isPast() || (bool) $a->results_released_at,
            'manual' => (bool) $a->results_released_at,
            default => false,
        };
    }

    public function release(Assignment $a, User $by): void
    {
        if ($a->results_released_at) {
            return;
        }
        $a->update(['results_released_at' => now()]);
        ResultRelease::create(['assignment_id' => $a->id, 'released_by' => $by->id, 'released_at' => now()]);
        Audit::log('assignment.released', $a, [], $by);
    }

    public function moderate(Attempt $attempt, User $teacher, float $newPct, string $reason): void
    {
        if ($attempt->assignment->assigned_by !== $teacher->id) {
            throw new DomainError('FORBIDDEN', 'Hanya guru pemberi tugas yang dapat memoderasi nilai.', 403);
        }
        if (trim($reason) === '') {
            throw new DomainError('REASON_REQUIRED', 'Alasan moderasi wajib diisi.');
        }
        GradeModeration::create(['attempt_id' => $attempt->id, 'old_score_pct' => $attempt->effectiveScore() ?? 0, 'new_score_pct' => $newPct, 'reason' => $reason, 'actor_id' => $teacher->id]);
        $attempt->update(['final_score_pct' => $newPct]);
        Audit::log('grade.moderated', $attempt, ['new' => $newPct, 'reason' => $reason], $teacher);
    }

    public function explanationArray(QuestionVersion $v): array
    {
        $e = $v->explanation;

        return $e ? ['summary' => $e->summary, 'steps' => $e->steps, 'learning_tip' => $e->learning_tip, 'common_mistakes' => $e->common_mistakes,
            'reference' => ['type' => $e->reference_type, 'title' => $e->reference_title, 'locator' => $e->reference_locator],
            'media' => collect($v->media_json ?? [])->filter(fn ($m) => ($m['placement'] ?? 'stem') === 'explanation')->values()->all()] : [];
    }

    /** Lembar hasil; kunci/pembahasan hanya bila rilis mengizinkan. */
    public function resultSheet(Attempt $attempt, bool $forceReveal = false): array
    {
        $released = $forceReveal || $this->resultsReleased($attempt);
        $items = $attempt->assignment->setVersion->items()->with('version.options', 'version.answerKey', 'version.explanation', 'version.question.topic', 'version.question.level', 'version.question.subject', 'version.provenance')->get();
        $answers = $attempt->answers->keyBy('set_item_id');
        $rows = $items->map(function ($item) use ($answers, $released) {
            $v = $item->version;
            $ans = $answers[$item->id] ?? null;
            $row = ['item_id' => $item->id, 'position' => $item->position, 'type' => $v->question->question_type, 'stem' => $v->stem,
                'topic' => $v->question->topic->name, 'bloom' => $v->question->bloom_level,
                'media' => collect($v->media_json ?? [])->filter(fn ($m) => ($m['placement'] ?? 'stem') === 'stem')->values()->all(),
                'options' => $v->options->map(fn ($o) => ['id' => $o->option_id, 'text' => $o->text, 'image' => $o->image_json])->all(),
                'answer' => $ans?->answer_snapshot, 'origin_label' => QuestionService::originLabel($v), 'weight' => $item->weight];
            if ($released) {
                $row += ['is_correct' => (bool) $ans?->is_correct, 'score' => $ans?->score ?? 0, 'answer_key' => $v->answerKey->answer_key_json, 'explanation' => $this->explanationArray($v)];
            }

            return $row;
        })->all();

        return ['released' => $released, 'score_pct' => $released ? $attempt->effectiveScore() : null, 'raw_score' => $released ? $attempt->raw_score : null,
            'max_score' => $attempt->max_score, 'items' => $rows];
    }

    /** Latihan mandiri siswa: set ad hoc dari bank approved sesuai kelas/mapel/topik. */
    public function selfPractice(User $student, int $subjectId, int $gradeId, ?int $topicId, int $count, string $mode, ?string $focus = null, string $kind = 'self_practice', ?User $planner = null): Assignment
    {
        $grade = \App\Models\Grade::findOrFail($gradeId);
        $ids = $this->pickByBlueprint($gradeId, $subjectId, [['topic_id' => $topicId, 'count' => $count]], $focus);
        if (! $ids) {
            throw new DomainError('NO_QUESTIONS', 'Belum ada soal disetujui untuk pilihan ini.');
        }
        $subject = \App\Models\Subject::find($subjectId);
        $set = $this->createSet(null, [
            'title' => ($kind === 'home_practice' ? 'Latihan rumah ' : 'Latihan ').$subject->name.' kelas '.$grade->code,
            'subject_id' => $subjectId, 'level_id' => $grade->level_id, 'grade_id' => $gradeId, 'purpose' => 'practice',
            'track' => $focus ? (str_starts_with($focus, 'tka') ? 'tka' : (str_starts_with($focus, 'legacy') ? 'legacy' : 'school')) : 'school',
            'question_ids' => $ids, 'explanation_release' => $mode === 'learning' ? 'immediate' : 'after_submit',
        ]);

        return $this->assign($set, $planner ?? $student, ['student_ids' => [$student->id], 'kind' => $kind, 'mode' => $mode, 'max_attempts' => 3,
            'release_policy' => $mode === 'learning' ? 'immediate' : 'after_submit', 'due_at' => $kind === 'home_practice' ? now()->addDays(7) : null]);
    }

    /** Paket platform (TKA / UN-USBN historis): setiap siswa mendapat penugasan pribadinya. */
    public function startPack(QuestionSet $pack, User $student): Assignment
    {
        if ($pack->visibility !== 'platform') {
            throw new DomainError('FORBIDDEN', 'Paket tidak tersedia.', 403);
        }
        $existing = Assignment::where('question_set_id', $pack->id)->where('kind', 'exam_pack')
            ->whereHas('targets', fn ($q) => $q->where('student_user_id', $student->id))->latest()->first();
        if ($existing && $existing->attempts()->where('user_id', $student->id)->count() < $existing->max_attempts) {
            return $existing;
        }

        return $this->assign($pack, $student, ['student_ids' => [$student->id], 'kind' => 'exam_pack', 'mode' => 'simulation', 'max_attempts' => 3, 'release_policy' => 'after_submit',
            'title' => $pack->title]);
    }

    /** Analitik butir: tingkat kesukaran empiris dan distribusi opsi dengan ambang sampel minimum. */
    public static function itemAnalysis(Assignment $a, int $minSample = 3): array
    {
        $items = $a->setVersion->items()->with('version.options', 'version.answerKey', 'version.question.topic')->get();
        $answers = AttemptAnswer::whereIn('attempt_id', $a->attempts()->where('status', 'submitted')->pluck('id'))->get()->groupBy('set_item_id');

        return $items->map(function ($item) use ($answers, $minSample) {
            $rows = $answers[$item->id] ?? collect();
            $n = $rows->count();
            $dist = [];
            foreach ($rows as $r) {
                $k = isset($r->answer_snapshot['option_id']) ? $r->answer_snapshot['option_id'] : (isset($r->answer_snapshot['value']) ? ($r->answer_snapshot['value'] ? 'Benar' : 'Salah') : 'Kosong');
                $dist[$k] = ($dist[$k] ?? 0) + 1;
            }

            return ['position' => $item->position, 'stem' => $item->version->stem, 'topic' => $item->version->question->topic->name,
                'n' => $n, 'p_value' => $n >= $minSample ? round($rows->where('is_correct', true)->count() / $n, 2) : null,
                'distribution' => $dist, 'key' => $item->version->answerKey->answer_key_json, 'enough' => $n >= $minSample];
        })->all();
    }
}
