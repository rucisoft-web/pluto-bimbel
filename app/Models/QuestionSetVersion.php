<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class QuestionSetVersion extends Model
{
    use HasUlids;

    protected $table = 'question_set_versions';
    protected $guarded = [];
    protected $casts = ['shuffle_options' => 'boolean', 'locked_at' => 'datetime'];
    public function set() { return $this->belongsTo(QuestionSet::class, 'question_set_id'); }
    public function items() { return $this->hasMany(QuestionSetItem::class, 'set_version_id')->orderBy('position'); }
}
