<x-layouts.app title="Pengaturan fitur">
    <div class="card divide-y divide-slate-100">@foreach ($flags as $f)
        <div class="px-5 py-3 flex items-center gap-4"><div class="flex-1"><div class="font-medium text-sm">{{ $f->key }}</div><div class="text-xs text-slate-500">{{ $f->note }}</div></div>
            <span class="{{ $f->enabled ? 'b-green' : 'b-gray' }}">{{ $f->enabled ? 'Aktif' : 'Mati' }}</span>
            @if ($f->key !== 'payments_live')<form method="post" action="{{ route('admin.flags.toggle', $f) }}">@csrf<button class="btn-light btn-sm">{{ $f->enabled ? 'Matikan' : 'Aktifkan' }}</button></form>@else<span class="text-xs text-slate-400 w-24">via konfigurasi</span>@endif</div>
    @endforeach</div>
</x-layouts.app>
