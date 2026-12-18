@php use App\Support\Money; @endphp
<x-layouts.app title="Penawaran les" :subtitle="'Kuota paket Anda: '.($max < 0 ? 'tanpa batas' : $max.' penawaran')">
    <div class="grid lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 space-y-3">
            @forelse ($offers as $o)
                <div class="card card-b">
                    <div class="flex justify-between gap-2"><div><h3 class="font-semibold">{{ $o->title }}</h3><p class="text-xs text-slate-500">{{ $o->subject->name }} · {{ $o->gradeLabel() }} · {{ $o->mode === 'one_to_one' ? 'Privat 1:1' : 'Kelompok' }} · kapasitas {{ $o->capacity }}</p></div>
                        <span class="{{ $o->status === 'published' ? 'b-green' : 'b-gray' }} self-start">{{ $o->status === 'published' ? 'Terbit' : ucfirst($o->status) }}</span></div>
                    <p class="text-sm text-slate-600 mt-2 line-clamp-2">{{ $o->description }}</p>
                    <div class="flex items-center gap-3 mt-3 text-sm"><b>{{ $o->is_paid ? Money::idr($o->price_minor) : 'Gratis' }}</b><span class="text-slate-500">/ {{ $o->access_days }} hari</span>
                        <span class="text-slate-500">{{ $o->activeCount() }} siswa aktif</span>@if ($o->pending)<a href="{{ route('requests.index') }}" class="b-red">{{ $o->pending }} permintaan</a>@endif
                        <span class="ml-auto flex gap-2"><a href="{{ route('offers.public', $o) }}" class="btn-light btn-sm">Lihat publik</a>@if ($o->status !== 'published')<form method="post" action="{{ route('offers.publish', $o) }}">@csrf<button class="btn-primary btn-sm">Terbitkan</button></form>@endif</span></div>
                </div>
            @empty<div class="card card-b text-sm text-slate-500">Belum ada penawaran.</div>@endforelse
        </div>
        <form method="post" action="{{ route('offers.store') }}" class="card self-start" x-data="{ paid: false }">@csrf
            <div class="card-h"><h3 class="card-t">Penawaran baru</h3></div>
            <div class="card-b space-y-3">
                <input name="title" class="input" placeholder="Judul les" required>
                <div class="grid grid-cols-2 gap-2"><select name="subject_id" class="input">@foreach ($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select><select name="mode" class="input"><option value="group">Kelompok</option><option value="one_to_one">Privat 1:1</option></select></div>
                <div><span class="label">Kelas yang dilayani</span><div class="flex flex-wrap gap-1">@foreach ($grades as $g)<label class="b-gray cursor-pointer"><input type="checkbox" name="grade_ids[]" value="{{ $g->id }}" class="mr-1">{{ $g->number }}</label>@endforeach</div></div>
                <textarea name="description" rows="3" class="input" placeholder="Deskripsi, jadwal, metode"></textarea>
                <div class="grid grid-cols-2 gap-2"><div><label class="label">Kapasitas</label><input type="number" name="capacity" value="10" class="input"></div><div><label class="label">Masa akses (hari)</label><input type="number" name="access_days" value="30" class="input"></div></div>
                <label class="flex items-center gap-2 text-sm"><input type="hidden" name="is_paid" value="0"><input type="checkbox" name="is_paid" value="1" x-model="paid" class="rounded border-slate-300"> Berbayar</label>
                <div x-show="paid"><label class="label">Harga (Rp)</label><input type="number" name="price_minor" class="input" step="1000" placeholder="150000"></div>
                <button class="btn-primary w-full justify-center">Simpan draf</button>
            </div>
        </form>
    </div>
</x-layouts.app>
