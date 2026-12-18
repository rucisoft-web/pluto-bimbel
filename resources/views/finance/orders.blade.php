@php use App\Support\Money; @endphp
<x-layouts.app title="Order & pembayaran" :subtitle="$sum->n.' order lunas · '.Money::idr($sum->t).' total (non-uji)'">
    <form class="card card-b mb-4 flex gap-3 items-end" onchange="this.submit()"><div><label class="label">Nomor order</label><input name="q" value="{{ $f['q'] ?? '' }}" class="input"></div>
        <div><label class="label">Status</label><select name="status" class="input"><option value="">Semua</option>@foreach (['paid', 'pending_payment', 'failed', 'partially_refunded', 'refunded'] as $s)<option @selected(($f['status'] ?? '') === $s)>{{ $s }}</option>@endforeach</select></div></form>
    <div class="grid lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 card overflow-x-auto"><table class="tbl"><thead><tr><th>Order</th><th>Pembeli → penerima</th><th>Item</th><th>Total</th><th>Status</th></tr></thead><tbody>
            @foreach ($orders as $o)<tr><td class="text-xs">{{ $o->number }}<br><span class="text-slate-400">{{ $o->created_at->translatedFormat('d M Y') }}</span>@if ($o->is_test)<span class="b-gray">uji</span>@endif</td>
                <td class="text-sm">{{ $o->buyer?->name }}@if ($o->buyer_user_id !== $o->beneficiary_user_id) → {{ $o->beneficiary?->name }}@endif</td>
                <td class="text-xs">{{ $o->items->pluck('description')->join(', ') }}</td><td class="font-semibold">{{ Money::idr($o->total_minor) }}</td>
                <td><span class="{{ ['paid' => 'b-green', 'pending_payment' => 'b-yellow', 'failed' => 'b-red', 'refunded' => 'b-purple', 'partially_refunded' => 'b-purple'][$o->status] ?? 'b-gray' }}">{{ $o->status }}</span></td></tr>@endforeach
        </tbody></table><div class="p-3">{{ $orders->links() }}</div></div>
        <div class="card self-start"><div class="card-h"><h3 class="card-t">Webhook terakhir</h3></div><ul class="card-b text-xs space-y-2">
            @foreach ($events as $e)<li class="flex justify-between gap-2"><span>{{ $e->type }}<br><span class="text-slate-400">{{ $e->created_at->translatedFormat('d M H:i') }}</span></span><span class="{{ in_array($e->outcome, ['paid', 'activated', 'duplicate', 'failed_recorded']) ? 'b-green' : 'b-red' }}">{{ $e->outcome }}</span></li>@endforeach</ul></div>
    </div>
</x-layouts.app>
