<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InodeAuditLog;
use App\Services\Inode\InodeSettings;
use App\Services\Inode\UnusedImages;
use Illuminate\Http\Request;

/** Images in public/uploads and storage/app/public/uploads that the software does not use. */
class UnusedImageController extends Controller
{
    public function index()
    {
        return view('admin.inode.unused', [
            'canRun' => (bool) auth()->user()?->allows('inode', 'delete'),
        ]);
    }

    /** AJAX: the list (cached for 10 minutes; ?fresh=1 scans again). */
    public function data(Request $request)
    {
        $res = UnusedImages::find((bool) $request->query('fresh'));
        $page = max(1, (int) $request->query('page', 1));
        $per = 40;
        $rows = array_slice($res['list'], ($page - 1) * $per, $per);

        return response()->json(['html' => view('admin.inode._unused_list', [
            'res' => $res, 'rows' => $rows, 'page' => $page, 'pages' => max(1, (int) ceil(count($res['list']) / $per)), 'per' => $per,
            'canRun' => (bool) auth()->user()?->allows('inode', 'delete'),
        ])->render()]);
    }

    public function destroy(Request $request)
    {
        if ($request->input('confirm') !== 'yes') {
            return response()->json(['ok' => false, 'message' => 'Deletion must be confirmed.'], 422);
        }
        $paths = $request->input('paths');
        if (!is_array($paths) || !$paths) {
            return response()->json(['ok' => false, 'message' => 'Select at least one image.'], 422);
        }
        $r = UnusedImages::delete(array_map('strval', $paths));
        InodeAuditLog::record('delete_unused_images', 'public/uploads, storage/app/public/uploads', [
            'deleted' => $r['deleted'], 'bytes' => $r['bytes'], 'failed' => $r['failed'], 'skipped' => $r['skipped'], 'examples' => $r['paths'],
        ]);

        return response()->json(['ok' => true, 'message' => "Deleted {$r['deleted']} image(s), freed " . InodeSettings::bytes($r['bytes'])
            . ($r['failed'] ? ", {$r['failed']} could not be deleted (permission)" : '')
            . ($r['skipped'] ? ", {$r['skipped']} skipped because they are used now, too new, or not allowed" : '') . '.']);
    }
}
