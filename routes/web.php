<?php

use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\Admin\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\Auth\NewPasswordController;
use App\Http\Controllers\Admin\Auth\PasswordResetLinkController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Public\AboutController;
use App\Http\Controllers\Public\ArtCityController;
use App\Http\Controllers\Public\ArtistApplicationController;
use App\Http\Controllers\Public\ArtistsController;
use App\Http\Controllers\Public\BlogController;
use App\Http\Controllers\Public\FestivalMapController;
use App\Http\Controllers\Public\GalleryController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\ProgramController;
use App\Http\Controllers\Public\RobotsController;
use App\Http\Controllers\Public\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/robots.txt', RobotsController::class);
Route::get('/sitemap.xml', SitemapController::class);

Route::get('/', HomeController::class)->name('home');

Route::get('/art-city', ArtCityController::class)->name('art-city');

Route::get('/about', AboutController::class)->name('about');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/feed.xml', [BlogController::class, 'feed'])->name('blog.feed');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show')->where('slug', '[A-Za-z0-9\-]+');

Route::get('/artists', ArtistsController::class)->name('artists.index');

Route::get('/gallery', GalleryController::class)->name('gallery');

Route::get('/program', ProgramController::class)->name('program');

Route::get('/festival-map', FestivalMapController::class)->name('festival-map');

Route::get('/work-with-us', [ArtistApplicationController::class, 'create'])->name('work-with-us.create');
Route::post('/work-with-us', [ArtistApplicationController::class, 'store'])
    ->middleware('throttle:artist-application')
    ->name('work-with-us.store');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
        Route::post('login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

        Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
        Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

        Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
        Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');
    });

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->middleware('auth')
        ->name('logout');

    Route::middleware(['auth', 'admin'])->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::resource('applications', AdminApplicationController::class)->only(['index', 'show', 'update']);

        Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update');
    });
});
