@props(['spec', 'title' => null, 'sub' => null, 'h' => 'h-64'])
<div {{ $attributes->merge(['class' => 'card']) }}>
    @if ($title)<div class="card-h"><div><h3 class="card-t">{{ $title }}</h3>@if ($sub)<p class="text-xs text-slate-500">{{ $sub }}</p>@endif</div></div>@endif
    <div class="card-b"><div class="relative {{ $h }}"><canvas data-chart='@json($spec)' aria-label="{{ $title }}" role="img"></canvas></div></div>
</div>
