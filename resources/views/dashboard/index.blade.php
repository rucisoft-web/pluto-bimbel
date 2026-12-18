@php
    $span = [1 => 'lg:col-span-1', 2 => 'lg:col-span-2', 3 => 'lg:col-span-3'];
    $u = auth()->user();
    $hello = ['platform_admin' => 'Ringkasan platform', 'teacher' => 'Ringkasan mengajar', 'student' => 'Ayo lanjut belajar', 'guardian' => 'Perkembangan anak', 'editor' => 'Ringkasan produksi konten', 'reviewer' => 'Ringkasan telaah', 'finance' => 'Ringkasan keuangan', 'school_admin' => 'Ringkasan sekolah'][$role] ?? 'Dashboard';
@endphp
<x-layouts.app :title="'Halo, '.$u->firstName()" :subtitle="$hello.' · data per '.now()->timezone('Asia/Jakarta')->translatedFormat('d F Y H:i').' WIB'">
    <x-slot:header>
        @if ($role === 'teacher')<a href="{{ route('sets.create') }}" class="btn-primary"><x-icon name="plus" class="w-4 h-4"/> Pilih soal dari bank</a><a href="{{ route('classes.index') }}" class="btn-light">Kelas saya</a>@endif
        @if ($role === 'student')<a href="{{ route('practice.index') }}" class="btn-primary"><x-icon name="bolt" class="w-4 h-4"/> Latihan sekarang</a><a href="{{ route('student.tasks') }}" class="btn-light">Tugas saya</a>@endif
        @if ($role === 'editor')<a href="{{ route('bank.create') }}" class="btn-primary"><x-icon name="pencil" class="w-4 h-4"/> Tulis soal</a><a href="{{ route('import.index') }}" class="btn-light">Impor CSV</a>@endif
        @if ($role === 'reviewer')<a href="{{ route('review.index') }}" class="btn-primary"><x-icon name="check" class="w-4 h-4"/> Buka antrean</a>@endif
        @if ($role === 'finance')<a href="{{ route('finance.payouts') }}" class="btn-primary"><x-icon name="cash" class="w-4 h-4"/> Pencairan guru</a>@endif
        @if ($role === 'platform_admin')<a href="{{ route('coverage') }}" class="btn-light">Cakupan bank</a><a href="{{ route('library.create') }}" class="btn-primary"><x-icon name="upload" class="w-4 h-4"/> Tambah buku</a>@endif
        @if ($role === 'guardian')<a href="{{ route('guardian.link') }}" class="btn-primary"><x-icon name="plus" class="w-4 h-4"/> Hubungkan anak</a>@endif
    </x-slot:header>

    @if ($role === 'guardian')
        @if (! $data['child'])
            <div class="card card-b text-center py-12"><p class="text-slate-600 mb-3">Belum ada anak yang terhubung.</p><a href="{{ route('guardian.link') }}" class="btn-primary">Masukkan kode dari akun anak</a></div>
        @else
            <div class="flex flex-wrap gap-2 mb-4">@foreach ($data['children'] as $c)<a href="?anak={{ $c->id }}" class="tab {{ $c->id === $data['child']->id ? 'tab-active' : '' }}">{{ $c->name }} · {{ $c->studentProfile?->grade?->name }}</a>@endforeach
                <a href="{{ route('guardian.child', $data['child']) }}" class="ml-auto btn-light btn-sm">Laporan lengkap</a></div>
        @endif
    @endif

    @if (! empty($data['kpis']))
    <div class="grid sm:grid-cols-2 xl:grid-cols-{{ min(5, count($data['kpis'])) }} gap-4 mb-6">
        @foreach ($data['kpis'] as $k)<x-kpi :k="$k"/>@endforeach
    </div>
    @endif

    @if ($role === 'student' && $data['recommendations']->isNotEmpty())
        <div class="card mb-6"><div class="card-h"><h3 class="card-t">Rekomendasi latihan untukmu</h3><a href="{{ route('practice.index') }}" class="text-sm text-brand-700">Latihan mandiri</a></div>
            <div class="card-b grid md:grid-cols-2 xl:grid-cols-5 gap-3">
                @foreach ($data['recommendations'] as $r)
                    <form method="post" action="{{ route('practice.start') }}" class="rounded-lg border border-slate-200 p-3 flex flex-col">@csrf
                        <input type="hidden" name="subject_id" value="{{ $r->topic->subject_id }}"><input type="hidden" name="grade_id" value="{{ $r->topic->grade_id }}"><input type="hidden" name="topic_id" value="{{ $r->topic_id }}"><input type="hidden" name="count" value="10"><input type="hidden" name="mode" value="learning">
                        <span class="b-blue self-start mb-1">{{ $r->topic->subject->short ?? $r->topic->subject->name }}</span>
                        <span class="text-sm font-medium">{{ $r->topic->name }}</span><span class="text-xs text-slate-500 flex-1">{{ $r->reason }}</span>
                        <button class="btn-light btn-sm mt-2 self-start">Latihan 10 soal</button></form>
                @endforeach
            </div></div>
    @endif

    <div class="grid lg:grid-cols-3 gap-4">
        @foreach ($meta as $key => [$t, $s, $w])
            @isset($data['charts'][$key])
                <x-chart :spec="$data['charts'][$key]" :title="$t" :sub="$s" class="{{ $span[$w] }}" :h="$w === 3 ? 'h-72' : 'h-64'"/>
            @endisset
        @endforeach
    </div>

    @if ($role === 'platform_admin')
        @php $c = $data['coverage']; @endphp
        <div class="card mt-6"><div class="card-h"><h3 class="card-t">Cakupan bank soal inti (mapel × kelas prioritas)</h3><a href="{{ route('coverage') }}" class="text-sm text-brand-700">Rincian</a></div>
            <div class="card-b grid sm:grid-cols-4 gap-4 text-sm">
                <div><div class="text-slate-500 text-xs">Kombinasi memenuhi target</div><div class="text-xl font-semibold">{{ $c['met'] }} / {{ $c['combos'] }}</div></div>
                <div><div class="text-slate-500 text-xs">Approved total</div><div class="text-xl font-semibold">{{ number_format($c['approved_total'], 0, ',', '.') }}</div><div class="text-[11px] text-slate-500">{{ $c['approved_demo'] }} di antaranya persetujuan demo</div></div>
                <div><div class="text-slate-500 text-xs">Menunggu telaah</div><div class="text-xl font-semibold">{{ number_format($c['in_review'], 0, ',', '.') }}</div></div>
                <div><div class="text-slate-500 text-xs">Draf</div><div class="text-xl font-semibold">{{ number_format($c['draft'], 0, ',', '.') }}</div></div>
            </div></div>
    @endif

    @if ($role === 'school_admin')
        <div class="card mt-6"><div class="card-h"><h3 class="card-t">Kelas formal</h3></div>
            <table class="tbl"><thead><tr><th>Kelas</th><th>Wali kelas / guru</th><th>Siswa</th></tr></thead><tbody>
            @foreach ($data['classes'] as $c)<tr><td class="font-medium">{{ $c->name }}</td><td>{{ $c->teacher?->name }}</td><td>{{ $c->active_members_count }}</td></tr>@endforeach
            </tbody></table></div>
    @endif

    @if ($role === 'guardian' && ! empty($data['upcoming']) && $data['upcoming']->isNotEmpty())
        <div class="card mt-6"><div class="card-h"><h3 class="card-t">Tugas yang belum dikumpulkan</h3></div>
            <table class="tbl"><thead><tr><th>Tugas</th><th>Mapel</th><th>Tenggat</th></tr></thead><tbody>
            @foreach ($data['upcoming'] as $a)<tr><td>{{ $a->title }}</td><td>{{ $a->subject_snapshot }}</td><td>{{ $a->due_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i') ?? 'Tanpa tenggat' }}</td></tr>@endforeach
            </tbody></table></div>
    @endif

    @if ($data['books']->isNotEmpty())
        <div class="card mt-6"><div class="card-h"><h3 class="card-t">Buku referensi terbaru</h3><a href="{{ route('library.index') }}" class="text-sm text-brand-700">Buka perpustakaan</a></div>
            <div class="card-b grid sm:grid-cols-2 xl:grid-cols-4 gap-3">
                @foreach ($data['books'] as $b)@include('library._card', ['b' => $b])@endforeach
            </div></div>
    @endif
</x-layouts.app>
