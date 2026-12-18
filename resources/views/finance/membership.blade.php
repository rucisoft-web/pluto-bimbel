@php use App\Support\Money; @endphp
<x-layouts.app title="Membership" :subtitle="$role === 'teacher' ? 'Paket untuk guru les' : 'Paket belajar siswa'">
    @if ($subs->isNotEmpty())<div class="card card-b mb-4 text-sm flex flex-wrap gap-3">@foreach ($subs as $s)<span class="b-green">{{ $s->user->name }}: {{ $s->planVersion->plan->name }} s.d. {{ $s->ends_at->translatedFormat('d M Y') }}</span>@endforeach</div>@endif
    <div class="grid md:grid-cols-3 gap-4 mb-6">
        @foreach ($plans as $p)@php $v = $p->current; @endphp
            <div class="card card-b flex flex-col {{ ! $p->is_free ? 'ring-2 ring-accent-500/40' : '' }}">
                <h3 class="font-semibold text-lg">{{ $p->name }}</h3><p class="text-sm text-slate-500">{{ $p->description }}</p>
                <div class="text-3xl font-bold mt-3">{{ $p->is_free ? 'Gratis' : Money::idr($v->price_minor) }}<span class="text-sm font-normal text-slate-500">{{ $p->is_free ? '' : ' / '.$v->duration_days.' hari' }}</span></div>
                <ul class="text-sm text-slate-600 mt-3 space-y-1 flex-1">@foreach ($v->features ?? [] as $f)<li class="flex gap-1.5"><x-icon name="check" class="w-4 h-4 text-emerald-600 shrink-0"/>{{ $f }}</li>@endforeach</ul>
                @if (! $p->is_free)
                    <form method="post" action="{{ route('membership.buy', $v) }}" class="mt-4 space-y-2">@csrf<input type="hidden" name="nonce" value="{{ \Illuminate\Support\Str::random(10) }}">
                        @if ($role === 'guardian')<select name="child_id" class="input" required>@foreach ($children as $c)<option value="{{ $c->id }}">Untuk {{ $c->name }}</option>@endforeach</select>@endif
                        <button class="btn-primary w-full justify-center" @disabled($role === 'guardian' && $children->isEmpty())>Berlangganan</button></form>
                @endif
                @if ($v->is_sample)<p class="text-[11px] text-slate-400 mt-2">Harga contoh, dapat diubah admin.</p>@endif
            </div>
        @endforeach
    </div>
    @if ($orders->isNotEmpty())<div class="card"><div class="card-h"><h3 class="card-t">Riwayat order</h3></div><table class="tbl"><tbody>@foreach ($orders as $o)<tr><td class="text-xs">{{ $o->number }}</td><td class="text-sm">{{ $o->items->pluck('description')->join(', ') }}</td><td>{{ Money::idr($o->total_minor) }}</td><td><span class="{{ $o->status === 'paid' ? 'b-green' : ($o->status === 'pending_payment' ? 'b-yellow' : 'b-gray') }}">{{ $o->status }}</span></td><td>@if ($o->status === 'pending_payment')<a href="{{ route('pay.show', $o) }}" class="btn-light btn-sm">Bayar</a>@endif</td></tr>@endforeach</tbody></table></div>@endif
</x-layouts.app>
