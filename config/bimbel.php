<?php

return [
    // Penyedia pembayaran. Hanya "simulasi" yang tersedia sampai penyedia produksi dipilih.
    'payment_provider' => env('BIMBEL_PAYMENT_PROVIDER', 'simulasi'),
    'payment_webhook_secret' => env('BIMBEL_WEBHOOK_SECRET', 'ganti-dengan-rahasia-acak'),
    // Batas minimum pencairan (rupiah). Angka contoh, bukan keputusan bisnis.
    'payout_min_minor' => (int) env('BIMBEL_PAYOUT_MIN', 50000),
    // Impor
    'import_max_bytes' => (int) env('BIMBEL_IMPORT_MAX_MB', 20) * 1024 * 1024,
    'import_sync_max_rows' => (int) env('BIMBEL_IMPORT_SYNC_ROWS', 500),
    // Panel "Coba sebagai…" di halaman masuk
    'demo_login' => (bool) env('PLUTO_DEMO_LOGIN', true),
    'timezone_display' => env('BIMBEL_TIMEZONE', 'Asia/Jakarta'),
    // Gambar soal (unggahan guru/editor): PNG, JPG, WEBP, GIF.
    'media_max_bytes' => (int) env('BIMBEL_MEDIA_MAX_KB', 2048) * 1024,
    // Perpustakaan buku referensi (PDF).
    'library_max_bytes' => (int) env('BIMBEL_LIBRARY_MAX_MB', 64) * 1024 * 1024,
    'version' => '1.2.0',
];
