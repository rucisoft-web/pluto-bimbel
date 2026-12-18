<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class GuardianLink extends Model
{
    use HasUlids;

    protected $table = 'guardian_links';
    protected $guarded = [];
    protected $casts = ['scope' => 'array', 'approved_at' => 'datetime', 'revoked_at' => 'datetime'];
    public function guardian() { return $this->belongsTo(User::class, 'guardian_user_id'); }
    public function student() { return $this->belongsTo(User::class, 'student_user_id'); }
}
