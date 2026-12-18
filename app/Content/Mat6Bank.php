<?php

namespace App\Content;

/**
 * Bank soal orisinal Matematika SD/MI Kelas VI, selaras urutan materi
 * "Buku Panduan Guru Matematika untuk SD/MI Kelas VI" (Kemendikbudristek, 2022, ISBN 978-602-427-900-4).
 * 11 topik (subbab) × 50 butir = 550 butir.
 */
class Mat6Bank extends TextbookBank
{
    public const BOOK = 'Buku Panduan Guru Matematika untuk SD/MI Kelas VI (Kemendikbudristek, 2022)';

    public const TOPICS = [
        ['BAB1-PECAHAN-DESIMAL', 'Bab 1 Pecahan dan Desimal', 'MAT6-PERKALIAN-PECAHAN', 'Perkalian Pecahan', '25–31', 1],
        ['BAB1-PECAHAN-DESIMAL', 'Bab 1 Pecahan dan Desimal', 'MAT6-PEMBAGIAN-PECAHAN', 'Pembagian Pecahan', '32–42', 1],
        ['BAB1-PECAHAN-DESIMAL', 'Bab 1 Pecahan dan Desimal', 'MAT6-BILANGAN-DESIMAL', 'Bilangan Desimal', '43–56', 1],
        ['BAB2-RASIO', 'Bab 2 Rasio', 'MAT6-KONSEP-RASIO', 'Konsep Rasio', '62–67', 1],
        ['BAB2-RASIO', 'Bab 2 Rasio', 'MAT6-KESAMAAN-RASIO', 'Kesamaan Rasio dan Rasio Satuan', '68–75', 1],
        ['BAB2-RASIO', 'Bab 2 Rasio', 'MAT6-PENERAPAN-RASIO', 'Penerapan Rasio', '76–84', 1],
        ['BAB3-KUBUS-BALOK', 'Bab 3 Kubus dan Balok', 'MAT6-KONSTRUKSI-URAI', 'Mengonstruksi dan Mengurai', '90–95', 2],
        ['BAB3-KUBUS-BALOK', 'Bab 3 Kubus dan Balok', 'MAT6-VISUALISASI-SPASIAL', 'Visualisasi Spasial', '96–99', 2],
        ['BAB3-KUBUS-BALOK', 'Bab 3 Kubus dan Balok', 'MAT6-LOKASI-BERPETAK', 'Lokasi pada Sistem Berpetak', '100–108', 2],
        ['BAB4-PELUANG', 'Bab 4 Peluang', 'MAT6-SKALA-PELUANG', 'Skala Peluang', '114–123', 2],
        ['BAB4-PELUANG', 'Bab 4 Peluang', 'MAT6-BANDING-PELUANG', 'Membandingkan Peluang Kejadian', '124–138', 2],
    ];

    public function meta(): array
    {
        return [self::BOOK, '978-602-427-900-4', 'KM-2026', 'SD', '6', 'SD6-MAT', 'mat6', 'tka_core', 20261215];
    }

    public function topics(): array
    {
        return self::TOPICS;
    }

    protected function bloomMap(): array
    {
        return [
            'kali.tf_penjumlahan_berulang' => 'C2', 'kali.tf_ukuran_hasil' => 'C4', 'kali.tf_hitung' => 'C5', 'kali.bandingkan' => 'C4', 'kali.faktor_hilang' => 'C4',
            'bagi.tf_aturan' => 'C2', 'bagi.tf_setengah' => 'C2', 'bagi.tf_hitung' => 'C5', 'bagi.pembagi_hilang' => 'C4',
            'des.nilai_tempat' => 'C1', 'des.persepuluh' => 'C2', 'des.desimal_ke_pecahan' => 'C2', 'des.urutkan' => 'C3', 'des.di_antara' => 'C2', 'des.tf_banding' => 'C4', 'des.tf_pecahan' => 'C5', 'des.konteks_dosis' => 'C3',
            'rasio.tulis' => 'C2', 'rasio.bahasa' => 'C2', 'rasio.tf_urutan' => 'C2', 'rasio.tf_senilai' => 'C5', 'rasio.multiplikatif' => 'C4', 'rasio.tf_pecahan' => 'C2', 'rasio.dari_rasio_ke_jumlah' => 'C3',
            'ksr.lebih_murah' => 'C5', 'ksr.tf_senilai' => 'C5', 'ksr.tf_satuan' => 'C5',
            'pr.panen' => 'C4', 'pr.tf_keseluruhan' => 'C2', 'pr.tf_waktu' => 'C5', 'pr.selisih' => 'C4',
            'kon.unsur' => 'C1', 'kon.tf_sisi' => 'C1', 'kon.gabung_bangun' => 'C2', 'kon.urai_L' => 'C4', 'kon.menara' => 'C3',
            'vis.tampak_depan' => 'C4', 'vis.tf_tampak' => 'C2', 'vis.jaring_kubus' => 'C5', 'vis.kubus_tersembunyi' => 'C4', 'vis.arah_pemotret' => 'C4', 'vis.benda_dari_tampak' => 'C4',
            'lok.baca_posisi' => 'C1', 'lok.tf_nama_garis' => 'C1', 'lok.tf_jarak' => 'C5', 'lok.paling_jauh' => 'C4',
            'sp.kategori' => 'C2', 'sp.tf_rentang' => 'C1', 'sp.tf_pernyataan' => 'C5', 'sp.urut' => 'C2', 'sp.roda_putar' => 'C4',
            'bp.dua_kantong' => 'C4', 'bp.adil' => 'C5', 'bp.daftar_hasil' => 'C3', 'bp.bandingkan_kejadian' => 'C4', 'bp.tf_peluang_sama' => 'C5', 'bp.prediksi' => 'C3', 'bp.tambah_agar_adil' => 'C6',
        ];
    }

    protected function families(string $code): array
    {
        return match ($code) {
            'MAT6-PERKALIAN-PECAHAN' => $this->famPerkalian(),
            'MAT6-PEMBAGIAN-PECAHAN' => $this->famPembagian(),
            'MAT6-BILANGAN-DESIMAL' => $this->famDesimal(),
            'MAT6-KONSEP-RASIO' => $this->famKonsepRasio(),
            'MAT6-KESAMAAN-RASIO' => $this->famKesamaanRasio(),
            'MAT6-PENERAPAN-RASIO' => $this->famPenerapanRasio(),
            'MAT6-KONSTRUKSI-URAI' => $this->famKonstruksi(),
            'MAT6-VISUALISASI-SPASIAL' => $this->famVisual(),
            'MAT6-LOKASI-BERPETAK' => $this->famLokasi(),
            'MAT6-SKALA-PELUANG' => $this->famSkalaPeluang(),
            'MAT6-BANDING-PELUANG' => $this->famBandingPeluang(),
        };
    }

    private function famPerkalian(): array
    {
        return [
            'kali.asli_x_pecahan' => function () {
                $n = self::r(2, 9); $b = self::r(3, 9); $a = self::r(1, $b - 1);
                $res = self::f($n * $a, $b);

                return $this->sc('easy', "Hasil dari $n × $a/$b adalah …", $res, [self::f($n * $a, $n * $b), self::f($a, $n * $b), self::f($n + $a, $b), self::f($a * $n + 1, $b)],
                    "$n × $a/$b = ".($n * $a)."/$b = $res.", ["$n × $a/$b berarti $n kelompok $a/$b, atau ".($n * $a).' bagian berukuran 1/'.$b.'.', "Kalikan bilangan asli dengan pembilang: $n × $a = ".($n * $a).'; penyebut tetap '.$b.'.', 'Sederhanakan atau ubah ke pecahan campuran bila perlu: '.$res.'.'],
                    'Pada perkalian bilangan asli dengan pecahan, yang dikalikan hanya pembilangnya.', ['Mengalikan penyebut juga dengan bilangan asli.', 'Menjumlahkan bilangan asli dengan pembilang.']);
            },
            'kali.pecahan_x_asli' => function () {
                $b = self::pick([2, 3, 4, 5, 6, 8, 10]); $a = self::r(1, $b - 1); $n = $b * self::r(1, 6);
                $res = self::f($a * $n, $b);

                return $this->sc('easy', "$a/$b × $n = …", $res, [self::f($a, $b * $n), self::f($a * $n, $b * $n), (string) ($n - $a), self::f($a + $n, $b)],
                    "$a/$b × $n = ".($a * $n)."/$b = $res.", ["Kalikan pembilang dengan $n: $a × $n = ".($a * $n).'.', "Penyebut tetap $b, sehingga hasilnya ".($a * $n)."/$b.", "Sederhanakan: ".($a * $n)." : $b = $res."],
                    "$a/$b × $n sama artinya dengan $a/$b dari $n.", ['Membagi pembilang dan mengalikan penyebut.']);
            },
            'kali.bagian_dari_kumpulan' => function () {
                $b = self::pick([2, 3, 4, 5, 6, 8]); $a = self::r(1, $b - 1); $total = $b * self::r(2, 9);
                $benda = self::pick(['kelereng', 'buku', 'permen', 'bibit pohon', 'pensil', 'kartu']);
                $res = intdiv($total * $a, $b); $nm = self::nm();

                return $this->sc('easy', "$nm mempunyai $total $benda. Sebanyak $a/$b bagian diberikan kepada adiknya. Berapa $benda yang diberikan?", (string) $res,
                    [(string) intdiv($total, $b), (string) ($total - $res), (string) ($total * $a), (string) ($res + $a)],
                    "$a/$b × $total = $res $benda.", ["Bagian yang diberikan = $a/$b dari $total.", "$total : $b = ".intdiv($total, $b).' (nilai 1 bagian).', intdiv($total, $b)." × $a = $res."],
                    'Untuk mencari "a/b dari n", bagi n dengan penyebut lalu kalikan dengan pembilang.', ['Berhenti pada nilai 1 bagian.', 'Menghitung sisa, bukan bagian yang diberikan.']);
            },
            'kali.konteks_ember' => function () {
                $b = self::pick([3, 4, 5, 6, 8]); $a = self::r(1, $b - 1); $n = self::r(2, 7); $res = self::f($n * $a, $b); $nm = self::nm();

                return $this->sc('medium', "Air dalam satu ember kecil cukup untuk menyiram $a/$b m² kebun $nm. Berapa luas kebun yang dapat disiram dengan $n ember kecil?", "$res m²",
                    [self::f($a, $b * $n).' m²', self::f($n * $a, $b * $n).' m²', self::f($n + $a, $b).' m²'],
                    "$n × $a/$b m² = $res m².", ["Setiap ember menyiram $a/$b m², jadi luas total = $n × $a/$b.", "$n × $a = ".($n * $a)." sehingga hasilnya ".($n * $a)."/$b m².", "Ubah ke bentuk paling sederhana: $res m²."],
                    'Ubah cerita "n kali sebanyak a/b" menjadi perkalian n × a/b.', ['Membagi luas dengan banyak ember.']);
            },
            'kali.resep' => function () {
                $b = self::pick([2, 3, 4]); $a = self::r(1, $b - 1); $n = self::r(3, 8);
                $bahan = self::pick(['gelas gula', 'gelas tepung', 'liter santan', 'sendok mentega']);
                $res = self::f($n * $a, $b);

                return $this->sc('medium', "Satu resep kue membutuhkan $a/$b $bahan. Jika ibu membuat $n resep, berapa banyak $bahan yang dibutuhkan?", "$res $bahan",
                    [self::f($a, $b * $n)." $bahan", self::f($a + $n, $b)." $bahan", ($n * $a)." $bahan"],
                    "$n × $a/$b = $res $bahan.", ["Kebutuhan bahan dikalikan dengan banyak resep: $n × $a/$b.", "Hasilnya ".($n * $a)."/$b = $res."],
                    'Periksa: hasil harus lebih dari kebutuhan 1 resep karena resepnya dibuat beberapa kali.', ['Lupa mengubah pecahan biasa menjadi campuran dan memilih pembilangnya saja.']);
            },
            'kali.faktor_hilang' => function () {
                $b = self::pick([3, 5, 7, 9]); $a = self::r(1, $b - 1); $n = self::r(2, 9);

                return $this->sc('medium', "Bilangan yang tepat untuk mengisi kotak: □ × $a/$b = ".($n * $a)."/$b adalah …", (string) $n,
                    [(string) ($n * $a), (string) ($n + 1), (string) ($b), (string) max(1, $n - 1)],
                    "□ = $n karena $n × $a = ".($n * $a).'.', ["Penyebut hasil tetap $b, jadi yang berubah hanya pembilang.", "Cari bilangan yang jika dikali $a menghasilkan ".($n * $a).": ".($n * $a)." : $a = $n."],
                    'Hubungkan perkalian dengan pembagian sebagai operasi kebalikan.', ['Menulis pembilang hasil sebagai jawaban.']);
            },
            'kali.bandingkan' => function () {
                $b = self::pick([4, 5, 6, 8]); $vals = [];
                $opts = [];
                foreach ([[self::r(2, 4), self::r(1, $b - 1)], [self::r(2, 4), self::r(1, $b - 1)], [self::r(5, 7), self::r(1, $b - 1)], [self::r(2, 6), self::r(1, $b - 1)]] as [$n, $a]) {
                    $key = "$n × $a/$b";
                    if (isset($vals[$key])) {
                        return null;
                    }
                    $vals[$key] = $n * $a;
                }
                if (count(array_unique($vals)) < 4) {
                    return null;
                }
                arsort($vals);
                $best = array_key_first($vals);
                $wrong = array_slice(array_keys($vals), 1);

                return $this->sc('hard', 'Manakah yang hasilnya paling besar?', $best, $wrong,
                    "$best = ".self::f($vals[$best], $b).' adalah yang terbesar.', ['Semua pecahan berpenyebut sama ('.$b.'), jadi cukup bandingkan hasil kali pembilangnya.', implode('; ', array_map(fn ($k, $v) => "$k = $v/$b", array_keys($vals), $vals)).'.', "Pembilang terbesar adalah {$vals[$best]}, yaitu $best."],
                    'Jika penyebut sama, bandingkan pembilangnya.', ['Hanya membandingkan bilangan asli tanpa memperhatikan pecahan.']);
            },
            'kali.tf_penjumlahan_berulang' => function () {
                $n = self::r(3, 6); $b = self::r(4, 9); $a = self::r(1, $b - 1); $true = (bool) mt_rand(0, 1);
                $rhs = $true ? implode(' + ', array_fill(0, $n, "$a/$b")) : ($n * $a).'/'.($n * $b);

                return $this->tf('easy', "Pernyataan: $n × $a/$b sama dengan $rhs.", $true,
                    $true ? "Benar. $n × $a/$b adalah penjumlahan berulang $a/$b sebanyak $n kali." : "Salah. $n × $a/$b = ".($n * $a)."/$b, bukan ".($n * $a).'/'.($n * $b).'.',
                    ["Perkalian bilangan asli dengan pecahan dapat dipandang sebagai penjumlahan berulang.", "$n × $a/$b = ".implode(' + ', array_fill(0, $n, "$a/$b"))." = ".($n * $a)."/$b."],
                    'Penyebut tidak ikut dikalikan dengan bilangan asli.', ['Mengalikan pembilang dan penyebut sekaligus.']);
            },
            'kali.tf_ukuran_hasil' => function () {
                $n = self::r(4, 30); $b = self::r(3, 9); $a = self::r(1, $b - 1); $claimLess = (bool) mt_rand(0, 1);

                return $this->tf('medium', "Pernyataan: hasil $a/$b × $n ".($claimLess ? 'lebih kecil' : 'lebih besar')." daripada $n.", $claimLess,
                    $claimLess ? "Benar. Mengalikan dengan pecahan kurang dari 1 menghasilkan bilangan yang lebih kecil." : "Salah. $a/$b kurang dari 1, sehingga $a/$b × $n lebih kecil dari $n.",
                    ["$a/$b < 1 karena pembilang lebih kecil dari penyebut.", "Mengambil sebagian (kurang dari seluruhnya) dari $n menghasilkan nilai kurang dari $n: ".self::f($a * $n, $b).'.'],
                    'Perkalian tidak selalu memperbesar; dengan pecahan kurang dari 1 hasilnya mengecil.', ['Menganggap perkalian selalu membuat bilangan lebih besar.']);
            },
            'kali.tf_hitung' => function () {
                $n = self::r(2, 8); $b = self::pick([3, 4, 6, 8, 9, 10, 12]); $a = self::r(1, $b - 1); $true = (bool) mt_rand(0, 1);
                $correct = self::f($n * $a, $b); $shown = $true ? $correct : self::f($n * $a, $n * $b);
                if ($shown === $correct && ! $true) {
                    return null;
                }

                return $this->tf('medium', "Pernyataan: $n × $a/$b = $shown.", $true,
                    $true ? "Benar. $n × $a/$b = ".($n * $a)."/$b = $correct." : "Salah. Hasil yang benar adalah $correct.",
                    ["Kalikan pembilang: $n × $a = ".($n * $a).'.', "Penyebut tetap $b: ".($n * $a)."/$b.", "Sederhanakan: $correct."],
                    'Selalu sederhanakan hasil sebelum membandingkan.', ['Penyebut ikut dikalikan.']);
            },
        ];
    }

    private function famPembagian(): array
    {
        return [
            'bagi.pecahan_bagi_asli' => function () {
                $b = self::r(2, 9); $a = self::r(1, $b - 1); $n = self::r(2, 6); $res = self::f($a, $b * $n);

                return $this->sc('easy', "$a/$b : $n = …", $res, [self::f($a * $n, $b), self::f($a, $b + $n), self::f($a * $n, $b * $n), self::f($b * $n, $a)],
                    "$a/$b : $n = $a/$b × 1/$n = $res.", ["Membagi dengan $n sama dengan mengalikan dengan 1/$n.", "$a/$b × 1/$n = $a/".($b * $n).'.', "Sederhanakan bila bisa: $res."],
                    'Membagi pecahan dengan bilangan asli: penyebut dikalikan bilangan tersebut.', ['Mengalikan pembilang, bukan penyebut.']);
            },
            'bagi.asli_bagi_satuan' => function () {
                $n = self::r(2, 9); $b = self::r(2, 8); $res = $n * $b;

                return $this->sc('easy', "Ada berapa 1/$b dalam $n? (hitung $n : 1/$b)", (string) $res, [(string) $n, self::f($n, $b), (string) ($n + $b), (string) ($res - $b)],
                    "$n : 1/$b = $n × $b = $res.", ["Setiap 1 utuh berisi $b bagian 1/$b.", "$n utuh berisi $n × $b = $res bagian."],
                    'Membagi dengan pecahan satuan 1/b sama dengan mengalikan dengan b.', ['Membagi $n dengan $b.']);
            },
            'bagi.asli_bagi_pecahan' => function () {
                $b = self::pick([3, 4, 5, 6]); $a = self::r(2, $b - 1); $n = $a * self::r(1, 5); $res = self::f($n * $b, $a);

                return $this->sc('medium', "$n : $a/$b = …", $res, [self::f($n * $a, $b), self::f($n, $a * $b), self::f($n * $b, 1), self::f($a, $n * $b)],
                    "$n : $a/$b = $n × $b/$a = $res.", ['Ubah pembagian menjadi perkalian dengan kebalikan pecahan pembagi.', "Kebalikan $a/$b adalah $b/$a.", "$n × $b/$a = ".($n * $b)."/$a = $res."],
                    'Kebalikan pecahan diperoleh dengan menukar pembilang dan penyebut.', ['Mengalikan langsung dengan pecahan pembagi.']);
            },
            'bagi.konteks_bagi_rata' => function () {
                $b = self::pick([2, 3, 4, 5]); $a = self::r(1, $b - 1); $n = self::r(2, 5); $res = self::f($a, $b * $n);
                $benda = self::pick(['liter jus', 'kg beras', 'loyang kue', 'liter air']);

                return $this->sc('medium', "Sebanyak $a/$b $benda dibagi sama rata kepada $n anak. Berapa bagian yang diterima setiap anak?", "$res $benda",
                    [self::f($a * $n, $b)." $benda", self::f($n, $a * $b)." $benda", self::f($a, $b + $n)." $benda"],
                    "$a/$b : $n = $res $benda.", ["Bagi rata berarti membagi $a/$b dengan $n.", "$a/$b : $n = $a/".($b * $n).'.', "Hasil: $res $benda untuk setiap anak."],
                    'Hasil bagi rata harus lebih kecil dari jumlah semula.', ['Mengalikan dengan banyak anak.']);
            },
            'bagi.konteks_potongan' => function () {
                $b = self::pick([2, 3, 4, 5]); $len = self::r(2, 9); $res = $len * $b;
                $benda = self::pick(['pita', 'tali', 'kain', 'kawat']);

                return $this->sc('easy', "Sepotong $benda panjangnya $len meter dipotong-potong, masing-masing 1/$b meter. Berapa potongan yang diperoleh?", "$res potong",
                    ["$len potong", self::f($len, $b).' potong', ($len + $b).' potong'],
                    "$len : 1/$b = $len × $b = $res potong.", ["Setiap meter menghasilkan $b potongan 1/$b meter.", "$len meter menghasilkan $len × $b = $res potongan."],
                    'Gambarkan pita dengan garis bilangan untuk melihat banyak potongan per meter.', ['Membagi panjang dengan penyebut.']);
            },
            'bagi.tf_aturan' => function () {
                $b = self::r(3, 9); $a = self::r(1, $b - 1); $c = self::r(2, 5); $true = (bool) mt_rand(0, 1);
                $rhs = $true ? "$a/".($b * $c) : ($a * $c)."/$b";
                if ($a * $c === $a) {
                    return null;
                }

                return $this->tf('easy', "Pernyataan: $a/$b : $c = $rhs.", $true,
                    $true ? "Benar. Membagi $a/$b dengan $c sama dengan mengalikan penyebut dengan $c." : "Salah. $a/$b : $c = $a/".($b * $c).', bukan '.($a * $c)."/$b.",
                    ["$a/$b : $c = $a/$b × 1/$c.", "= $a × 1 / ($b × $c) = $a/".($b * $c).'.'],
                    'a/b : c = a/(b × c).', ['Mengalikan pembilang dengan pembagi.']);
            },
            'bagi.tf_setengah' => function () {
                $n = self::r(3, 20); $true = (bool) mt_rand(0, 1); $claim = $true ? $n * 2 : (intdiv($n, 2) ?: 1);
                if (! $true && $claim * 2 === $n * 2) {
                    return null;
                }

                return $this->tf('medium', "Pernyataan: $n : 1/2 = $claim.", $true,
                    $true ? "Benar. Membagi dengan 1/2 sama dengan mengalikan dengan 2, jadi $n : 1/2 = ".($n * 2).'.' : "Salah. $n : 1/2 = $n × 2 = ".($n * 2).'.',
                    ["Pertanyaannya: ada berapa setengah dalam $n?", "Setiap 1 berisi 2 setengah, sehingga $n berisi ".($n * 2).' setengah.'],
                    'Membagi dengan 1/2 tidak sama dengan membagi dua.', ['Mengira dibagi 1/2 sama dengan dibagi 2.']);
            },
            'bagi.tf_hitung' => function () {
                $b = self::pick([2, 3, 4, 5]); $a = self::r(1, $b - 1); $n = self::r(2, 6); $true = (bool) mt_rand(0, 1);
                $correct = self::f($n * $b, $a); $shown = $true ? $correct : self::f($n * $a, $b);
                if (! $true && $shown === $correct) {
                    return null;
                }

                return $this->tf('medium', "Pernyataan: $n : $a/$b = $shown.", $true,
                    $true ? "Benar. $n : $a/$b = $n × $b/$a = $correct." : "Salah. $n : $a/$b = $n × $b/$a = $correct.",
                    ["Ubah menjadi perkalian dengan kebalikan: $n × $b/$a.", '= '.($n * $b)."/$a = $correct."],
                    'Membagi dengan pecahan kurang dari 1 menghasilkan bilangan yang lebih besar.', ['Mengalikan dengan pecahan pembagi tanpa dibalik.']);
            },
            'bagi.pembagi_hilang' => function () {
                $b = self::pick([3, 4, 5, 6, 7]); $a = self::r(1, $b - 1); $n = self::r(2, 5);

                return $this->sc('hard', "$a/$b : □ = $a/".($b * $n).'. Bilangan pengisi □ adalah …', (string) $n,
                    [(string) ($b * $n), (string) $b, (string) ($n + 1), (string) ($a * $n)],
                    "□ = $n karena $a/$b : $n = $a/".($b * $n).'.', ["Pembilang tetap $a, penyebut berubah dari $b menjadi ".($b * $n).'.', "Penyebut dikali $n, jadi pembaginya $n."],
                    'Amati bagian pecahan mana yang berubah.', ['Menulis penyebut hasil sebagai jawaban.']);
            },
            'bagi.campuran_konteks' => function () {
                $b = self::pick([2, 4]); $porsi = self::pick([[1, 4], [1, 2], [3, 4]]); [$pa, $pb] = $porsi; $total = self::r(3, 6);
                $res = self::f($total * $pb, $pa);

                return $this->sc('hard', "Ibu membeli $total kg gula pasir dan menyimpannya dalam kantong yang masing-masing berisi $pa/$pb kg. Berapa kantong yang diperlukan?", "$res kantong",
                    [self::f($total * $pa, $pb).' kantong', ($total + $pb).' kantong', self::f($total, $pa * $pb).' kantong'],
                    "$total : $pa/$pb = $total × $pb/$pa = $res kantong.", ["Banyak kantong = berat seluruhnya : berat per kantong.", "$total : $pa/$pb = $total × $pb/$pa.", "Hasil = $res."],
                    'Periksa hasil dengan perkalian: banyak kantong × isi kantong = berat seluruhnya.', ['Mengalikan berat dengan isi kantong.']);
            },
        ];
    }

    private function famDesimal(): array
    {
        return [
            'des.persepuluh' => function () {
                $a = self::r(1, 29); if ($a % 10 === 0) { return null; }
                $res = self::dec($a / 10);

                return $this->sc('easy', "Bentuk desimal dari $a/10 adalah …", $res, [self::dec($a / 100), (string) $a, self::dec($a / 10 + 1), self::dec($a / 10 + 0.1)],
                    "$a/10 = $res.", ["Penyebut 10 berarti persepuluhan.", "$a persepuluhan ditulis $res (angka terakhir berada satu tempat di belakang koma)."],
                    'Persepuluh ditulis satu angka di belakang koma.', ['Menulis dua angka di belakang koma (perseratus).']);
            },
            'des.ubah_penyebut' => function () {
                [$a, $b] = self::pick([[1, 2], [1, 5], [2, 5], [3, 5], [4, 5], [3, 2], [7, 5], [6, 5], [9, 5], [5, 2]]);
                $k = intdiv(10, $b); $res = self::dec($a / $b);

                return $this->sc('medium', "Pecahan $a/$b jika diubah ke bentuk desimal menjadi …", $res, [self::dec($a / 10), self::dec($b / 10), "$a,$b", self::dec($a / $b + 0.1)],
                    "$a/$b = ".($a * $k)."/10 = $res.", ["Ubah penyebut menjadi 10: kalikan pembilang dan penyebut dengan $k.", "$a/$b = ".($a * $k).'/10.', ($a * $k)."/10 = $res."],
                    'Cari pecahan senilai berpenyebut 10 terlebih dahulu.', ['Menulis pembilang dan penyebut dipisah koma.']);
            },
            'des.desimal_ke_pecahan' => function () {
                $a = self::r(1, 9); $x = self::dec($a / 10); $res = self::f($a, 10, false);

                return $this->sc('easy', "Bilangan desimal $x jika ditulis sebagai pecahan paling sederhana adalah …", $res, ["$a/100", "1/$a", "$a/1", self::f($a + 1, 10, false)],
                    "$x = $a/10 = $res.", ["$x berarti $a persepuluhan = $a/10.", 'Sederhanakan dengan FPB pembilang dan penyebut: '.$res.'.'],
                    'Satu angka di belakang koma berarti penyebut 10.', ['Menggunakan penyebut 100.']);
            },
            'des.bandingkan' => function () {
                $x = self::r(5, 95) / 10; $y = self::r(5, 95) / 10; if ($x == $y) { return null; }
                $big = max($x, $y); $nm = self::nm(); $nm2 = self::nm(); if ($nm === $nm2) { return null; }
                $benda = self::pick(['tinggi tanaman', 'panjang pita', 'berat semangka']); $sat = ['tinggi tanaman' => 'cm', 'panjang pita' => 'm', 'berat semangka' => 'kg'][$benda];

                return $this->sc('easy', "$benda milik $nm ".self::dec($x)." $sat dan milik $nm2 ".self::dec($y)." $sat. Pernyataan yang benar adalah …",
                    ($x > $y ? "milik $nm lebih besar" : "milik $nm2 lebih besar"),
                    [($x > $y ? "milik $nm2 lebih besar" : "milik $nm lebih besar"), 'keduanya sama besar', 'tidak dapat dibandingkan'],
                    'Nilai terbesar adalah '.self::dec($big)." $sat.", ['Bandingkan bagian bilangan bulat terlebih dahulu.', 'Jika sama, bandingkan angka persepuluhan.', self::dec($x).' '.($x > $y ? '>' : '<').' '.self::dec($y).'.'],
                    'Bandingkan desimal dari nilai tempat terbesar (satuan, lalu persepuluhan).', ['Membandingkan banyaknya angka, bukan nilainya.']);
            },
            'des.urutkan' => function () {
                $set = []; while (count($set) < 4) { $set[(string) self::r(1, 60)] = true; }
                $nums = array_map(fn ($v) => (int) $v / 10, array_keys($set)); $asc = $nums; sort($asc);
                $fmt = fn ($a) => implode('; ', array_map([self::class, 'dec'], $a));
                $desc = array_reverse($asc); $mixed = $asc; [$mixed[1], $mixed[2]] = [$mixed[2], $mixed[1]];
                $mixed2 = $asc; [$mixed2[0], $mixed2[3]] = [$mixed2[3], $mixed2[0]];

                return $this->sc('medium', 'Urutan dari yang terkecil untuk bilangan '.$fmt($nums).' adalah …', $fmt($asc), [$fmt($desc), $fmt($mixed), $fmt($mixed2)],
                    'Urutan naik: '.$fmt($asc).'.', ['Bandingkan bilangan bulat di depan koma.', 'Untuk bilangan bulat yang sama, bandingkan persepuluhannya.', 'Susun dari nilai terkecil ke terbesar.'],
                    'Gunakan garis bilangan untuk memeriksa urutan.', ['Mengurutkan dari yang terbesar.']);
            },
            'des.di_antara' => function () {
                $a = self::r(1, 8); $lo = $a / 10; $hi = ($a + 2) / 10; $mid = ($a + 1) / 10;

                return $this->sc('medium', 'Bilangan desimal yang terletak di antara '.self::dec($lo).' dan '.self::dec($hi).' adalah …', self::dec($mid),
                    [self::dec($lo / 10), self::dec($hi + 0.1), self::dec($lo + 1)],
                    self::dec($lo).' < '.self::dec($mid).' < '.self::dec($hi).'.', ['Pada garis bilangan persepuluhan, setelah '.self::dec($lo).' adalah '.self::dec($mid).', lalu '.self::dec($hi).'.'],
                    'Bayangkan garis bilangan yang dibagi menjadi persepuluhan.', ['Mengira 0,0x lebih besar karena angkanya lebih banyak.']);
            },
            'des.tf_banding' => function () {
                $x = self::r(1, 9); $w = self::r(1, 9); $true = (bool) mt_rand(0, 1);
                $s1 = "0,$x"; $s2 = "0,0$w";

                return $this->tf('medium', "Pernyataan: 0,$x ".($true ? 'lebih besar' : 'lebih kecil')." daripada 0,0$w.", $true,
                    $true ? "Benar. 0,$x = ".($x * 10)."/100, sedangkan 0,0$w = $w/100." : "Salah. 0,$x = ".($x * 10)."/100 lebih besar daripada 0,0$w = $w/100.",
                    ["Samakan nilai tempat: 0,$x = 0,{$x}0.", "Bandingkan ".($x * 10)." perseratus dengan $w perseratus."],
                    'Menambah nol di akhir angka desimal tidak mengubah nilainya.', ['Menganggap angka yang lebih panjang selalu lebih besar.']);
            },
            'des.tf_pecahan' => function () {
                [$a, $b] = self::pick([[1, 2], [1, 5], [2, 5], [3, 5], [4, 5], [3, 2], [1, 10], [7, 10]]); $true = (bool) mt_rand(0, 1);
                $shown = $true ? self::dec($a / $b) : "$a,$b";
                if (! $true && $shown === self::dec($a / $b)) { return null; }

                return $this->tf('easy', "Pernyataan: $a/$b = $shown.", $true,
                    $true ? "Benar. $a/$b = ".self::dec($a / $b).'.' : "Salah. $a/$b = ".self::dec($a / $b).', bukan '.$shown.'.',
                    ["Ubah $a/$b ke penyebut 10.", "Hasilnya ".self::dec($a / $b).'.'],
                    'Pecahan dan desimal adalah dua cara menulis nilai yang sama.', ['Menulis pembilang dan penyebut dipisah koma.']);
            },
            'des.konteks_dosis' => function () {
                $x = self::r(25, 95) / 10; $y = round($x / 2, 2); $nm = self::nm();

                return $this->sc('hard', "Takaran sirup obat untuk dewasa ".self::dec($x)." ml. Takaran anak setengahnya. Berapa ml takaran untuk anak?", self::dec($y).' ml',
                    [self::dec($x * 2).' ml', self::dec($x - 0.5).' ml', self::dec($y + 1).' ml'],
                    'Setengah dari '.self::dec($x).' ml = '.self::dec($y).' ml.', ['Setengah berarti dikali 1/2 atau dibagi 2.', self::dec($x).' : 2 = '.self::dec($y).'.'],
                    'Periksa: dua kali takaran anak harus sama dengan takaran dewasa.', ['Mengurangi 0,5 sebagai pengganti setengah.']);
            },
            'des.nilai_tempat' => function () {
                $a = self::r(1, 9); $b = self::r(1, 9); $n = "$a,$b";

                return $this->sc('easy', "Pada bilangan $n, angka $b menempati nilai tempat …", 'persepuluhan', ['satuan', 'perseratusan', 'puluhan'],
                    "Angka $b berada satu tempat di belakang koma, yaitu persepuluhan.", ["Angka di depan koma ($a) adalah satuan.", "Angka pertama di belakang koma ($b) adalah persepuluhan, bernilai $b/10."],
                    'Nilai tempat di belakang koma: persepuluhan, perseratusan, perseribuan.', ['Menyebut angka di belakang koma sebagai puluhan.']);
            },
        ];
    }

    private function famKonsepRasio(): array
    {
        $pairs = [['kucing', 'kelinci'], ['bibit mangga', 'bibit jambu'], ['siswa laki-laki', 'siswa perempuan'], ['bola merah', 'bola biru'], ['pohon jati', 'pohon mahoni'], ['buku cerita', 'buku pelajaran']];

        return [
            'rasio.tulis' => function () use ($pairs) {
                [$x, $y] = self::pick($pairs); $a = self::r(2, 9); $b = self::r(2, 9); if ($a === $b) { return null; }

                return $this->sc('easy', "Di sebuah kebun terdapat $a $x dan $b $y. Rasio banyak $x terhadap banyak $y adalah …", "$a : $b",
                    ["$b : $a", "$a : ".($a + $b), ($a + $b)." : $b"],
                    "Rasio $x terhadap $y = $a : $b.", ['Rasio "A terhadap B" ditulis A : B dengan urutan sesuai kalimat.', "$x = $a, $y = $b, jadi $a : $b."],
                    'Urutan pada rasio penting; ikuti urutan yang disebut dalam soal.', ['Menukar urutan rasio.']);
            },
            'rasio.sederhana' => function () {
                $g = self::r(2, 6); $a = self::r(1, 7); $b = self::r(1, 7); if ($a === $b || self::gcd($a, $b) !== 1) { return null; }

                return $this->sc('easy', 'Bentuk paling sederhana dari rasio '.($a * $g).' : '.($b * $g).' adalah …', "$a : $b",
                    [($a * $g / 2 == intdiv($a * $g, 2) ? intdiv($a * $g, 2).' : '.intdiv($b * $g, 2) : ($a + 1).' : '.($b + 1)), "$b : $a", ($a * $g - $b * $g > 0 ? ($a * $g - $b * $g) : ($b * $g - $a * $g)).' : 1'],
                    'Bagi kedua bilangan dengan FPB-nya ('.$g.'): '."$a : $b.", ['FPB dari '.($a * $g).' dan '.($b * $g)." adalah $g.", ($a * $g)." : $g = $a dan ".($b * $g)." : $g = $b."],
                    'Rasio paling sederhana jika kedua bilangan tidak memiliki faktor persekutuan selain 1.', ['Membagi dengan faktor yang bukan FPB sehingga belum paling sederhana.']);
            },
            'rasio.bahasa' => function () {
                $a = self::r(1, 4); $b = self::r(2, 6); if ($a === $b) { return null; }
                [$x, $y] = self::pick([['gelas air', 'sendok sirup'], ['kursi', 'meja'], ['pohon', 'tiang lampu']]);

                return $this->sc('easy', "\"Untuk setiap $a $x terdapat $b $y.\" Kalimat ini sama artinya dengan …", "rasio $x terhadap $y adalah $a : $b",
                    ["rasio $x terhadap $y adalah $b : $a", "selisih $x dan $y adalah ".abs($b - $a), "jumlah $x dan $y adalah ".($a + $b)],
                    "Kalimat \"untuk setiap $a … terdapat $b …\" adalah bahasa rasio $a : $b.", ['Bahasa rasio menyatakan hubungan perbandingan, bukan selisih atau jumlah.'],
                    'Kata kunci rasio: "untuk setiap", "terhadap", "banding".', ['Menafsirkan rasio sebagai selisih.']);
            },
            'rasio.tf_urutan' => function () {
                $a = self::r(2, 9); $b = self::r(2, 9); if ($a === $b) { return null; }

                return $this->tf('easy', "Pernyataan: rasio $a : $b sama dengan rasio $b : $a.", false,
                    "Salah. Urutan rasio menyatakan besaran mana yang dibandingkan; $a : $b berbeda dengan $b : $a.",
                    ["$a : $b membandingkan besaran pertama ($a) dengan besaran kedua ($b).", "$b : $a membandingkan sebaliknya."],
                    'Tuliskan nama besaran di atas setiap bilangan rasio agar urutannya jelas.', ['Menganggap rasio seperti penjumlahan yang bersifat komutatif.']);
            },
            'rasio.tf_senilai' => function () {
                $a = self::r(1, 5); $b = self::r(1, 5); $k = self::r(2, 5); if ($a === $b) { return null; } $true = (bool) mt_rand(0, 1);
                $c = $true ? $a * $k : $a * $k + 1; $d = $b * $k;

                return $this->tf('medium', "Pernyataan: rasio $a : $b senilai dengan rasio $c : $d.", $true,
                    $true ? "Benar. $c : $d diperoleh dengan mengalikan kedua bilangan $a : $b dengan $k." : "Salah. $a × $k = ".($a * $k).", bukan $c.",
                    ["Periksa apakah kedua bilangan dikali bilangan yang sama.", "$b × $k = $d; $a × $k = ".($a * $k).'.'],
                    'Rasio senilai: kedua bagian dikali atau dibagi bilangan yang sama.', ['Hanya memeriksa salah satu bagian rasio.']);
            },
            'rasio.multiplikatif' => function () {
                $a = self::r(2, 5); $k = self::r(2, 4); $b = $a * $k; $nm = self::nm();

                return $this->sc('medium', "Pohon $nm tingginya $a m dan tiang listrik tingginya $b m. Pernyataan yang menggunakan rasio adalah …", "tinggi tiang listrik $k kali tinggi pohon",
                    ["tinggi tiang listrik ".($b - $a)." m lebih tinggi dari pohon", "tinggi pohon dan tiang listrik ".($a + $b).' m', "tinggi pohon $k m"],
                    "Rasio membandingkan secara perkalian: $b : $a = $k : 1.", ["Perbandingan selisih: $b − $a = ".($b - $a).' (bukan rasio).', "Perbandingan rasio: $b : $a = $k : 1, artinya $k kali."],
                    'Rasio menjawab "berapa kali", bukan "berapa lebih".', ['Menganggap selisih sebagai rasio.']);
            },
            'rasio.bagian_gambar' => function () {
                $n = self::r(6, 12); $a = self::r(1, $n - 1); $b = $n - $a;

                return $this->sc('medium', "Sebuah persegi panjang dibagi menjadi $n kotak sama besar; $a kotak diarsir dan sisanya tidak. Rasio kotak diarsir terhadap kotak tidak diarsir adalah …", self::rs($a, $b),
                    [self::rs($a, $n), self::rs($b, $a), self::rs($b, $n)],
                    "Diarsir $a, tidak diarsir $b, jadi rasionya ".self::rs($a, $b).'.', ["Kotak tidak diarsir = $n − $a = $b.", "Rasio diarsir : tidak diarsir = $a : $b".(self::gcd($a, $b) > 1 ? ' = '.self::rs($a, $b) : '').'.'],
                    'Bedakan bagian-bagian dengan keseluruhan sebelum menulis rasio.', ['Membandingkan bagian dengan keseluruhan.']);
            },
            'rasio.tf_pecahan' => function () {
                $a = self::r(1, 5); $b = self::r(2, 7); if ($a >= $b) { return null; } $true = (bool) mt_rand(0, 1);
                $shown = $true ? "$a/$b" : "$b/$a";

                return $this->tf('medium', "Pernyataan: rasio A : B = $a : $b dapat ditulis juga sebagai A/B = $shown.", $true,
                    $true ? "Benar. Rasio $a : $b dapat ditulis sebagai pecahan $a/$b." : "Salah. A : B = $a : $b ditulis A/B = $a/$b.",
                    ['Bilangan pertama rasio menjadi pembilang.', 'Bilangan kedua rasio menjadi penyebut.'],
                    'Rasio dan pecahan berkaitan erat, tetapi perhatikan urutan.', ['Membalik pembilang dan penyebut.']);
            },
            'rasio.dari_rasio_ke_jumlah' => function () {
                $a = self::r(1, 5); $b = self::r(1, 5); $k = self::r(2, 6); if ($a === $b) { return null; }

                return $this->sc('hard', "Rasio kelereng merah terhadap kelereng hijau adalah $a : $b. Jika ada ".($a * $k).' kelereng merah, banyak kelereng hijau adalah …', (string) ($b * $k),
                    [(string) ($a * $k + ($b - $a)), (string) ($b * $a), (string) (($a + $b) * $k)],
                    "Kelereng hijau = $b × $k = ".($b * $k).'.', ["Merah $a bagian = ".($a * $k).", jadi 1 bagian = $k.", "Hijau $b bagian = $b × $k = ".($b * $k).'.'],
                    'Cari nilai satu bagian terlebih dahulu.', ['Menambah selisih rasio pada jumlah yang diketahui.']);
            },
        ];
    }


    private function famKesamaanRasio(): array
    {
        return [
            'ksr.tabel' => function () {
                $a = self::r(1, 5); $b = self::r(2, 7); $k1 = self::r(2, 3); $k2 = self::r(4, 6); if ($a === $b) { return null; }

                return $this->sc('easy', "Tabel rasio jeruk : apel → $a : $b, ".($a * $k1).' : '.($b * $k1).", ".($a * $k2).' : □. Nilai □ adalah …', (string) ($b * $k2),
                    [(string) ($b * $k1 + $b), (string) ($a * $k2 + ($b - $a)), (string) ($b + $k2)],
                    "□ = $b × $k2 = ".($b * $k2).'.', ["Kolom ketiga diperoleh dengan mengalikan $a dengan $k2: ".($a * $k2).'.', "Apel juga dikali $k2: $b × $k2 = ".($b * $k2).'.'],
                    'Pada tabel rasio, kedua baris dikali bilangan yang sama.', ['Menambahkan bilangan yang sama (pola tambah, bukan kali).']);
            },
            'ksr.pilih_senilai' => function () {
                $a = self::r(1, 6); $b = self::r(2, 9); $k = self::r(2, 5); if ($a === $b || self::gcd($a, $b) !== 1) { return null; }

                return $this->sc('easy', "Rasio yang senilai dengan $a : $b adalah …", ($a * $k).' : '.($b * $k),
                    [($a + $k).' : '.($b + $k), ($b * $k).' : '.($a * $k), ($a * $k).' : '.($b * $k + 1)],
                    "$a : $b = ".($a * $k).' : '.($b * $k)." (keduanya dikali $k).", ["Rasio senilai diperoleh dengan mengalikan kedua bagian dengan bilangan sama.", "$a × $k = ".($a * $k)."; $b × $k = ".($b * $k).'.'],
                    'Menambah bilangan yang sama tidak menghasilkan rasio senilai.', ['Menambah, bukan mengalikan.']);
            },
            'ksr.harga_satuan' => function () {
                $n = self::r(3, 8); $p = self::r(2, 9) * 500; $tot = $n * $p;
                $barang = self::pick(['bibit pohon', 'buku tulis', 'pensil warna', 'bungkus benih']);

                return $this->sc('easy', "Harga $n $barang adalah Rp".number_format($tot, 0, ',', '.').". Berapa harga 1 $barang?", 'Rp'.number_format($p, 0, ',', '.'),
                    ['Rp'.number_format($tot - $n, 0, ',', '.'), 'Rp'.number_format($tot * $n, 0, ',', '.'), 'Rp'.number_format($p + 500, 0, ',', '.')],
                    'Rasio satuan: Rp'.number_format($tot, 0, ',', '.')." : $n = Rp".number_format($p, 0, ',', '.').' per '.$barang.'.', ["Rasio harga terhadap banyak barang $tot : $n.", "Bagi keduanya dengan $n agar banyak barang menjadi 1."],
                    'Rasio satuan adalah rasio yang salah satu bagiannya bernilai 1.', ['Mengurangi, bukan membagi.']);
            },
            'ksr.lebih_murah' => function () {
                $n1 = self::r(2, 5); $n2 = self::r(6, 10); $p1 = self::r(3, 7) * 1000; $p2 = $p1 - self::pick([-500, 500, 1000]);
                if ($p2 === $p1 || $p2 <= 0) { return null; }
                $t1 = $n1 * $p1; $t2 = $n2 * $p2; $better = $p1 < $p2 ? 'A' : 'B';

                return $this->sc('medium', "Paket A: $n1 bibit seharga Rp".number_format($t1, 0, ',', '.').". Paket B: $n2 bibit seharga Rp".number_format($t2, 0, ',', '.').'. Paket yang harga per bibitnya lebih murah adalah …',
                    "Paket $better", ['Paket '.($better === 'A' ? 'B' : 'A'), 'Keduanya sama murah', 'Tidak dapat ditentukan'],
                    "Harga per bibit A = Rp".number_format($p1, 0, ',', '.').", B = Rp".number_format($p2, 0, ',', '.').". Paket $better lebih murah.", ['Hitung rasio satuan (harga per 1 bibit) untuk setiap paket.', 'Bandingkan kedua harga satuan.'],
                    'Bandingkan harga per satuan, bukan harga total.', ['Memilih paket dengan harga total lebih kecil.']);
            },
            'ksr.kecepatan' => function () {
                $m = self::r(2, 6); $per = self::r(3, 9) * 10; $tot = $m * $per; $t2 = self::r(7, 12); $nm = self::nm();

                return $this->sc('medium', "$nm berjalan $tot meter dalam $m menit dengan kecepatan tetap. Berapa meter yang ditempuh dalam $t2 menit?", ($per * $t2).' meter',
                    [($tot + $t2).' meter', ($per + $t2).' meter', ($tot * $t2).' meter'],
                    "Rasio satuan $per m per menit, jadi $t2 menit = ".($per * $t2).' m.', ["$tot : $m = $per meter per menit.", "$per × $t2 = ".($per * $t2).' meter.'],
                    'Cari rasio satuan dahulu, lalu kalikan.', ['Mengalikan jarak total dengan waktu baru.']);
            },
            'ksr.tf_senilai' => function () {
                $a = self::r(1, 5); $b = self::r(2, 6); $k = self::r(2, 4); if ($a === $b) { return null; } $true = (bool) mt_rand(0, 1);
                $c = $a + ($true ? $a * ($k - 1) : $k); $d = $b + ($true ? $b * ($k - 1) : $k);
                if (! $true && $c * $b === $d * $a) { return null; }

                return $this->tf('medium', "Pernyataan: rasio $a : $b dan $c : $d adalah rasio yang senilai.", $true,
                    $true ? "Benar. $c : $d = ($a × $k) : ($b × $k)." : "Salah. $c : $d diperoleh dengan menambah $k, bukan mengalikan; $a × $d ≠ $b × $c.",
                    ["Uji perkalian silang: $a × $d = ".($a * $d)." dan $b × $c = ".($b * $c).'.', $a * $d === $b * $c ? 'Hasilnya sama, jadi senilai.' : 'Hasilnya berbeda, jadi tidak senilai.'],
                    'Uji perkalian silang membantu memeriksa kesamaan rasio.', ['Menganggap menambah bilangan sama menjaga kesamaan rasio.']);
            },
            'ksr.resep' => function () {
                $g = self::r(1, 3); $a = self::r(2, 5); $k = self::r(2, 4);

                return $this->sc('medium', "Minuman dibuat dengan rasio sirup : air = $g : $a. Jika memakai ".($g * $k).' gelas sirup, air yang diperlukan agar rasanya sama adalah …', ($a * $k).' gelas',
                    [($a + $g * $k - $g).' gelas', ($a * $g * $k).' gelas', ($a + $k).' gelas'],
                    "Air = $a × $k = ".($a * $k).' gelas.', ["Sirup naik dari $g menjadi ".($g * $k)." (dikali $k).", "Air juga dikali $k: $a × $k = ".($a * $k).'.'],
                    'Rasa sama berarti rasionya senilai.', ['Menambahkan selisih sirup ke air.']);
            },
            'ksr.tf_satuan' => function () {
                $n = self::r(2, 6); $p = self::r(2, 8) * 1000; $true = (bool) mt_rand(0, 1); $shown = $true ? $p : $p * $n;

                return $this->tf('easy', "Pernyataan: jika $n buku harganya Rp".number_format($n * $p, 0, ',', '.').', maka rasio satuannya Rp'.number_format($shown, 0, ',', '.').' per buku.', $true,
                    $true ? 'Benar. Rp'.number_format($n * $p, 0, ',', '.')." : $n = Rp".number_format($p, 0, ',', '.').'.' : 'Salah. Rasio satuannya Rp'.number_format($p, 0, ',', '.').' per buku.',
                    ['Rasio satuan = harga total : banyak buku.', 'Rp'.number_format($n * $p, 0, ',', '.')." : $n = Rp".number_format($p, 0, ',', '.').'.'],
                    'Harga satuan selalu lebih kecil atau sama dengan harga total.', ['Mengalikan, bukan membagi.']);
            },
            'ksr.skala_peta' => function () {
                $cm = self::r(2, 9); $km = self::r(2, 5); $x = self::r(10, 20);

                return $this->sc('hard', "Pada sebuah denah, $cm cm mewakili ".($cm * $km).' km. Jika jarak dua kota pada denah '.$x.' cm, jarak sebenarnya adalah …', ($x * $km).' km',
                    [($x * $cm).' km', ($x + $cm * $km - $cm).' km', ($x * $km * $cm).' km'],
                    "1 cm mewakili $km km, jadi $x cm mewakili ".($x * $km).' km.', ["Rasio satuan: ".($cm * $km)." km : $cm cm = $km km per cm.", "$x × $km = ".($x * $km).' km.'],
                    'Ubah ke rasio satuan (per 1 cm) sebelum menghitung.', ['Mengalikan dengan panjang pada denah yang diketahui.']);
            },
        ];
    }

    private function famPenerapanRasio(): array
    {
        return [
            'pr.bagian_keseluruhan' => function () {
                $a = self::r(1, 6); $b = self::r(1, 6); if ($a === $b) { return null; }

                return $this->sc('easy', "Rasio tanaman hias terhadap tanaman obat di sebuah toko adalah $a : $b. Rasio tanaman hias terhadap seluruh tanaman adalah …", self::rs($a, $a + $b),
                    [self::rs($b, $a + $b), self::rs($a, $b), self::rs($a + $b, $a)],
                    "Seluruh tanaman = $a + $b = ".($a + $b).' bagian, jadi rasionya '.self::rs($a, $a + $b).'.', ["Misalkan hias $a dan obat $b.", "Seluruhnya $a + $b = ".($a + $b).'.', "Hias : seluruh = $a : ".($a + $b).'.'],
                    'Keseluruhan = jumlah semua bagian.', ['Memakai bagian lain sebagai keseluruhan.']);
            },
            'pr.cari_bagian' => function () {
                $a = self::r(1, 5); $b = self::r(1, 5); $k = self::r(3, 9); if ($a === $b) { return null; } $tot = ($a + $b) * $k;

                return $this->sc('medium', "Perbandingan siswa laki-laki dan perempuan di kelas $a : $b. Jika seluruh siswa $tot orang, banyak siswa perempuan adalah …", ($b * $k).' orang',
                    [($a * $k).' orang', intdiv($tot, 2).' orang', ($tot - $b).' orang'],
                    "Perempuan = $b/".($a + $b)." × $tot = ".($b * $k).' orang.', ["Jumlah bagian = $a + $b = ".($a + $b).'.', "1 bagian = $tot : ".($a + $b)." = $k.", "Perempuan $b bagian = $b × $k = ".($b * $k).'.'],
                    'Selalu cari nilai satu bagian.', ['Membagi dua sama rata.']);
            },
            'pr.cari_total' => function () {
                $a = self::r(1, 5); $b = self::r(1, 5); $k = self::r(2, 8); if ($a === $b) { return null; }

                return $this->sc('medium', "Rasio bibit jahe terhadap bibit kunyit $a : $b. Jika ada ".($a * $k).' bibit jahe, banyak seluruh bibit adalah …', (string) (($a + $b) * $k),
                    [(string) ($b * $k), (string) ($a * $k + $b), (string) (($a + $b) * $a)],
                    "Seluruh bibit = ($a + $b) × $k = ".(($a + $b) * $k).'.', ["1 bagian = ".($a * $k)." : $a = $k.", "Seluruh = ".($a + $b)." bagian × $k = ".(($a + $b) * $k).'.'],
                    'Gunakan tabel rasio: bagian, bagian, keseluruhan.', ['Hanya menghitung bibit kunyit.']);
            },
            'pr.waktu_konversi' => function () {
                [$x, $ux, $y, $uy, $fx, $fy] = self::pick([[2, 'jam', 30, 'menit', 60, 1], [3, 'minggu', 7, 'hari', 7, 1], [1, 'jam', 15, 'menit', 60, 1], [2, 'tahun', 8, 'bulan', 12, 1], [4, 'minggu', 14, 'hari', 7, 1], [1, 'hari', 6, 'jam', 24, 1]]);
                $p = $x * $fx; $q = $y * $fy;

                return $this->sc('medium', "Rasio $x $ux terhadap $y $uy dalam bentuk paling sederhana adalah …", self::rs($p, $q),
                    ["$x : $y", self::rs($q, $p), self::rs($x * $fx + 1, $y)],
                    "Samakan satuan: $x $ux = $p $uy, jadi $p : $q = ".self::rs($p, $q).'.', ["Ubah ke satuan yang sama ($uy): $x $ux = $p $uy.", "Rasio $p : $q.", 'Sederhanakan: '.self::rs($p, $q).'.'],
                    'Rasio dua durasi harus memakai satuan yang sama.', ['Membandingkan bilangan tanpa menyamakan satuan.']);
            },
            'pr.panen' => function () {
                $a = self::pick([2, 3, 4, 6]); $b = $a * self::pick([2, 3]); [$t1, $t2] = self::pick([['jahe', 'kencur'], ['kunyit', 'serai'], ['lidah buaya', 'temulawak']]); $tahun = 12;

                return $this->sc('hard', "Tanaman $t1 dipanen setiap $a bulan, sedangkan $t2 setiap $b bulan. Dalam 1 tahun, rasio banyak panen $t1 terhadap $t2 adalah …", self::rs(intdiv(12, $a), intdiv(12, $b)),
                    [self::rs($a, $b), self::rs(intdiv(12, $b), intdiv(12, $a)), self::rs(12, $a)],
                    "Panen $t1 ".intdiv(12, $a)." kali, $t2 ".intdiv(12, $b).' kali, rasionya '.self::rs(intdiv(12, $a), intdiv(12, $b)).'.', ["1 tahun = 12 bulan.", "$t1: 12 : $a = ".intdiv(12, $a)." kali; $t2: 12 : $b = ".intdiv(12, $b).' kali.'],
                    'Rasio banyak panen berkebalikan dengan rasio lama masa panen.', ['Memakai rasio lama masa panen.']);
            },
            'pr.tf_keseluruhan' => function () {
                $a = self::r(1, 5); $b = self::r(1, 5); if ($a === $b) { return null; } $true = (bool) mt_rand(0, 1);
                $shown = $true ? "$a : ".($a + $b) : "$a : $b";

                return $this->tf('easy', "Pernyataan: jika rasio A : B = $a : $b, maka rasio A terhadap keseluruhan (A + B) adalah $shown.", $true,
                    $true ? "Benar. Keseluruhan = $a + $b = ".($a + $b).'.' : "Salah. A : keseluruhan = $a : ".($a + $b).'.',
                    ['Keseluruhan diperoleh dengan menjumlahkan bagian-bagian.', "$a + $b = ".($a + $b).'.'],
                    'Rasio bagian terhadap keseluruhan selalu lebih kecil dari 1 : 1.', ['Tidak membedakan rasio bagian terhadap bagian dan bagian terhadap keseluruhan.']);
            },
            'pr.tf_waktu' => function () {
                $j = self::r(1, 3); $m = self::pick([10, 15, 20, 30]); $true = (bool) mt_rand(0, 1);
                $shown = $true ? self::rs($j * 60, $m) : "$j : $m";

                return $this->tf('medium', "Pernyataan: rasio $j jam terhadap $m menit adalah $shown.", $true,
                    $true ? "Benar. $j jam = ".($j * 60)." menit, sehingga rasionya ".self::rs($j * 60, $m).'.' : "Salah. Satuan harus disamakan: ".($j * 60)." : $m = ".self::rs($j * 60, $m).'.',
                    ["$j jam = ".($j * 60).' menit.', ($j * 60)." : $m disederhanakan menjadi ".self::rs($j * 60, $m).'.'],
                    'Samakan satuan sebelum menulis rasio.', ['Membandingkan bilangan dengan satuan berbeda.']);
            },
            'pr.selisih' => function () {
                $a = self::r(2, 6); $b = self::r(1, 5); if ($a <= $b) { return null; } $k = self::r(2, 7);

                return $this->sc('hard', "Perbandingan uang Rina dan Beni $a : $b. Selisih uang mereka Rp".number_format(($a - $b) * $k * 1000, 0, ',', '.').'. Uang Rina adalah …', 'Rp'.number_format($a * $k * 1000, 0, ',', '.'),
                    ['Rp'.number_format($b * $k * 1000, 0, ',', '.'), 'Rp'.number_format(($a + $b) * $k * 1000, 0, ',', '.'), 'Rp'.number_format($a * 1000, 0, ',', '.')],
                    "Selisih ".($a - $b)." bagian = Rp".number_format(($a - $b) * $k * 1000, 0, ',', '.').", jadi 1 bagian = Rp".number_format($k * 1000, 0, ',', '.').'.', ['Selisih bagian = '.$a.' − '.$b.' = '.($a - $b).'.', '1 bagian = selisih uang : '.($a - $b).'.', "Uang Rina = $a bagian."],
                    'Selisih rasio juga berupa bagian yang dapat dipakai mencari nilai 1 bagian.', ['Menganggap selisih uang sebagai uang Rina.']);
            },
            'pr.persen_sederhana' => function () {
                $a = self::r(1, 4); $b = 5 - $a; $tot = self::pick([20, 40, 60, 100]);

                return $this->sc('medium', "Dari $tot bibit, rasio bibit yang tumbuh terhadap yang tidak tumbuh $a : $b. Banyak bibit yang tumbuh adalah …", (string) ($tot * $a / 5),
                    [(string) ($tot * $b / 5), (string) ($tot / 5), (string) ($a * 10)],
                    "Tumbuh = $a/5 × $tot = ".($tot * $a / 5).'.', ["Seluruh bagian = $a + $b = 5.", "1 bagian = $tot : 5 = ".($tot / 5).'.', "Tumbuh = $a × ".($tot / 5).' = '.($tot * $a / 5).'.'],
                    'Ubah rasio bagian-keseluruhan menjadi pecahan untuk menghitung.', ['Membagi total dengan bilangan rasio saja.']);
            },
        ];
    }

    private function famKonstruksi(): array
    {
        $shapes = ['kubus' => [6, 12, 8], 'balok' => [6, 12, 8], 'prisma segitiga' => [5, 9, 6], 'limas segiempat' => [5, 8, 5], 'limas segitiga' => [4, 6, 4]];

        return [
            'kon.unsur' => function () use ($shapes) {
                $s = self::pick(array_keys($shapes)); [$f, $e, $v] = $shapes[$s]; $what = self::pick(['sisi', 'rusuk', 'titik sudut']);
                $ans = ['sisi' => $f, 'rusuk' => $e, 'titik sudut' => $v][$what];

                return $this->sc('easy', "Banyak $what pada bangun $s adalah …", (string) $ans, array_map('strval', array_values(array_diff([$f, $e, $v, $ans + 2, $ans - 1], [$ans]))),
                    "Bangun $s memiliki $f sisi, $e rusuk, dan $v titik sudut.", ["Sisi adalah bidang datar yang membatasi bangun.", "Rusuk adalah garis pertemuan dua sisi; titik sudut adalah pertemuan rusuk.", "Untuk $s: $what = $ans."],
                    'Gunakan model atau benda nyata untuk menghitung unsur bangun ruang.', ['Tertukar antara rusuk dan titik sudut.']);
            },
            'kon.kubus_satuan_balok' => function () {
                $p = self::r(2, 6); $l = self::r(2, 5); $t = self::r(1, 4);

                return $this->sc('easy', "Sebuah balok disusun dari kubus satuan: panjang $p kubus, lebar $l kubus, dan tinggi $t kubus. Banyak kubus satuan yang diperlukan adalah …", (string) ($p * $l * $t),
                    [(string) ($p + $l + $t), (string) ($p * $l), (string) (2 * ($p * $l + $p * $t + $l * $t))],
                    "$p × $l × $t = ".($p * $l * $t).' kubus satuan.', ["Satu lapisan berisi $p × $l = ".($p * $l).' kubus.', "Ada $t lapisan, jadi ".($p * $l)." × $t = ".($p * $l * $t).'.'],
                    'Hitung per lapisan lalu kalikan banyak lapisan.', ['Menjumlahkan ukuran, bukan mengalikan.']);
            },
            'kon.kubus_besar' => function () {
                $n = self::r(2, 5);

                return $this->sc('medium', "Berapa kubus satuan yang diperlukan untuk menyusun kubus besar berukuran $n × $n × $n?", (string) ($n ** 3),
                    [(string) ($n * 3), (string) ($n * $n), (string) (6 * $n * $n)],
                    "$n × $n × $n = ".($n ** 3).'.', ["Lapisan dasar: $n × $n = ".($n * $n).' kubus.', "Ada $n lapisan: ".($n * $n)." × $n = ".($n ** 3).'.'],
                    'Kubus besar memiliki panjang, lebar, dan tinggi yang sama.', ['Hanya menghitung lapisan dasar.']);
            },
            'kon.tambah_jadi_kubus' => function () {
                $n = self::r(2, 4); $have = $n ** 3 - self::r(1, $n * $n);

                return $this->sc('hard', "$have kubus satuan sudah disusun. Agar menjadi kubus besar $n × $n × $n, berapa kubus satuan lagi yang diperlukan?", (string) ($n ** 3 - $have),
                    [(string) ($n ** 3), (string) ($have - $n * $n), (string) ($n * $n - ($n ** 3 - $have) + 1)],
                    'Diperlukan '.($n ** 3)." − $have = ".($n ** 3 - $have).' kubus lagi.', ["Kubus $n × $n × $n berisi ".($n ** 3).' kubus satuan.', 'Kurangi dengan yang sudah ada.'],
                    'Hitung kebutuhan total lebih dahulu.', ['Menjawab jumlah total kubus.']);
            },
            'kon.menara' => function () {
                $h = [self::r(1, 4), self::r(1, 4), self::r(1, 4)]; $nm = self::nm();

                return $this->sc('easy', "$nm membuat tiga menara dari kubus: tingginya {$h[0]}, {$h[1]}, dan {$h[2]} kubus. Banyak kubus yang dipakai seluruhnya adalah …", (string) array_sum($h),
                    [(string) max($h), (string) ($h[0] * $h[1] * $h[2]), (string) (array_sum($h) + 3)],
                    'Total = '.implode(' + ', $h).' = '.array_sum($h).'.', ['Setiap menara terdiri atas tumpukan kubus satu kolom.', 'Jumlahkan kubus semua menara.'],
                    'Uraikan susunan menjadi bagian-bagian kecil lalu jumlahkan.', ['Mengalikan tinggi menara.']);
            },
            'kon.gabung_bangun' => function () {
                [$a, $b, $res] = self::pick([['balok', 'prisma segitiga', 'atap rumah sederhana'], ['tabung', 'kerucut', 'pensil yang diraut'], ['kubus', 'limas segiempat', 'tugu dengan puncak runcing'], ['balok', 'tabung', 'cerobong di atas gedung']]);

                return $this->sc('medium', "Bentuk $res dapat diuraikan menjadi gabungan bangun …", "$a dan $b",
                    ['bola dan kubus', 'kerucut dan bola', 'dua buah bola'],
                    "$res tersusun dari $a dan $b.", ["Amati bagian bawah dan bagian atas benda.", "Bagian-bagiannya berbentuk $a dan $b."],
                    'Banyak bangunan nyata tersusun dari gabungan bangun ruang sederhana.', ['Menyebut bangun yang tidak memiliki ciri benda tersebut.']);
            },
            'kon.tf_sisi' => function () use ($shapes) {
                $facts = [
                    ['Semua sisi kubus berbentuk persegi yang sama besar.', true, 'Kubus mempunyai 6 sisi persegi yang kongruen.'],
                    ['Semua sisi balok selalu berbentuk persegi.', false, 'Sisi balok umumnya persegi panjang; hanya pasangan tertentu yang mungkin persegi.'],
                    ['Kubus adalah balok yang panjang, lebar, dan tingginya sama.', true, 'Jika p = l = t, semua sisi menjadi persegi sehingga balok tersebut adalah kubus.'],
                    ['Jaring-jaring kubus terdiri atas 6 persegi.', true, 'Kubus memiliki 6 sisi, jadi jaring-jaringnya 6 persegi.'],
                    ['Balok memiliki 8 rusuk.', false, 'Balok memiliki 12 rusuk dan 8 titik sudut.'],
                    ['Prisma segitiga memiliki 2 sisi berbentuk segitiga.', true, 'Alas dan tutup prisma segitiga berbentuk segitiga; 3 sisi tegaknya persegi panjang.'],
                    ['Limas segiempat memiliki 4 titik sudut.', false, 'Limas segiempat memiliki 5 titik sudut: 4 pada alas dan 1 puncak.'],
                    ['Bangun yang dapat menggelinding dengan mulus antara lain tabung dan bola.', true, 'Tabung dan bola memiliki sisi lengkung sehingga dapat menggelinding.'],
                    ['Kerucut dapat ditumpuk dengan kokoh di atas kerucut lain pada puncaknya.', false, 'Puncak kerucut runcing, sehingga tidak stabil sebagai alas tumpukan.'],
                    ['Kubus memiliki 12 rusuk yang sama panjang.', true, 'Semua rusuk kubus sama panjang dan jumlahnya 12.'],
                ];
                [$s, $v, $why] = self::pick($facts);

                return $this->tf(self::pick(['easy', 'medium']), "Pernyataan: $s", $v, ($v ? 'Benar. ' : 'Salah. ').$why, [$why, 'Periksa dengan model bangun ruang atau benda di sekitar.'],
                    'Amati bentuk sisi, banyak rusuk, dan titik sudut secara teliti.', ['Menyamakan ciri kubus dan balok.']);
            },
            'kon.urai_L' => function () {
                $a = self::r(2, 5); $b = self::r(2, 4); $t = self::r(1, 3);

                return $this->sc('hard', "Sebuah susunan berbentuk huruf L terdiri dari balok $a × 1 × $t kubus dan balok 1 × $b × $t kubus yang berbagi satu kolom sudut setinggi $t kubus. Banyak kubus satuan pada susunan itu adalah …", (string) (($a + $b - 1) * $t),
                    [(string) (($a + $b) * $t), (string) ($a * $b * $t), (string) ($a + $b - 1)],
                    'Total = ('.$a.' + '.$b.' − 1) × '.$t.' = '.(($a + $b - 1) * $t).'.', ["Bagian pertama berisi $a × $t kubus, bagian kedua $b × $t kubus.", "Kolom sudut terhitung dua kali, jadi kurangi $t.", (($a + $t * 0) * $t + $b * $t - $t).' kubus.'],
                    'Saat mengurai, hati-hati agar bagian yang bersekutu tidak dihitung dua kali.', ['Menghitung kolom sudut dua kali.']);
            },
        ];
    }

    private function famVisual(): array
    {
        return [
            'vis.total_dari_denah' => function () {
                $g = [self::r(0, 3), self::r(1, 3), self::r(1, 3), self::r(0, 3)];

                return $this->sc('medium', "Denah tampak atas tumpukan kubus 2 × 2 dengan angka tinggi tiap kolom: kiri-belakang {$g[0]}, kanan-belakang {$g[1]}, kiri-depan {$g[2]}, kanan-depan {$g[3]}. Banyak kubus seluruhnya adalah …", (string) array_sum($g),
                    [(string) max($g), (string) (count(array_filter($g)) * max($g)), (string) (array_sum($g) + 1)],
                    'Jumlahkan semua angka: '.implode(' + ', $g).' = '.array_sum($g).'.', ['Angka pada denah menunjukkan banyak kubus pada kolom itu.', 'Jumlahkan seluruh kolom.'],
                    'Denah berangka memudahkan menghitung kubus yang tersembunyi.', ['Hanya menghitung kubus yang terlihat dari depan.']);
            },
            'vis.tampak_atas' => function () {
                $g = [self::r(0, 3), self::r(1, 3), self::r(0, 3), self::r(1, 3)]; $n = count(array_filter($g));

                return $this->sc('medium', "Tumpukan kubus 2 × 2 memiliki tinggi kolom {$g[0]}, {$g[1]}, {$g[2]}, dan {$g[3]}. Pada gambar tampak atas, banyak persegi yang terlihat adalah …", (string) $n,
                    [(string) array_sum($g), '4', (string) max($g)],
                    "Tampak atas memperlihatkan satu persegi untuk setiap kolom yang berisi kubus: $n persegi.", ['Kolom setinggi 0 tidak terlihat dari atas.', 'Kolom yang tingginya lebih dari 1 tetap terlihat sebagai satu persegi.'],
                    'Dari atas, tinggi kolom tidak terlihat; yang terlihat hanya letaknya.', ['Menghitung semua kubus.']);
            },
            'vis.tampak_depan' => function () {
                $back = [self::r(1, 4), self::r(1, 4)]; $front = [self::r(0, 4), self::r(0, 4)];
                $view = [max($back[0], $front[0]), max($back[1], $front[1])];

                return $this->sc('hard', "Tumpukan kubus 2 baris × 2 kolom. Baris belakang: kiri {$back[0]}, kanan {$back[1]} kubus. Baris depan: kiri {$front[0]}, kanan {$front[1]} kubus. Banyak persegi pada gambar tampak depan adalah …", (string) array_sum($view),
                    [(string) (array_sum($back) + array_sum($front)), (string) (array_sum($front) ?: 1), (string) (array_sum($back) + 1)],
                    'Tampak depan memperlihatkan tinggi tertinggi tiap kolom: '.$view[0].' + '.$view[1].' = '.array_sum($view).'.', ['Dari depan, kubus di belakang tertutup oleh kubus di depan pada kolom yang sama.', "Kolom kiri tampak setinggi max({$back[0]}, {$front[0]}) = {$view[0]}; kolom kanan max({$back[1]}, {$front[1]}) = {$view[1]}."],
                    'Tampak depan = tinggi maksimum setiap kolom dari kiri ke kanan.', ['Menjumlahkan semua kubus.']);
            },
            'vis.benda_dari_tampak' => function () {
                [$atas, $depan, $ans, $w] = self::pick([['lingkaran', 'persegi panjang', 'tabung', ['kerucut', 'bola', 'kubus']], ['lingkaran', 'segitiga', 'kerucut', ['tabung', 'bola', 'limas segiempat']], ['persegi', 'persegi', 'kubus', ['balok', 'tabung', 'prisma segitiga']], ['lingkaran', 'lingkaran', 'bola', ['tabung', 'kerucut', 'kubus']], ['persegi', 'segitiga', 'limas segiempat', ['prisma segitiga', 'kerucut', 'kubus']]]);

                return $this->sc('medium', "Sebuah benda tampak $atas dari atas dan tampak $depan dari depan. Benda itu berbentuk …", $ans, $w,
                    "Bangun yang tampak $atas dari atas dan $depan dari depan adalah $ans.", ["Bayangkan alas bangun ($atas).", "Bayangkan bentuk dari samping/depan ($depan).", "Gabungan keduanya adalah $ans."],
                    'Gunakan dua tampak sekaligus; satu tampak saja bisa cocok untuk beberapa bangun.', ['Hanya memakai satu tampak.']);
            },
            'vis.tf_tampak' => function () {
                $facts = [
                    ['Tampak atas sebuah tabung berbentuk lingkaran.', true, 'Alas dan tutup tabung berbentuk lingkaran.'],
                    ['Tampak depan sebuah kerucut yang berdiri tegak berbentuk lingkaran.', false, 'Dari depan kerucut tegak tampak sebagai segitiga.'],
                    ['Tampak atas, depan, dan samping kubus semuanya berbentuk persegi.', true, 'Semua sisi kubus berbentuk persegi.'],
                    ['Dua susunan kubus yang tampak depannya sama pasti tersusun dari banyak kubus yang sama.', false, 'Kubus dapat tersembunyi di belakang, sehingga banyaknya bisa berbeda.'],
                    ['Tampak samping balok yang berdiri pada sisi terluasnya dapat berbentuk persegi panjang.', true, 'Sisi-sisi tegak balok berbentuk persegi panjang.'],
                    ['Tampak atas bola berbentuk lingkaran.', true, 'Dari arah mana pun bola tampak sebagai lingkaran.'],
                    ['Tampak atas limas segiempat berbentuk segitiga.', false, 'Dari atas limas segiempat tampak sebagai persegi dengan garis menuju titik puncak.'],
                    ['Gambar tampak atas tidak dapat menunjukkan tinggi tumpukan kubus tanpa diberi angka.', true, 'Dari atas, tumpukan tinggi dan rendah tampak sama sebagai satu persegi.'],
                ];
                [$s, $v, $why] = self::pick($facts);

                return $this->tf(self::pick(['easy', 'medium']), "Pernyataan: $s", $v, ($v ? 'Benar. ' : 'Salah. ').$why, [$why],
                    'Coba amati benda nyata dari beberapa arah.', ['Mengira satu tampak cukup untuk mengenali semua bangun.']);
            },
            'vis.jaring_kubus' => function () {
                $ok = (bool) mt_rand(0, 1);
                $nets = $ok ? self::pick(['susunan salib: 4 persegi berderet dengan 1 persegi di atas dan 1 di bawah persegi kedua', 'susunan tangga: 2–2–2 persegi bergeser satu langkah', 'susunan 3 persegi berderet, 3 persegi berderet di bawahnya bergeser dua langkah', 'susunan 1–4–1 dengan persegi atas pada kolom pertama dan persegi bawah pada kolom keempat'])
                    : self::pick(['6 persegi berderet dalam satu baris', 'susunan 4 persegi membentuk persegi 2 × 2 ditambah 2 persegi', 'susunan 5 persegi berderet dengan 1 persegi di atas', 'susunan huruf T dengan 3 persegi di atas dan 3 persegi ke bawah']);

                return $this->tf('hard', "Pernyataan: $nets dapat dilipat menjadi kubus.", $ok,
                    $ok ? 'Benar. Susunan ini termasuk 11 jaring-jaring kubus yang mungkin.' : 'Salah. Saat dilipat, ada sisi yang bertumpuk sehingga tidak membentuk kubus tertutup.',
                    ['Jaring-jaring kubus memiliki 6 persegi.', 'Tidak boleh ada 4 persegi membentuk blok 2 × 2 dan tidak boleh lebih dari 4 persegi dalam satu deret.', 'Bayangkan atau coba lipat dengan kertas.'],
                    'Gunting dan lipat kertas berpetak untuk memeriksa jaring-jaring.', ['Mengira semua susunan 6 persegi adalah jaring-jaring kubus.']);
            },
            'vis.kubus_tersembunyi' => function () {
                $p = self::r(2, 4); $l = self::r(2, 3); $t = self::r(2, 3); $hidden = ($p - 1) * ($l - 1) * ($t - 1);

                return $this->sc('hard', "Balok $p × $l × $t disusun dari kubus satuan dan diletakkan di pojok ruangan (menempel dinding belakang, dinding kiri, dan lantai). Dari posisi depan-kanan-atas, berapa kubus yang sama sekali tidak terlihat?", (string) $hidden,
                    [(string) ($p * $l * $t - $hidden + 1), (string) ($p * $l * $t), (string) (($p - 1) * ($l - 1))],
                    "Kubus tidak terlihat = ($p − 1) × ($l − 1) × ($t − 1) = $hidden.", ['Kubus terlihat jika berada pada sisi depan, kanan, atau atas.', 'Kubus yang tidak berada pada ketiga sisi itu membentuk balok '.($p - 1).' × '.($l - 1).' × '.($t - 1).'.'],
                    'Pikirkan lapisan luar yang menghadap pengamat.', ['Mengira semua kubus terlihat.']);
            },
            'vis.arah_pemotret' => function () {
                [$desc, $ans, $w] = self::pick([['Foto memperlihatkan pintu gerbang sekolah di tengah dan tiang bendera di sebelah kanan pintu', 'depan gedung', ['belakang gedung', 'atas gedung', 'samping kiri gedung']], ['Foto hanya memperlihatkan atap gedung yang berbentuk persegi panjang', 'atas gedung', ['depan gedung', 'samping kanan gedung', 'belakang gedung']], ['Foto memperlihatkan tembok tanpa pintu dengan tiang bendera tampak di sebelah kiri', 'belakang gedung', ['depan gedung', 'atas gedung', 'bawah gedung']]]);

                return $this->sc('medium', "Tiang bendera berada di depan-kanan pintu gedung sekolah. $desc. Pemotret kemungkinan besar berada di …", $ans, $w,
                    "Ciri pada foto sesuai dengan arah $ans.", ['Kenali benda penanda (pintu, tiang bendera, atap).', 'Tentukan dari arah mana penanda itu tampak seperti pada foto.'],
                    'Posisi kiri-kanan berbalik jika kita melihat dari belakang.', ['Lupa bahwa kiri-kanan berbalik saat dilihat dari belakang.']);
            },
        ];
    }

    private function famLokasi(): array
    {
        $L = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];

        return [
            'lok.jarak_horizontal' => function () use ($L) {
                $i = self::r(0, 3); $j = self::r($i + 1, 7); $y = self::r(0, 8);

                return $this->sc('easy', "Pada sistem berpetak, titik P berada di ({$L[$i]},$y) dan titik Q di ({$L[$j]},$y). Jarak horizontal P ke Q adalah …", ($j - $i).' satuan',
                    [($j - $i + 1).' satuan', ($j + $i).' satuan', '0 satuan'],
                    "Dari {$L[$i]} ke {$L[$j]} ada ".($j - $i).' langkah ke kanan.', ['Kedua titik memiliki bilangan yang sama, jadi hanya bergerak mendatar.', "Hitung garis dari {$L[$i]} ke {$L[$j]}: ".($j - $i).' satuan.'],
                    'Jarak dihitung dari banyaknya langkah antar-garis, bukan banyak huruf yang disebut.', ['Ikut menghitung garis awal.']);
            },
            'lok.jarak_vertikal' => function () use ($L) {
                $x = $L[self::r(0, 7)]; $a = self::r(0, 4); $b = self::r($a + 1, 9);

                return $this->sc('easy', "Titik R berada di ($x,$a) dan titik S di ($x,$b). Jarak vertikal R ke S adalah …", ($b - $a).' satuan',
                    [($b + $a).' satuan', ($b - $a + 1).' satuan', "$b satuan"],
                    "$b − $a = ".($b - $a).' satuan.', ['Huruf sama berarti bergerak tegak lurus (vertikal).', "Kurangkan bilangannya: $b − $a."],
                    'Jarak vertikal = selisih bilangan.', ['Menjumlahkan koordinat.']);
            },
            'lok.gerak' => function () use ($L) {
                $i = self::r(0, 3); $y = self::r(0, 5); $dx = self::r(1, 3); $dy = self::r(1, 4);

                return $this->sc('medium', "Tigor berada di ({$L[$i]},$y). Ia bergerak $dx satuan ke kanan lalu $dy satuan ke atas. Posisi Tigor sekarang adalah …", '('.$L[$i + $dx].','.($y + $dy).')',
                    ['('.$L[$i + $dy] .','.($y + $dx).')', '('.$L[$i + $dx].",$y)", '('.$L[max(0, $i - 1)].','.($y + $dy).')'],
                    'Ke kanan mengubah huruf, ke atas mengubah bilangan: ('.$L[$i + $dx].','.($y + $dy).').', ["Kanan $dx: {$L[$i]} → ".$L[$i + $dx].'.', "Atas $dy: $y → ".($y + $dy).'.'],
                    'Huruf untuk arah mendatar, bilangan untuk arah tegak.', ['Menukar arah mendatar dan tegak.']);
            },
            'lok.jalur_total' => function () use ($L) {
                $i = self::r(0, 3); $j = self::r($i + 1, 7); $a = self::r(0, 3); $b = self::r($a + 1, 8);

                return $this->sc('medium', "Pesan berantai dikirim dari ({$L[$i]},$a) ke ({$L[$j]},$b) hanya melalui jalur mendatar dan tegak. Panjang jalur terpendeknya adalah …", (($j - $i) + ($b - $a)).' satuan',
                    [(max($j - $i, $b - $a)).' satuan', (($j - $i) * ($b - $a)).' satuan', (($j - $i) + ($b - $a) + 2).' satuan'],
                    'Jalur terpendek = jarak horizontal + jarak vertikal = '.($j - $i).' + '.($b - $a).' = '.(($j - $i) + ($b - $a)).'.', ['Jarak horizontal: '.($j - $i).' satuan.', 'Jarak vertikal: '.($b - $a).' satuan.', 'Jumlahkan keduanya.'],
                    'Jika hanya boleh bergerak mendatar dan tegak, urutan langkah tidak mengubah panjang jalur terpendek.', ['Mengalikan jarak horizontal dan vertikal.']);
            },
            'lok.baca_posisi' => function () use ($L) {
                $x = $L[self::r(1, 6)]; $y = self::r(1, 8); $benda = self::pick(['kubus', 'bola', 'kerucut', 'tabung']);

                return $this->sc('easy', "Sebuah $benda diletakkan pada perpotongan garis vertikal $x dan garis horizontal $y. Letak $benda ditulis …", "($x,$y)",
                    ["($y,$x)", "($x,".($y + 1).')', '('.$L[array_search($x, $L) - 1].",$y)"],
                    "Letak ditulis (huruf, bilangan) = ($x,$y).", ['Pada buku ini, huruf menandai garis vertikal (arah mendatar).', 'Bilangan menandai garis horizontal.'],
                    'Tulis huruf dahulu, lalu bilangan.', ['Menukar urutan pasangan.']);
            },
            'lok.tf_nama_garis' => function () {
                $facts = [
                    ['Pada sistem berpetak dalam buku ini, yang diberi nama adalah garis-garis pembatas, bukan daerah petaknya.', true, 'Letak dinyatakan sebagai perpotongan garis vertikal dan horizontal.'],
                    ['Lokasi (C,5) sama dengan lokasi (5,C).', false, 'Urutan pasangan adalah (huruf, bilangan); (5,C) tidak mengikuti aturan penulisan.'],
                    ['Dua titik dengan huruf yang sama terletak pada satu garis vertikal.', true, 'Huruf menunjukkan garis vertikal yang sama.'],
                    ['Dua titik dengan bilangan yang sama terletak pada satu garis vertikal.', false, 'Bilangan yang sama berarti kedua titik berada pada satu garis horizontal.'],
                    ['Jarak horizontal antara (B,3) dan (E,3) adalah 3 satuan.', true, 'Dari B ke E ada 3 langkah: B→C→D→E.'],
                    ['Jarak vertikal antara (D,1) dan (D,6) adalah 6 satuan.', false, '6 − 1 = 5 satuan.'],
                    ['Sistem berpetak merupakan pengantar sistem koordinat Kartesius di jenjang berikutnya.', true, 'Pasangan (huruf, bilangan) kelak diganti pasangan bilangan (x, y).'],
                ];
                [$s, $v, $why] = self::pick($facts);

                return $this->tf(self::pick(['easy', 'medium']), "Pernyataan: $s", $v, ($v ? 'Benar. ' : 'Salah. ').$why, [$why],
                    'Gunakan dua lidi untuk menandai garis vertikal dan horizontal.', ['Menamai petak, bukan garis.']);
            },
            'lok.tf_jarak' => function () use ($L) {
                $i = self::r(0, 4); $j = self::r($i + 1, 7); $y = self::r(0, 6); $true = (bool) mt_rand(0, 1); $d = $j - $i; $shown = $true ? $d : $d + 1;

                return $this->tf('medium', "Pernyataan: jarak horizontal antara ({$L[$i]},$y) dan ({$L[$j]},$y) adalah $shown satuan.", $true,
                    $true ? "Benar. Dari {$L[$i]} ke {$L[$j]} ada $d langkah." : "Salah. Jaraknya $d satuan.",
                    ['Hitung banyak langkah antar-garis vertikal.', "{$L[$i]} ke {$L[$j]} = $d langkah."],
                    'Jangan menghitung garis awal sebagai satu langkah.', ['Menghitung banyak huruf yang dilalui termasuk huruf awal.']);
            },
            'lok.paling_jauh' => function () use ($L) {
                $ref = self::r(0, 2); $y = self::r(1, 5); $pts = []; while (count($pts) < 4) { $pts[self::r($ref + 1, 7)] = true; }
                $keys = array_keys($pts); rsort($keys); $far = $keys[0];

                return $this->sc('hard', "Mana yang paling jauh secara horizontal dari titik ({$L[$ref]},$y)?", "({$L[$far]},$y)",
                    array_map(fn ($k) => "({$L[$k]},$y)", array_slice($keys, 1)),
                    "({$L[$far]},$y) berjarak ".($far - $ref).' satuan, terjauh di antara pilihan.', ['Semua titik berada pada garis horizontal yang sama.', 'Bandingkan jarak huruf masing-masing terhadap '.$L[$ref].'.'],
                    'Urutan abjad membantu menentukan posisi kiri-kanan.', ['Memilih huruf yang muncul pertama.']);
            },
        ];
    }

    private function famSkalaPeluang(): array
    {
        $cat = ['tidak mungkin', 'kemungkinan kecil', 'peluangnya sama (setengah-setengah)', 'kemungkinan besar', 'pasti'];
        $events = [
            ['Matahari terbit dari arah timur besok pagi.', 4, 'Peristiwa alam yang selalu terjadi.'],
            ['Seekor kucing dapat berbicara bahasa Indonesia.', 0, 'Hal ini tidak dapat terjadi.'],
            ['Mendapat sisi angka saat melempar sebuah koin.', 2, 'Koin memiliki 2 sisi yang sama berpeluang.'],
            ['Mendapat mata dadu kurang dari 7 saat melempar satu dadu biasa.', 4, 'Semua mata dadu 1–6 kurang dari 7.'],
            ['Mendapat mata dadu 8 saat melempar satu dadu biasa.', 0, 'Dadu biasa hanya bermata 1 sampai 6.'],
            ['Mengambil kelereng merah dari kantong berisi 9 kelereng merah dan 1 kelereng biru.', 3, '9 dari 10 kelereng berwarna merah.'],
            ['Mengambil kelereng biru dari kantong berisi 9 kelereng merah dan 1 kelereng biru.', 1, 'Hanya 1 dari 10 kelereng berwarna biru.'],
            ['Mendapat mata dadu genap saat melempar satu dadu.', 2, '3 dari 6 mata dadu adalah genap.'],
            ['Memenangkan undian berhadiah yang diikuti ribuan orang.', 1, 'Banyak peserta, hanya sedikit pemenang.'],
            ['Bola yang dilempar ke atas akan jatuh kembali ke tanah.', 4, 'Gravitasi selalu menarik bola ke bawah.'],
            ['Jarum roda putar yang tiga per empat bagiannya berwarna hijau berhenti di warna hijau.', 3, 'Bagian hijau lebih luas daripada bagian lain.'],
            ['Mengambil kartu bergambar hewan dari tumpukan kartu yang semuanya bergambar buah.', 0, 'Tidak ada kartu hewan di tumpukan.'],
        ];

        return [
            'sp.kategori' => function () use ($cat, $events) {
                [$e, $c, $why] = self::pick($events);

                return $this->sc('easy', "Pada skala peluang, kejadian berikut termasuk kategori apa? \"$e\"", $cat[$c], array_values(array_diff($cat, [$cat[$c]])),
                    "Kategori: {$cat[$c]}. $why", ['Skala peluang berurutan: tidak mungkin – kemungkinan kecil – sama – kemungkinan besar – pasti.', $why],
                    'Kata "pasti" dan "tidak mungkin" hanya untuk kejadian yang benar-benar selalu atau tidak pernah terjadi.', ['Memakai "pasti" untuk kejadian yang hanya sering terjadi.']);
            },
            'sp.bilangan' => function () {
                $n = self::pick([2, 4, 5, 8, 10]); $k = self::r(0, $n); $res = self::f($k, $n, false);
                $col = self::pick(['merah', 'kuning', 'hijau']);

                return $this->sc('medium', "Sebuah kantong berisi $n bola sama besar; $k bola berwarna $col. Peluang mengambil bola $col secara acak adalah …", $res,
                    [self::f($n - $k, $n, false), "$k", self::f($k, $n + $k, false)],
                    "Peluang = banyak bola $col : banyak semua bola = $k/$n".($res !== "$k/$n" ? " = $res" : '').'.', ['Peluang = banyak hasil yang diharapkan / banyak semua hasil yang mungkin.', "Hasil yang diharapkan $k, semua hasil $n."],
                    'Peluang selalu bernilai dari 0 sampai 1.', ['Menuliskan banyak bola saja tanpa membandingkan dengan seluruhnya.']);
            },
            'sp.tf_rentang' => function () {
                $x = self::pick(['0', '1', '1/2', '3/4', '5/4', '-1/2', '1,5', '0,3']); $valid = in_array($x, ['0', '1', '1/2', '3/4', '0,3'], true);

                return $this->tf('easy', "Pernyataan: $x dapat menjadi nilai peluang suatu kejadian.", $valid,
                    $valid ? "Benar. $x berada pada rentang 0 sampai 1." : "Salah. Peluang tidak mungkin kurang dari 0 atau lebih dari 1.",
                    ['Peluang 0 berarti tidak mungkin, peluang 1 berarti pasti.', 'Semua nilai peluang berada di antara keduanya.'],
                    'Hubungkan skala peluang dengan garis bilangan 0–1.', ['Mengira peluang dapat bernilai lebih dari 1.']);
            },
            'sp.roda_putar' => function () {
                $n = self::pick([4, 6, 8]); $k = self::r(1, $n - 1); $col = self::pick(['biru', 'oranye', 'ungu']);
                $p = $k / $n; $ans = $p === 0.5 ? 'peluangnya sama (setengah-setengah)' : ($p < 0.5 ? 'kemungkinan kecil' : 'kemungkinan besar');

                return $this->sc('medium', "Roda putar dibagi $n bagian sama besar, $k bagian berwarna $col. Peluang jarum berhenti di warna $col paling tepat digambarkan sebagai …", $ans,
                    array_values(array_diff(['kemungkinan kecil', 'peluangnya sama (setengah-setengah)', 'kemungkinan besar', 'pasti'], [$ans])),
                    "Peluangnya $k/$n".($p === 0.5 ? ' = 1/2' : ($p < 0.5 ? ', kurang dari 1/2' : ', lebih dari 1/2')).'.', ["Bagian $col: $k dari $n.", 'Bandingkan dengan setengah ('.($n / 2)." bagian)."],
                    'Setengah adalah titik tengah skala peluang.', ['Mengira semua warna selalu berpeluang sama.']);
            },
            'sp.tf_pernyataan' => function () {
                $facts = [
                    ['Saat melempar koin, sisi gambar lebih mudah muncul daripada sisi angka.', false, 'Kedua sisi koin memiliki peluang yang sama, yaitu 1/2.'],
                    ['"Besok matahari pasti terbit" adalah pernyataan yang tepat secara peluang.', true, 'Matahari terbit adalah fenomena alam yang pasti terjadi.'],
                    ['Setiap orang yang ikut undian pasti menang setidaknya sekali seumur hidup.', false, 'Tidak ada jaminan; kemungkinannya bisa kecil.'],
                    ['Peluang suatu kejadian yang pasti terjadi adalah 1.', true, '1 adalah ujung "pasti" pada skala peluang.'],
                    ['Peluang suatu kejadian yang tidak mungkin terjadi adalah 0.', true, '0 adalah ujung "tidak mungkin" pada skala peluang.'],
                    ['Jika hari ini hujan, besok pasti hujan.', false, 'Cuaca dapat berubah; kejadian ini tidak pasti.'],
                    ['Skala peluang boleh diberi lebih atau kurang dari 5 kategori, asalkan ujungnya "tidak mungkin" dan "pasti".', true, 'Kategori dapat disesuaikan; kedua ujung tetap sama.'],
                ];
                [$s, $v, $why] = self::pick($facts);

                return $this->tf(self::pick(['easy', 'medium']), "Pernyataan: $s", $v, ($v ? 'Benar. ' : 'Salah. ').$why, [$why],
                    'Hati-hati dengan kata "pasti", "selalu", dan "tidak pernah".', ['Menggunakan pengalaman pribadi sebagai bukti kepastian.']);
            },
            'sp.urut' => function () {
                $pairs = [['tidak mungkin', 0], ['kemungkinan kecil', 1], ['peluangnya sama (setengah-setengah)', 2], ['kemungkinan besar', 3], ['pasti', 4]];
                $a = self::pick($pairs); $b = self::pick($pairs); if ($a[1] === $b[1]) { return null; }
                $more = $a[1] > $b[1] ? $a[0] : $b[0];

                return $this->sc('easy', "Pada skala peluang, kategori mana yang menunjukkan peluang lebih besar: \"{$a[0]}\" atau \"{$b[0]}\"?", $more,
                    [$a[1] > $b[1] ? $b[0] : $a[0], 'keduanya sama', 'tidak dapat dibandingkan'],
                    "\"$more\" terletak lebih dekat ke ujung pasti.", ['Urutan skala: tidak mungkin, kemungkinan kecil, sama, kemungkinan besar, pasti.'],
                    'Semakin ke kanan pada skala, semakin besar peluangnya.', ['Membalik urutan skala.']);
            },
            'sp.dadu' => function () {
                [$desc, $k] = self::pick([['bilangan prima', 3], ['kelipatan 3', 2], ['lebih dari 4', 2], ['kurang dari 3', 2], ['bilangan ganjil', 3], ['angka 6', 1], ['faktor dari 6', 4]]);
                $res = self::f($k, 6, false);

                return $this->sc('medium', "Sebuah dadu biasa dilempar sekali. Peluang muncul mata dadu $desc adalah …", $res,
                    [self::f(6 - $k, 6, false), "$k/".(6 + $k), self::f($k + 1, 6, false)],
                    "Ada $k hasil yang sesuai dari 6 hasil, peluangnya $res.", ['Daftar hasil: 1, 2, 3, 4, 5, 6.', "Hasil yang sesuai ($desc): $k buah.", "Peluang = $k/6".($res !== "$k/6" ? " = $res" : '').'.'],
                    'Daftar semua hasil terlebih dahulu.', ['Lupa bahwa 1 bukan bilangan prima.']);
            },
        ];
    }

    private function famBandingPeluang(): array
    {
        return [
            'bp.dua_kantong' => function () {
                $a1 = self::r(1, 5); $b1 = self::r(1, 5); $a2 = self::r(1, 5); $b2 = self::r(1, 5);
                $p1 = $a1 / ($a1 + $b1); $p2 = $a2 / ($a2 + $b2); if (abs($p1 - $p2) < 0.0001) { return null; }
                $ans = $p1 > $p2 ? 'Kantong A' : 'Kantong B';

                return $this->sc('medium', "Kantong A berisi $a1 permen stroberi dan $b1 permen jeruk. Kantong B berisi $a2 permen stroberi dan $b2 permen jeruk. Agar peluang mendapat permen stroberi lebih besar, sebaiknya mengambil dari …", $ans,
                    [$p1 > $p2 ? 'Kantong B' : 'Kantong A', 'Keduanya sama saja', 'Tidak dapat ditentukan'],
                    "Peluang A = $a1/".($a1 + $b1).", peluang B = $a2/".($a2 + $b2).". $ans lebih besar.", ['Hitung peluang setiap kantong: stroberi / seluruh permen.', 'Samakan penyebut atau ubah ke desimal untuk membandingkan.'],
                    'Bandingkan perbandingannya, bukan hanya banyak permen stroberi.', ['Memilih kantong dengan permen stroberi terbanyak tanpa melihat jumlah seluruhnya.']);
            },
            'bp.adil' => function () {
                [$rule, $fair, $why] = self::pick([
                    ['Dhien menang jika dadu menunjukkan bilangan genap, Tigor menang jika ganjil.', true, 'Genap {2,4,6} dan ganjil {1,3,5} masing-masing 3 hasil.'],
                    ['Dhien menang jika mata dadu 1 atau 2, Tigor menang jika 3, 4, 5, atau 6.', false, 'Dhien 2 hasil, Tigor 4 hasil.'],
                    ['Dhien menang jika koin menunjukkan gambar, Tigor menang jika angka.', true, 'Kedua sisi berpeluang 1/2.'],
                    ['Dhien menang jika mata dadu 6, Tigor menang jika selain 6.', false, 'Dhien 1 hasil, Tigor 5 hasil.'],
                    ['Dhien menang jika mata dadu kurang dari 4, Tigor menang jika lebih dari 3.', true, 'Masing-masing 3 hasil: {1,2,3} dan {4,5,6}.'],
                    ['Dhien menang jika mata dadu prima, Tigor menang jika bukan prima.', true, 'Prima {2,3,5} dan bukan prima {1,4,6} masing-masing 3 hasil.'],
                    ['Dhien menang jika dua koin sama-sama gambar, Tigor menang pada hasil lainnya.', false, 'GG hanya 1 dari 4 hasil (GG, GA, AG, AA).'],
                ]);

                return $this->tf('medium', "Pernyataan: permainan berikut adil. \"$rule\"", $fair, ($fair ? 'Benar. ' : 'Salah. ').$why,
                    ['Permainan adil jika setiap pemain memiliki peluang menang yang sama.', 'Daftar semua hasil dan hitung hasil untuk tiap pemain.', $why],
                    'Gunakan daftar atau tabel untuk mendaftar semua hasil.', ['Menilai adil hanya karena aturannya terdengar seimbang.']);
            },
            'bp.daftar_hasil' => function () {
                [$desc, $n, $w] = self::pick([['dua koin dilempar bersamaan', 4, [2, 3, 6]], ['satu koin dan satu dadu dilempar bersamaan', 12, [8, 6, 36]], ['dua dadu dilempar bersamaan', 36, [12, 6, 18]], ['tiga koin dilempar bersamaan', 8, [6, 3, 9]], ['memilih satu baju dari 3 warna dan satu celana dari 2 warna', 6, [5, 3, 8]]]);

                return $this->sc('medium', "Banyak semua hasil yang mungkin jika $desc adalah …", (string) $n, array_map('strval', $w),
                    "Ada $n hasil yang mungkin.", ['Daftar hasil secara sistematis dengan tabel atau diagram pohon.', 'Kalikan banyak hasil setiap percobaan.'],
                    'Diagram pohon membantu agar tidak ada hasil yang terlewat.', ['Menjumlahkan, bukan mengalikan banyak hasil.']);
            },
            'bp.koin_dua' => function () {
                [$desc, $k] = self::pick([['keduanya gambar', 1], ['satu gambar dan satu angka', 2], ['setidaknya satu angka', 3], ['keduanya angka', 1], ['tidak ada gambar', 1]]);
                $res = self::f($k, 4, false);

                return $this->sc('hard', "Dua koin dilempar bersamaan. Peluang mendapat $desc adalah …", $res, [self::f($k, 3, false), self::f(4 - $k, 4, false), self::f($k + 1, 4, false)],
                    "Dari 4 hasil (GG, GA, AG, AA), ada $k yang sesuai: $res.", ['Semua hasil: GG, GA, AG, AA (4 hasil).', "Hasil yang sesuai: $k.", "Peluang = $k/4".($res !== "$k/4" ? " = $res" : '').'.'],
                    'GA dan AG adalah dua hasil berbeda.', ['Menganggap hanya ada 3 hasil (GG, GA, AA).']);
            },
            'bp.bandingkan_kejadian' => function () {
                $ev = [['mata dadu genap', 3], ['mata dadu 5', 1], ['mata dadu lebih dari 2', 4], ['mata dadu kelipatan 3', 2], ['mata dadu kurang dari 2', 1], ['mata dadu faktor dari 4', 3]];
                $a = self::pick($ev); $b = self::pick($ev); if ($a[1] === $b[1]) { return null; }
                $ans = $a[1] > $b[1] ? $a[0] : $b[0];

                return $this->sc('easy', "Pada pelemparan satu dadu, kejadian mana yang peluangnya lebih besar: \"{$a[0]}\" atau \"{$b[0]}\"?", $ans,
                    [$a[1] > $b[1] ? $b[0] : $a[0], 'keduanya sama besar', 'tidak dapat ditentukan'],
                    "\"{$a[0]}\" = {$a[1]}/6, \"{$b[0]}\" = {$b[1]}/6, jadi \"$ans\" lebih besar.", ['Hitung banyak hasil untuk setiap kejadian.', 'Karena penyebut sama (6), bandingkan pembilangnya.'],
                    'Daftar hasil 1–6 lalu lingkari yang sesuai.', ['Menebak tanpa menghitung.']);
            },
            'bp.tf_peluang_sama' => function () {
                $facts = [
                    ['Pada satu dadu biasa, peluang muncul mata 1 sama dengan peluang muncul mata 6.', true, 'Setiap mata dadu berpeluang 1/6.'],
                    ['Jika kantong berisi 3 kelereng merah dan 3 biru, peluang mengambil merah sama dengan biru.', true, 'Masing-masing 3/6 = 1/2.'],
                    ['Jika kantong berisi 2 merah dan 6 biru, peluang mengambil merah lebih besar.', false, 'Merah 2/8, biru 6/8; biru lebih besar.'],
                    ['Kantong 1 merah dari 2 bola dan kantong 2 merah dari 4 bola memberi peluang mengambil merah yang sama.', true, '1/2 = 2/4.'],
                    ['Kantong berisi 4 merah dari 10 bola lebih menguntungkan daripada 3 merah dari 5 bola untuk mendapat merah.', false, '4/10 = 0,4 sedangkan 3/5 = 0,6.'],
                    ['Melempar koin 10 kali pasti menghasilkan tepat 5 gambar.', false, 'Peluang 1/2 tidak menjamin hasil tepat setengah pada percobaan sedikit.'],
                ];
                [$s, $v, $why] = self::pick($facts);

                return $this->tf(self::pick(['medium', 'hard']), "Pernyataan: $s", $v, ($v ? 'Benar. ' : 'Salah. ').$why, [$why],
                    'Bandingkan peluang dalam bentuk pecahan atau desimal.', ['Membandingkan banyak benda, bukan perbandingannya.']);
            },
            'bp.prediksi' => function () {
                $k = self::pick([1, 2, 3]); $n = 4; $trials = self::pick([20, 40, 80, 100]);

                return $this->sc('hard', "Roda putar memiliki $n bagian sama besar, $k di antaranya berwarna merah. Jika roda diputar $trials kali, perkiraan banyak jarum berhenti di merah adalah …", (string) ($trials * $k / $n),
                    [(string) ($trials / $n), (string) ($trials - $trials * $k / $n), (string) ($trials * $k)],
                    "Peluang merah $k/$n, perkiraan = $k/$n × $trials = ".($trials * $k / $n).'.', ["Peluang merah = $k/$n.", "Perkiraan = peluang × banyak percobaan."],
                    'Hasil percobaan nyata bisa sedikit berbeda dari perkiraan.', ['Membagi banyak percobaan dengan banyak bagian saja.']);
            },
            'bp.tambah_agar_adil' => function () {
                $r = self::r(2, 6); $b = self::r(1, $r - 1);

                return $this->sc('hard', "Kantong berisi $r kelereng merah dan $b kelereng biru. Berapa kelereng biru yang harus ditambahkan agar peluang mengambil merah dan biru sama?", (string) ($r - $b),
                    [(string) $r, (string) ($r + $b), (string) max(1, $r - $b - 1)],
                    "Biru harus menjadi $r, jadi ditambah $r − $b = ".($r - $b).'.', ['Peluang sama jika banyak merah = banyak biru.', "Biru sekarang $b, harus menjadi $r."],
                    'Permainan adil memerlukan banyak hasil yang sama untuk setiap pihak.', ['Menambah sebanyak kelereng merah.']);
            },
        ];
    }
}
