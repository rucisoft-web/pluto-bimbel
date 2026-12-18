<?php

namespace App\Services;

use App\Models\SubjectOffering;
use Illuminate\Support\Facades\DB;

/** Laporan cakupan bank: target vs draft/in_review/approved per mapel × kelas (§3, §9). Dihitung dari approved, bukan draf. */
class CoverageReport
{
    public static function rows(bool $priorityOnly = true): array
    {
        $offerings = SubjectOffering::with('subject', 'grade.level')->where('is_active', true)
            ->when($priorityOnly, fn ($q) => $q->where('is_priority', true))->get()
            ->sortBy([fn ($o) => $o->grade->number, fn ($o) => $o->subject->name]);

        $counts = DB::table('questions')->whereNull('deleted_at')
            ->selectRaw('subject_id, grade_id, status, COUNT(*) n')->groupBy('subject_id', 'grade_id', 'status')->get()
            ->groupBy(fn ($r) => $r->subject_id.'-'.$r->grade_id);
        $demo = DB::table('question_reviews as r')->join('questions as q', 'q.id', '=', 'r.question_id')
            ->where('r.is_demo_fixture', true)->where('r.decision', 'approved')->whereIn('q.status', ['approved', 'published'])
            ->selectRaw('q.subject_id, q.grade_id, COUNT(DISTINCT q.id) n')->groupBy('q.subject_id', 'q.grade_id')->get()
            ->keyBy(fn ($r) => $r->subject_id.'-'.$r->grade_id);
        $quality = DB::table('questions')->whereNull('deleted_at')->whereIn('status', ['approved', 'published'])
            ->selectRaw("subject_id, grade_id, COUNT(DISTINCT topic_id) topics, COUNT(DISTINCT bloom_level) blooms, SUM(bloom_level IN ('C1','C2')) lots, SUM(bloom_level = 'C3') mots, SUM(bloom_level IN ('C4','C5','C6')) hots, SUM(question_type='single_choice') sc, SUM(question_type='true_false') tf, COUNT(DISTINCT COALESCE(template_family_id, id)) families")
            ->groupBy('subject_id', 'grade_id')->get()->keyBy(fn ($r) => $r->subject_id.'-'.$r->grade_id);
        $focus = DB::table('questions as q')->join('question_exam_focus_map as m', 'm.question_version_id', '=', 'q.current_version_id')
            ->whereNull('q.deleted_at')->selectRaw('q.subject_id, q.grade_id, GROUP_CONCAT(DISTINCT m.focus_code) codes')->groupBy('q.subject_id', 'q.grade_id')->get()
            ->keyBy(fn ($r) => $r->subject_id.'-'.$r->grade_id);

        $rows = [];
        foreach ($offerings as $o) {
            $k = $o->subject_id.'-'.$o->grade_id;
            $by = collect($counts[$k] ?? [])->pluck('n', 'status');
            $approved = (int) ($by['approved'] ?? 0) + (int) ($by['published'] ?? 0);
            $q = $quality[$k] ?? null;
            $rows[] = [
                'level' => $o->grade->level->code, 'grade' => $o->grade->code, 'subject' => $o->subject->name, 'subject_code' => $o->subject->code,
                'target' => $o->target_approved, 'draft' => (int) ($by['draft'] ?? 0) + (int) ($by['rejected'] ?? 0), 'in_review' => (int) ($by['in_review'] ?? 0),
                'approved' => $approved, 'approved_demo' => (int) ($demo[$k]->n ?? 0), 'shortfall' => max(0, $o->target_approved - $approved),
                'pct' => $o->target_approved ? min(100, round($approved * 100 / $o->target_approved)) : 0,
                'topics' => (int) ($q->topics ?? 0), 'blooms' => (int) ($q->blooms ?? 0), 'lots' => (int) ($q->lots ?? 0), 'mots' => (int) ($q->mots ?? 0), 'hots' => (int) ($q->hots ?? 0),
                'sc' => (int) ($q->sc ?? 0), 'tf' => (int) ($q->tf ?? 0), 'families' => (int) ($q->families ?? 0),
                'focus' => $focus[$k]->codes ?? '',
                // Mutu: ≥3 topik, ≥2 level Bloom (taksonomi Bloom menggantikan tingkat kesulitan), ada PG dan B–S.
                'quality_ok' => $q && $q->topics >= 3 && $q->blooms >= 2 && $q->sc > 0 && $q->tf > 0,
            ];
        }

        return $rows;
    }

    public static function summary(array $rows): array
    {
        $c = collect($rows);

        return ['combos' => $c->count(), 'met' => $c->where('shortfall', 0)->count(), 'target' => $c->sum('target'),
            'approved' => $c->sum(fn ($r) => min($r['approved'], $r['target'])), 'approved_total' => $c->sum('approved'),
            'approved_demo' => $c->sum('approved_demo'), 'in_review' => $c->sum('in_review'), 'draft' => $c->sum('draft')];
    }

    /** Rincian per topik dan keluarga templat (§15 butir 5). */
    public static function byTopic(): array
    {
        return DB::table('questions as q')->join('topics as t', 't.id', '=', 'q.topic_id')->join('subjects as s', 's.id', '=', 'q.subject_id')
            ->join('grades as g', 'g.id', '=', 'q.grade_id')->join('education_levels as l', 'l.id', '=', 'q.level_id')->whereNull('q.deleted_at')
            ->selectRaw("l.code level, g.code grade, s.name subject, t.name topic, q.origin, COUNT(DISTINCT COALESCE(q.template_family_id, q.id)) families, SUM(q.status IN ('draft','rejected')) draft, SUM(q.status='in_review') in_review, SUM(q.status IN ('approved','published')) approved")
            ->groupBy('l.code', 'g.number', 'g.code', 's.name', 't.name', 'q.origin')->orderBy('g.number')->orderBy('s.name')->orderBy('t.name')->get()->map(fn ($r) => (array) $r)->all();
    }
}
