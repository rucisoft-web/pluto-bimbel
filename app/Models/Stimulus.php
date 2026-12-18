<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class Stimulus extends Model
{
    use HasUlids;

    protected $table = 'stimuli';
    protected $guarded = [];
    protected $casts = ['media_json' => 'array'];
}
