@php use App\Support\Money; @endphp
<x-layouts.app title="Refund" subtitle="Refund mencatat entri pembalik; transaksi historis tidak diubah">
    <div class="grid lg:grid-cols-2 gap-4">
        <div class="card overflow-x-auto"><div class="card-h"><h3 class="card-t">Refund diproses</h3></div><table class="tbl"><tbody>
            @forelse ($refunds as $r)<tr><td class="text-xs">{{ $r->order->number }}<br>{{ $r->processed_at?->translatedFormat('d M Y') }}</td><td class="text-sm">{{ $r->item?->description }}<div class="text-xs text-slate-500">{{ $r->reason }}</div></td><td class="font-semibold">{{ Money::idr($r->amount_minor) }}</td></tr>
            @empty<tr><td class="text-slate-500">Belum ada refund.</td></tr>@endforelse</tbody></table></div>
        <div class="card overflow-x-auto"><div class="card-h"><h3 class="card-t">Ajukan refund untuk item lunas</h3></div><table class="tbl"><tbody>
            @foreach ($refundable as $i)<tr><td class="text-sm">{{ $i->description }}<div class="text-xs text-slate-500">{{ $i->order->number }} · {{ $i->order->buyer?->name }} · {{ Money::idr($i->amount_minor) }}</div></td>
                <td><form method="post" action="{{ route('finance.refund', $i) }}" class="flex gap-1">@csrf<input type="number" name="amount" value="{{ $i->amount_minor }}" max="{{ $i->amount_minor }}" class="input py-1 text-xs w-24"><input name="reason" class="input py-1 text-xs w-28" placeholder="Alasan" required><button class="btn-danger btn-sm">Refund</button></form></td></tr>@endforeach</tbody></table></div>
    </div>
</x-layouts.app>
