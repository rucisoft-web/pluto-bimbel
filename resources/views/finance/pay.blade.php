@php use App\Support\Money; @endphp
<x-layouts.app :title="'Pembayaran '.$order->number">
    <div class="max-w-lg card">
        <div class="card-h"><h3 class="card-t">Ringkasan</h3><span class="{{ $order->status === 'paid' ? 'b-green' : 'b-yellow' }}">{{ $order->status }}</span></div>
        <div class="card-b space-y-2 text-sm">
            @foreach ($order->items as $i)<div class="flex justify-between"><span>{{ $i->description }}</span><b>{{ Money::idr($i->amount_minor) }}</b></div>@endforeach
            <div class="flex justify-between border-t pt-2 text-base"><span>Total</span><b>{{ Money::idr($order->total_minor) }}</b></div>
            <p class="text-xs text-slate-500">Penerima manfaat: {{ $order->beneficiary->name }}</p>
            @if ($order->status === 'pending_payment')
                <div class="rounded-lg bg-amber-50 border border-amber-200 text-amber-800 px-3 py-2 text-xs">Penyedia pembayaran produksi belum dipilih. Tombol di bawah mensimulasikan webhook bertanda tangan ke endpoint pembayaran yang sama.</div>
                <form method="post" action="{{ route('pay.simulate', $order) }}" class="flex gap-2">@csrf<button name="result" value="berhasil" class="btn-success flex-1 justify-center">Simulasikan bayar berhasil</button><button name="result" value="gagal" class="btn-light">Gagal</button></form>
            @endif
        </div>
    </div>
</x-layouts.app>
