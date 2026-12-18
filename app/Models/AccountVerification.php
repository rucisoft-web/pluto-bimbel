<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountVerification extends Model
{
    protected $table = 'account_verifications';
    protected $guarded = [];
    protected $casts = ['expires_at' => 'datetime', 'verified_at' => 'datetime'];
}
