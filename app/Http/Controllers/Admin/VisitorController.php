<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visit;
use App\Support\VisitStats;
use Illuminate\Http\Request;

class VisitorController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->allows('visitors'), 403);
        $days = in_array((int) $request->query('days'), [7, 30, 90], true) ? (int) $request->query('days') : 30;
        $from = now()->subDays($days - 1)->startOfDay();

        return view('admin.visitors', [
            'days' => $days,
            'totals' => VisitStats::totals($from),
            'today' => VisitStats::totals(now()->startOfDay()),
            'daily' => VisitStats::daily(min($days, 30)),
            'pages' => VisitStats::top('path', $from, 8),
            'devices' => VisitStats::top('device', $from),
            'browsers' => VisitStats::top('browser', $from),
            'systems' => VisitStats::top('os', $from),
            'referrers' => VisitStats::top('referrer', $from),
            'recent' => Visit::latest('created_at')->latest('id')->limit(15)->get(),
        ]);
    }
}
