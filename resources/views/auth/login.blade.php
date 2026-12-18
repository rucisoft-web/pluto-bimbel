<x-layouts.guest title="Masuk">
<div class="max-w-5xl mx-auto px-4 py-10 grid lg:grid-cols-5 gap-6">
    <div class="lg:col-span-2">
        <div class="card">
            <div class="card-h"><h1 class="card-t text-lg">Masuk ke Pluto Bimbel</h1></div>
            <form method="post" action="{{ route('login') }}" class="card-b space-y-4">
                @csrf
                @if ($errors->any())<div class="rounded-lg bg-rose-50 border border-rose-200 text-rose-800 px-3 py-2 text-sm">{{ $errors->first() }}</div>@endif
                <div><label class="label" for="login">Email, nomor ponsel, atau nama pengguna</label><input id="login" name="login" value="{{ old('login') }}" class="input" required autofocus autocomplete="username"></div>
                <div><label class="label" for="password">Kata sandi</label><input id="password" type="password" name="password" class="input" required autocomplete="current-password"></div>
                <label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="remember" class="rounded border-slate-300"> Ingat saya</label>
                <button class="btn-primary w-full justify-center">Masuk</button>
                <p class="text-sm text-slate-500 text-center">Belum punya akun? <a href="{{ route('register') }}" class="text-brand-700 font-medium">Daftar gratis</a></p>
            </form>
        </div>
    </div>
    @if ($demo)
    <div class="lg:col-span-3">
        <div class="card">
            <div class="card-h"><h2 class="card-t">Coba sebagai…</h2><span class="b-yellow">Mode demo</span></div>
            <div class="card-b">
                <p class="text-sm text-slate-500 mb-4">Akun demo berisi data contoh 12 minggu. Kata sandi semua akun: <code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-700">demo12345</code>. Matikan panel ini di produksi dengan <code class="text-xs">PLUTO_DEMO_LOGIN=false</code>.</p>
                <div class="grid sm:grid-cols-2 gap-2">
                    @foreach ($demo as [$email, $label, $desc])
                        <form method="post" action="{{ route('login.demo') }}">@csrf<input type="hidden" name="email" value="{{ $email }}">
                            <button class="w-full text-left rounded-lg border border-slate-200 hover:border-brand-500 hover:bg-brand-50 px-3 py-2.5 transition">
                                <span class="block text-sm font-semibold text-slate-800">{{ $label }}</span>
                                <span class="block text-xs text-slate-500">{{ $desc }}</span>
                            </button>
                        </form>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
</x-layouts.guest>
