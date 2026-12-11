<?php

namespace App\Console\Commands;

use App\Models\InodeAuditLog;
use App\Models\InodeScan;
use App\Services\Inode\InodeScanner;
use App\Services\Inode\InodeSettings;
use Illuminate\Console\Command;

/**
 * php artisan inode:scan --scheduled   (cron: runs only when the scheduled scan is due, finishes the whole scan)
 * php artisan inode:scan --resume      (continues a scan that the browser stopped driving)
 * php artisan inode:scan --folder=storage/logs
 */
class InodeScanCommand extends Command
{
    protected $signature = 'inode:scan {--scheduled} {--resume} {--folder=}';
    protected $description = 'Scan the project folders and count inodes (Inode Manager)';

    public function handle()
    {
        if ($this->option('resume')) {
            $scan = InodeScanner::activeScan();
            if (!$scan) {
                $this->info('No unfinished scan.');

                return 0;
            }

            return $this->drive($scan);
        }

        if ($this->option('scheduled')) {
            if (!InodeSettings::int('schedule_enabled')) {
                return 0;
            }
            if ($active = InodeScanner::activeScan()) {
                // Cron also finishes scans the browser left behind.
                return $this->drive($active);
            }
            if (!$this->due()) {
                return 0;
            }
        }

        $scan = InodeScanner::start((string) $this->option('folder'), $this->option('scheduled') ? 'scheduled' : 'manual', null);
        if (is_string($scan)) {
            $this->error($scan);

            return 1;
        }
        InodeAuditLog::record('scan_started', $scan->scope ?: '(whole project)', ['scan_id' => $scan->id, 'by' => $scan->trigger_by]);

        return $this->drive($scan);
    }

    private function drive(InodeScan $scan): int
    {
        @set_time_limit(0);
        $guard = 0;
        while ($scan->fresh()->isActive() && $guard++ < 5000) {
            if (!InodeScanner::tick($scan, 20.0)) {
                sleep(2); // another process is working on it
            }
        }
        $scan = $scan->fresh();
        $this->info("Scan #{$scan->id} {$scan->status}: {$scan->inodes} inodes, {$scan->total_files} files.");

        return 0;
    }

    private function due(): bool
    {
        $freq = InodeSettings::get('schedule_frequency');
        $last = InodeScan::where('mode', 'full')->where('trigger_by', 'scheduled')->orderByDesc('id')->first();
        $lastAt = $last ? $last->started_at : null;
        $now = now('Asia/Dhaka');

        if ($freq === 'hourly') {
            return !$lastAt || $lastAt->lt(now()->subMinutes(58));
        }
        [$h, $m] = array_map('intval', explode(':', (string) InodeSettings::get('schedule_time')) + [0, 0]);
        if ($now->lt($now->copy()->setTime($h, $m))) {
            return false; // today's time has not come yet
        }
        $gap = $freq === 'weekly' ? now()->subDays(7)->addHours(2) : now()->subHours(22);

        return !$lastAt || $lastAt->lt($gap);
    }
}
