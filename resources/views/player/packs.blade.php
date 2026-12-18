<x-layouts.app title="Paket TKA & latihan setipe UN/USBN" subtitle="Simulasi berbatas waktu. Soal baru buatan Pluto, bukan naskah ujian asli.">
    <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-4">
        @forelse ($packs as $p)
            @php $tries = $mine[$p->id] ?? collect(); $best = $tries->max(fn ($x) => $x->effectiveScore()); @endphp
            <div class="card card-b flex flex-col {{ $p->grade_id === $grade?->id ? 'ring-2 ring-accent-500/50' : '' }}">
                <div class="flex justify-between"><span class="{{ $p->track === 'tka' ? 'b-blue' : 'b-purple' }}">{{ $p->track === 'tka' ? 'TKA 2026' : 'Setipe UN/USBN' }}</span><span class="b-gray">{{ $p->grade->level->code }} {{ $p->grade->name }}</span></div>
                <h3 class="font-semibold mt-2">{{ $p->title }}</h3>
                <p class="text-xs text-slate-500 mt-1 flex-1">{{ $p->objective }}</p>
                <div class="text-xs text-slate-500 mt-3 flex gap-3"><span><x-icon name="clock" class="w-3.5 h-3.5 inline"/> {{ $p->currentVersion?->duration_minutes ?? '–' }} menit</span><span><x-icon name="users" class="w-3.5 h-3.5 inline"/> {{ $p->takers }} peserta</span></div>
                <div class="mt-3 flex items-center justify-between">
                    <span class="text-sm">@if ($tries->isNotEmpty())Terbaik: <b>{{ round($best) }}</b> ({{ $tries->count() }}×)@endif</span>
                    <form method="post" action="{{ route('packs.start', $p) }}">@csrf<button class="btn-primary btn-sm">{{ $tries->isNotEmpty() ? 'Ulangi' : 'Mulai simulasi' }}</button></form>
                </div>
            </div>
        @empty<div class="card card-b text-sm text-slate-500">Belum ada paket.</div>@endforelse
    </div>
</x-layouts.app>
