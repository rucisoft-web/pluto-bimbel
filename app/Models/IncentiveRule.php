<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IncentiveRule extends Model
{
    protected $table = 'incentive_rules';
    protected $guarded = [];
    protected $casts = ['effective_from' => 'datetime', 'is_current' => 'boolean', 'is_sample' => 'boolean'];
}
