<?php

namespace App\Http\Controllers;

use App\Support\Site;
use App\Models\NewsArticle;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->query('category');
        $query = NewsArticle::card()->latest('published_at');
        if ($category && array_key_exists($category, config('agroharvest.news_categories'))) {
            $query->where('category', $category);
        } else {
            $category = null;
        }

        return view('pages.news.index', ['articles' => Site::remember('news.'.($category ?? 'all'), fn () => $query->get()), 'category' => $category]);
    }

    public function show(NewsArticle $article): View
    {
        return view('pages.news.show', [
            'article' => $article,
            'related' => NewsArticle::card()->where('id', '!=', $article->id)->latest('published_at')->take(3)->get(),
        ]);
    }
}
