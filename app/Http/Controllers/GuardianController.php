<?php

namespace App\Http\Controllers;

use App\Models\GuardianLink;
use App\Models\User;
use App\Services\AccountService;
use App\Services\DashboardStats;
use App\Models\Attempt;
use Illuminate\Http\Request;

class GuardianController extends Controller
{
    public function __construct(private AccountService $accounts) {}

    public function studentSide(Request $request)
    {
        $u = $request->user();
        $code = null;
        if ($request->query('kode')) {
            [, $code] = $this->accounts->guardianCode($u);
        }
        $links = GuardianLink::where('student_user_id', $u->id)->with('guardian')->latest()->get();

        return view('guardian.student', compact('links', 'code'));
    }

    public function decide(Request $request, GuardianLink $link, string $decision)
    {
        $decision === 'setujui' ? $this->accounts->approveGuardianLink($link, $request->user()) : $this->accounts->revokeGuardianLink($link, $request->user());

        return back()->with('ok', $decision === 'setujui' ? 'Wali terhubung.' : 'Akses wali dicabut.');
    }

    public function linkForm(Request $request)
    {
        $links = GuardianLink::where('guardian_user_id', $request->user()->id)->with('student.studentProfile.grade')->latest()->get();

        return view('guardian.link', compact('links'));
    }

    public function link(Request $request)
    {
        $d = $request->validate(['code' => 'required|string|max:20', 'relationship' => 'required|in:orang_tua,wali']);
        $this->accounts->requestGuardianLink($request->user(), $d['code'], $d['relationship']);

        return back()->with('ok', 'Permintaan terkirim. Minta anak menyetujui di menu "Wali saya".');
    }

    public function child(Request $request, User $child)
    {
        abort_unless(AccountService::guardianCanSee($request->user(), $child->id), 403);
        $data = DashboardStats::guardianChild($child);
        $attempts = Attempt::where('user_id', $child->id)->where('status', 'submitted')->with('assignment')->latest('submitted_at')->limit(15)->get();

        return view('guardian.child', compact('child', 'data', 'attempts'));
    }
}
