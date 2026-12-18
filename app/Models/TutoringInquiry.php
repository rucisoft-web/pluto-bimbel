<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class TutoringInquiry extends Model
{
    use HasUlids;

    protected $table = 'tutoring_inquiries';
    protected $guarded = [];
    protected $casts = ['decided_at' => 'datetime'];
    public function offer() { return $this->belongsTo(TutoringOffer::class, 'offer_id'); }
    public function student() { return $this->belongsTo(User::class, 'student_user_id'); }
}
