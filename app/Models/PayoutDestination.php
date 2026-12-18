<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayoutDestination extends Model
{
    protected $table = 'payout_destinations';
    protected $guarded = [];
    protected $casts = ['verified_at' => 'datetime', 'account_encrypted' => 'encrypted'];
}
