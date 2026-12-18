<a href="{{ route('library.show', $b) }}" class="group rounded-xl border border-slate-200 bg-white hover:border-brand-500 hover:shadow-md transition flex overflow-hidden">
    <div class="w-20 shrink-0 p-2 flex flex-col justify-between text-white text-[10px] leading-tight" style="background: linear-gradient(160deg, {{ $b->cover_color ?? '#1a8bd8' }}, #0a3f7a)">
        <span class="font-semibold uppercase tracking-wide opacity-90">{{ $b->subject?->short ?? $b->subject?->name ?? 'Umum' }}</span>
        <span class="text-lg font-bold">{{ $b->grade?->code ?? '' }}</span>
    </div>
    <div class="p-3 min-w-0 flex-1">
        <div class="text-sm font-semibold text-slate-800 line-clamp-2 group-hover:text-brand-700">{{ $b->title }}</div>
        <div class="text-xs text-slate-500 truncate">{{ $b->author ?: $b->publisher }}</div>
        <div class="flex flex-wrap gap-1 mt-2">
            <span class="b-gray">{{ $b->typeLabel() }}</span>
            @if ($b->file_path)<span class="b-blue">PDF · {{ $b->sizeLabel() }}</span>@else<span class="b-yellow">Tautan resmi</span>@endif
            @if ($b->status !== 'published')<span class="b-red">{{ $b->status === 'draft' ? 'Draf' : 'Arsip' }}</span>@endif
        </div>
    </div>
</a>
