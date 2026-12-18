@php use App\Services\Catalog; @endphp
<x-layouts.app :title="'Telaah '.$q->external_id" :subtitle="$q->level->code.' '.$q->grade->name.' · '.$q->subject->name.' · '.$q->topic->name.' · versi '.$v->version_no">
    <x-slot:header>@if ($next)<a href="{{ route('review.show', $next) }}" class="btn-light">Lewati ›</a>@endif <a href="{{ route('review.index') }}" class="btn-light">Antrean</a></x-slot:header>
    <div class="grid lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 space-y-4">
            <div class="card card-b">
                <div class="flex flex-wrap gap-2 mb-3"><span class="{{ Catalog::bloomBadge($q->bloom_level) }}">{{ Catalog::bloomLabel($q->bloom_level) }}</span><span class="b-gray">{{ Catalog::typeLabel($q->question_type) }}</span>
                    <span class="b-gray">{{ ['draft_generated' => 'Generator templat', 'curated' => 'Kurasi', 'import' => 'Impor', 'teacher' => 'Buatan guru'][$q->origin] ?? $q->origin }}</span>@if ($q->template_family_id)<span class="b-gray">{{ $q->template_family_id }}</span>@endif</div>
                @include('partials.question', ['stem' => $v->stem, 'media' => $v->media_json ?? [], 'type' => $q->question_type, 'key' => $v->answerKey->answer_key_json, 'options' => $v->options->map(fn ($o) => ['id' => $o->option_id, 'text' => $o->text, 'image' => $o->image_json])->all()])
            </div>
            @include('partials.explanation', ['e' => $e])
            @if ($prev)
                <div class="card"><div class="card-h"><h3 class="card-t">Perbandingan dengan versi {{ $prev->version_no }}</h3></div>
                    <div class="card-b grid md:grid-cols-2 gap-4 text-sm"><div><div class="label">Versi {{ $prev->version_no }}</div><div class="q-stem rounded bg-rose-50 p-3">{{ $prev->stem }}</div></div><div><div class="label">Versi {{ $v->version_no }} (diajukan)</div><div class="q-stem rounded bg-emerald-50 p-3">{{ $v->stem }}</div></div></div></div>
            @endif
        </div>
        <div class="space-y-4">
            <div class="card">
                <div class="card-h"><h3 class="card-t">Daftar periksa</h3></div>
                <div class="card-b space-y-2 text-sm">
                    @foreach ($checklist as $k => $l)
                        @if ($k !== 'media' || ! empty($v->media_json))<label class="flex gap-2 items-start"><input type="checkbox" name="checks[{{ $k }}]" value="1" class="mt-0.5 rounded border-slate-300" form="approve-form"> {{ $l }}</label>@endif
                    @endforeach
                    <textarea name="notes" rows="3" class="input mt-2" placeholder="Catatan untuk penulis (wajib bila menolak)" form="approve-form"></textarea>
                </div>
            </div>
            <form id="approve-form" method="post" action="{{ route('review.approve', $q) }}">@csrf
                <div class="flex flex-col gap-2">
                    <button class="btn-success justify-center" name="publish" value="1">Setujui & terbitkan</button>
                    <button class="btn-light justify-center" name="publish" value="0">Setujui saja</button>
                    <button class="btn-danger justify-center" formaction="{{ route('review.reject', $q) }}">Tolak & minta revisi</button>
                </div>
            </form>
            <div class="card"><div class="card-h"><h3 class="card-t">Riwayat</h3></div><div class="card-b text-sm space-y-2">
                <p class="text-slate-500">Penulis: {{ $q->owner?->name ?? 'Sistem' }}</p>
                @foreach ($q->reviews->sortByDesc('created_at') as $r)<div><span class="{{ $r->decision === 'approved' ? 'b-green' : 'b-red' }}">{{ $r->decision === 'approved' ? 'Disetujui' : 'Ditolak' }}</span> <span class="text-xs text-slate-500">{{ $r->reviewer?->name }}, {{ $r->created_at->translatedFormat('d M') }}</span>@if ($r->notes)<p class="text-slate-600">{{ $r->notes }}</p>@endif</div>@endforeach
            </div></div>
        </div>
    </div>
</x-layouts.app>
