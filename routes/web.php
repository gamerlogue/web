<?php

declare(strict_types=1);

use App\Http\Controllers\AppDownloadController;
use App\Http\Controllers\AssetLinksController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\SanctumTokenController;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('landing');
Route::get('/download/{platform}', AppDownloadController::class)->name('download');

/*
 * GET, so a native client can open it in a Custom Tab or system browser: a POST is not
 * navigable. This mirrors OAuth 2.0's /authorize endpoint, and rests on the same defences —
 * the redirect_uri allowlist, mandatory PKCE and a client-generated state. The request creates
 * no token on its own: it only records the intent behind a single-use code.
 */
Route::get('/sanctum/token', [SanctumTokenController::class, 'issue'])
    ->middleware(['auth', 'throttle:30,1,sanctum-authorize:'])
    ->name('native.authorize');

/*
 * Where the App Link lands when Android does not intercept it: an unverified install, a debug
 * build before assetlinks is published, or a desktop browser. Without it the user meets a 404
 * holding an authorization code, at the exact moment something has already gone wrong.
 */
Route::get('/auth/callback', static fn (): Response => response()->view('auth-callback')->withHeaders([
    'Cache-Control' => 'no-store, private',
    'Referrer-Policy' => 'no-referrer',
    'X-Frame-Options' => 'DENY',
    'Content-Security-Policy' => "frame-ancestors 'none'",
]))->name('native.callback');

/*
 * Digital Asset Links for the Android App Link. Public and unauthenticated by definition: Android
 * fetches it before any user is involved. Caddy's (security) snippet rejects dot-prefixed path
 * segments but exempts /.well-known/*, so this is reachable in production.
 */
Route::get('/.well-known/assetlinks.json', AssetLinksController::class)->name('assetlinks');

/*
 * The web client's sign-out. POST rather than the GET the OIDC package exposes: a navigable logout
 * can be triggered cross-site, and this one is behind the CSRF middleware.
 *
 * Unauthenticated on purpose, so it is idempotent — a client whose session already died gets the
 * same 204 instead of a redirect into the OIDC flow it is trying to leave.
 */
Route::post('/logout', static function (Request $request): Response {
    Auth::guard('web')->logout();

    // invalidate() rotates the session id, so the value in the client's cookie stops resolving to
    // anything; regenerateToken() does the same for the XSRF-TOKEN the next request would send.
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return response()->noContent();
})->name('logout');

/**
 * Service routes
 */
Route::patch('/set-locale', [LocaleController::class, 'update'])->name('set-locale');
