<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class ClassroomMembership extends Model
{
    use HasUlids;

    protected $table = 'classroom_memberships';
    protected $guarded = [];
    protected $casts = ['joined_at' => 'datetime', 'ended_at' => 'datetime'];
    public function classroom() { return $this->belongsTo(Classroom::class); }
    public function student() { return $this->belongsTo(User::class, 'student_user_id'); }
}
