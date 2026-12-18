<?php

namespace App\Support;

/** Isi menu Panduan penggunaan: bagian → langkah [judul, uraian, gambar di public/panduan]. */
class Guide
{
    public static function sections(): array
    {
        return [
            'mulai' => ['Memulai', 'help', 'Masuk, mendaftar, dan mengenal tampilan.', [
                ['Masuk atau coba akun demo', 'Buka halaman Masuk. Isi email, nomor ponsel, atau nama pengguna dan kata sandi. Untuk mencoba, klik salah satu kartu di panel “Coba sebagai…”; setiap kartu mewakili satu peran dengan data contoh 12 minggu.', 'masuk'],
                ['Mendaftar akun baru', 'Klik Daftar, pilih peran (Siswa, Guru les, atau Orang tua/wali), isi nama dan email/nomor ponsel, lalu buat kata sandi minimal 8 karakter berisi huruf dan angka. Siswa memilih kelasnya dan boleh mengisi kode ajakan guru. Setelah itu masukkan kode verifikasi 6 digit.', 'daftar'],
                ['Mengenal tampilan', 'Menu ada di sisi kiri dan berubah sesuai peran. Kotak cari di atas mencari soal (guru/editor) atau buku (siswa/wali). Ikon lonceng berisi notifikasi; ikon tanda tanya membuka panduan ini. Bila akun Anda punya lebih dari satu peran, ganti peran lewat menu nama Anda di kanan atas.', null],
            ]],
            'guru' => ['Guru', 'school', 'Membuat kelas, memilih soal dari bank, menugaskan, dan membaca analitik.', [
                ['Dashboard guru', 'Ringkasan siswa aktif, les aktif, rata-rata nilai, dan saldo. Grafik memperlihatkan tren nilai per minggu, ketuntasan tiap penugasan, topik terlemah, dan pendapatan.', 'guru-dashboard'],
                ['Membuat kelas dan mengundang siswa', 'Menu Kelas & les → isi formulir “Buat kelas baru”. Di halaman kelas, klik “Buat kode undangan” untuk siswa yang sudah punya akun, atau “Daftarkan siswa baru”. Siswa baru menerima kode aktivasi dan menetapkan kata sandinya sendiri; guru tidak mengetahui kata sandi siswa.', 'kelas'],
                ['Memilih soal dari bank: lihat stok', 'Menu Pilih soal dari bank → pilih Kelas dan Mata pelajaran. Tabel memperlihatkan jumlah soal per topik untuk setiap level Bloom (C1 Mengingat sampai C6 Mencipta). Klik nama topik atau angka untuk menyaring daftar soal.', 'pilih-stok'],
                ['Memilih soal dari bank: centang atau ambil acak', 'Centang soal satu per satu (klik teks soal untuk melihat gambar dan opsinya), atau isi jumlah lalu klik “Ambil acak” dari hasil saringan, misalnya 20 dari 50 soal topik Kerucut. Panel kanan menunjukkan komposisi Bloom. Isi judul, tujuan, durasi, dan kapan pembahasan tampil, lalu klik Simpan set.', 'pilih-acak'],
                ['Menugaskan set ke kelas', 'Di halaman set, pilih kelas (atau siswa tertentu), mode Simulasi atau Belajar, jumlah kesempatan, tenggat, dan kapan nilai dirilis. Klik Kirim tugas; siswa langsung mendapat notifikasi.', 'set-tugaskan'],
                ['Membaca analitik penugasan', 'Menu Penugasan & analitik → pilih tugas. Lihat ketuntasan, sebaran nilai, dan persentase benar per butir. Butir di bawah garis merah 70% perlu dibahas ulang di kelas. Tabel analisis butir menunjukkan opsi yang paling banyak dipilih.', 'analitik'],
                ['Menulis soal sendiri (opsional)', 'Menu Bank soal → Tulis soal. Isi klasifikasi, level Bloom, pertanyaan, opsi, kunci, dan pembahasan. Gambar dapat ditambahkan pada soal, opsi, atau pembahasan (PNG/JPG/WEBP/GIF, maks. 2 MB, wajib deskripsi). Soal baru masuk antrean penelaah sebelum dapat dipakai siswa.', 'tulis-soal'],
                ['Membuka les dan menerima siswa', 'Menu Penawaran les → isi judul, mapel, kelas yang dilayani, kapasitas, dan harga (atau gratis), lalu Terbitkan. Permintaan bergabung muncul di menu Permintaan bergabung untuk diterima atau ditolak.', 'penawaran'],
                ['Pendapatan dan pencairan', 'Menu Pendapatan menampilkan bagi hasil les dan komisi ajakan. Dana pending menjadi tersedia setelah masa tunggu refund. Ajukan pencairan bila saldo tersedia mencapai batas minimum.', 'pendapatan'],
            ]],
            'siswa' => ['Siswa', 'users', 'Mengerjakan tugas, membaca pembahasan, dan berlatih mandiri.', [
                ['Dashboard siswa', 'Lihat tugas menunggu, rata-rata nilai, waktu belajar, rekomendasi topik, grafik perkembangan nilai, dan topik yang perlu diulang (di bawah garis 70%).', 'siswa-dashboard'],
                ['Daftar tugas', 'Menu Tugas saya berisi tab Belum selesai, Lewat tenggat, dan Selesai. Klik Kerjakan untuk mulai atau Lanjutkan bila sempat terhenti.', 'tugas'],
                ['Mengerjakan soal', 'Pilih jawaban; jawaban tersimpan otomatis (tulisan “Tersimpan”). Gunakan nomor di panel kanan untuk berpindah soal. Pada mode belajar, kunci dan pembahasan langsung tampil setelah menjawab. Tekan Kumpulkan bila selesai; bila ada batas waktu, jawaban dikumpulkan otomatis saat waktu habis.', 'kerjakan'],
                ['Membaca hasil dan pembahasan', 'Setelah dikumpulkan (atau setelah guru merilis), buka hasil untuk melihat nilai, soal yang salah, langkah penyelesaian, kesalahan umum, dan tips. Bila menemukan pembahasan keliru, klik “Laporkan soal/pembahasan keliru”.', 'hasil'],
                ['Latihan mandiri', 'Menu Latihan mandiri → pilih mapel, topik, jumlah soal, dan mode. Kartu topik menunjukkan penguasaanmu; mulailah dari yang masih kuning atau abu-abu.', 'latihan'],
                ['Paket TKA dan setipe UN/USBN', 'Menu Paket TKA & UN berisi simulasi berbatas waktu. Soal adalah soal baru buatan Pluto, bukan naskah ujian asli.', 'paket'],
                ['Rencana belajar', 'Menu Rencana belajar: jadwalkan sesi belajar di rumah, lihat topik yang perlu diulang dan rekomendasinya.', 'rencana'],
                ['Menghubungkan orang tua/wali', 'Menu Wali saya → Buat kode wali, lalu berikan kode ke orang tua. Setelah orang tua memasukkan kode, setujui permintaannya di halaman yang sama. Akses dapat dicabut kapan saja.', 'wali-saya'],
            ]],
            'wali' => ['Orang tua/wali', 'users', 'Menghubungkan akun anak dan memantau perkembangannya.', [
                ['Menghubungkan anak', 'Menu Hubungkan anak → masukkan kode dari akun anak dan pilih hubungan. Status menjadi Terhubung setelah anak menyetujui.', 'wali-hubung'],
                ['Memantau perkembangan', 'Dashboard menampilkan nilai, status tugas, waktu belajar di rumah (rencana vs terlaksana), peta penguasaan, dan topik yang perlu diulang. Bila anak lebih dari satu, pilih nama anak di tab atas.', 'wali-dashboard'],
            ]],
            'perpustakaan' => ['Perpustakaan', 'library', 'Mencari, membaca, mengunduh, dan menambah buku referensi PDF.', [
                ['Mencari buku', 'Menu Perpustakaan → saring per kelas, mapel, atau jenis buku. Lencana “PDF” berarti berkas tersedia untuk diunduh; “Tautan resmi” membuka situs sumber.', 'perpustakaan'],
                ['Membaca dan mengunduh', 'Buka buku → Unduh PDF atau Baca di browser. Sebagian buku khusus pengguna terdaftar atau pelanggan aktif.', 'buku'],
                ['Menambah buku (guru, editor, admin)', 'Klik Tambah buku, isi judul dan klasifikasi, unggah PDF (maks. 64 MB) atau isi tautan resmi, tentukan siapa yang boleh mengunduh, lalu centang pernyataan hak berbagi. Guru hanya dapat membuka akses untuk pengguna terdaftar atau pelanggan.', 'tambah-buku'],
            ]],
            'konten' => ['Editor & penelaah', 'check', 'Menjaga mutu bank soal.', [
                ['Menelaah soal', 'Menu Antrean telaah → buka soal. Centang seluruh daftar periksa (kunci, pembahasan, level Bloom, topik, bahasa, gambar, sumber), lalu Setujui & terbitkan, Setujui saja, atau Tolak dengan catatan untuk penulis. Penelaah tidak dapat menyetujui soal buatannya sendiri.', 'telaah'],
                ['Impor soal dari CSV', 'Menu Impor soal → unduh templat, isi (level soal di kolom bloom_level C1–C6), unggah untuk pratinjau, periksa galat per baris, lalu Konfirmasi. Batch dapat di-rollback. Tombol Ekspor bank mengunduh seluruh soal dalam format yang sama.', 'impor'],
                ['Memantau cakupan bank', 'Menu Cakupan bank menunjukkan jumlah soal approved per mapel × kelas terhadap target, serta komposisi LOTS (C1–C2), MOTS (C3), dan HOTS (C4–C6).', 'cakupan'],
            ]],
            'admin' => ['Admin & keuangan', 'shield', 'Mengelola platform dan pembayaran.', [
                ['Dashboard admin', 'Pendaftaran baru, pendapatan, membership aktif, isi bank soal per mapel, aktivitas belajar, dan unduhan perpustakaan.', 'admin-dashboard'],
                ['Pencairan guru', 'Petugas keuangan menyetujui pengajuan, menandai dibayar dengan nomor bukti transfer, atau menolak dengan alasan. Refund dicatat sebagai entri pembalik.', 'pencairan'],
            ]],
        ];
    }
}
