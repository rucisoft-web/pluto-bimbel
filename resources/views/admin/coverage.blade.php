<x-layouts.app title="Cakupan bank soal" :subtitle="$sum['met'].'/'.$sum['combos'].' kombinasi mapel × kelas memenuhi target approved · mutu: ≥3 topik, ≥2 level Bloom, ada PG dan benar–salah'">
    <x-slot:header><a href="?semua={{ request('semua') ? 0 : 1 }}" class="btn-light">{{ request('semua') ? 'Hanya prioritas' : 'Semua mapel aktif' }}</a><a href="?topik=1&semua={{ request('semua') }}" class="btn-light">Rincian per topik</a><a href="{{ route('import.export') }}" class="btn-primary"><x-icon name="download" class="w-4 h-4"/> Ekspor CSV</a></x-slot:header>
    <div class="card overflow-x-auto mb-4"><table class="tbl">
        <thead><tr><th>Kelas</th><th>Mapel</th><th>Approved / target</th><th>Ditelaah</th><th>Draf</th><th>Topik</th><th title="C1–C2">LOTS</th><th title="C3">MOTS</th><th title="C4–C6">HOTS</th><th>PG/BS</th><th>Mutu</th></tr></thead>
        <tbody>@foreach ($rows as $r)<tr>
            <td class="whitespace-nowrap">{{ $r['level'] }} {{ $r['grade'] }}</td><td>{{ $r['subject'] }}</td>
            <td><div class="flex items-center gap-2"><div class="w-28 h-2 rounded-full bg-slate-100 overflow-hidden"><div class="h-full {{ $r['shortfall'] ? 'bg-amber-500' : 'bg-emerald-500' }}" style="width: {{ $r['pct'] }}%"></div></div><span class="text-xs">{{ $r['approved'] }}/{{ $r['target'] }}</span></div>@if ($r['approved_demo'])<div class="text-[10px] text-slate-400">{{ $r['approved_demo'] }} persetujuan demo</div>@endif</td>
            <td>{{ $r['in_review'] }}</td><td>{{ $r['draft'] }}</td><td>{{ $r['topics'] }}</td><td>{{ $r['lots'] }}</td><td>{{ $r['mots'] }}</td><td>{{ $r['hots'] }}</td><td class="text-xs">{{ $r['sc'] }}/{{ $r['tf'] }}</td>
            <td>@if ($r['quality_ok'])<span class="b-green">OK</span>@elseif ($r['approved'])<span class="b-yellow">Kurang</span>@else<span class="b-red">Kosong</span>@endif</td></tr>@endforeach</tbody></table></div>
    @if ($topics)
        <div class="card overflow-x-auto"><div class="card-h"><h3 class="card-t">Per topik</h3></div><table class="tbl"><thead><tr><th>Kelas</th><th>Mapel</th><th>Topik</th><th>Asal</th><th>Keluarga</th><th>Draf</th><th>Ditelaah</th><th>Approved</th></tr></thead><tbody>
            @foreach ($topics as $t)<tr><td>{{ $t['level'] }} {{ $t['grade'] }}</td><td>{{ $t['subject'] }}</td><td>{{ $t['topic'] }}</td><td class="text-xs">{{ $t['origin'] }}</td><td>{{ $t['families'] }}</td><td>{{ $t['draft'] }}</td><td>{{ $t['in_review'] }}</td><td>{{ $t['approved'] }}</td></tr>@endforeach</tbody></table></div>
    @endif
</x-layouts.app>
