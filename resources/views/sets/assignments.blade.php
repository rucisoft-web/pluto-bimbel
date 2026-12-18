<x-layouts.app title="Penugasan & analitik" subtitle="Pantau ketuntasan dan nilai setiap tugas yang Anda kirim">
    <div class="card overflow-x-auto"><table class="tbl">
        <thead><tr><th>Tugas</th><th>Kelas</th><th>Mode</th><th>Tenggat</th><th>Mengumpulkan</th><th>Rata-rata</th><th></th></tr></thead>
        <tbody>@forelse ($list as $a)<tr>
            <td><a href="{{ route('assignments.show', $a) }}" class="font-medium text-brand-700">{{ $a->title }}</a><div class="text-[11px] text-slate-500">{{ $a->subject_snapshot }} · {{ $a->grade_snapshot }}</div></td>
            <td class="text-sm">{{ $a->classroom?->name ?? '—' }}</td>
            <td><span class="{{ $a->mode === 'learning' ? 'b-purple' : 'b-blue' }}">{{ $a->mode === 'learning' ? 'Belajar' : 'Simulasi' }}</span></td>
            <td class="text-xs">{{ $a->due_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i') ?? '—' }}</td>
            <td>@php $pct = $a->targets_count ? min(100, round($a->submitted_count * 100 / $a->targets_count)) : 0; @endphp
                <div class="flex items-center gap-2"><div class="w-24 h-2 rounded-full bg-slate-100 overflow-hidden"><div class="h-full bg-emerald-500" style="width: {{ $pct }}%"></div></div><span class="text-xs">{{ $a->submitted_count }}/{{ $a->targets_count }}</span></div></td>
            <td class="font-semibold">{{ $a->avg_score !== null ? round($a->avg_score) : '–' }}</td>
            <td><a href="{{ route('assignments.show', $a) }}" class="btn-light btn-sm">Analitik</a></td></tr>
        @empty<tr><td colspan="7" class="text-center py-10 text-slate-500">Belum ada penugasan.</td></tr>@endforelse</tbody>
    </table></div>
    <div class="mt-4">{{ $list->links() }}</div>
</x-layouts.app>
