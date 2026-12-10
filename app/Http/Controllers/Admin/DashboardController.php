<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\JobApplication;
use App\Models\JobOpening;
use App\Models\NewsArticle;
use App\Models\Product;
use App\Models\Story;
use App\Models\Subscriber;
use App\Support\VisitStats;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = auth()->user();
        $cards = collect([
            ['Stories', Story::count(), 'stories', 'book', 'emerald'],
            ['News articles', NewsArticle::count(), 'news', 'news', 'sky'],
            ['Products', Product::count(), 'products', 'box', 'amber'],
            ['Open jobs', JobOpening::where('is_open', true)->count(), 'jobs', 'briefcase', 'violet'],
            ['Unread messages', ContactMessage::unread()->count(), 'messages', 'mail', 'rose'],
            ['Applications', JobApplication::count(), 'applications', 'file', 'teal'],
            ['Subscribers', Subscriber::count(), 'subscribers', 'inbox', 'orange'],
        ])->filter(fn ($c) => $user->allows($c[2]))->values();

        $canSee = fn ($menu) => $user->allows($menu);

        return view('admin.dashboard', [
            'cards' => $cards,
            'messages' => $canSee('messages') ? ContactMessage::latest()->take(5)->get() : collect(),
            'applications' => $canSee('applications') ? JobApplication::with('job')->latest()->take(5)->get() : collect(),
            'showVisitors' => $canSee('visitors'),
            'today' => VisitStats::totals(now()->startOfDay()),
            'week' => VisitStats::totals(now()->subDays(6)->startOfDay()),
            'month' => VisitStats::totals(now()->subDays(29)->startOfDay()),
            'daily' => VisitStats::daily(14),
        ]);
    }
}
