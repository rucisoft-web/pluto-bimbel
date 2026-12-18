<x-layouts.app title="Impor soal (CSV)" subtitle="Dua tahap: pratinjau validasi, lalu konfirmasi. Soal hasil impor masuk antrean telaah.">
    <x-slot:header><a href="{{ route('import.export') }}" class="btn-light"><x-icon name="download" class="w-4 h-4"/> Ekspor bank (CSV)</a></x-slot:header>
    <div class="grid lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 card overflow-x-auto"><div class="card-h"><h3 class="card-t">Riwayat batch</h3></div><table class="tbl"><thead><tr><th>Berkas</th><th>Oleh</th><th>Hasil pratinjau</th><th>Status</th><th></th></tr></thead><tbody>
            @forelse ($batches as $b)@php $c = $b->counts ?? []; @endphp<tr><td class="text-sm">{{ $b->filename }}<div class="text-xs text-slate-400">{{ $b->created_at->translatedFormat('d M Y H:i') }}</div></td><td class="text-xs">{{ $b->user?->name }}</td>
                <td class="text-xs"><span class="b-green">{{ ($c['create'] ?? 0) + ($c['update'] ?? 0) }} valid</span> <span class="b-red">{{ $c['error'] ?? 0 }} galat</span></td>
                <td><span class="b-gray">{{ ['previewed' => 'Pratinjau', 'completed' => 'Selesai', 'rolled_back' => 'Di-rollback', 'failed' => 'Gagal', 'processing' => 'Diproses'][$b->status] ?? $b->status }}</span></td>
                <td><a href="{{ route('import.show', $b) }}" class="btn-light btn-sm">Buka</a></td></tr>
            @empty<tr><td colspan="5" class="text-slate-500">Belum ada impor.</td></tr>@endforelse</tbody></table><div class="p-3">{{ $batches->links() }}</div></div>
        <div class="space-y-4">
            <form method="post" enctype="multipart/form-data" action="{{ route('import.upload') }}" class="card">@csrf<div class="card-h"><h3 class="card-t">Unggah CSV</h3></div>
                <div class="card-b space-y-3"><input type="file" name="file" accept=".csv,text/csv" class="text-sm" required><p class="text-xs text-slate-500">UTF-8, pemisah koma, maks. {{ intdiv(config('bimbel.import_max_bytes'), 1048576) }} MB. Level soal diisi di kolom <code>bloom_level</code> (C1–C6).</p><button class="btn-primary w-full justify-center">Pratinjau</button></div></form>
            <div class="card card-b text-sm space-y-2"><div class="font-semibold">Templat</div>
                <a class="text-brand-700 block" href="{{ route('template', 'templat-soal.csv') }}">templat-soal.csv (kosong)</a>
                <a class="text-brand-700 block" href="{{ route('template', 'contoh-soal.csv') }}">contoh-soal.csv (2 contoh terisi)</a>
                <div class="text-xs text-slate-500">Kolom wajib: {{ implode(', ', $required) }}</div></div>
        </div>
    </div>
</x-layouts.app>
