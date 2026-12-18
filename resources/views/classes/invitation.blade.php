<x-layouts.guest title="Undangan kelas">
<div class="max-w-md mx-auto px-4 py-10"><div class="card card-b text-center space-y-3">
    <x-icon name="users" class="w-10 h-10 mx-auto text-brand-600"/>
    <h1 class="text-lg font-semibold">Undangan bergabung ke {{ $c->name }}</h1>
    <p class="text-sm text-slate-500">{{ $c->teacher->name }} · {{ $c->subject?->name }}</p>
    @auth<form method="post" action="{{ route('invitation.accept', $token) }}">@csrf<button class="btn-primary">Gabung sebagai {{ auth()->user()->name }}</button></form>
    @else<p class="text-sm">Masuk atau daftar sebagai siswa, lalu buka tautan ini lagi.</p><div class="flex justify-center gap-2"><a class="btn-primary" href="{{ route('login') }}">Masuk</a><a class="btn-light" href="{{ route('register') }}">Daftar</a></div>@endauth
</div></div>
</x-layouts.guest>
