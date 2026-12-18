<?php

namespace App\Support;

/**
 * Penulis PDF teks sederhana (A4, Helvetica, WinAnsi) untuk ringkasan materi buatan sistem.
 * Tidak memerlukan pustaka tambahan sehingga aman untuk hosting bersama.
 */
class MiniPdf
{
    private array $pages = [];
    private array $cur = [];
    private float $y = 0;

    public function __construct(private string $title, private string $color = '#1f57c3')
    {
        $this->newPage();
    }

    private static function enc(string $s): string
    {
        $map = ['²' => '^2', '³' => '^3', '√' => 'akar ', '−' => '-', '–' => '-', '—' => '-', '…' => '...', '×' => 'x', '÷' => ':', '≤' => '<=', '≥' => '>=', '≠' => '!=', 'π' => 'pi', '∥' => '//', '∼' => '~', '≅' => 'kongruen', '△' => 'segitiga ', '∠' => 'sudut ', '·' => '.', '°' => ' derajat', '“' => '"', '”' => '"', '’' => "'", '‘' => "'"];
        $s = strtr($s, $map);
        $s = @iconv('UTF-8', 'Windows-1252//TRANSLIT', $s) ?: preg_replace('/[^\x20-\x7e]/', '?', $s);

        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $s);
    }

    private function newPage(): void
    {
        if ($this->cur) {
            $this->pages[] = $this->cur;
        }
        $this->cur = [];
        $this->y = 790;
        [$r, $g, $b] = sscanf($this->color, '#%02x%02x%02x');
        $this->cur[] = sprintf('%.3f %.3f %.3f rg 0 812 595 30 re f', $r / 255, $g / 255, $b / 255);
        $this->cur[] = 'BT /F2 10 Tf 1 1 1 rg 40 822 Td ('.self::enc($this->title).') Tj ET';
        $this->cur[] = 'BT /F1 8 Tf 0.4 0.45 0.55 rg 40 24 Td (Pluto Bimbel - ringkasan orisinal, bebas dibagikan untuk belajar. Halaman '.(count($this->pages) + 1).') Tj ET';
    }

    public function heading(string $t, int $size = 16): self
    {
        $this->space($size + 14);
        $this->cur[] = 'BT /F2 '.$size.' Tf 0.06 0.15 0.31 rg 40 '.round($this->y).' Td ('.self::enc($t).') Tj ET';
        $this->y -= $size + 10;

        return $this;
    }

    public function text(string $t, int $size = 11, bool $bold = false, int $indent = 0): self
    {
        $max = (int) floor((515 - $indent) / ($size * 0.5));
        foreach (explode("\n", wordwrap($t, $max, "\n", true)) as $line) {
            $this->space($size + 5);
            $this->cur[] = 'BT /'.($bold ? 'F2' : 'F1').' '.$size.' Tf 0.12 0.16 0.23 rg '.(40 + $indent).' '.round($this->y).' Td ('.self::enc($line).') Tj ET';
            $this->y -= $size + 5;
        }

        return $this;
    }

    public function bullet(string $t): self
    {
        $this->space(16);
        $this->cur[] = 'BT /F1 11 Tf 0.88 0.65 0.15 rg 46 '.round($this->y).' Td (-) Tj ET';

        return $this->text($t, 11, false, 18);
    }

    public function gap(int $h = 8): self
    {
        $this->y -= $h;

        return $this;
    }

    private function space(float $need): void
    {
        if ($this->y - $need < 50) {
            $this->newPage();
        }
    }

    public function output(): string
    {
        $pages = array_merge($this->pages, [$this->cur]);
        $objs = [];
        $objs[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objs[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        $objs[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';
        $kids = [];
        $n = 5;
        foreach ($pages as $ops) {
            $stream = implode("\n", $ops);
            $objs[$n] = '<< /Length '.strlen($stream)." >>\nstream\n".$stream."\nendstream";
            $objs[$n + 1] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents '.$n.' 0 R >>';
            $kids[] = ($n + 1).' 0 R';
            $n += 2;
        }
        $objs[2] = '<< /Type /Pages /Kids ['.implode(' ', $kids).'] /Count '.count($kids).' >>';
        $objs[$n] = '<< /Title ('.self::enc($this->title).') /Producer (Pluto Bimbel) >>';
        ksort($objs);
        $out = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $off = [];
        foreach ($objs as $i => $o) {
            $off[$i] = strlen($out);
            $out .= $i." 0 obj\n".$o."\nendobj\n";
        }
        $x = strlen($out);
        $out .= "xref\n0 ".($n + 1)."\n0000000000 65535 f \n";
        for ($i = 1; $i <= $n; $i++) {
            $out .= sprintf("%010d 00000 n \n", $off[$i] ?? 0);
        }
        $out .= "trailer\n<< /Size ".($n + 1).' /Root 1 0 R /Info '.$n." 0 R >>\nstartxref\n".$x."\n%%EOF";

        return $out;
    }
}
