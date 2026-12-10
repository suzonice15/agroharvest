<?php

namespace App\Http\Controllers;

use App\Support\Site;
use App\Models\ContentItem;
use App\Models\NewsArticle;
use App\Models\Product;
use App\Models\Slide;
use App\Models\Stat;
use App\Models\Story;
use App\Models\TeamMember;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', Site::remember('home', fn () => [
            'stories' => Story::card()->orderByDesc('is_featured')->latest('published_at')->take(3)->get(),
            'products' => Product::card()->where('is_featured', true)->orderBy('sort')->take(4)->get(),
            'news' => NewsArticle::card()->latest('published_at')->take(3)->get(),
            'slides' => Slide::where('is_active', true)->orderBy('sort')->get(),
        ]));
    }

    public function about(): View
    {
        return view('pages.about', Site::remember('about', fn () => [
            'values' => ContentItem::group('value')->get(),
            'stats' => Stat::orderBy('sort')->get(),
            'team' => TeamMember::orderBy('sort')->get(),
        ]));
    }

    public function sustainability(): View
    {
        return view('pages.sustainability', Site::remember('sustainability', fn () => [
            'pillars' => ContentItem::group('pillar')->get(),
            'goals' => ContentItem::group('goal')->get(),
        ]));
    }

    public function privacy(): View
    {
        return view('pages.legal', ['title' => 'Privacy Policy', 'intro' => t('legal.privacy_intro'), 'bodyKey' => 'legal.privacy_body']);
    }

    public function terms(): View
    {
        return view('pages.legal', ['title' => 'Terms & Conditions', 'intro' => t('legal.terms_intro'), 'bodyKey' => 'legal.terms_body']);
    }
}
