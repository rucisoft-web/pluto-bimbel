<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionExplanation extends Model
{
    protected $table = 'question_explanations';
    protected $guarded = [];
    protected $primaryKey = 'question_version_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    protected $casts = ['steps' => 'array', 'common_mistakes' => 'array', 'accessed_at' => 'date'];
}
