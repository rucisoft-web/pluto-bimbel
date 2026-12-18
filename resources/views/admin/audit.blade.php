<x-layouts.app title="Log audit" subtitle="Jejak tindakan penting: telaah, pembayaran, pencairan, hak akses">
    <div class="card overflow-x-auto"><table class="tbl"><thead><tr><th>Waktu</th><th>Pelaku</th><th>Aksi</th><th>Entitas</th><th>Detail</th></tr></thead><tbody>
        @foreach ($events as $e)<tr><td class="text-xs whitespace-nowrap">{{ $e->created_at->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i') }}</td><td class="text-sm">{{ $e->actor?->name ?? 'Sistem' }}</td>
            <td><a href="?aksi={{ explode('.', $e->action)[0] }}" class="b-gray">{{ $e->action }}</a></td><td class="text-xs">{{ class_basename($e->entity_type) }}</td><td class="text-xs text-slate-500 max-w-sm truncate">{{ $e->meta ? json_encode($e->meta, JSON_UNESCAPED_UNICODE) : '' }}</td></tr>@endforeach
    </tbody></table></div>
    <div class="mt-4">{{ $events->links() }}</div>
</x-layouts.app>
