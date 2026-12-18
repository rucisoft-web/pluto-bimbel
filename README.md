# Pluto Bimbel v1.2

> **Instalasi dari GitHub lewat Terminal cPanel:** lihat [INSTALASI-DARI-GITHUB.md](INSTALASI-DARI-GITHUB.md).

**PLUTO** = **P**erangkat **LU**nak **T**utorial **O**nline

Pluto Bimbel adalah aplikasi bimbingan belajar untuk guru les, siswa SD–SMA, dan orang tua:

- **Bank soal** per kelas, mapel, dan topik dengan level **taksonomi Bloom C1–C6**. Setiap soal punya kunci, pembahasan langkah demi langkah, dan boleh bergambar.
- **Pilih soal dari bank**: guru menyaring stok per topik × Bloom, lalu mencentang soal atau mengambilnya acak (misalnya 20 dari 50 soal) untuk kelasnya.
- **Penugasan dan analitik**: mode belajar atau simulasi, tenggat, sebaran nilai, dan persentase benar per butir.
- **Latihan mandiri, paket TKA, dan rencana belajar** untuk siswa.
- **Pemantauan orang tua/wali** dengan persetujuan siswa.
- **Perpustakaan PDF**: buku referensi yang dapat diunduh.
- **Telaah konten, impor/ekspor CSV, cakupan bank, membership, les berbayar, dan pencairan guru.**
- Dashboard bergrafik untuk setiap peran.
- **Landing page** dan menu **Panduan penggunaan** bergambar (`/panduan`).

Teknologi: Laravel 13, PHP 8.3, MySQL/MariaDB, Tailwind CSS v4, Alpine.js, dan Chart.js. Folder `vendor/` dan `public/build/` sudah disertakan, jadi server tidak memerlukan Node.js maupun Composer.

Petunjuk pemasangan ada di **PANDUAN-INSTALASI.md**, yang dikirim bersama berkas zip ini.

## Perintah berguna

| Perintah | Fungsi |
|---|---|
| `php artisan migrate --seed --force` | Membuat tabel. Bila `PLUTO_DEMO_LOGIN=true`, data demo lengkap ikut diisi; bila tidak, hanya bank soal bawaan. |
| `php artisan pluto:admin email "Nama"` | Membuat akun admin pertama. |
| `php artisan pluto:telaah-massal email --terbitkan` | Menyetujui dan menerbitkan bank soal bawaan sekaligus. |
| `php artisan pluto:coverage` | Menampilkan laporan cakupan bank soal (LOTS/MOTS/HOTS). |
| `php artisan schedule:run` | Dijalankan cron setiap menit. |

---

© Pluto Edukasi · powered by rucisoft.id

## v1.2: tema dan logo seragam

Tema seragam ekosistem Pluto Edukasi: logo P putih di kotak gradasi biru (#2BB6EE→#0A6CC2) dengan titik emas #FDB913, palet navy #0A3F7A, biru #0A6CC2, biru muda #009DDC, emas #FDB913; berlaku sama di Pluto Edukasi, Studio, Kelas, Marketplace, dan Bimbel.
Favicon, ikon PWA (192/512), dan logo di header memakai berkas `public/pluto-icon.svg` yang sama.
