<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class QuestionReview extends Model
{
    use HasUlids;

    protected $table = 'question_reviews';
    protected $guarded = [];
    protected $casts = ['checklist' => 'array', 'is_demo_fixture' => 'boolean'];
    public function reviewer() { return $this->belongsTo(User::class, 'reviewer_id'); }
    public function version() { return $this->belongsTo(QuestionVersion::class, 'question_version_id'); }
}
