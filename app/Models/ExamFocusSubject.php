<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamFocusSubject extends Model
{
    protected $table = 'exam_focus_subjects';
    protected $guarded = [];
    public $timestamps = false;
    public function focus() { return $this->belongsTo(ExamFocusFramework::class, 'focus_id'); }
}
