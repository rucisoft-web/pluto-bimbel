<?php

namespace App\Http\Controllers;

use App\Models\ImportBatch;
use App\Models\Question;
use App\Services\ImportService;
use Illuminate\Http\Request;

class ImportController extends Controller
{
    public function __construct(private ImportService $imports) {}

    public function index()
    {
        return view('import.index', ['batches' => ImportBatch::with('user')->latest()->paginate(15), 'columns' => ImportService::columns(), 'required' => ImportService::REQUIRED]);
    }

    public function upload(Request $request)
    {
        $request->validate(['file' => 'required|file|max:'.intdiv(config('bimbel.import_max_bytes'), 1024)]);
        $f = $request->file('file');
        $b = $this->imports->preview($f->getRealPath(), $f->getClientOriginalName(), $request->user());

        return redirect()->route('import.show', $b)->with('ok', 'Pratinjau selesai. Periksa hasil validasi sebelum konfirmasi.');
    }

    public function show(ImportBatch $batch)
    {
        return view('import.show', ['b' => $batch, 'rows' => $batch->rows()->orderBy('row_no')->paginate(50)]);
    }

    public function confirm(Request $request, ImportBatch $batch)
    {
        $this->imports->confirm($batch, $request->user());

        return back()->with('ok', 'Batch dikonfirmasi; soal valid masuk antrean telaah.');
    }

    public function rollback(Request $request, ImportBatch $batch)
    {
        $s = $this->imports->rollback($batch, $request->user());

        return back()->with('ok', 'Rollback selesai: '.collect($s)->map(fn ($v, $k) => "$k $v")->join(', '));
    }

    /** Ekspor bank soal (CSV, dapat diimpor ulang). */
    public function export(Request $request)
    {
        $q = Question::with('currentVersion.options', 'currentVersion.answerKey', 'currentVersion.explanation', 'currentVersion.provenance', 'level', 'grade', 'subject', 'curriculum', 'topic', 'tags')
            ->when($request->query('grade_id'), fn ($q, $x) => $q->where('grade_id', $x))->when($request->query('subject_id'), fn ($q, $x) => $q->where('subject_id', $x))
            ->when($request->query('status'), fn ($q, $x) => $q->where('status', $x))->orderBy('grade_id')->orderBy('topic_id')->orderBy('external_id');

        return response()->streamDownload(function () use ($q) {
            $out = fopen('php://output', 'w');
            $this->imports->exportCsv($q->lazy(200), $out);
            fclose($out);
        }, 'bank-soal-pluto-'.now()->format('Ymd').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
