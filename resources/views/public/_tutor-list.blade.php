<form class="card card-b mb-4 grid sm:grid-cols-5 gap-3 items-end" onchange="this.submit()">
    <div class="sm:col-span-2"><label class="label">Cari les atau guru</label><input name="q" value="{{ $f['q'] ?? '' }}" class="input"></div>
    <div><label class="label">Mapel</label><select name="subject_id" class="input"><option value="">Semua</option>@foreach ($subjects as $s)<option value="{{ $s->id }}" @selected(($f['subject_id'] ?? '') == $s->id)>{{ $s->name }}</option>@endforeach</select></div>
    <div><label class="label">Kelas</label><select name="grade" class="input"><option value="">Semua</option>@foreach (range(4, 12) as $g)<option @selected(($f['grade'] ?? '') == $g)>{{ $g }}</option>@endforeach</select></div>
    <div><label class="label">Biaya</label><select name="paid" class="input"><option value="">Semua</option><option value="0" @selected(($f['paid'] ?? '') === '0')>Gratis</option><option value="1" @selected(($f['paid'] ?? '') === '1')>Berbayar</option></select></div>
</form>
<div class="grid md:grid-cols-2 xl:grid-cols-3 gap-4">@forelse ($offers as $o)@include('public._offer-card', ['o' => $o])@empty<div class="card card-b text-slate-500">Tidak ada les yang cocok.</div>@endforelse</div>
<div class="mt-4">{{ $offers->links() }}</div>
