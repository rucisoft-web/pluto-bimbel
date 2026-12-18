<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherProfile extends Model
{
    protected $table = 'teacher_profiles';
    protected $guarded = [];
    protected $primaryKey = 'user_id';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $casts = ['subject_ids' => 'array', 'is_public' => 'boolean', 'experience_verified' => 'boolean'];
    public function user() { return $this->belongsTo(User::class, 'user_id'); }
    public function subjects() { return Subject::whereIn('id', $this->subject_ids ?? [])->get(); }
}
