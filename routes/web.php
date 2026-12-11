<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\SetupController;
use App\Http\Controllers\StoryController;
use App\Http\Controllers\Admin;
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


Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store')->middleware('throttle:6,1');
Route::post('/newsletter', [NewsletterController::class, 'store'])->name('newsletter.store')->middleware('throttle:6,1');

Route::get('/robots.txt', [SeoController::class, 'robots']);
Route::get('/sitemap.xml', [SeoController::class, 'sitemap']);

/* ---------- Install helpers: /migrate  /seed  /clear  (/migrate and /seed need ?token=... = SETUP_TOKEN in .env; /clear needs nothing) ---------- */
Route::get('/migrate', [SetupController::class, 'migrate'])->middleware('throttle:10,1');
Route::get('/seed', [SetupController::class, 'seed'])->middleware('throttle:10,1');
Route::get('/clear', [SetupController::class, 'clear'])->middleware('throttle:10,1');

/* ---------- Admin panel ---------- */
Route::get('/login', fn () => redirect()->route('admin.login'))->name('login');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [Admin\AuthController::class, 'show'])->name('login');
    Route::post('login', [Admin\AuthController::class, 'login'])->middleware('throttle:8,1')->name('login.attempt');

    Route::middleware('auth')->group(function () {
        Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', Admin\DashboardController::class)->name('dashboard');

        Route::get('settings', [Admin\SettingsController::class, 'edit'])->name('settings');
        Route::put('settings', [Admin\SettingsController::class, 'update'])->name('settings.update');
        Route::get('content/{page?}', [Admin\PageContentController::class, 'edit'])->name('content');
        Route::put('content/{page}', [Admin\PageContentController::class, 'update'])->name('content.update');
        Route::get('visitors', [Admin\VisitorController::class, 'index'])->name('visitors');
        Route::get('guide', [Admin\GuideController::class, 'index'])->name('guide');
        Route::get('account', [Admin\AccountController::class, 'edit'])->name('account');
        Route::put('account', [Admin\AccountController::class, 'update'])->name('account.update');

        Route::prefix('inode')->name('inode.')->group(function () {
            $m = Admin\InodeManagerController::class;
            $u = Admin\UnusedImageController::class;
            Route::middleware('inode:view')->group(function () use ($m, $u) {
                Route::get('/', [$m, 'dashboard'])->name('dashboard');
                Route::get('analysis', [$m, 'analysis'])->name('analysis');
                Route::get('analysis/children', [$m, 'analysisChildren'])->name('analysis.children');
                Route::get('explorer', [$m, 'explorer'])->name('explorer');
                Route::post('explorer/quick', [$m, 'explorerQuick'])->name('explorer.quick');
                Route::get('large', [$m, 'large'])->name('large');
                Route::get('cleanup', [$m, 'cleanup'])->name('cleanup');
                Route::get('cleanup/data', [$m, 'cleanupData'])->name('cleanup.data');
                Route::get('history', [$m, 'history'])->name('history');
                Route::get('unused', [$u, 'index'])->name('unused');
                Route::get('unused/data', [$u, 'data'])->name('unused.data');
                Route::get('settings', [$m, 'settings'])->name('settings');
                Route::post('scan/tick', [$m, 'scanTick'])->name('scan.tick');
            });
            Route::middleware('inode:edit')->group(function () use ($m) {
                Route::post('settings', [$m, 'settingsUpdate'])->name('settings.update');
                Route::post('scan/start', [$m, 'scanStart'])->name('scan.start');
                Route::post('scan/cancel', [$m, 'scanCancel'])->name('scan.cancel');
            });
            Route::middleware('inode:delete')->group(function () use ($m, $u) {
                Route::post('cleanup/run', [$m, 'cleanupRun'])->name('cleanup.run');
                Route::post('unused/delete', [$u, 'destroy'])->name('unused.delete');
            });
        });

        Route::controller(Admin\ResourceController::class)->prefix('{resource}')->group(function () {
            Route::get('/', 'index')->name('resource.index');
            Route::get('export', 'export')->name('resource.export');
            Route::get('create', 'create')->name('resource.create');
            Route::post('/', 'store')->name('resource.store');
            Route::get('{id}', 'show')->name('resource.show')->whereNumber('id');
            Route::get('{id}/edit', 'edit')->name('resource.edit')->whereNumber('id');
            Route::put('{id}', 'update')->name('resource.update')->whereNumber('id');
            Route::post('quick-add', 'quick')->name('resource.quick');
            Route::post('{id}/restore', 'restore')->name('resource.restore')->whereNumber('id');
            Route::delete('{id}', 'destroy')->name('resource.destroy')->whereNumber('id');
        });
    });
});
