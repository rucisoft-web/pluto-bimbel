<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class TutoringAccessGrant extends Model
{
    use HasUlids;

    protected $table = 'tutoring_access_grants';
    protected $guarded = [];
    protected $casts = ['starts_at' => 'datetime', 'ends_at' => 'datetime'];
    public function offer() { return $this->belongsTo(TutoringOffer::class, 'offer_id'); }
    public function student() { return $this->belongsTo(User::class, 'student_user_id'); }
}
