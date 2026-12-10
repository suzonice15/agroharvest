<?php

namespace App\Http\Controllers;

use App\Support\Site;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->query('category');
        $query = Product::card()->orderBy('sort');
        if ($category && array_key_exists($category, config('agroharvest.product_categories'))) {
            $query->where('category', $category);
        } else {
            $category = null;
        }

        return view('pages.products.index', ['products' => Site::remember('products.'.($category ?? 'all'), fn () => $query->get()), 'category' => $category]);
    }

    public function show(Product $product): View
    {
        return view('pages.products.show', [
            'product' => $product,
            'related' => Product::card()->where('category', $product->category)->where('id', '!=', $product->id)->take(3)->get(),
        ]);
    }
}
