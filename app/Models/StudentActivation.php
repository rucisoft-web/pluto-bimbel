<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentActivation extends Model
{
    protected $table = 'student_activations';
    protected $guarded = [];
    public $timestamps = false;
    protected $casts = ['activated_at' => 'datetime'];
}
