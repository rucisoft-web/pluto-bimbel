<?php

namespace App\Content;

/**
 * Dasar generator bank soal orisinal yang selaras dengan sebuah buku teks.
 * Soal ditulis ulang secara orisinal (bukan salinan teks buku) memakai keluarga templat berparameter;
 * kunci dihitung otomatis, pembahasan lengkap, dan setiap butir tetap masuk antrean telaah manusia.
 */
abstract class TextbookBank
{
    public const PER_TOPIC = 50;

    public const BLOOM = ['C1' => 'Mengingat', 'C2' => 'Memahami', 'C3' => 'Menerapkan', 'C4' => 'Menganalisis', 'C5' => 'Mengevaluasi', 'C6' => 'Mencipta'];

    protected array $out = [];
    protected string $topic;
    protected array $seen = [];

    /** [judul buku, ISBN, kode kurikulum, kode jenjang, kode kelas, prefiks external_id, prefiks keluarga, label fokus] */
    abstract public function meta(): array;

    /** Daftar [kode bab, nama bab, kode topik, nama topik, halaman, semester]. */
    abstract public function topics(): array;

    abstract protected function families(string $code): array;

    /** Level Bloom per keluarga templat; bawaan menurut tingkat kesulitan. */
    protected function bloomMap(): array
    {
        return [];
    }

    /** Kait untuk menambahkan gambar (media) pada butir tertentu. */
    protected function decorate(array $item, string $code, string $fam): array
    {
        return $item;
    }

    /** Bentuk media gambar SVG yang dihasilkan sistem. */
    protected static function img(string $svg, string $alt, string $placement = 'stem'): array
    {
        return [['svg' => $svg, 'alt' => $alt, 'placement' => $placement]];
    }

    public function build(): array
    {
        [$book, $isbn, $cur, $level, $grade, $prefix, $famPrefix, $focus, $seed] = $this->meta();
        mt_srand($seed);
        foreach ($this->topics() as [$chapCode, $chapName, $code, $name, $pages, $sem]) {
            $this->topic = $code;
            $this->seen = [];
            $families = $this->families($code);
            $n = 0;
            $guard = 0;
            while ($n < static::PER_TOPIC && $guard++ < 3000) {
                foreach ($families as $fam => $fn) {
                    if ($n >= static::PER_TOPIC) {
                        break;
                    }
                    $item = $fn();
                    if (! $item || isset($this->seen[$item['stem']])) {
                        continue;
                    }
                    $this->seen[$item['stem']] = true;
                    $item = $this->decorate($item, $code, $fam);
                    $n++;
                    $bloom = $item['bloom'] ?? ($this->bloomMap()[$fam] ?? ['easy' => 'C3', 'medium' => 'C3', 'hard' => 'C4'][$item['d']]);
                    $short = preg_replace('/^[A-Z0-9]+-/', '', $code);
                    $this->out[] = [
                        'schema_version' => 'pluto-question-v1',
                        'external_id' => $prefix.'-'.$short.'-'.str_pad((string) $n, 3, '0', STR_PAD_LEFT),
                        'level_code' => $level, 'grade_code' => $grade, 'subject_code' => 'MAT', 'curriculum_code' => $cur, 'topic_code' => $code,
                        'semester' => (string) $sem, 'assessment_track' => 'school',
                        'question_type' => $item['type'], 'stem' => $item['stem'],
                        'options' => $item['options'] ?? [], 'answer_key' => $item['key'],
                        'explanation' => [
                            'summary' => $item['sum'], 'steps' => $item['steps'], 'learning_tip' => $item['tip'],
                            'common_mistakes' => $item['mis'] ?? [],
                            'reference_type' => 'buku_teks', 'reference_title' => $book.' · '.$chapName.' · '.$name,
                            'reference_locator' => 'ISBN '.$isbn.', hlm. '.$pages,
                        ],
                        'exam_focus_tags' => [$focus],
                        'source_kind' => 'original_practice', 'source_title' => 'Latihan orisinal Pluto Bimbel selaras '.$book,
                        'source_locator' => 'pluto-bimbel/'.strtolower($prefix).'/'.strtolower($short), 'license_code' => 'original', 'language_code' => 'id',
                        'status_requested' => 'in_review', 'template_family_id' => $famPrefix.'.'.$fam,
                        'bloom_level' => $bloom,
                        'media' => $item['media'] ?? null,
                        'tags' => [strtolower($prefix), strtolower($short), 'bloom:'.$bloom],
                    ];
                }
            }
        }

        return $this->out;
    }

    // ───────────── utilitas ─────────────
    protected static function r(int $a, int $b): int
    {
        return mt_rand($a, $b);
    }

    protected static function pick(array $a)
    {
        return $a[array_rand($a)];
    }

    protected static function gcd(int $a, int $b): int
    {
        return $b === 0 ? abs($a) : self::gcd($b, $a % $b);
    }

    /** Pecahan paling sederhana; pecahan biasa > 1 ditulis sebagai pecahan campuran. */
    protected static function f(int $n, int $d, bool $mixed = true): string
    {
        if ($n === 0) {
            return '0';
        }
        $g = self::gcd($n, $d);
        [$n, $d] = [intdiv($n, $g), intdiv($d, $g)];
        if ($d === 1) {
            return (string) $n;
        }
        if ($mixed && $n > $d) {
            return intdiv($n, $d).' '.($n % $d).'/'.$d;
        }

        return "$n/$d";
    }

    protected static function dec(float $x): string
    {
        $s = rtrim(rtrim(number_format($x, 2, ',', ''), '0'), ',');

        return $s === '' ? '0' : $s;
    }

    /** Pilihan ganda 4 opsi: opsi unik, urutan acak terkendali, ID A–D stabil. */
    protected function mc(string $correct, array $wrong, array $fallback = []): array
    {
        $opts = [$correct];
        foreach (array_merge($wrong, $fallback) as $w) {
            $w = (string) $w;
            if (count($opts) >= 4) {
                break;
            }
            if ($w !== '' && ! in_array($w, $opts, true) && ! preg_match('#(?<![\d,√])(\d+)/\1(?![\d,])#u', $w)) {
                $opts[] = $w;
            }
        }
        $k = 1;
        while (count($opts) < 4) {
            $c = is_numeric($correct) ? (string) ((int) $correct + $k) : self::variant($correct, $k);
            if (! in_array($c, $opts, true) && ! preg_match('#(?<![\d,√])(\d+)/\1(?![\d,])#u', $c)) {
                $opts[] = $c;
            }
            $k++;
        }
        $order = [0, 1, 2, 3];
        for ($i = 3; $i > 0; $i--) {
            $j = mt_rand(0, $i);
            [$order[$i], $order[$j]] = [$order[$j], $order[$i]];
        }
        $letters = ['A', 'B', 'C', 'D'];
        $options = [];
        $key = null;
        foreach ($order as $pos => $idx) {
            $options[] = ['id' => $letters[$pos], 'text' => $opts[$idx]];
            if ($idx === 0) {
                $key = $letters[$pos];
            }
        }

        return [$options, ['correct_option_ids' => [$key]]];
    }

    protected function sc(string $d, string $stem, string $correct, array $wrong, string $sum, array $steps, string $tip, array $mis = []): array
    {
        [$o, $k] = $this->mc($correct, $wrong);

        return ['type' => 'single_choice', 'd' => $d, 'stem' => $stem, 'options' => $o, 'key' => $k, 'sum' => $sum, 'steps' => $steps, 'tip' => $tip, 'mis' => $mis];
    }

    protected function tf(string $d, string $stem, bool $value, string $sum, array $steps, string $tip, array $mis = []): array
    {
        return ['type' => 'true_false', 'd' => $d, 'stem' => $stem, 'options' => [], 'key' => ['correct_value' => $value], 'sum' => $sum, 'steps' => $steps, 'tip' => $tip, 'mis' => $mis];
    }

    protected const NAMES = ['Agam', 'Dhien', 'Tigor', 'Anike', 'Made', 'Siti', 'Beni', 'Lala', 'Rudi', 'Nyoman', 'Kevin', 'Putri', 'Yosef', 'Intan', 'Fajar', 'Wulan'];

    protected static function nm(): string
    {
        return self::pick(self::NAMES);
    }


    /** Varian pengecoh untuk jawaban nonangka: ubah bilangan pertama di dalam teks. */
    protected static function variant(string $s, int $k): string
    {
        if (preg_match('/\d+/', $s)) {
            return preg_replace_callback('/\d+/', fn ($m) => (string) ((int) $m[0] + $k), $s, 1);
        }

        return $s.' (bukan jawaban)'.str_repeat(' ', $k);
    }

    protected static function rs(int $a, int $b): string
    {
        $g = self::gcd($a, $b);

        return intdiv($a, $g).' : '.intdiv($b, $g);
    }

    /** Pernyataan konsep benar/salah dari daftar fakta [pernyataan, nilai, alasan, (bloom)]. */
    protected function factTf(array $facts, string $tip, array $mis = [], array $diffs = ['easy', 'medium']): ?array
    {
        $f = self::pick($facts);
        $it = $this->tf(self::pick($diffs), 'Pernyataan: '.$f[0], $f[1], ($f[1] ? 'Benar. ' : 'Salah. ').$f[2], [$f[2]], $tip, $mis);
        $it['bloom'] = $f[3] ?? 'C2';

        return $it;
    }
}
