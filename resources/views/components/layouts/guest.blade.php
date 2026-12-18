<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Pluto Bimbel' }} · Pluto Bimbel</title>
    <link rel="icon" type="image/svg+xml" href="/pluto-icon.svg"><link rel="icon" type="image/png" href="/favicon.png"><link rel="apple-touch-icon" href="/pluto-icon-192.png"><meta name="theme-color" content="#0A3F7A">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-screen flex flex-col">
    <header class="bg-brand-900 text-white">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-3"><img src="/pluto-icon.svg" alt="" class="w-9 h-9 rounded-lg shrink-0"><span class="flex flex-col"><span class="brand-name">Pluto Bimbel</span><span class="brand-sub">Perangkat LUnak Tutorial Online</span></span></a>
            <nav class="ml-auto flex items-center gap-1 text-sm">
                <a href="{{ config('app.pluto_edukasi_url') }}" target="_blank" rel="noopener" class="px-3 py-2 rounded-lg hover:bg-white/10 hidden md:inline">Pluto Edukasi ↗</a><a href="{{ route('guide') }}" class="px-3 py-2 rounded-lg hover:bg-white/10 hidden sm:inline">Panduan</a><a href="{{ route('tutors.index') }}" class="px-3 py-2 rounded-lg hover:bg-white/10">Cari guru les</a>
                @auth<a href="{{ route('dashboard') }}" class="btn-primary">Dashboard</a>@else<a href="{{ route('login') }}" class="px-3 py-2 rounded-lg hover:bg-white/10">Masuk</a><a href="{{ route('register') }}" class="btn-primary bg-accent-500 text-brand-900 hover:bg-amber-400">Daftar</a>@endauth
            </nav>
        </div>
    </header>
    <main class="flex-1">
        @if (session('ok'))<div class="max-w-6xl mx-auto px-4 mt-4"><div class="rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">{!! session('ok') !!}</div></div>@endif
        @if (session('err'))<div class="max-w-6xl mx-auto px-4 mt-4"><div class="rounded-lg bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm">{{ session('err') }}</div></div>@endif
        {{ $slot }}
    </main>
    <footer class="bg-white border-t border-slate-200 text-xs text-slate-500 px-4 py-3"><div class="max-w-6xl mx-auto flex justify-between"><span>© {{ date('Y') }} Pluto Bimbel · bagian dari <a href="{{ config('app.pluto_edukasi_url') }}" target="_blank" rel="noopener" class="font-semibold text-brand-700">Pluto Edukasi</a></span><span>Powered by <a href="https://rucisoft.id" target="_blank" rel="noopener" class="font-semibold text-brand-700">rucisoft.id</a></span></div></footer>
</body>
</html>
