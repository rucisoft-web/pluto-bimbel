<?php

namespace Database\Seeders;

use App\Content\Mat12Bank;
use App\Content\Mat6Bank;
use App\Content\Mat9Bank;
use App\Models\Assignment;
use App\Models\Attempt;
use App\Models\Classroom;
use App\Models\ClassroomMembership;
use App\Models\Grade;
use App\Models\GuardianLink;
use App\Models\MembershipPlan;
use App\Models\OrderItem;
use App\Models\PayoutDestination;
use App\Models\Question;
use App\Models\QuestionFlag;
use App\Models\QuestionSet;
use App\Models\QuestionSource;
use App\Models\QuestionVersion;
use App\Models\ReferenceBook;
use App\Models\ReferenceBookDownload;
use App\Models\ReferralCode;
use App\Models\School;
use App\Models\SourceRightsReview;
use App\Models\StudySession;
use App\Models\Subject;
use App\Models\TeacherSchoolAffiliation;
use App\Models\Tenant;
use App\Models\Topic;
use App\Models\TutoringFeedback;
use App\Models\TutoringInquiry;
use App\Models\User;
use App\Services\AccountService;
use App\Services\AssessmentService;
use App\Services\BillingService;
use App\Services\ImportService;
use App\Services\LibraryService;
use App\Services\Payments\SimulatedProvider;
use App\Services\QuestionService;
use App\Services\TutoringService;
use App\Support\MiniPdf;
use Illuminate\Database\Seeder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Data demo yang mengisi semua grafik: ±12 minggu aktivitas guru, siswa, wali, penelaah, keuangan, dan sekolah.
 * Persetujuan soal oleh penelaah demo ditandai is_demo_fixture agar tidak disangka hasil telaah manusia.
 */
class DemoSeeder extends Seeder
{
    public const PW = 'demo12345';

    private Carbon $today;
    private AccountService $acc;
    private AssessmentService $as;
    private BillingService $bill;
    private TutoringService $tut;
    private QuestionService $qs;
    private array $u = [];
    private array $grades = [];
    private array $ability = [];

    private const NAMES = ['Dimas Pratama', 'Nadia Putri', 'Raka Saputra', 'Kirana Ayu', 'Bima Nugraha', 'Salsa Maharani', 'Fikri Ramadhan', 'Aulia Rahma', 'Galang Wicaksono', 'Citra Lestari',
        'Yoga Permana', 'Intan Permata', 'Rizky Hidayat', 'Tiara Anggraini', 'Farhan Akbar', 'Nabila Zahra', 'Arya Mahendra', 'Dewi Kartika', 'Hafiz Maulana', 'Laras Sekar',
        'Ilham Syahputra', 'Putu Ayu Lestari', 'Made Arimbawa', 'Siti Khadijah', 'Teguh Santoso', 'Anisa Fitri', 'Kevin Tanoto', 'Yohana Simanjuntak', 'Reza Pahlevi', 'Melati Kusuma',
        'Gilang Ramadhan', 'Zahra Amalia', 'Fajar Nugroho', 'Ayu Wandira', 'Rendi Firmansyah', 'Lintang Kinasih', 'Daffa Alfarizi', 'Shinta Dewanti', 'Bagas Prakoso', 'Keisha Nur'];

    public function run(): void
    {
        mt_srand(20261214);
        $this->today = Carbon::now()->setTime(10, 0);
        $this->acc = app(AccountService::class);
        $this->as = app(AssessmentService::class);
        $this->bill = app(BillingService::class);
        $this->tut = app(TutoringService::class);
        $this->qs = app(QuestionService::class);
        foreach (Grade::with('level')->get() as $g) {
            $this->grades[$g->level->code][$g->number] = $g;
        }

        $this->staff();
        $this->call(ContentSeeder::class);
        $this->reviews();
        $this->schoolsAndTeachers();
        $this->students();
        $this->tutoring();
        $this->setsAndAssignments();
        $this->packsAndPractice();
        $this->guardians();
        $this->billing();
        $this->extras();
        $this->library();
        $this->spreadAuthoring();
        Carbon::setTestNow();
        $this->command?->info('Data demo selesai. Sandi semua akun: '.self::PW);
    }

    private function at(Carbon $t): void
    {
        Carbon::setTestNow($t);
    }

    private function ago(int $days, int $hour = 10): Carbon
    {
        return $this->today->copy()->subDays($days)->setTime($hour, mt_rand(0, 59));
    }

    private function user(string $key, string $name, string $email, array $roles, ?string $tenant = null, int $daysAgo = 140): User
    {
        $this->at($this->ago($daysAgo));
        $u = User::create(['name' => $name, 'email' => $email, 'password' => self::PW, 'status' => 'active', 'contact_verified_at' => now(), 'is_demo' => true]);
        foreach ($roles as $r) {
            $u->assignRole($r, $tenant);
        }

        return $this->u[$key] = $u;
    }

    // ───────── Staf platform ─────────
    private function staff(): void
    {
        $this->user('admin', 'Admin Pluto', 'admin@demo.pluto.id', ['platform_admin'], null, 170);
        $this->user('editor', 'Eka Editor', 'editor@demo.pluto.id', ['editor'], null, 165);
        $this->user('reviewer', 'Rahmat Penelaah', 'penelaah@demo.pluto.id', ['reviewer'], null, 160);
        $this->user('reviewer2', 'Wulan Penelaah', 'penelaah2@demo.pluto.id', ['reviewer'], null, 150);
        $this->user('finance', 'Fina Keuangan', 'keuangan@demo.pluto.id', ['finance'], null, 160);
        $this->at($this->ago(100));
    }

    // ───────── Telaah bank soal ─────────
    private function reviews(): void
    {
        $mat = Question::where('status', 'in_review')->orderBy('external_id')->get();
        $ids = $mat->pluck('id')->all();
        shuffle($ids);
        $n = count($ids);
        $approve = array_slice($ids, 0, (int) round($n * 0.72));
        $reject = array_slice($ids, (int) round($n * 0.72), 14);
        $reviewers = [$this->u['reviewer'], $this->u['reviewer2']];
        $notes = ['Pengecoh C terlalu mudah ditebak; perbaiki.', 'Pembahasan langkah 2 kurang jelas.', 'Gambar perlu label satuan.', 'Redaksi soal ambigu, sebutkan satuan.'];
        foreach ($approve as $i => $id) {
            $week = 12 - intdiv($i * 12, max(1, count($approve)));
            $this->at($this->ago($week * 7 - mt_rand(0, 5), mt_rand(8, 16)));
            $q = Question::find($id);
            $r = $reviewers[$i % 2];
            $this->qs->approve($q, $r, ['kunci' => true, 'pembahasan' => true, 'sumber' => true, 'bloom' => true], 'Disetujui (fixture demo).', true);
            if ($i % 10 !== 0) {
                $this->qs->publish(Question::find($id), $r);
            }
        }
        foreach ($reject as $i => $id) {
            $this->at($this->ago(mt_rand(3, 70), 14));
            $this->qs->reject(Question::find($id), $reviewers[$i % 2], $notes[$i % 4], ['kunci' => true, 'pembahasan' => false]);
        }
        // Umur antrean beragam.
        foreach (Question::where('status', 'in_review')->pluck('id') as $id) {
            DB::table('questions')->where('id', $id)->update(['updated_at' => $this->ago(mt_rand(0, 12))]);
        }
        foreach ([['cleared', 'Soal orisinal karya tim; lisensi original.'], ['cleared', 'Latihan selaras buku teks; tidak menyalin teks buku.'], ['pending', 'Menunggu bukti izin naskah UN 2019.'], ['restricted', 'Hanya untuk latihan internal, tidak untuk ekspor.']] as $i => [$st, $basis]) {
            SourceRightsReview::create(['source_id' => QuestionSource::first()->id, 'status' => $st, 'basis' => $basis, 'scope' => ['paid_service' => $st === 'cleared', 'export' => $st === 'cleared'], 'reviewer_id' => $st === 'pending' ? null : $this->u['reviewer']->id, 'reviewed_at' => $st === 'pending' ? null : $this->ago(30 + $i * 9)]);
        }
    }

    // ───────── Sekolah dan guru ─────────
    private function schoolsAndTeachers(): void
    {
        $this->at($this->ago(130));
        $ta = Tenant::create(['name' => 'SD Negeri 1 Harapan', 'type' => 'school']);
        $tb = Tenant::create(['name' => 'SMA Negeri 3 Nusantara', 'type' => 'school']);
        $this->u['schoolA'] = School::create(['tenant_id' => $ta->id, 'name' => 'SD Negeri 1 Harapan', 'npsn' => '20100001', 'city' => 'Bandung', 'level_code' => 'SD']);
        $this->u['schoolB'] = School::create(['tenant_id' => $tb->id, 'name' => 'SMA Negeri 3 Nusantara', 'npsn' => '20200003', 'city' => 'Semarang', 'level_code' => 'SMA']);
        $this->u['schoolC'] = School::create(['name' => 'SMP Negeri 5 Cendekia', 'npsn' => '20300005', 'city' => 'Makassar', 'level_code' => 'SMP']);
        $this->user('schooladmin', 'Hendra Kepala TU', 'adminsekolah@demo.pluto.id', ['school_admin'], $tb->id, 128);
        $this->u['tenantB'] = $tb;

        $mat = Subject::where('code', 'MAT')->value('id');
        $bin = Subject::where('code', 'BIN')->value('id');
        $big = Subject::where('code', 'BIG')->value('id');
        $defs = [
            ['guru', 'Sari Wulandari', 'guru@demo.pluto.id', [$mat], 6, 12, 'Guru Matematika · persiapan TKA SD, SMP, SMA', 120],
            ['guru2', 'Andi Kurniawan', 'guru2@demo.pluto.id', [$bin], 4, 9, 'Bahasa Indonesia yang menyenangkan', 110],
            ['guru3', 'Rina Marbun', 'guru3@demo.pluto.id', [$big], 9, 12, 'English for TKA & daily use', 95],
        ];
        foreach ($defs as [$k, $name, $email, $subs, $gmin, $gmax, $headline, $ago]) {
            $this->at($this->ago($ago));
            $t = $this->acc->registerTeacher(['name' => $name, 'email' => $email, 'password' => self::PW, 'subject_ids' => $subs, 'grade_min' => $gmin, 'grade_max' => $gmax, 'headline' => $headline]);
            $t->update(['contact_verified_at' => now(), 'is_demo' => true]);
            $t->teacherProfile->update(['bio' => 'Mengajar lebih dari '.mt_rand(5, 14).' tahun. Fokus pada pemahaman konsep dan latihan bertahap sesuai taksonomi Bloom.', 'method_summary' => 'Diagnostik awal, latihan bertahap C1–C6, umpan balik mingguan.', 'experience_years' => mt_rand(5, 14), 'identity_status' => $k === 'guru' ? 'verified' : 'pending', 'experience_verified' => $k === 'guru']);
            PayoutDestination::create(['teacher_id' => $t->id, 'bank_name' => ['BCA', 'BRI', 'Mandiri'][count($this->u) % 3], 'account_holder' => $name, 'account_last4' => (string) mt_rand(1000, 9999), 'account_encrypted' => encrypt('1234567890'), 'verified_at' => now()]);
            $this->u[$k] = $t;
        }
        TeacherSchoolAffiliation::create(['teacher_user_id' => $this->u['guru']->id, 'school_id' => $this->u['schoolB']->id, 'status' => 'verified', 'verified_by' => $this->u['schooladmin']->id, 'verified_at' => $this->ago(118)]);
        $this->u['guru']->assignRole('teacher', $tb->id);
    }

    // ───────── Siswa ─────────
    private function students(): void
    {
        $plan = [12 => 16, 9 => 12, 6 => 9, 4 => 3];
        $lv = [12 => 'SMA', 9 => 'SMP', 6 => 'SD', 4 => 'SD'];
        $school = [12 => 'schoolB', 9 => 'schoolC', 6 => 'schoolA', 4 => 'schoolA'];
        $mainEmail = [12 => 'siswa@demo.pluto.id', 9 => 'siswa9@demo.pluto.id', 6 => 'siswa6@demo.pluto.id', 4 => 'siswa4@demo.pluto.id'];
        $ref = ReferralCode::where('teacher_id', $this->u['guru']->id)->value('code');
        $ni = 0;
        foreach ($plan as $g => $count) {
            for ($i = 0; $i < $count; $i++) {
                $name = self::NAMES[$ni++ % count(self::NAMES)];
                $email = $i === 0 ? $mainEmail[$g] : 'siswa.'.strtolower(strtok($name, ' ')).$g.'@demo.pluto.id';
                $this->at($this->ago(mt_rand(60, 110)));
                $s = $this->acc->registerStudent(['name' => $name, 'email' => $email, 'password' => self::PW, 'grade_id' => $this->grades[$lv[$g]][$g]->id,
                    'school_id' => $this->u[$school[$g]]->id, 'birth_year' => 2026 - $g - 6, 'referral_code' => ($i % 2 === 0 && $g >= 6) ? $ref : null]);
                $s->update(['contact_verified_at' => now(), 'is_demo' => true]);
                $this->u['s'.$g][] = $s;
                $this->ability[$s->id] = $i === 0 ? 0.74 : (0.45 + mt_rand(0, 45) / 100);
            }
        }
        $this->u['siswa12'] = $this->u['s12'][0];
        $this->u['siswa9'] = $this->u['s9'][0];
        $this->u['siswa6'] = $this->u['s6'][0];
        $this->u['siswa4'] = $this->u['s4'][0];
    }

    // ───────── Les dan kelas ─────────
    private function tutoring(): void
    {
        $g = $this->u['guru'];
        $mat = Subject::where('code', 'MAT')->value('id');
        $bin = Subject::where('code', 'BIN')->value('id');
        $big = Subject::where('code', 'BIG')->value('id');
        $this->at($this->ago(100));
        // Guru Sari berlangganan Guru Pro agar dapat membuka banyak les.
        $pro = MembershipPlan::where('plan_code', 'guru-pro')->first()->current;
        foreach ([100, 70, 40, 10] as $d) {
            $this->at($this->ago($d));
            $o = $this->bill->membershipOrder($g, $g, $pro);
            $this->bill->markPaid($o, now());
        }
        $this->at($this->ago(98));
        $offers = [
            'xii' => [$g, ['title' => 'Intensif TKA Matematika Kelas XII', 'mode' => 'group', 'subject_id' => $mat, 'description' => 'Dimensi tiga, statistika, peluang, kesebangunan. Latihan mingguan dan tryout TKA.', 'capacity' => 20, 'is_paid' => true, 'price_minor' => 250000, 'access_days' => 30, 'grade_ids' => [$this->grades['SMA'][12]->id, $this->grades['SMK'][12]->id], 'target_topics' => 'Dimensi tiga; Statistika; Peluang']],
            'ix' => [$g, ['title' => 'Klinik Matematika Kelas IX', 'mode' => 'group', 'subject_id' => $mat, 'description' => 'Pendampingan gratis bab perpangkatan, fungsi kuadrat, transformasi.', 'capacity' => 15, 'is_paid' => false, 'grade_ids' => [$this->grades['SMP'][9]->id]]],
            'vi' => [$g, ['title' => 'Privat Matematika Kelas VI', 'mode' => 'one_to_one', 'subject_id' => $mat, 'description' => 'Pecahan, rasio, skala, peluang — satu guru satu siswa.', 'capacity' => 3, 'is_paid' => true, 'price_minor' => 400000, 'access_days' => 30, 'grade_ids' => [$this->grades['SD'][6]->id]]],
            'bin' => [$this->u['guru2'], ['title' => 'Membaca Cermat SD–SMP', 'mode' => 'group', 'subject_id' => $bin, 'description' => 'Strategi membaca teks informasi dan sastra.', 'capacity' => 25, 'is_paid' => false, 'grade_ids' => [$this->grades['SD'][6]->id, $this->grades['SMP'][9]->id]]],
            'big' => [$this->u['guru3'], ['title' => 'English Booster XII', 'mode' => 'group', 'subject_id' => $big, 'description' => 'Reading & grammar for TKA.', 'capacity' => 20, 'is_paid' => true, 'price_minor' => 150000, 'access_days' => 30, 'grade_ids' => [$this->grades['SMA'][12]->id]]],
        ];
        foreach ($offers as $k => [$t, $d]) {
            $o = $this->tut->saveOffer($t, $d);
            $this->tut->publish($o, $t);
            $this->u['offer_'.$k] = $o;
        }
        // Siswa XII membeli les intensif (bagi hasil).
        foreach (array_slice($this->u['s12'], 0, 11) as $i => $s) {
            $this->at($this->ago(95 - $i * 3));
            $inq = $this->tut->requestJoin($this->u['offer_xii'], $s, $s, 'Ingin persiapan TKA.');
            $this->tut->accept($inq, $g);
            $order = $this->bill->tutoringOrder($s, $s, $this->u['offer_xii']);
            $this->bill->markPaid($order, now()->addHours(2));
            if ($i < 6) { // perpanjangan bulan berikutnya
                $this->at($this->ago(60 - $i * 3));
                $this->bill->markPaid($this->bill->tutoringOrder($s, $s, $this->u['offer_xii']), now());
            }
        }
        foreach (array_slice($this->u['s9'], 0, 10) as $i => $s) {
            $this->at($this->ago(90 - $i * 2));
            $this->tut->accept($this->tut->requestJoin($this->u['offer_ix'], $s, $s), $g);
        }
        foreach (array_slice($this->u['s6'], 0, 2) as $i => $s) {
            $this->at($this->ago(88 - $i * 5));
            $this->tut->accept($this->tut->requestJoin($this->u['offer_vi'], $s, $s), $g);
            $this->bill->markPaid($this->bill->tutoringOrder($s, $s, $this->u['offer_vi']), now());
        }
        foreach (array_merge(array_slice($this->u['s6'], 2, 5), array_slice($this->u['s9'], 6, 4)) as $s) {
            $this->at($this->ago(mt_rand(40, 85)));
            $this->tut->accept($this->tut->requestJoin($this->u['offer_bin'], $s, $s), $this->u['guru2']);
        }
        foreach (array_slice($this->u['s12'], 5, 6) as $i => $s) {
            $this->at($this->ago(80 - $i * 4));
            $this->tut->accept($this->tut->requestJoin($this->u['offer_big'], $s, $s), $this->u['guru3']);
            $this->bill->markPaid($this->bill->tutoringOrder($s, $s, $this->u['offer_big']), now());
        }
        // Permintaan menunggu dan ditolak.
        $this->at($this->ago(2));
        $this->tut->requestJoin($this->u['offer_xii'], $this->u['s12'][13], $this->u['s12'][13], 'Boleh ikut mulai minggu depan?');
        $this->tut->requestJoin($this->u['offer_ix'], $this->u['s9'][11], $this->u['s9'][11]);
        $this->at($this->ago(20));
        $dec = $this->tut->requestJoin($this->u['offer_vi'], $this->u['s6'][4], $this->u['s6'][4]);
        $this->tut->decline($dec, $g);

        // Kelas formal sekolah (SMA N 3 Nusantara) dengan undangan kelas.
        $this->at($this->ago(92));
        $formal = Classroom::create(['owner_teacher_id' => $g->id, 'school_id' => $this->u['schoolB']->id, 'tenant_id' => $this->u['tenantB']->id, 'subject_id' => $mat, 'classroom_type' => 'school_formal', 'name' => 'XII MIPA 1 · Matematika']);
        [, $token] = $this->acc->classroomInvitation($formal, $g, 40, 30);
        foreach ($this->u['s12'] as $i => $s) {
            if ($i === 0) {
                continue;
            }
            $this->at($this->ago(91 - $i));
            $this->acc->acceptClassroomInvitation($token, $s);
        }
        $this->u['formal'] = $formal;
        // Siswa didaftarkan guru lalu diaktifkan (alur aktivasi).
        $this->at($this->ago(89));
        [$st, $tok] = $this->acc->registerStudentByTeacher($formal, $g, ['name' => 'Bayu Anggara', 'grade_id' => $this->grades['SMA'][12]->id, 'school_id' => $this->u['schoolB']->id]);
        $this->at($this->ago(88));
        $act = $this->acc->activateStudent($tok, ['email' => 'siswa.bayu12@demo.pluto.id', 'password' => self::PW, 'password_confirmation' => self::PW]);
        $act->update(['is_demo' => true, 'contact_verified_at' => now()]);
        $this->u['s12'][] = $act;
        $this->ability[$act->id] = 0.6;
        $this->at($this->ago(3));
        $this->acc->registerStudentByTeacher($formal, $g, ['name' => 'Citra Belum Aktif', 'grade_id' => $this->grades['SMA'][12]->id, 'school_id' => $this->u['schoolB']->id]);
        // Kelas IX dan VI untuk siswa utama (gratis/privat) sudah melalui penawaran.
        // Siswa utama XII juga anggota kelas formal.
        ClassroomMembership::firstOrCreate(['classroom_id' => $formal->id, 'student_user_id' => $this->u['siswa12']->id], ['status' => 'active', 'source' => 'invitation', 'joined_at' => $this->ago(90)]);
    }

    private function classOf(string $offerKey): Classroom
    {
        return Classroom::where('tutoring_offer_id', $this->u['offer_'.$offerKey]->id)->first();
    }

    /** Pilih n soal dari bank per topik (yang disetujui), seimbang lintas topik. */
    private function pick(array $topicCodes, int $n, int $gradeId): array
    {
        $topicIds = Topic::whereIn('code', $topicCodes)->where('grade_id', $gradeId)->pluck('id');
        $pool = AssessmentService::usableQuestions()->whereIn('topic_id', $topicIds)->get(['id', 'topic_id'])->groupBy('topic_id')->map(fn ($c) => $c->pluck('id')->shuffle()->values());
        $out = [];
        $k = 0;
        while (count($out) < $n && $pool->flatten()->count() > count($out)) {
            foreach ($pool as $tid => $ids) {
                if (isset($ids[$k]) && count($out) < $n) {
                    $out[] = $ids[$k];
                }
            }
            $k++;
        }

        return $out;
    }

    // ───────── Set soal, penugasan, pengerjaan ─────────
    private function setsAndAssignments(): void
    {
        $g = $this->u['guru'];
        $mat = Subject::where('code', 'MAT')->first();
        $sets = [
            // [kelas, jenjang, judul, topik, jumlah, tujuan, kelas tujuan, minggu]
            [12, 'SMA', 'Jarak Titik, Garis, dan Bidang', ['MAT12-JARAK-ANTARTITIK', 'MAT12-JARAK-TITIK-GARIS', 'MAT12-JARAK-TITIK-BIDANG'], 20, 'practice', 'xii', [11, 10]],
            [12, 'SMA', 'Statistika Data Kelompok', ['MAT12-PENYAJIAN-DATA-KELOMPOK', 'MAT12-PEMUSATAN-DATA-KELOMPOK', 'MAT12-PENYEBARAN-DATA-KELOMPOK'], 20, 'homework', 'xii', [9, 8]],
            [12, 'SMA', 'Kaidah Pencacahan', ['MAT12-ATURAN-PENCACAHAN', 'MAT12-PERMUTASI', 'MAT12-KOMBINASI'], 15, 'quiz', 'formal', [7]],
            [12, 'SMA', 'Peluang Kejadian Majemuk', ['MAT12-KEJADIAN-MAJEMUK-SALING-LEPAS', 'MAT12-SALING-BEBAS-BERSYARAT'], 15, 'practice', 'xii', [6, 5]],
            [12, 'SMA', 'Kekongruenan dan Kesebangunan', ['MAT12-KEKONGRUENAN', 'MAT12-KESEBANGUNAN'], 15, 'homework', 'formal', [4]],
            [12, 'SMA', 'Tryout TKA Matematika XII #1', array_column(Mat12Bank::TOPICS, 2), 30, 'test_prep', 'xii', [3, 1]],
            [9, 'SMP', 'Perpangkatan dan Bentuk Akar', ['MAT9-BILANGAN-BERPANGKAT', 'MAT9-PERKALIAN-PANGKAT', 'MAT9-PEMBAGIAN-PANGKAT', 'MAT9-PANGKAT-NOL-NEGATIF-AKAR', 'MAT9-NOTASI-ILMIAH'], 20, 'practice', 'ix', [11, 9]],
            [9, 'SMP', 'Persamaan dan Fungsi Kuadrat', ['MAT9-PERSAMAAN-KUADRAT', 'MAT9-GRAFIK-FUNGSI-KUADRAT', 'MAT9-SUMBU-SIMETRI-OPTIMUM'], 20, 'homework', 'ix', [7, 6]],
            [9, 'SMP', 'Transformasi Geometri', ['MAT9-REFLEKSI', 'MAT9-TRANSLASI', 'MAT9-ROTASI', 'MAT9-DILATASI'], 20, 'quiz', 'ix', [4]],
            [9, 'SMP', 'Bangun Ruang Sisi Lengkung', ['MAT9-TABUNG', 'MAT9-KERUCUT', 'MAT9-BOLA'], 15, 'practice', 'ix', [2, 0]],
            [6, 'SD', 'Pecahan dan Desimal', ['MAT6-PERKALIAN-PECAHAN', 'MAT6-PEMBAGIAN-PECAHAN', 'MAT6-BILANGAN-DESIMAL'], 20, 'practice', 'vi', [10, 8]],
            [6, 'SD', 'Rasio dan Skala', ['MAT6-KONSEP-RASIO', 'MAT6-KESAMAAN-RASIO', 'MAT6-PENERAPAN-RASIO', 'MAT6-SKALA-PELUANG'], 20, 'homework', 'vi', [5, 3]],
            [6, 'SD', 'Peluang Sederhana', ['MAT6-BANDING-PELUANG'], 10, 'quiz', 'vi', [1]],
        ];
        foreach ($sets as $si => [$gn, $lc, $title, $topics, $n, $purpose, $target, $weeks]) {
            $grade = $this->grades[$lc][$gn];
            $this->at($this->ago(max($weeks) * 7 + 9));
            $ids = $this->pick($topics, $n, $grade->id);
            $set = $this->as->createSet($g, ['title' => $title, 'subject_id' => $mat->id, 'level_id' => $grade->level_id, 'grade_id' => $grade->id, 'purpose' => $purpose,
                'track' => $purpose === 'test_prep' ? 'tka' : 'school', 'objective' => 'Menguasai '.strtolower($title).' dari C1 hingga C5.', 'question_ids' => $ids,
                'duration_minutes' => $n * 2, 'explanation_release' => $purpose === 'practice' ? 'immediate' : 'after_submit']);
            $classroom = $target === 'formal' ? $this->u['formal'] : ($target === 'vi' ? null : $this->classOf($target));
            foreach ($weeks as $wi => $w) {
                $open = $this->ago($w * 7 + 2, 7);
                $this->at($open);
                if ($classroom) {
                    $a = $this->as->assign($set, $g, ['classroom_id' => $classroom->id, 'kind' => $target === 'formal' ? 'school' : 'tutoring', 'title' => $title.($wi ? ' (remedial)' : ''),
                        'mode' => $purpose === 'practice' ? 'learning' : 'simulation', 'due_at' => $open->copy()->addDays(6), 'max_attempts' => $purpose === 'practice' ? 2 : 1,
                        'release_policy' => $purpose === 'practice' ? 'immediate' : 'after_submit', 'opens_at' => $open]);
                } else {
                    $sids = ClassroomMembership::whereHas('classroom', fn ($q) => $q->where('tutoring_offer_id', $this->u['offer_vi']->id))->where('status', 'active')->pluck('student_user_id')->all();
                    $a = $this->as->assign($set, $g, ['student_ids' => $sids, 'kind' => 'tutoring', 'title' => $title, 'mode' => 'simulation', 'due_at' => $open->copy()->addDays(6), 'opens_at' => $open]);
                }
                $this->simulate($a, $w);
                if ($purpose !== 'practice' && $w > 0) {
                    $this->at($open->copy()->addDays(7));
                    $this->as->release($a, $g);
                }
            }
        }
        // Tugas aktif minggu ini (belum dikerjakan) agar siswa demo punya tugas menunggu.
        foreach ([[12, 'SMA', 'xii', 'PR Pekan Ini: Campuran Dimensi Tiga & Statistika', array_column(Mat12Bank::TOPICS, 2), 3], [9, 'SMP', 'ix', 'PR Pekan Ini: Bangun Ruang Sisi Lengkung', ['MAT9-TABUNG', 'MAT9-KERUCUT', 'MAT9-BOLA'], 4]] as [$gn, $lc, $ck, $title, $topics, $days]) {
            $grade = $this->grades[$lc][$gn];
            $this->at($this->ago(1, 9));
            $set = $this->as->createSet($g, ['title' => $title, 'subject_id' => $mat->id, 'level_id' => $grade->level_id, 'grade_id' => $grade->id, 'purpose' => 'homework',
                'objective' => 'Latihan campuran C1–C5 sebelum ulangan.', 'question_ids' => $this->pick($topics, 10, $grade->id), 'duration_minutes' => 25, 'explanation_release' => 'after_submit']);
            $this->as->assign($set, $g, ['classroom_id' => $this->classOf($ck)->id, 'kind' => 'tutoring', 'title' => $title, 'mode' => 'simulation',
                'due_at' => $this->today->copy()->addDays($days)->setTime(20, 0), 'max_attempts' => 1, 'release_policy' => 'after_submit', 'opens_at' => $this->ago(1, 9)]);
        }
        // Set draf yang belum ditugaskan dan set salinan.
        $this->at($this->ago(1));
        $grade = $this->grades['SMA'][12];
        $draft = $this->as->createSet($g, ['title' => 'Tryout TKA Matematika XII #2 (draf)', 'subject_id' => $mat->id, 'level_id' => $grade->level_id, 'grade_id' => $grade->id, 'purpose' => 'test_prep', 'track' => 'tka', 'status' => 'draft', 'question_ids' => $this->pick(array_column(Mat12Bank::TOPICS, 2), 30, $grade->id)]);
        $this->as->duplicateSet($draft, $g, 'Tryout TKA #2 — versi kelas formal');
        // Guru Bahasa Indonesia/Inggris: set kecil dari soal kurasi.
        foreach ([['guru2', 'BIN', 'SD', 6, 'offer_bin'], ['guru3', 'BIG', 'SMA', 12, 'offer_big']] as [$tk, $sc, $lc, $gn, $ok]) {
            $grade = $this->grades[$lc][$gn];
            $sub = Subject::where('code', $sc)->first();
            $ids = AssessmentService::usableQuestions()->where('subject_id', $sub->id)->where('grade_id', $grade->id)->pluck('id')->all();
            if (count($ids) < 2) {
                continue;
            }
            $this->at($this->ago(30));
            $set = $this->as->createSet($this->u[$tk], ['title' => 'Latihan '.$sub->name.' '.$grade->name, 'subject_id' => $sub->id, 'level_id' => $grade->level_id, 'grade_id' => $grade->id, 'question_ids' => $ids]);
            $cls = Classroom::where('tutoring_offer_id', $this->u[$ok]->id)->first();
            $sids = ClassroomMembership::where('classroom_id', $cls->id)->where('status', 'active')->pluck('student_user_id')
                ->filter(fn ($id) => User::find($id)->studentProfile->grade_id === $grade->id)->values()->all();
            if ($sids) {
                $a = $this->as->assign($set, $this->u[$tk], ['classroom_id' => $cls->id, 'student_ids' => $sids, 'kind' => 'tutoring', 'due_at' => now()->addDays(6)]);
                $this->simulate($a, 4);
            }
        }
        // Moderasi nilai dan umpan balik les.
        $att = Attempt::where('status', 'submitted')->whereHas('assignment', fn ($q) => $q->where('kind', 'school'))->first();
        if ($att) {
            $this->at($att->submitted_at->copy()->addDay());
            $this->as->moderate($att, $g, min(100, (float) $att->score_pct + 5), 'Butir 7 memiliki dua jawaban yang dapat diterima; nilai disesuaikan.');
        }
        foreach (Attempt::where('status', 'submitted')->whereHas('assignment.classroom', fn ($q) => $q->where('classroom_type', 'tutoring_group'))->inRandomOrder()->limit(8)->get() as $at) {
            TutoringFeedback::create(['classroom_id' => $at->assignment->classroom_id, 'student_user_id' => $at->user_id, 'teacher_id' => $g->id, 'attempt_id' => $at->id,
                'body' => ['Bagus! Pertahankan ketelitian pada langkah akhir.', 'Perhatikan lagi soal C4: gambar sketsa dulu.', 'Kemajuan pesat dibanding minggu lalu.', 'Ulangi latihan topik peluang bersyarat.'][mt_rand(0, 3)],
                'created_at' => $at->submitted_at->copy()->addDay(), 'updated_at' => $at->submitted_at->copy()->addDay()]);
        }
    }

    /** Siswa mengerjakan penugasan: peluang benar bergantung kemampuan, level Bloom, dan minggu (siswa membaik). */
    private function simulate(Assignment $a, int $week, ?array $only = null): void
    {
        $targets = $a->targets()->pluck('student_user_id');
        foreach ($targets as $sid) {
            if ($only && ! in_array($sid, $only, true)) {
                continue;
            }
            $ab = $this->ability[$sid] ?? 0.6;
            $roll = mt_rand(1, 100);
            if ($roll <= 8 && $week > 0) {
                continue; // tidak mengerjakan
            }
            $start = $a->opens_at->copy()->addHours(mt_rand(5, 110));
            if ($a->due_at && $start->gt($a->due_at)) {
                $start = $a->due_at->copy()->subHours(3);
            }
            if ($start->gt($this->today)) {
                $start = $this->today->copy()->subHours(mt_rand(1, 20));
            }
            $this->at($start);
            $student = User::find($sid);
            try {
                $att = $this->as->start($a, $student);
            } catch (\Throwable) {
                continue;
            }
            $items = $a->setVersion->items()->with('version.question', 'version.answerKey', 'version.options')->get();
            $growth = (12 - $week) * 0.012;
            foreach ($items as $k => $it) {
                $bloom = (int) substr($it->version->question->bloom_level, 1);
                $p = max(0.12, min(0.97, $ab + $growth - ($bloom - 3) * 0.07));
                $key = $it->version->answerKey->answer_key_json;
                $correct = mt_rand(1, 1000) <= $p * 1000;
                if ($it->version->question->question_type === 'true_false') {
                    $val = $correct ? $key['correct_value'] : ! $key['correct_value'];
                } else {
                    $ids = $it->version->options->pluck('option_id')->all();
                    $wrong = array_values(array_diff($ids, $key['correct_option_ids']));
                    $val = $correct ? $key['correct_option_ids'][0] : $wrong[array_rand($wrong)];
                }
                if (mt_rand(1, 100) <= 3) {
                    continue; // dibiarkan kosong
                }
                $this->at($start->copy()->addSeconds(40 + $k * mt_rand(30, 90)));
                $this->as->saveAnswer($att, $it->id, $val, 'seed-'.$att->id.'-'.$it->id, $k + 1);
            }
            if ($week === 0 && mt_rand(1, 100) <= 30) {
                continue; // masih dikerjakan
            }
            $this->as->submit($att->fresh());
        }
    }

    // ───────── Paket TKA / UN-USBN, latihan mandiri, rencana belajar ─────────
    private function packsAndPractice(): void
    {
        $mat = Subject::where('code', 'MAT')->first();
        $this->at($this->ago(80));
        $packs = [
            ['Paket Simulasi TKA 2026 Matematika SMA', 'SMA', 12, 'tka', array_column(Mat12Bank::TOPICS, 2), 25],
            ['Paket Simulasi TKA 2026 Matematika SMP', 'SMP', 9, 'tka', array_column(Mat9Bank::TOPICS, 2), 25],
            ['Latihan setipe UN Matematika SMP', 'SMP', 9, 'legacy', array_column(Mat9Bank::TOPICS, 2), 20],
            ['Latihan setipe USBN Matematika SD', 'SD', 6, 'legacy', array_column(Mat6Bank::TOPICS, 2), 20],
            ['Paket Simulasi TKA 2026 Matematika SD', 'SD', 6, 'tka', array_column(Mat6Bank::TOPICS, 2), 25],
        ];
        $made = [];
        foreach ($packs as [$title, $lc, $gn, $track, $topics, $n]) {
            $grade = $this->grades[$lc][$gn];
            $made[$gn][] = $this->as->createSet(null, ['title' => $title, 'subject_id' => $mat->id, 'level_id' => $grade->level_id, 'grade_id' => $grade->id, 'purpose' => 'test_prep', 'track' => $track,
                'visibility' => 'platform', 'status' => 'active', 'question_ids' => $this->pick($topics, $n, $grade->id), 'duration_minutes' => 60,
                'objective' => $track === 'legacy' ? 'Latihan setipe UN/USBN — soal baru, bukan naskah asli.' : 'Simulasi bentuk TKA 2026.']);
        }
        foreach ([12 => 's12', 9 => 's9', 6 => 's6'] as $gn => $key) {
            foreach ($this->u[$key] as $i => $s) {
                if ($i > 6) {
                    break;
                }
                foreach ($made[$gn] as $p => $pack) {
                    if (mt_rand(1, 100) > 70 && $i > 0) {
                        continue;
                    }
                    $this->at($this->ago(mt_rand(5, 60)));
                    $a = $this->as->startPack($pack, $s);
                    $this->simulate($a, intdiv($this->today->diffInDays(now()), 7), [$s->id]);
                }
            }
        }
        // Latihan mandiri (mode belajar) siswa utama dan beberapa siswa lain.
        foreach ([['siswa12', 'SMA', 12], ['siswa9', 'SMP', 9], ['siswa6', 'SD', 6]] as [$k, $lc, $gn]) {
            $grade = $this->grades[$lc][$gn];
            $topics = Topic::where('grade_id', $grade->id)->where('subject_id', $mat->id)->whereNotNull('parent_id')->pluck('id')->all();
            for ($w = 10; $w >= 0; $w--) {
                $this->at($this->ago($w * 7 + mt_rand(0, 3), 19));
                try {
                    $a = $this->as->selfPractice($this->u[$k], $mat->id, $grade->id, $topics[array_rand($topics)], 8, 'learning');
                    $this->simulate($a, $w, [$this->u[$k]->id]);
                } catch (\Throwable) {
                }
            }
        }
        // Rencana belajar (sesi) 8 minggu terakhir.
        foreach (['siswa12', 'siswa9', 'siswa6', 'siswa4'] as $k) {
            $s = $this->u[$k];
            for ($d = 56; $d >= -6; $d -= mt_rand(2, 3)) {
                $planned = $this->today->copy()->subDays($d)->setTime(19, 0);
                $status = $d < 0 ? 'planned' : (mt_rand(1, 100) <= 78 ? 'done' : 'missed');
                StudySession::create(['user_id' => $s->id, 'planned_by' => $s->id, 'subject_id' => $mat->id, 'title' => ['Latihan topik lemah', 'Ulang pembahasan', 'Tryout mini', 'Baca ringkasan materi'][mt_rand(0, 3)],
                    'planned_at' => $planned, 'planned_minutes' => [30, 45, 60][mt_rand(0, 2)], 'actual_minutes' => $status === 'done' ? mt_rand(20, 70) : null, 'status' => $status, 'created_at' => $planned->copy()->subDays(2), 'updated_at' => $planned]);
            }
        }
    }

    // ───────── Wali ─────────
    private function guardians(): void
    {
        $this->at($this->ago(75));
        $w = $this->acc->registerGuardian(['name' => 'Bu Ratna Dewi', 'email' => 'wali@demo.pluto.id', 'password' => self::PW]);
        $w->update(['contact_verified_at' => now(), 'is_demo' => true]);
        $this->u['wali'] = $w;
        foreach (['siswa6', 'siswa9'] as $i => $k) {
            $this->at($this->ago(74 - $i * 30));
            [, $code] = $this->acc->guardianCode($this->u[$k]);
            $link = $this->acc->requestGuardianLink($w, $code, 'orang_tua');
            if ($i === 0) {
                $this->at($this->ago(73));
                $this->acc->approveGuardianLink($link, $this->u[$k]);
            }
        }
        $w2 = $this->acc->registerGuardian(['name' => 'Pak Joko Pratama', 'email' => 'wali2@demo.pluto.id', 'password' => self::PW]);
        $this->at($this->ago(60));
        [, $code] = $this->acc->guardianCode($this->u['siswa12']);
        $l2 = $this->acc->requestGuardianLink($w2, $code, 'orang_tua');
        $this->acc->approveGuardianLink($l2, $this->u['siswa12']);
        // Wali bayar Siswa Plus untuk anak.
        $plus = MembershipPlan::where('plan_code', 'siswa-plus')->first()->current;
        foreach ([72, 42, 12] as $d) {
            $this->at($this->ago($d));
            $this->bill->markPaid($this->bill->membershipOrder($w, $this->u['siswa6'], $plus), now());
        }
    }

    // ───────── Membership, komisi, refund, pencairan ─────────
    private function billing(): void
    {
        $plus = MembershipPlan::where('plan_code', 'siswa-plus')->first()->current;
        $year = MembershipPlan::where('plan_code', 'siswa-plus-tahunan')->first()->current;
        $all = array_merge($this->u['s12'], $this->u['s9'], array_slice($this->u['s6'], 1));
        foreach ($all as $i => $s) {
            if ($i % 3 === 2) {
                continue;
            }
            $start = mt_rand(20, 170);
            if ($i % 7 === 0) {
                $this->at($this->ago($start));
                $this->bill->markPaid($this->bill->membershipOrder($s, $s, $year), now());
                continue;
            }
            for ($d = $start; $d >= 0; $d -= 30) {
                $this->at($this->ago($d));
                $o = $this->bill->membershipOrder($s, $s, $plus);
                if (mt_rand(1, 100) <= 6) {
                    $this->bill->markFailed($o);
                    continue;
                }
                $this->bill->markPaid($o, now()->addMinutes(5));
                if (mt_rand(1, 100) <= 25) {
                    break; // berhenti berlangganan
                }
            }
        }
        // Pembayaran lewat webhook bertanda tangan (hari ini): sukses, duplikat, nominal salah.
        Carbon::setTestNow();
        $this->today = Carbon::now();
        $prov = new SimulatedProvider();
        $s = $this->u['s9'][3];
        $o = $this->bill->membershipOrder($s, $s, $plus);
        foreach (['evt-demo-001', 'evt-demo-001'] as $eid) {
            [$body, $h] = SimulatedProvider::buildWebhook($eid, 'payment.paid', $o);
            $this->bill->handleWebhook($this->req($body, $h));
        }
        $o2 = $this->bill->membershipOrder($this->u['s12'][4], $this->u['s12'][4], $plus);
        $o2->total_minor += 1000;
        [$body, $h] = SimulatedProvider::buildWebhook('evt-demo-002', 'payment.paid', $o2);
        $this->bill->handleWebhook($this->req($body, $h));
        $o3 = $this->bill->membershipOrder($this->u['s12'][7], $this->u['s12'][7], $plus);
        [$body, $h] = SimulatedProvider::buildWebhook('evt-demo-003', 'payment.failed', $o3);
        $this->bill->handleWebhook($this->req($body, $h));
        $this->bill->membershipOrder($this->u['s9'][5], $this->u['s9'][5], $plus); // menunggu pembayaran

        // Refund: satu les dibatalkan sebagian (entri pembalik di ledger) dan satu membership penuh.
        $item = OrderItem::where('item_type', 'tutoring_access')->whereHas('order', fn ($q) => $q->where('status', 'paid'))->orderBy('id')->skip(2)->first();
        $this->at(($item->order->paid_at ?? $this->ago(50))->copy()->addDays(3));
        $this->bill->refund($item, intdiv($item->amount_minor, 2), 'Siswa sakit, sisa sesi dibatalkan.', $this->u['finance']);
        $mi = OrderItem::where('item_type', 'membership')->whereHas('order', fn ($q) => $q->where('status', 'paid')->where('buyer_user_id', '!=', $this->u['guru']->id))->orderByDesc('id')->skip(5)->first();
        $this->at(($mi->order->paid_at ?? $this->ago(20))->copy()->addDay());
        $this->bill->refund($mi, $mi->amount_minor, 'Pembayaran ganda oleh wali.', $this->u['finance']);

        // Rilis saldo dan pencairan.
        Carbon::setTestNow();
        foreach ([75, 50, 30, 15, 0] as $d) {
            $this->at($this->ago($d));
            $this->bill->releaseDueEarnings(now());
            if ($d === 50 || $d === 15) {
                $bal = BillingService::balances($this->u['guru']->id);
                $amt = min((int) ($bal['available'] ?? 0), 600000);
                if ($amt >= 50000) {
                    $p = $this->bill->requestPayout($this->u['guru'], $amt, 'demo-payout-'.$d);
                    $this->at($this->ago($d - 1));
                    $this->bill->approvePayout($p, $this->u['finance']);
                    $this->at($this->ago(max(0, $d - 3)));
                    $this->bill->markPayoutPaid($p, $this->u['finance'], 'TRF-'.mt_rand(100000, 999999));
                }
            }
        }
        Carbon::setTestNow();
        $bal = BillingService::balances($this->u['guru']->id);
        if (($bal['available'] ?? 0) >= 100000) {
            $this->bill->requestPayout($this->u['guru'], 100000, 'demo-payout-pending'); // menunggu persetujuan
        }
        $bal3 = BillingService::balances($this->u['guru3']->id);
        if (($bal3['available'] ?? 0) >= 50000) {
            $p = $this->bill->requestPayout($this->u['guru3'], 50000, 'demo-payout-rejected');
            $this->bill->rejectPayout($p, $this->u['finance'], 'Nama pemilik rekening tidak sesuai; perbarui data rekening.');
        }
    }

    private function req(string $body, array $headers): Request
    {
        $server = ['CONTENT_TYPE' => 'application/json'];
        foreach ($headers as $k => $v) {
            $server['HTTP_'.strtoupper(str_replace('-', '_', $k))] = $v;
        }

        return Request::create('/api/v1/payments/webhook', 'POST', [], [], [], $server, $body);
    }

    // ───────── Impor, laporan pembahasan, rekomendasi ─────────
    private function extras(): void
    {
        Carbon::setTestNow();
        $imp = app(ImportService::class);
        $cols = ImportService::columns();
        $mk = function (array $rows) use ($cols) {
            $f = tempnam(sys_get_temp_dir(), 'imp');
            $h = fopen($f, 'w');
            fwrite($h, "\xEF\xBB\xBF");
            fputcsv($h, $cols);
            foreach ($rows as $r) {
                fputcsv($h, array_map(fn ($c) => $r[$c] ?? '', $cols));
            }
            fclose($h);

            return $f;
        };
        $base = fn ($n, $stem, $opts, $key, $bloom) => [
            'schema_version' => 'pluto-question-v1', 'external_id' => 'IMP-SD4-MAT-'.str_pad((string) $n, 3, '0', STR_PAD_LEFT), 'level_code' => 'SD', 'grade_code' => '4', 'subject_code' => 'MAT',
            'curriculum_code' => 'KM-2026', 'topic_code' => 'MAT4-BILANGAN', 'question_type' => 'single_choice', 'bloom_level' => $bloom, 'stem' => $stem,
            'options_json' => json_encode(array_map(fn ($t, $i) => ['id' => $i, 'text' => $t], $opts, ['A', 'B', 'C', 'D']), JSON_UNESCAPED_UNICODE),
            'answer_key_json' => json_encode(['correct_option_ids' => [$key]]), 'explanation_json' => json_encode(['summary' => 'Hitung sesuai nilai tempat.', 'steps' => ['Susun bilangan bersusun sesuai nilai tempat.', 'Hitung dengan teliti.'], 'learning_tip' => 'Periksa kembali dengan operasi kebalikan.', 'reference_type' => 'konsep', 'reference_title' => 'Bilangan cacah', 'reference_locator' => 'Kelas IV'], JSON_UNESCAPED_UNICODE),
            'source_title' => 'Impor guru (contoh)', 'source_locator' => 'templat-impor.csv', 'license_code' => 'original', 'language_code' => 'id', 'status_requested' => 'in_review', 'source_kind' => 'original_practice', 'semester' => '1',
            'exam_focus_tags_json' => '["foundation_tka"]', 'tags_json' => '["impor","bloom:'.$bloom.'"]',
        ];
        $valid = $mk([
            $base(1, 'Hasil dari 345 + 278 adalah …', ['623', '613', '523', '633'], 'A', 'C3'),
            $base(2, 'Nilai tempat angka 7 pada 4.725 adalah …', ['ratusan', 'puluhan', 'ribuan', 'satuan'], 'A', 'C1'),
            $base(3, 'Bilangan 6.081 dibaca …', ['enam ribu delapan puluh satu', 'enam ribu delapan ratus satu', 'enam puluh ribu delapan puluh satu', 'enam ribu satu'], 'A', 'C2'),
            $base(4, 'Ibu membeli 3 kotak berisi 24 kue. Kue dibagikan sama banyak kepada 8 anak. Setiap anak mendapat …', ['9 kue', '8 kue', '6 kue', '12 kue'], 'A', 'C4'),
        ]);
        $this->at($this->ago(18));
        $b1 = $imp->preview($valid, 'impor-kelas4-valid.csv', $this->u['editor'], 'impor-editor');
        $imp->confirm($b1, $this->u['editor']);
        $badRows = [
            $base(10, 'Hasil 12 × 3 adalah …', ['36', '36', '15', '9'], 'A', 'C3'),
            ['external_id' => 'IMP-SD4-MAT-011', 'level_code' => 'SD', 'grade_code' => '4', 'subject_code' => 'XYZ', 'question_type' => 'essay', 'bloom_level' => 'C9', 'stem' => ''],
            $base(12, 'Sebuah soal tanpa kunci', ['1', '2', '3', '4'], 'E', 'C2'),
        ];
        $invalid = $mk($badRows);
        $this->at($this->ago(9));
        $imp->preview($invalid, 'impor-kelas4-salah.csv', $this->u['editor'], 'impor-editor');

        // Laporan pembahasan dari siswa.
        $vers = QuestionVersion::whereIn('id', DB::table('attempt_answers')->distinct()->limit(40)->pluck('question_version_id'))->get();
        foreach ($vers->take(6) as $i => $v) {
            QuestionFlag::create(['question_version_id' => $v->id, 'user_id' => $this->u['s12'][$i]->id ?? $this->u['siswa12']->id, 'note' => ['Pembahasan langkah 2 kurang jelas.', 'Gambar terlalu kecil di ponsel.', 'Menurut saya opsi B juga benar.', 'Ada salah ketik pada satuan.'][$i % 4], 'status' => $i < 4 ? 'open' : 'resolved', 'resolution' => $i < 4 ? null : 'Pembahasan diperjelas pada versi berikutnya.', 'created_at' => $this->ago(mt_rand(1, 20))]);
        }
        // Penelaah: satu kombinasi kurasi disetujui manusia (bukan fixture) sebagai contoh.
        $cur = Question::where('status', 'in_review')->where('origin', 'curated')->limit(5)->get();
        foreach ($cur as $q) {
            $this->at($this->ago(mt_rand(2, 8)));
            $this->qs->approve($q, $this->u['reviewer'], ['kunci' => true, 'pembahasan' => true], 'Telaah demo.', true);
        }
        Carbon::setTestNow();
    }

    // ───────── Perpustakaan buku referensi ─────────
    private function library(): void
    {
        Carbon::setTestNow();
        $lib = app(LibraryService::class);
        $mat = Subject::where('code', 'MAT')->value('id');
        $km = DB::table('curricula')->where('code', 'KM-2026')->value('id');
        $k13 = DB::table('curricula')->where('code', 'K13-REV2018')->value('id');
        $made = [];
        foreach ([[new Mat12Bank, 'SMA', 12, $k13, '#1f57c3'], [new Mat9Bank, 'SMP', 9, $k13, '#0f766e'], [new Mat6Bank, 'SD', 6, $km, '#b45309']] as [$bank, $lc, $gn, $cur, $color]) {
            [$book, $isbn] = $bank->meta();
            $title = 'Ringkasan Materi & Contoh Soal Matematika Kelas '.CatalogSeeder::roman($gn);
            $pdf = new MiniPdf($title, $color);
            $pdf->heading($title, 18)->text('Disusun tim Pluto Bimbel sebagai pendamping belajar. Urutan bab mengikuti '.$book.' (ISBN '.$isbn.'). Isi ringkasan ditulis ulang, bukan salinan buku.')->gap();
            $items = collect($bank->build())->groupBy('topic_code');
            $chap = null;
            foreach ($bank->topics() as [$cc, $cn, $code, $name, $pages]) {
                if ($cc !== $chap) {
                    $pdf->heading($cn, 15);
                    $chap = $cc;
                }
                $pdf->text($name.' (buku hlm. '.$pages.')', 12, true);
                foreach ($items[$code]->where('question_type', 'single_choice')->take(2) as $it) {
                    $key = $it['answer_key']['correct_option_ids'][0];
                    $ans = collect($it['options'])->firstWhere('id', $key)['text'];
                    $pdf->bullet('Contoh ['.$it['bloom_level'].']: '.str_replace("\n", ' ', $it['stem']).' Jawaban: '.$ans.'. '.$it['explanation']['summary']);
                }
                $pdf->text('Tips: '.$items[$code]->first()['explanation']['learning_tip'], 10)->gap(4);
            }
            $file = $lib->putPdfBytes($pdf->output(), 'ringkasan-matematika-kelas-'.$gn.'.pdf');
            $made[] = ReferenceBook::create($file + ['title' => $title, 'author' => 'Tim Konten Pluto Bimbel', 'publisher' => 'Pluto Bimbel', 'year' => 2026, 'edition' => 'Edisi 1',
                'level_id' => $this->grades[$lc][$gn]->level_id, 'grade_id' => $this->grades[$lc][$gn]->id, 'subject_id' => $mat, 'curriculum_id' => $cur, 'book_type' => 'ringkasan',
                'description' => 'Ringkasan setiap subbab dengan contoh soal berlevel Bloom dan pembahasan singkat.', 'cover_color' => $color, 'license_code' => 'original', 'access' => $gn === 12 ? 'subscribers' : 'members',
                'status' => 'published', 'uploaded_by' => $this->u['editor']->id, 'created_at' => $this->ago(40 - $gn)]);
            // Kumpulan soal tanpa kunci sebagai buku latihan.
            $p2 = new MiniPdf('Buku Latihan Bloom C1–C6 · Matematika Kelas '.CatalogSeeder::roman($gn), $color);
            $p2->heading('Latihan bertingkat C1–C6', 16)->text('Kerjakan dari C1 ke C6. Kunci tersedia di aplikasi setelah mengerjakan.');
            foreach ($items as $code => $its) {
                $p2->text(collect($bank->topics())->firstWhere(2, $code)[3], 12, true);
                foreach ($its->sortBy('bloom_level')->take(4) as $j => $it) {
                    $p2->bullet('['.$it['bloom_level'].'] '.str_replace("\n", ' ', $it['stem']).($it['options'] ? ' '.implode('  ', array_map(fn ($o) => $o['id'].'. '.$o['text'], $it['options'])) : ' (Benar/Salah)'));
                }
            }
            $file2 = $lib->putPdfBytes($p2->output(), 'latihan-bloom-matematika-kelas-'.$gn.'.pdf');
            $made[] = ReferenceBook::create($file2 + ['title' => 'Buku Latihan Bloom C1–C6 Matematika Kelas '.CatalogSeeder::roman($gn), 'author' => 'Tim Konten Pluto Bimbel', 'publisher' => 'Pluto Bimbel', 'year' => 2026,
                'level_id' => $this->grades[$lc][$gn]->level_id, 'grade_id' => $this->grades[$lc][$gn]->id, 'subject_id' => $mat, 'curriculum_id' => $cur, 'book_type' => 'latihan',
                'description' => 'Soal latihan bertingkat per subbab untuk dicetak.', 'cover_color' => $color, 'license_code' => 'original', 'access' => 'members', 'status' => 'published', 'uploaded_by' => $this->u['guru']->id, 'created_at' => $this->ago(30 - $gn)]);
        }
        // Rujukan buku resmi (tautan; PDF diunggah admin bila izin tersedia).
        foreach ([[new Mat6Bank, 'SD', 6, $km], [new Mat9Bank, 'SMP', 9, $k13], [new Mat12Bank, 'SMA', 12, $k13]] as [$bank, $lc, $gn, $cur]) {
            [$book, $isbn] = $bank->meta();
            ReferenceBook::create(['title' => preg_replace('/\s*\(.*\)$/', '', $book), 'author' => 'Kemendikbud(ristek)', 'publisher' => 'Pusat Kurikulum dan Perbukuan', 'isbn' => $isbn, 'year' => $gn === 6 ? 2022 : 2018,
                'level_id' => $this->grades[$lc][$gn]->level_id, 'grade_id' => $this->grades[$lc][$gn]->id, 'subject_id' => $mat, 'curriculum_id' => $cur, 'book_type' => 'guru',
                'description' => 'Rujukan urutan materi bank soal. PDF belum diunggah: admin dapat mengunggah berkas resmi setelah memastikan izin distribusi.', 'official_url' => 'https://buku.kemendikbud.go.id',
                'license_code' => 'gov-release', 'rights_note' => 'Unggah hanya bila lisensi mengizinkan distribusi ulang.', 'access' => 'members', 'status' => 'published', 'uploaded_by' => $this->u['admin']->id, 'cover_color' => '#475569', 'created_at' => $this->ago(45)]);
        }
        // Riwayat unduhan.
        $students = array_merge($this->u['s12'], $this->u['s9'], $this->u['s6']);
        foreach ($made as $b) {
            $n = mt_rand(12, 45);
            for ($i = 0; $i < $n; $i++) {
                ReferenceBookDownload::create(['reference_book_id' => $b->id, 'user_id' => $students[array_rand($students)]->id, 'created_at' => $this->ago(mt_rand(0, 38), mt_rand(7, 21))]);
            }
            $b->update(['download_count' => $n]);
        }
    }

    /** Riwayat produksi: tanggal pembuatan butir disebar ke 12 minggu, sebelum telaah pertamanya. */
    private function spreadAuthoring(): void
    {
        $first = DB::table('question_reviews')->selectRaw('question_id, MIN(created_at) t')->groupBy('question_id')->pluck('t', 'question_id');
        foreach (Question::whereNull('owner_user_id')->orWhere('origin', '!=', 'import')->get(['id', 'origin']) as $q) {
            if ($q->origin === 'import') {
                continue;
            }
            $end = isset($first[$q->id]) ? Carbon::parse($first[$q->id]) : $this->today->copy()->subDays(mt_rand(0, 40));
            $at = $end->copy()->subDays(mt_rand(1, 14))->subHours(mt_rand(0, 9));
            $min = $this->today->copy()->subWeeks(12)->startOfWeek()->addDay();
            if ($at->lt($min)) {
                $at = $min->copy()->addDays(mt_rand(0, 6));
            }
            DB::table('questions')->where('id', $q->id)->update(['created_at' => $at]);
            DB::table('question_versions')->where('question_id', $q->id)->where('version_no', 1)->update(['created_at' => $at]);
        }
    }
}
