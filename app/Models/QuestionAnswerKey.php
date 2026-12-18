<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionAnswerKey extends Model
{
    protected $table = 'question_answer_keys';
    protected $guarded = [];
    protected $primaryKey = 'question_version_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    protected $casts = ['answer_key_json' => 'array'];
}
