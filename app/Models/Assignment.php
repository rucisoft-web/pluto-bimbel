<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasUlids;

    protected $table = 'assignments';
    protected $guarded = [];
    protected $casts = ['opens_at' => 'datetime', 'due_at' => 'datetime', 'results_released_at' => 'datetime'];
    public function set() { return $this->belongsTo(QuestionSet::class, 'question_set_id'); }
    public function setVersion() { return $this->belongsTo(QuestionSetVersion::class, 'set_version_id'); }
    public function classroom() { return $this->belongsTo(Classroom::class); }
    public function assigner() { return $this->belongsTo(User::class, 'assigned_by'); }
    public function targets() { return $this->hasMany(AssignmentTarget::class); }
    public function students() { return $this->belongsToMany(User::class, 'assignment_targets', 'assignment_id', 'student_user_id'); }
    public function attempts() { return $this->hasMany(Attempt::class); }
    public function kindLabel(): string { return ['tutoring' => 'Tugas les', 'school' => 'Asesmen sekolah', 'home_practice' => 'Latihan rumah', 'self_practice' => 'Latihan mandiri', 'exam_pack' => 'Paket latihan ujian'][$this->kind] ?? $this->kind; }
}
