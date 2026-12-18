<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Curriculum extends Model
{
    protected $table = 'curricula';
    protected $guarded = [];
    public $timestamps = false;
    protected $casts = ['is_active' => 'boolean'];
}
