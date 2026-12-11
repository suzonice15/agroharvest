<?php

namespace App\Services\Inode;

use App\Models\InodeScan;
use Illuminate\Support\Facades\DB;

/**
 * Resumable, chunked directory scanner.
 *
 * A scan is a list of folders in inode_scan_dirs. Every call to tick() reads the pending folders
 * for a few seconds, stores their direct counts, queues their sub folders and stops. Nothing is
 * kept in memory between calls, so huge trees never hit max_execution_time or memory_limit.
 * Ticks are driven by the browser (AJAX), by a queue job, or by `php artisan inode:scan` (cron).
 * Symbolic links are counted but never followed.
 */
class InodeScanner
{
    /** Start a scan of $scope ('' = whole project). Returns the scan or an error string. */
    public static function start(string $scope, string $trigger = 'manual', ?int $userId = null)
    {
        $abs = PathGuard::abs($scope);
        $clean = PathGuard::clean($scope);
        if ($abs === null || $clean === null || !is_dir($abs)) {
            return 'This folder is not inside the project or does not exist.';
        }
        if ($clean !== '' && PathGuard::excluded($clean)) {
            return 'This folder is excluded in Inode Manager settings.';
        }

        self::expireStale();
        if ($active = InodeScan::whereIn('status', ['queued', 'running'])->first()) {
            return 'Another scan (#' . $active->id . ') is still running. Wait for it or cancel it first.';
        }

        $scan = InodeScan::create([
            'scope' => $clean, 'mode' => $clean === '' ? 'full' : 'folder', 'status' => 'queued',
            'method' => ShellInfo::method(), 'trigger_by' => $trigger, 'user_id' => $userId,
            'dirs_found' => 1, 'started_at' => now(),
        ]);
        DB::table('inode_scan_dirs')->insert([
            'scan_id' => $scan->id, 'path' => $clean, 'parent' => '', 'depth' => 0,
        ]);

        return $scan;
    }

    /** A scan nobody has touched for 30 minutes was interrupted (server restart, closed cron...). */
    public static function expireStale(): void
    {
        InodeScan::whereIn('status', ['queued', 'running'])
            ->where(DB::raw('COALESCE(last_tick_at, started_at)'), '<', now()->subMinutes(30))
            ->update(['status' => 'failed', 'finished_at' => now(), 'message' => 'Interrupted: no progress for 30 minutes.']);
    }

    public static function cancel(InodeScan $scan): void
    {
        if ($scan->isActive()) {
            InodeScan::where('id', $scan->id)->update([
                'status' => 'cancelled', 'finished_at' => now(), 'lock_until' => null, 'message' => 'Cancelled by user.',
            ]);
        }
    }

    /**
     * Do up to $budget seconds of scanning. Returns false when another process holds the lock.
     */
    public static function tick(InodeScan $scan, float $budget = 4.0): bool
    {
        @set_time_limit((int) ceil($budget) + 30);
        $now = time();
        $got = InodeScan::where('id', $scan->id)->whereIn('status', ['queued', 'running'])
            ->where(function ($q) use ($now) {
                $q->whereNull('lock_until')->orWhere('lock_until', '<', $now);
            })->update(['lock_until' => $now + (int) ceil($budget) + 40, 'status' => 'running']);
        if (!$got) {
            return false;
        }

        $deadline = microtime(true) + $budget;
        $root = PathGuard::root();
        $finished = false;

        try {
            while (microtime(true) < $deadline) {
                $rows = DB::table('inode_scan_dirs')->where('scan_id', $scan->id)->where('done', 0)
                    ->orderBy('depth')->orderBy('id')->limit(20)->get(['id', 'path', 'depth']);
                if ($rows->isEmpty()) {
                    $finished = true;
                    break;
                }
                foreach ($rows as $row) {
                    self::scanDir($scan->id, $row, $root);
                    if (microtime(true) >= $deadline) {
                        break;
                    }
                }
                if (InodeScan::where('id', $scan->id)->value('status') === 'cancelled') {
                    return true;
                }
            }
        } catch (\Throwable $e) {
            InodeScan::where('id', $scan->id)->update([
                'status' => 'failed', 'finished_at' => now(), 'lock_until' => null, 'message' => mb_substr($e->getMessage(), 0, 500),
            ]);
            self::refreshTotals($scan->id);

            return true;
        }

        self::refreshTotals($scan->id);
        $data = ['lock_until' => null, 'last_tick_at' => now()];
        if ($finished) {
            $data += ['status' => 'completed', 'finished_at' => now(), 'message' => null];
        }
        InodeScan::where('id', $scan->id)->where('status', 'running')->update($data);
        InodeScan::where('id', $scan->id)->where('status', '!=', 'running')->update(['lock_until' => null]);
        if ($finished) {
            self::prune();
        }

        return true;
    }

    private static function scanDir(int $scanId, $row, string $root): void
    {
        $abs = $row->path === '' ? $root : $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $row->path);
        $files = $dirs = $links = $size = 0;
        $children = [];
        $error = 0;

        $h = @opendir($abs);
        if (!$h) {
            DB::table('inode_scan_dirs')->where('id', $row->id)->update(['done' => 1, 'error' => 1]);

            return;
        }
        while (($e = readdir($h)) !== false) {
            if ($e === '.' || $e === '..') {
                continue;
            }
            $st = @lstat($abs . DIRECTORY_SEPARATOR . $e);
            if (!$st) {
                continue;
            }
            $type = $st['mode'] & 0170000;
            if ($type === 0120000) {
                $links++;
            } elseif ($type === 0040000) {
                $dirs++;
                $childPath = $row->path === '' ? $e : $row->path . '/' . $e;
                if (strlen($childPath) > 500 || PathGuard::excluded($childPath)) {
                    $error += strlen($childPath) > 500 ? 1 : 0;
                    continue;
                }
                $children[] = ['scan_id' => $scanId, 'path' => $childPath, 'parent' => $row->path, 'depth' => $row->depth + 1];
                if (count($children) >= 500) {
                    DB::table('inode_scan_dirs')->insert($children);
                    $children = [];
                }
            } else {
                $files++;
                $size += $st['size'];
            }
        }
        closedir($h);

        if ($children) {
            DB::table('inode_scan_dirs')->insert($children);
        }
        DB::table('inode_scan_dirs')->where('id', $row->id)->update([
            'files' => $files, 'dirs' => $dirs, 'links' => $links, 'size' => $size, 'done' => 1, 'error' => $error,
        ]);
    }

    public static function refreshTotals(int $scanId): void
    {
        $t = DB::table('inode_scan_dirs')->where('scan_id', $scanId)->selectRaw(
            'COUNT(*) found, COALESCE(SUM(done),0) done, COALESCE(SUM(files),0) files, COALESCE(SUM(dirs),0) dirs,
             COALESCE(SUM(links),0) links, COALESCE(SUM(size),0) size, COALESCE(SUM(error),0) errors'
        )->first();
        InodeScan::where('id', $scanId)->update([
            'dirs_found' => $t->found, 'dirs_done' => $t->done, 'total_files' => $t->files, 'total_dirs' => $t->dirs,
            'total_links' => $t->links, 'total_size' => $t->size, 'errors' => $t->errors,
        ]);
    }

    /** Keep the folder details of the newest N finished scans; older scans keep only their totals. */
    public static function prune(): void
    {
        $keep = max(2, InodeSettings::int('keep_scans'));
        $ids = InodeScan::whereIn('status', ['completed', 'cancelled', 'failed'])->orderByDesc('id')->skip($keep)->limit(500)->pluck('id');
        if ($ids->isNotEmpty()) {
            DB::table('inode_scan_dirs')->whereIn('scan_id', $ids)->delete();
        }
    }

    public static function activeScan(): ?InodeScan
    {
        self::expireStale();

        return InodeScan::whereIn('status', ['queued', 'running'])->orderByDesc('id')->first();
    }

    public static function latest(string $mode = 'full'): ?InodeScan
    {
        return InodeScan::where('status', 'completed')->where('mode', $mode)->orderByDesc('id')->first();
    }

    /**
     * Recursive totals of every folder directly under $base in one scan, biggest inode count first.
     * @return array{rows:array,own:array,total:array}
     */
    public static function childTotals(int $scanId, string $base): array
    {
        $q = DB::table('inode_scan_dirs')->where('scan_id', $scanId);
        if ($base !== '') {
            $like = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $base) . '/%';
            $q->where(function ($w) use ($base, $like) {
                $w->where('path', $base)->orWhere('path', 'like', $like);
            });
        }
        $rows = [];
        $own = ['files' => 0, 'dirs' => 0, 'links' => 0, 'size' => 0];
        $total = ['files' => 0, 'dirs' => 0, 'links' => 0, 'size' => 0, 'folders' => 0];
        $skip = $base === '' ? 0 : strlen($base) + 1;

        foreach ($q->select('path', 'files', 'dirs', 'links', 'size')->cursor() as $r) {
            $total['files'] += $r->files;
            $total['dirs'] += $r->dirs;
            $total['links'] += $r->links;
            $total['size'] += $r->size;
            $total['folders']++;
            $rest = $r->path === $base ? '' : substr($r->path, $skip);
            if ($rest === '') {
                $own = ['files' => $r->files, 'dirs' => $r->dirs, 'links' => $r->links, 'size' => $r->size];
                continue;
            }
            $name = explode('/', $rest, 2)[0];
            if (!isset($rows[$name])) {
                $rows[$name] = ['name' => $name, 'path' => $base === '' ? $name : $base . '/' . $name, 'files' => 0, 'dirs' => 0, 'links' => 0, 'size' => 0, 'folders' => 0];
            }
            $rows[$name]['files'] += $r->files;
            $rows[$name]['dirs'] += $r->dirs;
            $rows[$name]['links'] += $r->links;
            $rows[$name]['size'] += $r->size;
            $rows[$name]['folders']++;
        }
        foreach ($rows as &$row) {
            $row['inodes'] = $row['files'] + $row['dirs'] + $row['links'] + 1;
        }
        unset($row);
        usort($rows, fn($a, $b) => $b['inodes'] <=> $a['inodes']);

        return ['rows' => $rows, 'own' => $own, 'total' => $total];
    }
}
