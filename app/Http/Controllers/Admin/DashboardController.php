<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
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
            ['Agro Commodity', Story::count(), 'stories', 'book', 'emerald'],
            ['News and Education', NewsArticle::count(), 'news', 'news', 'sky'],
            ['Seeds', Product::count(), 'products', 'box', 'amber'],
            ['Unread messages', ContactMessage::unread()->count(), 'messages', 'mail', 'rose'],
            ['Subscribers', Subscriber::count(), 'subscribers', 'inbox', 'orange'],
        ])->filter(fn ($c) => $user->allows($c[2]))->values();

        $canSee = fn ($menu) => $user->allows($menu);

        return view('admin.dashboard', [
            'cards' => $cards,
            'messages' => $canSee('messages') ? ContactMessage::latest()->take(5)->get() : collect(),
            'showVisitors' => $canSee('visitors'),
            'today' => VisitStats::totals(now()->startOfDay()),
            'week' => VisitStats::totals(now()->subDays(6)->startOfDay()),
            'month' => VisitStats::totals(now()->subDays(29)->startOfDay()),
            'daily' => VisitStats::daily(14),
        ]);
    }
}
