<x-layouts.guest title="Aktivasi akun">
<div class="max-w-md mx-auto px-4 py-10">
    <div class="card"><div class="card-h"><h1 class="card-t">Aktifkan akun {{ $student->name }}</h1></div>
        <div class="card-b">
            @if ($used)<p class="text-sm text-slate-600">Kode aktivasi ini sudah dipakai. Silakan <a class="text-brand-700" href="{{ route('login') }}">masuk</a>.</p>
            @else
            <p class="text-sm text-slate-500 mb-4">Akun ini didaftarkan oleh guru. Tetapkan cara masuk dan kata sandi Anda sendiri; guru tidak mengetahui kata sandi ini.</p>
            @if ($errors->any())<div class="mb-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 px-3 py-2 text-sm">{{ $errors->first() }}</div>@endif
            <form method="post" class="space-y-3">@csrf
                <div><label class="label">Nama pengguna</label><input name="username" value="{{ old('username') }}" class="input"></div>
                <div><label class="label">atau Email / Nomor ponsel</label><input name="email" value="{{ old('email') }}" class="input" placeholder="email (opsional)"></div>
                <div class="grid grid-cols-2 gap-3"><div><label class="label">Kata sandi</label><input type="password" name="password" class="input" required></div><div><label class="label">Ulangi</label><input type="password" name="password_confirmation" class="input" required></div></div>
                <div><label class="label">Yang mengaktifkan</label><select name="by" class="input"><option value="student">Siswa sendiri</option><option value="guardian">Orang tua/wali</option></select></div>
                <button class="btn-primary w-full justify-center">Aktifkan akun</button>
            </form>
            @endif
        </div></div>
</div>
</x-layouts.guest>
