<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{
    use HasUlids;

    protected $table = 'classrooms';
    protected $guarded = [];
    public function teacher() { return $this->belongsTo(User::class, 'owner_teacher_id'); }
    public function offer() { return $this->belongsTo(TutoringOffer::class, 'tutoring_offer_id'); }
    public function subject() { return $this->belongsTo(Subject::class); }
    public function school() { return $this->belongsTo(School::class); }
    public function memberships() { return $this->hasMany(ClassroomMembership::class); }
    public function activeMembers() { return $this->hasMany(ClassroomMembership::class)->where('status', 'active'); }
    public function students() { return $this->belongsToMany(User::class, 'classroom_memberships', 'classroom_id', 'student_user_id')->wherePivot('status', 'active'); }
    public function assignments() { return $this->hasMany(Assignment::class); }
    public function typeLabel(): string { return ['tutoring_one_to_one' => 'Les 1:1', 'tutoring_group' => 'Les kelompok', 'school_formal' => 'Kelas sekolah'][$this->classroom_type] ?? $this->classroom_type; }
}
