<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResultRelease extends Model
{
    protected $table = 'result_releases';
    protected $guarded = [];
    public $timestamps = false;
    protected $casts = ['released_at' => 'datetime'];
}
