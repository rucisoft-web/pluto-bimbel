<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferralAttribution extends Model
{
    protected $table = 'referral_attributions';
    protected $guarded = [];
    protected $casts = ['attributed_at' => 'datetime'];
    public function teacher() { return $this->belongsTo(User::class, 'teacher_id'); }
    public function student() { return $this->belongsTo(User::class, 'student_user_id'); }
    public function code() { return $this->belongsTo(ReferralCode::class, 'referral_code_id'); }
    public function rule() { return $this->belongsTo(IncentiveRule::class, 'rule_id'); }
}
