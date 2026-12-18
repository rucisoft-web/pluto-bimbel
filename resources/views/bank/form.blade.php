@php
    $opts = collect($p['options'] ?? [])->values()->all();
    while (count($opts) < 5) $opts[] = ['text' => '', 'image' => null];
    $e = $p['explanation'] ?? [];
    $media = $p['media'] ?? [];
    $stemImg = collect($media)->firstWhere('placement', 'stem');
    $expImg = collect($media)->firstWhere('placement', 'explanation');
    $correct = old('correct', $p['answer_key']['correct_option_ids'][0] ?? 'A');
@endphp
<x-layouts.app :title="$q ? 'Ubah soal '.$q->external_id : 'Tulis soal baru'" subtitle="Setiap soal wajib punya kunci jawaban, pembahasan langkah demi langkah, dan level taksonomi Bloom">
<form method="post" action="{{ $q ? route('bank.update', $q) : route('bank.store') }}" class="space-y-4"
      x-data="{ type: '{{ old('question_type', $p['question_type']) }}', grade: '{{ old('grade_id', $gradeId) }}', subject: '{{ old('subject_id', $subjectId) }}', topic: '{{ old('topic_id', $topicId) }}', topics: @js($topics), offer: @js($offer),
               get subjOk() { return this.offer.filter(o => o.grade_id == this.grade).map(o => o.subject_id) }, get tlist() { return this.topics.filter(t => t.grade_id == this.grade && t.subject_id == this.subject) },
               packMedia() { const out = []; [['_stem_img','stem'],['_exp_img','explanation']].forEach(([n,pl]) => { const v = this.$el.querySelector('[name='+n+']').value; if (v) out.push(Object.assign(JSON.parse(v), {placement: pl})); }); this.$refs.media.value = JSON.stringify(out); } }"
      @submit="packMedia()">
    @csrf @if ($q) @method('put') @endif
    <input type="hidden" name="media" x-ref="media">
    <div class="card"><div class="card-h"><h3 class="card-t">1. Klasifikasi</h3></div>
        <div class="card-b grid sm:grid-cols-3 gap-4">
            <div><label class="label">Kelas <span class="text-rose-600">*</span></label><select name="grade_id" x-model="grade" class="input" required><option value="">Pilih</option>@foreach ($grades as $g)<option value="{{ $g->id }}">{{ $g->level->code }} · {{ $g->name }}</option>@endforeach</select></div>
            <div><label class="label">Mata pelajaran <span class="text-rose-600">*</span></label><select name="subject_id" x-model="subject" class="input" required><option value="">Pilih</option>@foreach ($subjects as $s)<option value="{{ $s->id }}" x-show="subjOk.includes({{ $s->id }})">{{ $s->name }}</option>@endforeach</select></div>
            <div><label class="label">Topik <span class="text-rose-600">*</span></label><select name="topic_id" x-model="topic" class="input" required><option value="">Pilih</option><template x-for="t in tlist" :key="t.id"><option :value="t.id" x-text="t.name" :selected="t.id == topic"></option></template></select></div>
            <div><label class="label">Kurikulum</label><select name="curriculum_id" class="input">@foreach ($curricula as $c)<option value="{{ $c->id }}" @selected(old('curriculum_id', $curriculumId) == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
            <div><label class="label">Tipe soal</label><select name="question_type" x-model="type" class="input"><option value="single_choice">Pilihan ganda</option><option value="true_false">Benar–salah</option></select></div>
            <div><label class="label">Taksonomi Bloom <span class="text-rose-600">*</span></label><select name="bloom_level" class="input">@foreach (\App\Services\QuestionValidator::BLOOM as $b => $l)<option value="{{ $b }}" @selected(old('bloom_level', $p['bloom_level']) === $b)>{{ $b }} · {{ $l }}</option>@endforeach</select></div>
        </div></div>

    <div class="card"><div class="card-h"><h3 class="card-t">2. Pertanyaan</h3></div>
        <div class="card-b space-y-3">
            <textarea name="stem" rows="4" class="input" required placeholder="Tulis pertanyaan…">{{ old('stem', $p['stem'] ?? '') }}</textarea>
            @include('partials.img-slot', ['name' => '_stem_img', 'value' => $stemImg ? ['url' => $stemImg['url'], 'alt' => $stemImg['alt'] ?? ''] : null, 'label' => 'Gambar pada soal (opsional)'])
            <div x-show="type==='single_choice'" class="space-y-2">
                <span class="label">Opsi jawaban (pilih satu kunci). Opsi boleh berupa teks, gambar, atau keduanya.</span>
                @foreach ($opts as $i => $o)
                    <div class="flex gap-2 items-start">
                        <label class="mt-2 flex items-center gap-1 text-sm font-semibold w-10"><input type="radio" name="correct" value="{{ chr(65 + $i) }}" @checked($correct === chr(65 + $i))> {{ chr(65 + $i) }}</label>
                        <div class="flex-1 space-y-1"><input name="options[{{ $i }}][text]" value="{{ old("options.$i.text", $o['text'] ?? '') }}" class="input" placeholder="Teks opsi {{ chr(65 + $i) }}">
                            @include('partials.img-slot', ['name' => "options[$i][image]", 'value' => $o['image'] ?? null, 'label' => 'Gambar opsi'])</div>
                    </div>
                @endforeach
            </div>
            <div x-show="type==='true_false'"><label class="label">Pernyataan tersebut…</label>
                <select name="tf_value" class="input w-48"><option value="true" @selected(($p['answer_key']['correct_value'] ?? true) === true)>Benar</option><option value="false" @selected(($p['answer_key']['correct_value'] ?? true) === false)>Salah</option></select></div>
        </div></div>

    <div class="card"><div class="card-h"><h3 class="card-t">3. Pembahasan</h3></div>
        <div class="card-b grid sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2"><label class="label">Ringkasan jawaban <span class="text-rose-600">*</span></label><input name="summary" value="{{ old('summary', $e['summary'] ?? '') }}" class="input" required></div>
            <div class="sm:col-span-2"><label class="label">Langkah penyelesaian, satu baris per langkah <span class="text-rose-600">*</span></label><textarea name="steps" rows="4" class="input" required>{{ old('steps', implode("\n", $e['steps'] ?? [])) }}</textarea></div>
            <div class="sm:col-span-2">@include('partials.img-slot', ['name' => '_exp_img', 'value' => $expImg ? ['url' => $expImg['url'], 'alt' => $expImg['alt'] ?? ''] : null, 'label' => 'Gambar pada pembahasan (opsional)'])</div>
            <div><label class="label">Tips belajar <span class="text-rose-600">*</span></label><input name="learning_tip" value="{{ old('learning_tip', $e['learning_tip'] ?? '') }}" class="input" required></div>
            <div><label class="label">Kesalahan umum (satu per baris)</label><textarea name="common_mistakes" rows="2" class="input">{{ old('common_mistakes', implode("\n", $e['common_mistakes'] ?? [])) }}</textarea></div>
            <div><label class="label">Rujukan (judul buku/materi) <span class="text-rose-600">*</span></label><input name="reference_title" value="{{ old('reference_title', $e['reference_title'] ?? '') }}" class="input" required></div>
            <div><label class="label">Bagian/halaman <span class="text-rose-600">*</span></label><input name="reference_locator" value="{{ old('reference_locator', $e['reference_locator'] ?? '') }}" class="input" required placeholder="Bab 2, hlm. 41"></div>
            <div><label class="label">Lisensi</label><select name="license_code" class="input">@foreach (\App\Services\QuestionValidator::LICENSES as $l)<option value="{{ $l }}" @selected(old('license_code', $p['license_code'] ?? 'original') === $l)>{{ $l }}</option>@endforeach</select></div>
            <div><label class="label">Semester</label><select name="semester" class="input"><option value="">—</option><option value="1" @selected(($p['semester'] ?? '') == 1)>1</option><option value="2" @selected(($p['semester'] ?? '') == 2)>2</option></select></div>
            <input type="hidden" name="source_title" value="{{ $p['source_title'] ?? '' }}">
        </div></div>
    <div class="flex justify-end gap-2">
        <button class="btn-light" name="submit_review" value="0">Simpan draf</button>
        <button class="btn-primary" name="submit_review" value="1">Simpan & ajukan ke penelaah</button>
    </div>
</form>
</x-layouts.app>
