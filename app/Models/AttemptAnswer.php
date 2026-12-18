<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttemptAnswer extends Model
{
    protected $table = 'attempt_answers';
    protected $guarded = [];
    protected $casts = ['answer_snapshot' => 'array', 'is_correct' => 'boolean', 'saved_at' => 'datetime'];
    public function attempt() { return $this->belongsTo(Attempt::class); }
    public function version() { return $this->belongsTo(QuestionVersion::class, 'question_version_id'); }
    public function item() { return $this->belongsTo(QuestionSetItem::class, 'set_item_id'); }
}
