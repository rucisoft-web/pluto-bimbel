@props(['k'])
<div class="stat flex items-start gap-3">
    <span class="w-10 h-10 rounded-lg bg-brand-50 text-brand-600 grid place-items-center shrink-0"><x-icon :name="$k['icon'] ?? 'chart'"/></span>
    <div class="min-w-0">
        <div class="text-xs text-slate-500">{{ $k['label'] }}</div>
        <div class="text-xl xl:text-[22px] font-semibold leading-tight whitespace-nowrap">{{ $k['value'] }}</div>
        @if (! empty($k['sub']))<div class="text-[11px] text-slate-500 mt-0.5">{{ $k['sub'] }}</div>@endif
    </div>
</div>
