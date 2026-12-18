@php use App\Services\Catalog; $items = collect($sheet['items']); $ok = $items->where('is_correct', true)->count(); @endphp
<x-layouts.app :title="'Hasil: '.$a->title" :subtitle="$attempt->user->name.' · dikumpulkan '.$attempt->submitted_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i')">
    <x-slot:header>@if ($isOwner)<a href="{{ route('student.results') }}" class="btn-light">Riwayat hasil</a>@endif</x-slot:header>
    @if (! $sheet['released'])
        <div class="card card-b text-center py-10"><x-icon name="clock" class="w-10 h-10 mx-auto text-slate-400"/><p class="mt-3 font-medium">Jawaban sudah dikumpulkan.</p><p class="text-sm text-slate-500">Nilai dan pembahasan akan tampil {{ $a->release_policy === 'after_due' ? 'setelah tenggat' : 'setelah guru merilisnya' }}.</p></div>
    @else
        <div class="grid sm:grid-cols-4 gap-4 mb-4">
            <div class="stat sm:col-span-1 text-center"><div class="text-xs text-slate-500">Nilai</div><div class="text-4xl font-bold {{ $sheet['score_pct'] >= 70 ? 'text-emerald-600' : 'text-rose-600' }}">{{ round($sheet['score_pct']) }}</div></div>
            <x-kpi :k="['label' => 'Benar', 'value' => $ok.' / '.$items->count(), 'icon' => 'check']"/>
            <x-kpi :k="['label' => 'Durasi', 'value' => $attempt->duration_seconds ? gmdate('H:i:s', $attempt->duration_seconds) : '–', 'icon' => 'clock']"/>
            <x-kpi :k="['label' => 'Topik terlemah', 'value' => $items->where('is_correct', false)->countBy('topic')->sortDesc()->keys()->first() ?? 'Tidak ada', 'icon' => 'target']"/>
        </div>
        <div class="space-y-3">
            @foreach ($items as $r)
                <details class="card" @if (! $r['is_correct']) open @endif>
                    <summary class="card-h cursor-pointer list-none">
                        <span class="flex items-center gap-2"><span class="w-7 h-7 rounded-full grid place-items-center text-xs font-semibold {{ $r['is_correct'] ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">{{ $r['position'] }}</span>
                            <span class="text-sm text-slate-600">{{ $r['topic'] }}</span><span class="{{ Catalog::bloomBadge($r['bloom']) }}">{{ $r['bloom'] }}</span></span>
                        <span class="{{ $r['is_correct'] ? 'b-green' : ($r['answer'] ? 'b-red' : 'b-gray') }}">{{ $r['is_correct'] ? 'Benar' : ($r['answer'] ? 'Salah' : 'Kosong') }}</span>
                    </summary>
                    <div class="card-b space-y-4">
                        @include('partials.question', ['stem' => $r['stem'], 'media' => $r['media'], 'type' => $r['type'], 'options' => $r['options'], 'key' => $r['answer_key'], 'answer' => $r['answer']])
                        @include('partials.explanation', ['e' => $r['explanation']])
                        @if ($r['origin_label'])<p class="text-[11px] text-slate-400">{{ $r['origin_label'] }}</p>@endif
                        @if ($isOwner)
                            <details class="text-sm"><summary class="cursor-pointer text-slate-500 inline-flex items-center gap-1"><x-icon name="flag" class="w-4 h-4"/> Laporkan soal/pembahasan keliru</summary>
                                <form method="post" action="{{ route('player.flag', [$attempt, \App\Models\QuestionSetItem::find($r['item_id'])->question_version_id]) }}" class="mt-2 flex gap-2">@csrf<input name="note" class="input" placeholder="Apa yang keliru?" required><button class="btn-light">Kirim</button></form></details>
                        @endif
                    </div>
                </details>
            @endforeach
        </div>
    @endif
</x-layouts.app>
