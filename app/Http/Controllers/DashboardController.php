<?php

namespace App\Http\Controllers;

use App\Models\ReferenceBook;
use App\Models\ReferenceBookDownload;
use App\Models\User;
use App\Services\AccountService;
use App\Services\DashboardStats;
use App\Support\Chart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /** Judul grafik per peran: kunci => [judul, keterangan, lebar kolom (1–3)]. */
    private const META = [
        'platform_admin' => [
            'regs' => ['Pendaftaran baru per minggu', 'Siswa, guru, dan wali — 12 minggu terakhir', 2],
            'plans' => ['Membership aktif per paket', 'Langganan yang masih berlaku', 1],
            'revenue' => ['Pendapatan per bulan', 'Membership dan les privat, dikurangi refund', 2],
            'activity' => ['Aktivitas belajar', 'Pengerjaan dimulai per minggu', 1],
            'bank' => ['Bank soal per mata pelajaran', 'Approved, ditelaah, dan draf', 2],
            'library' => ['Unduhan perpustakaan', 'Buku referensi diunduh per minggu', 1],
        ],
        'teacher' => [
            'scores' => ['Rata-rata nilai siswa', 'Per minggu, semua kelas dan les', 2],
            'grades' => ['Siswa per tingkat kelas', 'Siswa aktif di kelas/les Anda', 1],
            'completion' => ['Ketuntasan penugasan', 'Mengumpulkan vs belum', 1],
            'weak' => ['Topik paling lemah', 'Persentase jawaban benar per topik', 2],
            'earnings' => ['Pendapatan per bulan', 'Bagi hasil les dan komisi ajakan', 2],
            'balance' => ['Posisi saldo', 'Pending, tersedia, diproses, dibayar', 1],
            'schools' => ['Asal sekolah siswa', 'Sebaran sekolah', 1],
        ],
        'student' => [
            'trend' => ['Perkembangan nilai', '10 latihan/tugas terakhir', 2],
            'status' => ['Status tugas', 'Semua penugasan', 1],
            'radar' => ['Peta penguasaan', 'Per mapel, atau per bab bila baru satu mapel', 1],
            'weekly' => ['Jawaban per minggu', 'Benar dan salah, 8 minggu', 2],
            'topics' => ['Topik yang perlu diulang', 'Penguasaan terendah; garis = ambang 70%', 3],
        ],
        'guardian' => [
            'trend' => ['Perkembangan nilai', '10 latihan/tugas terakhir', 2],
            'status' => ['Status tugas', 'Semua penugasan', 1],
            'study' => ['Waktu belajar di rumah', 'Rencana vs terlaksana (menit)', 2],
            'radar' => ['Peta penguasaan', 'Per mapel, atau per bab bila baru satu mapel', 1],
            'topics' => ['Topik yang perlu diulang', 'Penguasaan terendah', 3],
        ],
        'editor' => [
            'created' => ['Butir dibuat per minggu', 'Menurut asal butir', 2],
            'status' => ['Status bank soal', 'Seluruh butir', 1],
            'types' => ['Tipe soal', 'Pilihan ganda dan benar–salah', 1],
            'imports' => ['Batch impor terakhir', 'Baris valid, galat, dan dilewati', 2],
            'origin' => ['Asal butir', 'Kurasi, generator, impor, guru', 1],
            'library' => ['Unduhan perpustakaan', 'Per minggu', 2],
        ],
        'reviewer' => [
            'decisions' => ['Keputusan telaah per minggu', 'Disetujui dan ditolak', 2],
            'age' => ['Umur antrean', 'Lama butir menunggu', 1],
            'bloom' => ['Sebaran taksonomi Bloom', 'C1 Mengingat sampai C6 Mencipta', 2],
            'rights' => ['Hak sumber', 'Status telaah hak cipta', 1],
            'coverage' => ['Cakupan mapel × kelas prioritas', 'Target 30 butir approved per kombinasi', 3],
        ],
        'finance' => [
            'gmv' => ['Transaksi per bulan', 'Membership, les, dan refund', 2],
            'ledger' => ['Kewajiban saldo guru', 'Posisi buku besar', 1],
            'split' => ['Pembagian pendapatan', 'Platform vs guru', 2],
            'earnType' => ['Jenis pendapatan guru', 'Komisi vs bagi hasil', 1],
            'webhooks' => ['Webhook pembayaran', 'Hasil pemrosesan', 3],
        ],
        'school_admin' => [
            'classes' => ['Rata-rata nilai per kelas', 'Asesmen sekolah', 2],
            'completion' => ['Ketuntasan', 'Siswa mengumpulkan', 1],
            'dist' => ['Sebaran nilai', 'Jumlah siswa per rentang', 2],
            'library' => ['Unduhan perpustakaan', 'Per minggu', 1],
        ],
    ];

    public function index(Request $request)
    {
        $u = $request->user();
        $role = session('role');
        $data = match ($role) {
            'platform_admin' => DashboardStats::platformAdmin(),
            'teacher' => DashboardStats::teacher($u),
            'editor' => DashboardStats::editor($u),
            'reviewer' => DashboardStats::reviewer($u),
            'finance' => DashboardStats::finance(),
            'school_admin' => DashboardStats::schoolAdmin($u),
            'guardian' => $this->guardian($request, $u),
            default => DashboardStats::student($u),
        };
        if (in_array($role, ['platform_admin', 'editor', 'school_admin'])) {
            $data['charts']['library'] = $this->libraryChart();
        }
        $meta = self::META[$role === 'student' || ! isset(self::META[$role]) ? 'student' : $role];
        $data['books'] = ReferenceBook::published()->latest()->limit(4)->get();

        return view('dashboard.index', compact('data', 'meta', 'role'));
    }

    private function guardian(Request $request, User $u): array
    {
        $children = AccountService::activeChildren($u);
        $child = $children->firstWhere('id', $request->query('anak')) ?? $children->first();
        if (! $child) {
            return ['kpis' => [], 'charts' => [], 'children' => $children, 'child' => null];
        }

        return DashboardStats::guardianChild($child) + ['children' => $children, 'child' => $child];
    }

    private function libraryChart(): array
    {
        $start = now()->startOfWeek()->subWeeks(11);
        $rows = ReferenceBookDownload::where('created_at', '>=', $start)->get(['created_at']);
        $labels = [];
        $vals = array_fill(0, 12, 0);
        for ($i = 0; $i < 12; $i++) {
            $labels[] = $start->copy()->addWeeks($i)->translatedFormat('d M');
        }
        foreach ($rows as $r) {
            $i = (int) floor($start->diffInDays($r->created_at) / 7);
            if ($i >= 0 && $i < 12) {
                $vals[$i]++;
            }
        }

        return Chart::line($labels, [Chart::ds('Unduhan', $vals, Chart::C['teal'], ['fill' => true])]);
    }

    public function switchRole(Request $request)
    {
        $role = $request->validate(['role' => 'required|string'])['role'];
        abort_unless($request->user()->hasRole($role), 403);
        session(['role' => $role]);

        return redirect()->route('dashboard');
    }

    public function notifications(Request $request)
    {
        $items = $request->user()->inbox()->paginate(20);
        $request->user()->inbox()->whereNull('read_at')->update(['read_at' => now()]);

        return view('dashboard.notifications', compact('items'));
    }
}
