<x-layouts.guest :title="$p->display_name"><div class="max-w-4xl mx-auto px-4 py-8 space-y-4">
    <div class="card card-b flex gap-4 items-center"><span class="w-16 h-16 rounded-full bg-brand-100 text-brand-700 grid place-items-center text-xl font-semibold">{{ $p->user->initials() }}</span>
        <div><h1 class="text-xl font-semibold">{{ $p->display_name }}</h1><p class="text-slate-500 text-sm">{{ $p->headline }}</p>
            <div class="flex flex-wrap gap-1 mt-1">@foreach ($p->subjects() as $s)<span class="b-blue">{{ $s->name }}</span>@endforeach<span class="b-gray">Kelas {{ $p->grade_min }}–{{ $p->grade_max }}</span>@if ($p->experience_years)<span class="b-gray">{{ $p->experience_years }} th pengalaman{{ $p->experience_verified ? ' (terverifikasi)' : '' }}</span>@endif</div></div></div>
    @if ($p->bio)<div class="card card-b text-sm whitespace-pre-line">{{ $p->bio }}</div>@endif
    @if ($p->method_summary)<div class="card card-b text-sm"><b>Metode:</b> {{ $p->method_summary }}</div>@endif
    <div class="grid md:grid-cols-2 gap-4">@foreach ($offers as $o)@include('public._offer-card', ['o' => $o])@endforeach</div>
</div></x-layouts.guest>
