<?php

namespace Database\Seeders;

use App\Content\Mat12Bank;
use App\Content\Mat6Bank;
use App\Content\Mat9Bank;
use App\Content\TextbookBank;
use App\Models\Curriculum;
use App\Models\EducationLevel;
use App\Models\ExamFocusFramework;
use App\Models\ExamFocusSubject;
use App\Models\FeatureFlag;
use App\Models\Grade;
use App\Models\IncentiveRule;
use App\Models\MembershipPlan;
use App\Models\PlanEntitlement;
use App\Models\PlanVersion;
use App\Models\QuestionSource;
use App\Models\Role;
use App\Models\Subject;
use App\Models\SubjectOffering;
use App\Models\TkaFramework;
use App\Models\TkaSubjectComponent;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Data acuan: peran, jenjang, kelas, kurikulum, mapel, penawaran, topik, kerangka TKA, paket, aturan insentif. */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        foreach (User::ROLE_LABELS as $code => $name) {
            Role::firstOrCreate(['code' => $code], ['name' => $name]);
        }

        $levels = [];
        foreach ([['SD', 'Sekolah Dasar', 1], ['SMP', 'Sekolah Menengah Pertama', 2], ['SMA', 'Sekolah Menengah Atas', 3], ['SMK', 'Sekolah Menengah Kejuruan', 4]] as [$c, $n, $s]) {
            $levels[$c] = EducationLevel::firstOrCreate(['code' => $c], ['name' => $n, 'sort' => $s]);
        }
        $grades = [];
        $gdef = ['SD' => [[4, 'B'], [5, 'C'], [6, 'C']], 'SMP' => [[7, 'D'], [8, 'D'], [9, 'D']], 'SMA' => [[10, 'E'], [11, 'F'], [12, 'F']], 'SMK' => [[10, 'E'], [11, 'F'], [12, 'F'], [13, 'F']]];
        foreach ($gdef as $lc => $gs) {
            foreach ($gs as [$num, $phase]) {
                $grades[$lc][$num] = Grade::firstOrCreate(['level_id' => $levels[$lc]->id, 'code' => (string) $num], [
                    'name' => 'Kelas '.self::roman($num), 'number' => $num, 'phase' => $phase, 'is_optional' => $num === 13,
                ]);
            }
        }

        $km = Curriculum::firstOrCreate(['code' => 'KM-2026'], ['name' => 'Kurikulum Merdeka (struktur 2026)', 'version' => '2026']);
        Curriculum::firstOrCreate(['code' => 'K13-REV2018'], ['name' => 'Kurikulum 2013 Edisi Revisi 2018', 'version' => '2018']);

        $subjects = [];
        foreach ([
            ['BIN', 'Bahasa Indonesia', 'B. Indo', '#e0a526', 'core'], ['MAT', 'Matematika', 'MTK', '#2f6fde', 'core'], ['IPA', 'IPA/IPAS', 'IPA', '#10b981', 'core'],
            ['BIG', 'Bahasa Inggris', 'B. Ing', '#8b5cf6', 'core'], ['FIS', 'Fisika', 'Fisika', '#0ea5e9', 'elective'], ['KIM', 'Kimia', 'Kimia', '#f97316', 'elective'],
            ['BIO', 'Biologi', 'Biologi', '#84cc16', 'elective'], ['EKO', 'Ekonomi', 'Ekonomi', '#ec4899', 'elective'], ['GEO', 'Geografi', 'Geografi', '#14b8a6', 'elective'],
            ['SOS', 'Sosiologi', 'Sosiologi', '#f43f5e', 'elective'], ['MATL', 'Matematika Tingkat Lanjut', 'MTK Lanjut', '#1a469c', 'elective'],
        ] as [$c, $n, $sh, $col, $grp]) {
            $subjects[$c] = Subject::firstOrCreate(['code' => $c], ['name' => $n, 'short' => $sh, 'color' => $col, 'group' => $grp]);
        }

        // 30 kombinasi prioritas (§9) + penawaran nonprioritas.
        $offer = function (string $lc, array $nums, array $codes, bool $prio, bool $active = true) use ($grades, $subjects, $levels, $km) {
            foreach ($nums as $n) {
                foreach ($codes as $c) {
                    SubjectOffering::firstOrCreate(['subject_id' => $subjects[$c]->id, 'grade_id' => $grades[$lc][$n]->id, 'curriculum_id' => $km->id],
                        ['level_id' => $levels[$lc]->id, 'is_priority' => $prio, 'is_active' => $active, 'target_approved' => 30]);
                }
            }
        };
        $offer('SD', [4, 5, 6], ['BIN', 'MAT', 'IPA'], true);
        $offer('SMP', [7, 8, 9], ['BIN', 'MAT', 'BIG', 'IPA'], true);
        $offer('SMA', [10, 11, 12], ['BIN', 'MAT', 'BIG'], true);
        $offer('SMK', [10, 11, 12], ['BIN', 'MAT', 'BIG'], false);
        $offer('SMA', [10, 11, 12], ['FIS', 'KIM', 'BIO', 'EKO', 'GEO', 'SOS'], false, false);

        // Topik buku teks (Bab → subtopik) untuk Matematika VI, IX, XII.
        foreach ([new Mat6Bank, new Mat9Bank, new Mat12Bank] as $bank) {
            $this->bankTopics($bank, $grades, $subjects['MAT']);
        }
        // Topik ringkas untuk kombinasi lain.
        $basic = [
            'BIN' => ['TEKS-INFORMASI' => 'Membaca teks informasi', 'TEKS-SASTRA' => 'Memahami teks sastra', 'KEBAHASAAN' => 'Kaidah kebahasaan', 'MENULIS' => 'Menulis dan menyunting'],
            'IPA' => ['MAKHLUK-HIDUP' => 'Makhluk hidup dan lingkungannya', 'ZAT-ENERGI' => 'Zat dan energi', 'BUMI-ANTARIKSA' => 'Bumi dan antariksa'],
            'BIG' => ['READING' => 'Reading comprehension', 'GRAMMAR' => 'Grammar in context', 'VOCABULARY' => 'Vocabulary'],
            'MAT' => ['BILANGAN' => 'Bilangan', 'ALJABAR' => 'Aljabar', 'GEOMETRI' => 'Geometri dan pengukuran', 'DATA' => 'Data dan peluang'],
        ];
        foreach (SubjectOffering::with('grade', 'subject')->get() as $o) {
            foreach ($basic[$o->subject->code] ?? [] as $code => $name) {
                Topic::firstOrCreate(['subject_id' => $o->subject_id, 'grade_id' => $o->grade_id, 'code' => $o->subject->code.$o->grade->number.'-'.$code], ['name' => $name]);
            }
        }

        // Kerangka TKA 2026 dan label fokus ujian.
        $tka = TkaFramework::firstOrCreate(['year' => 2026], ['name' => 'Tes Kemampuan Akademik 2026', 'status' => 'active', 'reference' => 'Kerangka asesmen TKA 2026 (Kemendikdasmen)']);
        foreach ([['SD', 6, ['BIN', 'MAT']], ['SMP', 9, ['BIN', 'MAT']], ['SMA', 12, ['BIN', 'MAT', 'BIG']], ['SMK', 12, ['BIN', 'MAT', 'BIG']]] as [$lc, $g, $cs]) {
            foreach ($cs as $c) {
                TkaSubjectComponent::firstOrCreate(['framework_id' => $tka->id, 'level_id' => $levels[$lc]->id, 'subject_id' => $subjects[$c]->id, 'grade_id' => $grades[$lc][$g]->id], ['kind' => 'core']);
            }
        }
        foreach (['FIS', 'KIM', 'BIO', 'EKO', 'GEO', 'SOS', 'MATL'] as $c) {
            TkaSubjectComponent::firstOrCreate(['framework_id' => $tka->id, 'level_id' => $levels['SMA']->id, 'subject_id' => $subjects[$c]->id, 'grade_id' => $grades['SMA'][12]->id], ['kind' => 'elective']);
        }
        $fw = [];
        foreach ([
            ['tka_core', 'TKA 2026 mata uji wajib', 'tka', 2026, false, 'TKA 2026'],
            ['tka_elective', 'TKA 2026 mata uji pilihan', 'tka', 2026, false, 'TKA 2026 pilihan'],
            ['foundation_tka', 'Fondasi menuju TKA', 'foundation', null, false, 'Fondasi TKA'],
            ['legacy_un', 'Ujian Nasional (historis)', 'historical', null, true, 'UN historis'],
            ['legacy_usbn_sd', 'USBN SD (historis)', 'historical', null, true, 'USBN SD historis'],
        ] as [$c, $n, $k, $y, $h, $lbl]) {
            $fw[$c] = ExamFocusFramework::firstOrCreate(['code' => $c], ['name' => $n, 'kind' => $k, 'year' => $y, 'is_historical' => $h, 'display_label' => $lbl]);
        }
        $fs = function ($code, $lc, $subs, $from, $to, $kind) use ($fw, $levels, $subjects) {
            foreach ($subs as $s) {
                ExamFocusSubject::firstOrCreate(['focus_id' => $fw[$code]->id, 'level_id' => $levels[$lc]->id, 'subject_id' => $subjects[$s]->id, 'grade_from' => $from, 'grade_to' => $to], ['kind' => $kind]);
            }
        };
        $fs('tka_core', 'SD', ['BIN', 'MAT'], 6, 6, 'mandatory');
        $fs('tka_core', 'SMP', ['BIN', 'MAT'], 9, 9, 'mandatory');
        $fs('tka_core', 'SMA', ['BIN', 'MAT', 'BIG'], 12, 12, 'mandatory');
        $fs('tka_core', 'SMK', ['BIN', 'MAT', 'BIG'], 12, 12, 'mandatory');
        $fs('tka_elective', 'SMA', ['FIS', 'KIM', 'BIO', 'EKO', 'GEO', 'SOS', 'MATL'], 12, 12, 'elective');
        $fs('foundation_tka', 'SD', ['BIN', 'MAT', 'IPA'], 4, 6, 'foundation');
        $fs('foundation_tka', 'SMP', ['BIN', 'MAT', 'BIG', 'IPA'], 7, 9, 'foundation');
        $fs('foundation_tka', 'SMA', ['BIN', 'MAT', 'BIG'], 10, 12, 'foundation');
        $fs('foundation_tka', 'SMK', ['BIN', 'MAT', 'BIG'], 10, 12, 'foundation');
        $fs('legacy_un', 'SMP', ['BIN', 'MAT', 'BIG', 'IPA'], 9, 9, 'historical');
        $fs('legacy_un', 'SMA', ['BIN', 'MAT', 'BIG', 'FIS', 'KIM', 'BIO', 'EKO', 'GEO', 'SOS'], 12, 12, 'historical');
        $fs('legacy_usbn_sd', 'SD', ['BIN', 'MAT', 'IPA'], 6, 6, 'historical');

        // Sumber soal.
        foreach ([['pluto-original', 'Soal orisinal Pluto Bimbel', 'original'], ['pluto-textbook-aligned', 'Latihan orisinal selaras buku teks', 'original'], ['teacher-import', 'Impor guru', 'original']] as [$c, $n, $l]) {
            QuestionSource::firstOrCreate(['tenant_scope' => 'platform', 'code' => $c], ['name' => $n, 'license_code' => $l]);
        }

        // Paket keanggotaan (harga contoh).
        $plans = [
            ['siswa-gratis', 'student', 'Siswa Gratis', true, 0, 30, ['practice_per_day' => 20, 'analytics' => 0, 'library_subscriber' => 0]],
            ['siswa-plus', 'student', 'Siswa Plus', false, 49000, 30, ['practice_per_day' => -1, 'analytics' => 1, 'library_subscriber' => 1]],
            ['siswa-plus-tahunan', 'student', 'Siswa Plus Tahunan', false, 449000, 365, ['practice_per_day' => -1, 'analytics' => 1, 'library_subscriber' => 1]],
            ['guru-gratis', 'teacher', 'Guru Gratis', true, 0, 30, ['max_classrooms' => 2, 'max_members' => 40, 'max_sets' => 5, 'max_offers' => 2, 'reports' => 0]],
            ['guru-pro', 'teacher', 'Guru Pro', false, 99000, 30, ['max_classrooms' => -1, 'max_members' => -1, 'max_sets' => -1, 'max_offers' => -1, 'reports' => 1]],
            ['wali-plus', 'guardian', 'Wali Plus', false, 29000, 30, ['reports' => 1, 'children' => 4]],
        ];
        foreach ($plans as [$code, $role, $name, $free, $price, $days, $ent]) {
            $p = MembershipPlan::firstOrCreate(['plan_code' => $code], ['role' => $role, 'name' => $name, 'is_free' => $free, 'description' => $free ? 'Akses dasar tanpa biaya.' : 'Harga contoh untuk demo; ditetapkan pemilik bisnis sebelum produksi.']);
            $v = PlanVersion::firstOrCreate(['plan_id' => $p->id, 'version_no' => 1], ['price_minor' => $price, 'duration_days' => $days, 'terms_version' => '2026-01', 'features' => array_keys($ent), 'is_current' => true, 'is_sample' => true, 'effective_from' => now()->subYear()]);
            foreach ($ent as $k => $val) {
                PlanEntitlement::firstOrCreate(['plan_version_id' => $v->id, 'key' => $k], ['value' => $val]);
            }
        }

        // Aturan insentif (angka contoh).
        IncentiveRule::firstOrCreate(['kind' => 'referral_commission', 'version_no' => 1], ['applies_to' => 'both', 'calc' => 'percent', 'value' => 2000, 'hold_days' => 14, 'effective_from' => now()->subYear(), 'is_current' => true, 'is_sample' => true, 'note' => 'Komisi ajakan 20% (contoh).']);
        IncentiveRule::firstOrCreate(['kind' => 'tutoring_revenue_share', 'version_no' => 1], ['applies_to' => 'both', 'calc' => 'percent', 'value' => 8000, 'platform_fee_bp' => 2000, 'hold_days' => 7, 'effective_from' => now()->subYear(), 'is_current' => true, 'is_sample' => true, 'note' => 'Bagi hasil les 80% guru / 20% platform (contoh).']);

        foreach ([['allow_self_review', false, 'Izinkan penulis menyetujui soalnya sendiri (hanya uji internal).'], ['payments_live', false, 'Pembayaran nyata; mati selama memakai penyedia simulasi.'], ['tka_electives', true, 'Tampilkan mapel pilihan TKA SMA.'], ['library', true, 'Perpustakaan buku referensi PDF.']] as [$k, $e, $n]) {
            FeatureFlag::firstOrCreate(['key' => $k], ['enabled' => $e, 'note' => $n]);
        }
    }

    private function bankTopics(TextbookBank $bank, array $grades, Subject $mat): void
    {
        [, , , $lc, $g, , $fam] = $bank->meta();
        $grade = $grades[$lc][(int) $g];
        $parents = [];
        foreach ($bank->topics() as [$chap, $chapName, $code, $name, , $sem]) {
            $pcode = strtoupper($fam).'-'.$chap;
            $parents[$pcode] ??= Topic::firstOrCreate(['subject_id' => $mat->id, 'grade_id' => $grade->id, 'code' => $pcode], ['name' => $chapName, 'semester' => $sem]);
            Topic::firstOrCreate(['subject_id' => $mat->id, 'grade_id' => $grade->id, 'code' => $code], ['name' => $name, 'semester' => $sem, 'parent_id' => $parents[$pcode]->id]);
        }
    }

    public static function roman(int $n): string
    {
        return [4 => 'IV', 5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII', 13 => 'XIII'][$n] ?? (string) $n;
    }
}
