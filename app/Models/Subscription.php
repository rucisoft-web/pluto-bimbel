<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasUlids;

    protected $table = 'subscriptions';
    protected $guarded = [];
    protected $casts = ['starts_at' => 'datetime', 'ends_at' => 'datetime', 'cancelled_at' => 'datetime'];
    public function user() { return $this->belongsTo(User::class); }
    public function buyer() { return $this->belongsTo(User::class, 'buyer_user_id'); }
    public function planVersion() { return $this->belongsTo(PlanVersion::class); }
}
