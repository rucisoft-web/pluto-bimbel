<x-layouts.guest title="Bimbel online untuk meningkatkan mutu belajar">
{{-- HERO --}}
<section class="hero-pluto text-white relative overflow-hidden">
    <div class="absolute -right-24 -top-24 w-96 h-96 rounded-full bg-brand-600/30 blur-3xl"></div>
    <div class="max-w-6xl mx-auto px-4 py-16 lg:py-20 grid lg:grid-cols-2 gap-10 items-center relative">
        <div>
            <span class="inline-block rounded-full bg-white/10 px-3 py-1 text-xs text-accent-500 font-medium mb-4">Untuk guru les, siswa SD–SMA, dan orang tua</span>
            <h1 class="text-3xl lg:text-5xl font-bold leading-tight">Latihan yang tepat sasaran, <span class="text-accent-500">pembahasan yang tuntas</span>, kemajuan yang terlihat.</h1>
            <p class="text-slate-300 mt-5 text-lg">Pluto Bimbel membantu guru memilih soal bermutu sesuai topik dan level berpikir, membantu siswa memahami kesalahannya, dan membantu orang tua melihat perkembangan anak, dalam satu tempat.</p>
            <div class="flex flex-wrap gap-3 mt-7">
                <a href="{{ route('register') }}" class="btn-primary bg-accent-500 text-brand-900 hover:bg-amber-400 px-5 py-2.5">Daftar gratis</a>
                <a href="{{ route('guide') }}" class="btn-light px-5 py-2.5">Lihat panduan</a>
                <a href="{{ route('login') }}" class="px-3.5 py-2.5 text-sm text-white/80 hover:text-white">Coba akun demo →</a>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            @foreach ([['Soal sudah ditelaah', $stats['soal'], 'book'], ['Guru les', $stats['guru'], 'users'], ['Buku referensi', $stats['buku'], 'library'], ['Penawaran les', $stats['les'], 'megaphone']] as [$l, $v, $i])
                <div class="rounded-xl bg-white/5 border border-white/10 p-5"><x-icon :name="$i" class="w-6 h-6 text-accent-500"/><div class="text-3xl font-bold mt-2">{{ number_format($v, 0, ',', '.') }}</div><div class="text-sm text-slate-300">{{ $l }}</div></div>
            @endforeach
        </div>
    </div>
    <nav class="relative border-t border-white/10"><div class="max-w-6xl mx-auto px-4 flex gap-1 overflow-x-auto text-sm">
        @foreach (['masalah' => 'Masalah', 'penyebab' => 'Penyebab', 'solusi' => 'Solusi', 'langkah' => 'Langkah', 'les' => 'Les terbaru'] as $k => $v)<a href="#{{ $k }}" class="px-4 py-3 text-slate-300 hover:text-white whitespace-nowrap">{{ $v }}</a>@endforeach
        <a href="{{ route('guide') }}" class="px-4 py-3 text-accent-500 hover:text-amber-300 whitespace-nowrap ml-auto">Panduan penggunaan →</a>
    </div></nav>
</section>

{{-- MASALAH --}}
<section id="masalah" class="max-w-6xl mx-auto px-4 py-16 scroll-mt-4">
    <div class="max-w-2xl"><span class="b-red">Masalah</span><h2 class="text-2xl lg:text-3xl font-bold mt-2">Apa yang menghambat mutu belajar sehari-hari?</h2>
        <p class="text-slate-600 mt-2">Guru dan siswa sama-sama ingin hasil belajar meningkat. Di lapangan, keduanya menghadapi hambatan yang berbeda tetapi saling terkait.</p></div>
    <div class="grid md:grid-cols-2 gap-6 mt-8">
        <div class="card">
            <div class="card-h"><h3 class="card-t flex items-center gap-2"><span class="w-8 h-8 rounded-lg bg-brand-50 text-brand-600 grid place-items-center"><x-icon name="school" class="w-5 h-5"/></span>Masalah yang dihadapi guru</h3></div>
            <ul class="card-b space-y-3 text-sm text-slate-700">
                @foreach ([
                    ['Waktu habis untuk menyusun soal', 'Membuat soal baru beserta kunci dan pembahasannya memakan banyak jam di luar mengajar.'],
                    ['Soal kurang bervariasi level berpikirnya', 'Latihan cenderung berhenti di mengingat dan menghitung, jarang melatih menganalisis atau mengevaluasi.'],
                    ['Sulit melihat letak kesulitan siswa', 'Nilai akhir terlihat, tetapi topik dan butir mana yang belum dikuasai tidak tampak tanpa analisis manual.'],
                    ['Koreksi dan umpan balik lambat', 'Siswa baru tahu jawabannya salah berhari-hari kemudian, saat materi sudah berganti.'],
                    ['Komunikasi dengan orang tua terbatas', 'Orang tua jarang mendapat gambaran perkembangan yang jelas dan berkala.'],
                ] as [$t, $d])
                    <li class="flex gap-3"><x-icon name="flag" class="w-5 h-5 text-rose-500 shrink-0 mt-0.5"/><span><b class="text-slate-800">{{ $t }}.</b> {{ $d }}</span></li>
                @endforeach
            </ul>
        </div>
        <div class="card">
            <div class="card-h"><h3 class="card-t flex items-center gap-2"><span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 grid place-items-center"><x-icon name="users" class="w-5 h-5"/></span>Masalah yang dihadapi siswa</h3></div>
            <ul class="card-b space-y-3 text-sm text-slate-700">
                @foreach ([
                    ['Tidak tahu harus berlatih apa', 'Siswa mengulang soal yang sudah bisa dan melewatkan topik yang justru lemah.'],
                    ['Jawaban salah tanpa penjelasan', 'Kunci jawaban saja tidak menjelaskan langkah penyelesaian, sehingga kesalahan yang sama terulang.'],
                    ['Latihan tidak terarah ke asesmen', 'Bentuk soal latihan belum tentu sesuai dengan tes yang akan dihadapi, misalnya TKA.'],
                    ['Sumber belajar tercecer', 'Ringkasan materi dan buku latihan tersebar di banyak tempat dan sulit dicari kembali.'],
                    ['Kemajuan tidak terlihat', 'Tanpa catatan perkembangan, siswa sulit merasa termotivasi dan menyusun jadwal belajar.'],
                ] as [$t, $d])
                    <li class="flex gap-3"><x-icon name="flag" class="w-5 h-5 text-rose-500 shrink-0 mt-0.5"/><span><b class="text-slate-800">{{ $t }}.</b> {{ $d }}</span></li>
                @endforeach
            </ul>
        </div>
    </div>
</section>

{{-- PENYEBAB --}}
<section id="penyebab" class="bg-white border-y border-slate-200 scroll-mt-4">
    <div class="max-w-6xl mx-auto px-4 py-16">
        <div class="max-w-2xl"><span class="b-yellow">Penyebab</span><h2 class="text-2xl lg:text-3xl font-bold mt-2">Mengapa masalah itu terus terjadi?</h2>
            <p class="text-slate-600 mt-2">Akar masalahnya bukan kemauan, melainkan alat dan alur kerja yang belum mendukung.</p></div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-8">
            @foreach ([
                ['layers', 'Belum ada bank soal bersama yang terkurasi', 'Setiap guru membuat soal sendiri dari nol; soal yang sudah baik tidak dipakai ulang dan tidak ditelaah orang lain.'],
                ['target', 'Soal tidak diberi label level berpikir', 'Tanpa penanda taksonomi Bloom (C1–C6), guru sulit menyeimbangkan soal LOTS, MOTS, dan HOTS dalam satu paket.'],
                ['chart', 'Data hasil latihan tidak terolah', 'Jawaban siswa tersimpan di kertas atau lembar terpisah, sehingga analisis per butir dan per topik jarang dilakukan.'],
                ['clock', 'Umpan balik bergantung pada koreksi manual', 'Kunci dan pembahasan hanya tersedia setelah guru sempat memeriksa, bukan saat siswa membutuhkannya.'],
                ['book', 'Sumber belajar tidak terhubung dengan latihan', 'Buku referensi dan ringkasan tidak dikaitkan dengan topik yang sedang dilatih.'],
                ['users', 'Peran guru, siswa, dan orang tua terpisah', 'Tidak ada satu tempat yang memperlihatkan tugas, hasil, dan rencana belajar kepada ketiganya.'],
            ] as [$i, $t, $d])
                <div class="rounded-xl border border-slate-200 p-5"><x-icon :name="$i" class="w-6 h-6 text-amber-600"/><h3 class="font-semibold mt-3">{{ $t }}</h3><p class="text-sm text-slate-600 mt-1">{{ $d }}</p></div>
            @endforeach
        </div>
    </div>
</section>

{{-- SOLUSI --}}
<section id="solusi" class="max-w-6xl mx-auto px-4 py-16 scroll-mt-4">
    <div class="max-w-2xl"><span class="b-green">Solusi</span><h2 class="text-2xl lg:text-3xl font-bold mt-2">Apa yang diberikan Pluto Bimbel?</h2>
        <p class="text-slate-600 mt-2">Setiap solusi menjawab satu penyebab di atas.</p></div>
    <div class="grid md:grid-cols-2 gap-4 mt-8">
        @foreach ([
            ['layers', 'Bank soal bersama yang ditelaah', 'Ribuan soal per kelas, mapel, dan topik. Setiap soal lolos daftar periksa penelaah sebelum dipakai siswa: kunci benar, pembahasan runtut, sumber jelas.', 'Menjawab: guru kehabisan waktu menyusun soal'],
            ['target', 'Label taksonomi Bloom C1–C6', 'Guru menyaring soal per level berpikir dan melihat komposisi LOTS–MOTS–HOTS paket yang sedang disusun.', 'Menjawab: soal kurang bervariasi'],
            ['plus', 'Pilih 20 dari 500 soal dalam beberapa klik', 'Matriks topik × Bloom memperlihatkan stok soal. Centang satu per satu atau ambil acak, lalu tugaskan ke kelas.', 'Menjawab: penyusunan paket lama'],
            ['bolt', 'Pembahasan langkah demi langkah dan mode belajar', 'Setiap soal punya kunci, langkah penyelesaian, kesalahan umum, dan tips. Pada mode belajar, pembahasan langsung muncul setelah siswa menjawab.', 'Menjawab: umpan balik lambat'],
            ['image', 'Soal bergambar', 'Bangun ruang, kubus, histogram, dan diagram tampil jelas, termasuk pada opsi jawaban.', 'Menjawab: soal geometri dan data sulit dipahami'],
            ['chart', 'Analitik per butir dan per topik', 'Persentase benar per butir, sebaran jawaban, dan penguasaan topik tiap siswa langsung terlihat setelah tugas dikumpulkan.', 'Menjawab: letak kesulitan tidak terlihat'],
            ['target', 'Paket latihan setipe TKA', 'Simulasi berbatas waktu dengan soal baru buatan Pluto (bukan naskah ujian asli).', 'Menjawab: latihan tidak terarah ke asesmen'],
            ['library', 'Perpustakaan PDF', 'Ringkasan materi dan buku latihan dapat diunduh; buku resmi ditautkan ke sumbernya.', 'Menjawab: sumber belajar tercecer'],
            ['users', 'Dashboard untuk setiap peran', 'Guru, siswa, orang tua, penelaah, dan admin masing-masing punya grafik perkembangan yang relevan.', 'Menjawab: kemajuan tidak terlihat'],
            ['calendar', 'Rencana belajar dan rekomendasi', 'Topik di bawah 70% penguasaan otomatis direkomendasikan untuk diulang; siswa menjadwalkan sesi belajar di rumah.', 'Menjawab: siswa tidak tahu harus berlatih apa'],
        ] as [$i, $t, $d, $a])
            <div class="card card-b flex gap-4"><span class="w-11 h-11 rounded-xl bg-brand-50 text-brand-600 grid place-items-center shrink-0"><x-icon :name="$i" class="w-6 h-6"/></span>
                <div><h3 class="font-semibold">{{ $t }}</h3><p class="text-sm text-slate-600 mt-1">{{ $d }}</p><p class="text-xs text-emerald-700 mt-2">✓ {{ $a }}</p></div></div>
        @endforeach
    </div>
</section>

{{-- LANGKAH --}}
<section id="langkah" class="bg-brand-900 text-white scroll-mt-4" x-data="{ tab: 'guru' }">
    <div class="max-w-6xl mx-auto px-4 py-16">
        <div class="max-w-2xl"><span class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium bg-white/10 text-accent-500">Langkah</span><h2 class="text-2xl lg:text-3xl font-bold mt-2">Bagaimana memulainya?</h2>
            <p class="text-slate-300 mt-2">Langkah singkat untuk guru, siswa, dan orang tua. Rincian bergambar ada di <a href="{{ route('guide') }}" class="text-accent-500 underline">Panduan penggunaan</a>.</p></div>
        <div class="flex gap-2 mt-6">
            @foreach (['guru' => 'Guru', 'siswa' => 'Siswa', 'wali' => 'Orang tua/wali'] as $k => $v)<button class="px-4 py-2 rounded-lg text-sm font-medium" :class="tab==='{{ $k }}' ? 'bg-accent-500 text-brand-900' : 'bg-white/10 text-white hover:bg-white/15'" @click="tab='{{ $k }}'">{{ $v }}</button>@endforeach
        </div>
        @php $steps = [
            'guru' => [['Daftar sebagai guru', 'Pilih peran Guru les, isi mapel yang diajar, lalu verifikasi kontak.'], ['Buat kelas atau les', 'Menu Kelas & les. Undang siswa dengan kode, atau daftarkan siswa baru (siswa mengaktifkan sendiri).'], ['Pilih soal dari bank', 'Pilih kelas & mapel, saring topik dan level Bloom, centang soal atau ambil acak, lalu simpan set.'], ['Tugaskan ke kelas', 'Atur mode (belajar/simulasi), tenggat, kesempatan, dan kapan pembahasan dirilis.'], ['Pantau dan tindak lanjuti', 'Buka Penugasan & analitik: ketuntasan, sebaran nilai, persentase benar per butir. Bahas ulang butir yang di bawah 70%.']],
            'siswa' => [['Daftar sebagai siswa', 'Pilih kelas, isi kode ajakan guru bila ada, lalu verifikasi kontak.'], ['Gabung ke kelas', 'Buka tautan/kode undangan dari guru, atau cari les di menu Les & guru.'], ['Kerjakan tugas', 'Menu Tugas saya. Jawaban tersimpan otomatis; tekan Kumpulkan bila selesai.'], ['Pelajari pembahasan', 'Lihat langkah penyelesaian setiap soal, terutama yang salah. Laporkan bila pembahasan keliru.'], ['Berlatih mandiri dan rencanakan', 'Latihan mandiri per topik dalam mode belajar, simulasi paket TKA, dan susun jadwal di Rencana belajar.']],
            'wali' => [['Daftar sebagai orang tua/wali', 'Pilih peran Orang tua/wali saat mendaftar.'], ['Minta kode dari anak', 'Anak membuat kode di menu Wali saya (berlaku 3 hari, sekali pakai).'], ['Hubungkan akun', 'Masukkan kode di menu Hubungkan anak. Anak menyetujui permintaan.'], ['Pantau perkembangan', 'Dashboard menampilkan nilai, status tugas, waktu belajar di rumah, dan topik yang perlu diulang.'], ['Dukung belajar anak', 'Bayarkan les atau membership bila diperlukan, dan dampingi jadwal belajar.']],
        ]; @endphp
        @foreach ($steps as $k => $list)
            <ol x-show="tab==='{{ $k }}'" class="grid md:grid-cols-5 gap-3 mt-6">
                @foreach ($list as $n => [$t, $d])
                    <li class="rounded-xl bg-white/5 border border-white/10 p-4"><span class="w-8 h-8 rounded-full bg-accent-500 text-brand-900 font-bold grid place-items-center">{{ $n + 1 }}</span><h3 class="font-semibold mt-3">{{ $t }}</h3><p class="text-sm text-slate-300 mt-1">{{ $d }}</p></li>
                @endforeach
            </ol>
        @endforeach
        <div class="mt-8 flex flex-wrap gap-3"><a href="{{ route('register') }}" class="btn-primary bg-accent-500 text-brand-900 hover:bg-amber-400">Mulai sekarang</a><a href="{{ route('guide') }}" class="btn-light">Buka panduan bergambar</a></div>
    </div>
</section>

@if ($offers->isNotEmpty())
<section id="les" class="max-w-6xl mx-auto px-4 py-16 scroll-mt-4"><div class="flex justify-between items-end mb-4"><h2 class="text-2xl font-bold">Les terbaru</h2><a href="{{ route('tutors.index') }}" class="text-sm text-brand-700">Lihat semua</a></div>
    <div class="grid md:grid-cols-3 gap-4">@foreach ($offers as $o)@include('public._offer-card', ['o' => $o])@endforeach</div></section>
@endif
</x-layouts.guest>
