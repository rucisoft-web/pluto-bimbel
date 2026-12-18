<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanVersion extends Model
{
    protected $table = 'plan_versions';
    protected $guarded = [];
    protected $casts = ['features' => 'array', 'is_current' => 'boolean', 'is_sample' => 'boolean', 'effective_from' => 'datetime'];
    public function plan() { return $this->belongsTo(MembershipPlan::class, 'plan_id'); }
    public function entitlements() { return $this->hasMany(PlanEntitlement::class); }
}
