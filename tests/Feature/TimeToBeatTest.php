<?php

declare(strict_types=1);

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

beforeEach(function () {
    config()->set('cache.default', 'array');
    Cache::flush();
    Cache::put('igdb_cache.access_token', 'test-token');
    Http::preventStrayRequests();
});

/**
 * Hades on IGDB, and HLTB's search answering $games.
 *
 * @param  list<array<string, mixed>>|null  $games  null fakes the search with $search instead
 */
function fakeHowLongToBeat(?array $games, mixed $search = null): void
{
    Http::fake([
        'api.igdb.com/v4/games' => Http::response([['id' => 1145, 'name' => 'Hades', 'first_release_date' => Carbon::parse('2020-09-17')->timestamp]]),
        'howlongtobeat.com/api/search/site/init*' => Http::response(['token' => 'hltb-token']),
        'howlongtobeat.com/api/search/site' => $search ?? Http::response(['count' => count($games), 'data' => $games]),
    ]);
}

/** @return array<string, mixed> */
function hltbGame(string $name, int $year, int $main, int $plus, int $completionist): array
{
    return ['game_id' => 1, 'game_name' => $name, 'release_world' => $year, 'comp_main' => $main, 'comp_plus' => $plus, 'comp_100' => $completionist];
}

test('answers the matching game in seconds, to guests', function () {
    fakeHowLongToBeat([hltbGame('Hades II', 2025, 1, 1, 1), hltbGame('Hades', 2020, 81000, 140400, 343800)]);

    $this->getJson('/api/games/1145/time_to_beat')
        ->assertOk()
        ->assertExactJson(['howlongtobeat' => ['main' => 81000, 'main_extra' => 140400, 'completionist' => 343800]]);

    Http::assertSent(static fn (Request $request): bool => $request->url() === 'https://howlongtobeat.com/api/search/site'
        && $request->header('x-auth-token') === ['hltb-token']
        && $request['searchTerms'] === ['Hades']
        && str_starts_with($request->header('User-Agent')[0], 'Mozilla/5.0'));
});

test('a time nobody submitted is null', function () {
    fakeHowLongToBeat([hltbGame('Hades', 2020, 81000, 0, 0)]);

    $this->getJson('/api/games/1145/time_to_beat')
        ->assertExactJson(['howlongtobeat' => ['main' => 81000, 'main_extra' => null, 'completionist' => null]]);
});

test('no game of the same title and year is null, and kept', function () {
    fakeHowLongToBeat([hltbGame('Hades', 1995, 1, 1, 1)]);

    $this->getJson('/api/games/1145/time_to_beat')->assertExactJson(['howlongtobeat' => null]);
    $this->getJson('/api/games/1145/time_to_beat')->assertExactJson(['howlongtobeat' => null]);

    Http::assertSentCount(3);
});

test('a failing HLTB is null and asked again on the next request', function () {
    fakeHowLongToBeat(null, Http::sequence()
        ->push('', 503)
        ->push(['count' => 1, 'data' => [hltbGame('Hades', 2020, 81000, 140400, 343800)]]));

    $this->getJson('/api/games/1145/time_to_beat')->assertOk()->assertExactJson(['howlongtobeat' => null]);
    $this->getJson('/api/games/1145/time_to_beat')->assertOk()->assertJsonPath('howlongtobeat.main', 81000);
});

test('an HLTB answer of another shape is null, logged and kept like a miss', function (mixed $game) {
    Log::spy();
    fakeHowLongToBeat([$game]);

    $this->getJson('/api/games/1145/time_to_beat')->assertOk()->assertExactJson(['howlongtobeat' => null]);
    Log::shouldHaveReceived('warning')->once();

    $sent = Http::recorded()->count();
    $this->getJson('/api/games/1145/time_to_beat')->assertOk()->assertExactJson(['howlongtobeat' => null]);
    // Only IGDB is asked again.
    expect(Http::recorded()->count() - $sent)->toBeLessThanOrEqual(1);
})->with(['a renamed field' => [['title' => 'Hades']], 'not an object' => ['Hades']]);

test('an unreachable IGDB is a 502', function (Closure $igdb) {
    Http::fake(['api.igdb.com/v4/games' => $igdb]);

    $this->getJson('/api/games/1145/time_to_beat')->assertStatus(502)->assertJsonPath('message', 'IGDB is temporarily unavailable.');
})->with([
    'failing' => [fn () => Http::response('', 503)],
    'timing out' => [fn () => throw new ConnectionException('timeout')],
]);

test('IGDB refusing the server its token is a 502', function () {
    Cache::flush();
    Http::fake(['id.twitch.tv/*' => Http::response('', 403)]);

    $this->getJson('/api/games/1145/time_to_beat')->assertStatus(502);
});

test('a game IGDB does not know is 404', function () {
    Http::fake(['api.igdb.com/v4/games' => Http::response([])]);

    $this->getJson('/api/games/999/time_to_beat')->assertNotFound();
});
