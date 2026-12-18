<?php

use App\Models\User;
use App\Services\BillingService;
use App\Services\CoverageReport;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('pluto:release-earnings', function (BillingService $b) {
    $this->info('Pendapatan guru dipindah ke saldo tersedia: '.$b->releaseDueEarnings());
})->purpose('Pindahkan pendapatan guru yang melewati masa tunggu refund ke saldo tersedia');

Artisan::command('pluto:expire-subscriptions', function (BillingService $b) {
    $this->info('Langganan diakhiri: '.$b->expireSubscriptions());
})->purpose('Akhiri membership yang sudah lewat masa berlakunya');

Artisan::command('pluto:coverage {--semua}', function () {
    $rows = CoverageReport::rows(! $this->option('semua'));
    $this->table(['Kelas', 'Mapel', 'Approved', 'Target', 'Ditelaah', 'LOTS', 'MOTS', 'HOTS', 'Mutu'], array_map(fn ($r) => [$r['level'].' '.$r['grade'], $r['subject'], $r['approved'], $r['target'], $r['in_review'], $r['lots'], $r['mots'], $r['hots'], $r['quality_ok'] ? 'OK' : '-'], $rows));
    $s = CoverageReport::summary($rows);
    $this->info("{$s['met']}/{$s['combos']} kombinasi memenuhi target.");
})->purpose('Laporan cakupan bank soal per mapel × kelas (Bloom LOTS/MOTS/HOTS)');

Artisan::command('pluto:admin {email} {name}', function (string $email, string $name) {
    $pw = $this->secret('Kata sandi admin (min. 10 karakter, huruf dan angka)');
    if (strlen((string) $pw) < 10 || ! preg_match('/[A-Za-z]/', $pw) || ! preg_match('/\d/', $pw)) {
        $this->error('Kata sandi terlalu lemah.');

        return 1;
    }
    $u = User::updateOrCreate(['email' => $email], ['name' => $name, 'password' => $pw, 'status' => 'active', 'contact_verified_at' => now(), 'is_demo' => false]);
    foreach (['platform_admin', 'editor', 'reviewer', 'finance'] as $r) {
        $u->assignRole($r);
    }
    $this->info("Admin {$email} siap: peran admin platform, editor, penelaah, keuangan.");
})->purpose('Buat atau perbarui akun admin pertama (instalasi tanpa data demo)');

Artisan::command('pluto:telaah-massal {email : Email penelaah} {--terbitkan : Sekaligus terbitkan}', function (string $email, \App\Services\QuestionService $qs) {
    $r = User::where('email', $email)->firstOrFail();
    if (! in_array('reviewer', $r->roleCodes(), true)) {
        $this->error('Akun ini bukan penelaah.');

        return 1;
    }
    $sys = User::where('email', 'tim-konten@sistem.pluto.id')->value('id');
    $ids = \App\Models\Question::where('status', 'in_review')->where('owner_user_id', $sys)->pluck('id');
    if (! $ids->count() || ! $this->confirm("Setujui {$ids->count()} soal bawaan Pluto atas nama {$r->name}? Pastikan sudah memeriksa sampelnya.")) {
        return 0;
    }
    $ok = 0;
    $bar = $this->output->createProgressBar($ids->count());
    foreach ($ids as $id) {
        try {
            $q = \App\Models\Question::find($id);
            $qs->approve($q, $r, array_fill_keys(['kunci', 'pembahasan', 'bloom', 'topik', 'bahasa', 'sumber'], true), 'Telaah massal bank bawaan Pluto.');
            if ($this->option('terbitkan')) {
                $qs->publish($q->fresh(), $r);
            }
            $ok++;
        } catch (\App\Support\DomainError $e) {
        }
        $bar->advance();
    }
    $bar->finish();
    $this->newLine();
    $this->info("Disetujui: {$ok} dari {$ids->count()}.");
})->purpose('Setujui (dan terbitkan) bank soal bawaan Pluto sekaligus pada instalasi tanpa data demo');

Schedule::command('pluto:release-earnings')->hourly();
Schedule::command('pluto:expire-subscriptions')->dailyAt('00:30');
