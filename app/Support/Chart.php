<?php

namespace App\Support;

/** Pembentuk konfigurasi Chart.js; gaya akhir (font, gradasi, tooltip) diterapkan di resources/js/charts.js. */
class Chart
{
    public const C = [
        'blue' => '#2f6fde', 'gold' => '#e0a526', 'teal' => '#14b8a6', 'violet' => '#8b5cf6', 'rose' => '#f43f5e',
        'emerald' => '#10b981', 'sky' => '#0ea5e9', 'orange' => '#f97316', 'slate' => '#94a3b8', 'navy' => '#10264f', 'pink' => '#ec4899', 'lime' => '#84cc16',
    ];

    public static function palette(): array
    {
        return array_values(self::C);
    }

    public static function line(array $labels, array $datasets, array $opts = []): array
    {
        return self::make('line', $labels, $datasets, $opts);
    }

    public static function bar(array $labels, array $datasets, array $opts = []): array
    {
        return self::make('bar', $labels, $datasets, $opts);
    }

    public static function doughnut(array $labels, array $data, array $colors = [], array $opts = []): array
    {
        return self::make('doughnut', $labels, [['data' => $data, 'backgroundColor' => $colors ?: array_slice(self::palette(), 0, count($data))]], $opts);
    }

    public static function radar(array $labels, array $datasets, array $opts = []): array
    {
        return self::make('radar', $labels, $datasets, $opts);
    }

    public static function ds(string $label, array $data, string $color, array $extra = []): array
    {
        return ['label' => $label, 'data' => array_values($data), 'color' => $color] + $extra;
    }

    private static function make(string $type, array $labels, array $datasets, array $opts): array
    {
        return ['type' => $type, 'labels' => array_values($labels), 'datasets' => $datasets, 'opts' => $opts];
    }
}
