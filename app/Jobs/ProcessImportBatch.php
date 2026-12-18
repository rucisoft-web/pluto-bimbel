<?php

namespace App\Jobs;

use App\Models\ImportBatch;
use App\Services\ImportService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessImportBatch implements ShouldQueue
{
    use Queueable;

    public int $timeout = 3600;

    public function __construct(public string $batchId) {}

    public function handle(ImportService $imports): void
    {
        $batch = ImportBatch::find($this->batchId);
        if ($batch && in_array($batch->status, ['queued', 'processing'])) {
            $imports->process($batch);
        }
    }
}
