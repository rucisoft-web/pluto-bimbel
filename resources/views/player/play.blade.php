<x-layouts.app :title="$a->title" :subtitle="$a->subject_snapshot.' · '.$rows->count().' soal · '.($attempt->mode === 'learning' ? 'Mode belajar: pembahasan muncul setelah menjawab' : 'Mode simulasi')">
<div x-data="plutoPlayer(@js(['saveUrl' => route('player.save', $attempt), 'csrf' => csrf_token(), 'attempt' => $attempt->id, 'secondsLeft' => $left, 'answers' => $rows->mapWithKeys(fn ($r) => [$r['item_id'] => $r['answer']])->filter()->all()]))" x-init="feedback = @js($rows->mapWithKeys(fn ($r) => [$r['item_id'] => $r['feedback']])->filter()->all())" class="grid lg:grid-cols-4 gap-4">
    <div class="lg:col-span-3 space-y-4">
        <div x-show="offline" class="rounded-lg bg-amber-50 border border-amber-200 text-amber-800 px-4 py-2 text-sm">Koneksi terputus. Jawaban disimpan lagi otomatis saat online.</div>
        @foreach ($rows as $i => $r)
            @php $q = $r['q']; $id = $r['item_id']; @endphp
            <div class="card" x-show="current === {{ $i }}" id="soal-{{ $i + 1 }}">
                <div class="card-h"><span class="font-semibold">Soal {{ $i + 1 }} <span class="text-slate-400 font-normal">dari {{ $rows->count() }}</span></span>
                    <span class="text-xs" :class="saved[{{ $id }}] === false ? 'text-rose-600' : 'text-slate-400'" x-text="saving[{{ $id }}] ? 'Menyimpan…' : (saved[{{ $id }}] === false ? 'Belum tersimpan' : (answers[{{ $id }}] ? 'Tersimpan' : ''))"></span></div>
                <div class="card-b">
                    @if ($q['stimulus'])<div class="rounded-lg bg-slate-50 border border-slate-200 p-3 text-sm mb-3 q-stem">{{ $q['stimulus'] }}</div>@endif
                    <div class="q-stem">{{ $q['stem'] }}</div>
                    @foreach ($q['media'] as $m)<img src="{{ $m['url'] }}" alt="{{ $m['alt'] ?? '' }}" class="q-img mt-3 max-h-80">@endforeach
                    <div class="mt-4 space-y-2">
                        @if ($q['type'] === 'true_false')
                            @foreach (['true' => 'Benar', 'false' => 'Salah'] as $val => $lbl)
                                <button type="button" class="opt w-full text-left" :class="answers[{{ $id }}] === '{{ $val }}' && 'opt-on'" :disabled="!!feedback[{{ $id }}]" @click="choose({{ $id }}, '{{ $val }}')"><span class="opt-letter">{{ $lbl[0] }}</span>{{ $lbl }}</button>
                            @endforeach
                        @else
                            @foreach ($q['options'] as $k => $o)
                                <button type="button" class="opt w-full text-left" :class="answers[{{ $id }}] === '{{ $o['id'] }}' && 'opt-on'" :disabled="!!feedback[{{ $id }}]" @click="choose({{ $id }}, '{{ $o['id'] }}')">
                                    <span class="opt-letter">{{ chr(65 + $k) }}</span><span class="flex-1">{{ $o['text'] }}@if (! empty($o['image']['url']))<img src="{{ $o['image']['url'] }}" alt="{{ $o['image']['alt'] ?? '' }}" class="q-img mt-1 max-h-40">@endif</span></button>
                            @endforeach
                        @endif
                    </div>
                    <template x-if="feedback[{{ $id }}]"><div class="mt-4">
                        <div class="rounded-lg px-4 py-2 text-sm font-medium mb-2" :class="feedback[{{ $id }}].is_correct ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-rose-50 text-rose-800 border border-rose-200'"
                             x-text="feedback[{{ $id }}].is_correct ? 'Benar! 🎉' : 'Belum tepat. Kunci: ' + (feedback[{{ $id }}].answer_key.correct_option_ids ? String.fromCharCode(65 + @js(collect($q['options'])->pluck('id')->all()).indexOf(feedback[{{ $id }}].answer_key.correct_option_ids[0])) : (feedback[{{ $id }}].answer_key.correct_value ? 'Benar' : 'Salah'))"></div>
                        <div class="rounded-lg border border-brand-100 bg-brand-50/60 p-4 text-sm space-y-2">
                            <div class="font-semibold text-brand-700">Pembahasan</div><p x-text="feedback[{{ $id }}].explanation.summary"></p>
                            <ol class="list-decimal pl-5"><template x-for="s in feedback[{{ $id }}].explanation.steps || []"><li x-text="s"></li></template></ol>
                            <template x-for="m in feedback[{{ $id }}].explanation.media || []"><img :src="m.url" :alt="m.alt" class="q-img"></template>
                            <div class="rounded-md bg-amber-50 border border-amber-200 px-3 py-2 text-amber-900" x-show="feedback[{{ $id }}].explanation.learning_tip"><b>Tips:</b> <span x-text="feedback[{{ $id }}].explanation.learning_tip"></span></div>
                        </div></div></template>
                    <div class="flex justify-between mt-5">
                        <button type="button" class="btn-light" @click="current = Math.max(0, current - 1)" @disabled($i === 0)>‹ Sebelumnya</button>
                        @if ($i < $rows->count() - 1)<button type="button" class="btn-primary" @click="current++">Berikutnya ›</button>@endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="space-y-4">
        <div class="card card-b lg:sticky lg:top-20">
            <template x-if="left !== null"><div class="text-center mb-3"><div class="text-xs text-slate-500">Sisa waktu</div><div class="text-3xl font-semibold tabular-nums" :class="left < 120 && 'text-rose-600'" x-text="fmt(left)"></div></div></template>
            <div class="text-sm mb-2">Terjawab <b x-text="answered()"></b> / {{ $rows->count() }}</div>
            <div class="grid grid-cols-5 gap-1.5 mb-4">
                @foreach ($rows as $i => $r)<button type="button" @click="current={{ $i }}" class="h-8 rounded-md text-xs font-semibold border" :class="current==={{ $i }} ? 'border-brand-600 ring-2 ring-brand-100' : 'border-slate-200'" :style="feedback[{{ $r['item_id'] }}] ? (feedback[{{ $r['item_id'] }}].is_correct ? 'background:#d1fae5' : 'background:#ffe4e6') : (answers[{{ $r['item_id'] }}] ? 'background:#dbeafe' : '')">{{ $i + 1 }}</button>@endforeach
            </div>
            <form method="post" action="{{ route('player.submit', $attempt) }}" @submit="if (answered() < {{ $rows->count() }} && !confirmSubmit) { $event.preventDefault(); confirmSubmit = true }">@csrf
                <p x-show="confirmSubmit" class="text-xs text-amber-700 mb-2">Masih ada soal kosong. Tekan sekali lagi untuk tetap mengumpulkan.</p>
                <button x-ref="submit" class="btn-success w-full justify-center">Kumpulkan</button></form>
        </div>
    </div>
</div>
</x-layouts.app>
