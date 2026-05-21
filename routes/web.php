<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PlaceholderController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

/*
|--------------------------------------------------------------------------
| Web routes
|--------------------------------------------------------------------------
|
| All public routes live inside a localized group so URLs are prefixed with
| /en or /ar. Visiting `/` (no locale) is handled by the package's
| `localizationRedirect` middleware which picks the locale from:
|   1. session, 2. cookie, 3. Accept-Language header, 4. default locale.
|
*/

Route::group([
    'prefix'     => LaravelLocalization::setLocale(),
    'middleware' => [
        'web',
        'localeSessionRedirect',
        'localizationRedirect',
        'localeViewPath',
    ],
], function () {

    Route::get('/',             [PageController::class, 'home'])->name('home');
    Route::get('/about',        [PageController::class, 'about'])->name('about');
    Route::get('/portfolio',    [PageController::class, 'portfolio'])->name('portfolio');
    Route::get('/team',         [PageController::class, 'team'])->name('team');
    Route::get('/clients',      [PageController::class, 'clients'])->name('clients');

    // The standalone Testimonials page was merged into /clients. Keep the
    // route NAME so any existing route('testimonials') call (lang switcher,
    // sitemap, external links) still resolves — but redirect visits to
    // the clients page anchored at the testimonials section.
    Route::get('/testimonials', function () {
        return redirect(route('clients').'#testimonials');
    })->name('testimonials');

    Route::get('/contact',      [PageController::class, 'contact'])->name('contact');

    // Contact form POST is rate-limited: 5 submissions per hour per IP.
    Route::post('/contact', [ContactController::class, 'store'])
        ->middleware('throttle:5,60')
        ->name('contact.store');

});

// Locale-free image utility — generates a B&W SVG placeholder on demand.
// Used by model helpers when an image column is null, and by <img onerror> as
// the global image-fallback target.
Route::get('/placeholder.svg', PlaceholderController::class)->name('placeholder');

// Fallback redirect: any non-prefixed URL is sent to the default-locale version.
// This catches direct hits to /about, /portfolio etc. that don't go through
// the package's redirect middleware (e.g. external links without a locale prefix).
Route::fallback(function () {
    return redirect('/'.config('site.default_locale'));
});
