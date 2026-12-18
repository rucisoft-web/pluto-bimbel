<?php

namespace App\Http\Controllers;

use App\Models\Curriculum;
use App\Models\Grade;
use App\Models\ReferenceBook;
use App\Models\Subject;
use App\Services\LibraryService;
use Illuminate\Http\Request;

class LibraryController extends Controller
{
    public function __construct(private LibraryService $library) {}

    public function index(Request $request)
    {
        $u = $request->user();
        $f = $request->only(['q', 'grade_id', 'subject_id', 'book_type']);
        $q = ReferenceBook::with('grade.level', 'subject', 'uploader')
            ->when(! $u->hasRole('platform_admin', 'editor'), fn ($q) => $q->where(fn ($w) => $w->where('status', 'published')->orWhere('uploaded_by', $u->id)))
            ->when($f['q'] ?? null, fn ($q, $x) => $q->where(fn ($w) => $w->where('title', 'like', "%$x%")->orWhere('author', 'like', "%$x%")->orWhere('description', 'like', "%$x%")))
            ->when($f['grade_id'] ?? null, fn ($q, $x) => $q->where('grade_id', $x))
            ->when($f['subject_id'] ?? null, fn ($q, $x) => $q->where('subject_id', $x))
            ->when($f['book_type'] ?? null, fn ($q, $x) => $q->where('book_type', $x));
        // Siswa: utamakan buku kelasnya.
        $myGrade = $u->studentProfile?->grade_id;
        if ($myGrade && empty($f['grade_id'])) {
            $q->orderByRaw('grade_id = ? desc', [$myGrade]);
        }
        $books = $q->orderByDesc('created_at')->paginate(12)->withQueryString();

        return view('library.index', [
            'books' => $books, 'f' => $f, 'canManage' => LibraryService::canManage($u),
            'grades' => Grade::with('level')->whereIn('id', ReferenceBook::published()->select('grade_id'))->orderBy('number')->get(),
            'subjects' => Subject::whereIn('id', ReferenceBook::published()->select('subject_id'))->orderBy('name')->get(),
            'stats' => ['books' => ReferenceBook::published()->count(), 'pdf' => ReferenceBook::published()->whereNotNull('file_path')->count(), 'downloads' => (int) ReferenceBook::sum('download_count')],
        ]);
    }

    public function show(Request $request, ReferenceBook $book)
    {
        $u = $request->user();
        abort_unless($book->status === 'published' || LibraryService::canEdit($u, $book), 404);

        return view('library.show', ['b' => $book->load('grade.level', 'subject', 'curriculum', 'uploader'), 'canDownload' => LibraryService::canDownload($u, $book),
            'canEdit' => LibraryService::canEdit($u, $book),
            'related' => ReferenceBook::published()->where('id', '!=', $book->id)->where(fn ($q) => $q->where('grade_id', $book->grade_id)->orWhere('subject_id', $book->subject_id))->limit(4)->get()]);
    }

    public function create(Request $request)
    {
        abort_unless(LibraryService::canManage($request->user()), 403);

        return view('library.form', $this->formData(new ReferenceBook(['access' => 'members', 'status' => 'published', 'book_type' => 'siswa', 'cover_color' => '#2f6fde'])));
    }

    public function store(Request $request)
    {
        abort_unless(LibraryService::canManage($request->user()), 403);
        $b = $this->library->store($this->validated($request, true), $request->file('pdf'), $request->user());

        return redirect()->route('library.show', $b)->with('ok', 'Buku ditambahkan ke perpustakaan.');
    }

    public function edit(Request $request, ReferenceBook $book)
    {
        abort_unless(LibraryService::canEdit($request->user(), $book), 403);

        return view('library.form', $this->formData($book));
    }

    public function update(Request $request, ReferenceBook $book)
    {
        abort_unless(LibraryService::canEdit($request->user(), $book), 403);
        $this->library->store($this->validated($request, false), $request->file('pdf'), $request->user(), $book);

        return redirect()->route('library.show', $book)->with('ok', 'Perubahan disimpan.');
    }

    public function destroy(Request $request, ReferenceBook $book)
    {
        abort_unless(LibraryService::canEdit($request->user(), $book), 403);
        $this->library->delete($book, $request->user());

        return redirect()->route('library.index')->with('ok', 'Buku diarsipkan.');
    }

    public function download(Request $request, ReferenceBook $book)
    {
        return $this->library->download($book, $request->user(), $request->ip());
    }

    public function read(Request $request, ReferenceBook $book)
    {
        return $this->library->download($book, $request->user(), $request->ip(), true);
    }

    private function formData(ReferenceBook $b): array
    {
        return ['b' => $b, 'grades' => Grade::with('level')->orderBy('level_id')->orderBy('number')->get(), 'subjects' => Subject::orderBy('name')->get(),
            'curricula' => Curriculum::orderBy('name')->get(), 'maxMb' => round(config('bimbel.library_max_bytes') / 1048576),
            'canPublic' => auth()->user()->hasRole('platform_admin', 'editor')];
    }

    private function validated(Request $request, bool $creating): array
    {
        $maxKb = (int) (config('bimbel.library_max_bytes') / 1024);
        $d = $request->validate([
            'title' => 'required|string|max:200', 'author' => 'nullable|string|max:200', 'publisher' => 'nullable|string|max:150',
            'year' => 'nullable|integer|min:1950|max:2100', 'isbn' => 'nullable|string|max:30', 'edition' => 'nullable|string|max:60',
            'grade_id' => 'nullable|exists:grades,id', 'subject_id' => 'nullable|exists:subjects,id', 'curriculum_id' => 'nullable|exists:curricula,id',
            'book_type' => 'required|in:'.implode(',', array_keys(ReferenceBook::TYPES)), 'description' => 'nullable|string|max:3000',
            'license_code' => 'nullable|string|max:60', 'rights_note' => 'nullable|string|max:500', 'official_url' => 'nullable|url:https|max:300',
            'access' => 'required|in:'.implode(',', array_keys(ReferenceBook::ACCESS)), 'status' => 'required|in:draft,published',
            'cover_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'pdf' => ($creating && ! $request->filled('official_url') ? 'required' : 'nullable').'|file|mimes:pdf|max:'.$maxKb,
            'rights_confirm' => 'accepted',
        ], ['rights_confirm.accepted' => 'Konfirmasi bahwa Anda berhak membagikan berkas ini.', 'pdf.max' => 'Ukuran PDF melebihi batas.', 'pdf.required' => 'Unggah berkas PDF atau isi tautan resmi.']);
        if (! empty($d['grade_id'])) {
            $d['level_id'] = Grade::find($d['grade_id'])->level_id;
        }

        return $d;
    }
}
