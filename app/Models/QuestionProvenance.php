<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionProvenance extends Model
{
    protected $table = 'question_provenance';
    protected $guarded = [];
    protected $casts = ['verified_at' => 'datetime'];
    public function archive() { return $this->belongsTo(OfficialExamArchive::class, 'archive_id'); }
}
