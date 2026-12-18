<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubjectOffering extends Model
{
    protected $table = 'subject_offerings';
    protected $guarded = [];
    public $timestamps = false;
    protected $casts = ['is_priority' => 'boolean', 'is_active' => 'boolean'];
    public function subject() { return $this->belongsTo(Subject::class); }
    public function grade() { return $this->belongsTo(Grade::class); }
    public function level() { return $this->belongsTo(EducationLevel::class, 'level_id'); }
}
