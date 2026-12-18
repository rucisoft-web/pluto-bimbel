<x-layouts.app title="Wali saya" subtitle="Orang tua/wali hanya dapat melihat perkembanganmu setelah kamu menyetujui">
    <div class="grid lg:grid-cols-3 gap-4">
        <div class="card card-b space-y-3 self-start"><h3 class="card-t">Hubungkan orang tua/wali</h3>
            @if ($code)<div class="rounded-lg bg-brand-50 border border-brand-100 p-4 text-center"><div class="text-xs text-slate-500">Berikan kode ini ke orang tua/wali (berlaku 3 hari, sekali pakai)</div><div class="text-2xl font-bold tracking-widest text-brand-700 mt-1">{{ $code }}</div></div>
            @else<p class="text-sm text-slate-500">Buat kode, lalu orang tua memasukkannya di akun wali mereka.</p><a href="?kode=1" class="btn-primary">Buat kode wali</a>@endif
        </div>
        <div class="lg:col-span-2 card overflow-x-auto"><table class="tbl"><thead><tr><th>Wali</th><th>Hubungan</th><th>Status</th><th></th></tr></thead><tbody>
            @forelse ($links as $l)<tr><td>{{ $l->guardian->name }}<div class="text-xs text-slate-500">{{ $l->guardian->contactLabel() }}</div></td><td class="text-sm">{{ $l->relationship === 'wali' ? 'Wali' : 'Orang tua' }}</td>
                <td><span class="{{ ['active' => 'b-green', 'pending' => 'b-yellow'][$l->status] ?? 'b-gray' }}">{{ ['active' => 'Terhubung', 'pending' => 'Menunggu persetujuanmu', 'revoked' => 'Dicabut', 'rejected' => 'Ditolak'][$l->status] ?? $l->status }}</span></td>
                <td class="flex gap-1">@if ($l->status === 'pending')<form method="post" action="{{ route('student.guardian.decide', [$l, 'setujui']) }}">@csrf<button class="btn-success btn-sm">Setujui</button></form>@endif
                    @if (in_array($l->status, ['pending', 'active']))<form method="post" action="{{ route('student.guardian.decide', [$l, 'cabut']) }}">@csrf<button class="btn-light btn-sm">{{ $l->status === 'pending' ? 'Tolak' : 'Cabut akses' }}</button></form>@endif</td></tr>
            @empty<tr><td colspan="4" class="text-slate-500">Belum ada wali.</td></tr>@endforelse</tbody></table></div>
    </div>
</x-layouts.app>
