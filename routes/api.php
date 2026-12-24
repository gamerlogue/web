<?php

declare(strict_types=1);

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AccountSettingsController;
use App\Http\Controllers\BroadcastingKeyController;
use App\Http\Controllers\DeviceTokenController;
use App\Http\Controllers\GameSubscriptionsController;
use App\Http\Controllers\IgdbProxyController;
use App\Http\Controllers\ProfileStatsController;
use App\Http\Controllers\ReadAllNotificationsController;
use App\Http\Controllers\ReorderListController;
use App\Http\Controllers\ReviewScoresController;
use App\Http\Controllers\SanctumTokenController;
use App\Http\Controllers\TimeToBeatController;
use App\Http\Controllers\WrappedController;
use Illuminate\Support\Facades\Route;

Route::post('/sanctum/token/exchange', [SanctumTokenController::class, 'exchange'])
    ->middleware('throttle:10,1,sanctum-exchange:');

// Unauthenticated and holding a bearer-equivalent secret: the endpoint an attacker with a stolen
// refresh token would hammer.
Route::post('/sanctum/token/refresh', [SanctumTokenController::class, 'refresh'])
    ->middleware('throttle:30,1,sanctum-refresh:');

// Without this a native sign-out only forgets the tokens locally: the family stays live, and a
// refresh token lifted off a dismissed device keeps working until the family's cap.
Route::post('/sanctum/token/revoke', [SanctumTokenController::class, 'revoke'])
    ->middleware('throttle:30,1,sanctum-revoke:');

/**
 * IGDB proxy: forwards to https://api.igdb.com/v4/{path}, guests included.
 * The endpoint pattern keeps the path a single IGDB endpoint name.
 */
Route::middleware('throttle:igdb')
    ->post('/igdb/{path}', [IgdbProxyController::class, 'handle'])
    ->where('path', '[a-z_]+(\.pb)?')
    ->name('igdb.proxy');

// Public like the game page that shows it; every miss costs requests to Metacritic and OpenCritic.
Route::get('/games/{igdbId}/review_scores', ReviewScoresController::class)
    ->where('igdbId', '[1-9][0-9]*')
    ->middleware('throttle:60,1,review-scores:');

// Public and throttled like review_scores: every miss costs two requests to HowLongToBeat.
Route::get('/games/{igdbId}/time_to_beat', TimeToBeatController::class)
    ->where('igdbId', '[1-9][0-9]*')
    ->middleware('throttle:60,1,time-to-beat:');

// Public and throttled like review_scores, though it only reads the daily snapshot in the cache.
Route::get('/games/{igdbId}/subscriptions', GameSubscriptionsController::class)
    ->where('igdbId', '[1-9][0-9]*')
    ->middleware('throttle:60,1,game-subscriptions:');

Route::get('/broadcasting', BroadcastingKeyController::class)->middleware('throttle:60,1,broadcasting:');

Route::get('/users/{user}/stats', ProfileStatsController::class)->middleware('auth:sanctum');

Route::get('/users/{user}/wrapped', WrappedController::class)->middleware('auth:sanctum');

Route::post('/lists/{list}/reorder', ReorderListController::class)->middleware('auth:sanctum')->whereNumber('list');

Route::post('/notifications/read-all', ReadAllNotificationsController::class)->middleware('auth:sanctum');

Route::post('/device-tokens', DeviceTokenController::class)->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->controller(AccountController::class)->group(static function (): void {
    Route::delete('/account', 'destroy');
    Route::get('/account/export', 'export');
});

Route::middleware(['auth:sanctum', 'throttle:120,1,account-settings:'])->controller(AccountSettingsController::class)->group(static function (): void {
    Route::get('/account/settings', 'index');
    Route::patch('/account/settings', 'update');
});
