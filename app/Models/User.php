<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasUlids, Notifiable, SoftDeletes;

    protected $guarded = [];

    protected $hidden = ['password', 'remember_token', 'mfa_secret'];

    protected function casts(): array
    {
        return [
            'contact_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_demo' => 'boolean',
        ];
    }

    public const ROLE_LABELS = [
        'platform_admin' => 'Admin platform',
        'school_admin' => 'Admin sekolah',
        'teacher' => 'Guru',
        'editor' => 'Editor konten',
        'reviewer' => 'Penelaah',
        'finance' => 'Petugas keuangan',
        'student' => 'Siswa',
        'guardian' => 'Orang tua/wali',
    ];

    public function userRoles()
    {
        return $this->hasMany(UserRole::class);
    }

    public function roleCodes(): array
    {
        return once(fn () => $this->userRoles()->join('roles', 'roles.id', '=', 'user_roles.role_id')->pluck('roles.code')->unique()->values()->all());
    }

    public function hasRole(string ...$codes): bool
    {
        return count(array_intersect($codes, $this->roleCodes())) > 0;
    }

    public function assignRole(string $code, ?string $tenantId = null): void
    {
        $role = Role::where('code', $code)->firstOrFail();
        UserRole::firstOrCreate(['user_id' => $this->id, 'role_id' => $role->id, 'tenant_id' => $tenantId]);
    }

    public function tenantIdsFor(string $role): array
    {
        return $this->userRoles()->join('roles', 'roles.id', '=', 'user_roles.role_id')
            ->where('roles.code', $role)->whereNotNull('user_roles.tenant_id')->pluck('user_roles.tenant_id')->all();
    }

    public function inbox()
    {
        return $this->hasMany(UserNotification::class)->latest();
    }

    public function studentProfile()
    {
        return $this->hasOne(StudentProfile::class, 'user_id');
    }

    public function teacherProfile()
    {
        return $this->hasOne(TeacherProfile::class, 'user_id');
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function activeSubscription(string $role)
    {
        return $this->subscriptions()->where('status', 'active')
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>', now()))
            ->whereHas('planVersion.plan', fn ($q) => $q->where('role', $role))
            ->with('planVersion.plan')->latest('starts_at')->first();
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim(preg_replace('/,.*$/', '', $this->name)));
        return mb_strtoupper(mb_substr($parts[0] ?? '', 0, 1).mb_substr($parts[1] ?? '', 0, 1));
    }

    public function firstName(): string
    {
        return explode(' ', trim(preg_replace('/,.*$/', '', $this->name)))[0];
    }

    public function contactLabel(): string
    {
        return $this->email ?? $this->phone ?? ($this->username ? '@'.$this->username : '-');
    }
}
