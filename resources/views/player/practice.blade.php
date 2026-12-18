<x-layouts.app title="Latihan mandiri" :subtitle="'Kelas '.($grade?->name ?? '-').' · soal diambil acak dari bank yang sudah ditelaah'">
<div class="grid lg:grid-cols-3 gap-4" x-data="{ subject: '{{ $subjects->first()?->id }}', topic: '', topics: @js($topics), mastery: @js($mastery) }">
    <form method="post" action="{{ route('practice.start') }}" class="card lg:col-span-1 self-start">@csrf
        <div class="card-h"><h3 class="card-t">Mulai latihan</h3></div>
        <div class="card-b space-y-3">
            <div><label class="label">Mata pelajaran</label><select name="subject_id" x-model="subject" @change="topic=''" class="input">@foreach ($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div>
            <div><label class="label">Topik</label><select name="topic_id" x-model="topic" class="input"><option value="">Campuran semua topik</option><template x-for="t in topics.filter(t => t.subject_id == subject)"><option :value="t.id" x-text="t.name + ' (' + t.n + ')'"></option></template></select></div>
            <div class="grid grid-cols-2 gap-2"><div><label class="label">Jumlah soal</label><select name="count" class="input">@foreach ([5, 10, 15, 20, 30] as $n)<option @selected($n === 10)>{{ $n }}</option>@endforeach</select></div>
                <div><label class="label">Mode</label><select name="mode" class="input"><option value="learning">Belajar</option><option value="simulation">Simulasi</option></select></div></div>
            <p class="text-xs text-slate-500">Mode belajar menampilkan kunci dan pembahasan setelah setiap jawaban.</p>
            <input type="hidden" name="grade_id" value="{{ $grade?->id }}">
            <button class="btn-primary w-full justify-center"><x-icon name="bolt" class="w-4 h-4"/> Mulai</button>
        </div>
    </form>
    <div class="lg:col-span-2 space-y-4">
        <div class="card"><div class="card-h"><h3 class="card-t">Topik & penguasaanmu</h3><span class="text-xs text-slate-500">klik untuk memilih</span></div>
            <div class="card-b grid sm:grid-cols-2 gap-2">
                <template x-for="t in topics.filter(t => t.subject_id == subject)" :key="t.id">
                    <button type="button" @click="topic = t.id" class="text-left rounded-lg border p-3 hover:border-brand-500" :class="topic == t.id ? 'border-brand-600 bg-brand-50' : 'border-slate-200'">
                        <div class="text-sm font-medium" x-text="t.name"></div><div class="text-[11px] text-slate-400" x-text="(t.chapter || '') + ' · ' + t.n + ' soal'"></div>
                        <div class="mt-2 h-1.5 rounded-full bg-slate-100 overflow-hidden"><div class="h-full" :style="'width:' + (mastery[t.id] ?? 0) + '%;background:' + ((mastery[t.id] ?? 0) >= 70 ? '#10b981' : (mastery[t.id] ? '#fdb913' : '#cbd5e1'))"></div></div>
                        <div class="text-[11px] mt-1" x-text="mastery[t.id] !== undefined ? 'Penguasaan ' + Math.round(mastery[t.id]) + '%' : 'Belum pernah dilatih'"></div>
                    </button>
                </template>
            </div></div>
        <div class="card"><div class="card-h"><h3 class="card-t">Latihan terakhir</h3></div>
            <table class="tbl"><tbody>@forelse ($history as $h)@php $at = $h->attempts->sortByDesc('submitted_at')->first(); @endphp<tr>
                <td>{{ $h->title }}</td><td class="text-xs text-slate-500">{{ $h->created_at->translatedFormat('d M H:i') }}</td>
                <td>@if ($at?->status === 'submitted')<a class="font-semibold text-brand-700" href="{{ route('player.result', $at) }}">{{ round($at->effectiveScore()) }}</a>@elseif ($at)<a class="b-yellow" href="{{ route('player.play', $at) }}">Lanjutkan</a>@endif</td></tr>
            @empty<tr><td class="text-slate-500">Belum ada latihan.</td></tr>@endforelse</tbody></table></div>
    </div>
</div>
</x-layouts.app>
