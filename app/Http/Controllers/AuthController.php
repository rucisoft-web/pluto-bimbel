<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Subject;
use App\Models\User;
use App\Services\AccountService;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public const DEMO = [
        ['admin@demo.pluto.id', 'Admin platform', 'Statistik platform, pengguna, cakupan bank'],
        ['guru@demo.pluto.id', 'Guru (Sari, Matematika)', 'Kelas, pilih soal dari bank, analitik, pendapatan'],
        ['siswa@demo.pluto.id', 'Siswa kelas XII', 'Tugas, latihan, paket TKA, rencana belajar'],
        ['siswa9@demo.pluto.id', 'Siswa kelas IX', 'Latihan bangun ruang bergambar'],
        ['wali@demo.pluto.id', 'Orang tua/wali', 'Pantau perkembangan anak'],
        ['editor@demo.pluto.id', 'Editor konten', 'Tulis, impor, kelola bank soal'],
        ['penelaah@demo.pluto.id', 'Penelaah', 'Antrean telaah, Bloom, hak sumber'],
        ['keuangan@demo.pluto.id', 'Petugas keuangan', 'Order, refund, pencairan guru'],
        ['adminsekolah@demo.pluto.id', 'Admin sekolah', 'Kelas formal SMA N 3 Nusantara'],
    ];

    public function loginForm()
    {
        return view('auth.login', ['demo' => config('bimbel.demo_login') ? self::DEMO : []]);
    }

    public function login(Request $request)
    {
        $d = $request->validate(['login' => 'required|string|max:120', 'password' => 'required|string']);
        $field = str_contains($d['login'], '@') ? 'email' : (preg_match('/^\+?\d{8,}$/', $d['login']) ? 'phone' : 'username');
        if (! Auth::attempt([$field => $d['login'], 'password' => $d['password'], 'status' => 'active'], $request->boolean('remember'))) {
            return back()->withInput($request->only('login'))->withErrors(['login' => 'Kombinasi akun dan kata sandi tidak cocok, atau akun belum aktif.']);
        }

        return $this->afterLogin($request);
    }

    public function demo(Request $request)
    {
        abort_unless(config('bimbel.demo_login'), 404);
        $email = $request->validate(['email' => 'required|email'])['email'];
        abort_unless(in_array($email, array_column(self::DEMO, 0), true), 404);
        $u = User::where('email', $email)->where('is_demo', true)->firstOrFail();
        Auth::login($u);

        return $this->afterLogin($request);
    }

    private function afterLogin(Request $request)
    {
        $request->session()->regenerate();
        session()->forget('role');
        $u = $request->user();
        $u->forceFill(['last_login_at' => now()])->save();
        Audit::log('auth.login', $u, [], $u);

        return redirect()->intended(route('dashboard'));
    }

    public function registerForm(Request $request)
    {
        return view('auth.register', [
            'role' => in_array($request->query('peran'), ['student', 'teacher', 'guardian']) ? $request->query('peran') : 'student',
            'grades' => Grade::with('level')->orderBy('level_id')->orderBy('number')->get(),
            'subjects' => Subject::orderBy('name')->get(),
            'ref' => $request->query('ref'),
        ]);
    }

    public function register(Request $request, AccountService $accounts)
    {
        $d = $request->validate([
            'role' => 'required|in:student,teacher,guardian',
            'name' => 'required|string|max:100',
            'email' => 'nullable|required_without:phone|email|max:120|unique:users,email',
            'phone' => 'nullable|required_without:email|string|max:20|unique:users,phone',
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'grade_id' => 'required_if:role,student|nullable|exists:grades,id',
            'subject_ids' => 'array', 'subject_ids.*' => 'integer|exists:subjects,id',
            'referral_code' => 'nullable|string|max:20',
            'consent' => 'accepted',
        ], ['consent.accepted' => 'Setujui syarat dan kebijakan privasi terlebih dahulu.', 'email.required_without' => 'Isi email atau nomor ponsel.']);
        $u = match ($d['role']) {
            'teacher' => $accounts->registerTeacher($d),
            'guardian' => $accounts->registerGuardian($d),
            default => $accounts->registerStudent($d),
        };
        Auth::login($u);
        $request->session()->regenerate();
        session()->reflash();

        return redirect()->route('verify')->with('ok', 'Akun dibuat. Masukkan kode verifikasi untuk mengamankan akun.');
    }

    public function verifyForm(Request $request)
    {
        return view('auth.verify', ['user' => $request->user(), 'code' => session('demo_verification_code')]);
    }

    public function verify(Request $request, AccountService $accounts)
    {
        $accounts->verifyContact($request->user(), $request->validate(['code' => 'required|digits:6'])['code']);

        return redirect()->route('dashboard')->with('ok', 'Kontak terverifikasi.');
    }

    public function resend(Request $request, AccountService $accounts)
    {
        $accounts->startVerification($request->user());

        return back()->with('ok', 'Kode baru dibuat.');
    }

    public function activateForm(string $token)
    {
        $inv = AccountService::findInvitation($token, 'student_activation');

        return view('auth.activate', ['token' => $token, 'student' => $inv->target, 'used' => (bool) $inv->used_at]);
    }

    public function activate(Request $request, string $token, AccountService $accounts)
    {
        $d = $request->validate([
            'username' => 'nullable|alpha_dash|min:4|max:40|unique:users,username',
            'email' => 'nullable|email|unique:users,email', 'phone' => 'nullable|string|max:20|unique:users,phone',
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'by' => 'nullable|in:student,guardian',
        ]);
        $u = $accounts->activateStudent($token, $d, $d['by'] ?? 'student');
        Auth::login($u);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('ok', 'Akun aktif. Selamat belajar!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
