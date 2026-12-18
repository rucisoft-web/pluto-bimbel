<x-layouts.app title="Pengguna" :subtitle="$users->total().' akun'">
    <form class="card card-b mb-4 flex gap-3 items-end"><div><label class="label">Cari</label><input name="q" value="{{ $f['q'] ?? '' }}" class="input"></div>
        <div><label class="label">Peran</label><select name="role" class="input" onchange="this.form.submit()"><option value="">Semua</option>@foreach (\App\Models\User::ROLE_LABELS as $k => $v)<option value="{{ $k }}" @selected(($f['role'] ?? '') === $k)>{{ $v }}</option>@endforeach</select></div><button class="btn-primary">Cari</button></form>
    <div class="card overflow-x-auto"><table class="tbl"><thead><tr><th>Nama</th><th>Kontak</th><th>Peran</th><th>Status</th><th>Terakhir masuk</th></tr></thead><tbody>
        @foreach ($users as $u)<tr><td>{{ $u->name }}@if ($u->is_demo)<span class="b-yellow ml-1">demo</span>@endif</td><td class="text-xs">{{ $u->email ?? $u->phone ?? $u->username }}</td>
            <td>@foreach ($u->userRoles as $r)<span class="b-blue mr-1">{{ \App\Models\User::ROLE_LABELS[$r->role->code] ?? $r->role->code }}</span>@endforeach</td>
            <td><span class="{{ $u->status === 'active' ? 'b-green' : 'b-yellow' }}">{{ $u->status }}</span></td><td class="text-xs">{{ $u->last_login_at?->diffForHumans() ?? '—' }}</td></tr>@endforeach</tbody></table></div>
    <div class="mt-4">{{ $users->links() }}</div>
</x-layouts.app>
