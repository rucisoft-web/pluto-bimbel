<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentProfile extends Model
{
    protected $table = 'student_profiles';
    protected $guarded = [];
    protected $primaryKey = 'user_id';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $casts = ['tka_electives' => 'array'];
    public function user() { return $this->belongsTo(User::class, 'user_id'); }
    public function grade() { return $this->belongsTo(Grade::class); }
    public function level() { return $this->belongsTo(EducationLevel::class, 'level_id'); }
    public function school() { return $this->belongsTo(School::class); }
}
