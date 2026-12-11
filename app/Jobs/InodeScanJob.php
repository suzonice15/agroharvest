<?php

namespace App\Jobs;

use App\Models\InodeScan;
use App\Services\Inode\InodeScanner;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/** Continues a scan on a queue worker; re-queues itself until the scan is finished. */
class InodeScanJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 120;
    public $tries = 1;

    public function __construct(public int $scanId)
    {
    }

    public function handle()
    {
        $scan = InodeScan::find($this->scanId);
        if (!$scan || !$scan->isActive()) {
            return;
        }
        InodeScanner::tick($scan, 25.0);
        if (InodeScan::where('id', $this->scanId)->whereIn('status', ['queued', 'running'])->exists()) {
            self::dispatch($this->scanId)->delay(now()->addSeconds(2));
        }
    }
}
