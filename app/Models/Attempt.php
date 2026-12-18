<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class Attempt extends Model
{
    use HasUlids;

    protected $table = 'attempts';
    protected $guarded = [];
    protected $casts = ['started_at' => 'datetime', 'submitted_at' => 'datetime', 'item_order' => 'array', 'score_pct' => 'float', 'final_score_pct' => 'float'];
    public function assignment() { return $this->belongsTo(Assignment::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function answers() { return $this->hasMany(AttemptAnswer::class); }
    public function moderations() { return $this->hasMany(GradeModeration::class)->latest(); }
    public function effectiveScore(): ?float { return $this->final_score_pct ?? $this->score_pct; }
}
