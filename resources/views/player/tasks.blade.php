<x-layouts.app title="Tugas saya" subtitle="Tugas dari guru les dan sekolah">
    @php $tabs = ['todo' => 'Belum selesai', 'late' => 'Lewat tenggat', 'done' => 'Selesai']; @endphp
    <div x-data="{ tab: 'todo' }">
        <div class="flex border-b border-slate-200 mb-4">@foreach ($tabs as $k => $v)<button class="tab" :class="tab==='{{ $k }}' && 'tab-active'" @click="tab='{{ $k }}'">{{ $v }} <span class="b-gray ml-1">{{ ($groups[$k] ?? collect())->count() }}</span></button>@endforeach</div>
        @foreach ($tabs as $k => $v)
            <div x-show="tab==='{{ $k }}'" class="grid md:grid-cols-2 xl:grid-cols-3 gap-3">
                @forelse ($groups[$k] ?? [] as $a)
                    @php $done = $a->attempts->where('status', 'submitted'); $open = $a->attempts->firstWhere('status', 'in_progress'); $bestAt = $done->sortByDesc(fn ($x) => $x->effectiveScore())->first(); @endphp
                    <div class="card card-b flex flex-col">
                        <div class="flex justify-between gap-2"><span class="b-blue">{{ $a->subject_snapshot }}</span><span class="{{ $a->mode === 'learning' ? 'b-purple' : 'b-gray' }}">{{ $a->mode === 'learning' ? 'Mode belajar' : 'Simulasi' }}</span></div>
                        <h3 class="font-semibold mt-2">{{ $a->title }}</h3>
                        <p class="text-xs text-slate-500">{{ $a->assigner?->name }} · {{ $a->classroom?->name }}</p>
                        <p class="text-xs mt-1 {{ $k === 'late' ? 'text-rose-600' : 'text-slate-500' }}"><x-icon name="clock" class="w-3.5 h-3.5 inline"/> {{ $a->due_at ? 'Tenggat '.$a->due_at->timezone('Asia/Jakarta')->translatedFormat('l, d M H:i') : 'Tanpa tenggat' }}</p>
                        <div class="mt-auto pt-3 flex items-center justify-between">
                            @if ($bestAt)<a href="{{ route('player.result', $bestAt) }}" class="text-sm">Nilai: <b class="text-lg">{{ $bestAt->effectiveScore() !== null && app(\App\Services\AssessmentService::class)->resultsReleased($bestAt) ? round($bestAt->effectiveScore()) : 'menunggu rilis' }}</b></a>@else<span></span>@endif
                            @if ($k !== 'late' && ($open || $a->attempts->count() < $a->max_attempts))
                                <form method="post" action="{{ route('player.start', $a) }}">@csrf<button class="btn-primary btn-sm">{{ $open ? 'Lanjutkan' : ($done->isNotEmpty() ? 'Coba lagi' : 'Kerjakan') }}</button></form>
                            @endif
                        </div>
                    </div>
                @empty<div class="card card-b text-sm text-slate-500 md:col-span-3">Tidak ada tugas di sini.</div>@endforelse
            </div>
        @endforeach
    </div>
</x-layouts.app>
