<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\NewsletterController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BlogController::class, 'home'])->name('home');
Route::get('/latest', [BlogController::class, 'latest'])->name('latest');
Route::get('/trending', [BlogController::class, 'trending'])->name('trending');
Route::get('/search', [BlogController::class, 'search'])->name('search');
Route::get('/category/{category}', [BlogController::class, 'category'])->name('category');
Route::get('/language', [BlogController::class, 'language'])->name('language');
Route::get('/about', fn () => app(BlogController::class)->page('about'))->name('about');
Route::get('/privacy', fn () => app(BlogController::class)->page('privacy'))->name('privacy');
Route::get('/terms', fn () => app(BlogController::class)->page('terms'))->name('terms');
Route::get('/sitemap.xml', [BlogController::class, 'sitemap'])->name('sitemap');
Route::get('/feed.xml', [BlogController::class, 'feed'])->name('feed');
Route::get('/robots.txt', [BlogController::class, 'robots'])->name('robots');
Route::get('/ads.txt', function () {
    return response(file_get_contents(public_path('ads.txt')), 200, [
        'Content-Type' => 'text/plain; charset=UTF-8',
    ]);
})->name('ads');
Route::get('/google78638dbef13b59ff.html', function () {
    return response("google-site-verification: google78638dbef13b59ff.html\n", 200, [
        'Content-Type' => 'text/html; charset=UTF-8',
    ]);
})->name('google-site-verification');
Route::post('/newsletter', [NewsletterController::class, 'store'])->name('newsletter');
Route::get('/{slug}', [BlogController::class, 'article'])
    ->where('slug', '[A-Za-z0-9\-]+')
    ->name('article');
