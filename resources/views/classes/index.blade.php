<x-layouts.app title="Kelas & les" subtitle="Kelas les kelompok, privat 1:1, dan kelas formal sekolah yang Anda kelola">
    <div class="grid lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 grid sm:grid-cols-2 gap-3 content-start">
            @forelse ($classes as $c)
                <a href="{{ route('classes.show', $c) }}" class="card card-b hover:border-brand-500 transition block">
                    <div class="flex justify-between"><span class="{{ $c->classroom_type === 'school_formal' ? 'b-purple' : ($c->classroom_type === 'tutoring_one_to_one' ? 'b-yellow' : 'b-blue') }}">{{ $c->typeLabel() }}</span><span class="b-gray">{{ $c->subject?->name }}</span></div>
                    <h3 class="font-semibold mt-2">{{ $c->name }}</h3>
                    <p class="text-xs text-slate-500">{{ $c->school?->name ?? ($c->offer ? 'Les: '.$c->offer->title : 'Les mandiri') }}</p>
                    <div class="flex gap-4 mt-3 text-sm"><span><b>{{ $c->active_members_count }}</b> siswa</span><span><b>{{ $c->assignments_count }}</b> tugas</span></div>
                </a>
            @empty<div class="card card-b text-sm text-slate-500 sm:col-span-2">Belum ada kelas.</div>@endforelse
        </div>
        <form method="post" action="{{ route('classes.store') }}" class="card self-start">@csrf
            <div class="card-h"><h3 class="card-t">Buat kelas baru</h3></div>
            <div class="card-b space-y-3">
                <div><label class="label">Nama kelas</label><input name="name" class="input" required placeholder="mis. Les Matematika IX Sore"></div>
                <div><label class="label">Mapel</label><select name="subject_id" class="input">@foreach ($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div>
                <div><label class="label">Jenis</label><select name="classroom_type" class="input"><option value="tutoring_group">Les kelompok</option><option value="tutoring_one_to_one">Les privat 1:1</option><option value="school_formal">Kelas sekolah</option></select></div>
                <div><label class="label">Sekolah (untuk kelas formal)</label><select name="school_id" class="input"><option value="">—</option>@foreach ($schools as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div>
                <button class="btn-primary w-full justify-center">Buat kelas</button>
            </div>
        </form>
    </div>
</x-layouts.app>
