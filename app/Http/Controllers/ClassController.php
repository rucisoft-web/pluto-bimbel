<?php

namespace App\Http\Controllers;

use App\Models\AccountInvitation;
use App\Models\Classroom;
use App\Models\Grade;
use App\Models\School;
use App\Models\Subject;
use App\Models\TutoringInquiry;
use App\Models\TutoringOffer;
use App\Services\AccountService;
use App\Services\BillingService;
use App\Services\TutoringService;
use App\Support\DomainError;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClassController extends Controller
{
    public function __construct(private AccountService $accounts, private TutoringService $tutoring) {}

    public function index(Request $request)
    {
        $classes = Classroom::where('owner_teacher_id', $request->user()->id)->with('subject', 'offer', 'school')->withCount('activeMembers', 'assignments')->latest()->get();

        return view('classes.index', ['classes' => $classes, 'subjects' => Subject::orderBy('name')->get(), 'schools' => School::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $d = $request->validate(['name' => 'required|string|max:120', 'subject_id' => 'required|exists:subjects,id', 'classroom_type' => 'required|in:tutoring_group,tutoring_one_to_one,school_formal', 'school_id' => 'nullable|exists:schools,id']);
        $c = Classroom::create($d + ['owner_teacher_id' => $request->user()->id, 'status' => 'active', 'tenant_id' => $d['school_id'] ? School::find($d['school_id'])->tenant_id : null]);

        return redirect()->route('classes.show', $c)->with('ok', 'Kelas dibuat. Undang siswa dengan kode atau daftarkan langsung.');
    }

    public function show(Request $request, Classroom $classroom)
    {
        abort_unless($classroom->owner_teacher_id === $request->user()->id, 403);
        $classroom->load(['memberships' => fn ($q) => $q->with('student.studentProfile.grade', 'student.studentProfile.school')->orderByDesc('status')]);
        $assignments = $classroom->assignments()->withCount(['targets', 'attempts as done' => fn ($q) => $q->where('status', 'submitted')])->withAvg(['attempts as avg' => fn ($q) => $q->where('status', 'submitted')], 'score_pct')->latest()->get();
        $invites = AccountInvitation::where('classroom_id', $classroom->id)->where('kind', 'classroom')->whereNull('revoked_at')->where('expires_at', '>', now())->latest()->get();
        $pending = AccountInvitation::where('classroom_id', $classroom->id)->where('kind', 'student_activation')->whereNull('used_at')->with('target')->get();

        return view('classes.show', ['c' => $classroom, 'assignments' => $assignments, 'invites' => $invites, 'pending' => $pending, 'grades' => Grade::with('level')->orderBy('number')->get()]);
    }

    public function invite(Request $request, Classroom $classroom)
    {
        [, $token] = $this->accounts->classroomInvitation($classroom, $request->user(), (int) $request->input('max_uses', 30));

        return back()->with('ok', 'Kode undangan baru: <b class="tracking-wider">'.e($token).'</b> · tautan: <code>'.e(route('invitation', $token)).'</code> (simpan sekarang, kode hanya ditampilkan sekali)');
    }

    public function registerStudent(Request $request, Classroom $classroom)
    {
        $d = $request->validate(['name' => 'required|string|max:100', 'grade_id' => 'required|exists:grades,id', 'local_id' => 'nullable|string|max:40']);
        [$student, $token] = $this->accounts->registerStudentByTeacher($classroom, $request->user(), $d);

        return back()->with('ok', e($student->name).' didaftarkan. Berikan kode aktivasi <b class="tracking-wider">'.e($token).'</b> kepada siswa/wali: '.e(route('activate', $token)));
    }

    public function invitation(string $token)
    {
        $inv = AccountService::findInvitation($token, 'classroom');

        return view('classes.invitation', ['token' => $token, 'c' => $inv->classroom->load('teacher', 'subject')]);
    }

    public function acceptInvitation(Request $request, string $token)
    {
        $m = $this->accounts->acceptClassroomInvitation($token, $request->user());

        return redirect()->route('student.tasks')->with('ok', 'Kamu bergabung ke '.e($m->classroom->name).'.');
    }

    public function offers(Request $request)
    {
        $u = $request->user();
        $offers = TutoringOffer::where('teacher_id', $u->id)->with('subject', 'grades')->withCount(['inquiries as pending' => fn ($q) => $q->where('status', 'pending')])->latest()->get();
        $max = BillingService::entitlement($u, 'teacher', 'max_offers');

        return view('classes.offers', ['offers' => $offers, 'max' => $max, 'subjects' => Subject::orderBy('name')->get(), 'grades' => Grade::with('level')->orderBy('number')->get()->unique('number')]);
    }

    public function saveOffer(Request $request)
    {
        $d = $request->validate(['title' => 'required|string|max:150', 'mode' => 'required|in:one_to_one,group', 'subject_id' => 'required|exists:subjects,id',
            'grade_ids' => 'required|array|min:1', 'grade_ids.*' => 'exists:grades,id', 'description' => 'nullable|string|max:3000', 'capacity' => 'nullable|integer|min:1|max:200',
            'access_days' => 'required|integer|min:7|max:365', 'is_paid' => 'boolean', 'price_minor' => 'required_if:is_paid,1|nullable|integer|min:10000|max:10000000']);
        $offer = $this->tutoring->saveOffer($request->user(), $d);

        return back()->with('ok', 'Penawaran "'.e($offer->title).'" disimpan sebagai draf. Terbitkan agar tampil di pencarian.');
    }

    public function publishOffer(Request $request, TutoringOffer $offer)
    {
        $this->tutoring->publish($offer, $request->user());

        return back()->with('ok', 'Penawaran diterbitkan.');
    }

    public function requests(Request $request)
    {
        $list = TutoringInquiry::whereHas('offer', fn ($q) => $q->where('teacher_id', $request->user()->id))->with('offer', 'student.studentProfile.grade', 'student.studentProfile.school')
            ->orderByRaw("status = 'pending' desc")->latest()->paginate(25);

        return view('classes.requests', compact('list'));
    }

    public function decide(Request $request, TutoringInquiry $inquiry, string $decision)
    {
        if ($decision === 'terima') {
            $this->tutoring->accept($inquiry, $request->user());
            $msg = $inquiry->offer->is_paid ? 'Diterima. Siswa mendapat akses setelah pembayaran.' : 'Diterima. Siswa sudah masuk kelas les.';
        } else {
            $this->tutoring->decline($inquiry, $request->user());
            $msg = 'Permintaan ditolak.';
        }

        return back()->with('ok', $msg);
    }
}
