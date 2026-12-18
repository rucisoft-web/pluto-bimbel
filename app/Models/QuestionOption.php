<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionOption extends Model
{
    protected $table = 'question_options';
    protected $guarded = [];

    protected $casts = ['image_json' => 'array'];
    public $timestamps = false;
}
