<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionFlag extends Model
{
    protected $table = 'question_flags';
    protected $guarded = [];
    public function version() { return $this->belongsTo(QuestionVersion::class, 'question_version_id'); }
    public function user() { return $this->belongsTo(User::class); }
}
