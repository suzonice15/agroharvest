<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\InodeScanJob;
use App\Models\InodeAuditLog;
use App\Models\InodeScan;
use App\Services\Inode\CleanupAdvisor;
use App\Services\Inode\FileBrowser;
use App\Services\Inode\InodeScanner;
use App\Services\Inode\InodeSettings;
use App\Services\Inode\PathGuard;
use App\Services\Inode\ShellInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Inode Manager: dashboard, folder analysis, file explorer, large folders, cleanup, history, settings.
 * Everything is limited to the project folder (PathGuard); nothing outside it can be read or deleted.
 */
class InodeManagerController extends Controller
{
    /** Folders worth a closer look on a Laravel project. None of them is assumed safe to delete. */
    private const LARAVEL_DIRS = [
        'vendor' => 'Composer packages. Needed to run the site; rebuilt only with composer install.',
        'storage/framework/cache' => 'File cache. Expired entries can go, but active entries are used by the site.',
        'storage/framework/sessions' => 'Login sessions. Deleting active ones logs users out.',
        'storage/framework/views' => 'Compiled Blade views, rebuilt automatically.',
        'storage/logs' => 'Application logs. Read them before removing; old ones can be cleared.',
        'bootstrap/cache' => 'Framework cache files (config/routes/packages). Do not delete by hand.',
        'public/uploads' => 'User uploads. Never delete automatically.',
        'public/uploads' => 'Images uploaded from the admin panel. Never delete automatically.',
        'storage/app' => 'Application files and user documents. Review before changing.',
    ];

    private function ctx(): array
    {
        return [
            'active' => InodeScanner::activeScan(),
            'canScan' => (bool) auth()->user()?->allows('inode', 'edit'),
            'shell' => ShellInfo::capabilities(),
        ];
    }

    // ---------------------------------------------------------------- pages

    public function dashboard()
    {
        $scan = InodeScanner::latest('full');
        $quota = InodeSettings::int('quota_limit');
        $fs = ShellInfo::filesystemInodes();

        $top = [];
        $trend = InodeScan::where('mode', 'full')->where('status', 'completed')->orderByDesc('id')->limit(15)->get()->reverse()->values();
        if ($scan && DB::table('inode_scan_dirs')->where('scan_id', $scan->id)->exists()) {
            $top = array_slice(InodeScanner::childTotals($scan->id, '')['rows'], 0, 8);
        }

        return view('admin.inode.dashboard', $this->ctx() + compact('scan', 'quota', 'fs', 'top', 'trend') + [
            'warn' => InodeSettings::int('warn_percent'),
        ]);
    }

    public function analysis(Request $request)
    {
        [$scan, $base] = $this->scanAndBase($request);
        $data = null;
        $rows = collect();
        if ($scan) {
            $data = InodeScanner::childTotals($scan->id, $base);
            $rows = collect($data['rows']);
        }
        $page = max(1, (int) $request->query('page', 1));
        $per = 25;
        $paged = new \Illuminate\Pagination\LengthAwarePaginator(
            $rows->slice(($page - 1) * $per, $per)->values(), $rows->count(), $per, $page,
            ['path' => url('admin/inode/analysis'), 'query' => $request->only('scan', 'path')]
        );
        $scans = InodeScan::where('status', 'completed')->whereExists(fn($q) => $q->select(DB::raw(1))->from('inode_scan_dirs')->whereColumn('inode_scan_dirs.scan_id', 'inode_scans.id'))
            ->orderByDesc('id')->limit(30)->get();

        return view('admin.inode.analysis', $this->ctx() + compact('scan', 'base', 'data', 'paged', 'scans') + [
            'quota' => InodeSettings::int('quota_limit'),
            'crumbs' => $this->crumbs($base),
        ]);
    }

    /** AJAX: sub folders of one folder (expandable rows). */
    public function analysisChildren(Request $request)
    {
        [$scan, $base] = $this->scanAndBase($request);
        if (!$scan) {
            return response()->json(['html' => '<div class="text-muted p-2">No scan data.</div>']);
        }
        $data = InodeScanner::childTotals($scan->id, $base);
        $rows = array_slice($data['rows'], 0, 100);
        $parent = max(1, $data['total']['files'] + $data['total']['dirs'] + $data['total']['links'] + 1);

        return response()->json(['html' => view('admin.inode._children', [
            'rows' => $rows, 'more' => max(0, count($data['rows']) - 100), 'own' => $data['own'], 'parent' => $parent, 'scan' => $scan,
        ])->render()]);
    }

    public function explorer(Request $request)
    {
        $rel = PathGuard::clean($request->query('path', ''));
        $abs = $rel === null ? null : PathGuard::abs($rel);
        $error = null;
        if ($abs === null || !is_dir($abs)) {
            $error = 'That folder is not inside the project, so it cannot be opened.';
            $rel = '';
            $abs = PathGuard::root();
        }

        $opt = [
            'q' => $request->query('q'), 'ext' => $request->query('ext'),
            'sort' => in_array($request->query('sort'), ['name', 'size', 'mtime'], true) ? $request->query('sort') : 'name',
            'dir' => $request->query('dir') === 'desc' ? 'desc' : 'asc',
            'only' => in_array($request->query('only'), ['empty', 'temp', 'folders', 'files'], true) ? $request->query('only') : 'all',
        ];
        $res = FileBrowser::list($abs, $opt);
        $page = max(1, (int) $request->query('page', 1));
        $per = 50;
        $slice = array_slice($res['entries'], ($page - 1) * $per, $per);
        foreach ($slice as &$e) {
            if ($e['dir'] && !$e['link']) {
                $e['counts'] = FileBrowser::counts(PathGuard::abs($e['path']) ?: '');
            }
        }
        unset($e);
        $paged = new \Illuminate\Pagination\LengthAwarePaginator(
            $slice, count($res['entries']), $per, $page, ['path' => url('admin/inode/explorer'), 'query' => $request->query()]
        );

        return view('admin.inode.explorer', $this->ctx() + compact('paged', 'res', 'opt', 'error') + [
            'path' => $rel, 'crumbs' => $this->crumbs($rel),
            'parent' => $rel === '' ? null : trim(dirname($rel) === '.' ? '' : dirname($rel), '/'),
            'canClean' => false,
        ]);
    }

    /** AJAX: totals of the open folder (find/du when the host allows it, PHP otherwise). */
    public function explorerQuick(Request $request)
    {
        $abs = PathGuard::abs($request->input('path', ''));
        if ($abs === null || !is_dir($abs)) {
            return response()->json(['ok' => false, 'message' => 'Folder not allowed.'], 422);
        }
        $t = ShellInfo::quickTotals($abs);

        return response()->json(['ok' => true, 'files' => number_format($t['files']), 'dirs' => number_format($t['dirs']),
            'inodes' => number_format($t['files'] + $t['dirs'] + 1), 'size' => InodeSettings::bytes($t['size']),
            'method' => $t['method'], 'partial' => $t['partial']]);
    }

    public function large(Request $request)
    {
        $scan = InodeScanner::latest('full') ?: InodeScan::where('status', 'completed')->orderByDesc('id')->first();
        $threshold = max(10, InodeSettings::int('large_threshold'));
        $heavy = collect();
        $laravel = [];
        if ($scan && DB::table('inode_scan_dirs')->where('scan_id', $scan->id)->exists()) {
            $heavy = DB::table('inode_scan_dirs')->where('scan_id', $scan->id)
                ->whereRaw('(files + dirs + links) >= ?', [$threshold])
                ->selectRaw('path, files, dirs, links, size, (files + dirs + links) as entries')
                ->orderByDesc('entries')->limit(200)->get();
            foreach (self::LARAVEL_DIRS as $path => $note) {
                $abs = PathGuard::abs($path);
                if ($abs === null) {
                    $laravel[] = ['path' => $path, 'note' => $note, 'exists' => false];
                    continue;
                }
                $t = InodeScanner::childTotals($scan->id, $path)['total'];
                $laravel[] = ['path' => $path, 'note' => $note, 'exists' => true, 'scanned' => $t['folders'] > 0,
                    'inodes' => $t['files'] + $t['dirs'] + $t['links'] + 1, 'files' => $t['files'], 'size' => $t['size']];
            }
        }

        return view('admin.inode.large', $this->ctx() + compact('scan', 'heavy', 'laravel', 'threshold'));
    }

    public function cleanup()
    {
        return view('admin.inode.cleanup', $this->ctx() + [
            'canRun' => (bool) auth()->user()?->allows('inode', 'delete'),
        ]);
    }

    /** AJAX: scans the cleanup folders and returns the recommendations as HTML. */
    public function cleanupData()
    {
        $items = [];
        foreach (CleanupAdvisor::categories() as $key => $cat) {
            $items[$key] = ['cat' => $cat, 'res' => CleanupAdvisor::scan($key)];
        }

        return response()->json(['html' => view('admin.inode._cleanup_list', [
            'items' => $items,
            'canRun' => (bool) auth()->user()?->allows('inode', 'delete'),
        ])->render()]);
    }

    public function cleanupRun(Request $request)
    {
        $key = (string) $request->input('category');
        if (!isset(CleanupAdvisor::categories()[$key])) {
            return response()->json(['ok' => false, 'message' => 'Unknown cleanup category.'], 422);
        }
        if ($request->input('confirm') !== 'yes') {
            return response()->json(['ok' => false, 'message' => 'Deletion must be confirmed.'], 422);
        }
        $paths = $request->input('paths');
        if ($paths !== null && !is_array($paths)) {
            return response()->json(['ok' => false, 'message' => 'Invalid file list.'], 422);
        }
        if (is_array($paths) && !$paths) {
            return response()->json(['ok' => false, 'message' => 'Nothing selected.'], 422);
        }

        $r = CleanupAdvisor::delete($key, $paths);
        InodeAuditLog::record('cleanup', $key, [
            'mode' => $paths === null ? 'all candidates' : 'selected files', 'deleted' => $r['deleted'], 'bytes' => $r['bytes'],
            'failed' => $r['failed'], 'skipped' => $r['skipped'], 'examples' => $r['paths'],
        ]);

        return response()->json(['ok' => true, 'deleted' => $r['deleted'], 'freed' => InodeSettings::bytes($r['bytes']),
            'failed' => $r['failed'], 'skipped' => $r['skipped'], 'more' => $r['more'],
            'message' => "Deleted {$r['deleted']} file(s), freed " . InodeSettings::bytes($r['bytes'])
                . ($r['failed'] ? ", {$r['failed']} could not be deleted (permission)" : '')
                . ($r['skipped'] ? ", {$r['skipped']} skipped because they are no longer valid cleanup candidates" : '')
                . ($r['more'] ? '. More files remain: run it again.' : '.')]);
    }

    public function history()
    {
        InodeScanner::expireStale();
        $scans = InodeScan::orderByDesc('id')->paginate(20, ['*'], 'scans');
        $audit = InodeAuditLog::leftJoin('users', 'users.id', '=', 'inode_audit_logs.user_id')
            ->select('inode_audit_logs.*', 'users.name as user_name')->orderByDesc('inode_audit_logs.id')->paginate(20, ['*'], 'audit');

        return view('admin.inode.history', $this->ctx() + compact('scans', 'audit'));
    }

    public function settings()
    {
        return view('admin.inode.settings', $this->ctx() + [
            's' => InodeSettings::all(), 'fs' => ShellInfo::filesystemInodes(), 'queue' => config('queue.default'),
        ]);
    }

    public function settingsUpdate(Request $request)
    {
        $d = $request->validate([
            'quota_limit' => 'nullable|integer|min:0|max:100000000',
            'warn_percent' => 'required|integer|min:1|max:100',
            'large_threshold' => 'required|integer|min:10|max:10000000',
            'log_days' => 'required|integer|min:1|max:3650',
            'temp_days' => 'required|integer|min:1|max:3650',
            'backup_days' => 'required|integer|min:1|max:3650',
            'keep_scans' => 'required|integer|min:2|max:100',
            'schedule_frequency' => 'required|in:hourly,daily,weekly',
            'schedule_time' => ['required', 'regex:/^([01]\d|2[0-3]):[0-5]\d$/'],
            'shell_mode' => 'required|in:auto,off',
            'excluded' => 'nullable|string|max:5000',
        ]);
        $d['quota_limit'] = (int) ($d['quota_limit'] ?? 0);
        $d['schedule_enabled'] = $request->has('schedule_enabled') ? 1 : 0;

        // Excluded folders: only clean relative paths that exist inside the project.
        $keep = [];
        foreach (preg_split('/\r\n|\r|\n/', (string) ($d['excluded'] ?? '')) as $line) {
            $c = PathGuard::clean($line);
            if ($c !== null && $c !== '') {
                $keep[] = $c;
            }
        }
        $d['excluded'] = implode("\n", array_unique($keep));

        foreach ($d as $k => $v) {
            InodeSettings::set($k, $v);
        }
        InodeAuditLog::record('settings', null, $d);

        return redirect('admin/inode/settings')->with('success', 'Inode Manager settings saved.');
    }

    // ---------------------------------------------------------------- scan control (AJAX)

    public function scanStart(Request $request)
    {
        $scope = PathGuard::clean($request->input('scope', ''));
        if ($scope === null) {
            return response()->json(['ok' => false, 'message' => 'Invalid folder.'], 422);
        }
        $user = auth()->user();
        $scan = InodeScanner::start($scope, 'manual', $user->id ?? null);
        if (is_string($scan)) {
            return response()->json(['ok' => false, 'message' => $scan], 422);
        }
        InodeAuditLog::record('scan_started', $scan->scope ?: '(whole project)', ['scan_id' => $scan->id]);
        if (config('queue.default') !== 'sync') {
            InodeScanJob::dispatch($scan->id); // background worker; the browser also keeps ticking
        }

        return response()->json(['ok' => true] + $this->payload($scan));
    }

    public function scanTick(Request $request)
    {
        $scan = InodeScan::find((int) $request->input('id'));
        if (!$scan) {
            return response()->json(['ok' => false, 'message' => 'Scan not found.'], 404);
        }
        if ($scan->isActive()) {
            InodeScanner::tick($scan, 4.0);
            $scan = $scan->fresh();
        }

        return response()->json(['ok' => true] + $this->payload($scan));
    }

    public function scanCancel(Request $request)
    {
        $scan = InodeScan::find((int) $request->input('id'));
        if (!$scan) {
            return response()->json(['ok' => false, 'message' => 'Scan not found.'], 404);
        }
        InodeScanner::cancel($scan);
        InodeAuditLog::record('scan_cancelled', $scan->scope ?: '(whole project)', ['scan_id' => $scan->id]);

        return response()->json(['ok' => true] + $this->payload($scan->fresh()));
    }

    // ---------------------------------------------------------------- helpers

    private function payload(InodeScan $s): array
    {
        return [
            'id' => $s->id, 'status' => $s->status, 'percent' => $s->percent, 'done' => $s->dirs_done, 'found' => $s->dirs_found,
            'files' => number_format($s->total_files), 'dirs' => number_format($s->total_dirs), 'message' => $s->message,
        ];
    }

    /** The scan to show and the (validated) folder inside it. */
    private function scanAndBase(Request $request): array
    {
        $id = (int) $request->query('scan', $request->input('scan'));
        $scan = $id ? InodeScan::where('status', 'completed')->find($id) : null;
        $scan = $scan ?: (InodeScanner::latest('full') ?: InodeScan::where('status', 'completed')->orderByDesc('id')->first());
        $base = PathGuard::clean($request->query('path', $request->input('path', ''))) ?? '';
        if ($scan && $scan->scope !== '' && ($base === '' || ($base !== $scan->scope && strpos($base, $scan->scope . '/') !== 0))) {
            $base = $scan->scope; // a folder scan only knows its own folder
        }

        return [$scan, $base];
    }

    private function crumbs(string $path): array
    {
        $out = [['name' => 'Project', 'path' => '']];
        $acc = '';
        foreach ($path === '' ? [] : explode('/', $path) as $part) {
            $acc = $acc === '' ? $part : $acc . '/' . $part;
            $out[] = ['name' => $part, 'path' => $acc];
        }

        return $out;
    }
}
