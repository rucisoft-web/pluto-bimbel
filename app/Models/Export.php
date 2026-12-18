<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Export extends Model
{
    protected $table = 'exports';
    protected $guarded = [];
    protected $casts = ['filters' => 'array'];
}
