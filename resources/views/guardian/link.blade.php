<x-layouts.app title="Hubungkan anak" subtitle="Minta anak membuat kode di menu “Wali saya”, lalu masukkan di sini">
    <div class="grid lg:grid-cols-3 gap-4">
        <form method="post" class="card card-b space-y-3 self-start">@csrf
            <div><label class="label">Kode dari akun anak</label><input name="code" class="input uppercase tracking-widest" placeholder="XXXX-XXXX-XXXX" required></div>
            <div><label class="label">Hubungan</label><select name="relationship" class="input"><option value="orang_tua">Orang tua</option><option value="wali">Wali</option></select></div>
            <button class="btn-primary w-full justify-center">Kirim permintaan</button></form>
        <div class="lg:col-span-2 card overflow-x-auto"><table class="tbl"><thead><tr><th>Anak</th><th>Kelas</th><th>Status</th><th></th></tr></thead><tbody>
            @forelse ($links as $l)<tr><td>{{ $l->student->name }}</td><td class="text-sm">{{ $l->student->studentProfile?->grade?->name }}</td>
                <td><span class="{{ ['active' => 'b-green', 'pending' => 'b-yellow'][$l->status] ?? 'b-gray' }}">{{ ['active' => 'Terhubung', 'pending' => 'Menunggu persetujuan anak', 'revoked' => 'Dicabut', 'rejected' => 'Ditolak'][$l->status] ?? $l->status }}</span></td>
                <td>@if ($l->status === 'active')<a href="{{ route('guardian.child', $l->student) }}" class="btn-light btn-sm">Lihat laporan</a>@endif</td></tr>
            @empty<tr><td colspan="4" class="text-slate-500">Belum ada anak terhubung.</td></tr>@endforelse</tbody></table></div>
    </div>
</x-layouts.app>
