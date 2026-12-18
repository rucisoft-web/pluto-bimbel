<x-layouts.guest title="Verifikasi kontak">
<div class="max-w-md mx-auto px-4 py-10">
    <div class="card"><div class="card-h"><h1 class="card-t">Verifikasi {{ $user->email ? 'email' : 'nomor ponsel' }}</h1></div>
        <div class="card-b space-y-4">
            <p class="text-sm text-slate-600">Kami mengirim kode 6 digit ke <b>{{ $user->contactLabel() }}</b>.</p>
            @if ($code)<div class="rounded-lg bg-amber-50 border border-amber-200 text-amber-800 px-3 py-2 text-sm">Mode demo (belum ada pengirim email/SMS): kode Anda <b class="tracking-widest">{{ $code }}</b></div>@endif
            @if ($errors->any())<div class="rounded-lg bg-rose-50 border border-rose-200 text-rose-800 px-3 py-2 text-sm">{{ $errors->first() }}</div>@endif
            <form method="post" action="{{ route('verify') }}" class="space-y-3">@csrf
                <input name="code" inputmode="numeric" maxlength="6" class="input text-center text-xl tracking-[0.5em]" placeholder="••••••" required>
                <button class="btn-primary w-full justify-center">Verifikasi</button></form>
            <div class="flex justify-between text-sm"><form method="post" action="{{ route('verify.resend') }}">@csrf<button class="text-brand-700">Kirim ulang kode</button></form><a href="{{ route('dashboard') }}" class="text-slate-500">Lewati dulu</a></div>
        </div></div>
</div>
</x-layouts.guest>
