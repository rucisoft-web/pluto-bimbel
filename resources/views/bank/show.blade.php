@php use App\Services\Catalog; $svc = app(\App\Services\AssessmentService::class); @endphp
<x-layouts.app :title="'Soal '.$q->external_id" :subtitle="$q->level->code.' '.$q->grade->name.' · '.$q->subject->name.' · '.$q->topic->name">
    <x-slot:header>
        @if ($canEdit)<a href="{{ route('bank.edit', $q) }}" class="btn-light"><x-icon name="pencil" class="w-4 h-4"/> Ubah (versi baru)</a>
            @if (in_array($q->status, ['draft', 'rejected']))<form method="post" action="{{ route('bank.submit', $q) }}">@csrf<button class="btn-primary">Ajukan ke penelaah</button></form>@endif
        @endif
        @if (auth()->user()->hasRole('reviewer', 'platform_admin') && $q->status === 'in_review')<a href="{{ route('review.show', $q) }}" class="btn-primary">Telaah</a>@endif
    </x-slot:header>
    <div class="grid lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 space-y-4">
            <div class="card card-b">
                <div class="flex flex-wrap gap-2 mb-3">
                    <span class="{{ Catalog::bloomBadge($q->bloom_level) }}">{{ Catalog::bloomLabel($q->bloom_level) }}</span>
                    <span class="b-gray">{{ Catalog::typeLabel($q->question_type) }}</span>
                    <span class="{{ Catalog::statusBadge($q->status) }}">{{ Catalog::statusLabel($q->status) }}</span>
                </div>
                @include('partials.question', ['stem' => $v->stem, 'media' => $v->media_json ?? [], 'type' => $q->question_type, 'key' => $v->answerKey?->answer_key_json,
                    'options' => $v->options->map(fn ($o) => ['id' => $o->option_id, 'text' => $o->text, 'image' => $o->image_json])->all()])
            </div>
            @include('partials.explanation', ['e' => $svc->explanationArray($v)])
        </div>
        <div class="space-y-4">
            <div class="card"><div class="card-h"><h3 class="card-t">Metadata</h3></div>
                <dl class="card-b text-sm space-y-1.5">
                    @foreach (['Kurikulum' => $q->curriculum->name, 'Semester' => $q->semester, 'Asal' => ['curated' => 'Kurasi orisinal', 'draft_generated' => 'Generator templat (perlu telaah)', 'import' => 'Impor', 'teacher' => 'Buatan guru'][$q->origin] ?? $q->origin, 'Keluarga templat' => $q->template_family_id, 'Sumber' => $v->source_title, 'Lisensi' => $v->license_code, 'Pemilik' => $q->owner?->name, 'Versi' => $v->version_no.' dari '.$q->versions->count()] as $k => $val)
                        @if ($val)<div class="flex justify-between gap-3"><dt class="text-slate-500">{{ $k }}</dt><dd class="text-right font-medium">{{ $val }}</dd></div>@endif
                    @endforeach
                </dl></div>
            <div class="card"><div class="card-h"><h3 class="card-t">Riwayat telaah</h3></div>
                <div class="card-b text-sm space-y-3">
                    @forelse ($q->reviews->sortByDesc('created_at') as $r)
                        <div><span class="{{ $r->decision === 'approved' ? 'b-green' : 'b-red' }}">{{ $r->decision === 'approved' ? 'Disetujui' : 'Ditolak' }}</span> <span class="text-xs text-slate-500">{{ $r->reviewer?->name }} · {{ $r->created_at->translatedFormat('d M Y') }}</span>
                            @if ($r->is_demo_fixture)<span class="b-yellow">data demo</span>@endif
                            @if ($r->notes)<p class="text-slate-600 mt-1">{{ $r->notes }}</p>@endif</div>
                    @empty<p class="text-slate-500">Belum ditelaah.</p>@endforelse
                </div></div>
        </div>
    </div>
</x-layouts.app>
