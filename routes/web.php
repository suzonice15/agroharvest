<?php

use App\Http\Controllers\CareerController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about-agro-harvest', [PageController::class, 'about'])->name('about');
Route::get('/sustainability', [PageController::class, 'sustainability'])->name('sustainability');
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms-and-conditions', [PageController::class, 'terms'])->name('terms');

Route::get('/our-stories', [StoryController::class, 'index'])->name('stories.index');
Route::get('/our-stories/{story}', [StoryController::class, 'show'])->name('stories.show');

Route::get('/products-and-services', [ProductController::class, 'index'])->name('products.index');
Route::get('/products-and-services/{product}', [ProductController::class, 'show'])->name('products.show');

Route::get('/newsroom', [NewsController::class, 'index'])->name('news.index');
Route::get('/newsroom/{article}', [NewsController::class, 'show'])->name('news.show');

Route::get('/careers', [CareerController::class, 'index'])->name('careers.index');
Route::get('/careers/{job}', [CareerController::class, 'show'])->name('careers.show');
Route::post('/careers/{job}/apply', [CareerController::class, 'apply'])->name('careers.apply');

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store')->middleware('throttle:6,1');
Route::post('/newsletter', [NewsletterController::class, 'store'])->name('newsletter.store')->middleware('throttle:6,1');
