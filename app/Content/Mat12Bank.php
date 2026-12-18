<?php

namespace App\Content;

/**
 * Bank soal orisinal Matematika SMA/MA/SMK/MAK Kelas XII, selaras urutan materi
 * "Buku Guru Matematika SMA/MA/SMK/MAK Kelas XII, Edisi Revisi 2018" (Kemendikbud, Kurikulum 2013, ISBN 978-602-427-121-3).
 * 13 topik × 50 butir = 650 butir. Semua butir disusun ulang (bukan salinan teks buku) dan wajib ditinjau sebelum terbit.
 */
class Mat12Bank extends TextbookBank
{
    public const BOOK = 'Buku Guru Matematika SMA/MA/SMK/MAK Kelas XII Edisi Revisi 2018 (Kemendikbud)';

    public const TOPICS = [
        ['BAB1', 'Bab 1 Dimensi Tiga', 'MAT12-JARAK-ANTARTITIK', 'Jarak antartitik', '3–8', 1],
        ['BAB1', 'Bab 1 Dimensi Tiga', 'MAT12-JARAK-TITIK-GARIS', 'Jarak titik ke garis', '9–13', 1],
        ['BAB1', 'Bab 1 Dimensi Tiga', 'MAT12-JARAK-TITIK-BIDANG', 'Jarak titik ke bidang', '14–24', 1],
        ['BAB2', 'Bab 2 Statistika', 'MAT12-PENYAJIAN-DATA-KELOMPOK', 'Penyajian data kelompok', '28–40', 1],
        ['BAB2', 'Bab 2 Statistika', 'MAT12-PEMUSATAN-DATA-KELOMPOK', 'Ukuran pemusatan data kelompok', '41–47', 1],
        ['BAB2', 'Bab 2 Statistika', 'MAT12-PENYEBARAN-DATA-KELOMPOK', 'Ukuran letak dan penyebaran data', '48–70', 1],
        ['BAB3', 'Bab 3 Kaidah Pencacahan dan Peluang', 'MAT12-ATURAN-PENCACAHAN', 'Aturan pencacahan', '73–84', 2],
        ['BAB3', 'Bab 3 Kaidah Pencacahan dan Peluang', 'MAT12-PERMUTASI', 'Permutasi', '85–113', 2],
        ['BAB3', 'Bab 3 Kaidah Pencacahan dan Peluang', 'MAT12-KOMBINASI', 'Kombinasi', '94–98', 2],
        ['BAB3', 'Bab 3 Kaidah Pencacahan dan Peluang', 'MAT12-KEJADIAN-MAJEMUK-SALING-LEPAS', 'Peluang kejadian majemuk dan saling lepas', '114–125', 2],
        ['BAB3', 'Bab 3 Kaidah Pencacahan dan Peluang', 'MAT12-SALING-BEBAS-BERSYARAT', 'Kejadian saling bebas dan bersyarat', '126–142', 2],
        ['BAB4', 'Bab 4 Kekongruenan dan Kesebangunan', 'MAT12-KEKONGRUENAN', 'Kekongruenan', '155–179', 2],
        ['BAB4', 'Bab 4 Kekongruenan dan Kesebangunan', 'MAT12-KESEBANGUNAN', 'Kesebangunan', '180–210', 2],
    ];

    public function meta(): array
    {
        return [self::BOOK, '978-602-427-121-3', 'K13-REV2018', 'SMA', '12', 'SMA12-MAT', 'mat12', 'tka_core', 20261217];
    }

    public function topics(): array
    {
        return self::TOPICS;
    }

    protected function families(string $code): array
    {
        return match ($code) {
            'MAT12-JARAK-ANTARTITIK' => $this->fAntartitik(),
            'MAT12-JARAK-TITIK-GARIS' => $this->fTitikGaris(),
            'MAT12-JARAK-TITIK-BIDANG' => $this->fTitikBidang(),
            'MAT12-PENYAJIAN-DATA-KELOMPOK' => $this->fPenyajian(),
            'MAT12-PEMUSATAN-DATA-KELOMPOK' => $this->fPemusatan(),
            'MAT12-PENYEBARAN-DATA-KELOMPOK' => $this->fPenyebaran(),
            'MAT12-ATURAN-PENCACAHAN' => $this->fPencacahan(),
            'MAT12-PERMUTASI' => $this->fPermutasi(),
            'MAT12-KOMBINASI' => $this->fKombinasi(),
            'MAT12-KEJADIAN-MAJEMUK-SALING-LEPAS' => $this->fSalingLepas(),
            'MAT12-SALING-BEBAS-BERSYARAT' => $this->fBebasBersyarat(),
            'MAT12-KEKONGRUENAN' => $this->fKongruen(),
            'MAT12-KESEBANGUNAN' => $this->fSebangun(),
        };
    }

    // ───────── utilitas geometri ruang ─────────
    /** Titik sudut kubus ABCD.EFGH dalam satuan setengah rusuk (0 atau 2). */
    private const V = ['A' => [0, 0, 0], 'B' => [2, 0, 0], 'C' => [2, 2, 0], 'D' => [0, 2, 0], 'E' => [0, 0, 2], 'F' => [2, 0, 2], 'G' => [2, 2, 2], 'H' => [0, 2, 2]];

    private const EDGES = ['AB', 'BC', 'CD', 'DA', 'EF', 'FG', 'GH', 'HE', 'AE', 'BF', 'CG', 'DH'];

    private const PLANES = [
        'ABCD', 'EFGH', 'ABFE', 'DCGH', 'ADHE', 'BCGF',
        'ACGE', 'BDHF', 'ABGH', 'CDEF', 'ADGF', 'BCHE',
        'BDE', 'ACF', 'ACH', 'BDG', 'AFH', 'CFH', 'BEG', 'DEG',
    ];

    private static function sub(array $a, array $b): array
    {
        return [$a[0] - $b[0], $a[1] - $b[1], $a[2] - $b[2]];
    }

    private static function cross(array $a, array $b): array
    {
        return [$a[1] * $b[2] - $a[2] * $b[1], $a[2] * $b[0] - $a[0] * $b[2], $a[0] * $b[1] - $a[1] * $b[0]];
    }

    private static function dot(array $a, array $b): int
    {
        return $a[0] * $b[0] + $a[1] * $b[1] + $a[2] * $b[2];
    }

    private static function mid(string $e): array
    {
        $p = self::V[$e[0]];
        $q = self::V[$e[1]];

        return [intdiv($p[0] + $q[0], 2), intdiv($p[1] + $q[1], 2), intdiv($p[2] + $q[2], 2)];
    }

    /** d² titik P ke garis QR sebagai [pembilang, penyebut]. */
    private static function pl(array $p, array $q, array $r): array
    {
        $u = self::sub($r, $q);
        $c = self::cross(self::sub($p, $q), $u);

        return [self::dot($c, $c), self::dot($u, $u)];
    }

    /** d² titik P ke bidang QRS sebagai [pembilang, penyebut]. */
    private static function pp(array $p, array $q, array $r, array $s): array
    {
        $n = self::cross(self::sub($r, $q), self::sub($s, $q));
        $d = self::dot($n, self::sub($p, $q));

        return [$d * $d, self::dot($n, $n)];
    }

    /** √(N/M) dalam bentuk akar paling sederhana. */
    public static function rootFrac(int $N, int $M): string
    {
        if ($N === 0) {
            return '0';
        }
        $g = self::gcd($N, $M);
        [$N, $M] = [intdiv($N, $g), intdiv($M, $g)];
        [$c, $r] = Mat9Bank::simplifyRoot($N * $M);
        $g = self::gcd($c, $M);
        [$c, $M] = [intdiv($c, $g), intdiv($M, $g)];
        if ($r === 1) {
            return self::f($c, $M, false);
        }
        if ($M === 1) {
            return Mat9Bank::surd($c, $r);
        }

        return '('.$c.'/'.$M.')√'.$r;
    }

    /** Jarak pada kubus berusuk a bila d² (satuan setengah rusuk) = N/M. */
    private static function cubeD(int $a, int $N, int $M): string
    {
        return self::rootFrac($a * $a * $N, 4 * $M).' cm';
    }

    /** Pengecoh jarak kubus yang lazim (kelipatan a²). */
    private static function cubeWrong(int $a, string $ans): array
    {
        $cands = [[1, 1], [2, 1], [3, 1], [1, 2], [2, 3], [1, 3], [5, 4], [9, 4], [3, 2], [5, 1], [6, 1], [3, 4], [6, 4]];
        shuffle($cands);
        $out = [];
        foreach ($cands as [$n, $d]) {
            $s = self::rootFrac($a * $a * $n, $d).' cm';
            if ($s !== $ans && ! in_array($s, $out, true)) {
                $out[] = $s;
            }
            if (count($out) === 3) {
                break;
            }
        }

        return $out;
    }

    /** Gambar kubus (satuan setengah rusuk) dengan sorotan ruas, titik tambahan, dan bidang arsir. */
    private static function cubeImg(array $hi = [], array $extra = [], array $fills = []): string
    {
        return Svg::box(2, 2, 2, $hi, $fills, $extra, 'Kubus ABCD.EFGH');
    }

    private static function crd(array $p, int $a): string
    {
        return '('.implode(', ', array_map(fn ($v) => self::num($v * $a / 2), $p)).')';
    }

    private static function num(int|float $x): string
    {
        if (is_float($x) && floor($x) == $x) {
            $x = (int) $x;
        }
        if (is_int($x)) {
            return str_replace('-', '−', number_format($x, 0, ',', '.'));
        }
        $s = rtrim(rtrim(number_format($x, 2, ',', '.'), '0'), ',');

        return str_replace('-', '−', $s);
    }

    private static function cubeStem(int $a): string
    {
        return "Diketahui kubus ABCD.EFGH dengan panjang rusuk {$a} cm.";
    }

    private const CUBE_TIP = 'Pasang sistem koordinat: A(0, 0, 0), B pada sumbu-x, D pada sumbu-y, E pada sumbu-z.';

    // ───────── Bab 1: Jarak antartitik ─────────
    private function fAntartitik(): array
    {
        return [
            'ja.titik' => function () {
                $a = self::r(2, 24);
                $ks = array_keys(self::V);
                $p = self::pick($ks);
                do {
                    $q = self::pick($ks);
                } while ($q === $p);
                $S = self::dot($d = self::sub(self::V[$p], self::V[$q]), $d);
                $ans = self::cubeD($a, $S, 1);
                $jenis = [4 => 'rusuk', 8 => 'diagonal sisi', 12 => 'diagonal ruang'][$S];

                return ['media' => self::img(self::cubeImg([[$p, $q]]), "Kubus ABCD.EFGH dengan ruas {$p}{$q} disorot.")] + $this->sc('easy', self::cubeStem($a)." Jarak titik {$p} ke titik {$q} adalah …", $ans, self::cubeWrong($a, $ans),
                    "{$p}{$q} adalah {$jenis} kubus, jadi panjangnya {$ans}.", ['Rusuk = a, diagonal sisi = a√2, diagonal ruang = a√3.', "Tentukan jenis ruas {$p}{$q}.", "Substitusi a = {$a}."],
                    'Hafalkan tiga jenis ruas pada kubus.', ['Tertukar diagonal sisi dan diagonal ruang.']) + ['bloom' => $S === 4 ? 'C1' : 'C3'];
            },
            'ja.tengah' => function () {
                $a = 2 * self::r(1, 12);
                $e = self::pick(self::EDGES);
                do {
                    $q = self::pick(array_keys(self::V));
                } while (str_contains($e, $q));
                $m = self::mid($e);
                $S = self::dot($d = self::sub($m, self::V[$q]), $d);
                $ans = self::cubeD($a, $S, 1);

                return ['media' => self::img(self::cubeImg([[$q, 'P']], ['P' => $m]), "Kubus ABCD.EFGH, P titik tengah {$e}, ruas {$q}P disorot.")] + $this->sc('medium', self::cubeStem($a)." Titik P adalah titik tengah rusuk {$e}. Jarak titik {$q} ke titik P adalah …", $ans, self::cubeWrong($a, $ans),
                    "Dengan koordinat, {$q}".self::crd(self::V[$q], $a).' dan P'.self::crd($m, $a)." sehingga {$q}P = {$ans}.", [self::CUBE_TIP, 'Koordinat titik tengah = rata-rata koordinat ujung rusuk.', 'Gunakan rumus jarak √(Δx² + Δy² + Δz²).'],
                    'Jarak dua titik di ruang = Pythagoras dua kali.', ['Lupa membagi dua untuk titik tengah.']) + ['bloom' => 'C3'];
            },
            'ja.dua-tengah' => function () {
                $a = 2 * self::r(1, 12);
                $e1 = self::pick(self::EDGES);
                do {
                    $e2 = self::pick(self::EDGES);
                } while ($e2 === $e1);
                $S = self::dot($d = self::sub(self::mid($e1), self::mid($e2)), $d);
                $ans = self::cubeD($a, $S, 1);

                return ['media' => self::img(self::cubeImg([['P', 'Q']], ['P' => self::mid($e1), 'Q' => self::mid($e2)]), "Kubus ABCD.EFGH, P tengah {$e1}, Q tengah {$e2}, ruas PQ disorot.")] + $this->sc('hard', self::cubeStem($a)." P titik tengah {$e1} dan Q titik tengah {$e2}. Panjang PQ adalah …", $ans, self::cubeWrong($a, $ans),
                    'P'.self::crd(self::mid($e1), $a).' dan Q'.self::crd(self::mid($e2), $a).", sehingga PQ = {$ans}.", [self::CUBE_TIP, 'Tentukan koordinat P dan Q.', 'PQ = √(Δx² + Δy² + Δz²).'],
                    'Koordinat membuat soal jarak menjadi hitungan rutin.', ['Salah menentukan koordinat titik tengah.']) + ['bloom' => 'C4'];
            },
            'ja.balok' => function () {
                $p = self::r(2, 15); $l = self::r(2, 12); $t = self::r(2, 12);
                if ($p === $l && $l === $t) {
                    return null;
                }
                $w = self::pick(['AG' => [$p * $p + $l * $l + $t * $t, 'diagonal ruang'], 'AC' => [$p * $p + $l * $l, 'diagonal alas'], 'AF' => [$p * $p + $t * $t, 'diagonal sisi depan'], 'AH' => [$l * $l + $t * $t, 'diagonal sisi samping']]);
                $seg = array_search($w, ['AG' => [$p * $p + $l * $l + $t * $t, 'diagonal ruang'], 'AC' => [$p * $p + $l * $l, 'diagonal alas'], 'AF' => [$p * $p + $t * $t, 'diagonal sisi depan'], 'AH' => [$l * $l + $t * $t, 'diagonal sisi samping']], true);
                $ans = self::rootFrac($w[0], 1).' cm';
                $wrong = [self::rootFrac($p * $p + $l * $l + $t * $t, 1).' cm', self::rootFrac($p * $p + $l * $l, 1).' cm', self::rootFrac($l * $l + $t * $t, 1).' cm', ($p + $l + $t).' cm', self::rootFrac($p * $p + $t * $t, 1).' cm'];

                return ['media' => self::img(Svg::box($p, $l, $t, [[$seg[0], $seg[1]]]), "Balok ABCD.EFGH dengan AB = {$p}, BC = {$l}, AE = {$t}; ruas {$seg} disorot.")] + $this->sc('medium', "Balok ABCD.EFGH memiliki AB = {$p} cm, BC = {$l} cm, dan AE = {$t} cm. Panjang {$seg} adalah …", $ans, array_values(array_diff($wrong, [$ans])),
                    "{$seg} adalah {$w[1]}: √({$w[0]}) = {$ans}.", ['Identifikasi rusuk yang membentuk segitiga siku-siku.', 'Terapkan Pythagoras (dua kali untuk diagonal ruang).'],
                    'Diagonal ruang balok = √(p² + l² + t²).', ['Menjumlahkan panjang rusuk tanpa Pythagoras.']) + ['bloom' => 'C3'];
            },
            'ja.rusuk-dari-diagonal' => function () {
                $a = self::r(2, 30); $ruang = (bool) mt_rand(0, 1);
                $dg = $ruang ? Mat9Bank::surd($a, 3) : Mat9Bank::surd($a, 2);

                return $this->sc('medium', 'Panjang diagonal '.($ruang ? 'ruang' : 'sisi')." sebuah kubus adalah {$dg} cm. Volume kubus tersebut adalah …", self::num($a ** 3).' cm³', [self::num($a ** 2).' cm³', self::num(3 * $a ** 3).' cm³', self::num(($a + 1) ** 3).' cm³'],
                    'Diagonal '.($ruang ? 'ruang = a√3' : 'sisi = a√2')." sehingga a = {$a} cm dan V = a³ = ".self::num($a ** 3).' cm³.', ['Samakan rumus diagonal dengan nilai yang diketahui.', 'Tentukan a.', 'Hitung a³.'],
                    'Bekerja mundur dari diagonal ke rusuk.', ['Menganggap diagonal sama dengan rusuk.']) + ['bloom' => 'C4'];
            },
            'ja.semut' => function () {
                $p = self::r(3, 12); $l = self::r(2, 9); $t = self::r(2, 9);
                $opts = [($p + $l) ** 2 + $t ** 2, ($p + $t) ** 2 + $l ** 2, ($l + $t) ** 2 + $p ** 2];
                $min = min($opts);
                $ans = self::rootFrac($min, 1).' cm';
                $wrong = array_map(fn ($v) => self::rootFrac($v, 1).' cm', array_merge(array_diff($opts, [$min]), [$p * $p + $l * $l + $t * $t, ($p + $l + $t) ** 2]));

                return $this->sc('hard', "Seekor semut berjalan di permukaan kotak berbentuk balok berukuran {$p} cm × {$l} cm × {$t} cm dari satu titik sudut ke titik sudut yang berhadapan (diagonal ruang). Panjang lintasan terpendek di permukaan kotak adalah …", $ans, array_values(array_unique($wrong)),
                    "Bentangkan dua sisi menjadi satu bidang datar. Kemungkinan panjang: √{$opts[0]}, √{$opts[1]}, √{$opts[2]}; yang terkecil {$ans}.", ['Semut tidak dapat menembus balok, jadi diagonal ruang tidak dapat dipakai.', 'Buat jaring-jaring dua sisi yang dilalui.', 'Bandingkan tiga kemungkinan bentangan.'],
                    'Lintasan di permukaan dicari lewat jaring-jaring.', ['Menjawab dengan diagonal ruang.']) + ['bloom' => 'C5'];
            },
            'ja.limas' => function () {
                $s = 2 * self::r(1, 8); $t = self::r(intdiv($s, 2) + 2, 16);
                $h2 = 4 * $t * $t - 2 * $s * $s; // (2·tinggi)²
                if ($h2 <= 0) {
                    return null;
                }
                $ans = self::rootFrac($h2, 4).' cm';

                return ['media' => self::img(Svg::pyramid($s, sqrt(max(1, $h2)) / 2, [['T', 'O'], ['A', 'O']], ['O' => [$s / 2, $s / 2, 0]]), 'Limas T.ABCD dengan O titik potong diagonal alas; TO dan AO disorot.')] + $this->sc('hard', "Limas segi empat beraturan T.ABCD memiliki panjang rusuk alas {$s} cm dan rusuk tegak {$t} cm. Jika O titik potong diagonal alas, panjang TO adalah …", $ans, [self::rootFrac(4 * $t * $t - $s * $s, 4).' cm', self::rootFrac($t * $t + $s * $s, 1).' cm', self::rootFrac($t * $t - $s * $s / 2 + 2, 1).' cm'],
                    'AO = ½ × '.Mat9Bank::surd($s, 2)." = ".self::rootFrac(2 * $s * $s, 4)." cm; TO = √(TA² − AO²) = √({$t}² − ".self::num($s * $s / 2).") = {$ans}.", ['AC = s√2, sehingga AO = ½ s√2.', '△TOA siku-siku di O.', 'Gunakan Pythagoras.'],
                    'Tinggi limas tegak lurus alas di titik pusat alas.', ['Memakai setengah rusuk alas sebagai AO.']) + ['bloom' => 'C4'];
            },
            'ja.fakta' => fn () => $this->factTf([
                ['Jarak dua titik adalah panjang ruas garis terpendek yang menghubungkan kedua titik.', true, 'Itulah definisi jarak antartitik.', 'C1'],
                ['Pada kubus berusuk a, panjang diagonal ruang adalah a√2.', false, 'Diagonal ruang = a√3; a√2 adalah diagonal sisi.', 'C1'],
                ['Kubus memiliki 4 diagonal ruang yang sama panjang.', true, 'AG, BH, CE, dan DF.', 'C2'],
                ['Kubus memiliki 12 diagonal sisi.', true, 'Setiap sisi memiliki 2 diagonal; 6 × 2 = 12.', 'C2'],
                ['Diagonal ruang balok selalu lebih pendek daripada diagonal sisi terpanjangnya.', false, 'Diagonal ruang adalah sisi miring segitiga yang memuat diagonal sisi, jadi lebih panjang.', 'C4'],
                ['Jika rusuk kubus dijadikan dua kali, panjang diagonal ruangnya juga menjadi dua kali.', true, 'Diagonal ruang = a√3, sebanding dengan a.', 'C4'],
            ], 'Kenali rusuk, diagonal sisi, dan diagonal ruang.', ['Tertukar istilah diagonal.']),
        ];
    }

    // ───────── Bab 1: Jarak titik ke garis ─────────
    private function fTitikGaris(): array
    {
        return [
            'jg.kubus' => function () {
                $a = 2 * self::r(1, 12);
                $ks = array_keys(self::V);
                $q = self::pick($ks);
                do {
                    $r = self::pick($ks);
                } while ($r === $q);
                do {
                    $p = self::pick($ks);
                } while ($p === $q || $p === $r);
                [$N, $M] = self::pl(self::V[$p], self::V[$q], self::V[$r]);
                if ($N === 0) {
                    return null;
                }
                $ans = self::cubeD($a, $N, $M);

                return ['media' => self::img(self::cubeImg([[$q, $r]]), "Kubus ABCD.EFGH dengan titik {$p} dan garis {$q}{$r} disorot.")] + $this->sc('hard', self::cubeStem($a)." Jarak titik {$p} ke garis {$q}{$r} adalah …", $ans, self::cubeWrong($a, $ans),
                    "Tarik garis dari {$p} tegak lurus {$q}{$r}. Dengan △{$p}{$q}{$r}: jarak = 2 × Luas △{$p}{$q}{$r} : {$q}{$r} = {$ans}.", [
                        "{$p}{$q} = ".self::cubeD($a, self::dot($d = self::sub(self::V[$p], self::V[$q]), $d), 1).", {$p}{$r} = ".self::cubeD($a, self::dot($d = self::sub(self::V[$p], self::V[$r]), $d), 1).", {$q}{$r} = ".self::cubeD($a, $M, 1).'.',
                        'Hitung tinggi segitiga dari titik '.$p.' (Pythagoras atau luas).', 'Sederhanakan bentuk akar.',
                    ],
                    'Jarak titik ke garis = panjang ruas garis tegak lurus dari titik ke garis.', ['Memakai jarak ke salah satu ujung garis.']) + ['bloom' => $M === 4 ? 'C3' : 'C4'];
            },
            'jg.tengah' => function () {
                $a = 2 * self::r(1, 12);
                $e = self::pick(self::EDGES);
                $ks = array_keys(self::V);
                $q = self::pick($ks);
                do {
                    $r = self::pick($ks);
                } while ($r === $q);
                [$N, $M] = self::pl(self::mid($e), self::V[$q], self::V[$r]);
                if ($N === 0) {
                    return null;
                }
                $ans = self::cubeD($a, $N, $M);

                return ['media' => self::img(self::cubeImg([[$q, $r]], ['P' => self::mid($e)]), "Kubus ABCD.EFGH, P titik tengah {$e}, garis {$q}{$r} disorot.")] + $this->sc('hard', self::cubeStem($a)." Titik P adalah titik tengah rusuk {$e}. Jarak titik P ke garis {$q}{$r} adalah …", $ans, self::cubeWrong($a, $ans),
                    'Dengan koordinat P'.self::crd(self::mid($e), $a).", jarak P ke {$q}{$r} = |PQ × u| / |u| = {$ans}.", [self::CUBE_TIP, "Tentukan vektor arah u = {$q}{$r}.", 'Gunakan luas segitiga atau proyeksi untuk mencari tinggi.'],
                    'Titik tengah rusuk sering memberi segitiga sama kaki.', ['Salah koordinat titik tengah.']) + ['bloom' => 'C4'];
            },
            'jg.siku' => function () {
                $tr = self::pick([[3, 4, 5], [5, 12, 13], [8, 15, 17], [7, 24, 25], [6, 8, 10], [9, 12, 15], [20, 21, 29]]);
                $k = self::r(1, 3);
                [$x, $y, $z] = [$tr[0] * $k, $tr[1] * $k, $tr[2] * $k];
                $ans = self::f($x * $y, $z, false).' cm';

                return ['media' => self::img(Svg::plane(['A' => [0, 0], 'B' => [$x, 0], 'C' => [0, $y], 'D' => [$x * $y * $y / ($z * $z), $y * $x * $x / ($z * $z)]], [['A', 'B'], ['A', 'C'], ['B', 'C']], [['A', 'D']], ['AB' => $x.' cm', 'AC' => $y.' cm'], 'A', 'Segitiga ABC siku-siku di A'), "Segitiga ABC siku-siku di A, AB = {$x} cm, AC = {$y} cm, ruas AD tegak lurus BC disorot.")] + $this->sc('medium', "Segitiga ABC siku-siku di A dengan AB = {$x} cm dan AC = {$y} cm. Jarak titik A ke garis BC adalah …", $ans, [self::f($x * $y, 2 * $z, false).' cm', $z.' cm', self::f($x + $y, 2, false).' cm'],
                    "BC = {$z} cm. Luas = ½·AB·AC = ½·BC·d sehingga d = {$x}·{$y}/{$z} = {$ans}.", ['Hitung BC dengan Pythagoras.', 'Samakan dua rumus luas.', 'Selesaikan d.'],
                    'Tinggi ke sisi miring = hasil kali sisi siku-siku dibagi sisi miring.', ['Lupa membagi dengan sisi miring.']) + ['bloom' => 'C3'];
            },
            'jg.limas' => function () {
                $s = 2 * self::r(1, 9); $t = self::r(intdiv($s, 2) + 1, 18);
                $ans = self::rootFrac(4 * $t * $t - $s * $s, 4).' cm';

                return ['media' => self::img(Svg::pyramid($s, sqrt(max(1, $t * $t - $s * $s / 2)), [['T', 'M']], ['M' => [$s / 2, 0, 0]]), 'Limas T.ABCD dengan M titik tengah AB; ruas TM disorot.')] + $this->sc('medium', "Limas segi empat beraturan T.ABCD memiliki rusuk alas {$s} cm dan rusuk tegak {$t} cm. Jarak titik T ke garis AB adalah …", $ans, [self::rootFrac(4 * $t * $t - 2 * $s * $s > 0 ? 4 * $t * $t - 2 * $s * $s : $t * $t + 1, 4).' cm', self::rootFrac($t * $t + $s * $s, 1).' cm', $t.' cm'],
                    'Jarak T ke AB = tinggi sisi tegak (apotema) = √(TA² − (½AB)²) = √('.$t.'² − '.intdiv($s, 2)."²) = {$ans}.", ['Sisi tegak TAB adalah segitiga sama kaki.', 'Garis tinggi dari T jatuh di tengah AB.', 'Gunakan Pythagoras.'],
                    'Bedakan tinggi limas dan tinggi sisi tegak.', ['Memakai tinggi limas.']) + ['bloom' => 'C4'];
            },
            'jg.balok' => function () {
                $p = self::r(2, 12); $l = self::r(2, 12); $t = self::r(2, 12);
                $W = ['A' => [0, 0, 0], 'B' => [$p, 0, 0], 'C' => [$p, $l, 0], 'D' => [0, $l, 0], 'E' => [0, 0, $t], 'F' => [$p, 0, $t], 'G' => [$p, $l, $t], 'H' => [0, $l, $t]];
                $e = self::pick(self::EDGES);
                do {
                    $q = self::pick(array_keys($W));
                } while (str_contains($e, $q));
                [$N, $M] = self::pl($W[$q], $W[$e[0]], $W[$e[1]]);
                $ans = self::rootFrac($N, $M).' cm';
                $wrong = [self::rootFrac($p * $p + $l * $l + $t * $t, 1).' cm', self::rootFrac($p * $p + $l * $l, 1).' cm', self::rootFrac($l * $l + $t * $t, 1).' cm', self::rootFrac($p * $p + $t * $t, 1).' cm', $p.' cm', $l.' cm', $t.' cm'];

                return ['media' => self::img(Svg::box($p, $l, $t, [[$e[0], $e[1]]]), "Balok ABCD.EFGH dengan titik {$q} dan rusuk {$e} disorot.")] + $this->sc('medium', "Balok ABCD.EFGH memiliki AB = {$p} cm, BC = {$l} cm, dan AE = {$t} cm. Jarak titik {$q} ke garis {$e} adalah …", $ans, array_values(array_diff($wrong, [$ans])),
                    "Rusuk {$e} tegak lurus bidang yang memuat {$q}; ruas tegak lurus dari {$q} ke {$e} panjangnya {$ans}.", ['Cari titik pada garis yang membuat ruas tegak lurus.', 'Ruas itu terletak pada sisi atau bidang diagonal balok.', 'Hitung dengan Pythagoras bila perlu.'],
                    'Jarak titik ke rusuk balok sering berupa rusuk atau diagonal sisi.', ['Memakai diagonal ruang.']) + ['bloom' => 'C3'];
            },
            'jg.fakta' => fn () => $this->factTf([
                ['Jarak titik ke garis diukur sepanjang ruas yang tegak lurus garis.', true, 'Ruas tegak lurus adalah ruas terpendek.', 'C1'],
                ['Jika titik terletak pada garis, jaraknya ke garis adalah nol.', true, 'Tidak ada ruas yang perlu ditarik.', 'C1'],
                ['Pada kubus berusuk a, jarak titik A ke garis CG sama dengan a√2.', true, 'AC tegak lurus CG dan AC = a√2.', 'C3'],
                ['Pada kubus berusuk a, jarak titik A ke diagonal ruang CE sama dengan a√3.', false, 'Jaraknya (a/3)√6, karena tinggi △ACE dari A ke CE.', 'C4'],
                ['Jarak titik ke garis selalu lebih kecil atau sama dengan jarak titik itu ke sembarang titik pada garis.', true, 'Ruas tegak lurus adalah yang terpendek.', 'C2'],
            ], 'Selalu cari ruas tegak lurus.', ['Menarik ruas miring.']),
        ];
    }

    // ───────── Bab 1: Jarak titik ke bidang ─────────
    private function fTitikBidang(): array
    {
        return [
            'jb.kubus' => function () {
                $a = 2 * self::r(1, 12);
                $pl = self::pick(self::PLANES);
                do {
                    $p = self::pick(array_keys(self::V));
                } while (str_contains($pl, $p));
                [$N, $M] = self::pp(self::V[$p], self::V[$pl[0]], self::V[$pl[1]], self::V[$pl[2]]);
                if ($N === 0) {
                    return null;
                }
                $ans = self::cubeD($a, $N, $M);
                $tri = strlen($pl) === 3;

                return ['media' => self::img(self::cubeImg([], [], [str_split($pl)]), "Kubus ABCD.EFGH dengan bidang {$pl} diarsir dan titik {$p}.")] + $this->sc('hard', self::cubeStem($a)." Jarak titik {$p} ke bidang {$pl} adalah …", $ans, self::cubeWrong($a, $ans),
                    "Jarak {$p} ke bidang {$pl} = {$ans}.", [self::CUBE_TIP, 'Tentukan vektor normal bidang dari dua vektor pada bidang.', 'Jarak = |n · '.$p.$pl[0].'| / |n|.', $tri ? 'Cara sintetis: gunakan diagonal ruang yang tegak lurus bidang segitiga tersebut.' : 'Cara sintetis: proyeksikan titik ke bidang lewat garis yang tegak lurus bidang.'],
                    'Jarak titik ke bidang diukur sepanjang garis yang tegak lurus bidang.', ['Mengukur ke titik sudut bidang, bukan tegak lurus.']) + ['bloom' => $tri ? 'C4' : ($M === 16 ? 'C3' : 'C4')];
            },
            'jb.tengah' => function () {
                $a = 2 * self::r(1, 12);
                $pl = self::pick(self::PLANES);
                $e = self::pick(self::EDGES);
                [$N, $M] = self::pp(self::mid($e), self::V[$pl[0]], self::V[$pl[1]], self::V[$pl[2]]);
                if ($N === 0) {
                    return null;
                }
                $ans = self::cubeD($a, $N, $M);

                return ['media' => self::img(self::cubeImg([], ['P' => self::mid($e)], [str_split($pl)]), "Kubus ABCD.EFGH dengan bidang {$pl} diarsir, P titik tengah {$e}.")] + $this->sc('hard', self::cubeStem($a)." P adalah titik tengah rusuk {$e}. Jarak titik P ke bidang {$pl} adalah …", $ans, self::cubeWrong($a, $ans),
                    'P'.self::crd(self::mid($e), $a)."; jarak ke bidang {$pl} = {$ans}.", [self::CUBE_TIP, 'Tentukan persamaan atau normal bidang.', 'Hitung jarak tegak lurus.'],
                    'Titik tengah rusuk mempermudah perhitungan dengan koordinat.', ['Salah memilih normal bidang.']) + ['bloom' => 'C4'];
            },
            'jb.sejajar' => function () {
                $a = 2 * self::r(1, 15);
                [$b1, $b2] = self::pick([['BDE', 'CFH'], ['ACH', 'BEG'], ['ACF', 'DEG'], ['BDG', 'AFH'], ['ABCD', 'EFGH'], ['ADHE', 'BCGF'], ['ABFE', 'DCGH']]);
                [$N, $M] = self::pp(self::V[$b2[0]], self::V[$b1[0]], self::V[$b1[1]], self::V[$b1[2]]);
                $ans = self::cubeD($a, $N, $M);

                return ['media' => self::img(self::cubeImg([], [], [str_split($b1), str_split($b2)]), "Kubus ABCD.EFGH dengan bidang {$b1} dan {$b2} diarsir.")] + $this->sc('hard', self::cubeStem($a)." Jarak bidang {$b1} ke bidang {$b2} adalah …", $ans, self::cubeWrong($a, $ans),
                    "Kedua bidang sejajar, jadi jaraknya = jarak titik {$b2[0]} ke bidang {$b1} = {$ans}.", ['Pastikan kedua bidang sejajar.', 'Pilih satu titik pada bidang kedua.', 'Hitung jarak titik itu ke bidang pertama.'],
                    strlen($b1) === 3 ? 'Diagonal ruang yang tegak lurus kedua bidang terbagi tiga sama panjang.' : 'Jarak dua sisi berhadapan kubus = rusuk.', ['Menganggap jaraknya sama dengan diagonal ruang.']) + ['bloom' => strlen($b1) === 3 ? 'C5' : 'C2'];
            },
            'jb.limas' => function () {
                $s = 2 * self::r(1, 9); $t = self::r(intdiv($s, 2) + 2, 18);
                $h2 = 4 * $t * $t - 2 * $s * $s;
                if ($h2 <= 0) {
                    return null;
                }
                $ans = self::rootFrac($h2, 4).' cm';

                return ['media' => self::img(Svg::pyramid($s, sqrt($h2) / 2, [['T', 'O']], ['O' => [$s / 2, $s / 2, 0]]), 'Limas T.ABCD dengan tinggi TO disorot.')] + $this->sc('medium', "Limas segi empat beraturan T.ABCD memiliki rusuk alas {$s} cm dan rusuk tegak {$t} cm. Jarak titik T ke bidang ABCD adalah …", $ans, [self::rootFrac(4 * $t * $t - $s * $s, 4).' cm', $t.' cm', self::rootFrac($t * $t + $s * $s, 1).' cm'],
                    'Jarak T ke bidang alas = tinggi limas TO = √(TA² − AO²) = √('.$t.'² − '.self::num($s * $s / 2).") = {$ans}.", ['O titik potong diagonal alas, AO = ½·AC.', 'TO ⟂ bidang ABCD.', 'Gunakan Pythagoras pada △TOA.'],
                    'Tinggi limas adalah jarak puncak ke bidang alas.', ['Memakai apotema.']) + ['bloom' => 'C3'];
            },
            'jb.balok' => function () {
                $p = self::r(2, 12); $l = self::r(2, 12); $t = self::r(2, 12);
                $W = ['A' => [0, 0, 0], 'B' => [$p, 0, 0], 'C' => [$p, $l, 0], 'D' => [0, $l, 0], 'E' => [0, 0, $t], 'F' => [$p, 0, $t], 'G' => [$p, $l, $t], 'H' => [0, $l, $t]];
                $pl = self::pick(['ACGE', 'BDHF', 'ABGH', 'CDEF', 'ADGF', 'BCHE']);
                do {
                    $q = self::pick(array_keys($W));
                } while (str_contains($pl, $q));
                [$N, $M] = self::pp($W[$q], $W[$pl[0]], $W[$pl[1]], $W[$pl[2]]);
                $ans = self::rootFrac($N, $M).' cm';

                return ['media' => self::img(Svg::box($p, $l, $t, [], [str_split($pl)]), "Balok ABCD.EFGH dengan bidang diagonal {$pl} diarsir dan titik {$q}.")] + $this->sc('hard', "Balok ABCD.EFGH memiliki AB = {$p} cm, BC = {$l} cm, dan AE = {$t} cm. Jarak titik {$q} ke bidang diagonal {$pl} adalah …", $ans, [self::rootFrac($M, 1).' cm', self::rootFrac($N, 1).' cm', self::rootFrac($N, 4 * $M).' cm', self::rootFrac(4 * $N, $M).' cm'],
                    "Jarak = tinggi segitiga siku-siku pada sisi yang memuat {$q}, tegak lurus garis potong bidang = {$ans}.", ['Bidang diagonal tegak lurus salah satu sisi balok.', 'Proyeksikan masalah ke sisi tersebut.', 'Tinggi = hasil kali sisi siku-siku : sisi miring.'],
                    'Ubah masalah ruang menjadi masalah bidang datar.', ['Memakai diagonal sisi sebagai jarak.']) + ['bloom' => 'C4'];
            },
            'jb.fakta' => fn () => $this->factTf([
                ['Garis yang tegak lurus suatu bidang tegak lurus semua garis pada bidang tersebut.', true, 'Itulah definisi garis tegak lurus bidang.', 'C1'],
                ['Untuk membuktikan garis tegak lurus bidang, cukup ditunjukkan garis itu tegak lurus satu garis pada bidang.', false, 'Harus tegak lurus dua garis berpotongan pada bidang.', 'C2'],
                ['Pada kubus ABCD.EFGH, diagonal ruang CE tegak lurus bidang BDG.', true, 'CE tegak lurus BD dan BG yang berpotongan.', 'C4'],
                ['Pada kubus berusuk a, jarak titik C ke bidang BDG sama dengan (a/3)√3.', true, 'Sepertiga diagonal ruang CE.', 'C4'],
                ['Jarak titik ke bidang selalu sama dengan jarak titik itu ke salah satu titik sudut bidang.', false, 'Jarak diukur tegak lurus, umumnya lebih pendek.', 'C2'],
                ['Bidang BDE dan bidang CFH pada kubus saling sejajar.', true, 'Keduanya tegak lurus diagonal ruang AG.', 'C3'],
            ], 'Jarak ke bidang selalu memakai garis tegak lurus bidang.', ['Hanya tegak lurus satu garis.']),
        ];
    }

    // ───────── Bab 2: utilitas statistika ─────────
    private const CONTEXTS = [
        ['nilai ulangan matematika', 'siswa', ''],
        ['berat badan', 'siswa', ' kg'],
        ['tinggi tanaman', 'tanaman', ' cm'],
        ['lama waktu belajar per minggu', 'siswa', ' jam'],
        ['skor tes kebugaran', 'peserta', ''],
        ['nilai tes TKA', 'siswa', ''],
    ];

    /** Tabel distribusi frekuensi acak: [ctx, L(batas bawah kelas 1), w, f[]]. */
    private static function table(int $k = 0): array
    {
        $ctx = self::pick(self::CONTEXTS);
        $w = self::pick([3, 4, 5, 5, 6, 10, 10]);
        $L = self::r(2, 9) * 5 + 1;
        $k = $k ?: self::r(5, 6);
        do {
            $f = [];
            for ($i = 0; $i < $k; $i++) {
                $f[] = self::r(2, 14);
            }
            $max = max($f);
        } while (count(array_keys($f, $max)) > 1);

        return [$ctx, $L, $w, $f];
    }

    private static function lo(int $L, int $w, int $i): int
    {
        return $L + $i * $w;
    }

    private static function hi(int $L, int $w, int $i): int
    {
        return $L + ($i + 1) * $w - 1;
    }

    private static function render(array $t): string
    {
        [$ctx, $L, $w, $f] = $t;
        $n = array_sum($f);
        $rows = ["Data {$ctx[0]} {$n} {$ctx[1]}:", ucfirst($ctx[0]).($ctx[2] ? ' ('.trim($ctx[2]).')' : '').' | Frekuensi'];
        foreach ($f as $i => $fi) {
            $rows[] = self::lo($L, $w, $i).'–'.self::hi($L, $w, $i).' | '.$fi;
        }

        return implode("\n", $rows)."\n";
    }

    private static function mids(array $t): array
    {
        [, $L, $w, $f] = $t;

        return array_map(fn ($i) => ($L + $i * $w) + ($w - 1) / 2, array_keys($f));
    }

    private static function mean(array $t): float
    {
        $m = self::mids($t);
        $s = 0;
        foreach ($t[3] as $i => $fi) {
            $s += $fi * $m[$i];
        }

        return $s / array_sum($t[3]);
    }

    /** Ukuran letak q·n (q=0,5 median, 0,25 Q1, 0,75 Q3) beserta komponennya. */
    private static function loc(array $t, float $q): array
    {
        [, $L, $w, $f] = $t;
        $pos = $q * array_sum($f);
        $cum = 0;
        foreach ($f as $i => $fi) {
            if ($cum + $fi >= $pos) {
                $tb = self::lo($L, $w, $i) - 0.5;

                return [$tb + ($pos - $cum) / $fi * $w, $tb, $cum, $fi, $pos, $i];
            }
            $cum += $fi;
        }

        return [0, 0, 0, 1, 0, 0];
    }

    private static function mode(array $t): array
    {
        [, $L, $w, $f] = $t;
        $i = array_search(max($f), $f, true);
        $d1 = $f[$i] - ($f[$i - 1] ?? 0);
        $d2 = $f[$i] - ($f[$i + 1] ?? 0);
        $tb = self::lo($L, $w, $i) - 0.5;

        return [$tb + $d1 / ($d1 + $d2) * $w, $tb, $d1, $d2, $i];
    }

    private static function d2(float $x): string
    {
        return self::num(round($x, 2));
    }

    // ───────── Bab 2: Penyajian data kelompok ─────────
    private function fPenyajian(): array
    {
        return [
            'pd.panjang-kelas' => function () {
                $t = self::table();

                return $this->sc('easy', self::render($t).'Panjang kelas (interval kelas) pada tabel tersebut adalah …', (string) $t[2], [(string) ($t[2] - 1), (string) ($t[2] + 1), (string) (2 * $t[2])],
                    'Panjang kelas = tepi atas − tepi bawah = '.(self::hi($t[1], $t[2], 0) + 0.5).' − '.(self::lo($t[1], $t[2], 0) - 0.5).' = '.$t[2].'.', ['Tentukan tepi bawah dan tepi atas satu kelas.', 'Selisihnya adalah panjang kelas.'],
                    'Panjang kelas bukan selisih batas atas dan batas bawah.', ['Menghitung '.self::hi($t[1], $t[2], 0).' − '.self::lo($t[1], $t[2], 0).' = '.($t[2] - 1).'.']) + ['bloom' => 'C1'];
            },
            'pd.tepi' => function () {
                $t = self::table();
                $i = self::r(0, count($t[3]) - 1);
                $atas = (bool) mt_rand(0, 1);
                $ans = $atas ? self::hi($t[1], $t[2], $i) + 0.5 : self::lo($t[1], $t[2], $i) - 0.5;

                return $this->sc('easy', self::render($t).'Tepi '.($atas ? 'atas' : 'bawah').' kelas ke-'.($i + 1).' adalah …', self::num($ans), [self::num($atas ? self::hi($t[1], $t[2], $i) : self::lo($t[1], $t[2], $i)), self::num($atas ? $ans - 1 : $ans + 1), self::num($atas ? self::lo($t[1], $t[2], $i) - 0.5 : self::hi($t[1], $t[2], $i) + 0.5)],
                    'Tepi '.($atas ? 'atas = batas atas + 0,5' : 'bawah = batas bawah − 0,5').' = '.self::num($ans).'.', ['Kenali batas kelas ke-'.($i + 1).'.', ($atas ? 'Tambahkan' : 'Kurangkan').' 0,5 (data bulat).'],
                    'Tepi kelas menutup celah antar-kelas.', ['Tertukar batas dan tepi kelas.']) + ['bloom' => 'C2'];
            },
            'pd.titik-tengah' => function () {
                $t = self::table();
                $i = self::r(0, count($t[3]) - 1);
                $x = self::mids($t)[$i];

                return $this->sc('easy', self::render($t).'Titik tengah kelas ke-'.($i + 1).' adalah …', self::num($x), [self::num($x + 0.5), self::num(self::hi($t[1], $t[2], $i)), self::num($x + $t[2])],
                    'xᵢ = ('.self::lo($t[1], $t[2], $i).' + '.self::hi($t[1], $t[2], $i).') : 2 = '.self::num($x).'.', ['Jumlahkan batas bawah dan batas atas kelas.', 'Bagi dua.'],
                    'Titik tengah mewakili seluruh data dalam kelas.', ['Membagi panjang kelas dengan dua saja.']) + ['bloom' => 'C2'];
            },
            'pd.kumulatif' => function () {
                $t = self::table();
                $i = self::r(1, count($t[3]) - 2);
                $fk = array_sum(array_slice($t[3], 0, $i + 1));
                $kurang = (bool) mt_rand(0, 1);
                $tep = $kurang ? self::hi($t[1], $t[2], $i) + 0.5 : self::lo($t[1], $t[2], $i) - 0.5;
                $ans = $kurang ? $fk : array_sum($t[3]) - array_sum(array_slice($t[3], 0, $i));

                return $this->sc('medium', self::render($t).'Frekuensi kumulatif '.($kurang ? 'kurang dari' : 'lebih dari').' '.self::num($tep).' adalah …', (string) $ans, [(string) $t[3][$i], (string) ($kurang ? array_sum($t[3]) - $fk : $fk), (string) ($ans + $t[3][$i])],
                    ($kurang ? 'Jumlahkan frekuensi kelas 1 sampai '.($i + 1) : 'Jumlahkan frekuensi kelas '.($i + 1).' sampai terakhir').' = '.$ans.'.', ['Tentukan kelas yang tercakup oleh tepi '.self::num($tep).'.', 'Jumlahkan frekuensinya.'],
                    'Frekuensi kumulatif dipakai untuk menggambar ogive.', ['Hanya mengambil frekuensi satu kelas.']) + ['bloom' => 'C3'];
            },
            'pd.relatif' => function () {
                $t = self::table();
                $i = self::r(0, count($t[3]) - 1);
                $n = array_sum($t[3]);
                $ans = self::d2(100 * $t[3][$i] / $n).'%';

                return $this->sc('medium', self::render($t).'Frekuensi relatif kelas ke-'.($i + 1).' adalah …', $ans, [self::d2(100 / $t[3][$i]).'%', self::d2(100 * $t[3][$i] / ($n + 10)).'%', $t[3][$i].'%'],
                    'fᵣ = '.$t[3][$i].'/'.$n.' × 100% = '.$ans.'.', ['Bagi frekuensi kelas dengan banyak data.', 'Kalikan 100%.'],
                    'Jumlah semua frekuensi relatif adalah 100%.', ['Menganggap frekuensi sama dengan persentase.']) + ['bloom' => 'C3'];
            },
            'pd.sturges' => function () {
                $n = self::r(20, 250);
                $k = 1 + 3.3 * log10($n);
                $ans = (int) round($k);

                return $this->sc('medium', "Sekumpulan {$n} data akan dikelompokkan dengan aturan Sturges. Banyak kelas yang sesuai adalah … (bulatkan ke bilangan bulat terdekat)", (string) $ans, [(string) ($ans + 2), (string) ($ans - 2), (string) (int) round(sqrt($n) + 3)],
                    'k = 1 + 3,3 log '.$n.' = 1 + 3,3 × '.self::num(round(log10($n), 4)).' ≈ '.self::d2($k).' ≈ '.$ans.'.', ['Hitung log n.', 'Kalikan 3,3 lalu tambah 1.', 'Bulatkan.'],
                    'Aturan Sturges membantu menentukan banyak kelas.', ['Lupa menambah 1.']) + ['bloom' => 'C3'];
            },
            'pd.histogram' => function () {
                $t = self::table();
                $i = array_search(max($t[3]), $t[3], true);
                $ans = self::lo($t[1], $t[2], $i).'–'.self::hi($t[1], $t[2], $i);
                $wrong = [];
                foreach ($t[3] as $j => $_) {
                    if ($j !== $i) {
                        $wrong[] = self::lo($t[1], $t[2], $j).'–'.self::hi($t[1], $t[2], $j);
                    }
                }
                shuffle($wrong);

                return ['media' => self::img(Svg::histogram(array_map(fn ($j) => self::lo($t[1], $t[2], $j).'–'.self::hi($t[1], $t[2], $j), array_keys($t[3])), $t[3], ucfirst($t[0][0]), 'Histogram data'), 'Histogram frekuensi data pada tabel.')] + $this->sc('easy', self::render($t).'Jika data disajikan dalam histogram, batang tertinggi terletak pada kelas …', $ans, array_slice($wrong, 0, 3),
                    'Batang tertinggi = frekuensi terbesar ('.max($t[3]).') yaitu kelas '.$ans.'.', ['Tinggi batang histogram = frekuensi.', 'Cari frekuensi terbesar.'],
                    'Kelas dengan frekuensi terbesar disebut kelas modus.', ['Memilih kelas dengan nilai terbesar.']) + ['bloom' => 'C2'];
            },
            'pd.ogive' => function () {
                $t = self::table();
                $i = self::r(0, count($t[3]) - 1);
                $fk = array_sum(array_slice($t[3], 0, $i + 1));

                return $this->sc('medium', self::render($t).'Pada ogive positif data tersebut, titik yang digambar di atas tepi atas kelas ke-'.($i + 1).' memiliki ordinat …', (string) $fk, [(string) $t[3][$i], (string) (array_sum($t[3]) - $fk + $t[3][$i]), (string) ($fk + 1)],
                    'Ordinat ogive positif = frekuensi kumulatif kurang dari tepi atas = '.$fk.'.', ['Ogive positif memakai f.k. kurang dari.', 'Jumlahkan frekuensi sampai kelas ke-'.($i + 1).'.'],
                    'Ogive positif naik, ogive negatif turun.', ['Memakai frekuensi kelas, bukan kumulatif.']) + ['bloom' => 'C3'];
            },
            'pd.fakta' => fn () => $this->factTf([
                ['Histogram adalah diagram batang yang batang-batangnya saling berimpit.', true, 'Batang berimpit karena memakai tepi kelas.', 'C1'],
                ['Poligon frekuensi dibuat dengan menghubungkan titik tengah puncak-puncak batang histogram.', true, 'Titik tengah kelas dihubungkan garis.', 'C1'],
                ['Ogive negatif disusun dari frekuensi kumulatif kurang dari.', false, 'Ogive negatif memakai frekuensi kumulatif lebih dari.', 'C2'],
                ['Jumlah frekuensi relatif seluruh kelas sama dengan 100%.', true, 'Semua data tercakup tepat sekali.', 'C2'],
                ['Ogive positif dan ogive negatif berpotongan pada absis yang sama dengan median.', true, 'Di titik itu f.k. kurang dari = f.k. lebih dari = n/2.', 'C4'],
                ['Panjang kelas sama dengan batas atas dikurangi batas bawah kelas yang sama.', false, 'Panjang kelas = tepi atas − tepi bawah.', 'C2'],
            ], 'Bedakan batas kelas, tepi kelas, dan titik tengah.', ['Tertukar istilah.']),
        ];
    }

    // ───────── Bab 2: Ukuran pemusatan ─────────
    private function fPemusatan(): array
    {
        return [
            'pm.rataan' => function () {
                $t = self::table();
                $m = self::mean($t);
                $x = self::mids($t);
                $sfx = array_sum(array_map(fn ($fi, $xi) => $fi * $xi, $t[3], $x));

                return $this->sc('medium', self::render($t).'Rata-rata data tersebut adalah …', self::d2($m), [self::d2(array_sum($x) / count($x)), self::d2($m + $t[2] / 2), self::d2($sfx / count($t[3]) / 10)],
                    'x̄ = Σfᵢxᵢ / Σfᵢ = '.self::num($sfx).' / '.array_sum($t[3]).' ≈ '.self::d2($m).'.', ['Tentukan titik tengah xᵢ tiap kelas.', 'Hitung fᵢxᵢ dan jumlahkan.', 'Bagi dengan banyak data.'],
                    'Rata-rata data kelompok memakai titik tengah sebagai wakil kelas.', ['Membagi dengan banyak kelas.']) + ['bloom' => 'C3'];
            },
            'pm.median' => function () {
                $t = self::table();
                [$me, $tb, $F, $f, $pos, $i] = self::loc($t, 0.5);

                return $this->sc('hard', self::render($t).'Median data tersebut adalah …', self::d2($me), [self::d2($me + 0.5), self::d2(self::mids($t)[$i]), self::d2($tb + $pos / $f * $t[2] / 4)],
                    'Kelas median ke-'.($i + 1).': Me = Tb + ((n/2 − F)/f)·p = '.self::num($tb).' + (('.self::num($pos).' − '.$F.')/'.$f.')·'.$t[2].' ≈ '.self::d2($me).'.', ['n/2 = '.self::num($pos).', tentukan kelas median lewat f.k.', 'Tb, F (f.k. sebelum kelas median), f, p.', 'Substitusi ke rumus.'],
                    'Median membagi data menjadi dua bagian sama banyak.', ['Memakai batas bawah, bukan tepi bawah.']) + ['bloom' => 'C3'];
            },
            'pm.modus' => function () {
                $t = self::table();
                [$mo, $tb, $d1, $d2, $i] = self::mode($t);

                return $this->sc('hard', self::render($t).'Modus data tersebut adalah …', self::d2($mo), [self::d2(self::mids($t)[$i]), self::d2($tb + $d2 / ($d1 + $d2) * $t[2]), self::d2($tb + $d1 / max(1, $d2) * $t[2] / 2)],
                    'Kelas modus ke-'.($i + 1).': Mo = Tb + (d₁/(d₁ + d₂))·p = '.self::num($tb).' + ('.$d1.'/'.($d1 + $d2).')·'.$t[2].' ≈ '.self::d2($mo).'.', ['Kelas modus = frekuensi terbesar.', 'd₁ = selisih dengan kelas sebelum, d₂ = selisih dengan kelas sesudah.', 'Substitusi.'],
                    'Modus condong ke kelas tetangga yang frekuensinya lebih besar.', ['Tertukar d₁ dan d₂.']) + ['bloom' => 'C3'];
            },
            'pm.kelas-median' => function () {
                $t = self::table();
                [, , , , $pos, $i] = self::loc($t, 0.5);
                $ans = self::lo($t[1], $t[2], $i).'–'.self::hi($t[1], $t[2], $i);
                $wrong = [];
                foreach ($t[3] as $j => $_) {
                    if ($j !== $i) {
                        $wrong[] = self::lo($t[1], $t[2], $j).'–'.self::hi($t[1], $t[2], $j);
                    }
                }
                shuffle($wrong);

                return $this->sc('medium', self::render($t).'Kelas yang memuat median adalah …', $ans, array_slice($wrong, 0, 3),
                    'Data ke-'.self::num($pos).' terletak pada kelas '.$ans.' (lihat frekuensi kumulatif).', ['Hitung n/2.', 'Susun frekuensi kumulatif.', 'Kelas pertama yang f.k.-nya ≥ n/2 adalah kelas median.'],
                    'Kelas median belum tentu kelas modus.', ['Memilih kelas di tengah tabel.']) + ['bloom' => 'C2'];
            },
            'pm.gabungan' => function () {
                $n1 = self::r(10, 40); $n2 = self::r(10, 40); $x1 = self::r(55, 90); $x2 = self::r(55, 90);
                if ($x1 === $x2) {
                    return null;
                }
                $g = ($n1 * $x1 + $n2 * $x2) / ($n1 + $n2);

                return $this->sc('medium', "Rata-rata nilai {$n1} siswa kelas XII-A adalah {$x1}, sedangkan rata-rata {$n2} siswa kelas XII-B adalah {$x2}. Rata-rata nilai gabungan kedua kelas adalah …", self::d2($g), [self::d2(($x1 + $x2) / 2), self::d2(($n1 * $x2 + $n2 * $x1) / ($n1 + $n2)), self::d2($g + 1)],
                    'x̄gab = (n₁x̄₁ + n₂x̄₂)/(n₁ + n₂) = ('.($n1 * $x1).' + '.($n2 * $x2).')/'.($n1 + $n2).' ≈ '.self::d2($g).'.', ['Kalikan setiap rata-rata dengan banyak datanya.', 'Jumlahkan, lalu bagi total data.'],
                    'Rata-rata gabungan tertimbang oleh banyak data.', ['Merata-ratakan dua rata-rata langsung.']) + ['bloom' => 'C3'];
            },
            'pm.frekuensi-hilang' => function () {
                $w = self::pick([5, 10]); $L = self::r(4, 8) * 10 + 1;
                $x = [$L + ($w - 1) / 2, $L + $w + ($w - 1) / 2, $L + 2 * $w + ($w - 1) / 2];
                $f1 = self::r(2, 8); $p = self::r(2, 10); $f3 = self::r(2, 8);
                $mean = ($f1 * $x[0] + $p * $x[1] + $f3 * $x[2]) / ($f1 + $p + $f3);
                $mean = round($mean, 2);
                if (abs(($f1 * $x[0] + $p * $x[1] + $f3 * $x[2]) / ($f1 + $p + $f3) - $mean) > 1e-9) {
                    return null;
                }
                $rows = [$L.'–'.($L + $w - 1).' | '.$f1, ($L + $w).'–'.($L + 2 * $w - 1).' | p', ($L + 2 * $w).'–'.($L + 3 * $w - 1).' | '.$f3];

                return $this->sc('hard', "Nilai | Frekuensi\n".implode("\n", $rows)."\nJika rata-rata data tersebut ".self::num($mean).', nilai p adalah …', (string) $p, [(string) ($p + 1), (string) ($p + 2), (string) max(1, $p - 1)],
                    'Σfx/Σf = x̄ → ('.self::num($f1 * $x[0]).' + '.self::num($x[1]).'p + '.self::num($f3 * $x[2]).')/('.($f1 + $f3).' + p) = '.self::num($mean).' → p = '.$p.'.', ['Tulis titik tengah setiap kelas.', 'Susun persamaan rata-rata.', 'Selesaikan persamaan linear dalam p.'],
                    'Rata-rata dapat dipakai untuk mencari data yang hilang.', ['Lupa menambahkan p pada penyebut.']) + ['bloom' => 'C4'];
            },
            'pm.transformasi' => function () {
                $m = self::r(50, 80); $a = self::r(2, 3); $b = self::r(-10, 10);
                if ($b === 0) {
                    return null;
                }

                return $this->sc('hard', "Rata-rata sekumpulan data adalah {$m}. Setiap data dikalikan {$a} kemudian ".($b > 0 ? "ditambah {$b}" : 'dikurangi '.(-$b)).'. Rata-rata data yang baru adalah …', (string) ($a * $m + $b), [(string) ($a * ($m + $b)), (string) ($m + $b), (string) ($a * $m)],
                    "x̄baru = {$a}·x̄ ".($b > 0 ? '+ '.$b : '− '.(-$b)).' = '.($a * $m + $b).'.', ['Operasi kali dan tambah pada semua data berlaku juga pada rata-rata.', 'Urutan operasi diperhatikan.'],
                    'Rata-rata ikut berubah sesuai operasi pada data.', ['Menambahkan dulu baru mengalikan.']) + ['bloom' => 'C4'];
            },
            'pm.fakta' => fn () => $this->factTf([
                ['Median data kelompok dapat ditaksir dari ogive positif pada ordinat n/2.', true, 'Absis titik dengan f.k. = n/2 adalah median.', 'C2'],
                ['Modus data kelompok selalu sama dengan titik tengah kelas modus.', false, 'Modus digeser oleh d₁ dan d₂.', 'C2'],
                ['Rata-rata sangat dipengaruhi data ekstrem (pencilan).', true, 'Semua nilai ikut dijumlahkan.', 'C4'],
                ['Untuk data yang miring dengan pencilan, median lebih mewakili daripada rata-rata.', true, 'Median tidak terpengaruh nilai ekstrem.', 'C5'],
                ['Jika semua data ditambah 5, mediannya tetap.', false, 'Median juga bertambah 5.', 'C4'],
            ], 'Pilih ukuran pemusatan sesuai sebaran data.', ['Menganggap modus = titik tengah.']),
        ];
    }

    // ───────── Bab 2: Ukuran letak dan penyebaran ─────────
    private function fPenyebaran(): array
    {
        return [
            'ps.kuartil' => function () {
                $t = self::table();
                $q = self::pick([1, 3]);
                [$v, $tb, $F, $f, $pos, $i] = self::loc($t, $q / 4);

                return $this->sc('hard', self::render($t)."Kuartil {$q} (Q{$q}) data tersebut adalah …", self::d2($v), [self::d2(self::loc($t, 0.5)[0]), self::d2(self::mids($t)[$i]), self::d2($v + $t[2] / 2)],
                    "Q{$q}: posisi {$q}n/4 = ".self::num($pos).', kelas ke-'.($i + 1).'; Q = '.self::num($tb).' + (('.self::num($pos).' − '.$F.')/'.$f.')·'.$t[2].' ≈ '.self::d2($v).'.', ["Hitung {$q}n/4.", 'Tentukan kelas kuartil dengan f.k.', 'Gunakan rumus ukuran letak.'],
                    'Kuartil memakai rumus yang serupa dengan median.', ['Memakai n/2 untuk semua kuartil.']) + ['bloom' => 'C3'];
            },
            'ps.hamparan' => function () {
                $t = self::table();
                $q1 = self::loc($t, 0.25)[0]; $q3 = self::loc($t, 0.75)[0];
                $sk = (bool) mt_rand(0, 1);
                $ans = $sk ? ($q3 - $q1) / 2 : $q3 - $q1;

                return $this->sc('hard', self::render($t).($sk ? 'Simpangan kuartil (jangkauan semiantarkuartil)' : 'Jangkauan antarkuartil (hamparan)').' data tersebut adalah …', self::d2($ans), [self::d2($sk ? $q3 - $q1 : ($q3 - $q1) / 2), self::d2($q3 + $q1), self::d2(count($t[3]) * $t[2])],
                    'Q₁ ≈ '.self::d2($q1).', Q₃ ≈ '.self::d2($q3).'; '.($sk ? 'Qd = ½(Q₃ − Q₁)' : 'H = Q₃ − Q₁').' ≈ '.self::d2($ans).'.', ['Hitung Q₁ dan Q₃.', $sk ? 'Kurangkan lalu bagi dua.' : 'Kurangkan.'],
                    'Hamparan menggambarkan sebaran 50% data di tengah.', ['Lupa membagi dua untuk simpangan kuartil.']) + ['bloom' => 'C4'];
            },
            'ps.jangkauan' => function () {
                $t = self::table();
                $k = count($t[3]);
                $ans = self::hi($t[1], $t[2], $k - 1) + 0.5 - (self::lo($t[1], $t[2], 0) - 0.5);

                return $this->sc('medium', self::render($t).'Jangkauan data (tepi atas kelas terakhir dikurangi tepi bawah kelas pertama) adalah …', self::num($ans), [self::num($ans - 1), self::num(self::mids($t)[$k - 1] - self::mids($t)[0]), self::num(max($t[3]) - min($t[3]))],
                    'J = '.self::num(self::hi($t[1], $t[2], $k - 1) + 0.5).' − '.self::num(self::lo($t[1], $t[2], 0) - 0.5).' = '.self::num($ans).'.', ['Tentukan tepi atas kelas terakhir.', 'Tentukan tepi bawah kelas pertama.', 'Kurangkan.'],
                    'Jangkauan hanya memakai dua nilai ekstrem.', ['Mengurangkan frekuensi.']) + ['bloom' => 'C3'];
            },
            'ps.ragam-tunggal' => function () {
                $n = self::r(5, 8);
                do {
                    $d = [];
                    for ($i = 0; $i < $n; $i++) {
                        $d[] = self::r(2, 15);
                    }
                } while (array_sum($d) % $n !== 0 || count(array_unique($d)) < 3);
                $m = intdiv(array_sum($d), $n);
                $ss = array_sum(array_map(fn ($v) => ($v - $m) ** 2, $d));
                $sb = (bool) mt_rand(0, 1);
                $ans = $sb ? self::rootFrac($ss, $n) : self::f($ss, $n, false);

                return $this->sc('hard', 'Diketahui data: '.implode(', ', $d).'. '.($sb ? 'Simpangan baku' : 'Ragam (varians)').' data tersebut adalah …', $ans, [$sb ? self::f($ss, $n, false) : self::rootFrac($ss, $n), self::f($ss, $n - 1, false), self::f(array_sum(array_map(fn ($v) => abs($v - $m), $d)), $n, false)],
                    "x̄ = {$m}; Σ(xᵢ − x̄)² = {$ss}; s² = {$ss}/{$n}".($sb ? "; s = √({$ss}/{$n}) = {$ans}." : " = {$ans}."), ['Hitung rata-rata.', 'Kuadratkan setiap simpangan dan jumlahkan.', 'Bagi dengan n'.($sb ? ', lalu tarik akar.' : '.')],
                    'Simpangan baku = akar ragam.', ['Lupa mengkuadratkan simpangan.']) + ['bloom' => 'C3'];
            },
            'ps.simpangan-rata' => function () {
                $n = self::r(5, 8);
                do {
                    $d = [];
                    for ($i = 0; $i < $n; $i++) {
                        $d[] = self::r(3, 20);
                    }
                } while (array_sum($d) % $n !== 0 || count(array_unique($d)) < 3);
                $m = intdiv(array_sum($d), $n);
                $sr = array_sum(array_map(fn ($v) => abs($v - $m), $d));

                return $this->sc('medium', 'Simpangan rata-rata dari data '.implode(', ', $d).' adalah …', self::f($sr, $n, false), [self::f(array_sum(array_map(fn ($v) => ($v - $m) ** 2, $d)), $n, false), '0', self::f($sr, $n - 1, false)],
                    "x̄ = {$m}; Σ|xᵢ − x̄| = {$sr}; SR = {$sr}/{$n} = ".self::f($sr, $n, false).'.', ['Hitung rata-rata.', 'Jumlahkan nilai mutlak simpangan.', 'Bagi n.'],
                    'Tanpa nilai mutlak, jumlah simpangan selalu nol.', ['Tidak memakai nilai mutlak sehingga hasilnya 0.']) + ['bloom' => 'C3'];
            },
            'ps.ragam-kelompok' => function () {
                $t = self::table(self::r(3, 4));
                $m = self::mean($t);
                $x = self::mids($t);
                $v = 0;
                foreach ($t[3] as $i => $fi) {
                    $v += $fi * ($x[$i] - $m) ** 2;
                }
                $v /= array_sum($t[3]);

                return $this->sc('hard', self::render($t).'Ragam (varians) data tersebut adalah …', self::d2($v), [self::d2(sqrt($v)), self::d2($v * array_sum($t[3]) / (array_sum($t[3]) - 1) + 0.01), self::d2($v / 2)],
                    'x̄ ≈ '.self::d2($m).'; s² = Σfᵢ(xᵢ − x̄)²/Σfᵢ ≈ '.self::d2($v).'.', ['Hitung titik tengah dan rata-rata.', 'Hitung fᵢ(xᵢ − x̄)².', 'Jumlahkan dan bagi n.'],
                    'Ragam data kelompok memakai titik tengah kelas.', ['Lupa mengalikan frekuensi.']) + ['bloom' => 'C3'];
            },
            'ps.transformasi' => function () {
                $s = self::r(2, 9); $a = self::r(2, 5); $b = self::r(1, 20);
                $what = self::pick(['sb', 'ragam']);
                $ans = $what === 'sb' ? $a * $s : $a * $a * $s * $s;

                return $this->sc('hard', "Simpangan baku sekumpulan data adalah {$s}. Setiap data dikalikan {$a} lalu ditambah {$b}. ".($what === 'sb' ? 'Simpangan baku' : 'Ragam').' data baru adalah …', (string) $ans, [(string) ($what === 'sb' ? $a * $s + $b : $a * $s * $s), (string) ($what === 'sb' ? $s + $b : $a * $a * $s * $s + $b), (string) ($what === 'sb' ? $s : $a * $s)],
                    'Penambahan konstanta tidak mengubah sebaran; perkalian dengan '.$a.' mengalikan simpangan baku dengan '.$a.($what === 'sb' ? '' : ' dan ragam dengan '.($a * $a)).'. Hasil: '.$ans.'.', ['Abaikan penambahan konstanta.', 'Kalikan sesuai faktor.'],
                    'Ukuran sebaran tidak berubah oleh pergeseran.', ['Ikut menambahkan konstanta.']) + ['bloom' => 'C5'];
            },
            'ps.desil' => function () {
                $t = self::table();
                $k = self::pick([1, 2, 3, 4, 6, 7, 8, 9]);
                [$v, $tb, $F, $f, $pos, $i] = self::loc($t, $k / 10);

                return $this->sc('hard', self::render($t)."Desil ke-{$k} (D{$k}) data tersebut adalah …", self::d2($v), [self::d2(self::loc($t, 0.5)[0]), self::d2($v + $t[2] / 2), self::d2(self::mids($t)[$i])],
                    "Posisi {$k}n/10 = ".self::num($pos).'; D = '.self::num($tb).' + (('.self::num($pos).' − '.$F.')/'.$f.')·'.$t[2].' ≈ '.self::d2($v).'.', ["Hitung {$k}n/10.", 'Tentukan kelas desil.', 'Gunakan rumus ukuran letak.'],
                    'Desil membagi data menjadi sepuluh bagian sama banyak.', ['Memakai n/4.']) + ['bloom' => 'C3'];
            },
            'ps.fakta' => fn () => $this->factTf([
                ['Simpangan baku selalu bernilai tidak negatif.', true, 'Simpangan baku adalah akar kuadrat ragam.', 'C1'],
                ['Jika semua data bernilai sama, ragamnya nol.', true, 'Semua simpangan bernilai nol.', 'C2'],
                ['Hamparan sama dengan Q₃ + Q₁.', false, 'Hamparan = Q₃ − Q₁.', 'C1'],
                ['Kelompok data dengan simpangan baku lebih kecil lebih homogen.', true, 'Data lebih rapat di sekitar rata-rata.', 'C5'],
                ['Ragam memiliki satuan yang sama dengan data.', false, 'Satuan ragam adalah kuadrat satuan data.', 'C4'],
                ['Q₂ sama dengan median.', true, 'Kuartil kedua membagi data menjadi dua bagian.', 'C1'],
            ], 'Kenali arti setiap ukuran penyebaran.', ['Tertukar ragam dan simpangan baku.']),
        ];
    }

    // ───────── Bab 3: utilitas pencacahan ─────────
    private static function fact(int $n): int
    {
        return $n <= 1 ? 1 : $n * self::fact($n - 1);
    }

    private static function P(int $n, int $r): int
    {
        $p = 1;
        for ($i = 0; $i < $r; $i++) {
            $p *= $n - $i;
        }

        return $p;
    }

    private static function C(int $n, int $r): int
    {
        return intdiv(self::P($n, $r), self::fact($r));
    }

    // ───────── Bab 3: Aturan pencacahan ─────────
    private function fPencacahan(): array
    {
        return [
            'pc.pakaian' => function () {
                $b = self::r(2, 8); $c = self::r(2, 6); $s = self::r(2, 5);

                return $this->sc('easy', self::nm()." memiliki {$b} kemeja, {$c} celana, dan {$s} pasang sepatu. Banyak cara ia berpakaian lengkap adalah …", (string) ($b * $c * $s), [(string) ($b + $c + $s), (string) ($b * $c + $s), (string) ($b * $c)],
                    "Aturan perkalian: {$b} × {$c} × {$s} = ".($b * $c * $s).'.', ['Setiap pilihan kemeja dapat dipasangkan dengan setiap celana dan sepatu.', 'Kalikan banyak pilihan.'],
                    'Pilihan berurutan yang saling melengkapi → aturan perkalian.', ['Menjumlahkan pilihan.']) + ['bloom' => 'C3'];
            },
            'pc.angka-beda' => function () {
                $dig = range(self::r(0, 1), self::r(5, 9));
                $k = count($dig); $len = self::r(3, 4);
                if ($len > $k) {
                    return null;
                }
                $zero = in_array(0, $dig, true);
                $ans = $zero ? ($k - 1) * self::P($k - 1, $len - 1) : self::P($k, $len);

                return $this->sc('medium', 'Dari angka-angka '.implode(', ', $dig)." akan disusun bilangan {$len} angka dengan angka-angka yang berbeda. Banyak bilangan yang dapat disusun adalah …", (string) $ans, [(string) self::P($k, $len), (string) ($k ** $len), (string) self::C($k, $len)],
                    ($zero ? "Angka pertama tidak boleh 0: ".($k - 1).' pilihan, sisanya P('.($k - 1).', '.($len - 1).')' : "P({$k}, {$len})").' = '.$ans.'.', ['Isi tempat dari kiri.', $zero ? 'Angka 0 tidak boleh di depan.' : 'Setiap angka dipakai sekali.', 'Kalikan banyak pilihan setiap tempat.'],
                    'Perhatikan syarat angka nol dan pengulangan.', ['Mengizinkan 0 di depan.']) + ['bloom' => $zero ? 'C4' : 'C3'];
            },
            'pc.angka-genap' => function () {
                $dig = [1, 2, 3, 4, 5, 6, 7, 8, 9];
                $dig = array_slice($dig, 0, self::r(5, 9));
                $k = count($dig); $len = 3;
                $even = count(array_filter($dig, fn ($d) => $d % 2 === 0));
                $rep = (bool) mt_rand(0, 1);
                $ans = $rep ? $even * $k * $k : $even * ($k - 1) * ($k - 2);
                $sifat = self::pick(['genap']);

                return $this->sc('hard', 'Dari angka '.implode(', ', $dig).' akan disusun bilangan tiga angka yang '.$sifat.($rep ? ' (angka boleh berulang)' : ' dengan angka berbeda').'. Banyak bilangan tersebut adalah …', (string) $ans, [(string) ($rep ? $k ** 3 : $k * ($k - 1) * ($k - 2)), (string) ($rep ? $even * ($k - 1) * ($k - 2) : $even * $k * $k), (string) ($even * $k)],
                    "Satuan harus genap: {$even} pilihan; ".($rep ? "puluhan dan ratusan masing-masing {$k}" : 'puluhan '.($k - 1).', ratusan '.($k - 2))." → {$ans}.", ['Mulai dari tempat yang bersyarat (satuan).', 'Isi tempat lainnya.', 'Kalikan.'],
                    'Isi dulu tempat yang paling dibatasi syarat.', ['Mengabaikan syarat genap.']) + ['bloom' => 'C4'];
            },
            'pc.rute' => function () {
                $a = self::r(2, 6); $b = self::r(2, 6); $c = self::r(1, 4);
                $kota = self::pick([['P', 'Q', 'R'], ['Bandung', 'Cirebon', 'Semarang'], ['Medan', 'Pematangsiantar', 'Parapat'], ['Makassar', 'Maros', 'Pangkep']]);

                return $this->sc('medium', "Dari {$kota[0]} ke {$kota[1]} ada {$a} jalan, dari {$kota[1]} ke {$kota[2]} ada {$b} jalan, dan ada {$c} jalan langsung dari {$kota[0]} ke {$kota[2]}. Banyak rute dari {$kota[0]} ke {$kota[2]} adalah …", (string) ($a * $b + $c), [(string) ($a * $b), (string) ($a + $b + $c), (string) ($a * $b * $c)],
                    "Lewat {$kota[1]}: {$a} × {$b} = ".($a * $b)."; langsung: {$c}; total ".($a * $b + $c).'.', ['Rute lewat kota tengah memakai aturan perkalian.', 'Rute alternatif dijumlahkan.'],
                    'Pilihan "atau" → jumlah; "lalu" → kali.', ['Mengalikan semuanya.']) + ['bloom' => 'C4'];
            },
            'pc.faktorial' => function () {
                $n = self::r(5, 10); $k = self::r(2, $n - 2);
                $ans = intdiv(self::fact($n), self::fact($k));

                return $this->sc('easy', "Nilai dari {$n}! : {$k}! adalah …", (string) $ans, [(string) self::fact($n - $k), (string) intdiv($n, $k), (string) intdiv(self::fact($n), self::fact($k + 1))],
                    "{$n}!/{$k}! = ".implode(' × ', range($n, $k + 1))." = {$ans}.", ['Tulis faktorial sebagai perkalian berurutan.', 'Coret faktor yang sama.'],
                    'n! = n × (n − 1)!', ['Membagi n dengan k lalu difaktorialkan.']) + ['bloom' => 'C1'];
            },
            'pc.pin' => function () {
                $len = self::r(3, 6); $huruf = self::r(0, 2);
                $ans = 26 ** $huruf * 10 ** ($len - $huruf);

                return $this->sc('medium', "Sebuah kode terdiri atas {$huruf} huruf (A–Z) diikuti ".($len - $huruf).' angka (0–9); huruf dan angka boleh berulang. Banyak kode yang mungkin adalah …', self::num($ans), [self::num(26 * $huruf + 10 * ($len - $huruf)), self::num(self::P(26, $huruf) * self::P(10, $len - $huruf)), self::num(36 ** $len)],
                    "26^{$huruf} × 10^".($len - $huruf).' = '.self::num($ans).'.', ['Setiap posisi huruf 26 pilihan.', 'Setiap posisi angka 10 pilihan.', 'Kalikan.'],
                    'Boleh berulang → setiap tempat memiliki pilihan penuh.', ['Memakai permutasi padahal boleh berulang.']) + ['bloom' => 'C3'];
            },
            'pc.diagram' => function () {
                $k = self::r(2, 4);
                $ans = 2 ** $k;

                return $this->sc('easy', "Sebuah koin dilempar {$k} kali. Banyak titik sampel yang terlihat pada diagram pohon adalah …", (string) $ans, [(string) (2 * $k), (string) ($k + 2), (string) ($k * $k)],
                    "Setiap lemparan 2 kemungkinan: 2^{$k} = {$ans}.", ['Gambar cabang untuk setiap lemparan.', 'Hitung ujung cabang.'],
                    'Diagram pohon memvisualkan aturan perkalian.', ['Menjumlahkan cabang.']) + ['bloom' => 'C2'];
            },
            'pc.fakta' => fn () => $this->factTf([
                ['0! = 1.', true, 'Definisi faktorial nol.', 'C1'],
                ['Aturan penjumlahan dipakai bila dua kegiatan dilakukan berurutan.', false, 'Berurutan → aturan perkalian; alternatif → penjumlahan.', 'C2'],
                ['5! = 120.', true, '5 × 4 × 3 × 2 × 1 = 120.', 'C1'],
                ['(n + 1)! = (n + 1) × n!.', true, 'Sifat rekursif faktorial.', 'C2'],
                ['Banyak bilangan 3 angka berbeda dari angka 1–5 lebih banyak daripada dengan angka boleh berulang.', false, '60 < 125.', 'C4'],
            ], 'Bedakan aturan penjumlahan dan perkalian.', ['Tertukar aturan.']),
        ];
    }

    // ───────── Bab 3: Permutasi ─────────
    private const WORDS = ['MATEMATIKA', 'STATISTIKA', 'KALIMANTAN', 'SULAWESI', 'PAPUA', 'BELAJAR', 'GURUKU', 'PELUANG', 'BANDUNG', 'SURABAYA', 'BOGOR', 'JAKARTA', 'MAKASSAR', 'PALEMBANG', 'KUKUSAN', 'SAPARUA', 'AMBON', 'TERNATE', 'LOMBOK', 'TIMIKA', 'KUPANG', 'MANADO', 'BATAM', 'PADANG', 'MATARAM'];

    private function fPermutasi(): array
    {
        return [
            'pm.npr' => function () {
                $n = self::r(5, 12); $r = self::r(2, 4);

                return $this->sc('easy', "Nilai P({$n}, {$r}) adalah …", self::num(self::P($n, $r)), [self::num(self::C($n, $r)), self::num($n ** $r), self::num(self::P($n, $r - 1))],
                    "P(n, r) = n!/(n − r)! = ".implode(' × ', range($n, $n - $r + 1)).' = '.self::num(self::P($n, $r)).'.', ['Gunakan rumus permutasi.', 'Kalikan r faktor menurun dari n.'],
                    'Permutasi memperhatikan urutan.', ['Membagi juga dengan r!.']) + ['bloom' => 'C1'];
            },
            'pm.pengurus' => function () {
                $n = self::r(6, 30); $jab = self::pick([['ketua', 'sekretaris'], ['ketua', 'wakil ketua', 'bendahara'], ['ketua', 'sekretaris', 'bendahara'], ['juara I', 'juara II', 'juara III']]);
                $r = count($jab);

                return $this->sc('medium', "Dari {$n} calon akan dipilih ".implode(', ', $jab).'. Jika tidak boleh rangkap, banyak susunan yang mungkin adalah …', self::num(self::P($n, $r)), [self::num(self::C($n, $r)), self::num($n ** $r), self::num($n * $r)],
                    "Jabatan berbeda → urutan penting: P({$n}, {$r}) = ".self::num(self::P($n, $r)).'.', ['Kenali bahwa posisi berbeda.', 'Gunakan permutasi.'],
                    'Jabatan berbeda menandakan permutasi.', ['Memakai kombinasi.']) + ['bloom' => 'C3'];
            },
            'pm.kata' => function () {
                $w = self::pick(self::WORDS);
                $cnt = count_chars($w, 1);
                $den = 1;
                $parts = [];
                foreach ($cnt as $ch => $c) {
                    if ($c > 1) {
                        $den *= self::fact($c);
                        $parts[] = chr($ch).' = '.$c;
                    }
                }
                $n = strlen($w);
                $ans = intdiv(self::fact($n), $den);

                return $this->sc('hard', "Banyak susunan huruf berbeda yang dapat dibentuk dari semua huruf pada kata \"{$w}\" adalah …", self::num($ans), [self::num(self::fact($n)), self::num(intdiv(self::fact($n), max(2, $den * 2))), self::num(self::fact($n - 1))],
                    "{$n} huruf".($parts ? ' dengan unsur sama ('.implode(', ', $parts).')' : ' semuanya berbeda').": {$n}!".($den > 1 ? '/('.$den.')' : '').' = '.self::num($ans).'.', ['Hitung banyak huruf.', 'Kelompokkan huruf yang sama.', 'Bagi n! dengan faktorial setiap kelompok.'],
                    'Permutasi dengan unsur sama: n!/(k₁!·k₂!·…).', ['Lupa membagi unsur yang sama.']) + ['bloom' => $den > 1 ? 'C4' : 'C3'];
            },
            'pm.siklis' => function () {
                $n = self::r(4, 10);
                $ctx = self::pick(['orang duduk mengelilingi meja bundar', 'kunci digantung pada gantungan berbentuk lingkaran', 'anak bergandengan membentuk lingkaran', 'peserta rapat duduk melingkar']);

                return $this->sc('medium', "Banyak cara {$n} {$ctx} adalah …", self::num(self::fact($n - 1)), [self::num(self::fact($n)), self::num(intdiv(self::fact($n - 1), 2)), self::num($n * ($n - 1))],
                    "Permutasi siklis: ({$n} − 1)! = ".self::num(self::fact($n - 1)).'.', ['Satu objek dijadikan patokan.', 'Sisanya disusun (n − 1)!.'],
                    'Pada lingkaran, rotasi dianggap susunan yang sama.', ['Memakai n!.']) + ['bloom' => 'C3'];
            },
            'pm.berdampingan' => function () {
                $n = self::r(4, 9);
                $sama = (bool) mt_rand(0, 1);
                $ans = $sama ? 2 * self::fact($n - 1) : self::fact($n) - 2 * self::fact($n - 1);
                $a = self::nm(); do { $b = self::nm(); } while ($b === $a);

                return $this->sc('hard', "{$n} orang termasuk {$a} dan {$b} akan duduk berjajar dalam satu baris. Banyak cara duduk jika {$a} dan {$b} ".($sama ? 'harus berdampingan' : 'tidak boleh berdampingan').' adalah …', self::num($ans), [self::num($sama ? self::fact($n - 1) : self::fact($n)), self::num($sama ? self::fact($n) - 2 * self::fact($n - 1) : 2 * self::fact($n - 1)), self::num(self::fact($n - 2))],
                    $sama ? "Anggap berdua satu unit: ({$n} − 1)! × 2! = ".self::num($ans).'.' : "Semua cara {$n}! dikurangi cara berdampingan 2 × ".($n - 1).'! = '.self::num($ans).'.', ['Gabungkan dua orang menjadi satu unit.', 'Ingat keduanya bisa bertukar tempat (×2).', $sama ? 'Hitung susunan unit.' : 'Gunakan komplemen.'],
                    'Syarat "tidak berdampingan" paling mudah lewat komplemen.', ['Lupa mengalikan 2.']) + ['bloom' => $sama ? 'C4' : 'C5'];
            },
            'pm.persamaan' => function () {
                $n = self::r(4, 15);
                $v = self::P($n, 2);

                return $this->sc('hard', "Jika P(n, 2) = {$v}, nilai n adalah …", (string) $n, [(string) ($n + 1), (string) ($n - 1), (string) intdiv($v, 2)],
                    "n(n − 1) = {$v} → n = {$n} (ambil nilai positif).", ['Tulis P(n, 2) = n(n − 1).', 'Selesaikan persamaan kuadrat.', 'Pilih n ≥ 2.'],
                    'Rumus permutasi dapat diubah menjadi persamaan.', ['Membagi dua seperti kombinasi.']) + ['bloom' => 'C4'];
            },
            'pm.fakta' => fn () => $this->factTf([
                ['P(n, n) = n!.', true, 'Semua unsur disusun.', 'C1'],
                ['P(n, r) selalu lebih kecil daripada C(n, r) untuk r ≥ 2.', false, 'P(n, r) = r!·C(n, r), jadi lebih besar.', 'C4'],
                ['Banyak susunan siklis n objek adalah (n − 1)!.', true, 'Satu objek dijadikan patokan.', 'C1'],
                ['Pada permutasi, susunan AB dan BA dianggap sama.', false, 'Urutan penting pada permutasi.', 'C2'],
                ['P(n, 1) = n.', true, 'Memilih dan menyusun satu dari n.', 'C2'],
            ], 'Permutasi = urutan diperhatikan.', ['Tertukar dengan kombinasi.']),
        ];
    }

    // ───────── Bab 3: Kombinasi ─────────
    private function fKombinasi(): array
    {
        return [
            'kb.ncr' => function () {
                $n = self::r(5, 15); $r = self::r(2, min(5, $n - 1));

                return $this->sc('easy', "Nilai C({$n}, {$r}) adalah …", self::num(self::C($n, $r)), [self::num(self::P($n, $r)), self::num(self::C($n, $r - 1)), self::num($n * $r)],
                    "C(n, r) = n!/(r!(n − r)!) = ".self::num(self::C($n, $r)).'.', ['Gunakan rumus kombinasi.', 'Sederhanakan faktorial.'],
                    'Kombinasi tidak memperhatikan urutan.', ['Lupa membagi r!.']) + ['bloom' => 'C1'];
            },
            'kb.tim' => function () {
                $n = self::r(6, 20); $r = self::r(2, 5);
                $ctx = self::pick(['wakil sekolah untuk lomba cerdas cermat', 'anggota tim piket', 'pemain inti tim bulu tangkis', 'perwakilan kelas untuk rapat OSIS']);

                return $this->sc('medium', "Dari {$n} siswa akan dipilih {$r} orang sebagai {$ctx}. Banyak cara memilih adalah …", self::num(self::C($n, $r)), [self::num(self::P($n, $r)), self::num($n ** $r), self::num(self::C($n, $r + 1))],
                    "Posisi tidak dibedakan → C({$n}, {$r}) = ".self::num(self::C($n, $r)).'.', ['Periksa apakah urutan penting.', 'Gunakan kombinasi.'],
                    'Kelompok tanpa jabatan → kombinasi.', ['Memakai permutasi.']) + ['bloom' => 'C3'];
            },
            'kb.salaman' => function () {
                $n = self::r(5, 40);

                return $this->sc('medium', "Dalam sebuah pertemuan, {$n} orang saling berjabat tangan satu kali dengan setiap orang lainnya. Banyak jabat tangan adalah …", self::num(self::C($n, 2)), [self::num($n * ($n - 1)), self::num($n * $n), self::num(self::C($n, 2) + $n)],
                    "C({$n}, 2) = {$n}·".($n - 1).'/2 = '.self::num(self::C($n, 2)).'.', ['Setiap jabat tangan melibatkan 2 orang.', 'AB = BA, jadi kombinasi.'],
                    'Jabat tangan, pertandingan setengah kompetisi → C(n, 2).', ['Lupa membagi 2.']) + ['bloom' => 'C3'];
            },
            'kb.diagonal' => function () {
                $n = self::r(5, 20);

                return $this->sc('medium', "Banyak diagonal pada segi-{$n} beraturan adalah …", self::num(intdiv($n * ($n - 3), 2)), [self::num(self::C($n, 2)), self::num($n * ($n - 3)), self::num(self::C($n, 2) + $n)],
                    "C({$n}, 2) − {$n} = ".self::num(intdiv($n * ($n - 3), 2)).'.', ['Hitung semua ruas antartitik sudut: C(n, 2).', 'Kurangi n sisi.'],
                    'Diagonal = ruas antartitik sudut yang bukan sisi.', ['Tidak mengurangi sisi.']) + ['bloom' => 'C4'];
            },
            'kb.campuran' => function () {
                $l = self::r(4, 9); $p = self::r(3, 8); $a = self::r(1, 3); $b = self::r(1, 3);

                return $this->sc('hard', "Sebuah panitia terdiri atas {$a} laki-laki dan {$b} perempuan dipilih dari {$l} laki-laki dan {$p} perempuan. Banyak cara membentuk panitia adalah …", self::num(self::C($l, $a) * self::C($p, $b)), [self::num(self::C($l, $a) + self::C($p, $b)), self::num(self::C($l + $p, $a + $b)), self::num(self::P($l, $a) * self::P($p, $b))],
                    "C({$l}, {$a}) × C({$p}, {$b}) = ".self::C($l, $a).' × '.self::C($p, $b).' = '.self::num(self::C($l, $a) * self::C($p, $b)).'.', ['Pilih laki-laki dan perempuan terpisah.', 'Kalikan hasilnya (aturan perkalian).'],
                    'Pemilihan bersyarat dipecah per kelompok.', ['Memilih dari gabungan tanpa syarat.']) + ['bloom' => 'C4'];
            },
            'kb.minimal' => function () {
                $n = self::r(6, 10); $r = self::r(3, 5); $wajib = self::r(1, 2);
                if ($n - $wajib < $r - $wajib) {
                    return null;
                }

                return $this->sc('hard', "Seorang siswa wajib mengerjakan {$r} dari {$n} soal. Jika soal nomor 1".($wajib === 2 ? ' dan 2' : '').' wajib dikerjakan, banyak pilihan soal adalah …', self::num(self::C($n - $wajib, $r - $wajib)), [self::num(self::C($n, $r)), self::num(self::C($n - $wajib, $r)), self::num(self::P($n - $wajib, $r - $wajib))],
                    "Sisa pilihan: C(".($n - $wajib).', '.($r - $wajib).') = '.self::num(self::C($n - $wajib, $r - $wajib)).'.', ['Soal wajib sudah pasti dipilih.', 'Pilih sisa soal dari sisa nomor.'],
                    'Unsur wajib dikeluarkan dulu dari perhitungan.', ['Tetap memilih dari semua soal.']) + ['bloom' => 'C4'];
            },
            'kb.binomial' => function () {
                $n = self::r(4, 9); $k = self::r(1, $n - 1); $a = self::r(1, 3); $b = self::r(1, 3);
                $coef = self::C($n, $k) * $a ** ($n - $k) * $b ** $k;

                return $this->sc('hard', "Koefisien x^".($n - $k)." y^{$k} pada penjabaran ({$a}x + {$b}y)^{$n} adalah …", self::num($coef), [self::num(self::C($n, $k)), self::num(self::C($n, $k) * $a ** $k * $b ** ($n - $k)), self::num(self::P($n, $k) * $a * $b)],
                    "Suku: C({$n}, {$k})·({$a}x)^".($n - $k)."·({$b}y)^{$k}; koefisien = ".self::C($n, $k)." × {$a}^".($n - $k)." × {$b}^{$k} = ".self::num($coef).'.', ['Gunakan teorema binomial.', 'Tentukan k dari pangkat y.', 'Kalikan koefisien.'],
                    'Koefisien binomial adalah kombinasi.', ['Lupa memangkatkan koefisien a dan b.']) + ['bloom' => 'C4'];
            },
            'kb.fakta' => fn () => $this->factTf([
                ['C(n, r) = C(n, n − r).', true, 'Memilih r sama dengan menyisakan n − r.', 'C2'],
                ['C(n, 0) = 0.', false, 'C(n, 0) = 1 (satu cara tidak memilih).', 'C1'],
                ['Pemilihan 3 pengurus OSIS tanpa jabatan merupakan kombinasi.', true, 'Urutan tidak penting.', 'C2'],
                ['C(n, r) = P(n, r)/r!.', true, 'Membagi susunan yang sama urutannya.', 'C2'],
                ['C(10, 3) = C(10, 7).', true, 'Sifat simetri kombinasi.', 'C3'],
            ], 'Kombinasi = kelompok tanpa urutan.', ['Tertukar dengan permutasi.']),
        ];
    }

    // ───────── Bab 3: Peluang kejadian majemuk / saling lepas ─────────
    private function fSalingLepas(): array
    {
        return [
            'sl.dadu-jumlah' => function () {
                $s1 = self::r(2, 12); do { $s2 = self::r(2, 12); } while ($s2 === $s1);
                $cnt = fn ($s) => 6 - abs($s - 7);
                $n = $cnt($s1) + $cnt($s2);

                return $this->sc('medium', "Dua dadu dilempar sekali. Peluang muncul jumlah mata dadu {$s1} atau {$s2} adalah …", self::f($n, 36, false), [self::f($cnt($s1) * $cnt($s2), 1296, false), self::f($n, 12, false), self::f(max(1, $n - 1), 36, false)],
                    "n(jumlah {$s1}) = ".$cnt($s1).", n(jumlah {$s2}) = ".$cnt($s2).'; saling lepas → P = '.$n.'/36 = '.self::f($n, 36, false).'.', ['Daftar pasangan untuk setiap jumlah.', 'Kejadian saling lepas: jumlahkan peluang.'],
                    'Saling lepas → P(A ∪ B) = P(A) + P(B).', ['Mengalikan peluang.']) + ['bloom' => 'C3'];
            },
            'sl.kelipatan' => function () {
                $N = self::r(20, 60); $a = self::r(2, 5); do { $b = self::r(3, 7); } while ($b === $a);
                $na = intdiv($N, $a); $nb = intdiv($N, $b); $l = intdiv($a * $b, self::gcd($a, $b)); $nab = intdiv($N, $l);
                $u = $na + $nb - $nab;

                return $this->sc('hard', "Sebuah bilangan dipilih acak dari 1 sampai {$N}. Peluang terpilih bilangan kelipatan {$a} atau kelipatan {$b} adalah …", self::f($u, $N, false), [self::f($na + $nb, $N, false), self::f($nab, $N, false), self::f($na * $nb, $N * $N, false)],
                    "n(A) = {$na}, n(B) = {$nb}, n(A ∩ B) = {$nab} (kelipatan {$l}); P = ({$na} + {$nb} − {$nab})/{$N} = ".self::f($u, $N, false).'.', ['Hitung kelipatan masing-masing.', 'Hitung irisan (kelipatan KPK).', 'P(A ∪ B) = P(A) + P(B) − P(A ∩ B).'],
                    'Kejadian tidak saling lepas → kurangi irisan.', ['Lupa mengurangi irisan.']) + ['bloom' => 'C4'];
            },
            'sl.kartu' => function () {
                [$a, $na] = self::pick([['kartu As', 4], ['kartu King', 4], ['kartu bergambar orang (J, Q, K)', 12], ['kartu bernomor 10', 4]]);
                [$b, $nb, $irisan] = self::pick([['kartu hati', 13, $na === 12 ? 3 : 1], ['kartu berwarna hitam', 26, $na === 12 ? 6 : 2], ['kartu wajik', 13, $na === 12 ? 3 : 1]]);
                $u = $na + $nb - $irisan;

                return $this->sc('hard', "Satu kartu diambil acak dari seperangkat kartu remi (52 kartu). Peluang terambil {$a} atau {$b} adalah …", self::f($u, 52, false), [self::f($na + $nb, 52, false), self::f($irisan, 52, false), self::f($na * $nb, 2704, false)],
                    "n(A) = {$na}, n(B) = {$nb}, n(A ∩ B) = {$irisan}; P = {$u}/52 = ".self::f($u, 52, false).'.', ['Hitung masing-masing kejadian.', 'Cari kartu yang termasuk keduanya.', 'Gunakan aturan penjumlahan umum.'],
                    'Periksa dulu apakah kedua kejadian dapat terjadi bersamaan.', ['Menganggap saling lepas.']) + ['bloom' => 'C4'];
            },
            'sl.komplemen' => function () {
                $k = self::r(2, 4);
                $ans = self::f(2 ** $k - 1, 2 ** $k, false);

                return $this->sc('medium', "Sebuah koin dilempar {$k} kali. Peluang muncul paling sedikit satu sisi angka adalah …", $ans, [self::f(1, 2 ** $k, false), self::f($k, 2 ** $k, false), self::f(1, 2, false)],
                    "P(tidak ada angka) = 1/".(2 ** $k)."; P = 1 − 1/".(2 ** $k)." = {$ans}.", ['"Paling sedikit satu" → gunakan komplemen.', 'Hitung peluang semua gambar.', 'Kurangkan dari 1.'],
                    'P(Aᶜ) = 1 − P(A).', ['Menghitung satu kasus saja.']) + ['bloom' => 'C4'];
            },
            'sl.harapan' => function () {
                $n = self::r(3, 30) * 10; [$e, $p, $q] = self::pick([['mata dadu prima', 3, 6], ['jumlah dua dadu 7', 6, 36], ['dua sisi gambar pada dua koin', 1, 4], ['mata dadu kelipatan 3', 2, 6], ['jumlah dua dadu 10', 3, 36]]);
                if (($n * $p) % $q !== 0) {
                    return null;
                }

                return $this->sc('easy', "Percobaan dilakukan {$n} kali. Frekuensi harapan muncul {$e} adalah …", (string) intdiv($n * $p, $q), [(string) intdiv($n, 2), (string) ($n * $p), (string) (intdiv($n * $p, $q) + $p)],
                    "Fh = n × P = {$n} × ".self::f($p, $q, false).' = '.intdiv($n * $p, $q).'.', ['Tentukan peluang kejadian.', 'Kalikan dengan banyak percobaan.'],
                    'Frekuensi harapan = n·P(A).', ['Memakai peluang yang salah.']) + ['bloom' => 'C3'];
            },
            'sl.kantong' => function () {
                $m = self::r(2, 8); $b = self::r(2, 8); $h = self::r(2, 8); $N = $m + $b + $h;
                if ($m === $b || $b === $h || $m === $h) {
                    return null;
                }

                return $this->sc('easy', "Sebuah kantong berisi {$m} kelereng merah, {$b} biru, dan {$h} hijau. Satu kelereng diambil acak. Peluang terambil merah atau hijau adalah …", self::f($m + $h, $N, false), [self::f($m * $h, $N * $N, false), self::f($m, $N, false), self::f($b, $N, false)],
                    "Saling lepas: ({$m} + {$h})/{$N} = ".self::f($m + $h, $N, false).'.', ['Satu kelereng tidak bisa merah sekaligus hijau.', 'Jumlahkan peluang.'],
                    'Kejadian dalam satu pengambilan yang berbeda warna saling lepas.', ['Mengalikan peluang.']) + ['bloom' => 'C3'];
            },
            'sl.fakta' => fn () => $this->factTf([
                ['Dua kejadian saling lepas jika A ∩ B = ∅.', true, 'Tidak dapat terjadi bersamaan.', 'C1'],
                ['Jika A dan B saling lepas, P(A ∩ B) = P(A)·P(B).', false, 'Untuk saling lepas, P(A ∩ B) = 0.', 'C2'],
                ['Pada pelemparan satu dadu, kejadian "muncul genap" dan "muncul prima" saling lepas.', false, 'Angka 2 genap dan prima.', 'C4'],
                ['Peluang suatu kejadian berada di antara 0 dan 1 (inklusif).', true, 'Aksioma peluang.', 'C1'],
                ['P(A ∪ B) = P(A) + P(B) − P(A ∩ B) berlaku untuk sembarang kejadian.', true, 'Rumus umum gabungan.', 'C2'],
            ], 'Periksa irisan sebelum menjumlahkan.', ['Menganggap semua kejadian saling lepas.']),
        ];
    }

    // ───────── Bab 3: Saling bebas dan bersyarat ─────────
    private function fBebasBersyarat(): array
    {
        return [
            'sb.dadu-koin' => function () {
                [$e1, $p1, $q1] = self::pick([['mata dadu genap', 3, 6], ['mata dadu prima', 3, 6], ['mata dadu lebih dari 4', 2, 6], ['mata dadu 6', 1, 6], ['mata dadu faktor 6', 4, 6]]);
                [$e2, $p2, $q2] = self::pick([['sisi gambar pada koin', 1, 2], ['dua sisi angka pada dua koin', 1, 4], ['minimal satu gambar pada dua koin', 3, 4]]);

                return $this->sc('medium', "Sebuah dadu dan koin dilempar bersamaan. Peluang muncul {$e1} dan {$e2} adalah …", self::f($p1 * $p2, $q1 * $q2, false), [self::f($p1 * $q2 + $p2 * $q1, $q1 * $q2, false), self::f($p1 + $p2, $q1 + $q2, false), self::f($p1, $q1 * $q2, false)],
                    'Saling bebas: '.self::f($p1, $q1, false).' × '.self::f($p2, $q2, false).' = '.self::f($p1 * $p2, $q1 * $q2, false).'.', ['Dadu dan koin tidak saling memengaruhi.', 'Kalikan peluang.'],
                    'Saling bebas → P(A ∩ B) = P(A)·P(B).', ['Menjumlahkan peluang.']) + ['bloom' => 'C3'];
            },
            'sb.tanpa-kembali' => function () {
                $m = self::r(3, 9); $p = self::r(2, 8); $N = $m + $p;
                $c1 = self::pick(['merah', 'putih']);
                $k = $c1 === 'merah' ? $m : $p;

                return $this->sc('hard', "Sebuah kotak berisi {$m} bola merah dan {$p} bola putih. Diambil dua bola satu per satu tanpa pengembalian. Peluang kedua bola berwarna {$c1} adalah …", self::f($k * ($k - 1), $N * ($N - 1), false), [self::f($k * $k, $N * $N, false), self::f($k * ($k - 1), $N * $N, false), self::f($k, $N, false)],
                    'P = '.$k.'/'.$N.' × '.($k - 1).'/'.($N - 1).' = '.self::f($k * ($k - 1), $N * ($N - 1), false).'.', ['Peluang pengambilan pertama.', 'Tanpa pengembalian: isi kotak berkurang.', 'Kalikan (peluang bersyarat).'],
                    'Tanpa pengembalian → kejadian kedua bersyarat pada yang pertama.', ['Menganggap dikembalikan.']) + ['bloom' => 'C4'];
            },
            'sb.dengan-kembali' => function () {
                $m = self::r(2, 9); $p = self::r(2, 9); $N = $m + $p;

                return $this->sc('medium', "Kotak berisi {$m} bola merah dan {$p} bola putih. Diambil satu bola, dicatat warnanya, lalu dikembalikan; kemudian diambil lagi satu bola. Peluang terambil merah lalu putih adalah …", self::f($m * $p, $N * $N, false), [self::f($m * $p, $N * ($N - 1), false), self::f($m + $p, $N * $N, false), self::f(2 * $m * $p, $N * $N, false)],
                    'Dengan pengembalian (saling bebas): '.$m.'/'.$N.' × '.$p.'/'.$N.' = '.self::f($m * $p, $N * $N, false).'.', ['Isi kotak tetap.', 'Kalikan peluang.'],
                    'Pengembalian membuat kejadian saling bebas.', ['Mengurangi isi kotak.']) + ['bloom' => 'C3'];
            },
            'sb.bersyarat-tabel' => function () {
                $a = self::r(5, 20); $b = self::r(5, 20); $c = self::r(5, 20); $d = self::r(5, 20);
                $who = self::pick([['laki-laki', 'perempuan', 'menyukai olahraga', 'tidak menyukai olahraga'], ['kelas XII IPA', 'kelas XII IPS', 'mengikuti bimbel', 'tidak mengikuti bimbel']]);

                return $this->sc('hard', "Data siswa:\n| {$who[2]} | {$who[3]}\n{$who[0]} | {$a} | {$b}\n{$who[1]} | {$c} | {$d}\nSeorang siswa dipilih acak dan diketahui {$who[0]}. Peluang ia {$who[2]} adalah …", self::f($a, $a + $b, false), [self::f($a, $a + $b + $c + $d, false), self::f($a, $a + $c, false), self::f($b, $a + $b, false)],
                    "P(A | B) = n(A ∩ B)/n(B) = {$a}/".($a + $b).' = '.self::f($a, $a + $b, false).'.', ['Ruang sampel menyempit menjadi '.$who[0].'.', 'Ambil yang '.$who[2].' di antaranya.'],
                    'Peluang bersyarat memakai ruang sampel yang diketahui.', ['Membagi dengan seluruh siswa.']) + ['bloom' => 'C4'];
            },
            'sb.rumus' => function () {
                $pb = self::r(2, 9); $pab = self::r(1, $pb - 1);

                return $this->sc('medium', 'Diketahui P(B) = '.self::f($pb, 10, false).' dan P(A ∩ B) = '.self::f($pab, 10, false).'. Nilai P(A | B) adalah …', self::f($pab, $pb, false), [self::f($pab * $pb, 100, false), self::f($pb, 10, false), self::f($pb - $pab, 10, false)],
                    'P(A | B) = P(A ∩ B)/P(B) = '.self::f($pab, 10, false).' : '.self::f($pb, 10, false).' = '.self::f($pab, $pb, false).'.', ['Gunakan definisi peluang bersyarat.', 'Bagi.'],
                    'P(A | B) = P(A ∩ B)/P(B).', ['Mengalikan.']) + ['bloom' => 'C3'];
            },
            'sb.uji-bebas' => function () {
                $pa = self::r(1, 9); $pb = self::r(1, 9); $bebas = (bool) mt_rand(0, 1);
                $pab = $bebas ? $pa * $pb : $pa * $pb + self::pick([-1, 1]) * self::r(1, 5);
                if ($pab <= 0 || $pab >= 100) {
                    return null;
                }

                return $this->tf('hard', 'Pernyataan: Jika P(A) = '.self::f($pa, 10, false).', P(B) = '.self::f($pb, 10, false).', dan P(A ∩ B) = '.self::f($pab, 100, false).', maka A dan B saling bebas.', $bebas,
                    ($bebas ? 'Benar. ' : 'Salah. ').'P(A)·P(B) = '.self::f($pa * $pb, 100, false).($bebas ? ' = ' : ' ≠ ').'P(A ∩ B).', ['Hitung P(A)·P(B).', 'Bandingkan dengan P(A ∩ B).'],
                    'Uji saling bebas dengan membandingkan hasil kali peluang.', ['Menganggap saling bebas sama dengan saling lepas.']) + ['bloom' => 'C5'];
            },
            'sb.tes' => function () {
                $k = self::r(2, 4); $p = self::pick([[1, 2], [2, 3], [3, 4], [4, 5], [1, 3], [3, 5]]);

                return $this->sc('hard', 'Peluang '.self::nm().' menjawab benar sebuah soal adalah '.self::f($p[0], $p[1], false).". Jika ia mengerjakan {$k} soal secara terpisah, peluang semua jawabannya benar adalah …", self::f($p[0] ** $k, $p[1] ** $k, false), [self::f($k * $p[0], $k * $p[1], false), self::f($p[0], $p[1] ** $k, false), self::f(1, $p[1] ** $k, false)],
                    'Saling bebas: ('.self::f($p[0], $p[1], false).")^{$k} = ".self::f($p[0] ** $k, $p[1] ** $k, false).'.', ['Setiap soal tidak saling memengaruhi.', 'Kalikan peluang sebanyak '.$k.' kali.'],
                    'Pengulangan percobaan bebas → pangkat peluang.', ['Menjumlahkan peluang.']) + ['bloom' => 'C3'];
            },
            'sb.fakta' => fn () => $this->factTf([
                ['Dua kejadian saling bebas jika terjadinya satu kejadian tidak memengaruhi peluang kejadian lain.', true, 'Definisi saling bebas.', 'C1'],
                ['Kejadian saling lepas dengan peluang positif pasti saling bebas.', false, 'Jika A terjadi, B pasti tidak terjadi; jadi saling memengaruhi.', 'C5'],
                ['Pengambilan tanpa pengembalian menghasilkan kejadian bersyarat.', true, 'Isi berubah setelah pengambilan pertama.', 'C2'],
                ['Jika A dan B saling bebas, maka P(A | B) = P(A).', true, 'Informasi B tidak mengubah peluang A.', 'C4'],
                ['P(A | B) selalu sama dengan P(B | A).', false, 'Penyebutnya berbeda: P(B) dan P(A).', 'C4'],
            ], 'Bedakan saling bebas dan saling lepas.', ['Tertukar konsep.']),
        ];
    }

    // ───────── Bab 4: Kekongruenan ─────────
    private function fKongruen(): array
    {
        return [
            'kg.kriteria' => function () {
                $s1 = self::r(4, 15); $s2 = self::r(4, 15); $s3 = self::r(abs($s1 - $s2) + 1, $s1 + $s2 - 1); $u1 = self::r(30, 80); $u2 = self::r(30, 80);
                $cases = [
                    ["AB = PQ = {$s1} cm, BC = QR = {$s2} cm, dan AC = PR = {$s3} cm", 'kongruen (sisi-sisi-sisi)'],
                    ["AB = PQ = {$s1} cm, ∠B = ∠Q = {$u1}°, dan BC = QR = {$s2} cm", 'kongruen (sisi-sudut-sisi)'],
                    ["∠A = ∠P = {$u1}°, AB = PQ = {$s1} cm, dan ∠B = ∠Q = {$u2}°", 'kongruen (sudut-sisi-sudut)'],
                    ["∠A = ∠P = {$u1}°, ∠B = ∠Q = {$u2}°, dan BC = QR = {$s2} cm", 'kongruen (sudut-sudut-sisi)'],
                    ["∠A = ∠P = {$u1}°, ∠B = ∠Q = {$u2}°, dan ∠C = ∠R = ".(180 - $u1 - $u2).'°', 'belum tentu kongruen'],
                    ["AB = PQ = {$s1} cm, BC = QR = {$s2} cm, dan ∠A = ∠P = {$u1}° (sudut tidak diapit)", 'belum tentu kongruen'],
                ];
                if ($u1 + $u2 >= 170) {
                    return null;
                }
                [$info, $ans] = self::pick($cases);
                $all = ['kongruen (sisi-sisi-sisi)', 'kongruen (sisi-sudut-sisi)', 'kongruen (sudut-sisi-sudut)', 'kongruen (sudut-sudut-sisi)', 'belum tentu kongruen'];
                $wrong = array_values(array_diff($all, [$ans, 'belum tentu kongruen']));
                shuffle($wrong);

                return $this->sc('hard', "Pada △ABC dan △PQR diketahui {$info}. Kesimpulan yang tepat adalah kedua segitiga …", $ans, array_slice($wrong, 0, 3),
                    'Kriteria: '.$ans.'.', ['Cocokkan unsur yang sama: sisi atau sudut.', 'Periksa urutan (apakah sudut diapit sisi).', 'SSS, SAS, ASA, AAS menjamin kongruen; AAA dan SSA tidak.'],
                    'Hafalkan empat syarat kongruen dan dua yang tidak cukup.', ['Menganggap tiga sudut sama sudah cukup.']) + ['bloom' => 'C4'];
            },
            'kg.sudut' => function () {
                $a = self::r(30, 90); $b = self::r(30, 100);
                if ($a + $b >= 170) {
                    return null;
                }

                return $this->sc('medium', "△ABC ≅ △KLM dengan A ↔ K, B ↔ L, C ↔ M. Jika ∠A = {$a}° dan ∠L = {$b}°, besar ∠C adalah …", (180 - $a - $b).'°', [(180 - $a).'°', (180 - $b).'°', abs($a - $b).'°'],
                    "∠B = ∠L = {$b}°; ∠C = 180° − {$a}° − {$b}° = ".(180 - $a - $b).'°.', ['Sudut bersesuaian sama besar.', 'Jumlah sudut segitiga 180°.'],
                    'Gunakan korespondensi titik dengan teliti.', ['Salah memasangkan sudut.']) + ['bloom' => 'C3'];
            },
            'kg.aljabar' => function () {
                $x = self::r(2, 12); $a = self::r(2, 5); $b = self::r(-5, 9); $c = self::r(2, 6);
                $side = $a * $x + $b;
                if ($side <= 0) {
                    return null;
                }
                $d = $side - $c * ($x - 1);

                return $this->sc('medium', "△DEF ≅ △STU dengan DE = ST. Jika DE = (".$a.'x '.($b >= 0 ? '+ '.$b : '− '.(-$b)).") cm dan ST = ({$c}x ".($d >= 0 ? '+ '.$d : '− '.(-$d)).') cm, panjang DE adalah …', $side.' cm', [$x.' cm', ($side + $a).' cm', ($c * $x).' cm'],
                    "{$a}x ".($b >= 0 ? '+ '.$b : '− '.(-$b))." = {$c}x ".($d >= 0 ? '+ '.$d : '− '.(-$d))." → x = ".$x."; DE = {$side} cm.", ['Sisi bersesuaian sama panjang.', 'Selesaikan persamaan linear.', 'Substitusi x.'],
                    'Jangan berhenti di nilai x; yang ditanya panjang sisi.', ['Menjawab nilai x.']) + ['bloom' => 'C3'];
            },
            'kg.jajargenjang' => function () {
                $a = self::r(40, 130); $s = self::r(4, 20);
                $what = self::pick(['sudut', 'sisi']);

                return $this->sc('medium', "Jajargenjang ABCD dibagi diagonal AC menjadi △ABC dan △CDA yang kongruen. Jika ∠ABC = {$a}° dan AB = {$s} cm, ".($what === 'sudut' ? 'besar ∠CDA' : 'panjang CD').' adalah …', $what === 'sudut' ? $a.'°' : $s.' cm', $what === 'sudut' ? [(180 - $a).'°', (360 - 2 * $a).'°', intdiv($a, 2).'°'] : [(2 * $s).' cm', intdiv($s, 2).' cm', ($s + 2).' cm'],
                    '△ABC ≅ △CDA (S-S-S), sehingga '.($what === 'sudut' ? "∠CDA = ∠ABC = {$a}°" : "CD = AB = {$s} cm").'.', ['Tentukan pasangan bersesuaian.', 'Gunakan sifat kongruen.'],
                    'Diagonal jajargenjang membentuk dua segitiga kongruen.', ['Memakai sudut berpelurus.']) + ['bloom' => 'C3'];
            },
            'kg.koordinat' => function () {
                $x1 = self::r(-6, 6); $y1 = self::r(-6, 6); $dx = self::r(1, 6); $dy = self::r(1, 6);
                $t = self::pick(['dicerminkan terhadap sumbu-y', 'ditranslasikan oleh (3, −2)', 'dirotasi 90° terhadap O', 'dicerminkan terhadap garis y = x']);
                $ans = self::rootFrac($dx * $dx + $dy * $dy, 1);

                return $this->sc('medium', 'Segmen AB dengan A('.self::num($x1).', '.self::num($y1).') dan B('.self::num($x1 + $dx).', '.self::num($y1 + $dy).") {$t} menjadi A′B′. Panjang A′B′ adalah …", $ans.' satuan', [self::rootFrac($dx * $dx + $dy * $dy, 4).' satuan', ($dx + $dy).' satuan', self::rootFrac(2 * ($dx * $dx + $dy * $dy), 1).' satuan'],
                    "Transformasi isometri mempertahankan panjang: A′B′ = AB = √({$dx}² + {$dy}²) = {$ans}.", ['Refleksi, translasi, dan rotasi adalah isometri.', 'Hitung panjang AB.'],
                    'Bayangan isometri kongruen dengan aslinya.', ['Menghitung ulang dengan koordinat bayangan yang salah.']) + ['bloom' => 'C4'];
            },
            'kg.layang' => function () {
                $a = self::r(50, 140); $b = self::r(30, 120);
                if ($a + $b >= 340 || 360 - $a - $b <= 0 || (360 - $a - $b) % 2 !== 0) {
                    return null;
                }
                $c = intdiv(360 - $a - $b, 2);

                return $this->sc('hard', "Layang-layang PQRS dengan PQ = PS dan RQ = RS. Jika ∠QPS = {$a}° dan ∠QRS = {$b}°, besar ∠PQR adalah …", $c.'°', [(180 - $a).'°', (360 - $a - $b).'°', (180 - $b).'°'],
                    "△PQR ≅ △PSR (S-S-S) sehingga ∠PQR = ∠PSR = (360° − {$a}° − {$b}°)/2 = {$c}°.", ['Diagonal PR membagi layang-layang menjadi dua segitiga kongruen.', 'Jumlah sudut segi empat 360°.', 'Bagi dua.'],
                    'Kekongruenan menjelaskan sifat simetri layang-layang.', ['Lupa membagi dua.']) + ['bloom' => 'C4'];
            },
            'kg.bukti' => function () {
                $s = self::pick([
                    ['Pada segitiga sama kaki ABC (AB = AC), garis tinggi AD membuat △ABD ≅ △ACD.', true, 'AB = AC, AD = AD, dan ∠ADB = ∠ADC = 90° (sisi miring-sisi siku-siku).', 'C5'],
                    ['Jika dua segitiga memiliki keliling sama, keduanya pasti kongruen.', false, 'Keliling sama tidak menjamin ketiga sisi sama.', 'C5'],
                    ['Dua persegi dengan diagonal sama panjang pasti kongruen.', true, 'Diagonal menentukan panjang sisi persegi.', 'C4'],
                    ['Dua belah ketupat dengan sisi sama panjang pasti kongruen.', false, 'Sudutnya dapat berbeda.', 'C5'],
                    ['Dua lingkaran dengan jari-jari sama kongruen.', true, 'Bentuk dan ukuran sama.', 'C2'],
                    ['Dua segitiga siku-siku dengan sisi miring dan satu sisi siku-siku sama panjang pasti kongruen.', true, 'Kriteria sisi miring-sisi siku-siku (setara S-S-S via Pythagoras).', 'C4'],
                    ['Diagonal persegi panjang membaginya menjadi empat segitiga yang semuanya kongruen.', false, 'Hanya pasangan berhadapan yang kongruen (kecuali persegi).', 'C5'],
                    ['Translasi menghasilkan bangun yang kongruen dengan bangun semula.', true, 'Translasi termasuk transformasi isometri.', 'C2'],
                    ['Dilatasi dengan faktor 2 menghasilkan bangun yang kongruen.', false, 'Dilatasi mengubah ukuran, hanya sebangun.', 'C2'],
                ]);

                return $this->tf('medium', 'Pernyataan: '.$s[0], $s[1], ($s[1] ? 'Benar. ' : 'Salah. ').$s[2], [$s[2]], 'Uji pernyataan dengan syarat kongruen.', ['Membuat kesimpulan dari satu ukuran.']) + ['bloom' => $s[3]];
            },
        ];
    }

    // ───────── Bab 4: Kesebangunan ─────────
    private function fSebangun(): array
    {
        return [
            'ks.bayangan' => function () {
                $t = self::r(12, 20) / 10; $bt = self::r(8, 30) / 10; $bp = self::r(30, 200) / 10;
                $h = round($t * $bp / $bt, 2);
                if (abs($t * $bp / $bt - $h) > 1e-9) {
                    return null;
                }
                $nm = self::nm();

                return $this->sc('medium', "Pada saat yang sama, {$nm} yang tingginya ".self::num($t).' m memiliki bayangan '.self::num($bt).' m, sedangkan sebuah tiang memiliki bayangan '.self::num($bp).' m. Tinggi tiang adalah …', self::num($h).' m', [self::num(round($bt * $bp / $t, 2)).' m', self::num(round($bp - $bt + $t, 2)).' m', self::num(round($t * $bt / $bp, 2)).' m'],
                    'Segitiga sebangun: t/'.self::num($t).' = '.self::num($bp).'/'.self::num($bt).' → t = '.self::num($h).' m.', ['Sinar matahari sejajar → segitiga sebangun.', 'Susun perbandingan tinggi : bayangan.', 'Selesaikan.'],
                    'Perbandingan tinggi dengan bayangan sama untuk benda-benda pada saat yang sama.', ['Membalik perbandingan.']) + ['bloom' => 'C3'];
            },
            'ks.proyeksi' => function () {
                $ad = self::r(1, 12); $db = self::r(1, 12);
                $what = self::pick(['CD', 'AC', 'BC']);
                $sq = ['CD' => $ad * $db, 'AC' => $ad * ($ad + $db), 'BC' => $db * ($ad + $db)][$what];
                $ans = self::rootFrac($sq, 1).' cm';
                $wrong = array_map(fn ($v) => self::rootFrac($v, 1).' cm', array_diff([$ad * $db, $ad * ($ad + $db), $db * ($ad + $db), $ad * $ad + $db * $db], [$sq]));

                return ['media' => self::img(Svg::plane(['A' => [0, 0], 'B' => [$ad + $db, 0], 'D' => [$ad, 0], 'C' => [$ad, sqrt($ad * $db)]], [['A', 'B'], ['A', 'C'], ['B', 'C']], [['C', 'D']], ['AD' => $ad.' cm', 'DB' => $db.' cm'], 'C', 'Segitiga ABC siku-siku di C dengan garis tinggi CD'), "Segitiga ABC siku-siku di C, CD garis tinggi, AD = {$ad} cm, DB = {$db} cm.")] + $this->sc('hard', "△ABC siku-siku di C dan CD garis tinggi ke sisi AB. Jika AD = {$ad} cm dan DB = {$db} cm, panjang {$what} adalah …", $ans, array_values($wrong),
                    ['CD' => 'CD² = AD·DB', 'AC' => 'AC² = AD·AB', 'BC' => 'BC² = DB·AB'][$what]." = {$sq}, jadi {$what} = {$ans}.", ['△ADC ∼ △CDB ∼ △ACB.', 'Turunkan rumus proyeksi dari perbandingan.', 'Substitusi.'],
                    'Garis tinggi ke hipotenusa menghasilkan tiga segitiga sebangun.', ['Memakai Pythagoras dengan sisi yang salah.']) + ['bloom' => 'C4'];
            },
            'ks.sejajar' => function () {
                $ad = self::r(2, 10); $db = self::r(1, 10); $de = self::r(2, 12);
                $bc = $de * ($ad + $db) / $ad;

                return ['media' => self::img(Svg::plane(['A' => [3, 6], 'B' => [0, 0], 'C' => [8, 0], 'D' => [3 - 3 * $ad / ($ad + $db), 6 - 6 * $ad / ($ad + $db)], 'E' => [3 + 5 * $ad / ($ad + $db), 6 - 6 * $ad / ($ad + $db)]], [['A', 'B'], ['A', 'C'], ['B', 'C']], [['D', 'E']], ['AD' => $ad.' cm', 'DB' => $db.' cm', 'DE' => $de.' cm'], null, 'Segitiga ABC dengan DE sejajar BC'), "Segitiga ABC dengan DE sejajar BC; AD = {$ad} cm, DB = {$db} cm, DE = {$de} cm.")] + $this->sc('medium', "Pada △ABC, DE ∥ BC dengan D pada AB dan E pada AC. Jika AD = {$ad} cm, DB = {$db} cm, dan DE = {$de} cm, panjang BC adalah …", self::num(round($bc, 2)).' cm', [self::num(round($de * $db / $ad, 2)).' cm', self::num(round($de * $ad / ($ad + $db), 2)).' cm', self::num($de + $db).' cm'],
                    "△ADE ∼ △ABC: DE/BC = AD/AB → BC = {$de} × ".($ad + $db)."/{$ad} = ".self::num(round($bc, 2)).' cm.', ['AB = AD + DB.', 'Gunakan perbandingan sisi bersesuaian.'],
                    'Pakai seluruh sisi AB, bukan DB.', ['Membandingkan dengan DB.']) + ['bloom' => 'C3'];
            },
            'ks.trapesium' => function () {
                $a = self::r(4, 12); $b = $a + self::r(2, 12); $m = self::r(1, 5); $n = self::r(1, 5);
                $ef = ($a * $n + $b * $m) / ($m + $n);

                return ['media' => self::img(Svg::plane(['D' => [2, 4], 'C' => [2 + $a, 4], 'A' => [0, 0], 'B' => [$b, 0], 'E' => [2 - 2 * $m / ($m + $n), 4 - 4 * $m / ($m + $n)], 'F' => [2 + $a + ($b - 2 - $a) * $m / ($m + $n), 4 - 4 * $m / ($m + $n)]], [['A', 'B'], ['B', 'C'], ['C', 'D'], ['D', 'A']], [['E', 'F']], ['DC' => $a.' cm', 'AB' => $b.' cm'], null, 'Trapesium ABCD dengan EF sejajar AB'), "Trapesium ABCD, DC = {$a} cm, AB = {$b} cm, EF sejajar AB dengan DE : EA = {$m} : {$n}.")] + $this->sc('hard', "Trapesium ABCD dengan AB ∥ DC, DC = {$a} cm, dan AB = {$b} cm. Garis EF sejajar AB dengan E pada AD dan F pada BC sehingga DE : EA = {$m} : {$n}. Panjang EF adalah …", self::num(round($ef, 2)).' cm', [self::num(round(($a + $b) / 2, 2)).' cm', self::num(round(($a * $m + $b * $n) / ($m + $n), 2)).' cm', self::num($b - $a).' cm'],
                    "EF = (DC·EA + AB·DE)/(DE + EA) = ({$a}·{$n} + {$b}·{$m})/".($m + $n).' = '.self::num(round($ef, 2)).' cm.', ['Tarik garis bantu dari D sejajar BC.', 'Gunakan kesebangunan segitiga kecil.', 'Jumlahkan bagian-bagian EF.'],
                    'Rumus EF diturunkan dari kesebangunan.', ['Memakai rata-rata sisi sejajar padahal perbandingan tidak 1 : 1.']) + ['bloom' => 'C4'];
            },
            'ks.luas' => function () {
                $p = self::r(1, 5); $q = self::r(2, 7);
                if ($p >= $q) {
                    return null;
                }
                $L = self::r(2, 20) * $p * $p;
                $vol = (bool) mt_rand(0, 1);

                return $vol
                    ? $this->sc('hard', "Dua tabung sebangun dengan perbandingan jari-jari {$p} : {$q}. Jika volume tabung kecil ".($L * $p).' cm³, volume tabung besar adalah …', self::num(intdiv($L * $p * $q ** 3, $p ** 3)).' cm³', [self::num(intdiv($L * $p * $q, $p)).' cm³', self::num(intdiv($L * $p * $q * $q, $p * $p)).' cm³', self::num($L * $p + $q).' cm³'],
                        "Perbandingan volume = k³ = ({$q}/{$p})³; V = ".($L * $p).' × '.($q ** 3).'/'.($p ** 3).' = '.self::num(intdiv($L * $p * $q ** 3, $p ** 3)).' cm³.', ['Faktor skala k = '.$q.'/'.$p.'.', 'Volume berskala k³.'],
                        'Panjang ∝ k, luas ∝ k², volume ∝ k³.', ['Memakai k atau k².']) + ['bloom' => 'C5']
                    : $this->sc('hard', "Dua segitiga sebangun dengan perbandingan sisi {$p} : {$q}. Jika luas segitiga kecil {$L} cm², luas segitiga besar adalah …", self::num(intdiv($L * $q * $q, $p * $p)).' cm²', [self::num(intdiv($L * $q, $p)).' cm²', self::num(intdiv($L * $q ** 3, $p ** 3)).' cm²', self::num($L + $q - $p).' cm²'],
                        "Perbandingan luas = k² = ({$q}/{$p})²; L = {$L} × ".($q * $q).'/'.($p * $p).' = '.self::num(intdiv($L * $q * $q, $p * $p)).' cm².', ['Tentukan faktor skala.', 'Kuadratkan untuk luas.'],
                        'Luas berskala k².', ['Memakai k.']) + ['bloom' => 'C4'];
            },
            'ks.skala' => function () {
                $s = self::pick([100, 200, 250, 500, 1000, 1500, 2000]); $p = self::r(3, 15); $l = self::r(2, 10);
                $ans = $p * $l * $s * $s / 10000;

                return $this->sc('medium', "Denah rumah berskala 1 : {$s}. Sebuah ruangan pada denah berukuran {$p} cm × {$l} cm. Luas sebenarnya ruangan tersebut adalah …", self::num($ans).' m²', [self::num($p * $l * $s / 10000).' m²', self::num($p * $l * $s / 100).' m²', self::num($ans * 100).' m²'],
                    'Ukuran sebenarnya '.self::num($p * $s / 100).' m × '.self::num($l * $s / 100).' m = '.self::num($ans).' m².', ['Kalikan setiap ukuran dengan skala.', 'Ubah cm ke m.', 'Hitung luas.'],
                    'Skala berlaku pada panjang; luas berskala kuadrat.', ['Mengalikan luas denah dengan skala sekali.']) + ['bloom' => 'C3'];
            },
            'ks.syarat' => function () {
                $base = self::pick([[3, 4, 5], [5, 12, 13], [4, 6, 7], [2, 3, 4], [6, 8, 9], [7, 8, 10]]);
                $k = self::r(2, 4);
                $ok = (bool) mt_rand(0, 1);
                $t = [$base[0] * $k, $base[1] * $k, $base[2] * $k + ($ok ? 0 : self::pick([-1, 1, 2]))];

                return $this->tf('hard', 'Pernyataan: segitiga dengan sisi '.implode(', ', $base).' sebangun dengan segitiga bersisi '.implode(', ', $t).'.', $ok,
                    ($ok ? 'Benar. ' : 'Salah. ').'Perbandingan sisi: '.$t[0].'/'.$base[0].', '.$t[1].'/'.$base[1].', '.$t[2].'/'.$base[2].($ok ? " semuanya {$k}." : ' tidak semuanya sama.'), ['Urutkan sisi dari terpendek.', 'Bandingkan ketiga pasangan.'],
                    'Sebangun (S-S-S) jika ketiga perbandingan sama.', ['Hanya memeriksa dua sisi.']) + ['bloom' => 'C5'];
            },
            'ks.fakta' => fn () => $this->factTf([
                ['Dua bangun kongruen pasti sebangun.', true, 'Faktor skalanya 1.', 'C2'],
                ['Dua bangun sebangun pasti kongruen.', false, 'Ukurannya bisa berbeda.', 'C2'],
                ['Semua persegi sebangun.', true, 'Sudut sama dan perbandingan sisi selalu sama.', 'C2'],
                ['Semua persegi panjang sebangun.', false, 'Perbandingan panjang : lebar dapat berbeda.', 'C4'],
                ['Dua segitiga dengan dua pasang sudut sama besar pasti sebangun.', true, 'Sudut ketiga otomatis sama (Sd-Sd).', 'C2'],
                ['Jika faktor skala 3, perbandingan luasnya 9.', true, 'Luas berskala k².', 'C3'],
            ], 'Sebangun: sudut sama dan sisi sebanding.', ['Tertukar kongruen dan sebangun.']),
        ];
    }
}
