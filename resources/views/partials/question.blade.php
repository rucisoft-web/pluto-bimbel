{{-- Tampilan butir: $stem, $media (stem), $options [{id,text,image}], $type, opsional $key (array kunci), $answer (array jawaban), $tf --}}
@php
    $key = $key ?? null; $answer = $answer ?? null;
    $correctId = $key['correct_option_ids'][0] ?? null; $correctTf = $key['correct_value'] ?? null;
@endphp
<div class="q-stem text-[15px] leading-relaxed text-slate-800">{{ $stem }}</div>
@foreach ($media ?? [] as $m)
    @if (($m['placement'] ?? 'stem') === 'stem')<img src="{{ $m['url'] }}" alt="{{ $m['alt'] ?? '' }}" class="q-img mt-3" loading="lazy">@endif
@endforeach
<div class="mt-4 space-y-2">
@if ($type === 'true_false')
    @foreach ([true => 'Benar', false => 'Salah'] as $val => $lbl)
        @php $isKey = $key && $correctTf === (bool) $val; $picked = $answer && array_key_exists('value', $answer) && $answer['value'] === (bool) $val; @endphp
        <div class="opt {{ $isKey ? 'border-emerald-400 bg-emerald-50' : ($picked ? 'border-rose-300 bg-rose-50' : '') }}">
            <span class="opt-letter">{{ $lbl[0] }}</span><span class="flex-1">{{ $lbl }}</span>
            @if ($isKey)<span class="b-green">Kunci</span>@endif @if ($picked)<span class="b-blue">Jawaban</span>@endif
        </div>
    @endforeach
@else
    @foreach ($options as $i => $o)
        @php $isKey = $key && $correctId === $o['id']; $picked = $answer && ($answer['option_id'] ?? null) === $o['id']; @endphp
        <div class="opt {{ $isKey ? 'border-emerald-400 bg-emerald-50' : ($picked ? 'border-rose-300 bg-rose-50' : '') }}">
            <span class="opt-letter">{{ chr(65 + $i) }}</span>
            <span class="flex-1">{{ $o['text'] }}@if (! empty($o['image']['url']))<img src="{{ $o['image']['url'] }}" alt="{{ $o['image']['alt'] ?? '' }}" class="q-img mt-1 max-h-40" loading="lazy">@endif</span>
            @if ($isKey)<span class="b-green">Kunci</span>@endif @if ($picked)<span class="b-blue">Jawaban</span>@endif
        </div>
    @endforeach
@endif
</div>
