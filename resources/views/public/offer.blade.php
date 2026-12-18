@php $layout = auth()->check() ? 'layouts.app' : 'layouts.guest'; $u = auth()->user(); @endphp
<x-dynamic-component :component="$layout" :title="$offer->title">
<div class="{{ auth()->check() ? '' : 'max-w-4xl mx-auto px-4 py-8' }} grid lg:grid-cols-3 gap-4">
    <div class="lg:col-span-2 space-y-4">
        <div class="card card-b"><div class="flex flex-wrap gap-1"><span class="b-blue">{{ $offer->subject->name }}</span><span class="b-gray">{{ $offer->gradeLabel() }}</span><span class="b-gray">{{ $offer->mode === 'one_to_one' ? 'Privat 1:1' : 'Kelompok, kapasitas '.$offer->capacity }}</span></div>
            @unless (auth()->check())<h1 class="text-2xl font-semibold mt-3">{{ $offer->title }}</h1>@endunless
            <p class="text-sm text-slate-700 mt-3 whitespace-pre-line">{{ $offer->description }}</p></div>
        <a href="{{ $offer->teacher->teacherProfile ? route('tutors.show', $offer->teacher->teacherProfile->slug) : '#' }}" class="card card-b flex gap-3 items-center hover:border-brand-500"><span class="w-12 h-12 rounded-full bg-brand-100 text-brand-700 grid place-items-center font-semibold">{{ $offer->teacher->initials() }}</span><div><div class="font-medium">{{ $offer->teacher->name }}</div><div class="text-xs text-slate-500">{{ $offer->teacher->teacherProfile?->headline }}</div></div></a>
    </div>
    <div class="card card-b space-y-3 self-start">
        <div class="text-2xl font-bold">{{ $offer->is_paid ? \App\Support\Money::idr($offer->price_minor) : 'Gratis' }}</div><div class="text-xs text-slate-500">Akses {{ $offer->access_days }} hari · {{ $offer->activeCount() }}/{{ $offer->capacity }} terisi</div>
        @guest<a href="{{ route('login') }}" class="btn-primary w-full justify-center">Masuk untuk bergabung</a>
        @else
            @if ($u->hasRole('student') && session('role') === 'student')
                @if ($myInquiry && $myInquiry->status === 'pending')<span class="b-yellow">Permintaan menunggu guru</span>
                @elseif ($myInquiry && in_array($myInquiry->status, ['accepted', 'awaiting_payment']) && $offer->is_paid)
                    <form method="post" action="{{ route('offers.buy', $offer) }}">@csrf<input type="hidden" name="nonce" value="{{ \Illuminate\Support\Str::random(10) }}"><button class="btn-primary w-full justify-center">Bayar & aktifkan</button></form>
                @else<form method="post" action="{{ route('offers.join', $offer) }}" class="space-y-2">@csrf<textarea name="message" rows="2" class="input" placeholder="Pesan untuk guru (opsional)"></textarea><button class="btn-primary w-full justify-center">Minta bergabung</button></form>@endif
            @elseif ($u->hasRole('guardian') && $offer->is_paid && $children->isNotEmpty())
                <form method="post" action="{{ route('offers.buy', $offer) }}" class="space-y-2">@csrf<input type="hidden" name="nonce" value="{{ \Illuminate\Support\Str::random(10) }}"><select name="child_id" class="input">@foreach ($children as $c)<option value="{{ $c->id }}">Untuk {{ $c->name }}</option>@endforeach</select><button class="btn-primary w-full justify-center">Bayarkan untuk anak</button></form>
            @endif
        @endguest
    </div>
</div>
</x-dynamic-component>
