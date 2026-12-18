<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherSchoolAffiliation extends Model
{
    protected $table = 'teacher_school_affiliations';
    protected $guarded = [];
    protected $casts = ['verified_at' => 'datetime'];
}
