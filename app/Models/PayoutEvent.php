<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayoutEvent extends Model
{
    protected $table = 'payout_events';
    protected $guarded = [];
    public $timestamps = false;
    protected $casts = ['created_at' => 'datetime'];
}
