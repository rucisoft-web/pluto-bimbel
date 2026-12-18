<?php

namespace App\Services;

use App\Models\AccountInvitation;
use App\Models\AccountVerification;
use App\Models\Classroom;
use App\Models\ClassroomMembership;
use App\Models\Grade;
use App\Models\GuardianLink;
use App\Models\ReferralAttribution;
use App\Models\ReferralCode;
use App\Models\IncentiveRule;
use App\Models\StudentActivation;
use App\Models\StudentProfile;
use App\Models\TeacherProfile;
use App\Models\User;
use App\Models\UserNotification;
use App\Support\Audit;
use App\Support\DomainError;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/** Pendaftaran mandiri tiga peran, aktivasi siswa oleh guru, undangan kelas, hubungan wali (§4.1). */
class AccountService
{
    public function registerStudent(array $d): User
    {
        return DB::transaction(function () use ($d) {
            $grade = Grade::findOrFail($d['grade_id']);
            $user = User::create([
                'name' => $d['name'], 'email' => $d['email'] ?? null, 'phone' => $d['phone'] ?? null, 'username' => $d['username'] ?? null,
                'password' => $d['password'], 'birth_year' => $d['birth_year'] ?? null, 'status' => 'active',
            ]);
            $user->assignRole('student');
            StudentProfile::create(['user_id' => $user->id, 'level_id' => $grade->level_id, 'grade_id' => $grade->id, 'school_id' => $d['school_id'] ?? null]);
            if (! empty($d['referral_code'])) {
                $this->attributeReferral($user, $d['referral_code'], 'registration');
            }
            $this->startVerification($user);
            Audit::log('auth.register_student', $user, [], $user);

            return $user;
        });
    }

    public function registerTeacher(array $d): User
    {
        return DB::transaction(function () use ($d) {
            $user = User::create(['name' => $d['name'], 'email' => $d['email'] ?? null, 'phone' => $d['phone'] ?? null, 'password' => $d['password'], 'status' => 'active']);
            $user->assignRole('teacher');
            TeacherProfile::create([
                'user_id' => $user->id, 'display_name' => $d['name'], 'slug' => Str::slug($d['name']).'-'.Str::lower(Str::random(4)),
                'subject_ids' => array_map('intval', $d['subject_ids'] ?? []), 'grade_min' => $d['grade_min'] ?? 4, 'grade_max' => $d['grade_max'] ?? 12,
                'headline' => $d['headline'] ?? null, 'is_public' => true,
            ]);
            ReferralCode::create(['teacher_id' => $user->id, 'code' => $this->uniqueCode()]);
            $this->startVerification($user);
            Audit::log('auth.register_teacher', $user, [], $user);

            return $user;
        });
    }

    public function registerGuardian(array $d): User
    {
        $user = User::create(['name' => $d['name'], 'email' => $d['email'] ?? null, 'phone' => $d['phone'] ?? null, 'password' => $d['password'], 'status' => 'active']);
        $user->assignRole('guardian');
        $this->startVerification($user);
        Audit::log('auth.register_guardian', $user, [], $user);

        return $user;
    }

    /** Menghasilkan kode verifikasi 6 digit. Di demo kode dikembalikan agar dapat ditampilkan; di produksi dikirim via email/SMS. */
    public function startVerification(User $user): ?string
    {
        $channel = $user->email ? 'email' : ($user->phone ? 'phone' : null);
        if (! $channel) {
            return null;
        }
        $code = (string) random_int(100000, 999999);
        AccountVerification::create(['user_id' => $user->id, 'channel' => $channel, 'target' => $user->email ?? $user->phone, 'code_hash' => Hash::make($code), 'expires_at' => now()->addMinutes(30)]);
        session()->flash('demo_verification_code', $code);
        logger()->info('Kode verifikasi Pluto Bimbel', ['user' => $user->id, 'channel' => $channel]);

        return $code;
    }

    public function verifyContact(User $user, string $code): void
    {
        $v = AccountVerification::where('user_id', $user->id)->whereNull('verified_at')->latest('id')->first();
        if (! $v || $v->expires_at->isPast()) {
            throw new DomainError('CODE_EXPIRED', 'Kode kedaluwarsa. Minta kode baru.');
        }
        if ($v->attempts >= 5) {
            throw new DomainError('TOO_MANY_ATTEMPTS', 'Terlalu banyak percobaan. Minta kode baru.', 429);
        }
        if (! Hash::check($code, $v->code_hash)) {
            $v->increment('attempts');
            throw new DomainError('INVALID_CODE', 'Kode tidak cocok.');
        }
        $v->update(['verified_at' => now()]);
        $user->update(['contact_verified_at' => now()]);
    }

    /** Token acak; hanya hash SHA-256 yang disimpan. */
    private function issueToken(array $attrs, int $days = 14): array
    {
        $token = Str::upper(Str::random(4).'-'.Str::random(4).'-'.Str::random(4));
        $inv = AccountInvitation::create($attrs + ['token_hash' => hash('sha256', $token), 'code_prefix' => substr($token, 0, 4), 'expires_at' => now()->addDays($days)]);

        return [$inv, $token];
    }

    public static function findInvitation(string $token, string $kind): AccountInvitation
    {
        $inv = AccountInvitation::where('token_hash', hash('sha256', strtoupper(trim($token))))->where('kind', $kind)->first();
        if (! $inv) {
            throw new DomainError('INVITATION_NOT_FOUND', 'Kode atau tautan undangan tidak dikenal.', 404);
        }
        if ($inv->revoked_at) {
            throw new DomainError('INVITATION_REVOKED', 'Undangan sudah dicabut.', 410);
        }
        if ($inv->expires_at->isPast()) {
            throw new DomainError('INVITATION_EXPIRED', 'Undangan sudah kedaluwarsa. Minta guru menerbitkan ulang.', 410);
        }

        return $inv;
    }

    /** Guru membuat undangan kelas (tautan/kode) untuk siswa yang sudah punya akun. */
    public function classroomInvitation(Classroom $c, User $teacher, int $maxUses = 30, int $days = 14): array
    {
        $this->assertOwner($c, $teacher);

        return $this->issueToken(['kind' => 'classroom', 'classroom_id' => $c->id, 'created_by' => $teacher->id, 'max_uses' => $maxUses], $days);
    }

    /** Guru mendaftarkan siswa baru: akun pending_activation + undangan aktivasi sekali pakai. Guru tidak menetapkan sandi. */
    public function registerStudentByTeacher(Classroom $c, User $teacher, array $d): array
    {
        $this->assertOwner($c, $teacher);

        return DB::transaction(function () use ($c, $teacher, $d) {
            $grade = Grade::findOrFail($d['grade_id']);
            $student = User::create(['name' => $d['name'], 'status' => 'pending_activation', 'password' => null]);
            $student->assignRole('student');
            StudentProfile::create(['user_id' => $student->id, 'level_id' => $grade->level_id, 'grade_id' => $grade->id, 'school_id' => $d['school_id'] ?? null]);
            ClassroomMembership::create(['classroom_id' => $c->id, 'student_user_id' => $student->id, 'status' => 'active', 'source' => 'teacher_registration', 'joined_at' => now()]);
            [$inv, $token] = $this->issueToken(['kind' => 'student_activation', 'classroom_id' => $c->id, 'target_user_id' => $student->id, 'created_by' => $teacher->id, 'meta' => ['local_id' => $d['local_id'] ?? null]], 30);
            $this->attributeReferralByTeacher($student, $teacher, 'invitation');
            Audit::log('student.registered_by_teacher', $student, ['classroom' => $c->id], $teacher);

            return [$student, $token, $inv];
        });
    }

    /** Siswa atau wali mengaktifkan akun yang didaftarkan guru dan menetapkan kredensial sendiri. */
    public function activateStudent(string $token, array $d, string $byRole = 'student'): User
    {
        return DB::transaction(function () use ($token, $d, $byRole) {
            $inv = self::findInvitation($token, 'student_activation');
            if ($inv->used_at) {
                throw new DomainError('INVITATION_USED', 'Kode aktivasi sudah dipakai.', 410);
            }
            $student = $inv->target;
            if ($student->status !== 'pending_activation') {
                throw new DomainError('ALREADY_ACTIVE', 'Akun sudah aktif.', 409);
            }
            if (empty($d['username']) && empty($d['email']) && empty($d['phone'])) {
                throw new DomainError('CREDENTIAL_REQUIRED', 'Isi nama pengguna, email, atau nomor ponsel.');
            }
            $student->update(['username' => $d['username'] ?? null, 'email' => $d['email'] ?? null, 'phone' => $d['phone'] ?? null, 'password' => $d['password'], 'status' => 'active', 'contact_verified_at' => now()]);
            $inv->update(['used_at' => now(), 'used_by' => $student->id, 'uses' => 1]);
            StudentActivation::create(['student_user_id' => $student->id, 'invitation_id' => $inv->id, 'activated_by_role' => $byRole, 'activated_at' => now(), 'ip' => request()?->ip()]);
            Audit::log('student.activated', $student, ['by' => $byRole], $student);

            return $student;
        });
    }

    /** Siswa yang sudah login menerima undangan kelas. Idempoten; tidak membuat akun baru. */
    public function acceptClassroomInvitation(string $token, User $student): ClassroomMembership
    {
        return DB::transaction(function () use ($token, $student) {
            $inv = self::findInvitation($token, 'classroom');
            $inv = AccountInvitation::lockForUpdate()->find($inv->id);
            if (! $student->hasRole('student')) {
                throw new DomainError('FORBIDDEN', 'Hanya akun siswa yang dapat menerima undangan kelas.', 403);
            }
            $existing = ClassroomMembership::where('classroom_id', $inv->classroom_id)->where('student_user_id', $student->id)->first();
            if ($existing && $existing->status === 'active') {
                return $existing; // menerima ulang tidak menggandakan
            }
            if ($inv->uses >= $inv->max_uses) {
                throw new DomainError('INVITATION_USED', 'Kuota undangan sudah habis.', 410);
            }
            $c = $inv->classroom;
            $offer = $c->offer;
            if ($offer && $offer->activeCount() >= $offer->capacity) {
                throw new DomainError('CAPACITY_FULL', 'Kapasitas les sudah penuh.');
            }
            $m = ClassroomMembership::updateOrCreate(['classroom_id' => $c->id, 'student_user_id' => $student->id], ['status' => 'active', 'source' => 'invitation', 'joined_at' => now(), 'ended_at' => null]);
            $inv->increment('uses');
            if ($offer) {
                \App\Models\TutoringAccessGrant::firstOrCreate(['offer_id' => $offer->id, 'student_user_id' => $student->id, 'status' => 'active'], ['classroom_id' => $c->id, 'source' => 'teacher_invite', 'starts_at' => now(), 'ends_at' => now()->addDays($offer->access_days)]);
            }
            $this->attributeReferralByTeacher($student, $c->teacher, 'invitation');
            UserNotification::create(['user_id' => $c->owner_teacher_id, 'title' => $student->name.' bergabung ke '.$c->name, 'url' => route('classes.show', $c)]);
            Audit::log('classroom.invitation_accepted', $m, [], $student);

            return $m;
        });
    }

    /** Siswa membuat kode wali sekali pakai (berlaku 3 hari). */
    public function guardianCode(User $student): array
    {
        return $this->issueToken(['kind' => 'guardian_link', 'target_user_id' => $student->id, 'created_by' => $student->id], 3);
    }

    /** Wali memasukkan kode; hubungan pending sampai siswa menyetujui. Nama/tanggal lahir saja tidak cukup. */
    public function requestGuardianLink(User $guardian, string $code, string $relationship = 'orang_tua'): GuardianLink
    {
        $hash = hash('sha256', strtoupper(trim($code)));
        $inv = AccountInvitation::where('token_hash', $hash)->where('kind', 'guardian_link')->first();
        if (! $inv || $inv->revoked_at || $inv->expires_at->isPast() || $inv->used_at) {
            throw new DomainError('INVALID_GUARDIAN_CODE', 'Kode wali tidak sah atau kedaluwarsa.');
        }
        if ($inv->target_user_id === $guardian->id) {
            throw new DomainError('INVALID_GUARDIAN_CODE', 'Tidak dapat menautkan akun sendiri.');
        }
        $link = GuardianLink::firstOrCreate(['guardian_user_id' => $guardian->id, 'student_user_id' => $inv->target_user_id, 'status' => 'pending'], ['method' => 'student_code', 'relationship' => $relationship, 'scope' => ['progress', 'assignments', 'payments']]);
        $inv->update(['used_at' => now(), 'used_by' => $guardian->id, 'uses' => 1]);
        UserNotification::create(['user_id' => $inv->target_user_id, 'title' => $guardian->name.' meminta terhubung sebagai wali', 'url' => route('student.guardian')]);
        Audit::log('guardian.link_requested', $link, [], $guardian);

        return $link;
    }

    public function approveGuardianLink(GuardianLink $link, User $actor): void
    {
        if ($link->student_user_id !== $actor->id && ! $actor->hasRole('platform_admin')) {
            throw new DomainError('FORBIDDEN', 'Hanya siswa yang bersangkutan yang dapat menyetujui.', 403);
        }
        if ($link->status !== 'pending') {
            throw new DomainError('INVALID_STATUS', 'Permintaan sudah diproses.');
        }
        $link->update(['status' => 'active', 'approved_by' => $actor->id, 'approved_at' => now()]);
        Audit::log('guardian.link_approved', $link, [], $actor);
    }

    public function revokeGuardianLink(GuardianLink $link, User $actor): void
    {
        if (! in_array($actor->id, [$link->student_user_id, $link->guardian_user_id]) && ! $actor->hasRole('platform_admin')) {
            throw new DomainError('FORBIDDEN', 'Tidak berwenang.', 403);
        }
        $link->update(['status' => $link->status === 'pending' ? 'rejected' : 'revoked', 'revoked_by' => $actor->id, 'revoked_at' => now()]);
        Audit::log('guardian.link_revoked', $link, [], $actor);
    }

    public static function activeChildren(User $guardian)
    {
        return User::whereIn('id', GuardianLink::where('guardian_user_id', $guardian->id)->where('status', 'active')->pluck('student_user_id'))->with('studentProfile.grade')->get();
    }

    public static function guardianCanSee(User $guardian, string $studentId): bool
    {
        return GuardianLink::where('guardian_user_id', $guardian->id)->where('student_user_id', $studentId)->where('status', 'active')->exists();
    }

    // ── Atribusi ajakan ──
    public function attributeReferral(User $student, string $code, string $source): ?ReferralAttribution
    {
        $rc = ReferralCode::where('code', strtoupper(trim($code)))->where('status', 'active')->first();
        if (! $rc) {
            return null;
        }

        return $this->attributeReferralByTeacher($student, $rc->teacher, $source, $rc);
    }

    public function attributeReferralByTeacher(User $student, User $teacher, string $source, ?ReferralCode $rc = null): ?ReferralAttribution
    {
        if ($student->id === $teacher->id || ReferralAttribution::where('student_user_id', $student->id)->exists()) {
            return null; // satu siswa hanya diatribusikan ke satu guru; ajakan diri sendiri dilarang
        }
        $rc ??= ReferralCode::where('teacher_id', $teacher->id)->where('status', 'active')->first();
        $rule = IncentiveRule::where('kind', 'referral_commission')->where('is_current', true)->first();
        if (! $rc || ! $rule) {
            return null;
        }

        return ReferralAttribution::create(['student_user_id' => $student->id, 'teacher_id' => $teacher->id, 'referral_code_id' => $rc->id, 'source' => $source, 'rule_id' => $rule->id, 'attributed_at' => now()]);
    }

    public function uniqueCode(): string
    {
        do {
            $code = 'PLT'.Str::upper(Str::random(5));
        } while (ReferralCode::where('code', $code)->exists());

        return $code;
    }

    private function assertOwner(Classroom $c, User $teacher): void
    {
        if ($c->owner_teacher_id !== $teacher->id) {
            throw new DomainError('FORBIDDEN', 'Guru hanya dapat mengelola kelas/les miliknya.', 403);
        }
    }
}
