@php use App\Support\Money; @endphp
<x-layouts.app title="Pendapatan" subtitle="Bagi hasil les dan komisi ajakan. Dana pending menjadi tersedia setelah masa tunggu refund.">
    <div class="grid sm:grid-cols-4 gap-4 mb-4">
        <x-kpi :k="['label' => 'Pending', 'value' => Money::idr($bal['pending']), 'icon' => 'clock']"/>
        <x-kpi :k="['label' => 'Tersedia dicairkan', 'value' => Money::idr($bal['available']), 'icon' => 'wallet']"/>
        <x-kpi :k="['label' => 'Diproses', 'value' => Money::idr($bal['processing']), 'icon' => 'refresh']"/>
        <x-kpi :k="['label' => 'Sudah dibayar', 'value' => Money::idr(abs($bal['paid'])), 'icon' => 'cash']"/>
    </div>
    <div class="grid lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 space-y-4">
            <div class="card overflow-x-auto"><div class="card-h"><h3 class="card-t">Pendapatan</h3></div><table class="tbl"><thead><tr><th>Tanggal</th><th>Jenis</th><th>Siswa</th><th>Dasar</th><th>Bagian Anda</th><th>Status</th></tr></thead><tbody>
                @forelse ($earnings as $e)<tr><td class="text-xs">{{ $e->created_at->translatedFormat('d M Y') }}</td><td><span class="{{ $e->earning_type === 'referral_commission' ? 'b-purple' : 'b-yellow' }}">{{ $e->earning_type === 'referral_commission' ? 'Komisi ajakan' : 'Bagi hasil les' }}</span></td>
                    <td class="text-sm">{{ $e->item?->order?->beneficiary?->name }}</td><td class="text-xs">{{ Money::idr($e->basis_minor) }}</td><td class="font-semibold">{{ Money::idr($e->amount_minor) }}</td>
                    <td><span class="b-gray">{{ ['pending' => 'Pending', 'available' => 'Tersedia', 'reversed' => 'Dibalik', 'paid' => 'Dibayar'][$e->status] ?? $e->status }}</span></td></tr>
                @empty<tr><td colspan="6" class="text-slate-500">Belum ada pendapatan.</td></tr>@endforelse</tbody></table></div>
            {{ $earnings->links() }}
        </div>
        <div class="space-y-4">
            <form method="post" action="{{ route('earnings.payout') }}" class="card">@csrf<div class="card-h"><h3 class="card-t">Ajukan pencairan</h3></div>
                <div class="card-b space-y-2"><input type="hidden" name="idem" value="{{ \Illuminate\Support\Str::ulid() }}">
                    <input type="number" name="amount" class="input" min="{{ $min }}" max="{{ max($min, $bal['available']) }}" value="{{ $bal['available'] }}" step="1000">
                    <p class="text-xs text-slate-500">Minimal {{ Money::idr($min) }}. Ditransfer ke rekening terverifikasi.</p>
                    <button class="btn-primary w-full justify-center" @disabled($bal['available'] < $min)>Ajukan</button></div></form>
            @if ($referral)<div class="card card-b text-sm"><div class="label">Kode ajakan Anda</div><div class="text-2xl font-bold tracking-wider text-brand-700">{{ $referral->code }}</div><p class="text-xs text-slate-500 mt-1">Siswa yang mendaftar dengan kode ini dan berlangganan memberi Anda komisi.</p><code class="text-[11px] break-all">{{ route('register', ['ref' => $referral->code]) }}</code></div>@endif
            <div class="card"><div class="card-h"><h3 class="card-t">Riwayat pencairan</h3></div><ul class="card-b text-sm space-y-2">
                @forelse ($payouts as $p)<li class="flex justify-between"><span>{{ $p->created_at->translatedFormat('d M') }} · {{ Money::idr($p->amount_minor) }}</span><span class="{{ ['paid' => 'b-green', 'rejected' => 'b-red', 'requested' => 'b-yellow', 'approved' => 'b-blue'][$p->status] ?? 'b-gray' }}">{{ ['paid' => 'Dibayar', 'rejected' => 'Ditolak', 'requested' => 'Diajukan', 'approved' => 'Disetujui'][$p->status] ?? $p->status }}</span></li>
                @empty<li class="text-slate-500">Belum ada.</li>@endforelse</ul></div>
        </div>
    </div>
</x-layouts.app>
