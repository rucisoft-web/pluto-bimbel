<?php

namespace App\Content;

/**
 * Gambar SVG sederhana untuk soal (bangun ruang, segitiga, histogram, bidang koordinat).
 * Keluaran berupa teks SVG mandiri (tanpa skrip) yang disimpan sebagai aset media.
 */
class Svg
{
    private const INK = '#10264f';
    private const HI = '#e0a526';
    private const FILL = 'rgba(47,111,222,0.16)';
    private const HID = '#94a3b8';

    private static function wrap(float $w, float $h, string $body, string $title): string
    {
        $t = htmlspecialchars($title, ENT_XML1);

        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 '.round($w).' '.round($h).'" width="'.round($w).'" height="'.round($h).'" font-family="Inter,Segoe UI,Arial,sans-serif" font-size="13" role="img" aria-label="'.$t.'"><title>'.$t.'</title><rect width="100%" height="100%" fill="#fff"/>'.$body.'</svg>';
    }

    private static function f(float $x): string
    {
        return rtrim(rtrim(number_format($x, 1, '.', ''), '0'), '.');
    }

    // ───────── bangun ruang (proyeksi miring) ─────────
    /**
     * @param  array<string,array{0:float,1:float,2:float}>  $V  titik bernama
     * @param  array<int,array{0:string,1:string,2?:bool}>  $edges  [a, b, tersembunyi?]
     * @param  array<int,array{0:string,1:string}>  $hi  ruas yang disorot
     * @param  array<int,string[]>  $fills  bidang yang diarsir
     */
    public static function solid(array $V, array $edges, array $hi = [], array $fills = [], string $title = 'Gambar bangun ruang', array $dashedHi = []): string
    {
        $P = [];
        foreach ($V as $k => [$x, $y, $z]) {
            $P[$k] = [$x + 0.5 * $y, -($z + 0.32 * $y)];
        }
        $xs = array_column($P, 0);
        $ys = array_column($P, 1);
        [$minX, $maxX, $minY, $maxY] = [min($xs), max($xs), min($ys), max($ys)];
        $s = min(220 / max(1e-6, $maxX - $minX), 190 / max(1e-6, $maxY - $minY));
        $pad = 30;
        $map = fn ($p) => [($p[0] - $minX) * $s + $pad, ($p[1] - $minY) * $s + $pad];
        $Q = array_map($map, $P);
        $W = ($maxX - $minX) * $s + 2 * $pad;
        $H = ($maxY - $minY) * $s + 2 * $pad;
        $b = '';
        foreach ($fills as $poly) {
            $b .= '<polygon points="'.implode(' ', array_map(fn ($n) => self::f($Q[$n][0]).','.self::f($Q[$n][1]), $poly)).'" fill="'.self::FILL.'" stroke="none"/>';
        }
        foreach ($edges as $e) {
            [$a, $c] = $e;
            $hidden = $e[2] ?? false;
            $b .= '<line x1="'.self::f($Q[$a][0]).'" y1="'.self::f($Q[$a][1]).'" x2="'.self::f($Q[$c][0]).'" y2="'.self::f($Q[$c][1]).'" stroke="'.($hidden ? self::HID : self::INK).'" stroke-width="1.6"'.($hidden ? ' stroke-dasharray="5 4"' : '').'/>';
        }
        foreach ($hi as $i => [$a, $c]) {
            $b .= '<line x1="'.self::f($Q[$a][0]).'" y1="'.self::f($Q[$a][1]).'" x2="'.self::f($Q[$c][0]).'" y2="'.self::f($Q[$c][1]).'" stroke="'.self::HI.'" stroke-width="3"'.(in_array($i, $dashedHi, true) ? ' stroke-dasharray="6 4"' : '').' stroke-linecap="round"/>';
        }
        $cx = array_sum(array_column($Q, 0)) / count($Q);
        $cy = array_sum(array_column($Q, 1)) / count($Q);
        foreach ($Q as $k => [$x, $y]) {
            $dx = $x - $cx;
            $dy = $y - $cy;
            $d = max(1, sqrt($dx * $dx + $dy * $dy));
            $lx = $x + 14 * $dx / $d;
            $ly = $y + 14 * $dy / $d + 4;
            $b .= '<circle cx="'.self::f($x).'" cy="'.self::f($y).'" r="2.6" fill="'.self::INK.'"/>';
            $b .= '<text x="'.self::f($lx).'" y="'.self::f($ly).'" text-anchor="middle" fill="'.self::INK.'" font-weight="600">'.htmlspecialchars($k, ENT_XML1).'</text>';
        }

        return self::wrap($W, $H, $b, $title);
    }

    public const BOX_EDGES = [['A', 'B'], ['B', 'C'], ['C', 'D', true], ['D', 'A', true], ['E', 'F'], ['F', 'G'], ['G', 'H'], ['H', 'E'], ['A', 'E'], ['B', 'F'], ['C', 'G'], ['D', 'H', true]];

    /** Balok/kubus ABCD.EFGH; $extra = titik tambahan bernama (koordinat nyata). */
    public static function box(float $p, float $l, float $t, array $hi = [], array $fills = [], array $extra = [], string $title = 'Balok ABCD.EFGH', array $dashedHi = []): string
    {
        $V = ['A' => [0, 0, 0], 'B' => [$p, 0, 0], 'C' => [$p, $l, 0], 'D' => [0, $l, 0], 'E' => [0, 0, $t], 'F' => [$p, 0, $t], 'G' => [$p, $l, $t], 'H' => [0, $l, $t]] + $extra;

        return self::solid($V, self::BOX_EDGES, $hi, $fills, $title, $dashedHi);
    }

    /** Limas segi empat beraturan T.ABCD. */
    public static function pyramid(float $s, float $h, array $hi = [], array $extra = [], string $title = 'Limas segi empat T.ABCD'): string
    {
        $V = ['A' => [0, 0, 0], 'B' => [$s, 0, 0], 'C' => [$s, $s, 0], 'D' => [0, $s, 0], 'T' => [$s / 2, $s / 2, $h]] + $extra;
        $E = [['A', 'B'], ['B', 'C'], ['C', 'D', true], ['D', 'A', true], ['T', 'A'], ['T', 'B'], ['T', 'C'], ['T', 'D', true]];

        return self::solid($V, $E, $hi, [], $title);
    }

    // ───────── bangun datar ─────────
    /**
     * @param  array<string,array{0:float,1:float}>  $V
     * @param  array<int,array{0:string,1:string}>  $edges
     * @param  array<string,string>  $labels  label ruas "AB" => "5 cm"
     */
    public static function plane(array $V, array $edges, array $hi = [], array $labels = [], ?string $rightAt = null, string $title = 'Gambar bangun datar'): string
    {
        $xs = array_column($V, 0);
        $ys = array_column($V, 1);
        [$minX, $maxX, $minY, $maxY] = [min($xs), max($xs), min($ys), max($ys)];
        $s = min(240 / max(1e-6, $maxX - $minX), 170 / max(1e-6, $maxY - $minY));
        $pad = 34;
        $Q = array_map(fn ($p) => [($p[0] - $minX) * $s + $pad, ($maxY - $p[1]) * $s + $pad], $V);
        $W = ($maxX - $minX) * $s + 2 * $pad;
        $H = ($maxY - $minY) * $s + 2 * $pad;
        $b = '';
        foreach ($edges as [$a, $c]) {
            $b .= '<line x1="'.self::f($Q[$a][0]).'" y1="'.self::f($Q[$a][1]).'" x2="'.self::f($Q[$c][0]).'" y2="'.self::f($Q[$c][1]).'" stroke="'.self::INK.'" stroke-width="1.8"/>';
        }
        foreach ($hi as [$a, $c]) {
            $b .= '<line x1="'.self::f($Q[$a][0]).'" y1="'.self::f($Q[$a][1]).'" x2="'.self::f($Q[$c][0]).'" y2="'.self::f($Q[$c][1]).'" stroke="'.self::HI.'" stroke-width="3" stroke-dasharray="6 4"/>';
        }
        $cx = array_sum(array_column($Q, 0)) / count($Q);
        $cy = array_sum(array_column($Q, 1)) / count($Q);
        if ($rightAt && isset($Q[$rightAt])) {
            // tanda siku-siku: cari dua tetangga pada ruas
            $nb = [];
            foreach (array_merge($edges, $hi) as [$a, $c]) {
                if ($a === $rightAt) {
                    $nb[] = $c;
                } elseif ($c === $rightAt) {
                    $nb[] = $a;
                }
            }
            if (count($nb) >= 2) {
                $o = $Q[$rightAt];
                $u = [$Q[$nb[0]][0] - $o[0], $Q[$nb[0]][1] - $o[1]];
                $v = [$Q[$nb[1]][0] - $o[0], $Q[$nb[1]][1] - $o[1]];
                $nu = max(1, hypot(...$u));
                $nv = max(1, hypot(...$v));
                $k = 11;
                $p1 = [$o[0] + $k * $u[0] / $nu, $o[1] + $k * $u[1] / $nu];
                $p3 = [$o[0] + $k * $v[0] / $nv, $o[1] + $k * $v[1] / $nv];
                $p2 = [$p1[0] + $k * $v[0] / $nv, $p1[1] + $k * $v[1] / $nv];
                $b .= '<polyline points="'.self::f($p1[0]).','.self::f($p1[1]).' '.self::f($p2[0]).','.self::f($p2[1]).' '.self::f($p3[0]).','.self::f($p3[1]).'" fill="none" stroke="'.self::INK.'" stroke-width="1.2"/>';
            }
        }
        foreach ($labels as $seg => $txt) {
            [$a, $c] = [$seg[0], $seg[1]];
            $mx = ($Q[$a][0] + $Q[$c][0]) / 2;
            $my = ($Q[$a][1] + $Q[$c][1]) / 2;
            $dx = $mx - $cx;
            $dy = $my - $cy;
            $d = max(1, hypot($dx, $dy));
            $b .= '<text x="'.self::f($mx + 16 * $dx / $d).'" y="'.self::f($my + 16 * $dy / $d + 4).'" text-anchor="middle" fill="#1a469c" font-size="12">'.htmlspecialchars($txt, ENT_XML1).'</text>';
        }
        foreach ($Q as $k => [$x, $y]) {
            $dx = $x - $cx;
            $dy = $y - $cy;
            $d = max(1, hypot($dx, $dy));
            $b .= '<circle cx="'.self::f($x).'" cy="'.self::f($y).'" r="2.6" fill="'.self::INK.'"/><text x="'.self::f($x + 14 * $dx / $d).'" y="'.self::f($y + 14 * $dy / $d + 4).'" text-anchor="middle" fill="'.self::INK.'" font-weight="600">'.htmlspecialchars($k, ENT_XML1).'</text>';
        }

        return self::wrap($W, $H, $b, $title);
    }

    /** Histogram dari tabel kelas: $labels (mis. "41–50") dan frekuensi. */
    public static function histogram(array $labels, array $freq, string $xTitle, string $title = 'Histogram'): string
    {
        $n = count($freq);
        $max = max($freq);
        $bw = min(54, 300 / $n);
        $W = 60 + $bw * $n + 20;
        $H = 230;
        $base = 180;
        $scale = 150 / $max;
        $b = '';
        $step = $max > 12 ? 4 : 2;
        for ($v = 0; $v <= $max; $v += $step) {
            $y = $base - $v * $scale;
            $b .= '<line x1="50" y1="'.self::f($y).'" x2="'.self::f($W - 16).'" y2="'.self::f($y).'" stroke="#e2e8f0"/><text x="44" y="'.self::f($y + 4).'" text-anchor="end" fill="#64748b" font-size="11">'.$v.'</text>';
        }
        foreach ($freq as $i => $f) {
            $x = 54 + $i * $bw;
            $h = $f * $scale;
            $b .= '<rect x="'.self::f($x).'" y="'.self::f($base - $h).'" width="'.self::f($bw).'" height="'.self::f($h).'" fill="#2f6fde" fill-opacity="0.8" stroke="#fff"/>';
            $b .= '<text x="'.self::f($x + $bw / 2).'" y="'.self::f($base + 14).'" text-anchor="middle" fill="#334155" font-size="10">'.htmlspecialchars($labels[$i], ENT_XML1).'</text>';
        }
        $b .= '<line x1="50" y1="'.$base.'" x2="'.self::f($W - 16).'" y2="'.$base.'" stroke="'.self::INK.'"/>';
        $b .= '<text x="'.self::f($W / 2).'" y="'.($base + 34).'" text-anchor="middle" fill="#334155" font-size="11">'.htmlspecialchars($xTitle, ENT_XML1).'</text>';
        $b .= '<text x="14" y="100" fill="#334155" font-size="11" transform="rotate(-90 14 100)" text-anchor="middle">Frekuensi</text>';

        return self::wrap($W, $H, $b, $title);
    }

    /** Bidang koordinat dengan titik-titik bernama. */
    public static function grid(array $pts, int $r = 8, string $title = 'Bidang koordinat'): string
    {
        $s = 12;
        $W = (2 * $r) * $s + 40;
        $o = $W / 2;
        $b = '';
        for ($i = -$r; $i <= $r; $i++) {
            $c = $o + $i * $s;
            $b .= '<line x1="'.$c.'" y1="20" x2="'.$c.'" y2="'.($W - 20).'" stroke="#eef2f7"/><line x1="20" y1="'.$c.'" x2="'.($W - 20).'" y2="'.$c.'" stroke="#eef2f7"/>';
        }
        $b .= '<line x1="14" y1="'.$o.'" x2="'.($W - 14).'" y2="'.$o.'" stroke="'.self::INK.'"/><line x1="'.$o.'" y1="14" x2="'.$o.'" y2="'.($W - 14).'" stroke="'.self::INK.'"/>';
        $b .= '<text x="'.($W - 12).'" y="'.($o - 6).'" fill="'.self::INK.'" font-size="11">x</text><text x="'.($o + 6).'" y="16" fill="'.self::INK.'" font-size="11">y</text><text x="'.($o - 10).'" y="'.($o + 14).'" fill="#64748b" font-size="10">O</text>';
        foreach ($pts as $name => [$x, $y]) {
            $px = $o + $x * $s;
            $py = $o - $y * $s;
            $b .= '<circle cx="'.$px.'" cy="'.$py.'" r="3.5" fill="'.self::HI.'" stroke="'.self::INK.'"/><text x="'.($px + 6).'" y="'.($py - 6).'" fill="'.self::INK.'" font-weight="600" font-size="12">'.htmlspecialchars($name, ENT_XML1).'</text>';
        }

        return self::wrap($W, $W, $b, $title);
    }

    /** Tabung, kerucut, atau bola dengan label ukuran. */
    public static function round(string $kind, string $rLabel, ?string $hLabel = null, string $title = ''): string
    {
        $b = '';
        $ink = self::INK;
        if ($kind === 'bola') {
            $b .= '<circle cx="130" cy="110" r="80" fill="'.self::FILL.'" stroke="'.$ink.'" stroke-width="1.8"/><ellipse cx="130" cy="110" rx="80" ry="22" fill="none" stroke="'.self::HID.'" stroke-dasharray="5 4"/>';
            $b .= '<line x1="130" y1="110" x2="210" y2="110" stroke="'.self::HI.'" stroke-width="2.5"/><circle cx="130" cy="110" r="2.6" fill="'.$ink.'"/><text x="170" y="102" text-anchor="middle" fill="#1a469c">'.htmlspecialchars($rLabel, ENT_XML1).'</text>';

            return self::wrap(260, 220, $b, $title ?: 'Bola');
        }
        $top = 40;
        $bot = 180;
        if ($kind === 'tabung') {
            $b .= '<path d="M50 '.$top.' L50 '.$bot.' A80 20 0 0 0 210 '.$bot.' L210 '.$top.'" fill="'.self::FILL.'" stroke="'.$ink.'" stroke-width="1.8"/><ellipse cx="130" cy="'.$top.'" rx="80" ry="20" fill="#fff" fill-opacity="0.6" stroke="'.$ink.'" stroke-width="1.8"/>';
            $b .= '<path d="M50 '.$bot.' A80 20 0 0 1 210 '.$bot.'" fill="none" stroke="'.self::HID.'" stroke-dasharray="5 4"/>';
        } else {
            $b .= '<path d="M130 '.$top.' L50 '.$bot.' A80 20 0 0 0 210 '.$bot.' Z" fill="'.self::FILL.'" stroke="'.$ink.'" stroke-width="1.8"/><path d="M50 '.$bot.' A80 20 0 0 1 210 '.$bot.'" fill="none" stroke="'.self::HID.'" stroke-dasharray="5 4"/>';
        }
        $b .= '<line x1="130" y1="'.$bot.'" x2="210" y2="'.$bot.'" stroke="'.self::HI.'" stroke-width="2.5"/><circle cx="130" cy="'.$bot.'" r="2.6" fill="'.$ink.'"/><text x="170" y="'.($bot - 6).'" text-anchor="middle" fill="#1a469c">'.htmlspecialchars($rLabel, ENT_XML1).'</text>';
        if ($hLabel) {
            $b .= '<line x1="130" y1="'.$top.'" x2="130" y2="'.$bot.'" stroke="'.self::HI.'" stroke-width="2" stroke-dasharray="6 4"/><text x="124" y="'.(($top + $bot) / 2).'" text-anchor="end" fill="#1a469c">'.htmlspecialchars($hLabel, ENT_XML1).'</text>';
        }

        return self::wrap(260, 220, $b, $title ?: ucfirst($kind));
    }
}
