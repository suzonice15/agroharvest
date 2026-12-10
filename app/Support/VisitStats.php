<?php

namespace App\Support;

use App\Models\Visit;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class VisitStats
{
    /** Unique visitors (per day) and page views for a time window. */
    public static function totals(Carbon $from): array
    {
        $r = Visit::where('created_at', '>=', $from)->selectRaw('COUNT(*) as views, COUNT(DISTINCT visitor) as visitors')->first();

        return ['views' => (int) $r->views, 'visitors' => (int) $r->visitors];
    }

    /** One entry per day, oldest first, zero-filled. */
    public static function daily(int $days): array
    {
        $from = now()->subDays($days - 1)->startOfDay();
        $rows = Visit::where('created_at', '>=', $from)
            ->selectRaw('DATE(created_at) as d, COUNT(*) as views, COUNT(DISTINCT visitor) as visitors')
            ->groupBy('d')->get()->keyBy('d');

        $out = [];
        for ($i = 0; $i < $days; $i++) {
            $day = $from->copy()->addDays($i);
            $row = $rows[$day->toDateString()] ?? null;
            $out[] = ['date' => $day, 'views' => (int) ($row->views ?? 0), 'visitors' => (int) ($row->visitors ?? 0)];
        }

        return $out;
    }

    /** Most common values of a column in the window, with share. */
    public static function top(string $column, Carbon $from, int $limit = 6): array
    {
        $rows = Visit::where('created_at', '>=', $from)->whereNotNull($column)
            ->select($column, DB::raw('COUNT(*) as n'))->groupBy($column)->orderByDesc('n')->limit($limit)->get();
        $sum = max(1, $rows->sum('n'));

        return $rows->map(fn ($r) => ['label' => $r->$column, 'n' => (int) $r->n, 'pct' => round($r->n / $sum * 100)])->all();
    }
}
