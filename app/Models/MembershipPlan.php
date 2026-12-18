<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipPlan extends Model
{
    protected $table = 'membership_plans';
    protected $guarded = [];
    protected $casts = ['is_active' => 'boolean', 'is_free' => 'boolean'];
    public function versions() { return $this->hasMany(PlanVersion::class, 'plan_id')->orderBy('version_no'); }
    public function current() { return $this->hasOne(PlanVersion::class, 'plan_id')->where('is_current', true); }
}
