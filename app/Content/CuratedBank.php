<?php

namespace App\Content;

/**
 * Contoh butir orisinal untuk kombinasi selain Matematika VI/IX/XII.
 * Jumlahnya sengaja kecil: laporan cakupan menampilkan kekurangan yang masih harus diisi tim konten.
 */
class CuratedBank
{
    /** [level, kelas, mapel, topik(akhiran), bloom, tipe, soal, opsi|nilai, kunci, ringkasan, langkah, tip] */
    private const ITEMS = [
        // Bahasa Indonesia kelas 6
        ['SD', 6, 'BIN', 'TEKS-INFORMASI', 'C2', 'sc', "Bacalah teks berikut.\nSetiap pagi, warga Desa Sukamaju bergotong royong membersihkan saluran air. Kegiatan itu membuat desa terhindar dari banjir saat musim hujan.\nGagasan utama teks tersebut adalah …", ['Gotong royong membersihkan saluran air mencegah banjir.', 'Musim hujan selalu datang setiap pagi.', 'Warga Desa Sukamaju tidak menyukai banjir.', 'Saluran air di desa sangat panjang.'], 'A', 'Gagasan utama merangkum isi seluruh paragraf: kegiatan gotong royong dan manfaatnya.', ['Temukan kalimat yang paling umum.', 'Periksa apakah kalimat lain menjelaskannya.'], 'Gagasan utama sering ada di kalimat pertama.'],
        ['SD', 6, 'BIN', 'KEBAHASAAN', 'C1', 'sc', 'Kata baku di antara pilihan berikut adalah …', ['Apotek', 'Apotik', 'Aktifitas', 'Nasehat'], 'A', 'Bentuk baku: apotek, aktivitas, nasihat.', ['Bandingkan dengan KBBI.'], 'Biasakan memeriksa KBBI.'],
        ['SD', 6, 'BIN', 'TEKS-SASTRA', 'C3', 'tf', 'Pernyataan: Dalam pantun, baris pertama dan kedua disebut sampiran, sedangkan baris ketiga dan keempat disebut isi.', true, null, 'Pantun empat baris: dua baris sampiran, dua baris isi.', ['Ingat struktur pantun a-b-a-b.'], 'Isi pantun memuat maksud penyampai.'],
        ['SD', 6, 'BIN', 'MENULIS', 'C4', 'sc', 'Kalimat yang menggunakan tanda koma dengan tepat adalah …', ['Ibu membeli sayur, buah, dan ikan di pasar.', 'Ibu membeli, sayur buah dan ikan di pasar.', 'Ibu, membeli sayur buah dan ikan di pasar.', 'Ibu membeli sayur buah, dan, ikan di pasar.'], 'A', 'Koma memisahkan unsur perincian sebelum kata dan.', ['Kenali perincian.', 'Letakkan koma di antara unsur.'], 'Gunakan koma untuk perincian tiga unsur atau lebih.'],
        ['SD', 6, 'BIN', 'TEKS-INFORMASI', 'C5', 'sc', "Dina menulis: \"Semua anak suka bermain bola karena teman sekelasku suka bermain bola.\" Penilaian yang tepat terhadap simpulan Dina adalah …", ['Simpulan terlalu umum karena didasarkan pada sedikit contoh.', 'Simpulan tepat karena berdasarkan pengalaman.', 'Simpulan tepat karena memakai kata semua.', 'Simpulan salah karena anak tidak suka bermain.'], 'A', 'Generalisasi dari satu kelas tidak mewakili semua anak.', ['Periksa luas bukti.', 'Bandingkan dengan cakupan simpulan.'], 'Waspadai kata "semua" dalam simpulan.'],
        // Bahasa Indonesia kelas 9
        ['SMP', 9, 'BIN', 'TEKS-INFORMASI', 'C2', 'sc', "Cermati kutipan teks laporan percobaan berikut.\nAir garam dipanaskan sampai mendidih. Setelah airnya habis menguap, tersisa kristal putih di dasar panci.\nKalimat simpulan yang sesuai adalah …", ['Garam tidak ikut menguap ketika air garam dipanaskan.', 'Panci menghasilkan kristal putih.', 'Air garam tidak dapat mendidih.', 'Kristal putih berasal dari udara.'], 'A', 'Garam tertinggal karena hanya air yang menguap.', ['Hubungkan langkah dan hasil percobaan.'], 'Simpulan harus didukung data percobaan.'],
        ['SMP', 9, 'BIN', 'KEBAHASAAN', 'C3', 'sc', 'Kalimat pasif dari "Panitia menyusun jadwal lomba" adalah …', ['Jadwal lomba disusun oleh panitia.', 'Panitia disusun jadwal lomba.', 'Jadwal lomba menyusun panitia.', 'Panitia menyusunkan jadwal lomba.'], 'A', 'Objek menjadi subjek; predikat berawalan di-.', ['Pindahkan objek ke depan.', 'Ubah me- menjadi di-.'], 'Pelaku dapat ditandai kata oleh.'],
        ['SMP', 9, 'BIN', 'TEKS-SASTRA', 'C4', 'tf', 'Pernyataan: Alur mundur menceritakan peristiwa masa lalu setelah peristiwa masa kini.', true, null, 'Alur mundur (kilas balik) bergerak ke masa lalu.', ['Perhatikan urutan waktu peristiwa.'], 'Cari penanda waktu seperti "dulu", "teringat".'],
        ['SMP', 9, 'BIN', 'MENULIS', 'C6', 'sc', 'Kamu ingin menulis teks persuasif agar teman membawa botol minum sendiri. Kalimat pembuka yang paling efektif adalah …', ['Setiap hari sekolah kita membuang ratusan botol plastik; mari mulai mengubahnya dari tas kita sendiri.', 'Botol plastik terbuat dari minyak bumi.', 'Saya punya botol minum berwarna biru.', 'Plastik ditemukan pada abad ke-19.'], 'A', 'Pembuka persuasif memuat fakta yang dekat dengan pembaca dan ajakan.', ['Tentukan tujuan teks.', 'Pilih pembuka yang menarik dan mengajak.'], 'Gabungkan data dan ajakan.'],
        // Bahasa Indonesia kelas 12
        ['SMA', 12, 'BIN', 'TEKS-INFORMASI', 'C4', 'sc', "Bacalah paragraf berikut.\nPenggunaan transportasi umum menurunkan kemacetan. Namun, sebagian warga enggan beralih karena jadwal yang tidak tepat waktu. Oleh karena itu, ketepatan jadwal harus menjadi prioritas.\nPola pengembangan paragraf tersebut adalah …", ['Sebab–akibat yang berujung pada saran', 'Definisi', 'Klasifikasi', 'Perbandingan'], 'A', 'Paragraf menjelaskan penyebab enggan beralih lalu mengajukan saran.', ['Cari penanda hubungan (namun, oleh karena itu).'], 'Konjungsi menandai pola penalaran.'],
        ['SMA', 12, 'BIN', 'KEBAHASAAN', 'C3', 'sc', 'Penulisan daftar pustaka yang tepat untuk buku adalah …', ['Rahman, A. 2024. Menulis Ilmiah. Jakarta: Pena Ilmu.', 'A. Rahman, Menulis Ilmiah, 2024, Pena Ilmu Jakarta.', 'Menulis Ilmiah. Rahman A. Jakarta 2024.', 'Pena Ilmu: Rahman, Menulis Ilmiah 2024.'], 'A', 'Urutan: nama (dibalik), tahun, judul (miring), kota: penerbit.', ['Ingat urutan unsur daftar pustaka.'], 'Konsisten pada satu gaya selingkung.'],
        ['SMA', 12, 'BIN', 'TEKS-SASTRA', 'C5', 'tf', 'Pernyataan: Resensi yang baik hanya memuat kelebihan buku agar pembaca tertarik membeli.', false, null, 'Resensi memuat kelebihan dan kekurangan secara seimbang.', ['Ingat tujuan resensi: menilai.'], 'Penilaian perlu alasan.'],
        // IPA kelas 6
        ['SD', 6, 'IPA', 'ZAT-ENERGI', 'C2', 'sc', 'Kipas angin listrik mengubah energi listrik terutama menjadi energi …', ['gerak', 'kimia', 'cahaya', 'bunyi'], 'A', 'Baling-baling berputar: energi gerak.', ['Amati hasil utama alat.'], 'Sebutkan bentuk energi yang paling dimanfaatkan.'],
        ['SD', 6, 'IPA', 'BUMI-ANTARIKSA', 'C1', 'sc', 'Pergantian siang dan malam disebabkan oleh …', ['rotasi Bumi', 'revolusi Bumi', 'revolusi Bulan', 'gerhana Matahari'], 'A', 'Bumi berputar pada porosnya sekitar 24 jam.', ['Bedakan rotasi dan revolusi.'], 'Rotasi = berputar pada poros.'],
        ['SD', 6, 'IPA', 'MAKHLUK-HIDUP', 'C4', 'sc', 'Pada rantai makanan padi → tikus → ular → elang, jika populasi ular berkurang drastis, yang paling mungkin terjadi adalah …', ['populasi tikus meningkat', 'populasi padi meningkat', 'populasi elang meningkat', 'populasi tikus menurun'], 'A', 'Pemangsa tikus berkurang sehingga tikus bertambah.', ['Tentukan pemangsa dan mangsa ular.', 'Telusuri pengaruhnya.'], 'Perubahan satu populasi memengaruhi populasi lain.'],
        ['SD', 6, 'IPA', 'ZAT-ENERGI', 'C3', 'tf', 'Pernyataan: Rangkaian paralel membuat lampu lain tetap menyala ketika satu lampu putus.', true, null, 'Setiap lampu memiliki jalur arus sendiri.', ['Bayangkan jalur arus.'], 'Rangkaian rumah umumnya paralel.'],
        // Bahasa Inggris kelas 9
        ['SMP', 9, 'BIG', 'READING', 'C2', 'sc', "Read the notice.\nThe school library will be closed on Friday for cleaning. Please return your books by Thursday.\nWhat should students do?", ['Return their books before Friday.', 'Clean the library on Thursday.', 'Borrow books on Friday.', 'Close the library.'], 'A', 'The notice asks students to return books by Thursday.', ['Find the instruction in the notice.'], 'Notices usually contain an instruction.'],
        ['SMP', 9, 'BIG', 'GRAMMAR', 'C3', 'sc', 'My brother ___ football every Sunday morning.', ['plays', 'play', 'playing', 'is play'], 'A', 'Simple present with third-person singular adds -s.', ['Identify the subject.', 'Check the time signal: every Sunday.'], 'Habitual actions use the simple present.'],
        ['SMP', 9, 'BIG', 'VOCABULARY', 'C1', 'tf', 'Statement: "Delicious" has a similar meaning to "tasty".', true, null, 'Both words describe food that tastes good.', ['Recall synonyms.'], 'Learn words in pairs of synonyms.'],
        ['SMP', 9, 'BIG', 'READING', 'C4', 'sc', "Read the text.\nRina wanted to join the art club, but its meeting time was the same as her piano lesson. She asked her piano teacher to move the lesson to Saturday.\nWhy did Rina ask to move her lesson?", ['So that she could join the art club.', 'Because she disliked the piano.', 'Because the art club met on Saturday.', 'So that her teacher could rest.'], 'A', 'The time clash prevented her from joining the club.', ['Find the problem.', 'Find her action and its purpose.'], 'Look for cause and purpose.'],
        // Bahasa Inggris kelas 12
        ['SMA', 12, 'BIG', 'GRAMMAR', 'C3', 'sc', 'If I ___ more time, I would learn another language.', ['had', 'have', 'will have', 'am having'], 'A', 'Second conditional: if + past simple, would + verb.', ['Identify the conditional type.'], 'Unreal present uses the past form.'],
        ['SMA', 12, 'BIG', 'READING', 'C5', 'sc', "Read the opinion.\n\"Online classes are always better than face-to-face classes because students can study anywhere.\"\nWhich response best evaluates the opinion?", ['It overgeneralizes; flexibility is one benefit, but interaction and access also matter.', 'It is correct because studying anywhere is important.', 'It is wrong because students cannot study anywhere.', 'It is correct because it uses the word always.'], 'A', 'A strong evaluation weighs evidence and notes the overgeneralization.', ['Spot absolute words.', 'Consider other factors.'], 'Be careful with "always" and "never".'],
        ['SMA', 12, 'BIG', 'VOCABULARY', 'C2', 'sc', 'The word "reluctant" in "He was reluctant to speak in public" is closest in meaning to …', ['unwilling', 'excited', 'ready', 'proud'], 'A', 'Reluctant means not willing.', ['Use context clues.'], 'Context helps infer meaning.'],
        ['SMA', 12, 'BIG', 'GRAMMAR', 'C4', 'tf', 'Statement: "The report was written by the students" is a passive sentence.', true, null, 'Be + past participle with the agent "by the students".', ['Look for be + V3.'], 'Passive voice focuses on the object.'],
    ];

    public function build(): array
    {
        $out = [];
        $n = [];
        foreach (self::ITEMS as $i => [$lv, $g, $s, $topic, $bloom, $type, $stem, $opts, $key, $sum, $steps, $tip]) {
            $k = "$s$g";
            $n[$k] = ($n[$k] ?? 0) + 1;
            $p = [
                'schema_version' => 'pluto-question-v1', 'external_id' => 'CUR-'.$lv.$g.'-'.$s.'-'.str_pad((string) $n[$k], 3, '0', STR_PAD_LEFT),
                'level_code' => $lv, 'grade_code' => (string) $g, 'subject_code' => $s, 'curriculum_code' => 'KM-2026', 'topic_code' => $s.$g.'-'.$topic,
                'assessment_track' => 'school', 'question_type' => $type === 'sc' ? 'single_choice' : 'true_false', 'bloom_level' => $bloom, 'stem' => $stem,
                'explanation' => ['summary' => $sum, 'steps' => $steps, 'learning_tip' => $tip, 'common_mistakes' => [], 'reference_type' => 'konsep', 'reference_title' => 'Ringkasan konsep Pluto Bimbel', 'reference_locator' => $s.' kelas '.$g],
                'exam_focus_tags' => $g === 6 || $g === 9 || $g === 12 ? (in_array($s, ['BIN', 'MAT'], true) || ($s === 'BIG' && $g === 12) ? ['tka_core'] : ['foundation_tka']) : ['foundation_tka'],
                'source_kind' => 'original_practice', 'source_title' => 'Soal orisinal Pluto Bimbel', 'source_locator' => 'pluto-bimbel/kurasi/'.strtolower($k),
                'license_code' => 'original', 'language_code' => $s === 'BIG' ? 'en' : 'id', 'status_requested' => 'in_review', 'tags' => ['kurasi', 'bloom:'.$bloom],
            ];
            if ($type === 'sc') {
                $ids = ['A', 'B', 'C', 'D'];
                // Acak posisi kunci secara deterministik.
                $rot = $i % 4;
                $ordered = array_merge(array_slice($opts, 4 - $rot), array_slice($opts, 0, 4 - $rot));
                $p['options'] = array_map(fn ($t, $id) => ['id' => $id, 'text' => $t], $ordered, $ids);
                $p['answer_key'] = ['correct_option_ids' => [$ids[array_search($opts[0], $ordered, true)]]];
            } else {
                $p['options'] = [];
                $p['answer_key'] = ['correct_value' => (bool) $opts];
            }
            $out[] = $p;
        }

        return $out;
    }
}
