@php use App\Support\Money; @endphp
<x-layouts.app title="Pencairan guru" subtitle="Setujui, tandai dibayar dengan bukti transfer, atau tolak dengan alasan">
    <div class="card overflow-x-auto"><table class="tbl"><thead><tr><th>Guru</th><th>Rekening</th><th>Jumlah</th><th>Diajukan</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
    @foreach ($list as $p)<tr><td>{{ $p->teacher->name }}</td><td class="text-xs">{{ $p->destination?->bank_name }} ••{{ $p->destination?->account_last4 }}</td><td class="font-semibold">{{ Money::idr($p->amount_minor) }}</td><td class="text-xs">{{ $p->created_at->translatedFormat('d M Y') }}</td>
        <td><span class="{{ ['paid' => 'b-green', 'rejected' => 'b-red', 'requested' => 'b-yellow', 'approved' => 'b-blue'][$p->status] ?? 'b-gray' }}">{{ ['paid' => 'Dibayar', 'rejected' => 'Ditolak', 'requested' => 'Diajukan', 'approved' => 'Disetujui'][$p->status] ?? $p->status }}</span>@if ($p->proof_ref)<div class="text-[11px] text-slate-500">{{ $p->proof_ref }}</div>@endif @if ($p->note)<div class="text-[11px] text-slate-500">{{ $p->note }}</div>@endif</td>
        <td>@if ($p->status === 'requested')<div class="flex gap-1"><form method="post" action="{{ route('finance.payout.action', [$p, 'setujui']) }}">@csrf<button class="btn-primary btn-sm">Setujui</button></form>
                <form method="post" action="{{ route('finance.payout.action', [$p, 'tolak']) }}" class="flex gap-1">@csrf<input name="note" class="input py-1 text-xs w-28" placeholder="Alasan" required><button class="btn-light btn-sm">Tolak</button></form></div>
            @elseif ($p->status === 'approved')<form method="post" action="{{ route('finance.payout.action', [$p, 'bayar']) }}" class="flex gap-1">@csrf<input name="proof" class="input py-1 text-xs w-32" placeholder="No. bukti transfer" required><button class="btn-success btn-sm">Tandai dibayar</button></form>@endif</td></tr>@endforeach
    </tbody></table></div>
    <div class="mt-4">{{ $list->links() }}</div>
</x-layouts.app>
