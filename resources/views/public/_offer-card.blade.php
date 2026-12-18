<a href="{{ route('offers.public', $o) }}" class="card card-b hover:border-brand-500 transition flex flex-col">
    <div class="flex items-center gap-3"><span class="w-10 h-10 rounded-full bg-brand-100 text-brand-700 grid place-items-center font-semibold">{{ $o->teacher->initials() }}</span>
        <div class="min-w-0"><div class="font-medium text-sm truncate">{{ $o->teacher->teacherProfile?->display_name ?? $o->teacher->name }}</div><div class="text-xs text-slate-500 truncate">{{ $o->teacher->teacherProfile?->headline }}</div></div></div>
    <h3 class="font-semibold mt-3">{{ $o->title }}</h3>
    <div class="flex flex-wrap gap-1 mt-2"><span class="b-blue">{{ $o->subject->name }}</span><span class="b-gray">{{ $o->gradeLabel() }}</span><span class="b-gray">{{ $o->mode === 'one_to_one' ? 'Privat 1:1' : 'Kelompok' }}</span></div>
    <div class="mt-auto pt-3 font-semibold">{{ $o->is_paid ? \App\Support\Money::idr($o->price_minor).' / '.$o->access_days.' hari' : 'Gratis' }}</div>
</a>
