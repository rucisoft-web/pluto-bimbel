<x-layouts.app title="Laporan pembahasan" subtitle="Soal atau pembahasan yang ditandai siswa perlu dicek">
    <div class="card overflow-x-auto"><table class="tbl"><thead><tr><th>Soal</th><th>Laporan</th><th>Pelapor</th><th>Status</th><th>Tindak lanjut</th></tr></thead><tbody>
    @forelse ($flags as $f)<tr>
        <td class="max-w-xs text-sm"><a class="text-brand-700" href="{{ route('bank.show', $f->version->question_id) }}">{{ $f->version->question->external_id }}</a><div class="text-xs text-slate-500">{{ \Illuminate\Support\Str::limit($f->version->stem, 80) }}</div></td>
        <td class="text-sm">{{ $f->note }}</td><td class="text-xs">{{ $f->user?->name }}<br>{{ $f->created_at->translatedFormat('d M') }}</td>
        <td><span class="{{ $f->status === 'open' ? 'b-yellow' : 'b-green' }}">{{ ['open' => 'Terbuka', 'resolved' => 'Diperbaiki', 'dismissed' => 'Tidak perlu'][$f->status] ?? $f->status }}</span></td>
        <td>@if ($f->status === 'open')<form method="post" action="{{ route('flags.resolve', $f) }}" class="flex gap-1">@csrf<input name="resolution" class="input py-1 text-xs" placeholder="Tindakan" required><select name="status" class="input py-1 text-xs w-28"><option value="resolved">Diperbaiki</option><option value="dismissed">Tidak perlu</option></select><button class="btn-light btn-sm">Tutup</button></form>@else<span class="text-xs text-slate-500">{{ $f->resolution }}</span>@endif</td></tr>
    @empty<tr><td colspan="5" class="text-center py-8 text-slate-500">Tidak ada laporan.</td></tr>@endforelse</tbody></table></div>
    <div class="mt-4">{{ $flags->links() }}</div>
</x-layouts.app>
