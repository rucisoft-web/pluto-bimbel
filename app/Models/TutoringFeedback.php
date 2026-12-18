<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TutoringFeedback extends Model
{
    protected $table = 'tutoring_feedback';
    protected $guarded = [];
    public function teacher() { return $this->belongsTo(User::class, 'teacher_id'); }
    public function student() { return $this->belongsTo(User::class, 'student_user_id'); }
    public function classroom() { return $this->belongsTo(Classroom::class); }
}
