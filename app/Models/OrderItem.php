<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasUlids;

    protected $table = 'order_items';
    protected $guarded = [];
    protected $casts = ['is_renewal' => 'boolean'];
    public function order() { return $this->belongsTo(Order::class); }
    public function planVersion() { return $this->belongsTo(PlanVersion::class); }
    public function offer() { return $this->belongsTo(TutoringOffer::class, 'tutoring_offer_id'); }
    public function attribution() { return $this->belongsTo(ReferralAttribution::class, 'referral_attribution_id'); }
    public function earnings() { return $this->hasMany(TeacherEarning::class); }
}
