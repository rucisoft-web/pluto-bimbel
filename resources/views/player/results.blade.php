<x-layouts.app title="Riwayat hasil">
    <div class="card overflow-x-auto"><table class="tbl"><thead><tr><th>Latihan / tugas</th><th>Jenis</th><th>Tanggal</th><th>Nilai</th><th></th></tr></thead><tbody>
        @forelse ($list as $at)<tr><td>{{ $at->assignment->title }}<div class="text-[11px] text-slate-500">{{ $at->assignment->subject_snapshot }}</div></td><td><span class="b-gray">{{ $at->assignment->kindLabel() }}</span></td>
            <td class="text-xs">{{ $at->submitted_at->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i') }}</td>
            <td class="font-semibold">{{ app(\App\Services\AssessmentService::class)->resultsReleased($at) ? round($at->effectiveScore()) : 'menunggu' }}</td>
            <td><a href="{{ route('player.result', $at) }}" class="btn-light btn-sm">Pembahasan</a></td></tr>
        @empty<tr><td colspan="5" class="text-center py-8 text-slate-500">Belum ada hasil.</td></tr>@endforelse</tbody></table></div>
    <div class="mt-4">{{ $list->links() }}</div>
</x-layouts.app>
