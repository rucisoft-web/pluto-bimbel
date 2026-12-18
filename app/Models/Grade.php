<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $table = 'grades';
    protected $guarded = [];
    public $timestamps = false;
    protected $casts = ['is_optional' => 'boolean'];
    public function level() { return $this->belongsTo(EducationLevel::class, 'level_id'); }
}
