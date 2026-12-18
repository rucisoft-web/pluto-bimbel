<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Attempt;
use App\Models\Classroom;
use App\Models\ImportBatch;
use App\Models\Question;
use App\Models\QuestionSet;
use App\Models\ReferenceBook;
use App\Models\TutoringOffer;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/** Membuka setiap halaman untuk setiap peran demo (butuh basis data demo hasil db:seed). */
class PageSmokeTest extends TestCase
{
    use DatabaseTransactions;

    private function as(string $email, string $role)
    {
        return $this->actingAs(User::where('email', $email)->firstOrFail())->withSession(['role' => $role]);
    }

    private function check(string $email, string $role, array $urls): void
    {
        foreach ($urls as $url) {
            $r = $this->as($email, $role)->get($url);
            $this->assertContains($r->status(), [200], "$role $url → {$r->status()} ".mb_substr(strip_tags($r->getContent()), 0, 400));
        }
    }

    public function test_public_pages(): void
    {
        foreach (['/', '/masuk', '/daftar', '/guru', '/panduan', '/templat/contoh-soal.csv', '/les/'.TutoringOffer::where('status', 'published')->value('id')] as $u) {
            $this->get($u)->assertOk();
        }
    }

    public function test_admin_pages(): void
    {
        $q = Question::whereNotNull('current_version_id')->whereHas('currentVersion', fn ($v) => $v->whereNotNull('media_json'))->value('id');
        $this->check('admin@demo.pluto.id', 'platform_admin', ['/dashboard', '/bank', '/bank?bloom=C4&grade_id=9', "/bank/$q", '/cakupan', '/cakupan?topik=1&semua=1', '/telaah', '/impor', '/impor/'.ImportBatch::value('id'),
            '/admin/pengguna', '/admin/audit', '/admin/pengaturan', '/keuangan/order', '/keuangan/pencairan', '/keuangan/refund', '/perpustakaan', '/perpustakaan/tambah', '/perpustakaan/'.ReferenceBook::value('id'), '/notifikasi', '/laporan-pembahasan']);
    }

    public function test_teacher_pages(): void
    {
        $t = User::where('email', 'guru@demo.pluto.id')->first();
        $set = QuestionSet::where('owner_teacher_id', $t->id)->first();
        $a = Assignment::where('assigned_by', $t->id)->whereHas('attempts')->first();
        $c = Classroom::where('owner_teacher_id', $t->id)->first();
        $this->check('guru@demo.pluto.id', 'teacher', ['/dashboard', '/kelas', "/kelas/{$c->id}", '/set', '/set/buat', '/set/bank.json?grade_id=9&subject_id=2', "/set/{$set->id}", '/penugasan', "/penugasan/{$a->id}",
            '/permintaan', '/penawaran', '/pendapatan', '/membership', '/bank', '/bank/tulis', '/perpustakaan', '/perpustakaan/tambah']);
    }

    public function test_student_pages(): void
    {
        $s = User::where('email', 'siswa@demo.pluto.id')->first();
        $at = Attempt::where('user_id', $s->id)->where('status', 'submitted')->first();
        $this->check('siswa@demo.pluto.id', 'student', ['/dashboard', '/tugas', '/latihan', '/paket', '/hasil', "/hasil/{$at->id}", '/rencana', '/wali-saya', '/wali-saya?kode=1', '/guru', '/membership', '/perpustakaan', '/panduan']);
        $this->check('siswa9@demo.pluto.id', 'student', ['/dashboard', '/latihan', '/paket']);
    }

    public function test_other_roles(): void
    {
        $this->check('wali@demo.pluto.id', 'guardian', ['/dashboard', '/wali/hubungkan', '/membership', '/guru']);
        $child = \App\Services\AccountService::activeChildren(User::where('email', 'wali@demo.pluto.id')->first())->first();
        $this->check('wali@demo.pluto.id', 'guardian', ["/wali/anak/{$child->id}"]);
        $this->check('editor@demo.pluto.id', 'editor', ['/dashboard', '/bank', '/bank/tulis', '/impor', '/cakupan', '/laporan-pembahasan']);
        $q = Question::where('status', 'in_review')->value('id');
        $this->check('penelaah@demo.pluto.id', 'reviewer', ['/dashboard', '/telaah', "/telaah/$q"]);
        $this->check('keuangan@demo.pluto.id', 'finance', ['/dashboard', '/keuangan/order', '/keuangan/pencairan', '/keuangan/refund']);
        $this->check('adminsekolah@demo.pluto.id', 'school_admin', ['/dashboard', '/sekolah/kelas', '/perpustakaan']);
    }
}
