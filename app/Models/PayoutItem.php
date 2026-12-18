<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayoutItem extends Model
{
    protected $table = 'payout_items';
    protected $guarded = [];
    public $timestamps = false;
}
