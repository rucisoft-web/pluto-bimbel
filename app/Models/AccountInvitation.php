<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class AccountInvitation extends Model
{
    use HasUlids;

    protected $table = 'account_invitations';
    protected $guarded = [];
    protected $casts = ['expires_at' => 'datetime', 'used_at' => 'datetime', 'revoked_at' => 'datetime', 'meta' => 'array'];
    public function classroom() { return $this->belongsTo(Classroom::class); }
    public function target() { return $this->belongsTo(User::class, 'target_user_id'); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
    public function isUsable(): bool { return !$this->revoked_at && $this->expires_at->isFuture() && $this->uses < $this->max_uses && $this->failed_attempts < 5; }
}
