<?php

namespace App\Http\Controllers;

use App\Models\NewsArticle;
use App\Models\Product;
use App\Models\Story;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'stories' => Story::orderByDesc('is_featured')->latest('published_at')->take(3)->get(),
            'products' => Product::where('is_featured', true)->orderBy('sort')->take(4)->get(),
            'news' => NewsArticle::latest('published_at')->take(3)->get(),
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function sustainability(): View
    {
        return view('pages.sustainability');
    }

    public function privacy(): View
    {
        return view('pages.legal', ['title' => 'Privacy Policy', 'intro' => 'How Agro Harvest collects, uses and protects your information.']);
    }

    public function terms(): View
    {
        return view('pages.legal', ['title' => 'Terms & Conditions', 'intro' => 'The terms that apply when you use this website.']);
    }
}
