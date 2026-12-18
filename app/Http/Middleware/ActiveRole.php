<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

/** Menentukan peran aktif (pengguna dapat memiliki beberapa peran) dan menu sidebar. */
class ActiveRole
{
    public const PRIORITY = ['platform_admin', 'school_admin', 'editor', 'reviewer', 'finance', 'teacher', 'student', 'guardian'];

    public function handle(Request $request, Closure $next)
    {
        if ($u = $request->user()) {
            $codes = $u->roleCodes();
            $role = session('role');
            if (! $role || ! in_array($role, $codes, true)) {
                $role = collect(self::PRIORITY)->first(fn ($r) => in_array($r, $codes, true)) ?? 'student';
                session(['role' => $role]);
            }
            View::share('activeRole', $role);
            View::share('userRoles', $codes);
            View::share('nav', self::nav($role, $u));
            View::share('unread', $u->inbox()->whereNull('read_at')->count());
        }

        return $next($request);
    }

    public static function nav(string $role, User $u): array
    {
        $d = ['Dashboard', 'dashboard', 'chart'];
        $lib = ['Perpustakaan', 'library.index', 'library'];

        return match ($role) {
            'platform_admin' => ['Ringkasan' => [$d], 'Konten' => [['Bank soal', 'bank.index', 'book'], ['Cakupan bank', 'coverage', 'target'], ['Antrean telaah', 'review.index', 'check'], ['Impor soal', 'import.index', 'upload'], $lib],
                'Platform' => [['Pengguna', 'admin.users', 'users'], ['Keuangan', 'finance.orders', 'wallet'], ['Pencairan', 'finance.payouts', 'cash'], ['Audit', 'admin.audit', 'shield'], ['Pengaturan', 'admin.flags', 'cog']]],
            'editor' => ['Ringkasan' => [$d], 'Konten' => [['Bank soal', 'bank.index', 'book'], ['Tulis soal', 'bank.create', 'pencil'], ['Impor soal', 'import.index', 'upload'], ['Cakupan bank', 'coverage', 'target'], ['Laporan pembahasan', 'flags.index', 'flag'], $lib]],
            'reviewer' => ['Ringkasan' => [$d], 'Telaah' => [['Antrean telaah', 'review.index', 'check'], ['Bank soal', 'bank.index', 'book'], ['Laporan pembahasan', 'flags.index', 'flag'], ['Cakupan bank', 'coverage', 'target'], $lib]],
            'finance' => ['Ringkasan' => [$d], 'Keuangan' => [['Order & pembayaran', 'finance.orders', 'wallet'], ['Pencairan guru', 'finance.payouts', 'cash'], ['Refund', 'finance.refunds', 'undo']]],
            'school_admin' => ['Ringkasan' => [$d], 'Sekolah' => [['Kelas sekolah', 'school.classes', 'users'], $lib]],
            'teacher' => ['Ringkasan' => [$d], 'Mengajar' => [['Kelas & les', 'classes.index', 'users'], ['Set soal', 'sets.index', 'layers'], ['Pilih soal dari bank', 'sets.create', 'plus'], ['Penugasan & analitik', 'assignments.index', 'clipboard'], ['Permintaan bergabung', 'requests.index', 'inbox'], ['Bank soal', 'bank.index', 'book']],
                'Usaha' => [['Penawaran les', 'offers.index', 'megaphone'], ['Pendapatan', 'earnings.index', 'wallet'], ['Membership', 'membership.index', 'star']], 'Sumber' => [$lib]],
            'student' => ['Ringkasan' => [$d], 'Belajar' => [['Tugas saya', 'student.tasks', 'clipboard'], ['Latihan mandiri', 'practice.index', 'bolt'], ['Paket TKA & UN', 'packs.index', 'target'], ['Riwayat hasil', 'student.results', 'chart'], ['Rencana belajar', 'student.plan', 'calendar']],
                'Lainnya' => [$lib, ['Les & guru', 'tutors.index', 'search'], ['Wali saya', 'student.guardian', 'users'], ['Membership', 'membership.index', 'star']]],
            'guardian' => ['Ringkasan' => [$d], 'Anak' => [['Hubungkan anak', 'guardian.link', 'plus'], ['Cari les', 'tutors.index', 'search'], ['Membership anak', 'membership.index', 'star'], $lib]],
            default => ['Ringkasan' => [$d]],
        } + ['Bantuan' => [['Panduan penggunaan', 'guide', 'help']]];
    }
}
