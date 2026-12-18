<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssignmentTarget extends Model
{
    protected $table = 'assignment_targets';
    protected $guarded = [];
    public $timestamps = false;
    public function student() { return $this->belongsTo(User::class, 'student_user_id'); }
    public function assignment() { return $this->belongsTo(Assignment::class); }
}
