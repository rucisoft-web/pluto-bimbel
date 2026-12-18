<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard' }} · Pluto Bimbel</title>
    <link rel="icon" type="image/svg+xml" href="/pluto-icon.svg"><link rel="icon" type="image/png" href="/favicon.png"><link rel="apple-touch-icon" href="/pluto-icon-192.png"><meta name="theme-color" content="#0A3F7A">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased" x-data="{ side: false }">
<div class="min-h-screen flex">
    {{-- Sidebar --}}
    <div x-show="side" x-cloak class="fixed inset-0 bg-black/40 z-30 lg:hidden" @click="side=false"></div>
    <aside class="w-64 fixed inset-y-0 bg-brand-900 text-white z-40 flex-col transition-transform lg:translate-x-0 lg:flex" :class="side ? 'flex translate-x-0' : 'hidden lg:flex'">
        <a href="{{ route('dashboard') }}" class="h-16 flex items-center gap-3 px-5 border-b border-white/10 shrink-0">
            <img src="/pluto-icon.svg" alt="" class="w-9 h-9 rounded-lg shrink-0">
            <span><span class="block brand-name">Pluto Bimbel</span><span class="block brand-sub">Bank soal · Les · TKA 2026</span></span>
        </a>
        <nav class="flex-1 overflow-y-auto px-3 pb-4">
            @php $exact = collect($nav ?? [])->flatten(1)->first(fn ($i) => request()->routeIs($i[1]))[1] ?? null; @endphp
            @foreach ($nav ?? [] as $group => $items)
                <div class="px-3 pt-4 pb-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400">{{ $group }}</div>
                @foreach ($items as [$label, $route, $icon])
                    @php $on = $exact ? $exact === $route : (str_contains($route, '.index') && request()->routeIs(str_replace('.index', '.*', $route))); @endphp
                    <a href="{{ route($route) }}" class="nav-a {{ $on ? 'nav-active' : '' }}"><x-icon :name="$icon"/> {{ $label }}</a>
                @endforeach
            @endforeach
        </nav>
        <div class="px-5 py-3 text-[11px] text-slate-400 border-t border-white/10">Versi {{ config('bimbel.version') }} · Pembayaran: {{ config('bimbel.payment_provider') }}</div>
    </aside>

    <div class="flex-1 lg:ml-64 flex flex-col min-w-0">
        <header class="h-16 bg-white border-b border-slate-200 sticky top-0 z-20 px-4 lg:px-8 flex items-center gap-3">
            <button class="lg:hidden p-2 -ml-2 rounded-lg hover:bg-slate-100" @click="side=true" aria-label="Buka menu"><x-icon name="menu"/></button>
            <form action="{{ auth()->user()?->hasRole('teacher','editor','reviewer','platform_admin') ? route('bank.index') : route('library.index') }}" class="relative flex-1 max-w-md hidden sm:block">
                <x-icon name="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"/>
                <input name="q" value="{{ request('q') }}" class="input pl-9 bg-slate-50" placeholder="{{ auth()->user()?->hasRole('teacher','editor','reviewer','platform_admin') ? 'Cari soal di bank…' : 'Cari buku di perpustakaan…' }}" aria-label="Cari">
            </form>
            <div class="ml-auto flex items-center gap-1">
                <a href="{{ route('guide') }}" class="p-2 rounded-lg text-slate-500 hover:bg-slate-100" title="Panduan penggunaan"><x-icon name="help"/></a>
                <a href="{{ route('notifications') }}" class="relative p-2 rounded-lg text-slate-500 hover:bg-slate-100" title="Notifikasi"><x-icon name="bell"/>
                    @if (($unread ?? 0) > 0)<span class="absolute top-1 right-1 min-w-4 h-4 px-1 rounded-full bg-rose-500 text-white text-[10px] grid place-items-center">{{ $unread > 9 ? '9+' : $unread }}</span>@endif
                </a>
                <div class="relative" x-data="{ o: false }">
                    <button @click="o=!o" class="flex items-center gap-2 pl-2 pr-1 py-1 rounded-lg hover:bg-slate-100">
                        <span class="w-8 h-8 rounded-full bg-brand-100 text-brand-700 grid place-items-center text-sm font-semibold">{{ auth()->user()->initials() }}</span>
                        <span class="hidden md:block text-left leading-tight"><span class="block text-sm font-medium">{{ auth()->user()->name }}</span><span class="block text-[11px] text-slate-500">{{ \App\Models\User::ROLE_LABELS[$activeRole] ?? '' }}</span></span>
                    </button>
                    <div x-show="o" x-cloak @click.outside="o=false" class="absolute right-0 mt-2 w-60 card p-2 text-sm">
                        @if (count($userRoles) > 1)
                            <div class="px-2 py-1 text-[11px] uppercase text-slate-400">Ganti peran</div>
                            @foreach ($userRoles as $r)
                                <form method="post" action="{{ route('role.switch') }}">@csrf<input type="hidden" name="role" value="{{ $r }}">
                                    <button class="w-full text-left px-2 py-1.5 rounded hover:bg-slate-50 {{ $r === $activeRole ? 'font-semibold text-brand-700' : '' }}">{{ \App\Models\User::ROLE_LABELS[$r] }}</button></form>
                            @endforeach
                            <hr class="my-1">
                        @endif
                        <form method="post" action="{{ route('logout') }}">@csrf<button class="w-full text-left px-2 py-1.5 rounded hover:bg-slate-50 flex items-center gap-2"><x-icon name="logout" class="w-4 h-4"/> Keluar</button></form>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 px-4 lg:px-8 py-6">
            @if (session('ok'))<div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">{!! session('ok') !!}</div>@endif
            @if (session('err'))<div class="mb-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm">{{ session('err') }}</div>@endif
            @if ($errors->any())<div class="mb-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm"><ul class="list-disc pl-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
            @isset($title)
                <div class="flex flex-wrap items-start justify-between gap-3 mb-6">
                    <div><h1 class="text-xl lg:text-2xl font-semibold">{{ $title }}</h1>@isset($subtitle)<p class="text-sm text-slate-500 mt-0.5">{{ $subtitle }}</p>@endisset</div>
                    @isset($header)<div class="flex flex-wrap gap-2">{{ $header }}</div>@endisset
                </div>
            @endisset
            {{ $slot }}
        </main>
        <footer class="bg-white border-t border-slate-200 text-xs text-slate-500 px-4 lg:px-8 py-3 flex justify-between">
            <span>© {{ date('Y') }} Pluto Bimbel · bagian dari <a href="{{ config('app.pluto_edukasi_url') }}" target="_blank" rel="noopener" class="font-semibold text-brand-700">Pluto Edukasi</a></span>
            <span>Powered by <a href="https://rucisoft.id" target="_blank" rel="noopener" class="font-semibold text-brand-700">rucisoft.id</a></span>
        </footer>
    </div>
</div>
</body>
</html>
