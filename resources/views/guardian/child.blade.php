<x-layouts.app :title="'Laporan '.$child->name" :subtitle="$child->studentProfile?->grade?->name.' · '.($child->studentProfile?->school?->name ?? '')">
    <div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-4">@foreach ($data['kpis'] as $k)<x-kpi :k="$k"/>@endforeach</div>
    <div class="grid lg:grid-cols-3 gap-4 mb-4">
        <x-chart :spec="$data['charts']['trend']" title="Perkembangan nilai" class="lg:col-span-2"/>
        <x-chart :spec="$data['charts']['radar']" title="Penguasaan per mapel"/>
        <x-chart :spec="$data['charts']['study']" title="Waktu belajar di rumah" sub="Rencana vs terlaksana" class="lg:col-span-2"/>
        <x-chart :spec="$data['charts']['status']" title="Status tugas"/>
    </div>
    <div class="card overflow-x-auto"><div class="card-h"><h3 class="card-t">Hasil terbaru</h3></div><table class="tbl"><tbody>
        @foreach ($attempts as $at)<tr><td>{{ $at->assignment->title }}</td><td class="text-xs">{{ $at->submitted_at->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}</td><td class="font-semibold">{{ app(\App\Services\AssessmentService::class)->resultsReleased($at) ? round($at->effectiveScore()) : 'menunggu rilis' }}</td><td><a class="btn-light btn-sm" href="{{ route('player.result', $at) }}">Rincian</a></td></tr>@endforeach
    </tbody></table></div>
</x-layouts.app>
