<x-layouts.app title="Perpustakaan buku referensi" subtitle="Buku siswa, ringkasan materi, dan latihan dalam format PDF yang dapat diunduh">
    <x-slot:header>@if ($canManage)<a href="{{ route('library.create') }}" class="btn-primary"><x-icon name="upload" class="w-4 h-4"/> Tambah buku</a>@endif</x-slot:header>
    <div class="grid sm:grid-cols-3 gap-4 mb-4">
        <x-kpi :k="['label' => 'Judul tersedia', 'value' => $stats['books'], 'icon' => 'library']"/>
        <x-kpi :k="['label' => 'Berkas PDF di server', 'value' => $stats['pdf'], 'sub' => 'sisanya tautan ke sumber resmi', 'icon' => 'book']"/>
        <x-kpi :k="['label' => 'Total unduhan', 'value' => number_format($stats['downloads'], 0, ',', '.'), 'icon' => 'download']"/>
    </div>
    <form class="card card-b mb-4 grid sm:grid-cols-5 gap-3 items-end">
        <div class="sm:col-span-2"><label class="label">Cari judul, penulis, deskripsi</label><input name="q" value="{{ $f['q'] ?? '' }}" class="input"></div>
        <div><label class="label">Kelas</label><select name="grade_id" class="input"><option value="">Semua</option>@foreach ($grades as $g)<option value="{{ $g->id }}" @selected(($f['grade_id'] ?? '') == $g->id)>{{ $g->level->code }} {{ $g->name }}</option>@endforeach</select></div>
        <div><label class="label">Mapel</label><select name="subject_id" class="input"><option value="">Semua</option>@foreach ($subjects as $s)<option value="{{ $s->id }}" @selected(($f['subject_id'] ?? '') == $s->id)>{{ $s->name }}</option>@endforeach</select></div>
        <div class="flex gap-2"><select name="book_type" class="input"><option value="">Semua jenis</option>@foreach (\App\Models\ReferenceBook::TYPES as $k => $v)<option value="{{ $k }}" @selected(($f['book_type'] ?? '') === $k)>{{ $v }}</option>@endforeach</select><button class="btn-primary">Cari</button></div>
    </form>
    <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-3">
        @forelse ($books as $b)@include('library._card', ['b' => $b])
        @empty<div class="card card-b text-sm text-slate-500 sm:col-span-3">Belum ada buku yang cocok.</div>@endforelse
    </div>
    <div class="mt-4">{{ $books->links() }}</div>
</x-layouts.app>
