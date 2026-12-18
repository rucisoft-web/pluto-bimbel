<x-layouts.app title="Rencana belajar" subtitle="Jadwal belajar di rumah, rekomendasi, dan topik yang perlu diulang">
<div class="grid lg:grid-cols-3 gap-4">
    <div class="lg:col-span-2 card"><div class="card-h"><h3 class="card-t">Sesi belajar 2 minggu terakhir & mendatang</h3></div>
        <table class="tbl"><thead><tr><th>Waktu</th><th>Kegiatan</th><th>Mapel</th><th>Rencana</th><th>Status</th></tr></thead><tbody>
        @forelse ($sessions as $s)<tr><td class="text-xs whitespace-nowrap">{{ $s->planned_at->timezone('Asia/Jakarta')->translatedFormat('D, d M H:i') }}</td><td>{{ $s->title }}</td><td class="text-xs">{{ $s->subject?->name }}</td><td>{{ $s->planned_minutes }} mnt</td>
            <td><span class="{{ ['done' => 'b-green', 'missed' => 'b-red', 'planned' => 'b-blue'][$s->status] ?? 'b-gray' }}">{{ ['done' => 'Selesai '.$s->actual_minutes.' mnt', 'missed' => 'Terlewat', 'planned' => 'Terjadwal'][$s->status] ?? $s->status }}</span></td></tr>
        @empty<tr><td colspan="5" class="text-slate-500">Belum ada sesi.</td></tr>@endforelse</tbody></table></div>
    <div class="space-y-4">
        <form method="post" action="{{ route('student.plan.add') }}" class="card">@csrf<div class="card-h"><h3 class="card-t">Tambah sesi</h3></div>
            <div class="card-b space-y-3">
                <input name="title" class="input" placeholder="mis. Latihan peluang" required>
                <select name="subject_id" class="input"><option value="">Mapel (opsional)</option>@foreach ($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select>
                <div class="grid grid-cols-2 gap-2"><input type="datetime-local" name="planned_at" class="input" required value="{{ now()->timezone('Asia/Jakarta')->addDay()->setTime(19, 0)->format('Y-m-d\TH:i') }}"><select name="planned_minutes" class="input">@foreach ([30, 45, 60, 90] as $m)<option value="{{ $m }}">{{ $m }} menit</option>@endforeach</select></div>
                <button class="btn-primary w-full justify-center">Tambahkan</button></div></form>
        <div class="card"><div class="card-h"><h3 class="card-t">Topik perlu diulang</h3></div><div class="card-b space-y-2">
            @foreach ($weak as $m)<div><div class="flex justify-between text-sm"><span>{{ $m->topic->name }}</span><span class="font-medium">{{ round($m->mastery_pct) }}%</span></div><div class="h-1.5 rounded-full bg-slate-100"><div class="h-full rounded-full {{ $m->mastery_pct >= 70 ? 'bg-emerald-500' : 'bg-amber-500' }}" style="width: {{ $m->mastery_pct }}%"></div></div></div>@endforeach
        </div></div>
        @if ($recs->isNotEmpty())<div class="card"><div class="card-h"><h3 class="card-t">Rekomendasi</h3></div><ul class="card-b text-sm space-y-2">@foreach ($recs as $r)<li><b>{{ $r->topic->name }}</b> <span class="text-slate-500">— {{ $r->reason }}</span></li>@endforeach</ul></div>@endif
    </div>
</div>
</x-layouts.app>
