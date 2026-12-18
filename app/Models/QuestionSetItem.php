<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionSetItem extends Model
{
    protected $table = 'question_set_items';
    protected $guarded = [];
    public $timestamps = false;
    public function version() { return $this->belongsTo(QuestionVersion::class, 'question_version_id'); }
    public function setVersion() { return $this->belongsTo(QuestionSetVersion::class, 'set_version_id'); }
}
