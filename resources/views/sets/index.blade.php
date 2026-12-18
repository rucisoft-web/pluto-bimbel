<x-layouts.app title="Set soal saya" subtitle="Kumpulan soal pilihan Anda dari bank, siap ditugaskan ke kelas">
    <x-slot:header><a href="{{ route('sets.create') }}" class="btn-primary"><x-icon name="plus" class="w-4 h-4"/> Pilih soal dari bank</a></x-slot:header>
    <div class="card overflow-x-auto"><table class="tbl">
        <thead><tr><th>Judul</th><th>Kelas · Mapel</th><th>Tujuan</th><th>Soal</th><th>Ditugaskan</th><th>Dibuat</th><th></th></tr></thead>
        <tbody>@forelse ($sets as $s)<tr>
            <td><a href="{{ route('sets.show', $s) }}" class="font-medium text-brand-700">{{ $s->title }}</a></td>
            <td class="text-xs">{{ $s->grade->level->code }} {{ $s->grade->name }} · {{ $s->subject->name }}</td>
            <td><span class="b-gray">{{ $s->purposeLabel() }}</span></td>
            <td>{{ $counts[$s->current_version_id] ?? 0 }}</td><td>{{ $s->assignments_count }}×</td>
            <td class="text-xs text-slate-500">{{ $s->created_at->translatedFormat('d M Y') }}</td>
            <td><a href="{{ route('sets.show', $s) }}" class="btn-light btn-sm">Buka</a></td></tr>
        @empty<tr><td colspan="7" class="text-center py-10 text-slate-500">Belum ada set. <a href="{{ route('sets.create') }}" class="text-brand-700">Pilih soal dari bank</a>.</td></tr>@endforelse</tbody>
    </table></div>
    <div class="mt-4">{{ $sets->links() }}</div>
</x-layouts.app>
