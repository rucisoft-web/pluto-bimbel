<?php

namespace App\Http\Controllers;

use App\Models\AuditEvent;
use App\Models\Classroom;
use App\Models\FeatureFlag;
use App\Models\User;
use App\Services\CoverageReport;
use App\Support\Audit;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function coverage(Request $request)
    {
        $rows = CoverageReport::rows(! $request->boolean('semua'));

        return view('admin.coverage', ['rows' => $rows, 'sum' => CoverageReport::summary($rows), 'topics' => $request->boolean('topik') ? CoverageReport::byTopic() : null]);
    }

    public function users(Request $request)
    {
        $f = $request->only(['q', 'role']);
        $users = User::with('userRoles.role')
            ->when($f['q'] ?? null, fn ($q, $x) => $q->where(fn ($w) => $w->where('name', 'like', "%$x%")->orWhere('email', 'like', "%$x%")->orWhere('username', 'like', "%$x%")))
            ->when($f['role'] ?? null, fn ($q, $x) => $q->whereHas('userRoles.role', fn ($r) => $r->where('code', $x)))
            ->latest()->paginate(30)->withQueryString();

        return view('admin.users', compact('users', 'f'));
    }

    public function audit(Request $request)
    {
        $events = AuditEvent::with('actor')->when($request->query('aksi'), fn ($q, $x) => $q->where('action', 'like', $x.'%'))->latest('created_at')->paginate(40)->withQueryString();

        return view('admin.audit', compact('events'));
    }

    public function flags()
    {
        return view('admin.flags', ['flags' => FeatureFlag::orderBy('key')->get()]);
    }

    public function toggleFlag(Request $request, FeatureFlag $flag)
    {
        abort_if($flag->key === 'payments_live', 422, 'Pembayaran produksi hanya dapat diaktifkan lewat konfigurasi server setelah penyedia dipilih.');
        $flag->update(['enabled' => ! $flag->enabled]);
        Audit::log('flag.toggled', $flag, ['enabled' => $flag->enabled], $request->user());

        return back()->with('ok', 'Pengaturan '.$flag->key.' '.($flag->enabled ? 'diaktifkan' : 'dimatikan').'.');
    }

    public function schoolClasses(Request $request)
    {
        $classes = Classroom::whereIn('tenant_id', $request->user()->tenantIdsFor('school_admin'))->with('teacher', 'subject', 'students.studentProfile.grade')->withCount('activeMembers', 'assignments')->get();

        return view('admin.school', compact('classes'));
    }
}
