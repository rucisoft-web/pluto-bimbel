<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class Refund extends Model
{
    use HasUlids;

    protected $table = 'refunds';
    protected $guarded = [];
    protected $casts = ['processed_at' => 'datetime'];
    public function order() { return $this->belongsTo(Order::class); }
    public function item() { return $this->belongsTo(OrderItem::class, 'order_item_id'); }
    public function requester() { return $this->belongsTo(User::class, 'requested_by'); }
}
