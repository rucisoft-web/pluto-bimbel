<x-layouts.app :title="$b->title" :subtitle="trim(($b->author ?: '').($b->publisher ? ' · '.$b->publisher : '').($b->year ? ' · '.$b->year : ''), ' ·')">
    <x-slot:header>
        @if ($canEdit)<a href="{{ route('library.edit', $b) }}" class="btn-light"><x-icon name="pencil" class="w-4 h-4"/> Ubah</a>@endif
        <a href="{{ route('library.index') }}" class="btn-light">Kembali</a>
    </x-slot:header>
    <div class="grid lg:grid-cols-3 gap-4">
        <div class="card overflow-hidden">
            <div class="h-56 p-5 flex flex-col justify-between text-white" style="background: linear-gradient(160deg, {{ $b->cover_color ?? '#1a8bd8' }}, #0a3f7a)">
                <span class="text-xs uppercase tracking-wider opacity-80">{{ $b->typeLabel() }} · {{ $b->subject?->name ?? 'Umum' }}</span>
                <span class="text-xl font-semibold leading-snug">{{ $b->title }}</span>
                <span class="text-sm opacity-80">{{ $b->grade ? $b->grade->level->code.' · '.$b->grade->name : 'Semua jenjang' }}</span>
            </div>
            <div class="card-b space-y-2">
                @if ($b->file_path)
                    @if ($canDownload)
                        <a href="{{ route('library.download', $b) }}" class="btn-primary w-full justify-center"><x-icon name="download" class="w-4 h-4"/> Unduh PDF ({{ $b->sizeLabel() }})</a>
                        <a href="{{ route('library.read', $b) }}" target="_blank" class="btn-light w-full justify-center"><x-icon name="eye" class="w-4 h-4"/> Baca di browser</a>
                    @else
                        <div class="rounded-lg bg-amber-50 border border-amber-200 text-amber-800 px-3 py-2 text-sm">Buku ini khusus {{ strtolower(\App\Models\ReferenceBook::ACCESS[$b->access]) }}. <a href="{{ route('membership.index') }}" class="font-medium underline">Lihat membership</a></div>
                    @endif
                @endif
                @if ($b->official_url)<a href="{{ $b->official_url }}" target="_blank" rel="noopener" class="btn-light w-full justify-center">Buka di situs resmi ↗</a>@endif
                <p class="text-xs text-slate-500 text-center">{{ number_format($b->download_count, 0, ',', '.') }} kali diunduh</p>
            </div>
        </div>
        <div class="lg:col-span-2 space-y-4">
            <div class="card"><div class="card-h"><h3 class="card-t">Tentang buku</h3></div>
                <div class="card-b text-sm text-slate-700 whitespace-pre-line">{{ $b->description ?: 'Belum ada deskripsi.' }}</div></div>
            <div class="card"><div class="card-h"><h3 class="card-t">Detail</h3></div>
                <dl class="card-b grid sm:grid-cols-2 gap-x-6 gap-y-2 text-sm">
                    @foreach (['Penulis' => $b->author, 'Penerbit' => $b->publisher, 'Tahun' => $b->year, 'ISBN' => $b->isbn, 'Edisi' => $b->edition, 'Kurikulum' => $b->curriculum?->name, 'Jumlah halaman' => $b->page_count, 'Akses' => \App\Models\ReferenceBook::ACCESS[$b->access] ?? $b->access, 'Lisensi' => $b->license_code, 'Diunggah oleh' => $b->uploader?->name] as $k => $v)
                        @if ($v)<div class="flex justify-between border-b border-slate-100 py-1"><dt class="text-slate-500">{{ $k }}</dt><dd class="font-medium text-right">{{ $v }}</dd></div>@endif
                    @endforeach
                </dl>
                @if ($b->rights_note)<div class="px-5 pb-4 text-xs text-slate-500">Catatan hak: {{ $b->rights_note }}</div>@endif
            </div>
            @if ($related->isNotEmpty())
                <div><h3 class="font-semibold mb-2">Buku terkait</h3><div class="grid sm:grid-cols-2 gap-3">@foreach ($related as $r)@include('library._card', ['b' => $r])@endforeach</div></div>
            @endif
        </div>
    </div>
</x-layouts.app>
