<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasUlids;

    protected $table = 'orders';
    protected $guarded = [];
    protected $casts = ['is_test' => 'boolean', 'paid_at' => 'datetime'];
    public function items() { return $this->hasMany(OrderItem::class); }
    public function buyer() { return $this->belongsTo(User::class, 'buyer_user_id'); }
    public function beneficiary() { return $this->belongsTo(User::class, 'beneficiary_user_id'); }
    public function events() { return $this->hasMany(PaymentEvent::class); }
    public function refunds() { return $this->hasMany(Refund::class); }
}
