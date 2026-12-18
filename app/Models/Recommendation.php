<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recommendation extends Model
{
    protected $table = 'recommendations';
    protected $guarded = [];
    protected $casts = ['recheck_after' => 'datetime'];
    public function topic() { return $this->belongsTo(Topic::class); }
}
