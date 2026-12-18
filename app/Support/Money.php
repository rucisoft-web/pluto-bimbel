<?php

namespace App\Support;

class Money
{
    public static function idr(int|float|null $minor): string
    {
        return 'Rp'.number_format((int) $minor, 0, ',', '.');
    }

    /** Persentase dalam basis poin (1% = 100 bp), dibulatkan ke bawah agar tidak melebihi dasar. */
    public static function bp(int $amount, int $bp): int
    {
        return intdiv($amount * $bp, 10000);
    }
}
