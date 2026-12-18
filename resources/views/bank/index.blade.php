@php use App\Services\Catalog; @endphp
<x-layouts.app title="Bank soal" :subtitle="number_format($items->total(), 0, ',', '.').' butir cocok dengan filter'.($teacherOnly ? ' · guru melihat butir approved dan buatannya sendiri' : '')">
    <x-slot:header>
        @if (in_array(session('role'), ['teacher', 'editor', 'platform_admin']))<a href="{{ route('bank.create', array_filter(['grade_id' => $f['grade_id'] ?? null, 'subject_id' => $f['subject_id'] ?? null])) }}" class="btn-light"><x-icon name="pencil" class="w-4 h-4"/> Tulis soal</a>@endif
        @if (session('role') === 'teacher')<a href="{{ route('sets.create') }}" class="btn-primary"><x-icon name="plus" class="w-4 h-4"/> Pilih soal untuk kelas</a>@endif
    </x-slot:header>
    <form class="card card-b mb-4 grid sm:grid-cols-2 lg:grid-cols-8 gap-3 items-end" x-data @change="if ($event.target.name==='grade_id'||$event.target.name==='subject_id') { $el.querySelector('[name=topic_id]').value=''; } $el.submit()">
        <div class="lg:col-span-2"><label class="label">Cari teks / ID</label><input name="q" value="{{ $f['q'] ?? '' }}" class="input"></div>
        <div><label class="label">Kelas</label><select name="grade_id" class="input"><option value="">Semua</option>@foreach ($grades as $g)<option value="{{ $g->id }}" @selected(($f['grade_id'] ?? '') == $g->id)>{{ $g->level->code }} {{ $g->code }}</option>@endforeach</select></div>
        <div><label class="label">Mapel</label><select name="subject_id" class="input"><option value="">Semua</option>@foreach ($subjects as $s)<option value="{{ $s->id }}" @selected(($f['subject_id'] ?? '') == $s->id)>{{ $s->name }}</option>@endforeach</select></div>
        <div class="lg:col-span-2"><label class="label">Topik</label><select name="topic_id" class="input" @disabled($topics->isEmpty())><option value="">{{ $topics->isEmpty() ? 'Pilih kelas & mapel dulu' : 'Semua topik' }}</option>@foreach ($topics as $t)<option value="{{ $t->id }}" @selected(($f['topic_id'] ?? '') == $t->id)>{{ $t->parent_id ? '— ' : '' }}{{ $t->name }}</option>@endforeach</select></div>
        <div><label class="label">Tipe</label><select name="type" class="input"><option value="">Semua</option><option value="single_choice" @selected(($f['type'] ?? '') === 'single_choice')>Pilihan ganda</option><option value="true_false" @selected(($f['type'] ?? '') === 'true_false')>Benar–salah</option></select></div>
        <div><label class="label">Status</label><select name="status" class="input"><option value="">Semua</option>@foreach (['draft', 'in_review', 'approved', 'published', 'rejected'] as $s)<option value="{{ $s }}" @selected(($f['status'] ?? '') === $s)>{{ Catalog::statusLabel($s) }}</option>@endforeach</select></div>
        <input type="hidden" name="bloom" value="{{ $f['bloom'] ?? '' }}">
    </form>
    <div class="flex flex-wrap gap-2 mb-4 items-center">
        <span class="text-xs text-slate-500 mr-1">Taksonomi Bloom:</span>
        <a href="{{ request()->fullUrlWithQuery(['bloom' => null, 'page' => null]) }}" class="{{ empty($f['bloom']) ? 'b-blue ring-2 ring-brand-500' : 'b-gray' }}">Semua · {{ $counts->sum() }}</a>
        @foreach (\App\Services\QuestionValidator::BLOOM as $b => $lbl)
            <a href="{{ request()->fullUrlWithQuery(['bloom' => $b, 'page' => null]) }}" class="{{ Catalog::bloomBadge($b) }} {{ ($f['bloom'] ?? '') === $b ? 'ring-2 ring-brand-500' : '' }}">{{ $b }} {{ $lbl }} · {{ $counts[$b] ?? 0 }}</a>
        @endforeach
    </div>
    <div class="card overflow-x-auto">
        <table class="tbl">
            <thead><tr><th>ID</th><th>Soal</th><th>Kelas · Mapel</th><th>Topik</th><th>Bloom</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($items as $q)
                <tr>
                    <td class="text-xs text-slate-500 whitespace-nowrap"><a href="{{ route('bank.show', $q) }}" class="text-brand-700 font-medium">{{ $q->external_id }}</a></td>
                    <td class="max-w-xl"><a href="{{ route('bank.show', $q) }}" class="hover:text-brand-700">{{ \Illuminate\Support\Str::limit($q->currentVersion?->stem, 140) }}</a>
                        @if (! empty($q->currentVersion?->media_json))<span class="b-purple ml-1"><x-icon name="image" class="w-3 h-3 mr-0.5"/>gambar</span>@endif
                        @if ($q->question_type === 'true_false')<span class="b-gray ml-1">B/S</span>@endif</td>
                    <td class="whitespace-nowrap text-xs">{{ $q->level->code }} {{ $q->grade->code }} · {{ $q->subject->short ?? $q->subject->name }}</td>
                    <td class="text-xs">{{ $q->topic?->name }}</td>
                    <td><span class="{{ Catalog::bloomBadge($q->bloom_level) }}" title="{{ Catalog::bloomLabel($q->bloom_level) }}">{{ $q->bloom_level }}</span></td>
                    <td><span class="{{ Catalog::statusBadge($q->status) }}">{{ Catalog::statusLabel($q->status) }}</span></td>
                </tr>
            @empty<tr><td colspan="6" class="text-center text-slate-500 py-8">Tidak ada soal yang cocok.</td></tr>@endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
</x-layouts.app>
