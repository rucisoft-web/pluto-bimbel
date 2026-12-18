<x-layouts.app title="Permintaan bergabung">
    <div class="card overflow-x-auto"><table class="tbl"><thead><tr><th>Siswa</th><th>Les</th><th>Pesan</th><th>Tanggal</th><th>Status</th><th></th></tr></thead><tbody>
    @forelse ($list as $r)<tr><td>{{ $r->student->name }}<div class="text-xs text-slate-500">{{ $r->student->studentProfile?->grade?->name }} · {{ $r->student->studentProfile?->school?->name }}</div></td>
        <td class="text-sm">{{ $r->offer->title }}</td><td class="text-sm text-slate-600 max-w-xs">{{ $r->message }}</td><td class="text-xs">{{ $r->created_at->translatedFormat('d M') }}</td>
        <td><span class="{{ ['pending' => 'b-yellow', 'accepted' => 'b-green', 'declined' => 'b-red'][$r->status] ?? 'b-gray' }}">{{ ['pending' => 'Menunggu', 'accepted' => 'Diterima', 'declined' => 'Ditolak', 'awaiting_payment' => 'Menunggu bayar'][$r->status] ?? $r->status }}</span></td>
        <td>@if ($r->status === 'pending')<div class="flex gap-1"><form method="post" action="{{ route('requests.decide', [$r, 'terima']) }}">@csrf<button class="btn-success btn-sm">Terima</button></form><form method="post" action="{{ route('requests.decide', [$r, 'tolak']) }}">@csrf<button class="btn-light btn-sm">Tolak</button></form></div>@endif</td></tr>
    @empty<tr><td colspan="6" class="text-center py-8 text-slate-500">Tidak ada permintaan.</td></tr>@endforelse</tbody></table></div>
    <div class="mt-4">{{ $list->links() }}</div>
</x-layouts.app>
