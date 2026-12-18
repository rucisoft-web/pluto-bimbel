@php use App\Services\Catalog; @endphp
<x-layouts.app :title="$set->title" :subtitle="$set->grade->level->code.' '.$set->grade->name.' · '.$set->subject->name.' · '.$items->count().' soal · '.$set->purposeLabel()">
    <x-slot:header><form method="post" action="{{ route('sets.duplicate', $set) }}">@csrf<button class="btn-light">Salin set</button></form></x-slot:header>
    <div class="grid lg:grid-cols-3 gap-4 mb-4">
        <x-chart :spec="$bloomChart" title="Sebaran taksonomi Bloom" sub="Jumlah butir per level C1–C6"/>
        <x-chart :spec="$topicChart" title="Sebaran topik" sub="Butir per topik"/>
        <div class="card" x-data="{ cls: '{{ $classes->first()?->id }}' }">
            <div class="card-h"><h3 class="card-t">Tugaskan ke kelas</h3></div>
            @if ($classes->isEmpty())<div class="card-b text-sm text-slate-500">Buat kelas atau les dulu di <a class="text-brand-700" href="{{ route('classes.index') }}">Kelas & les</a>.</div>@else
            <form method="post" action="{{ route('sets.assign', $set) }}" class="card-b space-y-3">@csrf
                <div><label class="label">Kelas / les</label><select name="classroom_id" x-model="cls" class="input">@foreach ($classes as $c)<option value="{{ $c->id }}">{{ $c->name }} ({{ $c->active_members_count }} siswa)</option>@endforeach</select></div>
                @foreach ($classes as $c)
                    <details x-show="cls==='{{ $c->id }}'" class="text-sm"><summary class="cursor-pointer text-slate-600">Hanya siswa tertentu (opsional)</summary>
                        <div class="mt-2 max-h-36 overflow-y-auto space-y-1">@foreach ($c->students as $st)<label class="flex items-center gap-2"><input type="checkbox" name="student_ids[]" value="{{ $st->id }}" :disabled="cls!=='{{ $c->id }}'" class="rounded border-slate-300"> {{ $st->name }}</label>@endforeach</div></details>
                @endforeach
                <div class="grid grid-cols-2 gap-2">
                    <div><label class="label">Mode</label><select name="mode" class="input"><option value="simulation">Simulasi (nilai)</option><option value="learning">Belajar (umpan balik langsung)</option></select></div>
                    <div><label class="label">Kesempatan</label><input type="number" name="max_attempts" value="1" min="1" max="5" class="input"></div>
                </div>
                <div><label class="label">Tenggat (WIB)</label><input type="datetime-local" name="due_at" value="{{ now()->timezone('Asia/Jakarta')->addDays(7)->setTime(21, 0)->format('Y-m-d\TH:i') }}" class="input"></div>
                <div><label class="label">Nilai & pembahasan dirilis</label><select name="release_policy" class="input"><option value="after_submit">Setelah siswa mengumpulkan</option><option value="after_due">Setelah tenggat</option><option value="manual">Saat saya rilis</option><option value="immediate">Langsung per soal</option></select></div>
                <button class="btn-primary w-full justify-center">Kirim tugas</button>
            </form>@endif
        </div>
    </div>
    @if ($set->assignments->isNotEmpty())
        <div class="card mb-4"><div class="card-h"><h3 class="card-t">Riwayat penugasan</h3></div><div class="card-b flex flex-wrap gap-2">
            @foreach ($set->assignments as $a)<a href="{{ route('assignments.show', $a) }}" class="b-blue">{{ $a->classroom?->name ?? $a->kindLabel() }} · {{ $a->created_at->translatedFormat('d M') }}</a>@endforeach</div></div>
    @endif
    <div class="card divide-y divide-slate-100">
        <div class="card-h"><h3 class="card-t">Daftar soal (versi terkunci saat ditugaskan)</h3></div>
        @foreach ($items as $it)
            @php $v = $it->version; @endphp
            <details class="px-5 py-3 group">
                <summary class="cursor-pointer flex gap-3 items-start list-none"><span class="w-7 h-7 shrink-0 rounded-full bg-brand-50 text-brand-700 grid place-items-center text-xs font-semibold">{{ $it->position }}</span>
                    <span class="flex-1 text-sm line-clamp-2 group-open:line-clamp-none">{{ $v->stem }}</span>
                    <span class="{{ Catalog::bloomBadge($v->question->bloom_level) }}">{{ $v->question->bloom_level }}</span><span class="b-gray hidden sm:inline-flex">{{ $v->question->topic->name }}</span></summary>
                <div class="mt-3 pl-10">@include('partials.question', ['stem' => '', 'media' => $v->media_json ?? [], 'type' => $v->question->question_type, 'key' => $v->answerKey->answer_key_json, 'options' => $v->options->map(fn ($o) => ['id' => $o->option_id, 'text' => $o->text, 'image' => $o->image_json])->all()])</div>
            </details>
        @endforeach
    </div>
</x-layouts.app>
