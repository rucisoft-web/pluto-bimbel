<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamFocusFramework extends Model
{
    protected $table = 'exam_focus_frameworks';
    protected $guarded = [];
    public $timestamps = false;
    protected $casts = ['is_historical' => 'boolean'];
}
