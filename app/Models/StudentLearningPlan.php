<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class StudentLearningPlan extends Model
{
    use HasUlids;

    protected $table = 'student_learning_plans';
    protected $guarded = [];
    protected $casts = ['topic_ids' => 'array'];
    public function student() { return $this->belongsTo(User::class, 'student_user_id'); }
    public function classroom() { return $this->belongsTo(Classroom::class); }
}
