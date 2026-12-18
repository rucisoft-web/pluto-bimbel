<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferralCode extends Model
{
    protected $table = 'referral_codes';
    protected $guarded = [];
    protected $casts = ['revoked_at' => 'datetime'];
    public function teacher() { return $this->belongsTo(User::class, 'teacher_id'); }
}
