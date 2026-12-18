@php use App\Services\Catalog; @endphp
<x-layouts.app title="Antrean telaah" :subtitle="number_format($total, 0, ',', '.').' butir menunggu keputusan · '.$approvedWaiting.' approved belum terbit'">
    <form class="card card-b mb-4 flex flex-wrap gap-3 items-end" onchange="this.submit()">
        <div><label class="label">Mapel</label><select name="subject_id" class="input"><option value="">Semua</option>@foreach ($subjects as $s)<option value="{{ $s->id }}" @selected(($f['subject_id'] ?? '') == $s->id)>{{ $s->name }}</option>@endforeach</select></div>
        <div><label class="label">Bloom</label><select name="bloom" class="input"><option value="">Semua</option>@foreach (\App\Services\QuestionValidator::BLOOM as $b => $l)<option value="{{ $b }}" @selected(($f['bloom'] ?? '') === $b)>{{ $b }} {{ $l }}</option>@endforeach</select></div>
        <div><label class="label">Asal</label><select name="origin" class="input"><option value="">Semua</option>@foreach (['draft_generated' => 'Generator templat', 'curated' => 'Kurasi', 'import' => 'Impor', 'teacher' => 'Guru'] as $k => $v)<option value="{{ $k }}" @selected(($f['origin'] ?? '') === $k)>{{ $v }}</option>@endforeach</select></div>
        @if ($items->isNotEmpty())<a href="{{ route('review.show', $items->first()) }}" class="btn-primary ml-auto">Mulai menelaah</a>@endif
    </form>
    <div class="card overflow-x-auto"><table class="tbl"><thead><tr><th>ID</th><th>Soal</th><th>Kelas · Mapel · Topik</th><th>Bloom</th><th>Menunggu</th></tr></thead><tbody>
        @forelse ($items as $q)<tr>
            <td class="text-xs"><a href="{{ route('review.show', $q) }}" class="text-brand-700 font-medium">{{ $q->external_id }}</a></td>
            <td class="max-w-lg text-sm"><a href="{{ route('review.show', $q) }}">{{ \Illuminate\Support\Str::limit($q->currentVersion->stem, 120) }}</a>@if ($q->currentVersion->media_json)<span class="b-purple ml-1">gambar</span>@endif</td>
            <td class="text-xs">{{ $q->grade->code }} · {{ $q->subject->short ?? $q->subject->name }} · {{ $q->topic->name }}</td>
            <td><span class="{{ Catalog::bloomBadge($q->bloom_level) }}">{{ $q->bloom_level }}</span></td>
            <td class="text-xs {{ $q->updated_at->lt(now()->subDays(7)) ? 'text-rose-600 font-medium' : 'text-slate-500' }}">{{ $q->updated_at->diffForHumans(null, true) }}</td></tr>
        @empty<tr><td colspan="5" class="text-center py-8 text-slate-500">Antrean kosong. 🎉</td></tr>@endforelse</tbody></table></div>
    <div class="mt-4">{{ $items->links() }}</div>
</x-layouts.app>
