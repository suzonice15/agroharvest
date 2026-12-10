<?php

namespace App\Http\Controllers;

use App\Support\Site;
use App\Models\Story;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class StoryController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->query('category');
        $query = Story::card()->latest('published_at');
        if ($category && array_key_exists($category, config('agroharvest.story_categories'))) {
            $query->where('category', $category);
        } else {
            $category = null;
        }

        return view('pages.stories.index', ['stories' => Site::remember('stories.'.($category ?? 'all'), fn () => $query->get()), 'category' => $category]);
    }

    public function show(Story $story): View
    {
        return view('pages.stories.show', [
            'story' => $story,
            'related' => Story::card()->where('id', '!=', $story->id)->latest('published_at')->take(3)->get(),
        ]);
    }
}
