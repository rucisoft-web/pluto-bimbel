{{-- $e: summary, steps[], learning_tip, common_mistakes[], reference{}, media[] --}}
@if (! empty($e))
<div class="rounded-lg border border-brand-100 bg-brand-50/60 p-4 text-sm space-y-2">
    <div class="font-semibold text-brand-700 flex items-center gap-1.5"><x-icon name="book" class="w-4 h-4"/> Pembahasan</div>
    <p>{{ $e['summary'] }}</p>
    @if (! empty($e['steps']))<ol class="list-decimal pl-5 space-y-1">@foreach ($e['steps'] as $s)<li>{{ $s }}</li>@endforeach</ol>@endif
    @foreach ($e['media'] ?? [] as $m)<img src="{{ $m['url'] }}" alt="{{ $m['alt'] ?? '' }}" class="q-img" loading="lazy">@endforeach
    @if (! empty($e['common_mistakes']))<div><span class="font-medium text-rose-700">Kesalahan umum:</span><ul class="list-disc pl-5">@foreach ($e['common_mistakes'] as $m)<li>{{ $m }}</li>@endforeach</ul></div>@endif
    @if (! empty($e['learning_tip']))<div class="rounded-md bg-amber-50 border border-amber-200 px-3 py-2 text-amber-900"><b>Tips:</b> {{ $e['learning_tip'] }}</div>@endif
    @if (! empty($e['reference']['title']) || ! empty($e['reference_title']))<div class="text-xs text-slate-500">Rujukan: {{ $e['reference']['title'] ?? $e['reference_title'] }} — {{ $e['reference']['locator'] ?? $e['reference_locator'] ?? '' }}</div>@endif
</div>
@endif
