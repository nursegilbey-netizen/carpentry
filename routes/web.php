<?php

use App\Http\Controllers\LeadController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::permanentRedirect('/services/cabinet-transformations', '/services/kitchen-transformations'); // renamed Dec 2026
Route::get('/services/{service:slug}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/portfolio/{slug}', [PortfolioController::class, 'show'])->name('portfolio.show');
Route::view('/process', 'pages.process')->name('process');
Route::view('/about', 'pages.about')->name('about');
Route::get('/service-areas', [PageController::class, 'serviceAreas'])->name('service-areas');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::view('/contact', 'pages.contact')->name('contact');
Route::view('/privacy', 'pages.privacy')->name('privacy');
Route::view('/terms', 'pages.terms')->name('terms');

Route::get('/start-project', [LeadController::class, 'create'])->name('start-project');
Route::post('/start-project', [LeadController::class, 'store'])->middleware('throttle:inquiries')->name('leads.store');
Route::get('/start-project/received', [LeadController::class, 'received'])->name('leads.received');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

// Private lead photos: owner only, streamed from outside the web root.
Route::get('/admin/attachments/{attachment}', function (\App\Models\Attachment $attachment) {
    abort_unless(auth()->user()?->isOwner(), 403);

    return \Illuminate\Support\Facades\Storage::disk($attachment->disk)->response($attachment->path, null, [
        'Cache-Control' => 'private, no-store',
        'X-Content-Type-Options' => 'nosniff',
    ]);
})->middleware(['web', 'auth'])->name('admin.attachments.show');
