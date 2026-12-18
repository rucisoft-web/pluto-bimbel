<x-layouts.app title="Kelas sekolah">
    <div class="grid md:grid-cols-2 gap-4">@forelse ($classes as $c)
        <div class="card"><div class="card-h"><div><h3 class="card-t">{{ $c->name }}</h3><p class="text-xs text-slate-500">{{ $c->teacher?->name }} · {{ $c->subject?->name }}</p></div><span class="b-blue">{{ $c->active_members_count }} siswa</span></div>
            <div class="card-b text-sm"><div class="text-xs text-slate-500 mb-2">{{ $c->assignments_count }} asesmen</div><div class="flex flex-wrap gap-1">@foreach ($c->students as $s)<span class="b-gray">{{ $s->name }}</span>@endforeach</div></div></div>
    @empty<div class="card card-b text-slate-500">Belum ada kelas formal.</div>@endforelse</div>
</x-layouts.app>
