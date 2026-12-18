<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class PayoutRequest extends Model
{
    use HasUlids;

    protected $table = 'payout_requests';
    protected $guarded = [];
    protected $casts = ['approved_at' => 'datetime', 'paid_at' => 'datetime'];
    public function teacher() { return $this->belongsTo(User::class, 'teacher_id'); }
    public function destination() { return $this->belongsTo(PayoutDestination::class, 'destination_id'); }
    public function events() { return $this->hasMany(PayoutEvent::class)->orderBy('created_at'); }
}
