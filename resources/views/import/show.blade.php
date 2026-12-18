<x-layouts.app :title="'Batch '.$b->filename" :subtitle="'Status: '.$b->status">
    <x-slot:header>
        @if ($b->status === 'previewed')<form method="post" action="{{ route('import.confirm', $b) }}">@csrf<button class="btn-primary">Konfirmasi impor baris valid</button></form>@endif
        @if ($b->status === 'completed')<form method="post" action="{{ route('import.rollback', $b) }}">@csrf<button class="btn-danger">Rollback batch</button></form>@endif
        <a href="{{ route('import.index') }}" class="btn-light">Kembali</a>
    </x-slot:header>
    <div class="flex flex-wrap gap-2 mb-4">@foreach ($b->counts ?? [] as $k => $v)<span class="b-gray">{{ $k }}: {{ $v }}</span>@endforeach</div>
    <div class="card overflow-x-auto"><table class="tbl"><thead><tr><th>Baris</th><th>external_id</th><th>Aksi</th><th>Hasil</th><th>Galat / peringatan</th></tr></thead><tbody>
        @foreach ($rows as $r)<tr><td>{{ $r->row_no }}</td><td class="text-xs">{{ $r->external_id }}</td><td><span class="{{ $r->action === 'error' ? 'b-red' : 'b-green' }}">{{ $r->action }}</span></td><td class="text-xs">{{ $r->result }}</td>
            <td class="text-xs">@foreach ($r->errors ?? [] as $e)<div class="{{ ! empty($e['warning']) ? 'text-amber-700' : 'text-rose-700' }}"><b>{{ $e['code'] }}</b> {{ $e['field'] ? '('.$e['field'].')' : '' }} {{ $e['message'] }}</div>@endforeach</td></tr>@endforeach
    </tbody></table></div>
    <div class="mt-4">{{ $rows->links() }}</div>
</x-layouts.app>
