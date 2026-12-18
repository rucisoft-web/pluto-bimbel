<x-layouts.app title="Notifikasi">
    <div class="card divide-y divide-slate-100">
        @forelse ($items as $n)
            <div class="px-5 py-3 flex gap-3 {{ $n->read_at ? '' : 'bg-brand-50/50' }}">
                <x-icon name="bell" class="w-5 h-5 text-brand-600 mt-0.5"/>
                <div class="flex-1"><div class="font-medium text-sm">{{ $n->title }}</div><div class="text-sm text-slate-600">{{ $n->body }}</div>
                    <div class="text-[11px] text-slate-400 mt-1">{{ $n->created_at->diffForHumans() }}</div></div>
                @if ($n->url)<a href="{{ $n->url }}" class="btn-light btn-sm self-center">Buka</a>@endif
            </div>
        @empty <div class="card-b text-sm text-slate-500">Belum ada notifikasi.</div>
        @endforelse
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
</x-layouts.app>
