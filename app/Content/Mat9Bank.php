<?php

namespace App\Content;

/**
 * Bank soal orisinal Matematika SMP/MTs Kelas IX, selaras urutan materi
 * "Buku Guru Matematika SMP/MTs Kelas IX, Edisi Revisi 2018" (Kemendikbud, Kurikulum 2013, ISBN 978-602-282-994-2).
 * 21 topik × 50 butir = 1.050 butir.
 */
class Mat9Bank extends TextbookBank
{
    public const BOOK = 'Buku Guru Matematika SMP/MTs Kelas IX Edisi Revisi 2018 (Kemendikbud)';

    public const TOPICS = [
        ['BAB1', 'Bab I Perpangkatan dan Bentuk Akar', 'MAT9-BILANGAN-BERPANGKAT', 'Bilangan Berpangkat', '65–151', 1],
        ['BAB1', 'Bab I Perpangkatan dan Bentuk Akar', 'MAT9-PERKALIAN-PANGKAT', 'Perkalian pada Perpangkatan', '65–151', 1],
        ['BAB1', 'Bab I Perpangkatan dan Bentuk Akar', 'MAT9-PEMBAGIAN-PANGKAT', 'Pembagian pada Perpangkatan', '65–151', 1],
        ['BAB1', 'Bab I Perpangkatan dan Bentuk Akar', 'MAT9-PANGKAT-NOL-NEGATIF-AKAR', 'Pangkat Nol, Pangkat Negatif, dan Bentuk Akar', '65–151', 1],
        ['BAB1', 'Bab I Perpangkatan dan Bentuk Akar', 'MAT9-NOTASI-ILMIAH', 'Notasi Ilmiah', '65–151', 1],
        ['BAB2', 'Bab II Persamaan dan Fungsi Kuadrat', 'MAT9-PERSAMAAN-KUADRAT', 'Persamaan Kuadrat', '153–243', 1],
        ['BAB2', 'Bab II Persamaan dan Fungsi Kuadrat', 'MAT9-GRAFIK-FUNGSI-KUADRAT', 'Grafik Fungsi Kuadrat', '153–243', 1],
        ['BAB2', 'Bab II Persamaan dan Fungsi Kuadrat', 'MAT9-SUMBU-SIMETRI-OPTIMUM', 'Sumbu Simetri dan Nilai Optimum', '153–243', 1],
        ['BAB2', 'Bab II Persamaan dan Fungsi Kuadrat', 'MAT9-MENENTUKAN-FUNGSI-KUADRAT', 'Menentukan Fungsi Kuadrat', '153–243', 1],
        ['BAB2', 'Bab II Persamaan dan Fungsi Kuadrat', 'MAT9-APLIKASI-FUNGSI-KUADRAT', 'Aplikasi Fungsi Kuadrat', '153–243', 1],
        ['BAB3', 'Bab III Transformasi', 'MAT9-REFLEKSI', 'Refleksi (Pencerminan)', '245–335', 1],
        ['BAB3', 'Bab III Transformasi', 'MAT9-TRANSLASI', 'Translasi (Pergeseran)', '245–335', 1],
        ['BAB3', 'Bab III Transformasi', 'MAT9-ROTASI', 'Rotasi (Perputaran)', '245–335', 1],
        ['BAB3', 'Bab III Transformasi', 'MAT9-DILATASI', 'Dilatasi (Perkalian)', '245–335', 1],
        ['BAB4', 'Bab IV Kekongruenan dan Kesebangunan', 'MAT9-KONGRUEN-BANGUN-DATAR', 'Kekongruenan Bangun Datar', '345–401', 2],
        ['BAB4', 'Bab IV Kekongruenan dan Kesebangunan', 'MAT9-KONGRUEN-SEGITIGA', 'Kekongruenan Dua Segitiga', '345–401', 2],
        ['BAB4', 'Bab IV Kekongruenan dan Kesebangunan', 'MAT9-SEBANGUN-BANGUN-DATAR', 'Kesebangunan Bangun Datar', '345–401', 2],
        ['BAB4', 'Bab IV Kekongruenan dan Kesebangunan', 'MAT9-SEBANGUN-SEGITIGA', 'Kesebangunan Dua Segitiga', '345–401', 2],
        ['BAB5', 'Bab V Bangun Ruang Sisi Lengkung', 'MAT9-TABUNG', 'Tabung', '403–476', 2],
        ['BAB5', 'Bab V Bangun Ruang Sisi Lengkung', 'MAT9-KERUCUT', 'Kerucut', '403–476', 2],
        ['BAB5', 'Bab V Bangun Ruang Sisi Lengkung', 'MAT9-BOLA', 'Bola', '403–476', 2],
    ];

    public function meta(): array
    {
        return [self::BOOK, '978-602-282-994-2', 'K13-REV2018', 'SMP', '9', 'SMP9-MAT', 'mat9', 'tka_core', 20261216];
    }

    public function topics(): array
    {
        return self::TOPICS;
    }

    protected function families(string $code): array
    {
        return match ($code) {
            'MAT9-BILANGAN-BERPANGKAT' => $this->fBerpangkat(),
            'MAT9-PERKALIAN-PANGKAT' => $this->fKaliPangkat(),
            'MAT9-PEMBAGIAN-PANGKAT' => $this->fBagiPangkat(),
            'MAT9-PANGKAT-NOL-NEGATIF-AKAR' => $this->fNolNegAkar(),
            'MAT9-NOTASI-ILMIAH' => $this->fNotasi(),
            'MAT9-PERSAMAAN-KUADRAT' => $this->fPersKuadrat(),
            'MAT9-GRAFIK-FUNGSI-KUADRAT' => $this->fGrafik(),
            'MAT9-SUMBU-SIMETRI-OPTIMUM' => $this->fOptimum(),
            'MAT9-MENENTUKAN-FUNGSI-KUADRAT' => $this->fTentukanFungsi(),
            'MAT9-APLIKASI-FUNGSI-KUADRAT' => $this->fAplikasi(),
            'MAT9-REFLEKSI' => $this->fRefleksi(),
            'MAT9-TRANSLASI' => $this->fTranslasi(),
            'MAT9-ROTASI' => $this->fRotasi(),
            'MAT9-DILATASI' => $this->fDilatasi(),
            'MAT9-KONGRUEN-BANGUN-DATAR' => $this->fKongruenDatar(),
            'MAT9-KONGRUEN-SEGITIGA' => $this->fKongruenSegitiga(),
            'MAT9-SEBANGUN-BANGUN-DATAR' => $this->fSebangunDatar(),
            'MAT9-SEBANGUN-SEGITIGA' => $this->fSebangunSegitiga(),
            'MAT9-TABUNG' => $this->fTabung(),
            'MAT9-KERUCUT' => $this->fKerucut(),
            'MAT9-BOLA' => $this->fBola(),
        };
    }

    protected function decorate(array $item, string $code, string $fam): array
    {
        if ($item['type'] !== 'single_choice') {
            return $item;
        }
        $kind = ['MAT9-TABUNG' => 'tabung', 'MAT9-KERUCUT' => 'kerucut', 'MAT9-BOLA' => 'bola'][$code] ?? null;
        if ($kind) {
            $item['media'] = self::img(Svg::round($kind, 'r', $kind === 'bola' ? null : 't', ucfirst($kind).' dengan jari-jari r'.($kind === 'bola' ? '' : ' dan tinggi t')),
                ucfirst($kind).' dengan jari-jari alas r'.($kind === 'bola' ? '' : ' dan tinggi t').' sebagai ilustrasi ukuran pada soal.');
        }

        return $item;
    }

    // ───────── utilitas khusus ─────────
    public static function sup(int|string $n): string
    {
        return strtr((string) $n, ['0' => '⁰', '1' => '¹', '2' => '²', '3' => '³', '4' => '⁴', '5' => '⁵', '6' => '⁶', '7' => '⁷', '8' => '⁸', '9' => '⁹', '-' => '⁻']);
    }

    private static function p(string|int $base, int $exp): string
    {
        $b = (string) $base;
        $b = (str_starts_with($b, '-') || str_contains($b, '/')) ? "($b)" : $b;

        return $b.self::sup($exp);
    }

    /** √n disederhanakan menjadi [koefisien, radikan]. */
    public static function simplifyRoot(int $n): array
    {
        $c = 1;
        for ($k = (int) floor(sqrt($n)); $k > 1; $k--) {
            if ($n % ($k * $k) === 0) {
                $c = $k;
                $n = intdiv($n, $k * $k);
                break;
            }
        }

        return [$c, $n];
    }

    public static function surd(int $c, int $r): string
    {
        if ($r === 1) {
            return (string) $c;
        }

        return ($c === 1 ? '' : $c).'√'.$r;
    }

    private static function poly(int $a, int $b, int $c, string $v = 'x'): string
    {
        $s = ($a === 1 ? '' : ($a === -1 ? '−' : str_replace('-', '−', (string) $a))).$v.'²';
        if ($b) {
            $s .= ($b > 0 ? ' + ' : ' − ').(abs($b) === 1 ? '' : abs($b)).$v;
        }
        if ($c) {
            $s .= ($c > 0 ? ' + ' : ' − ').abs($c);
        }

        return $s;
    }

    private static function n(int|float $x): string
    {
        return str_replace('-', '−', is_float($x) && floor($x) != $x ? rtrim(rtrim(number_format($x, 2, ',', '.'), '0'), ',') : number_format($x, 0, ',', '.'));
    }

    private static function pt(int $x, int $y): string
    {
        return '('.self::n($x).', '.self::n($y).')';
    }

    private function ptOpts(array $correct, array $wrongs): array
    {
        return [self::pt(...$correct), array_map(fn ($w) => self::pt(...$w), $wrongs)];
    }

    // ───────── Bab I ─────────
    private function fBerpangkat(): array
    {
        return [
            'pkt.nilai' => function () {
                $a = self::r(2, 9); $n = self::r(2, $a <= 3 ? 6 : 4); $v = $a ** $n;

                return $this->sc('easy', 'Nilai dari '.self::p($a, $n).' adalah …', self::n($v), [self::n($a * $n), self::n($a ** ($n - 1)), self::n($a + $n), self::n($v + $a)],
                    self::p($a, $n).' = '.implode(' × ', array_fill(0, $n, $a)).' = '.self::n($v).'.', ['Perpangkatan adalah perkalian berulang bilangan yang sama.', self::p($a, $n)." berarti $a dikalikan sebanyak $n kali.", 'Hasilnya '.self::n($v).'.'],
                    'Jangan mengalikan basis dengan pangkat.', ['Menghitung '.$a.' × '.$n.'.']) + ['bloom' => 'C3'];
            },
            'pkt.tulis' => function () {
                $a = self::pick([2, 3, 5, 7, 'x', 'y', 'a']); $n = self::r(3, 7);

                return $this->sc('easy', 'Bentuk perpangkatan dari '.implode(' × ', array_fill(0, $n, $a)).' adalah …', self::p($a, $n), [self::p($n, is_int($a) ? $a : 2), "$n$a", self::p($a, $n - 1)],
                    "Ada $n faktor $a, jadi ditulis ".self::p($a, $n).'.', ['Hitung banyak faktor yang sama.', 'Banyak faktor menjadi pangkat; faktornya menjadi basis.'],
                    'Basis = bilangan yang dikalikan; pangkat = banyak faktor.', ['Menukar basis dan pangkat.']) + ['bloom' => 'C2'];
            },
            'pkt.negatif' => function () {
                $a = self::r(2, 5); $n = self::r(2, 5); $withParen = (bool) mt_rand(0, 1);
                $v = $withParen ? (-$a) ** $n : -($a ** $n); $expr = $withParen ? '(−'.$a.')'.self::sup($n) : '−'.$a.self::sup($n);

                return $this->sc('medium', "Nilai dari $expr adalah …", self::n($v), [self::n(-$v), self::n(-$a * $n), self::n($a * $n)],
                    "$expr = ".self::n($v).'.', [$withParen ? "Basisnya −$a (dalam kurung), dikalikan $n kali." : "Basisnya $a; tanda negatif berada di luar perpangkatan.", $withParen ? 'Pangkat '.($n % 2 ? 'ganjil menghasilkan bilangan negatif.' : 'genap menghasilkan bilangan positif.') : "Hitung $a".self::sup($n).' = '.($a ** $n).' lalu beri tanda negatif.'],
                    'Perhatikan tanda kurung: (−a)ⁿ berbeda dengan −aⁿ.', ['Mengabaikan tanda kurung.']) + ['bloom' => 'C4'];
            },
            'pkt.konteks_bakteri' => function () {
                $k = self::pick([2, 3]); $h = self::r(3, 8); $m = self::r(1, 5);

                return $this->sc('medium', "Suatu bakteri membelah menjadi $k setiap jam. Jika mula-mula ada $m bakteri, banyak bakteri setelah $h jam adalah …", self::n($m * $k ** $h),
                    [self::n($m * $k * $h), self::n($k ** $h), self::n($m + $k ** $h)],
                    "$m × ".self::p($k, $h).' = '.self::n($m * $k ** $h).'.', ["Setiap jam banyak bakteri dikali $k.", "Setelah $h jam: $m × ".self::p($k, $h).'.'],
                    'Pertumbuhan berlipat dimodelkan dengan perpangkatan.', ['Menggunakan perkalian biasa k × h.']) + ['bloom' => 'C3'];
            },
            'pkt.bandingkan' => function () {
                $pairs = [[2, 10, 10, 3], [3, 5, 5, 3], [2, 6, 6, 2], [4, 3, 3, 4], [2, 8, 8, 2], [5, 2, 2, 5], [3, 4, 4, 3], [2, 9, 9, 2]];
                [$a, $b, $c, $d] = self::pick($pairs); $x = $a ** $b; $y = $c ** $d; if ($x === $y) { return null; }

                return $this->sc('hard', 'Manakah pernyataan yang benar?', self::p($a, $b).($x > $y ? ' > ' : ' < ').self::p($c, $d), [self::p($a, $b).($x > $y ? ' < ' : ' > ').self::p($c, $d), self::p($a, $b).' = '.self::p($c, $d), 'tidak dapat dibandingkan'],
                    self::p($a, $b).' = '.self::n($x).' dan '.self::p($c, $d).' = '.self::n($y).'.', ['Hitung kedua nilai perpangkatan.', 'Bandingkan hasilnya.'],
                    'Pangkat yang lebih besar tidak selalu menghasilkan nilai lebih besar; periksa basisnya juga.', ['Hanya membandingkan pangkat.']) + ['bloom' => 'C4'];
            },
            'pkt.tf_hitung' => function () {
                $a = self::r(2, 6); $n = self::r(2, 4); $true = (bool) mt_rand(0, 1); $shown = $true ? $a ** $n : $a * $n;
                if (! $true && $shown === $a ** $n) { return null; }

                return $this->tf('medium', "Pernyataan: ".self::p($a, $n).' = '.self::n($shown).'.', $true, $true ? 'Benar.' : 'Salah. '.self::p($a, $n).' = '.self::n($a ** $n).'.',
                    [self::p($a, $n).' = '.implode(' × ', array_fill(0, $n, $a)).' = '.self::n($a ** $n).'.'], 'Periksa dengan menuliskan perkalian berulang.', ['Mengalikan basis dengan pangkat.']) + ['bloom' => 'C5'];
            },
            'pkt.fakta' => fn () => $this->factTf([
                ['Pada bentuk aⁿ, a disebut basis dan n disebut pangkat (eksponen).', true, 'Basis adalah bilangan yang dikalikan berulang; pangkat menunjukkan banyak faktor.', 'C1'],
                ['(−1) pangkat bilangan genap selalu bernilai 1.', true, 'Pasangan (−1) × (−1) = 1, sehingga pangkat genap menghasilkan 1.', 'C2'],
                ['(−3)⁴ = −81.', false, '(−3)⁴ = 81 karena pangkat genap dari bilangan negatif bernilai positif.', 'C2'],
                ['Bilangan pangkat satu sama dengan bilangan itu sendiri.', true, 'a¹ = a.', 'C1'],
                ['10⁶ sama dengan satu juta.', true, '10⁶ = 1.000.000.', 'C1'],
                ['2⁵ sama dengan 5².', false, '2⁵ = 32 sedangkan 5² = 25.', 'C2'],
            ], 'Ingat definisi perpangkatan sebagai perkalian berulang.', ['Menyamakan aⁿ dengan a × n.']),
        ];
    }

    private function fKaliPangkat(): array
    {
        return [
            'kp.basis_sama' => function () {
                $a = self::pick([2, 3, 5, 'a', 'x', 'm']); $m = self::r(2, 9); $n = self::r(2, 9);

                return $this->sc('easy', 'Bentuk sederhana dari '.self::p($a, $m).' × '.self::p($a, $n).' adalah …', self::p($a, $m + $n), [self::p($a, $m * $n), self::p($a, abs($m - $n) ?: 1), (is_int($a) ? self::p($a * $a, $m + $n) : self::p($a, $m + $n + 1))],
                    'aᵐ × aⁿ = aᵐ⁺ⁿ, jadi '.self::p($a, $m + $n).'.', ['Basis sama, pangkat dijumlahkan.', "$m + $n = ".($m + $n).'.'],
                    'Pangkat dijumlahkan, bukan dikalikan.', ['Mengalikan pangkat.']) + ['bloom' => 'C3'];
            },
            'kp.pangkat_pangkat' => function () {
                $a = self::pick([2, 3, 'x', 'y', 'b']); $m = self::r(2, 6); $n = self::r(2, 5);

                return $this->sc('easy', 'Bentuk sederhana dari ('.self::p($a, $m).')'.self::sup($n).' adalah …', self::p($a, $m * $n), [self::p($a, $m + $n), self::p($a, $m ** $n > 99 ? $m + $n + 1 : $m ** $n), self::p($a, $n)],
                    '(aᵐ)ⁿ = aᵐˣⁿ = '.self::p($a, $m * $n).'.', ['Memangkatkan perpangkatan: pangkat dikalikan.', "$m × $n = ".($m * $n).'.'],
                    'Tuliskan sebagai perkalian berulang untuk memeriksa.', ['Menjumlahkan pangkat.']) + ['bloom' => 'C3'];
            },
            'kp.perkalian_dipangkat' => function () {
                $p = self::r(2, 4); $q = self::r(1, 3); $n = self::r(2, 4); $c = self::r(2, 3);

                return $this->sc('medium', "Bentuk sederhana dari ($c".'x'.self::sup($p).'y'.self::sup($q).')'.self::sup($n).' adalah …', ($c ** $n).'x'.self::sup($p * $n).'y'.self::sup($q * $n),
                    [($c * $n).'x'.self::sup($p * $n).'y'.self::sup($q * $n), ($c ** $n).'x'.self::sup($p + $n).'y'.self::sup($q + $n), $c.'x'.self::sup($p * $n).'y'.self::sup($q * $n)],
                    '(ab)ⁿ = aⁿbⁿ: setiap faktor dipangkatkan '.$n.'.', ["$c".self::sup($n).' = '.($c ** $n).'.', '(x'.self::sup($p).')'.self::sup($n).' = x'.self::sup($p * $n).'; (y'.self::sup($q).')'.self::sup($n).' = y'.self::sup($q * $n).'.'],
                    'Koefisien juga dipangkatkan.', ['Lupa memangkatkan koefisien.']) + ['bloom' => 'C3'];
            },
            'kp.numerik' => function () {
                $a = self::pick([2, 3]); $m = self::r(1, 4); $n = self::r(1, 4); $v = $a ** ($m + $n);

                return $this->sc('medium', 'Hasil dari '.self::p($a, $m).' × '.self::p($a, $n).' adalah …', self::n($v), [self::n($a ** ($m * $n)), self::n(($a * $a) ** ($m + $n)), self::n($v / $a)],
                    self::p($a, $m).' × '.self::p($a, $n).' = '.self::p($a, $m + $n).' = '.self::n($v).'.', ['Jumlahkan pangkat: '.($m + $n).'.', 'Hitung '.self::p($a, $m + $n).' = '.self::n($v).'.'],
                    'Sederhanakan dulu, baru hitung.', ['Mengalikan pangkat.']) + ['bloom' => 'C3'];
            },
            'kp.cari_pangkat' => function () {
                $a = self::pick([2, 3, 5]); $m = self::r(2, 6); $k = self::r(1, 6);

                return $this->sc('hard', 'Jika '.self::p($a, $m).' × '.$a.'ⁿ = '.self::p($a, $m + $k).', nilai n adalah …', (string) $k, [(string) ($m + $k), (string) ($m * $k), (string) ($k + 1)],
                    "$m + n = ".($m + $k).", jadi n = $k.", ['Basis sama, sehingga pangkat dijumlahkan.', "$m + n = ".($m + $k).'.', "n = $k."],
                    'Bandingkan pangkat jika basis kedua ruas sama.', ['Membagi pangkat.']) + ['bloom' => 'C4'];
            },
            'kp.tf_aturan' => function () {
                $m = self::r(2, 6); $n = self::r(2, 6); $true = (bool) mt_rand(0, 1); $shown = $true ? $m + $n : $m * $n; if (! $true && $m + $n === $m * $n) { return null; }

                return $this->tf('medium', 'Pernyataan: a'.self::sup($m).' × a'.self::sup($n).' = a'.self::sup($shown).'.', $true, $true ? 'Benar. Pangkat dijumlahkan.' : 'Salah. Hasilnya a'.self::sup($m + $n).'.',
                    ['aᵐ × aⁿ = aᵐ⁺ⁿ.', "$m + $n = ".($m + $n).'.'], 'Aturan dikalikan pangkat berlaku untuk (aᵐ)ⁿ, bukan aᵐ × aⁿ.', ['Mencampur aturan.']) + ['bloom' => 'C5'];
            },
            'kp.fakta' => fn () => $this->factTf([
                ['(2³)² = 2⁶.', true, '(aᵐ)ⁿ = aᵐⁿ, 3 × 2 = 6.', 'C2'],
                ['2³ × 3² = 6⁵.', false, 'Basis berbeda tidak dapat digabung; 2³ × 3² = 8 × 9 = 72.', 'C4'],
                ['(xy)³ = x³y³.', true, 'Setiap faktor dipangkatkan 3.', 'C2'],
                ['(x + y)² = x² + y².', false, '(x + y)² = x² + 2xy + y²; aturan (ab)ⁿ hanya untuk perkalian.', 'C4'],
                ['a⁴ × a = a⁵.', true, 'a = a¹, sehingga 4 + 1 = 5.', 'C2'],
            ], 'Aturan perpangkatan berlaku untuk basis yang sama dan untuk perkalian, bukan penjumlahan.', ['Menerapkan aturan perkalian pada penjumlahan.']),
        ];
    }

    private function fBagiPangkat(): array
    {
        return [
            'bp9.basis_sama' => function () {
                $a = self::pick([2, 3, 7, 'a', 'p', 'x']); $n = self::r(2, 6); $m = $n + self::r(2, 7);

                return $this->sc('easy', 'Bentuk sederhana dari '.self::p($a, $m).' : '.self::p($a, $n).' adalah …', self::p($a, $m - $n), [self::p($a, $m * $n), self::p($a, $m + $n), self::p($a, $m)],
                    'aᵐ : aⁿ = aᵐ⁻ⁿ = '.self::p($a, $m - $n).'.', ['Basis sama, pangkat dikurangkan.', "$m − $n = ".($m - $n).'.'],
                    'Pembagian perpangkatan berbasis sama: pangkat dikurangi.', ['Membagi pangkat.']) + ['bloom' => 'C3'];
            },
            'bp9.numerik' => function () {
                $a = self::pick([2, 3, 5, 10]); $n = self::r(1, 5); $m = $n + self::r(1, 3);

                return $this->sc('medium', 'Hasil dari '.self::p($a, $m).' : '.self::p($a, $n).' adalah …', self::n($a ** ($m - $n)), [self::n($a ** max(1, intdiv($m, $n))), self::n($m - $n), self::n($a ** ($m - $n) * $a)],
                    self::p($a, $m - $n).' = '.self::n($a ** ($m - $n)).'.', ['Kurangkan pangkat.', 'Hitung hasilnya.'], 'Sederhanakan sebelum menghitung.', ['Menghitung tiap bagian lalu salah membagi.']) + ['bloom' => 'C3'];
            },
            'bp9.pecahan' => function () {
                $a = self::r(1, 4); $b = self::r(2, 5); $n = self::r(2, 4); if ($a >= $b) { return null; }

                return $this->sc('medium', 'Nilai dari ('."$a/$b".')'.self::sup($n).' adalah …', ($a ** $n).'/'.($b ** $n), [($a ** $n)."/$b", "$a/".($b ** $n), ($a * $n).'/'.($b * $n)],
                    '(a/b)ⁿ = aⁿ/bⁿ = '.($a ** $n).'/'.($b ** $n).'.', ['Pangkatkan pembilang.', 'Pangkatkan penyebut.'], 'Pembilang dan penyebut sama-sama dipangkatkan.', ['Hanya memangkatkan pembilang.']) + ['bloom' => 'C3'];
            },
            'bp9.volume' => function () {
                $s1 = self::r(2, 6); $k = self::r(2, 4); $s2 = $s1 * $k;

                return $this->sc('hard', "Rusuk kubus A $s1 cm dan rusuk kubus B $s2 cm. Volume kubus B berapa kali volume kubus A?", ($k ** 3).' kali', [$k.' kali', ($k ** 2).' kali', ($k * 3).' kali'],
                    'V_B : V_A = '.self::p($s2, 3).' : '.self::p($s1, 3).' = '.self::p($k, 3).' = '.($k ** 3).'.', ['Volume kubus = s³.', "Perbandingan rusuk $k : 1, maka volume ".self::p($k, 3).' : 1.'],
                    'Jika rusuk dikali k, volume dikali k³.', ['Hanya membandingkan rusuk.']) + ['bloom' => 'C4'];
            },
            'bp9.campuran' => function () {
                $m = self::r(4, 9); $n = self::r(2, 3); $p = self::r(2, 5);

                return $this->sc('hard', 'Bentuk sederhana dari (x'.self::sup($m).' × x'.self::sup($p).') : x'.self::sup($n).' adalah …', 'x'.self::sup($m + $p - $n), ['x'.self::sup($m * $p - $n), 'x'.self::sup($m + $p + $n), 'x'.self::sup(max(1, $m - $p - $n) + 20)],
                    "x pangkat $m + $p − $n = ".($m + $p - $n).'.', ['Kalikan dulu: pangkat dijumlahkan.', 'Lalu bagi: pangkat dikurangkan.'], 'Kerjakan bertahap.', ['Mengalikan pangkat.']) + ['bloom' => 'C3'];
            },
            'bp9.tf' => function () {
                $m = self::r(5, 12); $n = self::r(2, 4); $true = (bool) mt_rand(0, 1); $shown = $true ? $m - $n : ($m % $n === 0 ? intdiv($m, $n) : $m + $n);

                return $this->tf('medium', 'Pernyataan: a'.self::sup($m).' : a'.self::sup($n).' = a'.self::sup($shown).' (a ≠ 0).', $true, $true ? 'Benar. Pangkat dikurangkan.' : 'Salah. Hasilnya a'.self::sup($m - $n).'.',
                    ['aᵐ : aⁿ = aᵐ⁻ⁿ.'], 'Hafalkan pasangan aturan: kali → jumlah, bagi → kurang.', ['Membagi pangkat.']) + ['bloom' => 'C5'];
            },
            'bp9.fakta' => fn () => $this->factTf([
                ['(2/3)² = 4/9.', true, 'Pembilang dan penyebut dikuadratkan.', 'C2'],
                ['Aturan aᵐ : aⁿ = aᵐ⁻ⁿ memerlukan a ≠ 0.', true, 'Pembagian dengan nol tidak terdefinisi.', 'C1'],
                ['5⁶ : 5² = 5³.', false, '5⁶ : 5² = 5⁴.', 'C2'],
                ['Jika rusuk kubus menjadi 2 kali, volumenya menjadi 6 kali.', false, 'Volume menjadi 2³ = 8 kali.', 'C4'],
                ['10⁵ : 10³ = 100.', true, '10² = 100.', 'C2'],
            ], 'Periksa basis dan operasi sebelum memakai aturan.', ['Membagi pangkat.']),
        ];
    }

    private function fNolNegAkar(): array
    {
        return [
            'nna.nol' => function () {
                $a = self::pick([7, 12, 2026, -5, '3/4', 'x', '1/9', 1000]); $neg = is_int($a) && $a < 0;

                return $this->sc('easy', 'Nilai dari '.self::p($neg ? '−'.abs($a) : $a, 0).($a === 'x' ? ' (x ≠ 0)' : '').' adalah …', '1', ['0', is_int($a) ? self::n($a) : (string) $a, 'tidak terdefinisi'],
                    'a⁰ = 1 untuk a ≠ 0.', ['aⁿ : aⁿ = a⁰ dan juga = 1.', 'Karena itu a⁰ = 1.'], 'Pangkat nol menghasilkan 1, bukan 0.', ['Menganggap a⁰ = 0.']) + ['bloom' => 'C1'];
            },
            'nna.negatif' => function () {
                $a = self::r(2, 5); $n = self::r(1, 3);

                return $this->sc('easy', 'Nilai dari '.$a.self::sup(-$n).' adalah …', '1/'.self::n($a ** $n), ['−'.self::n($a ** $n), '−'.self::n($a * $n), self::n($a ** $n)],
                    'a⁻ⁿ = 1/aⁿ = 1/'.self::n($a ** $n).'.', ['Pangkat negatif berarti kebalikan.', self::p($a, $n).' = '.self::n($a ** $n).'.'], 'Pangkat negatif tidak membuat hasil negatif.', ['Menganggap hasilnya negatif.']) + ['bloom' => 'C3'];
            },
            'nna.sederhana_akar' => function () {
                $k = self::r(2, 9); $r = self::pick([2, 3, 5, 6, 7]); $n = $k * $k * $r;

                return $this->sc('medium', "Bentuk sederhana dari √$n adalah …", self::surd($k, $r), [self::surd($r, $k * $k) === "{$r}√".($k * $k) ? $r.'√'.$k : self::surd($r, $k), self::surd($k * 2, $r), self::surd(1, $k + $r)],
                    "√$n = √(".($k * $k)." × $r) = {$k}√$r.", ['Cari faktor kuadrat terbesar dari '.$n.': '.($k * $k).'.', '√'.($k * $k).' = '.$k.'.'],
                    'Uraikan bilangan di dalam akar menjadi faktor kuadrat sempurna × sisa.', ['Memilih faktor kuadrat yang bukan terbesar.']) + ['bloom' => 'C3'];
            },
            'nna.jumlah_akar' => function () {
                $r = self::pick([2, 3, 5]); $a = self::r(2, 4); $b = self::r(1, 4); $n1 = $a * $a * $r; $n2 = $b * $b * $r;
                if ($a === $b) { return null; }

                return $this->sc('hard', "Hasil dari √$n1 + √$n2 adalah …", self::surd($a + $b, $r), [self::surd(1, $n1 + $n2), self::surd($a * $b, $r), self::surd($a + $b, $r * 2)],
                    "√$n1 = {$a}√$r dan √$n2 = ".self::surd($b, $r).', jumlahnya '.self::surd($a + $b, $r).'.', ['Sederhanakan setiap akar.', 'Jumlahkan koefisien akar yang sejenis.'],
                    'Hanya akar sejenis yang dapat dijumlahkan.', ['Menjumlahkan bilangan di dalam akar.']) + ['bloom' => 'C4'];
            },
            'nna.rasional' => function () {
                $a = self::r(1, 9); $b = self::pick([2, 3, 5, 7]);
                $g = self::gcd($a, $b); $num = intdiv($a, $g); $den = intdiv($b, $g);

                return $this->sc('hard', "Bentuk rasional dari $a/√$b adalah …", ($den === 1 ? ($num === 1 ? '' : $num).'√'.$b : ($num === 1 ? '' : $num)."√$b/$den"), ["{$a}√$b", self::f($a, $b, false), "√$b/".($a * $b)],
                    "Kalikan dengan √$b/√$b: {$a}√$b/$b".($g > 1 ? ' lalu sederhanakan' : '').'.', ["$a/√$b × √$b/√$b = {$a}√$b/$b.", 'Sederhanakan pecahan jika mungkin.'],
                    'Merasionalkan penyebut: kalikan dengan akar sekawan/akar yang sama.', ['Hanya mengalikan pembilang.']) + ['bloom' => 'C3'];
            },
            'nna.tf' => function () {
                $a = self::r(2, 6); $true = (bool) mt_rand(0, 1);

                return $this->tf('medium', "Pernyataan: $a".self::sup(-2).' = '.($true ? '1/'.($a * $a) : '−'.($a * $a)).'.', $true, $true ? 'Benar.' : 'Salah. '.$a.'⁻² = 1/'.($a * $a).'.',
                    ['a⁻ⁿ = 1/aⁿ.'], 'Pangkat negatif = kebalikan.', ['Menganggap pangkat negatif menghasilkan bilangan negatif.']) + ['bloom' => 'C5'];
            },
            'nna.fakta' => fn () => $this->factTf([
                ['0⁰ tidak didefinisikan dalam aturan a⁰ = 1.', true, 'Aturan a⁰ = 1 berlaku untuk a ≠ 0.', 'C1'],
                ['√2 + √3 = √5.', false, 'Akar tidak sejenis tidak dapat dijumlahkan; √2 + √3 ≈ 3,15 sedangkan √5 ≈ 2,24.', 'C4'],
                ['√a × √b = √(ab) untuk a, b ≥ 0.', true, 'Sifat perkalian bentuk akar.', 'C1'],
                ['a^(1/2) sama dengan √a.', true, 'Pangkat pecahan 1/2 adalah akar kuadrat.', 'C2'],
                ['2⁻³ = −8.', false, '2⁻³ = 1/8.', 'C2'],
            ], 'Bedakan sifat perkalian dan penjumlahan bentuk akar.', ['Menjumlahkan isi akar.']),
        ];
    }

    private function fNotasi(): array
    {
        return [
            'not.besar' => function () {
                $m = self::r(11, 99); $e = self::r(4, 12); $num = $m * 10 ** ($e - 1);
                $a = number_format($m / 10, 1, ',', '');

                return $this->sc('easy', 'Notasi ilmiah dari '.self::n($num).' adalah …', "$a × 10".self::sup($e), ["$m × 10".self::sup($e - 1).' ', "$a × 10".self::sup($e - 1), "0,$m × 10".self::sup($e + 1)],
                    self::n($num)." = $a × 10".self::sup($e).'.', ['Geser koma hingga tersisa satu angka bukan nol di depan koma.', 'Banyak pergeseran = pangkat 10.'],
                    'Bentuk baku: a × 10ⁿ dengan 1 ≤ a < 10.', ['Koefisien lebih dari 10.']) + ['bloom' => 'C3'];
            },
            'not.kecil' => function () {
                $m = self::r(11, 99); $e = self::r(3, 9); $a = number_format($m / 10, 1, ',', '');
                $dec = '0,'.str_repeat('0', $e - 1).$m;

                return $this->sc('medium', "Notasi ilmiah dari $dec adalah …", "$a × 10".self::sup(-$e), ["$a × 10".self::sup($e), "$m × 10".self::sup(-$e), "$a × 10".self::sup(-$e + 1)],
                    "$dec = $a × 10".self::sup(-$e).'.', ['Geser koma ke kanan sampai di belakang angka bukan nol pertama.', "Koma digeser $e tempat ke kanan, pangkatnya −$e."],
                    'Bilangan kurang dari 1 memiliki pangkat 10 negatif.', ['Memakai pangkat positif.']) + ['bloom' => 'C3'];
            },
            'not.kali' => function () {
                $a = self::r(2, 4); $b = self::r(2, 4); $m = self::r(3, 8); $n = self::r(2, 6);
                $p = $a * $b; $coef = $p >= 10 ? number_format($p / 10, 1, ',', '') : (string) $p; $exp = $m + $n + ($p >= 10 ? 1 : 0);

                return $this->sc('hard', "Hasil dari ($a × 10".self::sup($m).") × ($b × 10".self::sup($n).') dalam notasi ilmiah adalah …', "$coef × 10".self::sup($exp),
                    ["$p × 10".self::sup($m * $n), "$coef × 10".self::sup($m + $n + ($p >= 10 ? 0 : 1)), ($a + $b).' × 10'.self::sup($m + $n)],
                    "$a × $b = $p, pangkat $m + $n = ".($m + $n).($p >= 10 ? "; karena $p ≥ 10, koefisien dibagi 10 dan pangkat ditambah 1: " : '; ')."$coef × 10".self::sup($exp).'.', ['Kalikan koefisien.', 'Jumlahkan pangkat 10.', 'Sesuaikan agar 1 ≤ a < 10.'],
                    'Periksa lagi apakah koefisien sudah di antara 1 dan 10.', ['Lupa menyesuaikan koefisien.']) + ['bloom' => 'C3'];
            },
            'not.kembali' => function () {
                $m = self::r(11, 99); $e = self::r(3, 7); $a = number_format($m / 10, 1, ',', '');

                return $this->sc('easy', "Bentuk biasa dari $a × 10".self::sup($e).' adalah …', self::n($m * 10 ** ($e - 1)), [self::n($m * 10 ** $e), self::n($m * 10 ** ($e - 2)), self::n($m * 10 ** ($e + 1))],
                    "Koma digeser $e tempat ke kanan: ".self::n($m * 10 ** ($e - 1)).'.', ["Pangkat $e berarti dikali 10 sebanyak $e kali."], 'Hitung nol dengan cermat.', ['Menambah nol sebanyak pangkat tanpa memperhitungkan angka di belakang koma.']) + ['bloom' => 'C2'];
            },
            'not.konteks' => function () {
                [$what, $val, $e, $unit] = self::pick([['Jarak Bumi ke Matahari', 1.5, 8, 'km'], ['Massa sebuah atom hidrogen', 1.7, -24, 'gram'], ['Jumlah penduduk dunia', 8.1, 9, 'jiwa'], ['Diameter sel darah merah', 7.5, -6, 'meter'], ['Kecepatan cahaya', 3.0, 8, 'm/detik']]);
                $a = number_format($val, 1, ',', '');

                return $this->sc('medium', "$what sekitar $a × 10".self::sup($e)." $unit. Pernyataan yang tepat adalah …", $e > 0 ? 'bilangannya sangat besar (lebih dari 1)' : 'bilangannya sangat kecil (antara 0 dan 1)',
                    [$e > 0 ? 'bilangannya sangat kecil (antara 0 dan 1)' : 'bilangannya sangat besar (lebih dari 1)', 'bilangannya negatif', 'bilangannya sama dengan '.$a],
                    'Pangkat 10 '.($e > 0 ? 'positif' : 'negatif').' menunjukkan bilangan '.($e > 0 ? 'besar' : 'kecil').'.', ['Lihat tanda pangkat 10.'], 'Notasi ilmiah memudahkan menulis bilangan sangat besar/kecil.', ['Menganggap pangkat negatif berarti bilangan negatif.']) + ['bloom' => 'C2'];
            },
            'not.tf' => function () {
                $m = self::r(11, 99); $e = self::r(3, 8); $ok = (bool) mt_rand(0, 1);
                $shown = $ok ? number_format($m / 10, 1, ',', '').' × 10'.self::sup($e) : "$m × 10".self::sup($e - 1);

                return $this->tf('medium', "Pernyataan: $shown sudah ditulis dalam bentuk notasi ilmiah baku.", $ok, $ok ? 'Benar, koefisien di antara 1 dan 10.' : "Salah. Koefisien $m ≥ 10; bentuk bakunya ".number_format($m / 10, 1, ',', '').' × 10'.self::sup($e).'.',
                    ['Syarat: 1 ≤ a < 10.'], 'Periksa koefisien terlebih dahulu.', ['Mengabaikan syarat koefisien.']) + ['bloom' => 'C5'];
            },
        ];
    }

    // ───────── Bab II ─────────
    private function fPersKuadrat(): array
    {
        return [
            'pk.akar' => function () {
                $p = self::r(-7, 7); $q = self::r(-7, 7); if ($p === $q || ! $p || ! $q) { return null; }
                $b = -($p + $q); $c = $p * $q; [$lo, $hi] = [min($p, $q), max($p, $q)];

                return $this->sc('medium', 'Akar-akar persamaan '.self::poly(1, $b, $c).' = 0 adalah …', 'x = '.self::n($lo).' atau x = '.self::n($hi),
                    ['x = '.self::n(-$lo).' atau x = '.self::n(-$hi), 'x = '.self::n($b).' atau x = '.self::n($c), 'x = '.self::n($lo - 1).' atau x = '.self::n($hi + 1)],
                    'Faktorkan: (x '.($p < 0 ? '+ '.abs($p) : '− '.$p).')(x '.($q < 0 ? '+ '.abs($q) : '− '.$q).') = 0.', ['Cari dua bilangan yang jumlahnya '.self::n(-$b).' dan hasil kalinya '.self::n($c).': '.self::n($p).' dan '.self::n($q).'.', 'Setiap faktor sama dengan nol.'],
                    'Periksa akar dengan substitusi.', ['Tanda akar terbalik.']) + ['bloom' => 'C3'];
            },
            'pk.jumlah_kali' => function () {
                $a = self::r(1, 3); $b = self::r(-9, 9); $c = self::r(-9, 9); if (! $b || ! $c) { return null; } $ask = (bool) mt_rand(0, 1);
                $ans = $ask ? self::f(-$b, $a) : self::f($c, $a);
                $ans = str_replace('-', '−', $ans);

                return $this->sc('medium', 'Jika x₁ dan x₂ akar-akar '.self::poly($a, $b, $c).' = 0, nilai '.($ask ? 'x₁ + x₂' : 'x₁ · x₂').' adalah …', $ans,
                    [str_replace('-', '−', $ask ? self::f($b, $a) : self::f(-$c, $a)), str_replace('-', '−', $ask ? self::f($c, $a) : self::f(-$b, $a)), str_replace('-', '−', self::f($ask ? -$b + 1 : $c + 1, $a))],
                    $ask ? 'x₁ + x₂ = −b/a.' : 'x₁ · x₂ = c/a.', ["a = $a, b = ".self::n($b).", c = ".self::n($c).'.', $ask ? '−b/a = '.$ans.'.' : 'c/a = '.$ans.'.'],
                    'Hafalkan: jumlah akar −b/a, hasil kali c/a.', ['Lupa tanda negatif pada −b/a.']) + ['bloom' => 'C3'];
            },
            'pk.diskriminan' => function () {
                $a = self::r(1, 3); $b = self::r(-8, 8); $c = self::r(-6, 9); $D = $b * $b - 4 * $a * $c;
                $ans = $D > 0 ? 'dua akar real berbeda' : ($D === 0 ? 'dua akar real kembar' : 'tidak memiliki akar real');

                return $this->sc('hard', 'Jenis akar persamaan '.self::poly($a, $b, $c).' = 0 adalah …', $ans, array_values(array_diff(['dua akar real berbeda', 'dua akar real kembar', 'tidak memiliki akar real', 'tepat satu akar negatif'], [$ans])),
                    'D = b² − 4ac = '.self::n($D).', sehingga persamaan '.$ans.'.', ['D = ('.self::n($b).')² − 4('.$a.')('.self::n($c).') = '.self::n($D).'.', 'D > 0: dua akar berbeda; D = 0: kembar; D < 0: tidak real.'],
                    'Diskriminan menentukan banyak akar real.', ['Salah menghitung tanda pada −4ac.']) + ['bloom' => 'C4'];
            },
            'pk.koefisien' => function () {
                $a = self::r(-5, 5); $b = self::r(-9, 9); $c = self::r(-9, 9); if (! $a) { return null; }

                return $this->sc('easy', 'Pada persamaan '.self::poly($a, $b, $c).' = 0, nilai a, b, dan c berturut-turut adalah …', self::n($a).', '.self::n($b).', '.self::n($c),
                    [self::n($c).', '.self::n($b).', '.self::n($a), self::n($a).', '.self::n($c).', '.self::n($b), ($b !== 0 ? self::n($a).', '.self::n(-$b).', '.self::n($c) : self::n($a).', '.self::n($b).', '.self::n(-$c))],
                    'Bentuk umum ax² + bx + c = 0.', ['a koefisien x², b koefisien x, c konstanta.', 'Tanda ikut menjadi bagian koefisien.'], 'Perhatikan tanda negatif.', ['Mengabaikan tanda.']) + ['bloom' => 'C1'];
            },
            'pk.selesaikan_selisih' => function () {
                $k = self::r(2, 12);

                return $this->sc('easy', 'Himpunan penyelesaian x² − '.($k * $k).' = 0 adalah …', '{−'.$k.', '.$k.'}', ['{'.$k.'}', '{'.($k * $k).'}', '{−'.($k * $k).', '.($k * $k).'}'],
                    'x² = '.($k * $k).', jadi x = ±'.$k.'.', ['Pindahkan konstanta: x² = '.($k * $k).'.', 'Akar kuadrat positif dan negatif.'], 'Ingat dua akar: positif dan negatif.', ['Lupa akar negatif.']) + ['bloom' => 'C3'];
            },
            'pk.tf' => function () {
                $p = self::r(1, 9); $q = self::r(1, 9); if ($p === $q) { return null; } $true = (bool) mt_rand(0, 1); $test = $true ? $p : -$p;

                return $this->tf('medium', 'Pernyataan: x = '.self::n($test).' adalah akar dari '.self::poly(1, -($p + $q), $p * $q).' = 0.', $true,
                    $true ? 'Benar. Substitusi memberi nol.' : 'Salah. Substitusi x = '.self::n($test).' tidak menghasilkan nol; akarnya '.$p.' dan '.$q.'.',
                    ['Substitusikan nilai x ke persamaan.', 'Jika hasilnya 0, nilai itu akar.'], 'Substitusi adalah cara cepat memeriksa akar.', ['Tertukar tanda akar.']) + ['bloom' => 'C5'];
            },
            'pk.fakta' => fn () => $this->factTf([
                ['Persamaan kuadrat memiliki pangkat tertinggi variabel 2.', true, 'Bentuk umum ax² + bx + c = 0, a ≠ 0.', 'C1'],
                ['Jika a = 0, persamaan ax² + bx + c = 0 tetap persamaan kuadrat.', false, 'Jika a = 0 suku x² hilang sehingga menjadi persamaan linear.', 'C2'],
                ['Akar persamaan kuadrat dapat dicari dengan memfaktorkan, melengkapkan kuadrat sempurna, atau rumus abc.', true, 'Ketiganya dibahas dalam buku.', 'C1'],
                ['Jika diskriminan negatif, persamaan memiliki dua akar real kembar.', false, 'D < 0 berarti tidak ada akar real; kembar jika D = 0.', 'C2'],
            ], 'Kenali bentuk umum dan peran diskriminan.', ['Tertukar syarat diskriminan.']),
        ];
    }

    private function fGrafik(): array
    {
        return [
            'gr.arah' => function () {
                $a = self::r(-4, 4); $b = self::r(-6, 6); $c = self::r(-9, 9); if (! $a) { return null; }

                return $this->sc('easy', 'Grafik fungsi f(x) = '.self::poly($a, $b, $c).' terbuka ke …', $a > 0 ? 'atas' : 'bawah', [$a > 0 ? 'bawah' : 'atas', 'kanan', 'kiri'],
                    'a = '.self::n($a).($a > 0 ? ' > 0, terbuka ke atas.' : ' < 0, terbuka ke bawah.'), ['Lihat tanda koefisien x².'], 'a positif: senyum; a negatif: cemberut.', ['Melihat tanda c.']) + ['bloom' => 'C2'];
            },
            'gr.potong_y' => function () {
                $a = self::r(1, 3) * self::pick([1, -1]); $b = self::r(-6, 6); $c = self::r(-9, 9);

                return $this->sc('easy', 'Titik potong grafik f(x) = '.self::poly($a, $b, $c).' dengan sumbu-y adalah …', self::pt(0, $c), [self::pt($c, 0), self::pt(0, $b), self::pt(0, $a)],
                    'Sumbu-y saat x = 0: f(0) = '.self::n($c).'.', ['Substitusi x = 0.'], 'Titik potong sumbu-y selalu (0, c).', ['Menulis (c, 0).']) + ['bloom' => 'C3'];
            },
            'gr.potong_x' => function () {
                $p = self::r(-6, 6); $q = self::r(-6, 6); if ($p >= $q) { return null; }

                return $this->sc('medium', 'Titik potong grafik y = '.self::poly(1, -($p + $q), $p * $q).' dengan sumbu-x adalah …', self::pt($p, 0).' dan '.self::pt($q, 0),
                    [self::pt(-$p, 0).' dan '.self::pt(-$q, 0), self::pt(0, $p).' dan '.self::pt(0, $q), self::pt($p, 0).' saja'],
                    'Selesaikan y = 0 dengan memfaktorkan: x = '.self::n($p).' atau x = '.self::n($q).'.', ['Sumbu-x saat y = 0.', 'Faktorkan persamaan kuadratnya.'], 'Titik potong sumbu-x = akar persamaan.', ['Menulis koordinat terbalik.']) + ['bloom' => 'C3'];
            },
            'gr.nilai' => function () {
                $a = self::r(-3, 3); $b = self::r(-5, 5); $c = self::r(-9, 9); $x = self::r(-4, 4); if (! $a) { return null; } $v = $a * $x * $x + $b * $x + $c;

                return $this->sc('easy', 'Jika f(x) = '.self::poly($a, $b, $c).', nilai f('.self::n($x).') adalah …', self::n($v), [self::n($a * $x * 2 + $b * $x + $c), self::n(-$v), self::n($v + $b)],
                    'f('.self::n($x).') = '.self::n($a).'('.self::n($x).')² + ('.self::n($b).')('.self::n($x).') + ('.self::n($c).') = '.self::n($v).'.', ['Substitusi x.', 'Kuadratkan dahulu, lalu kalikan koefisien.'], 'Gunakan tanda kurung saat substitusi bilangan negatif.', ['Mengkuadratkan tanpa kurung.']) + ['bloom' => 'C3'];
            },
            'gr.diskriminan_posisi' => function () {
                $a = self::r(1, 3); $b = self::r(-6, 6); $c = self::r(-5, 9); $D = $b * $b - 4 * $a * $c;
                $ans = $D > 0 ? 'memotong sumbu-x di dua titik' : ($D === 0 ? 'menyinggung sumbu-x' : 'tidak memotong sumbu-x');

                return $this->sc('hard', 'Grafik y = '.self::poly($a, $b, $c).' terhadap sumbu-x …', $ans, array_values(array_diff(['memotong sumbu-x di dua titik', 'menyinggung sumbu-x', 'tidak memotong sumbu-x', 'memotong sumbu-x di tiga titik'], [$ans])),
                    'D = '.self::n($D).'.', ['Hitung D = b² − 4ac.', 'D > 0 dua titik, D = 0 menyinggung, D < 0 tidak memotong.'], 'Hubungkan diskriminan dengan posisi grafik.', ['Tidak menghitung diskriminan.']) + ['bloom' => 'C4'];
            },
            'gr.fakta' => fn () => $this->factTf([
                ['Grafik fungsi kuadrat berbentuk parabola.', true, 'Grafik y = ax² + bx + c adalah parabola.', 'C1'],
                ['Grafik y = −2x² + 3 terbuka ke atas.', false, 'a = −2 < 0 sehingga terbuka ke bawah.', 'C2'],
                ['Grafik y = x² − 4 memotong sumbu-y di (0, −4).', true, 'c = −4.', 'C2'],
                ['Semakin besar |a|, parabola tampak semakin sempit.', true, 'Koefisien a mengatur kelebaran parabola.', 'C4'],
                ['Grafik y = x² + 1 memotong sumbu-x di dua titik.', false, 'D = 0 − 4 = −4 < 0, sehingga tidak memotong sumbu-x.', 'C4'],
            ], 'Hubungkan a, b, c dengan bentuk grafik.', ['Tertukar peran a dan c.']),
        ];
    }

    private function fOptimum(): array
    {
        return [
            'op.sumbu' => function () {
                $a = self::r(1, 4) * self::pick([1, -1]); $h = self::r(-6, 6); $b = -2 * $a * $h; $c = self::r(-9, 9);

                return $this->sc('easy', 'Persamaan sumbu simetri grafik y = '.self::poly($a, $b, $c).' adalah …', 'x = '.self::n($h), ['x = '.self::n(-$h), 'x = '.self::n($b), 'y = '.self::n($h)],
                    'x = −b/(2a) = '.self::n(-$b).'/'.self::n(2 * $a).' = '.self::n($h).'.', ['Gunakan x = −b/2a.'], 'Sumbu simetri adalah garis tegak x = −b/2a.', ['Lupa tanda negatif.']) + ['bloom' => 'C3'];
            },
            'op.puncak' => function () {
                $a = self::r(1, 3) * self::pick([1, -1]); $h = self::r(-5, 5); $k = self::r(-9, 9); $b = -2 * $a * $h; $c = $a * $h * $h + $k;

                return $this->sc('medium', 'Koordinat titik puncak grafik y = '.self::poly($a, $b, $c).' adalah …', self::pt($h, $k), [self::pt(-$h, $k), self::pt($h, $c), self::pt($k, $h)],
                    'xₚ = −b/2a = '.self::n($h).', yₚ = f('.self::n($h).') = '.self::n($k).'.', ['Cari x puncak.', 'Substitusi ke fungsi untuk y puncak.'], 'y puncak juga dapat dihitung dengan −D/4a.', ['Memakai c sebagai y puncak.']) + ['bloom' => 'C3'];
            },
            'op.nilai' => function () {
                $a = self::r(1, 3) * self::pick([1, -1]); $h = self::r(-5, 5); $k = self::r(-12, 12); $b = -2 * $a * $h; $c = $a * $h * $h + $k;

                return $this->sc('medium', 'Nilai '.($a > 0 ? 'minimum' : 'maksimum').' fungsi f(x) = '.self::poly($a, $b, $c).' adalah …', self::n($k), [self::n($h), self::n($c), self::n(-$k)],
                    'Nilai optimum = y puncak = '.self::n($k).'.', ['a '.($a > 0 ? '> 0 → minimum' : '< 0 → maksimum').'.', 'Hitung f(−b/2a).'], 'Nilai optimum adalah nilai y, bukan x.', ['Menjawab nilai x puncak.']) + ['bloom' => 'C3'];
            },
            'op.jenis' => function () {
                $a = self::r(-4, 4); if (! $a) { return null; } $b = self::r(-6, 6); $c = self::r(-6, 6);

                return $this->sc('easy', 'Fungsi f(x) = '.self::poly($a, $b, $c).' memiliki nilai …', $a > 0 ? 'minimum' : 'maksimum', [$a > 0 ? 'maksimum' : 'minimum', 'maksimum dan minimum', 'tidak memiliki nilai optimum'],
                    'a '.($a > 0 ? 'positif → minimum' : 'negatif → maksimum').'.', ['Lihat tanda a.'], 'Parabola terbuka ke atas memiliki titik terendah.', ['Tertukar.']) + ['bloom' => 'C2'];
            },
            'op.tf' => function () {
                $a = self::r(1, 3); $h = self::r(-5, 5); $b = -2 * $a * $h; $c = self::r(-9, 9); $true = (bool) mt_rand(0, 1); $shown = $true ? $h : -$h; if (! $h) { return null; }

                return $this->tf('medium', 'Pernyataan: sumbu simetri y = '.self::poly($a, $b, $c).' adalah x = '.self::n($shown).'.', $true, $true ? 'Benar.' : 'Salah. x = −b/2a = '.self::n($h).'.',
                    ['x = −b/2a.'], 'Perhatikan tanda.', ['Lupa tanda negatif.']) + ['bloom' => 'C5'];
            },
            'op.fakta' => fn () => $this->factTf([
                ['Titik puncak parabola terletak pada sumbu simetrinya.', true, 'Sumbu simetri melalui titik puncak.', 'C1'],
                ['Fungsi y = 3x² − 6x + 1 memiliki nilai maksimum.', false, 'a = 3 > 0 sehingga memiliki nilai minimum.', 'C2'],
                ['Nilai optimum fungsi kuadrat dapat dihitung dengan −D/(4a).', true, 'yₚ = −(b² − 4ac)/(4a).', 'C1'],
                ['Dua titik pada parabola yang memiliki nilai y sama letaknya simetris terhadap sumbu simetri.', true, 'Itulah sifat simetri parabola.', 'C4'],
            ], 'Sumbu simetri dan puncak saling berkaitan.', ['Tertukar maksimum/minimum.']),
        ];
    }

    private function fTentukanFungsi(): array
    {
        return [
            'tf9.dari_akar' => function () {
                $p = self::r(-6, 6); $q = self::r(-6, 6); if ($p >= $q || $p * $q === 0 || $p + $q === 0) { return null; }

                return $this->sc('medium', 'Fungsi kuadrat y = x² + bx + c yang memotong sumbu-x di '.self::pt($p, 0).' dan '.self::pt($q, 0).' adalah …', 'y = '.self::poly(1, -($p + $q), $p * $q),
                    ['y = '.self::poly(1, $p + $q, $p * $q), 'y = '.self::poly(1, -($p + $q), -$p * $q), 'y = '.self::poly(1, $p * $q, -($p + $q))],
                    'y = '.self::xm($p).self::xm($q).' = '.self::poly(1, -($p + $q), $p * $q).'.', ['Gunakan y = a(x − x₁)(x − x₂) dengan a = 1.', 'Jabarkan.'], 'Bentuk faktor memudahkan bila titik potong sumbu-x diketahui.', ['Tanda faktor terbalik.']) + ['bloom' => 'C3'];
            },
            'tf9.cari_a' => function () {
                $p = self::r(-4, 4); $q = self::r(-4, 4); $a = self::r(-3, 3); $x = self::r(-3, 5); if ($p >= $q || ! $a || $x === $p || $x === $q) { return null; }
                $y = $a * ($x - $p) * ($x - $q);

                return $this->sc('hard', 'Parabola memotong sumbu-x di x = '.self::n($p).' dan x = '.self::n($q).' serta melalui '.self::pt($x, $y).'. Nilai a pada y = a(x − x₁)(x − x₂) adalah …', self::n($a), [self::n(-$a), self::n($y), self::n($a + 1)],
                    self::n($y).' = a('.self::n($x - $p).')('.self::n($x - $q).'), jadi a = '.self::n($a).'.', ['Substitusi titik yang diketahui.', 'Bagi untuk memperoleh a.'], 'Satu titik tambahan diperlukan untuk menentukan a.', ['Salah tanda saat substitusi.']) + ['bloom' => 'C4'];
            },
            'tf9.dari_puncak' => function () {
                $h = self::r(-4, 4); $k = self::r(-6, 6); $a = self::pick([1, -1, 2]);

                return $this->sc('medium', 'Fungsi kuadrat dengan puncak '.self::pt($h, $k).' dan a = '.self::n($a).' adalah …', 'y = '.self::poly($a, -2 * $a * $h, $a * $h * $h + $k),
                    ['y = '.self::poly($a, 2 * $a * $h, $a * $h * $h + $k), 'y = '.self::poly($a, -2 * $a * $h, $k), 'y = '.self::poly($a, -2 * $a * $k, $a * $k * $k + $h)],
                    'y = a(x − h)² + k = '.self::n($a).self::xm($h).'² + '.self::n($k).'.', ['Gunakan bentuk puncak.', 'Jabarkan.'], 'Bentuk puncak: y = a(x − h)² + k.', ['Tanda h terbalik.']) + ['bloom' => 'C3'];
            },
            'tf9.rancang' => function () {
                $p = self::r(1, 6); $q = self::r(-6, -1);

                return $this->sc('hard', 'Kamu diminta merancang parabola yang terbuka ke bawah dan memotong sumbu-x di x = '.self::n($q).' dan x = '.$p.'. Fungsi yang memenuhi adalah …', 'y = '.self::poly(-1, $p + $q, -$p * $q),
                    ['y = '.self::poly(1, -($p + $q), $p * $q), 'y = '.self::poly(-1, -($p + $q), $p * $q), 'y = '.self::poly(-1, $p + $q, $p * $q)],
                    'y = −'.self::xm($q).self::xm($p).' = '.self::poly(-1, $p + $q, -$p * $q).'.', ['Terbuka ke bawah: pilih a negatif (a = −1).', 'Gunakan bentuk faktor lalu jabarkan.'], 'Rancangan fungsi diperiksa dengan semua syarat.', ['Lupa a negatif.']) + ['bloom' => 'C6'];
            },
            'tf9.tf' => function () {
                $p = self::r(1, 5); $q = self::r(1, 5); $true = (bool) mt_rand(0, 1);

                return $this->tf('medium', 'Pernyataan: fungsi y = (x − '.$p.')(x + '.$q.') memotong sumbu-x di x = '.($true ? $p : -$p).' dan x = '.($true ? -$q : $q).'.', $true,
                    $true ? 'Benar.' : 'Salah. Titik potongnya x = '.$p.' dan x = −'.$q.'.', ['Setiap faktor = 0.'], 'x − p = 0 → x = p.', ['Tanda terbalik.']) + ['bloom' => 'C5'];
            },
            'tf9.fakta' => fn () => $this->factTf([
                ['Tiga titik berbeda yang tidak segaris cukup untuk menentukan satu fungsi kuadrat.', true, 'Tiga persamaan untuk tiga koefisien a, b, c.', 'C2'],
                ['Jika puncak diketahui, bentuk y = a(x − h)² + k dapat dipakai.', true, 'Bentuk puncak.', 'C1'],
                ['Fungsi y = 2(x − 1)(x − 3) memiliki sumbu simetri x = 2.', true, 'Sumbu simetri di tengah kedua akar: (1 + 3)/2.', 'C4'],
                ['Dua titik potong sumbu-x saja sudah menentukan fungsi kuadrat secara tunggal.', false, 'Nilai a masih bebas; perlu satu titik lagi.', 'C4'],
            ], 'Pilih bentuk fungsi sesuai informasi yang diketahui.', ['Menganggap a selalu 1.']),
        ];
    }

    private function fAplikasi(): array
    {
        return [
            'ap.pagar' => function () {
                $k = self::r(5, 30) * 4;

                return $this->sc('medium', "Kawat sepanjang $k m dipakai untuk memagari kebun persegi panjang. Luas maksimum kebun adalah …", self::n(($k / 4) ** 2).' m²', [self::n(($k / 2) ** 2).' m²', self::n($k * $k / 8).' m²', self::n(($k / 4) ** 2 - $k).' m²'],
                    'p + l = '.($k / 2).'; L = p('.($k / 2).' − p) maksimum saat p = '.($k / 4).', L = '.self::n(($k / 4) ** 2).' m².', ['Nyatakan luas sebagai fungsi kuadrat p.', 'Cari puncaknya: p = −b/2a.'], 'Untuk keliling tetap, persegi memberi luas terbesar.', ['Memakai keliling sebagai panjang sisi.']) + ['bloom' => 'C4'];
            },
            'ap.pagar_tiga' => function () {
                $k = self::r(5, 25) * 4;

                return $this->sc('hard', "Pagar sepanjang $k m membatasi tiga sisi kebun persegi panjang; sisi keempat adalah tembok. Luas maksimum kebun adalah …", self::n($k * $k / 8).' m²', [self::n(($k / 4) ** 2).' m²', self::n(($k / 3) ** 2).' m²', self::n($k * $k / 4).' m²'],
                    'Jika lebar x, panjang '.$k.' − 2x; L = x('.$k.' − 2x) maksimum saat x = '.($k / 4).', L = '.self::n($k * $k / 8).' m².', ['Tulis L(x) = '.$k.'x − 2x².', 'x puncak = '.$k.'/4.', 'Hitung L.'], 'Modelkan dulu sebelum menghitung.', ['Memakai empat sisi pagar.']) + ['bloom' => 'C4'];
            },
            'ap.proyektil' => function () {
                $v = self::r(2, 8) * 10;

                return $this->sc('medium', "Tinggi bola h(t) = {$v}t − 5t² (meter, t dalam detik). Tinggi maksimum bola adalah …", self::n($v * $v / 20).' m', [self::n($v * $v / 10).' m', self::n($v / 10).' m', self::n($v * 5).' m'],
                    't puncak = '.$v.'/10 = '.self::n($v / 10).' detik; h = '.self::n($v * $v / 20).' m.', ['t = −b/2a.', 'Substitusi ke h(t).'], 'Waktu dan tinggi puncak adalah dua hal berbeda.', ['Menjawab waktu sebagai tinggi.']) + ['bloom' => 'C3'];
            },
            'ap.waktu_jatuh' => function () {
                $v = self::r(2, 8) * 10;

                return $this->sc('medium', "Bola dilempar dengan h(t) = {$v}t − 5t². Bola kembali ke tanah setelah … detik.", self::n($v / 5), [self::n($v / 10), self::n($v / 5 + 1), self::n($v)],
                    'h = 0 → t(' . $v . ' − 5t) = 0 → t = '.self::n($v / 5).'.', ['Selesaikan h(t) = 0.', 'Ambil t > 0.'], 'Waktu ke tanah = 2 × waktu ke puncak.', ['Menjawab waktu puncak.']) + ['bloom' => 'C3'];
            },
            'ap.bilangan' => function () {
                $s = self::r(5, 30) * 2;

                return $this->sc('easy', "Dua bilangan berjumlah $s. Hasil kali terbesar kedua bilangan itu adalah …", self::n(($s / 2) ** 2), [self::n($s * $s / 2), self::n(($s / 2) ** 2 - 1), self::n($s * 2)],
                    'Hasil kali x('.$s.' − x) maksimum saat x = '.($s / 2).'.', ['Buat fungsi P(x) = x('.$s.' − x).', 'Puncak di x = '.($s / 2).'.'], 'Kedua bilangan sama memberi hasil kali terbesar.', ['Memilih bilangan tidak seimbang.']) + ['bloom' => 'C3'];
            },
            'ap.pendapatan' => function () {
                $p0 = self::r(10, 30); $q0 = self::r(50, 100); $d = self::pick([1, 2, 5]);
                $best = intdiv($q0 - $d * $p0, 2 * $d);
                if ($best <= 0) { return null; }

                return $this->sc('hard', "Sebuah toko menjual $q0 kaos per minggu seharga Rp{$p0}.000. Setiap kenaikan harga Rp1.000, penjualan turun $d kaos. Kenaikan harga yang memberi pendapatan maksimum adalah …", 'Rp'.self::n($best * 1000), ['Rp'.self::n(($best + 2) * 1000), 'Rp'.self::n($p0 * 1000), 'Rp'.self::n(max(1000, ($best - 3) * 1000))],
                    'R(x) = ('.$p0.' + x)('.$q0.' − '.$d.'x) maksimum saat x = '.$best.' (dibulatkan ke bawah bila perlu).', ['Bentuk fungsi pendapatan.', 'Cari x puncak = ('.$q0.' − '.$d * $p0.')/(2·'.$d.').'], 'Modelkan masalah ekonomi dengan fungsi kuadrat.', ['Tidak memperhitungkan penurunan penjualan.']) + ['bloom' => 'C6'];
            },
            'ap.tf' => fn () => $this->factTf([
                ['Untuk keliling tetap, luas persegi panjang maksimum terjadi saat panjang sama dengan lebar.', true, 'Persegi memberi luas terbesar.', 'C4'],
                ['Pada h(t) = 20t − 5t², bola mencapai puncak pada t = 4 detik.', false, 't = 20/10 = 2 detik; t = 4 adalah saat kembali ke tanah.', 'C5'],
                ['Masalah nilai maksimum/minimum dapat diselesaikan dengan menentukan titik puncak fungsi kuadrat.', true, 'Nilai optimum = y puncak.', 'C2'],
            ], 'Selalu tuliskan model fungsinya terlebih dahulu.', ['Tidak membaca satuan.']),
        ];
    }

    // ───────── Bab III ─────────
    private function fRefleksi(): array
    {
        return [
            'rf.sumbu' => function () {
                $x = self::r(-9, 9); $y = self::r(-9, 9); if (! $x || ! $y || $x === $y || $x === -$y) { return null; }
                [$name, $res] = self::pick([['sumbu-x', [$x, -$y]], ['sumbu-y', [-$x, $y]], ['titik asal O(0, 0)', [-$x, -$y]], ['garis y = x', [$y, $x]], ['garis y = −x', [-$y, -$x]]]);
                $all = [[$x, -$y], [-$x, $y], [-$x, -$y], [$y, $x], [-$y, -$x]];
                $wrong = array_values(array_filter($all, fn ($p) => $p !== $res));
                [$c, $w] = $this->ptOpts($res, array_slice($wrong, 0, 3));

                return $this->sc('easy', 'Bayangan titik A'.self::pt($x, $y)." oleh pencerminan terhadap $name adalah …", $c, $w,
                    "Hasilnya A'$c.", ['Sumbu-x: (x, −y); sumbu-y: (−x, y); O: (−x, −y); y = x: (y, x); y = −x: (−y, −x).'], 'Gambarkan titik pada bidang koordinat untuk memeriksa.', ['Tertukar aturan sumbu-x dan sumbu-y.']) + ['bloom' => 'C3'];
            },
            'rf.garis_sejajar' => function () {
                $x = self::r(-6, 6); $y = self::r(-6, 6); $h = self::r(-5, 5); $vert = (bool) mt_rand(0, 1); if (! $h) { return null; }
                $res = $vert ? [2 * $h - $x, $y] : [$x, 2 * $h - $y];
                [$c, $w] = $this->ptOpts($res, [$vert ? [$x + $h, $y] : [$x, $y + $h], $vert ? [-$x, $y] : [$x, -$y], $vert ? [2 * $h + $x, $y] : [$x, 2 * $h + $y]]);

                return $this->sc('medium', 'Bayangan titik B'.self::pt($x, $y).' oleh pencerminan terhadap garis '.($vert ? 'x' : 'y').' = '.self::n($h).' adalah …', $c, $w,
                    ($vert ? "x' = 2h − x" : "y' = 2k − y").' sehingga hasilnya '.$c.'.', [$vert ? 'Cermin x = h: (2h − x, y).' : 'Cermin y = k: (x, 2k − y).', 'Substitusikan nilainya.'], 'Jarak titik ke cermin sama dengan jarak bayangan ke cermin.', ['Menggunakan aturan sumbu koordinat.']) + ['bloom' => 'C3'];
            },
            'rf.cari_cermin' => function () {
                $x = self::r(-6, 6); $y = self::r(-6, 6); $h = self::r(-4, 4); $xb = 2 * $h - $x; if ($xb === $x) { return null; }

                return $this->sc('hard', 'Titik '.self::pt($x, $y).' dicerminkan sehingga bayangannya '.self::pt($xb, $y).'. Garis cerminnya adalah …', 'x = '.self::n($h), ['y = '.self::n($h), 'x = '.self::n($xb - $x), 'y = '.self::n($y)],
                    'Cermin berada di tengah: x = ('.self::n($x).' + '.self::n($xb).')/2 = '.self::n($h).'.', ['Hanya absis yang berubah, jadi cermin tegak (x = h).', 'h = rata-rata kedua absis.'], 'Cermin adalah sumbu tengah ruas garis penghubung titik dan bayangannya.', ['Memakai selisih, bukan rata-rata.']) + ['bloom' => 'C4'];
            },
            'rf.tf' => function () {
                $x = self::r(1, 9); $y = self::r(1, 9); if ($x === $y) { return null; } $true = (bool) mt_rand(0, 1);

                return $this->tf('medium', 'Pernyataan: pencerminan titik '.self::pt($x, $y).' terhadap sumbu-y menghasilkan '.($true ? self::pt(-$x, $y) : self::pt($x, -$y)).'.', $true,
                    $true ? 'Benar. (x, y) → (−x, y).' : 'Salah. Hasilnya '.self::pt(-$x, $y).'; '.self::pt($x, -$y).' adalah pencerminan terhadap sumbu-x.', ['Sumbu-y: absis berubah tanda.'], 'Ingat: cermin sumbu-y membalik kiri-kanan.', ['Tertukar sumbu.']) + ['bloom' => 'C5'];
            },
            'rf.fakta' => fn () => $this->factTf([
                ['Pencerminan mempertahankan bentuk dan ukuran bangun.', true, 'Refleksi adalah transformasi isometri.', 'C1'],
                ['Bayangan hasil pencerminan selalu berukuran dua kali bangun asli.', false, 'Ukuran bayangan sama dengan bangun asli.', 'C2'],
                ['Jarak titik ke cermin sama dengan jarak bayangannya ke cermin.', true, 'Sifat dasar pencerminan.', 'C1'],
                ['Pencerminan terhadap titik O sama dengan rotasi 180° terhadap O.', true, 'Keduanya memetakan (x, y) ke (−x, −y).', 'C4'],
            ], 'Refleksi tidak mengubah ukuran.', ['Mengira refleksi mengubah ukuran.']),
        ];
    }

    private function fTranslasi(): array
    {
        return [
            'tr.bayangan' => function () {
                $x = self::r(-9, 9); $y = self::r(-9, 9); $a = self::r(-7, 7); $b = self::r(-7, 7); if (! $a && ! $b) { return null; }
                [$c, $w] = $this->ptOpts([$x + $a, $y + $b], [[$x - $a, $y - $b], [$x + $b, $y + $a], [$x * $a ?: 1, $y * $b ?: 2]]);

                return $this->sc('easy', 'Bayangan titik P'.self::pt($x, $y).' oleh translasi ('.self::n($a).', '.self::n($b).') adalah …', $c, $w,
                    "(x + a, y + b) = $c.", ['Tambahkan komponen translasi ke koordinat.'], 'Translasi hanya menggeser.', ['Mengurangkan.']) + ['bloom' => 'C3'];
            },
            'tr.vektor' => function () {
                $x = self::r(-6, 6); $y = self::r(-6, 6); $a = self::r(-7, 7); $b = self::r(-7, 7); if (! $a || ! $b) { return null; }

                return $this->sc('medium', 'Titik '.self::pt($x, $y).' ditranslasikan menjadi '.self::pt($x + $a, $y + $b).'. Translasinya adalah …', '('.self::n($a).', '.self::n($b).')', ['('.self::n(-$a).', '.self::n(-$b).')', '('.self::n($b).', '.self::n($a).')', '('.self::n($x + $a).', '.self::n($y + $b).')'],
                    'a = x\' − x, b = y\' − y.', ['Hitung selisih absis dan ordinat.'], 'Selisih bayangan dan asal.', ['Mengurangkan terbalik.']) + ['bloom' => 'C4'];
            },
            'tr.asal' => function () {
                $x = self::r(-6, 6); $y = self::r(-6, 6); $a = self::r(-5, 5); $b = self::r(-5, 5); if (! $a || ! $b) { return null; }
                [$c, $w] = $this->ptOpts([$x, $y], [[$x + 2 * $a, $y + 2 * $b], [$x + $a, $y - $b], [$x - $a, $y + $b]]);

                return $this->sc('medium', 'Bayangan titik Q oleh translasi ('.self::n($a).', '.self::n($b).') adalah '.self::pt($x + $a, $y + $b).'. Koordinat Q adalah …', $c, $w,
                    'Q = bayangan − translasi = '.$c.'.', ['Kurangkan translasi dari bayangan.'], 'Kerjakan mundur.', ['Menambahkan lagi.']) + ['bloom' => 'C4'];
            },
            'tr.dua_kali' => function () {
                $x = self::r(-5, 5); $y = self::r(-5, 5); $a = self::r(-4, 4); $b = self::r(-4, 4); $c = self::r(-4, 4); $d = self::r(-4, 4);
                [$cc, $w] = $this->ptOpts([$x + $a + $c, $y + $b + $d], [[$x + $a - $c, $y + $b - $d], [$x + $a * $c, $y + $b * $d], [$x + $a, $y + $b]]);

                return $this->sc('hard', 'Titik '.self::pt($x, $y).' ditranslasikan ('.self::n($a).', '.self::n($b).') lalu ('.self::n($c).', '.self::n($d).'). Bayangan akhirnya adalah …', $cc, $w,
                    'Translasi berurutan = translasi ('.self::n($a + $c).', '.self::n($b + $d).').', ['Jumlahkan kedua translasi.', 'Tambahkan ke titik asal.'], 'Komposisi translasi adalah translasi.', ['Hanya memakai translasi kedua.']) + ['bloom' => 'C3'];
            },
            'tr.fakta' => fn () => $this->factTf([
                ['Translasi tidak mengubah ukuran maupun arah bangun.', true, 'Bangun hanya bergeser.', 'C1'],
                ['Translasi (3, −2) menggeser 3 satuan ke kanan dan 2 satuan ke bawah.', true, 'Komponen pertama mendatar, kedua tegak.', 'C2'],
                ['Translasi (−4, 0) menggeser titik ke atas.', false, 'Menggeser 4 satuan ke kiri.', 'C2'],
                ['Translasi dapat mengubah bangun persegi menjadi persegi panjang.', false, 'Bentuk dan ukuran tetap.', 'C2'],
            ], 'Translasi = geser tanpa memutar.', ['Tertukar arah.']),
        ];
    }

    private function fRotasi(): array
    {
        return [
            'ro.dasar' => function () {
                $x = self::r(-8, 8); $y = self::r(-8, 8); if (! $x || ! $y || abs($x) === abs($y)) { return null; }
                [$deg, $res] = self::pick([['90° berlawanan arah jarum jam', [-$y, $x]], ['180°', [-$x, -$y]], ['90° searah jarum jam', [$y, -$x]], ['270° berlawanan arah jarum jam', [$y, -$x]]]);
                $all = [[-$y, $x], [-$x, -$y], [$y, -$x], [$y, $x], [-$y, -$x]];
                [$c, $w] = $this->ptOpts($res, array_slice(array_values(array_filter($all, fn ($p) => $p !== $res)), 0, 3));

                return $this->sc('medium', 'Bayangan titik A'.self::pt($x, $y)." oleh rotasi $deg dengan pusat O(0, 0) adalah …", $c, $w,
                    "Hasilnya $c.", ['90° berlawanan: (x, y) → (−y, x).', '180°: (−x, −y).', '90° searah = 270° berlawanan: (y, −x).'], 'Arah positif rotasi adalah berlawanan arah jarum jam.', ['Tertukar arah putaran.']) + ['bloom' => 'C3'];
            },
            'ro.tf' => function () {
                $x = self::r(1, 9); $y = self::r(1, 9); if ($x === $y) { return null; } $true = (bool) mt_rand(0, 1);

                return $this->tf('medium', 'Pernyataan: rotasi 90° berlawanan arah jarum jam terhadap O memetakan '.self::pt($x, $y).' ke '.($true ? self::pt(-$y, $x) : self::pt($y, -$x)).'.', $true,
                    $true ? 'Benar.' : 'Salah. Hasilnya '.self::pt(-$y, $x).'.', ['(x, y) → (−y, x).'], 'Uji dengan titik (1, 0) → (0, 1).', ['Tertukar arah.']) + ['bloom' => 'C5'];
            },
            'ro.kuadran' => function () {
                $x = self::r(1, 9); $y = self::r(1, 9); $sx = self::pick([1, -1]); $sy = self::pick([1, -1]); $px = $x * $sx; $py = $y * $sy;
                $q = fn ($a, $b) => $a > 0 ? ($b > 0 ? 'I' : 'IV') : ($b > 0 ? 'II' : 'III');
                $ans = 'kuadran '.$q(-$py, $px);

                return $this->sc('medium', 'Titik '.self::pt($px, $py).' dirotasi 90° berlawanan arah jarum jam terhadap O. Bayangannya terletak di …', $ans, array_values(array_diff(['kuadran I', 'kuadran II', 'kuadran III', 'kuadran IV'], [$ans])),
                    'Bayangan '.self::pt(-$py, $px).' terletak di '.$ans.'.', ['Hitung bayangan.', 'Tentukan kuadran dari tanda koordinat.'], 'Rotasi 90° memindahkan titik ke kuadran berikutnya.', ['Salah arah.']) + ['bloom' => 'C4'];
            },
            'ro.sudut' => function () {
                $x = self::r(1, 8); $y = self::r(1, 8); if ($x === $y) { return null; }
                [$res, $ans] = self::pick([[[-$x, -$y], '180°'], [[-$y, $x], '90° berlawanan arah jarum jam'], [[$y, -$x], '90° searah jarum jam']]);

                return $this->sc('hard', 'Titik '.self::pt($x, $y).' dirotasi terhadap O sehingga bayangannya '.self::pt(...$res).'. Sudut rotasinya adalah …', $ans, array_values(array_diff(['180°', '90° berlawanan arah jarum jam', '90° searah jarum jam', '45° berlawanan arah jarum jam'], [$ans])),
                    "Pola koordinat sesuai rotasi $ans.", ['Cocokkan pola: (−y, x), (−x, −y), atau (y, −x).'], 'Hafalkan pola rotasi kelipatan 90°.', ['Tertukar arah.']) + ['bloom' => 'C4'];
            },
            'ro.fakta' => fn () => $this->factTf([
                ['Rotasi mempertahankan bentuk dan ukuran bangun.', true, 'Rotasi adalah isometri.', 'C1'],
                ['Rotasi 360° mengembalikan titik ke posisi semula.', true, 'Satu putaran penuh.', 'C1'],
                ['Rotasi 90° searah jarum jam sama dengan rotasi 270° berlawanan arah jarum jam.', true, 'Keduanya (x, y) → (y, −x).', 'C4'],
                ['Rotasi 180° terhadap O memetakan (2, 3) ke (3, 2).', false, 'Hasilnya (−2, −3).', 'C2'],
            ], 'Tentukan pusat, sudut, dan arah rotasi.', ['Melupakan arah.']),
        ];
    }

    private function fDilatasi(): array
    {
        return [
            'di.titik' => function () {
                $x = self::r(-6, 6); $y = self::r(-6, 6); $k = self::pick([-3, -2, 2, 3, 4]); if (! $x || ! $y) { return null; }
                [$c, $w] = $this->ptOpts([$k * $x, $k * $y], [[$x + $k, $y + $k], [-$k * $x, -$k * $y], [$k * $x, $y]]);

                return $this->sc('easy', 'Bayangan titik '.self::pt($x, $y).' oleh dilatasi pusat O dengan faktor skala '.self::n($k).' adalah …', $c, $w,
                    "(kx, ky) = $c.", ['Kalikan setiap koordinat dengan k.'], 'Dilatasi pusat O: kalikan koordinat dengan k.', ['Menambahkan k.']) + ['bloom' => 'C3'];
            },
            'di.luas' => function () {
                $L = self::r(3, 20); $k = self::pick([2, 3, 4, -2, -3]);

                return $this->sc('medium', "Segitiga dengan luas $L cm² didilatasi dengan faktor skala ".self::n($k).'. Luas bayangannya adalah …', self::n($L * $k * $k).' cm²', [self::n($L * abs($k)).' cm²', self::n($L * $k).' cm²', self::n($L + $k * $k).' cm²'],
                    'Luas dikali k² = '.($k * $k).'.', ['Panjang dikali |k|.', 'Luas dikali k².'], 'Luas selalu positif walau k negatif.', ['Hanya mengalikan k.']) + ['bloom' => 'C4'];
            },
            'di.faktor' => function () {
                $x = self::r(1, 6); $y = self::r(1, 6); $k = self::pick([-3, -2, 2, 3, 5]);

                return $this->sc('medium', 'Titik '.self::pt($x, $y).' didilatasi dengan pusat O menjadi '.self::pt($k * $x, $k * $y).'. Faktor skalanya adalah …', self::n($k), [self::n(-$k), self::n($k * $x), self::n($k + 1)],
                    'k = x\'/x = '.self::n($k * $x).'/'.$x.' = '.self::n($k).'.', ['Bagi koordinat bayangan dengan koordinat asal.'], 'Faktor sama untuk absis dan ordinat.', ['Mengurangkan.']) + ['bloom' => 'C4'];
            },
            'di.jenis' => function () {
                $k = self::pick(['3', '1/2', '−2', '−1/3', '1', '2/5', '4']);
                $val = ['3' => 3.0, '1/2' => 0.5, '−2' => -2.0, '−1/3' => -1 / 3, '1' => 1.0, '2/5' => 0.4, '4' => 4.0][$k];
                $abs = abs($val); $ans = $abs > 1 ? 'diperbesar' : ($abs < 1 ? 'diperkecil' : 'berukuran sama');
                $ans .= $val < 0 ? ' dan terletak berlawanan arah dari pusat' : ' dan terletak searah dari pusat';
                $opts = ['diperbesar dan terletak searah dari pusat', 'diperbesar dan terletak berlawanan arah dari pusat', 'diperkecil dan terletak searah dari pusat', 'diperkecil dan terletak berlawanan arah dari pusat', 'berukuran sama dan terletak searah dari pusat', 'berukuran sama dan terletak berlawanan arah dari pusat'];

                return $this->sc('easy', "Dilatasi dengan faktor skala $k menghasilkan bayangan yang …", $ans, array_slice(array_values(array_diff($opts, [$ans])), 0, 3),
                    "|k| ".($abs > 1 ? '> 1' : ($abs < 1 ? '< 1' : '= 1')).', k '.($val < 0 ? 'negatif' : 'positif').'.', ['|k| menentukan ukuran.', 'Tanda k menentukan arah.'], 'Pisahkan peran besar dan tanda k.', ['Menganggap k negatif selalu memperkecil.']) + ['bloom' => 'C2'];
            },
            'di.tf' => fn () => $this->factTf([
                ['Dilatasi dengan faktor skala 2 membuat panjang sisi menjadi 2 kali dan luas menjadi 4 kali.', true, 'Panjang × k, luas × k².', 'C4'],
                ['Dilatasi selalu menghasilkan bangun yang kongruen.', false, 'Dilatasi menghasilkan bangun sebangun; kongruen hanya jika |k| = 1.', 'C4'],
                ['Faktor skala negatif membuat bayangan berada di sisi berlawanan dari pusat.', true, 'Tanda negatif membalik arah.', 'C2'],
                ['Dilatasi dengan faktor 1/2 memperbesar bangun.', false, 'Faktor kurang dari 1 memperkecil.', 'C2'],
            ], 'Dilatasi mengubah ukuran, bukan bentuk.', ['Mengira dilatasi mengubah bentuk.']),
        ];
    }

    // ───────── Bab IV ─────────
    private function fKongruenDatar(): array
    {
        return [
            'kd.sisi' => function () {
                $s = [self::r(3, 15), self::r(3, 15), self::r(3, 15), self::r(3, 15)]; $i = self::r(0, 3); $names = ['AB', 'BC', 'CD', 'DA']; $names2 = ['PQ', 'QR', 'RS', 'SP'];

                return $this->sc('easy', 'Segi empat ABCD kongruen dengan PQRS (A↔P, B↔Q, C↔R, D↔S). Jika AB = '.$s[0].' cm, BC = '.$s[1].' cm, CD = '.$s[2].' cm, DA = '.$s[3].' cm, panjang '.$names2[$i].' adalah …', $s[$i].' cm',
                    array_map(fn ($v) => $v.' cm', array_values(array_unique(array_diff([$s[($i + 1) % 4], $s[($i + 2) % 4], $s[($i + 3) % 4], $s[$i] + 1, $s[$i] + 2], [$s[$i]])))),
                    $names2[$i].' bersesuaian dengan '.$names[$i].' = '.$s[$i].' cm.', ['Pasangkan titik sesuai urutan nama.', 'Sisi bersesuaian sama panjang.'], 'Urutan huruf menunjukkan pasangan titik.', ['Mengambil sisi yang tidak bersesuaian.']) + ['bloom' => 'C3'];
            },
            'kd.sudut' => function () {
                $a = self::r(60, 120); $b = self::r(50, 120); $c = self::r(50, 110); $d = 360 - $a - $b - $c; if ($d < 30 || $d > 170) { return null; }

                return $this->sc('medium', "Segi empat KLMN kongruen dengan WXYZ. Jika ∠K = {$a}°, ∠L = {$b}°, dan ∠M = {$c}°, besar ∠Z adalah …", "{$d}°", [($c)."°", ($a)."°", (360 - $a - $b)."°"],
                    "∠Z = ∠N = 360° − {$a}° − {$b}° − {$c}° = {$d}°.", ['Jumlah sudut segi empat 360°.', '∠N = 360° − (∠K + ∠L + ∠M).', '∠Z bersesuaian dengan ∠N.'], 'Gabungkan sifat kongruen dan jumlah sudut.', ['Mengambil sudut yang tidak bersesuaian.']) + ['bloom' => 'C4'];
            },
            'kd.syarat' => fn () => $this->sc('easy', 'Dua bangun datar dikatakan kongruen jika …', 'sisi-sisi bersesuaian sama panjang dan sudut-sudut bersesuaian sama besar', ['sudut-sudut bersesuaian sama besar saja', 'kelilingnya sama', 'luasnya sama'],
                'Dua syarat harus dipenuhi sekaligus.', ['Bentuk sama dan ukuran sama.'], 'Kongruen = bentuk dan ukuran sama.', ['Mengira luas sama cukup.']) + ['bloom' => 'C1'],
            'kd.benda' => function () {
                [$a, $ok, $why] = self::pick([['dua ubin lantai berukuran 30 cm × 30 cm', true, 'Bentuk dan ukuran sama.'], ['foto ukuran 3R dan 4R', false, 'Bentuk mirip tetapi ukuran berbeda (sebangun).'], ['dua daun pintu kembar dalam satu lemari', true, 'Bentuk dan ukuran sama.'], ['peta pulau dan pulau sebenarnya', false, 'Ukuran berbeda (skala).'], ['dua kartu remi', true, 'Ukurannya identik.'], ['persegi bersisi 4 cm dan persegi bersisi 5 cm', false, 'Ukurannya berbeda.']]);

                return $this->tf('easy', "Pernyataan: $a merupakan contoh bangun yang kongruen.", $ok, ($ok ? 'Benar. ' : 'Salah. ').$why, [$why], 'Kongruen memerlukan ukuran yang sama persis.', ['Menyamakan kongruen dengan sebangun.']) + ['bloom' => 'C2'];
            },
            'kd.keliling' => function () {
                $s = [self::r(4, 12), self::r(4, 12), self::r(4, 12)]; $p = array_sum($s);

                return $this->sc('medium', "Segitiga ABC kongruen dengan segitiga DEF. Sisi-sisi ABC adalah {$s[0]} cm, {$s[1]} cm, dan {$s[2]} cm. Keliling segitiga DEF adalah …", "$p cm", [($p + $s[0])." cm", ($s[0] * $s[1])." cm", (2 * $p)." cm"],
                    'Bangun kongruen memiliki keliling sama.', ['Sisi-sisi DEF sama dengan ABC.', 'Keliling = jumlah sisi.'], 'Kongruen → keliling dan luas sama.', ['Mengalikan sisi.']) + ['bloom' => 'C3'];
            },
        ];
    }

    private function fKongruenSegitiga(): array
    {
        return [
            'ks.kriteria' => function () {
                [$desc, $ans] = self::pick([['AB = PQ, BC = QR, dan CA = RP', 'sisi-sisi-sisi (s.s.s)'], ['AB = PQ, ∠B = ∠Q, dan BC = QR', 'sisi-sudut-sisi (s.sd.s)'], ['∠A = ∠P, AB = PQ, dan ∠B = ∠Q', 'sudut-sisi-sudut (sd.s.sd)'], ['∠A = ∠P, ∠B = ∠Q, dan BC = QR', 'sudut-sudut-sisi (sd.sd.s)']]);

                return $this->sc('easy', "Segitiga ABC dan PQR memenuhi $desc. Keduanya kongruen berdasarkan syarat …", $ans, array_values(array_diff(['sisi-sisi-sisi (s.s.s)', 'sisi-sudut-sisi (s.sd.s)', 'sudut-sisi-sudut (sd.s.sd)', 'sudut-sudut-sisi (sd.sd.s)', 'sudut-sudut-sudut (sd.sd.sd)'], [$ans])),
                    "Unsur yang diketahui sesuai $ans.", ['Urutkan unsur yang diketahui.', 'Cocokkan dengan syarat kongruensi.'], 'Sudut-sudut-sudut saja tidak menjamin kongruen.', ['Memilih sd.sd.sd.']) + ['bloom' => 'C2'];
            },
            'ks.sudut' => function () {
                $a = self::r(30, 90); $b = self::r(30, 100); $c = 180 - $a - $b; if ($c < 20) { return null; }

                return $this->sc('medium', "△ABC ≅ △DEF. Jika ∠A = {$a}° dan ∠B = {$b}°, besar ∠F adalah …", "{$c}°", ["{$a}°", "{$b}°", (180 - $a)."°"],
                    "∠F = ∠C = 180° − {$a}° − {$b}° = {$c}°.", ['Jumlah sudut segitiga 180°.', '∠F bersesuaian dengan ∠C.'], 'Gunakan urutan huruf untuk pasangan.', ['Salah pasangan sudut.']) + ['bloom' => 'C3'];
            },
            'ks.sisi' => function () {
                $x = self::r(2, 9); $k = self::r(2, 5); $c = self::r(1, 9);

                return $this->sc('medium', "△KLM ≅ △XYZ dengan KL = ".($k * $x + $c)." cm dan XY = ($k".'p + '.$c.') cm. Nilai p adalah …', (string) $x, [(string) ($x + 1), (string) ($k * $x), (string) ($x * $c)],
                    "$k".'p + '.$c.' = '.($k * $x + $c).' → p = '.$x.'.', ['KL bersesuaian dengan XY sehingga sama panjang.', 'Selesaikan persamaan linear.'], 'Bentuk persamaan dari sisi yang bersesuaian.', ['Salah pasangan sisi.']) + ['bloom' => 'C3'];
            },
            'ks.tf' => fn () => $this->factTf([
                ['Dua segitiga yang ketiga sudutnya sama besar pasti kongruen.', false, 'Sd.sd.sd hanya menjamin sebangun, belum tentu sama ukuran.', 'C4'],
                ['Syarat s.s.s cukup untuk menunjukkan dua segitiga kongruen.', true, 'Tiga sisi bersesuaian sama panjang.', 'C1'],
                ['Pada syarat s.sd.s, sudut yang diketahui harus diapit oleh kedua sisi.', true, 'Sudut harus berada di antara dua sisi tersebut.', 'C2'],
                ['Diagonal sebuah persegi panjang membaginya menjadi dua segitiga kongruen.', true, 'Kedua segitiga memenuhi s.s.s.', 'C4'],
                ['Sisi-sisi-sudut (s.s.sd) dengan sudut tidak diapit selalu menjamin kongruensi.', false, 'Kasus ini dapat menghasilkan dua segitiga berbeda.', 'C5'],
            ], 'Periksa letak sudut terhadap sisi.', ['Menganggap sd.sd.sd cukup.']),
            'ks.pembuktian' => fn () => $this->sc('hard', 'Pada jajargenjang ABCD dengan diagonal AC, untuk membuktikan △ABC ≅ △CDA cara paling tepat adalah …', 'AB = CD, BC = DA, dan AC = CA sehingga s.s.s', ['∠A = ∠C sehingga sd.sd.sd', 'luas kedua segitiga sama', 'AC adalah sumbu simetri jajargenjang'],
                'Sisi berhadapan jajargenjang sama panjang, AC sisi bersama.', ['Sisi berhadapan sama panjang.', 'AC milik kedua segitiga.', 'Terpenuhi s.s.s.'], 'Cari sisi bersama dalam pembuktian.', ['Memakai sd.sd.sd.']) + ['bloom' => 'C5'],
        ];
    }

    private function fSebangunDatar(): array
    {
        return [
            'sd.sisi' => function () {
                $a = self::r(2, 9); $b = self::r(2, 9); $k = self::r(2, 4); if ($a === $b) { return null; }

                return $this->sc('medium', "Persegi panjang ABCD ($a cm × $b cm) sebangun dengan persegi panjang PQRS yang panjang sisi bersesuaiannya ".($a * $k).' cm. Panjang sisi lainnya adalah …', ($b * $k).' cm', [($b + $a * $k - $a).' cm', ($b * $a).' cm', ($b * $k + $k).' cm'],
                    "Faktor skala $k, sehingga $b × $k = ".($b * $k).' cm.', ['Hitung faktor skala dari sisi bersesuaian.', 'Kalikan sisi lain.'], 'Sebangun = perbandingan sisi bersesuaian sama.', ['Menambah selisih.']) + ['bloom' => 'C3'];
            },
            'sd.foto' => function () {
                $w = self::pick([2, 3, 4]); $h = self::pick([3, 4, 6]); $k = self::r(3, 8); $m = self::r(1, 4); if ($w >= $h) { return null; }

                return $this->sc('hard', "Foto berukuran {$w} cm × {$h} cm ditempel pada karton dengan sisa ".$m." cm di kiri, kanan, dan atas. Agar karton sebangun dengan foto, sisa di bawah foto adalah … (lebar karton = ".($w + 2 * $m).' cm)', self::n(($w + 2 * $m) * $h / $w - $h - $m).' cm', [$m.' cm', self::n(2 * $m).' cm', self::n(($w + 2 * $m) * $h / $w).' cm'],
                    'Tinggi karton = '.self::n(($w + 2 * $m) * $h / $w).' cm, dikurangi tinggi foto dan sisa atas.', ['Perbandingan lebar : tinggi karton = foto.', 'Tinggi karton = lebar × '.$h.'/'.$w.'.', 'Sisa bawah = tinggi karton − '.$h.' − '.$m.'.'], 'Sisa yang sama di semua sisi tidak menjamin sebangun.', ['Menganggap sisa bawah sama dengan sisa lain.']) + ['bloom' => 'C4'];
            },
            'sd.skala' => function () {
                $a = self::r(2, 9); $k = self::r(2, 6);

                return $this->sc('easy', "Dua persegi panjang sebangun. Sisi bersesuaian berukuran $a cm dan ".($a * $k).' cm. Faktor skala bangun kecil ke bangun besar adalah …', (string) $k, [(string) ($a * $k - $a), '1/'.$k, (string) ($a * $k)],
                    ($a * $k)." : $a = $k.", ['Bagi sisi bangun besar dengan sisi bangun kecil.'], 'Faktor skala adalah hasil bagi, bukan selisih.', ['Menghitung selisih.']) + ['bloom' => 'C3'];
            },
            'sd.tf' => fn () => $this->factTf([
                ['Semua persegi pasti sebangun.', true, 'Sudut semuanya 90° dan perbandingan sisi selalu sama.', 'C4'],
                ['Semua persegi panjang pasti sebangun.', false, 'Perbandingan panjang dan lebar bisa berbeda.', 'C4'],
                ['Dua bangun kongruen pasti sebangun.', true, 'Faktor skalanya 1.', 'C4'],
                ['Semua belah ketupat pasti sebangun.', false, 'Sudut-sudutnya dapat berbeda.', 'C5'],
                ['Dua bangun sebangun jika sudut bersesuaian sama besar dan perbandingan sisi bersesuaian sama.', true, 'Dua syarat kesebangunan.', 'C1'],
            ], 'Periksa sudut dan perbandingan sisi.', ['Hanya memeriksa salah satu syarat.']),
            'sd.luas' => function () {
                $L = self::r(4, 30); $k = self::r(2, 4);

                return $this->sc('medium', "Dua bangun sebangun dengan perbandingan sisi 1 : $k. Jika luas bangun kecil $L cm², luas bangun besar adalah …", self::n($L * $k * $k).' cm²', [self::n($L * $k).' cm²', self::n($L + $k).' cm²', self::n($L * $k * $k * $k).' cm²'],
                    'Perbandingan luas = k² = '.($k * $k).'.', ['Perbandingan luas = kuadrat perbandingan sisi.'], 'Panjang k, luas k², volume k³.', ['Memakai perbandingan sisi untuk luas.']) + ['bloom' => 'C4'];
            },
        ];
    }

    private function fSebangunSegitiga(): array
    {
        $trip = [[3, 4, 5], [6, 8, 10], [5, 12, 13], [9, 12, 15], [8, 15, 17]];

        return [
            'ss.bayangan' => function () {
                $t = self::r(1, 3) * 1.5; $s = self::r(2, 4); $S = self::r(4, 12) * 2; $T = $t * $S / $s;

                return $this->sc('medium', 'Tongkat setinggi '.self::n($t)." m memiliki bayangan $s m. Pada saat yang sama, bayangan pohon $S m. Tinggi pohon adalah …", self::n($T).' m', [self::n($S * $s / $t).' m', self::n($S - $s + $t).' m', self::n($T * 2).' m'],
                    't/s = T/S → T = '.self::n($t)." × $S / $s = ".self::n($T).' m.', ['Sinar matahari membentuk segitiga sebangun.', 'Susun perbandingan tinggi : bayangan.'], 'Pasangkan tinggi dengan tinggi, bayangan dengan bayangan.', ['Menyusun perbandingan terbalik.']) + ['bloom' => 'C4'];
            },
            'ss.sejajar' => function () {
                $a = self::r(2, 6); $b = self::r(2, 6); $c = self::r(3, 9);

                return $this->sc('hard', "Pada △ABC, DE ∥ BC dengan D pada AB dan E pada AC. AD = $a cm, DB = $b cm, DE = $c cm. Panjang BC adalah …", self::n($c * ($a + $b) / $a).' cm', [self::n($c * $b / $a).' cm', self::n($c + $b).' cm', self::n($c * $a / ($a + $b)).' cm'],
                    'AD/AB = DE/BC → BC = '.$c.' × '.($a + $b).'/'.$a.' = '.self::n($c * ($a + $b) / $a).' cm.', ['△ADE ∼ △ABC.', 'AB = AD + DB = '.($a + $b).'.', 'Gunakan perbandingan.'], 'Gunakan AB (seluruh sisi), bukan DB.', ['Memakai DB sebagai pembanding.']) + ['bloom' => 'C4'];
            },
            'ss.siku' => function () use ($trip) {
                [$a, $b, $c] = self::pick($trip); $k = self::pick([1, 2]); $a *= $k; $b *= $k; $c *= $k;
                $ad = $a * $a / $c;

                return $this->sc('hard', "Segitiga ABC siku-siku di A dengan AB = $a cm, AC = $b cm, BC = $c cm. AD adalah garis tinggi ke BC. Panjang BD adalah …", self::n($ad).' cm', [self::n($b * $b / $c).' cm', self::n($a * $b / $c).' cm', self::n($c / 2).' cm'],
                    'AB² = BD × BC → BD = '.$a.'²/'.$c.' = '.self::n($ad).' cm.', ['△ABD ∼ △CBA.', 'AB/BC = BD/AB.'], 'Rumus proyeksi pada segitiga siku-siku berasal dari kesebangunan.', ['Tertukar AB dan AC.']) + ['bloom' => 'C4'];
            },
            'ss.syarat' => fn () => $this->factTf([
                ['Dua segitiga yang dua pasang sudutnya sama besar pasti sebangun.', true, 'Sudut ketiga otomatis sama (sd.sd).', 'C2'],
                ['Jika perbandingan ketiga sisi bersesuaian sama, kedua segitiga sebangun.', true, 'Syarat s.s.s kesebangunan.', 'C1'],
                ['Segitiga dengan sisi 3, 4, 5 sebangun dengan segitiga bersisi 6, 8, 12.', false, 'Perbandingan 3:6 = 4:8 tetapi 5:12 berbeda.', 'C5'],
                ['Segitiga dengan sisi 5, 12, 13 sebangun dengan segitiga bersisi 10, 24, 26.', true, 'Semua sisi dikali 2.', 'C4'],
            ], 'Periksa semua pasangan sisi.', ['Hanya memeriksa dua sisi.']),
            'ss.pasangan' => function () {
                $k = self::r(2, 4); $a = self::r(3, 7); $b = self::r(4, 9); do { $c = self::r(abs($a - $b) + 1, $a + $b - 1); } while ($c === $b || $c === $a);

                return $this->sc('medium', "△PQR ∼ △KLM dengan PQ = $a, QR = $b, PR = $c dan KL = ".($a * $k).'. Panjang LM adalah …', (string) ($b * $k), [(string) ($c * $k), (string) ($b + $k), (string) ($a * $k + $b)],
                    "Faktor skala $k; LM bersesuaian dengan QR: $b × $k = ".($b * $k).'.', ['Tentukan pasangan sisi dari urutan huruf.', 'Kalikan dengan faktor skala.'], 'Urutan huruf menentukan pasangan.', ['Memilih sisi yang tidak bersesuaian.']) + ['bloom' => 'C3'];
            },
        ];
    }

    // ───────── Bab V (π = 22/7 dan jari-jari kelipatan 7) ─────────
    private static function r7(): int
    {
        return self::pick([7, 14, 21, 28, 35]);
    }

    private function fTabung(): array
    {
        return [
            'tb.volume' => function () {
                $r = self::r7(); $t = self::r(3, 20); $V = 22 * $r * $r * $t / 7;

                return $this->sc('easy', "Volume tabung dengan jari-jari $r cm dan tinggi $t cm adalah … (π = 22/7)", self::n($V).' cm³', [self::n(2 * 22 * $r * $t / 7).' cm³', self::n($V / 3).' cm³', self::n(22 * $r * $t / 7).' cm³'],
                    "V = πr²t = 22/7 × {$r}² × $t = ".self::n($V).' cm³.', ['Luas alas = πr².', 'Kalikan dengan tinggi.'], 'Volume tabung = luas alas × tinggi.', ['Memakai diameter sebagai jari-jari.']) + ['bloom' => 'C3'];
            },
            'tb.luas' => function () {
                $r = self::r7(); $t = self::r(3, 20); $L = 2 * 22 * $r * ($r + $t) / 7;

                return $this->sc('medium', "Luas permukaan tabung tertutup dengan jari-jari $r cm dan tinggi $t cm adalah … (π = 22/7)", self::n($L).' cm²', [self::n(2 * 22 * $r * $t / 7).' cm²', self::n(22 * $r * ($r + $t) / 7).' cm²', self::n(22 * $r * $r * $t / 7).' cm²'],
                    'L = 2πr(r + t) = '.self::n($L).' cm².', ['Dua lingkaran: 2πr².', 'Selimut: 2πrt.', 'Jumlahkan.'], 'Jaring-jaring tabung: 2 lingkaran + 1 persegi panjang.', ['Lupa tutup/alas.']) + ['bloom' => 'C3'];
            },
            'tb.selimut' => function () {
                $r = self::r7(); $t = self::r(3, 20); $L = 2 * 22 * $r * $t / 7;

                return $this->sc('easy', "Luas selimut tabung berjari-jari $r cm dan tinggi $t cm adalah … (π = 22/7)", self::n($L).' cm²', [self::n($L / 2).' cm²', self::n(2 * 22 * $r * ($r + $t) / 7).' cm²', self::n(22 * $r * $r / 7).' cm²'],
                    'Selimut = 2πrt = '.self::n($L).' cm².', ['Panjang persegi panjang selimut = keliling alas 2πr.', 'Lebar = t.'], 'Selimut berbentuk persegi panjang.', ['Memakai πrt.']) + ['bloom' => 'C3'];
            },
            'tb.tinggi' => function () {
                $r = self::r7(); $t = self::r(2, 15); $V = 22 * $r * $r * $t / 7;

                return $this->sc('medium', 'Tabung dengan volume '.self::n($V)." cm³ dan jari-jari $r cm memiliki tinggi … (π = 22/7)", "$t cm", [($t * 2).' cm', ($t + 7).' cm', self::n($V / $r).' cm'],
                    't = V/(πr²) = '.$t.' cm.', ['Bagi volume dengan luas alas.'], 'Kerjakan mundur dari rumus volume.', ['Membagi dengan r saja.']) + ['bloom' => 'C4'];
            },
            'tb.perubahan' => function () {
                $k = self::r(2, 4); $which = (bool) mt_rand(0, 1);

                return $this->sc('hard', 'Jika '.($which ? 'jari-jari' : 'tinggi')." tabung dijadikan $k kali semula, volumenya menjadi … kali semula.", (string) ($which ? $k * $k : $k), [(string) ($which ? $k : $k * $k), (string) ($k * $k * $k), (string) (2 * $k)],
                    $which ? 'V ∝ r², jadi '.$k.'² = '.($k * $k).'.' : 'V ∝ t, jadi '.$k.' kali.', ['Perhatikan pangkat variabel pada rumus V = πr²t.'], 'Jari-jari berpangkat dua.', ['Menganggap semua variabel berpengaruh sama.']) + ['bloom' => 'C4'];
            },
            'tb.fakta' => fn () => $this->factTf([
                ['Jaring-jaring tabung terdiri atas dua lingkaran dan satu persegi panjang.', true, 'Alas, tutup, dan selimut.', 'C1'],
                ['Panjang persegi panjang selimut sama dengan keliling alas tabung.', true, 'Selimut melilit keliling alas.', 'C2'],
                ['Volume tabung sama dengan sepertiga luas alas kali tinggi.', false, 'Itu rumus kerucut; volume tabung = luas alas × tinggi.', 'C2'],
                ['Kaleng susu adalah contoh benda berbentuk tabung.', true, 'Alas dan tutup lingkaran.', 'C1'],
            ], 'Ingat bagian-bagian tabung.', ['Tertukar rumus kerucut.']),
        ];
    }

    private function fKerucut(): array
    {
        $trip = [[7, 24, 25], [21, 20, 29], [14, 48, 50], [21, 28, 35], [7, 24, 25], [28, 21, 35], [35, 12, 37], [28, 45, 53]];

        return [
            'kr.volume' => function () {
                $r = self::r7(); $t = self::r(1, 8) * 3; $V = 22 * $r * $r * $t / 21;

                return $this->sc('easy', "Volume kerucut dengan jari-jari $r cm dan tinggi $t cm adalah … (π = 22/7)", self::n($V).' cm³', [self::n($V * 3).' cm³', self::n($V / 2).' cm³', self::n(22 * $r * $t / 21).' cm³'],
                    'V = ⅓πr²t = '.self::n($V).' cm³.', ['Hitung πr²t lalu bagi 3.'], 'Volume kerucut sepertiga volume tabung dengan alas dan tinggi sama.', ['Lupa membagi 3.']) + ['bloom' => 'C3'];
            },
            'kr.pelukis' => function () use ($trip) {
                [$r, $t, $s] = self::pick($trip); $sw = (bool) mt_rand(0, 1);

                return $this->sc('easy', "Kerucut dengan ".($sw ? "jari-jari $r cm dan tinggi $t cm" : "tinggi $t cm dan jari-jari $r cm").' memiliki garis pelukis sepanjang …', "$s cm", [($r + $t).' cm', abs($t - $r).' cm', ($s + 1).' cm'],
                    "s = √({$r}² + {$t}²) = $s cm.", ['Garis pelukis adalah sisi miring segitiga siku-siku (r, t, s).', 'Gunakan teorema Pythagoras.'], 'Pelukis selalu lebih panjang dari r dan t.', ['Menjumlahkan r dan t.']) + ['bloom' => 'C3'];
            },
            'kr.luas' => function () use ($trip) {
                [$r, $t, $s] = self::pick($trip); $L = 22 * $r * ($r + $s) / 7;

                return $this->sc('medium', "Luas permukaan kerucut dengan jari-jari $r cm dan tinggi $t cm adalah … (π = 22/7)", self::n($L).' cm²', [self::n(22 * $r * ($r + $t) / 7).' cm²', self::n(22 * $r * $s / 7).' cm²', self::n(22 * $r * $r * $t / 21).' cm²'],
                    "s = $s cm; L = πr(r + s) = ".self::n($L).' cm².', ['Cari pelukis s dengan Pythagoras.', 'L = πr² + πrs.'], 'Gunakan pelukis, bukan tinggi, untuk luas selimut.', ['Memakai tinggi.']) + ['bloom' => 'C4'];
            },
            'kr.selimut' => function () use ($trip) {
                [$r, $t, $s] = self::pick($trip); $L = 22 * $r * $s / 7;

                return $this->sc('medium', "Topi ulang tahun berbentuk kerucut tanpa alas dengan jari-jari $r cm dan garis pelukis $s cm. Luas kertas yang diperlukan adalah … (π = 22/7)", self::n($L).' cm²', [self::n(22 * $r * ($r + $s) / 7).' cm²', self::n(22 * $r * $t / 7).' cm²', self::n(2 * $L).' cm²'],
                    'Selimut = πrs = '.self::n($L).' cm².', ['Topi tanpa alas → hanya selimut.'], 'Bacalah apakah alas termasuk.', ['Menambahkan alas.']) + ['bloom' => 'C3'];
            },
            'kr.banding' => fn () => $this->sc('hard', 'Sebuah tabung dan kerucut memiliki jari-jari dan tinggi sama. Berapa kerucut penuh air diperlukan untuk memenuhi tabung?', '3', ['2', '1', '4'],
                'V_tabung = 3 × V_kerucut.', ['V_kerucut = ⅓πr²t.', 'V_tabung = πr²t.'], 'Hubungan 1 : 3 berlaku jika alas dan tinggi sama.', ['Mengira 2.']) + ['bloom' => 'C4'],
            'kr.fakta' => fn () => $this->factTf([
                ['Jaring-jaring kerucut terdiri atas lingkaran dan juring lingkaran.', true, 'Alas lingkaran, selimut juring.', 'C1'],
                ['Garis pelukis kerucut lebih pendek daripada tingginya.', false, 'Pelukis adalah sisi miring sehingga lebih panjang.', 'C2'],
                ['Luas selimut kerucut = πrs.', true, 'Rumus luas selimut kerucut.', 'C1'],
                ['Jika tinggi kerucut dijadikan 2 kali, volumenya menjadi 4 kali.', false, 'Volume sebanding dengan tinggi, jadi 2 kali.', 'C4'],
            ], 'Bedakan tinggi dan pelukis.', ['Tertukar t dan s.']),
        ];
    }

    /** (x − v) dengan tanda yang benar. */
    private static function xm(int|float $v): string
    {
        return $v == 0 ? 'x' : ($v < 0 ? '(x + '.self::n(-$v).')' : '(x − '.self::n($v).')');
    }

    private function fBola(): array
    {
        return [
            'bl.volume' => function () {
                $r = self::pick([3, 6, 7, 12, 14, 21]); $piStr = $r % 7 === 0 ? '22/7' : '3,14';
                $V = $r % 7 === 0 ? 4 * 22 * $r ** 3 / 21 : round(4 / 3 * 3.14 * $r ** 3, 2);

                return $this->sc('medium', "Volume bola berjari-jari $r cm adalah … (π = $piStr)", self::n($V).' cm³', [self::n($V * 3 / 4).' cm³', self::n($V / 2).' cm³', self::n($V * 3 / $r).' cm³'],
                    'V = 4/3 πr³ = '.self::n($V).' cm³.', ['Hitung r³ = '.self::n($r ** 3).'.', 'Kalikan 4/3 π.'], 'Volume bola memakai r³.', ['Memakai r².']) + ['bloom' => 'C3'];
            },
            'bl.luas' => function () {
                $r = self::pick([7, 14, 21, 3.5, 10.5, 28]); $L = 4 * 22 * $r * $r / 7;

                return $this->sc('easy', 'Luas permukaan bola berjari-jari '.self::n($r).' cm adalah … (π = 22/7)', self::n($L).' cm²', [self::n($L / 4).' cm²', self::n($L / 2).' cm²', self::n(4 * 22 * $r / 7).' cm²'],
                    'L = 4πr² = '.self::n($L).' cm².', ['Kuadratkan r.', 'Kalikan 4π.'], 'Luas bola = 4 kali luas lingkaran besarnya.', ['Memakai πr².']) + ['bloom' => 'C3'];
            },
            'bl.setengah' => function () {
                $r = self::pick([7, 14, 21]); $L = 3 * 22 * $r * $r / 7;

                return $this->sc('hard', "Luas permukaan belahan bola padat berjari-jari $r cm (termasuk alas datarnya) adalah … (π = 22/7)", self::n($L).' cm²', [self::n($L * 2 / 3).' cm²', self::n(4 * 22 * $r * $r / 7).' cm²', self::n($L / 3).' cm²'],
                    'L = 2πr² + πr² = 3πr² = '.self::n($L).' cm².', ['Setengah kulit bola: 2πr².', 'Alas lingkaran: πr².'], 'Belahan padat memiliki alas datar.', ['Lupa alas.']) + ['bloom' => 'C4'];
            },
            'bl.perbandingan' => function () {
                $k = self::r(2, 4); $what = (bool) mt_rand(0, 1);

                return $this->sc('medium', "Jika jari-jari bola dijadikan $k kali semula, ".($what ? 'volumenya' : 'luas permukaannya').' menjadi … kali semula.', (string) ($what ? $k ** 3 : $k * $k), [(string) ($what ? $k * $k : $k ** 3), (string) $k, (string) (4 * $k)],
                    $what ? "V ∝ r³ → {$k}³ = ".($k ** 3)."." : "L ∝ r² → {$k}² = ".($k * $k).".", ['Lihat pangkat r pada rumus.'], 'Luas ∝ r², volume ∝ r³.', ['Tertukar pangkat.']) + ['bloom' => 'C4'];
            },
            'bl.konteks' => function () {
                $r = self::pick([7, 14]); $n = self::r(2, 6); $V = 4 * 22 * $r ** 3 / 21;

                return $this->sc('hard', "Sebuah wadah berisi air dimasukkan $n kelereng besi berbentuk bola berjari-jari $r mm. Kenaikan volume air adalah … (π = 22/7)", self::n($n * $V).' mm³', [self::n($V).' mm³', self::n($n * $V / 2).' mm³', self::n($n * 4 * 22 * $r * $r / 7).' mm³'],
                    'Air naik sebesar volume kelereng: '.$n.' × '.self::n($V).' mm³.', ['Volume satu bola.', 'Kalikan banyak bola.'], 'Prinsip pemindahan air (Archimedes).', ['Memakai luas.']) + ['bloom' => 'C3'];
            },
            'bl.diameter' => function () {
                $d = self::pick([14, 28, 42, 6, 12, 18, 30]); $r = $d / 2; $pi7 = $r == (int) $r && ((int) $r) % 7 === 0;
                $L = $pi7 ? 4 * 22 * $r * $r / 7 : round(4 * 3.14 * $r * $r, 2); $piStr = $pi7 ? '22/7' : '3,14';

                return $this->sc('medium', "Sebuah bola memiliki diameter $d cm. Luas permukaannya adalah … (π = $piStr)", self::n($L).' cm²', [self::n($L * 4).' cm²', self::n($L / 4).' cm²', self::n($L / 2).' cm²'],
                    'r = d/2 = '.self::n($r).' cm; L = 4πr² = '.self::n($L).' cm².', ['Ubah diameter menjadi jari-jari.', 'Hitung 4πr².'], 'Rumus memakai jari-jari, bukan diameter.', ['Memakai d sebagai r.']) + ['bloom' => 'C3'];
            },
            'bl.cari-r-luas' => function () {
                $r = self::pick([7, 14, 21, 28, 35]); $L = 4 * 22 * $r * $r / 7;

                return $this->sc('hard', 'Luas permukaan sebuah bola '.self::n($L).' cm². Jari-jari bola tersebut adalah … (π = 22/7)', "$r cm", [($r * 2).' cm', ($r + 7).' cm', (int) ($r / 7 * 3 + 1).' cm'],
                    'r² = L : (4π) = '.self::n($L).' : 88/7 = '.($r * $r).', jadi r = '.$r.' cm.', ['Bagi L dengan 4π.', 'Tarik akar kuadrat.'], 'Proses kebalikan dari menghitung luas.', ['Lupa menarik akar.']) + ['bloom' => 'C4'];
            },
            'bl.cari-r-volume' => function () {
                $r = self::pick([3, 6, 9, 12, 15]); 

                $Vp = intdiv(4 * $r ** 3, 3);

                return $this->sc('hard', "Volume sebuah bola adalah {$Vp}π cm³. Jari-jari bola tersebut adalah …", "$r cm", [($r * 3).' cm', ($r + 3).' cm', ($r * 2).' cm'],
                    "r³ = V × 3/(4π) = $Vp × 3/4 = ".($r ** 3).', jadi r = '.$r.' cm.', ['Kalikan V dengan 3/(4π).', 'Tarik akar pangkat tiga.'], 'Volume bola sebanding dengan r³.', ['Menarik akar kuadrat.']) + ['bloom' => 'C4'];
            },
            'bl.dalam-kubus' => function () {
                $s = self::pick([14, 28, 42, 10, 20]); $r = $s / 2; $pi7 = ((int) $r) % 7 === 0;
                $V = $pi7 ? 4 * 22 * $r ** 3 / 21 : round(4 / 3 * 3.14 * $r ** 3, 2); $piStr = $pi7 ? '22/7' : '3,14';

                return $this->sc('hard', "Bola terbesar dimasukkan ke dalam kubus berusuk $s cm. Volume bola tersebut adalah … (π = $piStr)", self::n($V).' cm³', [self::n($V * 8).' cm³', self::n($s ** 3).' cm³', self::n($V / 2).' cm³'],
                    'Diameter bola = rusuk kubus, jadi r = '.self::n($r).' cm. V = 4/3πr³ = '.self::n($V).' cm³.', ['Bola terbesar menyinggung semua sisi kubus.', 'r = s/2.', 'Hitung volume bola.'], 'Kaitkan ukuran bola dengan wadahnya.', ['Memakai r = s.']) + ['bloom' => 'C4'];
            },
            'bl.biaya-cat' => function () {
                $r = self::pick([7, 14, 21]); $c = self::pick([500, 1000, 1500, 2000]); $L = 4 * 22 * $r * $r / 7;

                return $this->sc('hard', "Permukaan luar bola berjari-jari $r dm akan dicat dengan biaya Rp".number_format($c, 0, ',', '.').' per dm². Biaya seluruhnya adalah … (π = 22/7)', 'Rp'.number_format($L * $c, 0, ',', '.'), ['Rp'.number_format($L * $c / 4, 0, ',', '.'), 'Rp'.number_format($L * $c / 2, 0, ',', '.'), 'Rp'.number_format(4 * 22 * $r ** 3 / 21 * $c, 0, ',', '.')],
                    'L = 4πr² = '.self::n($L).' dm²; biaya = '.self::n($L).' × '.$c.'.', ['Hitung luas permukaan.', 'Kalikan dengan biaya per dm².'], 'Pengecatan memakai luas, bukan volume.', ['Memakai volume.']) + ['bloom' => 'C5'];
            },
            'bl.fakta' => fn () => $this->factTf([
                ['Bola tidak memiliki titik sudut maupun rusuk.', true, 'Bola hanya memiliki satu sisi lengkung.', 'C1'],
                ['Bola tidak memiliki jaring-jaring berupa bangun datar.', true, 'Permukaan bola tidak dapat dibentangkan rata tanpa robek.', 'C2'],
                ['Volume bola = 4πr².', false, '4πr² adalah luas permukaan; volume = 4/3πr³.', 'C2'],
                ['Volume bola sama dengan dua per tiga volume tabung yang tepat menyelubunginya.', true, '4/3πr³ : πr²(2r) = 2 : 3.', 'C4'],
            ], 'Bedakan rumus luas dan volume bola.', ['Tertukar rumus.']),
        ];
    }
}
