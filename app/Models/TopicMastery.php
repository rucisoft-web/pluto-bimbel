<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopicMastery extends Model
{
    protected $table = 'topic_mastery';
    protected $guarded = [];
    protected $casts = ['last_practiced_at' => 'datetime', 'mastery_pct' => 'float'];
    public function topic() { return $this->belongsTo(Topic::class); }
    public function subject() { return $this->belongsTo(Subject::class); }
}
