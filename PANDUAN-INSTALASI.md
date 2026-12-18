# Panduan Instalasi Pluto Bimbel di cPanel (pluto-edukasi.com)

**PLUTO** = **P**erangkat **LU**nak **T**utorial **O**nline

Pluto Bimbel adalah aplikasi bimbingan belajar untuk guru les, siswa SD–SMA, dan orang tua/wali. Isinya:

- **Bank soal** per kelas, mapel, dan topik. Level soal ditandai dengan **taksonomi Bloom C1–C6**. Setiap soal punya kunci jawaban dan pembahasan langkah demi langkah, dan boleh bergambar.
- **Pilih soal dari bank**: guru menyaring stok per topik × Bloom, lalu mencentang soal atau mengambilnya acak (misalnya 20 dari 50 soal topik Kerucut) untuk kelasnya.
- **Penugasan dan analitik**: mode belajar atau simulasi, tenggat, sebaran nilai, persentase benar per butir.
- **Latihan mandiri, paket TKA/UN, rencana belajar**, dan **pemantauan orang tua/wali**.
- **Perpustakaan PDF**: admin dan guru menyimpan buku referensi, peserta mengunduhnya.
- **Telaah konten**, impor/ekspor CSV, cakupan bank, membership, les berbayar, dan pencairan guru.
- **Landing page** (`/`) dan menu **Panduan penggunaan** bergambar (`/panduan`).
- Dashboard bergrafik untuk setiap peran.

| Bagian | Alamat | Dipakai oleh |
|---|---|---|
| Landing page | `https://bimbel.pluto-edukasi.com` | Siapa saja |
| Panduan penggunaan | `https://bimbel.pluto-edukasi.com/panduan` | Siapa saja (juga lewat menu **Bantuan** di aplikasi) |
| Aplikasi | `https://bimbel.pluto-edukasi.com/dashboard` | Admin, editor, penelaah, keuangan, admin sekolah, guru, siswa, orang tua |
| Cari guru les | `https://bimbel.pluto-edukasi.com/guru` | Publik |
| API soal | `https://bimbel.pluto-edukasi.com/api/v1/questions` | Aplikasi Pluto lain (hanya soal approved/published, tanpa kunci) |

Folder `vendor/` (PHP) dan `public/build/` (CSS/JS yang sudah dikompilasi) sudah disertakan. **Server tidak perlu Node.js, npm, maupun Composer.**

Contoh di panduan ini memakai alamat `bimbel.pluto-edukasi.com`. Ganti bila Anda memakai alamat lain.

---


> **Baru di v1.1:** setiap halaman kini memuat tautan ke situs induk **Pluto Edukasi** (https://pluto-edukasi.com) di header dan footer. Alamatnya diatur lewat `PLUTO_EDUKASI_URL` di `.env`; bila baris ini tidak ada, otomatis memakai https://pluto-edukasi.com. Setelah mengubahnya, jalankan `php artisan config:cache`. Tidak ada migrasi database untuk perubahan ini.

## 1. Kebutuhan server

| Kebutuhan | Keterangan |
|---|---|
| PHP | **8.3 atau lebih baru** (cPanel › *MultiPHP Manager* / *Select PHP Version*) |
| Ekstensi PHP | `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `fileinfo`, `zip`, `curl`, `dom`, `zlib` |
| Database | MySQL 8 atau **MariaDB 10.6+** (diuji di MariaDB 10.11) |
| HTTPS | **Wajib** (cookie sesi dikirim dengan atribut *secure*) |
| Ruang disk | ±150 MB untuk aplikasi, ditambah ruang untuk PDF perpustakaan dan gambar soal |
| Akses | Terminal cPanel (atau SSH) dan **Cron Jobs** |

Cek di Terminal cPanel:

```bash
php -v
php -m | grep -i -E "pdo_mysql|mbstring|fileinfo|zip"
```

Bila yang muncul bukan 8.3, gunakan jalur PHP lengkap, misalnya `/opt/cpanel/ea-php83/root/usr/bin/php`, dan ganti `php` di semua perintah di bawah dengan jalur itu (termasuk di cron).

---

## 2. Buat subdomain

1. cPanel › **Domains** › **Create A New Domain**.
2. Domain: `bimbel.pluto-edukasi.com`.
3. **Document Root**: `pluto-bimbel/public` (hapus centang *Share document root* bila ada).
4. Simpan, lalu aktifkan HTTPS di cPanel › **SSL/TLS Status** › *Run AutoSSL*.

> Document root **harus** folder `public`. Bila hosting memaksa document root ke folder `pluto-bimbel`, berkas `.htaccess` di folder itu sudah meneruskan semua permintaan ke `public/`. Cara ini hanya cadangan.

---

## 3. Unggah dan ekstrak

1. cPanel › **File Manager** › folder home (`/home/AKUNCPANEL`).
2. Unggah `pluto-bimbel-v1.2.zip` (±29 MB).
3. Di **Terminal** cPanel:

```bash
cd ~
unzip -q pluto-bimbel-v1.2.zip
ls pluto-bimbel
```

Hasilnya folder `~/pluto-bimbel` berisi `app`, `public`, `vendor`, dan lainnya.

---

## 4. Buat database

1. cPanel › **MySQL® Database Wizard**.
2. Nama database, misalnya `plutobimbel` (menjadi `AKUNCPANEL_plutobimbel`).
3. Buat user database, misalnya `plutobimbel`, dengan kata sandi kuat. Catat kata sandinya.
4. Beri user itu **ALL PRIVILEGES** pada database tadi.

---

## 5. Atur `.env`

```bash
cd ~/pluto-bimbel
cp .env.example .env
nano .env
```

Ubah minimal baris berikut:

```ini
APP_URL=https://bimbel.pluto-edukasi.com
# Tautan ke situs induk Pluto Edukasi (tampil di header & footer)
PLUTO_EDUKASI_URL=https://pluto-edukasi.com

DB_DATABASE=AKUNCPANEL_plutobimbel
DB_USERNAME=AKUNCPANEL_plutobimbel
DB_PASSWORD=kata-sandi-database

BIMBEL_WEBHOOK_SECRET=isi-dengan-string-acak-panjang
```

Simpan dengan `Ctrl+O`, `Enter`, lalu `Ctrl+X`. Buat kunci aplikasi:

```bash
php artisan key:generate --force
```

Pengaturan lain (boleh dibiarkan bawaan):

| Variabel | Bawaan | Arti |
|---|---|---|
| `PLUTO_DEMO_LOGIN` | `true` | Panel "Coba sebagai…" di halaman masuk **dan** pengisian data demo saat `migrate --seed` |
| `BIMBEL_PAYMENT_PROVIDER` | `simulasi` | Pembayaran masih simulasi (lihat langkah 13) |
| `BIMBEL_WEBHOOK_SECRET` | contoh | Rahasia HMAC webhook pembayaran. **Wajib diganti** |
| `BIMBEL_PAYOUT_MIN` | `50000` | Minimal pencairan guru (rupiah) |
| `BIMBEL_IMPORT_MAX_MB` | `20` | Ukuran maksimal berkas CSV impor soal |
| `BIMBEL_MEDIA_MAX_KB` | `2048` | Ukuran maksimal gambar soal (KB) |
| `BIMBEL_LIBRARY_MAX_MB` | `64` | Ukuran maksimal PDF perpustakaan (MB) |

---

## 6. Izin folder

```bash
cd ~/pluto-bimbel
chmod -R 775 storage bootstrap/cache
```

---

## 7. Buat tabel dan data

### Pilihan A: dengan data demo (dianjurkan untuk uji coba)

Pastikan `PLUTO_DEMO_LOGIN=true`, lalu:

```bash
cd ~/pluto-bimbel
php artisan migrate --seed --force
```

Proses ini sekitar 1–2 menit. Isinya:

- **Bank soal ±2.280 butir**, semuanya dengan kunci, pembahasan, dan level Bloom:
  - Matematika Kelas VI: 11 topik × 50 soal = 550
  - Matematika Kelas IX: 21 topik × 50 soal = 1.050 (bangun ruang dilengkapi gambar)
  - Matematika Kelas XII: 13 topik × 50 soal = 650 (termasuk histogram dan diagram)
  - Soal kurasi Bahasa Indonesia, Bahasa Inggris, dan IPA/IPAS
- Sebagian besar soal sudah ditelaah dan terbit; sisanya ada di antrean telaah, termasuk beberapa yang ditolak.
- 12 minggu aktivitas: kelas les, set soal, penugasan, jawaban siswa, rencana belajar, dan hubungan orang tua/wali.
- Membership, order, refund, pendapatan guru, dan pencairan.
- 9 buku contoh di perpustakaan (PDF dibuat otomatis) beserta riwayat unduhannya.

### Pilihan B: instalasi bersih (tanpa data demo)

Ubah dulu di `.env`: `PLUTO_DEMO_LOGIN=false`. Lalu:

```bash
cd ~/pluto-bimbel
php artisan migrate --seed --force
php artisan pluto:admin admin@rucisoft.id "Admin Pluto Bimbel"
```

- Perintah pertama membuat tabel dan data acuan (jenjang, kelas, mapel, topik, kerangka TKA, paket membership), lalu memuat bank soal bawaan (±2.270 butir) dengan status **menunggu telaah**.
- Perintah kedua meminta kata sandi admin (minimal 10 karakter, berisi huruf dan angka). Akun ini mendapat peran admin platform, editor, penelaah, dan keuangan.

Bank soal bawaan belum tampil untuk guru dan siswa sampai ditelaah. Ada dua cara menelaahnya:

- satu per satu di menu **Antrean telaah**; atau
- sekaligus, setelah memeriksa sampelnya, dengan perintah berikut:

```bash
php artisan pluto:telaah-massal admin@rucisoft.id --terbitkan
```

Perintah ini meminta konfirmasi lalu menyetujui dan menerbitkan semua soal bawaan atas nama admin tersebut. Setiap persetujuan tercatat di riwayat telaah.

Setelah itu, buat akun staf, guru, dan buku perpustakaan lewat aplikasi.

---

## 8. Optimasi produksi

```bash
cd ~/pluto-bimbel
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Jalankan ulang tiga perintah `*:cache` setiap kali `.env` diubah.

---

## 9. Cron (wajib)

cPanel › **Cron Jobs** › tambahkan, setiap menit (`* * * * *`):

```bash
cd ~/pluto-bimbel && php artisan schedule:run >> /dev/null 2>&1
```

| Jadwal | Tugas |
|---|---|
| Setiap jam | Memindahkan pendapatan guru yang melewati masa tunggu refund ke saldo tersedia |
| Harian 00:30 | Mengakhiri membership yang sudah habis masa berlakunya |

> Tanpa cron, saldo guru tetap "pending" dan membership yang habis tetap aktif.

---

## 10. Batas ukuran unggahan

PDF perpustakaan (maks. 64 MB), gambar soal (maks. 2 MB), dan CSV impor diunggah lewat aplikasi. Berkas `public/.user.ini` sudah berisi nilai yang dianjurkan. Bila tidak berpengaruh, di cPanel › **MultiPHP INI Editor** pilih domain `bimbel.pluto-edukasi.com` lalu atur:

- `upload_max_filesize` 64M
- `post_max_size` 70M
- `memory_limit` 512M
- `max_execution_time` 300

### Penyimpanan berkas

Gambar soal dan PDF perpustakaan disimpan di `~/pluto-bimbel/storage/app/private` (tidak dapat dibuka langsung dari web). Berkas dikirim lewat aplikasi setelah pemeriksaan hak akses. Gambar dikirim dengan header pengaman (CSP sandbox dan `nosniff`). **Tidak perlu** `php artisan storage:link`.

---

## 11. Uji coba

Buka `https://bimbel.pluto-edukasi.com`. Halaman depan menjelaskan masalah guru dan siswa, penyebabnya, solusi Pluto Bimbel, dan langkah memulai. Tekan **Masuk**, lalu klik salah satu kartu di panel **Coba sebagai…**.

### Akun demo (Pilihan A)

Semua akun memakai kata sandi **`demo12345`**.

| Peran | Email | Yang bisa dicoba |
|---|---|---|
| Admin platform | `admin@demo.pluto.id` | Dashboard platform, pengguna, cakupan bank, audit, pengaturan |
| Guru (Sari, Matematika) | `guru@demo.pluto.id` | Kelas & les, **pilih soal dari bank**, penugasan & analitik, penawaran les, pendapatan, perpustakaan |
| Siswa kelas XII | `siswa@demo.pluto.id` | Tugas, latihan mandiri, paket TKA, riwayat hasil, rencana belajar, wali saya |
| Siswa kelas IX | `siswa9@demo.pluto.id` | Latihan bangun ruang bergambar dalam mode belajar |
| Orang tua/wali | `wali@demo.pluto.id` | Dashboard perkembangan dua anak |
| Editor konten | `editor@demo.pluto.id` | Bank soal, tulis soal bergambar, impor/ekspor CSV |
| Penelaah | `penelaah@demo.pluto.id` | Antrean telaah dengan daftar periksa, laporan pembahasan keliru |
| Petugas keuangan | `keuangan@demo.pluto.id` | Order, refund, pencairan guru |
| Admin sekolah | `adminsekolah@demo.pluto.id` | Kelas formal SMA N 3 Nusantara |

### Alur yang dianjurkan

1. **Guru** › **Pilih soal dari bank** › Kelas IX, Matematika. Klik topik **Kerucut**, isi jumlah 20, klik **Ambil acak**, isi judul, lalu **Simpan set**.
2. Di halaman set, pilih kelas **Klinik Matematika Kelas IX**, mode **Belajar**, isi tenggat, lalu **Kirim tugas**.
3. **Siswa kelas IX** › **Tugas saya** › **Kerjakan**. Pada mode belajar, kunci dan pembahasan muncul setelah menjawab.
4. **Guru** › **Penugasan & analitik**: lihat sebaran nilai dan butir di bawah garis 70%.
5. **Editor** › **Tulis soal**: tambahkan gambar, kirim ke telaah. **Penelaah** › **Antrean telaah**: centang daftar periksa, lalu **Setujui & terbitkan**.
6. **Guru** › **Perpustakaan** › **Tambah buku**: unggah PDF. **Siswa** › **Perpustakaan**: unduh buku tersebut.
7. **Siswa kelas XII** › **Membership** › beli **Siswa Plus**. Di halaman bayar, tekan tombol simulasi pembayaran.
8. **Orang tua** › Dashboard: lihat nilai, waktu belajar di rumah, dan topik yang perlu diulang.

---

## 12. Bank soal: impor dan ekspor CSV

- **Editor** › **Impor soal** › unduh **templat** atau **contoh**, isi, unggah untuk pratinjau, periksa galat per baris, lalu **Konfirmasi**. Batch impor dapat di-rollback.
- Level soal diisi di kolom `bloom_level` dengan nilai `C1` sampai `C6`. Tidak ada kolom mudah/sedang/sulit.
- Tombol **Ekspor bank** mengunduh seluruh soal dalam format yang sama, termasuk kunci, pembahasan, dan data gambar.

---

## 13. Pembayaran

Versi ini memakai **penyedia simulasi**: order dibuat, halaman bayar menampilkan tombol simulasi, lalu webhook bertanda tangan HMAC dikirim ke `POST /api/v1/payments/webhook`. Webhook yang dikirim ulang tidak tercatat dua kali, dan tanda tangan yang salah ditolak (401).

Pengaturan **`payments_live` sengaja tidak dapat dinyalakan** dari menu admin. Penyedia pembayaran produksi perlu dipasang dan diuji terpisah sebelum menerima uang sungguhan.

---

## 14. Matikan mode demo setelah uji coba

Di `.env` ubah:

```ini
PLUTO_DEMO_LOGIN=false
```

lalu jalankan `php artisan config:cache`. Panel "Coba sebagai…" hilang dan akun demo tidak dapat masuk tanpa kata sandi.

Untuk memulai bersih dengan data asli, ikuti **Pilihan B** (langkah 7). Perintah `migrate:fresh` di bawah menghapus semua data:

```bash
php artisan migrate:fresh --seed --force
```

---

## 15. Cadangan

| Yang dicadangkan | Cara |
|---|---|
| Database | cPanel › **Backup** › *Download a MySQL Database Backup* |
| Gambar soal dan PDF perpustakaan | folder `~/pluto-bimbel/storage/app/private` |
| Konfigurasi | `~/pluto-bimbel/.env` (simpan di tempat aman, berisi `APP_KEY`) |

---

## 16. Memperbarui instalasi yang sudah ada

Data tetap aman. Zip tidak berisi `.env` maupun berkas unggahan.

```bash
cd ~
unzip -oq pluto-bimbel-vX.Y.zip -d ~/bimbel-baru
cd ~/pluto-bimbel
php artisan down
cp -a ~/bimbel-baru/pluto-bimbel/. ~/pluto-bimbel/
php artisan migrate --force
php artisan config:cache && php artisan route:cache && php artisan view:cache
php artisan up
rm -rf ~/bimbel-baru
```

### Ke Pluto Bimbel v1.2: tema dan logo seragam

Ikuti langkah pembaruan di atas dengan `pluto-bimbel-v1.2.zip`. Versi ini menyeragamkan tampilan dengan seluruh ekosistem Pluto Edukasi: logo P putih di kotak gradasi biru dengan titik emas, warna navy `#0A3F7A`, biru `#0A6CC2`, biru muda `#009DDC`, dan emas `#FDB913`. Logo di header, favicon, dan ikon aplikasi (192/512 px) memakai berkas `public/pluto-icon.svg` yang sama di kelima aplikasi. Data dan pengaturan tidak berubah.

Setelah memperbarui, jalankan `php artisan view:cache`. Bila browser masih menampilkan logo atau warna lama, muat ulang paksa (Ctrl+F5).


---

## Mengatasi masalah

| Gejala | Solusi |
|---|---|
| Error 500 | Lihat `storage/logs/laravel-*.log`. Periksa izin `storage` dan `bootstrap/cache`, lalu `php artisan config:clear`. |
| Halaman putih atau CSS hilang | Pastikan document root `pluto-bimbel/public` dan folder `public/build` ikut terunggah. |
| Gambar panduan tidak tampil | Pastikan folder `public/img/panduan` ikut terunggah. |
| "419 Page Expired" saat masuk | `APP_URL` harus sama persis dengan alamat yang dibuka (https). Jalankan `php artisan config:cache`. |
| Tidak bisa masuk di http:// | Cookie sesi hanya dikirim lewat HTTPS. Aktifkan SSL (langkah 2). |
| Unggah PDF gagal | Naikkan batas unggahan (langkah 10). |
| Soal bawaan tidak muncul untuk guru | Soal masih menunggu telaah (Pilihan B). Telaah di **Antrean telaah** atau dengan `pluto:telaah-massal`. |
| Saldo guru tetap "pending" | Cron belum berjalan (langkah 9). Cek dengan `php artisan schedule:list`. |
| `php artisan` memakai PHP versi lama | Pakai jalur PHP 8.3 lengkap (langkah 1). |

---

## Lampiran: hasil pengujian

Pengujian otomatis (`php artisan test`) dijalankan pada MariaDB 10.11 dengan data demo. Hasilnya **11 tes lulus, 175 asersi**:

- Setiap halaman dibuka oleh setiap peran (admin, guru, siswa, wali, editor, penelaah, keuangan, admin sekolah, tamu), termasuk landing page dan `/panduan`.
- Guru memilih 20 soal, menugaskannya, lalu siswa mengerjakan sampai selesai.
- Mode belajar menampilkan kunci dan pembahasan setelah menjawab.
- Editor menulis soal bergambar, lalu penelaah menerbitkannya.
- Unggah dan unduh PDF perpustakaan; PDF palsu ditolak.
- Pembelian membership lewat webhook bertanda tangan; tanda tangan salah ditolak.
- API soal menyaring Bloom tanpa membocorkan kunci jawaban.
- Ekspor CSV berisi `bloom_level` dan tidak berisi kolom kesulitan.

Instalasi bersih (Pilihan B) juga diuji: `migrate --seed`, `pluto:admin`, dan `pluto:telaah-massal` menerbitkan 2.274 dari 2.274 soal bawaan.

---

Pluto Bimbel · Ekosistem Pluto Edukasi (Perangkat LUnak Tutorial Online) · powered by rucisoft.id
