<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class TeacherEarning extends Model
{
    use HasUlids;

    protected $table = 'teacher_earnings';
    protected $guarded = [];
    protected $casts = ['available_at' => 'datetime'];
    public function teacher() { return $this->belongsTo(User::class, 'teacher_id'); }
    public function item() { return $this->belongsTo(OrderItem::class, 'order_item_id'); }
    public function rule() { return $this->belongsTo(IncentiveRule::class, 'rule_id'); }
}
