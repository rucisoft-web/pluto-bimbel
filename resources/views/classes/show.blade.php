<x-layouts.app :title="$c->name" :subtitle="$c->typeLabel().' · '.$c->memberships->where('status', 'active')->count().' siswa aktif'">
    <x-slot:header><a href="{{ route('sets.create') }}" class="btn-primary"><x-icon name="plus" class="w-4 h-4"/> Pilih soal untuk kelas ini</a></x-slot:header>
    <div class="grid lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 space-y-4">
            <div class="card overflow-x-auto"><div class="card-h"><h3 class="card-t">Anggota</h3></div><table class="tbl"><thead><tr><th>Nama</th><th>Kelas</th><th>Sekolah</th><th>Bergabung lewat</th><th>Status</th></tr></thead><tbody>
                @forelse ($c->memberships as $m)<tr><td>{{ $m->student->name }}</td><td class="text-xs">{{ $m->student->studentProfile?->grade?->name }}</td><td class="text-xs">{{ $m->student->studentProfile?->school?->name }}</td>
                    <td class="text-xs">{{ ['invitation' => 'Kode undangan', 'teacher_registration' => 'Didaftarkan guru', 'inquiry' => 'Permintaan', 'purchase' => 'Pembelian'][$m->source] ?? $m->source }}</td>
                    <td><span class="{{ $m->status === 'active' ? 'b-green' : 'b-gray' }}">{{ $m->status === 'active' ? 'Aktif' : 'Selesai' }}</span>@if ($m->student->status === 'pending_activation')<span class="b-yellow ml-1">belum aktivasi</span>@endif</td></tr>
                @empty<tr><td colspan="5" class="text-slate-500">Belum ada anggota.</td></tr>@endforelse</tbody></table></div>
            <div class="card overflow-x-auto"><div class="card-h"><h3 class="card-t">Tugas di kelas ini</h3></div><table class="tbl"><tbody>
                @forelse ($assignments as $a)<tr><td><a class="text-brand-700 font-medium" href="{{ route('assignments.show', $a) }}">{{ $a->title }}</a></td><td class="text-xs">{{ $a->done }}/{{ $a->targets_count }} mengumpulkan</td><td class="font-semibold">{{ $a->avg ? round($a->avg) : '–' }}</td></tr>
                @empty<tr><td class="text-slate-500">Belum ada tugas.</td></tr>@endforelse</tbody></table></div>
        </div>
        <div class="space-y-4">
            <div class="card"><div class="card-h"><h3 class="card-t">Undang siswa yang sudah punya akun</h3></div><div class="card-b space-y-2 text-sm">
                @foreach ($invites as $i)<div class="flex justify-between"><span>Kode <b>{{ $i->code_prefix }}-…</b></span><span class="text-xs text-slate-500">{{ $i->uses }}/{{ $i->max_uses }} dipakai · s.d. {{ $i->expires_at->translatedFormat('d M') }}</span></div>@endforeach
                <form method="post" action="{{ route('classes.invite', $c) }}" class="flex gap-2">@csrf<input type="number" name="max_uses" value="30" class="input w-20"><button class="btn-light flex-1 justify-center">Buat kode undangan</button></form>
            </div></div>
            <form method="post" action="{{ route('classes.student', $c) }}" class="card">@csrf<div class="card-h"><h3 class="card-t">Daftarkan siswa baru</h3></div>
                <div class="card-b space-y-2"><p class="text-xs text-slate-500">Siswa/wali menerima kode aktivasi dan menetapkan kata sandi sendiri.</p>
                    <input name="name" class="input" placeholder="Nama siswa" required>
                    <select name="grade_id" class="input">@foreach ($grades as $g)<option value="{{ $g->id }}">{{ $g->level->code }} · {{ $g->name }}</option>@endforeach</select>
                    <input name="local_id" class="input" placeholder="NIS (opsional)"><button class="btn-primary w-full justify-center">Daftarkan</button></div></form>
            @if ($pending->isNotEmpty())<div class="card"><div class="card-h"><h3 class="card-t">Menunggu aktivasi</h3></div><ul class="card-b text-sm space-y-1">@foreach ($pending as $p)<li>{{ $p->target?->name }} <span class="text-xs text-slate-500">kode {{ $p->code_prefix }}-… s.d. {{ $p->expires_at->translatedFormat('d M') }}</span></li>@endforeach</ul></div>@endif
        </div>
    </div>
</x-layouts.app>
