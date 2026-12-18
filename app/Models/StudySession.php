<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudySession extends Model
{
    protected $table = 'study_sessions';
    protected $guarded = [];
    protected $casts = ['planned_at' => 'datetime'];
    public function subject() { return $this->belongsTo(Subject::class); }
    public function user() { return $this->belongsTo(User::class); }
}
