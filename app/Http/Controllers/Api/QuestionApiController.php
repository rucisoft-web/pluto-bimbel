<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Services\AssessmentService;
use App\Services\QuestionService;
use Illuminate\Http\Request;

/** Pencarian soal untuk integrasi: hanya butir approved/terbit, tanpa kunci jawaban. */
class QuestionApiController extends Controller
{
    public function index(Request $request)
    {
        $v = $request->validate(['grade_id' => 'nullable|integer', 'subject_id' => 'nullable|integer', 'topic_id' => 'nullable|integer',
            'bloom_level' => 'nullable|in:C1,C2,C3,C4,C5,C6', 'q' => 'nullable|string|max:100', 'per_page' => 'nullable|integer|min:1|max:100']);
        $q = AssessmentService::usableQuestions()->with('currentVersion.options', 'topic:id,name')
            ->when($v['grade_id'] ?? null, fn ($q, $x) => $q->where('grade_id', $x))
            ->when($v['subject_id'] ?? null, fn ($q, $x) => $q->where('subject_id', $x))
            ->when($v['topic_id'] ?? null, fn ($q, $x) => $q->where(fn ($w) => $w->where('topic_id', $x)->orWhere('subtopic_id', $x)))
            ->when($v['bloom_level'] ?? null, fn ($q, $x) => $q->where('bloom_level', $x))
            ->when($v['q'] ?? null, fn ($q, $x) => $q->whereHas('currentVersion', fn ($w) => $w->where('stem', 'like', '%'.$x.'%')))
            ->orderBy('external_id')->paginate($v['per_page'] ?? 20);

        return response()->json(['data' => $q->getCollection()->map(fn ($x) => $this->row($x)), 'meta' => ['total' => $q->total(), 'page' => $q->currentPage(), 'per_page' => $q->perPage()]]);
    }

    public function show(Question $question)
    {
        abort_unless(AssessmentService::usableQuestions()->whereKey($question->id)->exists(), 404);

        return response()->json(['data' => $this->row($question->load('currentVersion.options', 'topic'))]);
    }

    private function row(Question $q): array
    {
        return ['id' => $q->id, 'external_id' => $q->external_id, 'type' => $q->question_type, 'bloom_level' => $q->bloom_level, 'topic' => $q->topic?->name,
            'status' => $q->status] + QuestionService::publicPayload($q->currentVersion);
    }
}
