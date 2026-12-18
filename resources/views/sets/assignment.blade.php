<x-layouts.app :title="$a->title" :subtitle="($a->classroom?->name ?? $a->kindLabel()).' · '.$a->subject_snapshot.' · tenggat '.($a->due_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i') ?? '—')">
    <x-slot:header>
        @if (! $a->results_released_at && in_array($a->release_policy, ['manual', 'after_due']))<form method="post" action="{{ route('assignments.release', $a) }}">@csrf<button class="btn-primary">Rilis nilai & pembahasan</button></form>
        @elseif ($a->results_released_at)<span class="b-green self-center">Dirilis {{ $a->results_released_at->translatedFormat('d M H:i') }}</span>@endif
        <a href="{{ route('sets.show', $a->question_set_id) }}" class="btn-light">Lihat set</a>
    </x-slot:header>
    @php $scores = $best->map(fn ($x) => $x->effectiveScore()); @endphp
    <div class="grid sm:grid-cols-4 gap-4 mb-4">
        <x-kpi :k="['label' => 'Ditugaskan', 'value' => $a->students->count(), 'icon' => 'users']"/>
        <x-kpi :k="['label' => 'Sudah mengumpulkan', 'value' => $best->count(), 'sub' => $a->students->count() ? round($best->count() * 100 / $a->students->count()).'% ketuntasan' : '', 'icon' => 'check']"/>
        <x-kpi :k="['label' => 'Rata-rata nilai', 'value' => $scores->count() ? round($scores->avg()) : '–', 'icon' => 'chart']"/>
        <x-kpi :k="['label' => 'Nilai tertinggi / terendah', 'value' => $scores->count() ? round($scores->max()).' / '.round($scores->min()) : '–', 'icon' => 'trophy']"/>
    </div>
    <div class="grid lg:grid-cols-3 gap-4 mb-4">
        <x-chart :spec="$distChart" title="Sebaran nilai" sub="Nilai terbaik tiap siswa"/>
        <x-chart :spec="$pChart" title="Persentase benar per butir" sub="Garis merah = 70%; butir di bawahnya perlu dibahas ulang" class="lg:col-span-2"/>
    </div>
    <div class="grid lg:grid-cols-2 gap-4">
        <div class="card overflow-x-auto"><div class="card-h"><h3 class="card-t">Siswa</h3></div><table class="tbl">
            <thead><tr><th>Nama</th><th>Status</th><th>Nilai</th><th>Durasi</th></tr></thead>
            <tbody>@foreach ($a->students as $s)@php $at = $best[$s->id] ?? $attempts->firstWhere('user_id', $s->id); @endphp<tr>
                <td>{{ $s->name }}</td>
                <td>@if (! $at)<span class="b-gray">Belum mulai</span>@elseif ($at->status === 'submitted')<span class="b-green">Dikumpulkan</span>@else<span class="b-yellow">Mengerjakan</span>@endif</td>
                <td class="font-semibold">@if ($at && $at->status === 'submitted')<a href="{{ route('player.result', $at) }}" class="text-brand-700">{{ round($at->effectiveScore()) }}</a>@else – @endif</td>
                <td class="text-xs">{{ $at?->duration_seconds ? gmdate('i:s', $at->duration_seconds) : '' }}</td></tr>@endforeach</tbody></table></div>
        <div class="card overflow-x-auto"><div class="card-h"><h3 class="card-t">Analisis butir</h3><span class="text-xs text-slate-500">min. 3 jawaban</span></div><table class="tbl">
            <thead><tr><th>No</th><th>Topik</th><th>n</th><th>% benar</th><th>Sebaran jawaban</th></tr></thead>
            <tbody>@foreach ($analysis as $r)<tr>
                <td>{{ $r['position'] }}</td><td class="text-xs">{{ $r['topic'] }}</td><td>{{ $r['n'] }}</td>
                <td>@if ($r['enough'])<span class="{{ $r['p_value'] < 0.4 ? 'b-red' : ($r['p_value'] < 0.7 ? 'b-yellow' : 'b-green') }}">{{ round($r['p_value'] * 100) }}%</span>@else<span class="text-xs text-slate-400">sampel kurang</span>@endif</td>
                <td class="text-xs">@foreach ($r['distribution'] as $k => $n)<span class="{{ ($r['key']['correct_option_ids'][0] ?? null) === $k ? 'font-semibold text-emerald-700' : 'text-slate-500' }}">{{ $k }}:{{ $n }}</span> @endforeach</td></tr>@endforeach</tbody></table></div>
    </div>
</x-layouts.app>
