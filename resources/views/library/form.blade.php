<x-layouts.app :title="$b->exists ? 'Ubah buku' : 'Tambah buku referensi'" subtitle="Unggah PDF yang boleh dibagikan, atau tautkan ke sumber resmi">
    <form method="post" enctype="multipart/form-data" action="{{ $b->exists ? route('library.update', $b) : route('library.store') }}" class="card">
        @csrf @if ($b->exists) @method('put') @endif
        <div class="card-b grid sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2"><label class="label">Judul <span class="text-rose-600">*</span></label><input name="title" value="{{ old('title', $b->title) }}" class="input" required></div>
            <div><label class="label">Penulis</label><input name="author" value="{{ old('author', $b->author) }}" class="input"></div>
            <div><label class="label">Penerbit</label><input name="publisher" value="{{ old('publisher', $b->publisher) }}" class="input"></div>
            <div class="grid grid-cols-3 gap-3 sm:col-span-2">
                <div><label class="label">Tahun</label><input name="year" type="number" value="{{ old('year', $b->year) }}" class="input"></div>
                <div><label class="label">ISBN</label><input name="isbn" value="{{ old('isbn', $b->isbn) }}" class="input"></div>
                <div><label class="label">Edisi</label><input name="edition" value="{{ old('edition', $b->edition) }}" class="input"></div>
            </div>
            <div><label class="label">Kelas</label><select name="grade_id" class="input"><option value="">Semua jenjang</option>@foreach ($grades as $g)<option value="{{ $g->id }}" @selected(old('grade_id', $b->grade_id) == $g->id)>{{ $g->level->code }} · {{ $g->name }}</option>@endforeach</select></div>
            <div><label class="label">Mata pelajaran</label><select name="subject_id" class="input"><option value="">Umum</option>@foreach ($subjects as $s)<option value="{{ $s->id }}" @selected(old('subject_id', $b->subject_id) == $s->id)>{{ $s->name }}</option>@endforeach</select></div>
            <div><label class="label">Kurikulum</label><select name="curriculum_id" class="input"><option value="">—</option>@foreach ($curricula as $c)<option value="{{ $c->id }}" @selected(old('curriculum_id', $b->curriculum_id) == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
            <div><label class="label">Jenis buku <span class="text-rose-600">*</span></label><select name="book_type" class="input">@foreach (\App\Models\ReferenceBook::TYPES as $k => $v)<option value="{{ $k }}" @selected(old('book_type', $b->book_type) === $k)>{{ $v }}</option>@endforeach</select></div>
            <div class="sm:col-span-2"><label class="label">Deskripsi</label><textarea name="description" rows="4" class="input">{{ old('description', $b->description) }}</textarea></div>
            <div class="sm:col-span-2 rounded-lg border border-dashed border-slate-300 p-4">
                <label class="label">Berkas PDF {{ $b->file_path ? '(kosongkan bila tidak diganti)' : '' }}</label>
                <input type="file" name="pdf" accept="application/pdf" class="block text-sm">
                <p class="text-xs text-slate-500 mt-1">Maksimal {{ $maxMb }} MB. Hanya PDF asli yang diterima. @if ($b->file_name)Berkas saat ini: <b>{{ $b->file_name }}</b> ({{ $b->sizeLabel() }}).@endif</p>
            </div>
            <div class="sm:col-span-2"><label class="label">Tautan resmi (opsional, https)</label><input name="official_url" value="{{ old('official_url', $b->official_url) }}" class="input" placeholder="https://buku.kemendikbud.go.id/…"></div>
            <div><label class="label">Lisensi</label><input name="license_code" value="{{ old('license_code', $b->license_code) }}" class="input" placeholder="mis. CC BY-SA 4.0, milik sendiri"></div>
            <div><label class="label">Catatan hak</label><input name="rights_note" value="{{ old('rights_note', $b->rights_note) }}" class="input"></div>
            <div><label class="label">Siapa yang boleh mengunduh <span class="text-rose-600">*</span></label><select name="access" class="input">@foreach (\App\Models\ReferenceBook::ACCESS as $k => $v)@if ($k !== 'public' || $canPublic)<option value="{{ $k }}" @selected(old('access', $b->access) === $k)>{{ $v }}</option>@endif @endforeach</select></div>
            <div class="grid grid-cols-2 gap-3"><div><label class="label">Status</label><select name="status" class="input"><option value="published" @selected(old('status', $b->status) === 'published')>Terbit</option><option value="draft" @selected(old('status', $b->status) === 'draft')>Draf</option></select></div>
                <div><label class="label">Warna sampul</label><input type="color" name="cover_color" value="{{ old('cover_color', $b->cover_color ?? '#1a8bd8') }}" class="h-9 w-full rounded-lg border border-slate-300"></div></div>
            <label class="sm:col-span-2 flex items-start gap-2 text-sm text-slate-600"><input type="checkbox" name="rights_confirm" class="mt-1 rounded border-slate-300"> Saya menyatakan berkas ini boleh dibagikan kepada pengguna Pluto Bimbel (milik sendiri, berlisensi terbuka, atau izin tertulis pemegang hak).</label>
        </div>
        <div class="px-5 py-3 border-t border-slate-100 flex justify-between">
            @if ($b->exists)<button form="del" class="btn-danger">Arsipkan</button>@else<span></span>@endif
            <button class="btn-primary">Simpan</button>
        </div>
    </form>
    @if ($b->exists)<form id="del" method="post" action="{{ route('library.destroy', $b) }}">@csrf @method('delete')</form>@endif
</x-layouts.app>
