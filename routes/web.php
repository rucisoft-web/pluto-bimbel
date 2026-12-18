<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BankController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SetController;
use Illuminate\Support\Facades\Route;

// ───────── Publik ─────────
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/panduan', [PublicController::class, 'guide'])->name('guide');
Route::get('/guru', [PublicController::class, 'tutors'])->name('tutors.index');
Route::get('/guru/{slug}', [PublicController::class, 'tutor'])->name('tutors.show');
Route::get('/les/{offer}', [PublicController::class, 'offer'])->name('offers.public');
Route::get('/templat/{file}', [PublicController::class, 'template'])->name('template')->where('file', '[a-z0-9\-]+\.csv');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::post('/masuk/demo', [AuthController::class, 'demo'])->name('login.demo');
    Route::get('/daftar', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:10,1');
    Route::get('/aktivasi/{token}', [AuthController::class, 'activateForm'])->name('activate');
    Route::post('/aktivasi/{token}', [AuthController::class, 'activate']);
});
Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');
Route::get('/undangan/{token}', [ClassController::class, 'invitation'])->name('invitation');

Route::middleware('auth')->group(function () {
    Route::get('/verifikasi', [AuthController::class, 'verifyForm'])->name('verify');
    Route::post('/verifikasi', [AuthController::class, 'verify'])->middleware('throttle:10,1');
    Route::post('/verifikasi/kirim-ulang', [AuthController::class, 'resend'])->name('verify.resend');
    Route::post('/undangan/{token}', [ClassController::class, 'acceptInvitation'])->name('invitation.accept');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/peran', [DashboardController::class, 'switchRole'])->name('role.switch');
    Route::get('/notifikasi', [DashboardController::class, 'notifications'])->name('notifications');
    Route::get('/media/{asset}', [MediaController::class, 'show'])->name('media.show');
    Route::post('/media', [MediaController::class, 'store'])->name('media.store')->middleware('role:teacher,editor,platform_admin');

    // Perpustakaan
    Route::get('/perpustakaan', [LibraryController::class, 'index'])->name('library.index');
    Route::get('/perpustakaan/tambah', [LibraryController::class, 'create'])->name('library.create');
    Route::post('/perpustakaan', [LibraryController::class, 'store'])->name('library.store');
    Route::get('/perpustakaan/{book}', [LibraryController::class, 'show'])->name('library.show');
    Route::get('/perpustakaan/{book}/ubah', [LibraryController::class, 'edit'])->name('library.edit');
    Route::put('/perpustakaan/{book}', [LibraryController::class, 'update'])->name('library.update');
    Route::delete('/perpustakaan/{book}', [LibraryController::class, 'destroy'])->name('library.destroy');
    Route::get('/perpustakaan/{book}/unduh', [LibraryController::class, 'download'])->name('library.download');
    Route::get('/perpustakaan/{book}/baca', [LibraryController::class, 'read'])->name('library.read');

    // Bank soal
    Route::middleware('role:teacher,editor,reviewer,platform_admin')->group(function () {
        Route::get('/bank', [BankController::class, 'index'])->name('bank.index');
        Route::get('/bank/tulis', [BankController::class, 'create'])->name('bank.create')->middleware('role:editor,platform_admin,teacher');
        Route::post('/bank', [BankController::class, 'store'])->name('bank.store')->middleware('role:editor,platform_admin,teacher');
        Route::get('/bank/{question}', [BankController::class, 'show'])->name('bank.show');
        Route::get('/bank/{question}/ubah', [BankController::class, 'edit'])->name('bank.edit');
        Route::put('/bank/{question}', [BankController::class, 'update'])->name('bank.update');
        Route::post('/bank/{question}/ajukan', [BankController::class, 'submit'])->name('bank.submit');
        Route::get('/cakupan', [AdminController::class, 'coverage'])->name('coverage');
        Route::get('/laporan-pembahasan', [ReviewController::class, 'flags'])->name('flags.index');
        Route::post('/laporan-pembahasan/{flag}', [ReviewController::class, 'resolveFlag'])->name('flags.resolve');
    });
    Route::middleware('role:reviewer,platform_admin')->group(function () {
        Route::get('/telaah', [ReviewController::class, 'index'])->name('review.index');
        Route::get('/telaah/{question}', [ReviewController::class, 'show'])->name('review.show');
        Route::post('/telaah/{question}/setujui', [ReviewController::class, 'approve'])->name('review.approve');
        Route::post('/telaah/{question}/tolak', [ReviewController::class, 'reject'])->name('review.reject');
        Route::post('/telaah/{question}/terbitkan', [ReviewController::class, 'publish'])->name('review.publish');
    });
    Route::middleware('role:editor,platform_admin')->group(function () {
        Route::get('/impor', [ImportController::class, 'index'])->name('import.index');
        Route::post('/impor', [ImportController::class, 'upload'])->name('import.upload');
        Route::get('/impor/{batch}', [ImportController::class, 'show'])->name('import.show');
        Route::post('/impor/{batch}/konfirmasi', [ImportController::class, 'confirm'])->name('import.confirm');
        Route::post('/impor/{batch}/batalkan', [ImportController::class, 'rollback'])->name('import.rollback');
        Route::get('/ekspor-bank', [ImportController::class, 'export'])->name('import.export');
    });

    // Guru
    Route::middleware('role:teacher')->group(function () {
        Route::get('/kelas', [ClassController::class, 'index'])->name('classes.index');
        Route::post('/kelas', [ClassController::class, 'store'])->name('classes.store');
        Route::get('/kelas/{classroom}', [ClassController::class, 'show'])->name('classes.show');
        Route::post('/kelas/{classroom}/undangan', [ClassController::class, 'invite'])->name('classes.invite');
        Route::post('/kelas/{classroom}/siswa', [ClassController::class, 'registerStudent'])->name('classes.student');
        Route::get('/penawaran', [ClassController::class, 'offers'])->name('offers.index');
        Route::post('/penawaran', [ClassController::class, 'saveOffer'])->name('offers.store');
        Route::post('/penawaran/{offer}/terbitkan', [ClassController::class, 'publishOffer'])->name('offers.publish');
        Route::get('/permintaan', [ClassController::class, 'requests'])->name('requests.index');
        Route::post('/permintaan/{inquiry}/{decision}', [ClassController::class, 'decide'])->name('requests.decide')->where('decision', 'terima|tolak');
        Route::get('/pendapatan', [FinanceController::class, 'earnings'])->name('earnings.index');
        Route::post('/pendapatan/cairkan', [FinanceController::class, 'requestPayout'])->name('earnings.payout');

        Route::get('/set', [SetController::class, 'index'])->name('sets.index');
        Route::get('/set/buat', [SetController::class, 'create'])->name('sets.create');
        Route::get('/set/bank.json', [SetController::class, 'bankJson'])->name('sets.bank');
        Route::post('/set', [SetController::class, 'store'])->name('sets.store');
        Route::get('/set/{set}', [SetController::class, 'show'])->name('sets.show');
        Route::post('/set/{set}/salin', [SetController::class, 'duplicate'])->name('sets.duplicate');
        Route::post('/set/{set}/tugaskan', [SetController::class, 'assign'])->name('sets.assign');
        Route::get('/penugasan', [SetController::class, 'assignments'])->name('assignments.index');
        Route::get('/penugasan/{assignment}', [SetController::class, 'assignment'])->name('assignments.show');
        Route::post('/penugasan/{assignment}/rilis', [SetController::class, 'release'])->name('assignments.release');
    });

    // Siswa
    Route::middleware('role:student')->group(function () {
        Route::get('/tugas', [PlayerController::class, 'tasks'])->name('student.tasks');
        Route::post('/tugas/{assignment}/mulai', [PlayerController::class, 'start'])->name('player.start');
        Route::get('/kerjakan/{attempt}', [PlayerController::class, 'play'])->name('player.play');
        Route::post('/kerjakan/{attempt}/jawab', [PlayerController::class, 'save'])->name('player.save');
        Route::post('/kerjakan/{attempt}/kumpulkan', [PlayerController::class, 'submit'])->name('player.submit');
        Route::post('/kerjakan/{attempt}/lapor/{version}', [PlayerController::class, 'flag'])->name('player.flag');
        Route::get('/latihan', [PlayerController::class, 'practice'])->name('practice.index');
        Route::post('/latihan', [PlayerController::class, 'startPractice'])->name('practice.start');
        Route::get('/paket', [PlayerController::class, 'packs'])->name('packs.index');
        Route::post('/paket/{set}', [PlayerController::class, 'startPack'])->name('packs.start');
        Route::get('/hasil', [PlayerController::class, 'results'])->name('student.results');
        Route::get('/rencana', [PlayerController::class, 'plan'])->name('student.plan');
        Route::post('/rencana', [PlayerController::class, 'addPlan'])->name('student.plan.add');
        Route::get('/wali-saya', [GuardianController::class, 'studentSide'])->name('student.guardian');
        Route::post('/wali-saya/{link}/{decision}', [GuardianController::class, 'decide'])->name('student.guardian.decide')->where('decision', 'setujui|cabut');
        Route::post('/les/{offer}/gabung', [PublicController::class, 'join'])->name('offers.join');
    });
    Route::get('/hasil/{attempt}', [PlayerController::class, 'result'])->name('player.result');

    // Wali
    Route::middleware('role:guardian')->group(function () {
        Route::get('/wali/hubungkan', [GuardianController::class, 'linkForm'])->name('guardian.link');
        Route::post('/wali/hubungkan', [GuardianController::class, 'link']);
        Route::get('/wali/anak/{child}', [GuardianController::class, 'child'])->name('guardian.child');
    });

    // Membership & pembayaran simulasi
    Route::get('/membership', [FinanceController::class, 'membership'])->name('membership.index');
    Route::post('/membership/{planVersion}', [FinanceController::class, 'buy'])->name('membership.buy');
    Route::post('/les/{offer}/bayar', [FinanceController::class, 'buyTutoring'])->name('offers.buy');
    Route::get('/bayar/{order}', [FinanceController::class, 'pay'])->name('pay.show');
    Route::post('/bayar/{order}', [FinanceController::class, 'paySimulate'])->name('pay.simulate');

    // Keuangan
    Route::middleware('role:finance,platform_admin')->group(function () {
        Route::get('/keuangan/order', [FinanceController::class, 'orders'])->name('finance.orders');
        Route::get('/keuangan/pencairan', [FinanceController::class, 'payouts'])->name('finance.payouts');
        Route::post('/keuangan/pencairan/{payout}/{action}', [FinanceController::class, 'payoutAction'])->name('finance.payout.action')->where('action', 'setujui|bayar|tolak');
        Route::get('/keuangan/refund', [FinanceController::class, 'refunds'])->name('finance.refunds');
        Route::post('/keuangan/refund/{item}', [FinanceController::class, 'refund'])->name('finance.refund');
    });

    // Admin
    Route::middleware('role:platform_admin')->group(function () {
        Route::get('/admin/pengguna', [AdminController::class, 'users'])->name('admin.users');
        Route::get('/admin/audit', [AdminController::class, 'audit'])->name('admin.audit');
        Route::get('/admin/pengaturan', [AdminController::class, 'flags'])->name('admin.flags');
        Route::post('/admin/pengaturan/{flag}', [AdminController::class, 'toggleFlag'])->name('admin.flags.toggle');
    });
    Route::middleware('role:school_admin')->get('/sekolah/kelas', [AdminController::class, 'schoolClasses'])->name('school.classes');
});
