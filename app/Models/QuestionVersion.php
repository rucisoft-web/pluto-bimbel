<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class QuestionVersion extends Model
{
    use HasUlids;

    protected $table = 'question_versions';
    protected $guarded = [];
    protected $casts = ['media_json' => 'array', 'approved_at' => 'datetime', 'locked_at' => 'datetime'];
    public function question() { return $this->belongsTo(Question::class); }
    public function options() { return $this->hasMany(QuestionOption::class)->orderBy('sort'); }
    public function answerKey() { return $this->hasOne(QuestionAnswerKey::class); }
    public function explanation() { return $this->hasOne(QuestionExplanation::class); }
    public function provenance() { return $this->hasOne(QuestionProvenance::class); }
    public function stimulus() { return $this->belongsTo(Stimulus::class); }
    public function focusCodes() { return \DB::table('question_exam_focus_map')->where('question_version_id', $this->id)->pluck('focus_code')->all(); }
}
