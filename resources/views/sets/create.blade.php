<x-layouts.app title="Pilih soal dari bank" subtitle="Pilih kelas dan mata pelajaran, saring per topik dan level Bloom, lalu centang soal (atau ambil acak) untuk kelas Anda">
<form method="post" action="{{ route('sets.store') }}" x-data="setBuilder(@js(['bankUrl' => route('sets.bank'), 'offer' => $offer, 'usable' => $usable, 'grade' => (string) $defaults['grade_id'], 'subject' => (string) $defaults['subject_id']]))">
    @csrf
    <div class="card card-b mb-4 grid sm:grid-cols-4 gap-3 items-end">
        <div><label class="label">Kelas</label><select name="grade_id" x-model="grade" @change="load()" class="input"><option value="">Pilih kelas</option>@foreach ($grades as $g)<option value="{{ $g->id }}">{{ $g->level->code }} · {{ $g->name }}</option>@endforeach</select></div>
        <div><label class="label">Mata pelajaran</label><select name="subject_id" x-model="subject" @change="load()" class="input"><option value="">Pilih mapel</option>@foreach ($subjects as $s)<option value="{{ $s->id }}" x-show="subjOk({{ $s->id }})">{{ $s->name }} <template x-if="false"></template></option>@endforeach</select></div>
        <div class="sm:col-span-2 text-sm text-slate-600" x-show="items.length"><b x-text="items.length"></b> soal approved tersedia di bank untuk kelas & mapel ini, dari <b x-text="topics.length"></b> topik.</div>
        <div class="sm:col-span-2 text-sm text-slate-500" x-show="!loading && grade && subject && !items.length">Belum ada soal approved untuk kombinasi ini.</div>
    </div>

    <div class="grid xl:grid-cols-3 gap-4" x-show="items.length" x-cloak>
        <div class="xl:col-span-2 space-y-4">
            {{-- Matriks topik × Bloom --}}
            <div class="card overflow-x-auto"><div class="card-h"><h3 class="card-t">Ketersediaan per topik × taksonomi Bloom</h3><span class="text-xs text-slate-500">Klik angka untuk menyaring</span></div>
                <table class="tbl text-xs"><thead><tr><th>Topik</th>@foreach (\App\Services\QuestionValidator::BLOOM as $b => $l)<th class="text-center" title="{{ $l }}">{{ $b }}</th>@endforeach<th class="text-center">Total</th><th class="text-center">Dipilih</th></tr></thead>
                    <tbody><template x-for="t in topics" :key="t.id"><tr :class="fTopic==t.id ? 'bg-brand-50' : ''">
                        <td><button type="button" class="text-left hover:text-brand-700" @click="fTopic = fTopic==t.id ? '' : t.id; fBloom=''"><span class="block font-medium" x-text="t.name"></span><span class="text-[10px] text-slate-400" x-text="t.chapter"></span></button></td>
                        <template x-for="b in blooms"><td class="text-center"><button type="button" class="min-w-7 rounded px-1.5 py-0.5" :class="t.counts[b] ? (fTopic==t.id && fBloom==b ? 'bg-brand-600 text-white' : 'bg-slate-100 hover:bg-brand-100') : 'text-slate-300'" :disabled="!t.counts[b]" @click="fTopic=t.id; fBloom=b" x-text="t.counts[b]"></button></td></template>
                        <td class="text-center font-semibold" x-text="Object.values(t.counts).reduce((a,b)=>a+b,0)"></td>
                        <td class="text-center"><span :class="pickedIn(t.id) ? 'b-blue' : 'text-slate-300'" x-text="pickedIn(t.id)"></span></td>
                    </tr></template></tbody></table></div>

            {{-- Daftar soal --}}
            <div class="card">
                <div class="card-h flex-wrap">
                    <div class="flex flex-wrap items-center gap-2 text-sm">
                        <select x-model="fTopic" class="input py-1 w-56"><option value="">Semua topik</option><template x-for="t in topics"><option :value="t.id" x-text="t.name" :selected="fTopic==t.id"></option></template></select>
                        <select x-model="fBloom" class="input py-1 w-40"><option value="">Semua Bloom</option><template x-for="b in blooms"><option :value="b" x-text="b+' '+bloomName[b]"></option></template></select>
                        <input x-model="fText" class="input py-1 w-40" placeholder="Cari teks…">
                        <span class="text-slate-500"><b x-text="filtered.length"></b> soal</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="number" min="1" x-model.number="nRandom" class="input py-1 w-16">
                        <button type="button" class="btn-light btn-sm" @click="pickRandom()"><x-icon name="refresh" class="w-4 h-4"/> Ambil acak</button>
                        <button type="button" class="btn-light btn-sm" @click="filtered.forEach(i => toggle(i.id, true))">Pilih semua</button>
                    </div>
                </div>
                <div class="divide-y divide-slate-100 max-h-[640px] overflow-y-auto">
                    <template x-for="i in filtered.slice(0, limit)" :key="i.id">
                        <div class="px-5 py-3 flex gap-3 hover:bg-slate-50" :class="picked.includes(i.id) ? 'bg-brand-50/60' : ''">
                            <input type="checkbox" class="mt-1 rounded border-slate-300" :checked="picked.includes(i.id)" @change="toggle(i.id, $event.target.checked)">
                            <div class="flex-1 min-w-0 cursor-pointer" @click="open = open===i.id ? null : i.id">
                                <div class="flex flex-wrap gap-1.5 mb-1 items-center"><span class="text-[11px] text-slate-400" x-text="i.ext"></span><span :class="badge[i.bloom]" x-text="i.bloom+' '+bloomName[i.bloom]"></span><span class="b-gray" x-show="i.type==='true_false'">Benar–salah</span><span class="b-purple" x-show="i.img">gambar</span></div>
                                <div class="text-sm q-stem" :class="open===i.id ? '' : 'line-clamp-2'" x-text="i.stem"></div>
                                <div x-show="open===i.id" class="mt-2 space-y-1"><img x-show="i.img" :src="i.img" class="q-img max-h-56" alt="Gambar soal">
                                    <template x-for="(o, k) in i.options"><div class="text-xs text-slate-600"><b x-text="String.fromCharCode(65+k)+'.'"></b> <span x-text="o"></span></div></template></div>
                            </div>
                        </div>
                    </template>
                    <div class="px-5 py-3 text-center" x-show="filtered.length > limit"><button type="button" class="btn-light btn-sm" @click="limit += 50">Tampilkan lebih banyak (<span x-text="filtered.length - limit"></span> lagi)</button></div>
                </div>
            </div>
        </div>

        {{-- Ringkasan & simpan --}}
        <div class="space-y-4">
            <div class="card xl:sticky xl:top-20">
                <div class="card-h"><h3 class="card-t">Set soal Anda</h3><span class="b-blue" x-text="picked.length+' soal'"></span></div>
                <div class="card-b space-y-3">
                    <div class="flex h-3 rounded-full overflow-hidden bg-slate-100"><template x-for="b in blooms"><div :style="'width:'+(picked.length ? pickedBloom(b)*100/picked.length : 0)+'%;background:'+bloomColor[b]" :title="b"></div></template></div>
                    <div class="grid grid-cols-3 gap-1 text-[11px]"><template x-for="b in blooms"><div class="flex items-center gap-1"><span class="w-2 h-2 rounded-full" :style="'background:'+bloomColor[b]"></span><span x-text="b+': '+pickedBloom(b)"></span></div></template></div>
                    <p class="text-[11px] text-slate-500">C1–C2 = LOTS (mengingat, memahami), C3 = MOTS (menerapkan), C4–C6 = HOTS (menganalisis, mengevaluasi, mencipta).</p>
                    <template x-for="id in picked"><input type="hidden" name="question_ids[]" :value="id"></template>
                    <div><label class="label">Judul set <span class="text-rose-600">*</span></label><input name="title" class="input" required x-model="title"></div>
                    <div class="grid grid-cols-2 gap-2">
                        <div><label class="label">Tujuan</label><select name="purpose" class="input"><option value="practice">Latihan</option><option value="homework">PR</option><option value="quiz">Kuis</option><option value="diagnostic">Diagnostik</option><option value="remedial">Remedial</option><option value="test_prep">Persiapan tes</option></select></div>
                        <div><label class="label">Durasi (menit)</label><input type="number" name="duration_minutes" class="input" placeholder="bebas"></div>
                    </div>
                    <div><label class="label">Pembahasan tampil</label><select name="explanation_release" class="input"><option value="after_submit">Setelah dikumpulkan</option><option value="immediate">Langsung per soal (mode belajar)</option><option value="after_due">Setelah tenggat</option><option value="manual">Saat saya rilis</option></select></div>
                    <label class="flex items-center gap-2 text-sm"><input type="hidden" name="shuffle_options" value="0"><input type="checkbox" name="shuffle_options" value="1" checked class="rounded border-slate-300"> Acak urutan opsi per siswa</label>
                    <div><label class="label">Tujuan pembelajaran (opsional)</label><textarea name="objective" rows="2" class="input"></textarea></div>
                    <div class="flex gap-2"><button type="button" class="btn-light flex-1 justify-center" @click="picked=[]" :disabled="!picked.length">Kosongkan</button><button class="btn-primary flex-1 justify-center" :disabled="!picked.length">Simpan set</button></div>
                </div>
            </div>
        </div>
    </div>
</form>
<script>
window.setBuilder = (cfg) => ({
    ...cfg, topics: [], items: [], picked: [], fTopic: '', fBloom: '', fText: '', nRandom: 10, limit: 50, open: null, loading: false, title: '',
    blooms: ['C1','C2','C3','C4','C5','C6'],
    bloomName: {C1:'Mengingat',C2:'Memahami',C3:'Menerapkan',C4:'Menganalisis',C5:'Mengevaluasi',C6:'Mencipta'},
    bloomColor: {C1:'#94a3b8',C2:'#1a8bd8',C3:'#10b981',C4:'#fdb913',C5:'#8b5cf6',C6:'#f43f5e'},
    badge: {C1:'b-gray',C2:'b-blue',C3:'b-green',C4:'b-yellow',C5:'b-purple',C6:'b-red'},
    init() { if (this.grade && this.subject) this.load(); },
    subjOk(id) { return !this.grade || this.offer.some(o => o.grade_id == this.grade && o.subject_id == id); },
    async load() {
        this.items = []; this.topics = []; this.picked = []; this.fTopic = ''; this.fBloom = '';
        if (!this.grade || !this.subject) return;
        this.loading = true;
        const r = await fetch(this.bankUrl + '?grade_id=' + this.grade + '&subject_id=' + this.subject, { headers: { Accept: 'application/json' } });
        const j = await r.json(); this.topics = j.topics; this.items = j.items; this.loading = false;
        const g = document.querySelector('[name=grade_id] option:checked')?.textContent.trim(); const s = document.querySelector('[name=subject_id] option:checked')?.textContent.trim();
        if (!this.title) this.title = 'Latihan ' + s + ' ' + (g || '').split('·').pop().trim();
    },
    get filtered() { const q = this.fText.toLowerCase(); return this.items.filter(i => (!this.fTopic || i.topic_id == this.fTopic) && (!this.fBloom || i.bloom === this.fBloom) && (!q || i.stem.toLowerCase().includes(q) || i.ext.toLowerCase().includes(q))); },
    toggle(id, on) { const k = this.picked.indexOf(id); if (on && k < 0) this.picked.push(id); if (!on && k >= 0) this.picked.splice(k, 1); },
    pickRandom() { const pool = this.filtered.filter(i => !this.picked.includes(i.id)).map(i => i.id); for (let n = 0; n < this.nRandom && pool.length; n++) { this.picked.push(pool.splice(Math.floor(Math.random() * pool.length), 1)[0]); } },
    pickedIn(t) { return this.items.filter(i => i.topic_id == t && this.picked.includes(i.id)).length; },
    pickedBloom(b) { return this.items.filter(i => i.bloom === b && this.picked.includes(i.id)).length; },
});
</script>
</x-layouts.app>
