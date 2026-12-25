<?php

declare(strict_types=1);

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

beforeEach(function () {
    config()->set('cache.default', 'array');
    config()->set('services.opencritic.rapidapi_key', 'test-key');
    Cache::flush();
    Cache::put('igdb_cache.access_token', 'test-token');
    Http::preventStrayRequests();
});

/**
 * Hades as the three sites describe it.
 *
 * @param  array<string, mixed>  $overrides  stubs replacing the defaults with the same pattern
 */
function fakeReviewSites(array $overrides = []): void
{
    Http::fake([...[
        'api.igdb.com/v4/games' => Http::response([['id' => 1145, 'name' => 'Hades', 'first_release_date' => Carbon::parse('2020-09-17')->timestamp]]),
        'backend.metacritic.com/finder/*' => metacriticSearch([['Hades', 2020, 'hades'], ['Hades II', 2025, 'hades-ii']]),
        'backend.metacritic.com/composer/*' => metacriticProduct(['score' => 93, 'reviewCount' => 61]),
        'backend.metacritic.com/reviews/metacritic/user/games/*/platform/pc/stats/web' => metacriticUsers(8.5, 3000),
        'backend.metacritic.com/reviews/metacritic/user/games/*/platform/nintendo-switch/stats/web' => metacriticUsers(9, 1000),
        'opencritic-api.p.rapidapi.com/game/search*' => Http::response([['id' => 9134, 'name' => 'Hades™', 'dist' => 0], ['id' => 1, 'name' => 'Hades II', 'dist' => 0.3]]),
        'opencritic-api.p.rapidapi.com/game/9134' => openCriticGame(9134, 92.6, '2020-09-17'),
    ], ...$overrides]);
}

/** @param  list<array{string, int, string}>  $games */
function metacriticSearch(array $games): mixed
{
    return Http::response(['data' => ['items' => array_map(
        static fn (array $game): array => ['type' => 'game-title', 'title' => $game[0], 'premiereYear' => $game[1], 'slug' => $game[2]],
        $games,
    )]]);
}

/** @param  array{score: int|null, reviewCount: int}  $critics */
function metacriticProduct(array $critics): mixed
{
    return Http::response(['components' => [
        ['meta' => ['componentName' => 'product'], 'data' => ['item' => [
            'criticScoreSummary' => ['url' => '/game/hades/critic-reviews/', ...$critics],
            'platforms' => [['slug' => 'pc'], ['slug' => 'nintendo-switch']],
        ]]],
        // A single platform's summary, further down the document.
        ['meta' => ['componentName' => 'critic-score-summary'], 'data' => ['item' => ['score' => 10, 'reviewCount' => 1]]],
    ]]);
}

function metacriticUsers(float|int $score, int $count): mixed
{
    return Http::response(['data' => ['item' => ['max' => 10, 'score' => $score, 'reviewCount' => $count]]]);
}

/** @param  array<string, string>  $headers */
function openCriticGame(int $id, float|int $score, string $released, array $headers = []): mixed
{
    return Http::response(['id' => $id, 'name' => 'Hades', 'topCriticScore' => $score, 'numReviews' => 191, 'numTopCriticReviews' => 140,
        'url' => "https://opencritic.com/game/{$id}/hades", 'firstReleaseDate' => "{$released}T00:00:00.000Z"], headers: $headers);
}

function igdbGame(int $id, Carbon $released): mixed
{
    return Http::response([['id' => $id, 'name' => 'Hades', 'first_release_date' => $released->timestamp]]);
}

/** @return array{critics: array{score: int, count: int, url: string}, users: null} */
function hadesOnOpenCritic(): array
{
    return ['critics' => ['score' => 93, 'count' => 140, 'url' => 'https://opencritic.com/game/9134/hades/reviews'], 'users' => null];
}

function sentTo(string $pattern): int
{
    return Http::recorded(static fn (Request $request): bool => Str::is("*{$pattern}*", $request->url()))->count();
}

test('answers both sites to guests, the user score across every platform', function () {
    fakeReviewSites();

    $this->getJson('/api/games/1145/review_scores')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/json')
        ->assertExactJson([
            'metacritic' => [
                'critics' => ['score' => 93, 'count' => 61, 'url' => 'https://www.metacritic.com/game/hades/critic-reviews/'],
                // (8.5 × 3000 + 9 × 1000) / 4000 = 8.625
                'users' => ['score' => 86, 'count' => 4000, 'url' => 'https://www.metacritic.com/game/hades/user-reviews/'],
            ],
            'opencritic' => hadesOnOpenCritic(),
        ]);

    Http::assertSent(static fn (Request $request): bool => str_contains($request->url(), 'backend.metacritic.com/finder/metacritic/search/Hades/web?mcoTypeId=13')
        && str_starts_with($request->header('User-Agent')[0], 'Mozilla/5.0'));
    Http::assertSent(static fn (Request $request): bool => str_contains($request->url(), 'game/search?criteria=Hades')
        && $request->header('X-RapidAPI-Key') === ['test-key']
        && $request->header('X-RapidAPI-Host') === ['opencritic-api.p.rapidapi.com']);
});

test('a site without a game of the same title is null', function () {
    fakeReviewSites([
        'backend.metacritic.com/finder/*' => metacriticSearch([['Hades II', 2025, 'hades-ii']]),
        'opencritic-api.p.rapidapi.com/game/search*' => Http::response([['id' => 1, 'name' => 'Hades II', 'dist' => 0.3]]),
    ]);

    $this->getJson('/api/games/1145/review_scores')->assertExactJson(['metacritic' => null, 'opencritic' => null]);
    expect(sentTo('composer'))->toBe(0)->and(sentTo('game/1'))->toBe(0);
});

test('among same-named games, takes the one released within a year of IGDB', function (string $released, bool $matched) {
    fakeReviewSites([
        'api.igdb.com/v4/games' => Http::response([['id' => 1145, 'name' => 'Hades', 'first_release_date' => Carbon::parse($released)->timestamp]]),
        'backend.metacritic.com/finder/*' => metacriticSearch([['Hades', 2010, 'hades-2010'], ['Hades', 2020, 'hades']]),
        'opencritic-api.p.rapidapi.com/game/search*' => Http::response([['id' => 77, 'name' => 'Hades', 'dist' => 0], ['id' => 9134, 'name' => 'Hades', 'dist' => 0]]),
        'opencritic-api.p.rapidapi.com/game/77' => openCriticGame(77, 50, '2010-01-01'),
    ]);

    $response = $this->getJson('/api/games/1145/review_scores')->assertOk();

    expect($response->json('metacritic.critics.url'))->toBe($matched ? 'https://www.metacritic.com/game/hades/critic-reviews/' : null)
        ->and($response->json('opencritic'))->toBe($matched ? hadesOnOpenCritic() : null);
})->with([
    'a year apart' => ['2019-12-06', true],
    'neither within a year' => ['2015-06-01', false],
]);

test('the only same-named game is not taken when released in another year', function () {
    // IGDB's 1995 Hades: both sites list only the 2020 one.
    fakeReviewSites(['api.igdb.com/v4/games' => Http::response([['id' => 80529, 'name' => 'Hades', 'first_release_date' => Carbon::parse('1995-05-01')->timestamp]])]);

    $this->getJson('/api/games/80529/review_scores')->assertExactJson(['metacritic' => null, 'opencritic' => null]);
});

test('a score not published yet is null', function () {
    fakeReviewSites([
        'backend.metacritic.com/composer/*' => metacriticProduct(['score' => null, 'reviewCount' => 3]),
        'backend.metacritic.com/reviews/metacritic/user/games/*/platform/pc/stats/web' => metacriticUsers(0, 0),
        'backend.metacritic.com/reviews/metacritic/user/games/*/platform/nintendo-switch/stats/web' => metacriticUsers(0, 0),
        'opencritic-api.p.rapidapi.com/game/9134' => openCriticGame(9134, -1, '2020-09-17'),
    ]);

    $this->getJson('/api/games/1145/review_scores')->assertExactJson([
        'metacritic' => ['critics' => null, 'users' => null],
        'opencritic' => ['critics' => null, 'users' => null],
    ]);
});

test('a site that fails is null and asked again on the next request', function () {
    fakeReviewSites([
        'backend.metacritic.com/finder/*' => Http::sequence()
            ->push('', 503)
            ->push(['data' => ['items' => [['type' => 'game-title', 'title' => 'Hades', 'premiereYear' => 2020, 'slug' => 'hades']]]]),
        'opencritic-api.p.rapidapi.com/game/search*' => Http::sequence()
            ->pushFailedConnection()
            ->push([['id' => 9134, 'name' => 'Hades', 'dist' => 0]]),
    ]);

    $this->getJson('/api/games/1145/review_scores')->assertOk()->assertExactJson(['metacritic' => null, 'opencritic' => null]);
    $this->getJson('/api/games/1145/review_scores')->assertOk()
        ->assertJsonPath('metacritic.critics.score', 93)
        ->assertJsonPath('opencritic', hadesOnOpenCritic());
});

test('a site that fails does not fail the other', function () {
    fakeReviewSites(['backend.metacritic.com/composer/*' => Http::response('', 500)]);

    $this->getJson('/api/games/1145/review_scores')->assertOk()->assertExactJson(['metacritic' => null, 'opencritic' => hadesOnOpenCritic()]);
});

test('a site whose answer changed shape is null and does not fail the other', function (string $pattern, mixed $body, string $failing, string $working) {
    fakeReviewSites([$pattern => Http::response($body)]);

    $this->getJson('/api/games/1145/review_scores')
        ->assertOk()
        ->assertJsonPath($failing, null)
        ->assertJsonPath("{$working}.critics.score", 93);
})->with([
    'Metacritic search without titles' => ['backend.metacritic.com/finder/*', ['data' => ['items' => [['type' => 'game-title', 'slug' => 'hades']]]], 'metacritic', 'opencritic'],
    'Metacritic search without slugs' => ['backend.metacritic.com/finder/*', ['data' => ['items' => [['type' => 'game-title', 'title' => 'Hades', 'premiereYear' => 2020]]]], 'metacritic', 'opencritic'],
    'Metacritic platforms without slugs' => ['backend.metacritic.com/composer/*', ['components' => [['meta' => ['componentName' => 'product'], 'data' => ['item' => ['platforms' => [['name' => 'PC']]]]]]], 'metacritic', 'opencritic'],
    'OpenCritic search without names' => ['opencritic-api.p.rapidapi.com/game/search*', [['id' => 9134]], 'opencritic', 'metacritic'],
    'OpenCritic search answering a message' => ['opencritic-api.p.rapidapi.com/game/search*', ['message' => 'Hello'], 'opencritic', 'metacritic'],
    'OpenCritic game without a url' => ['opencritic-api.p.rapidapi.com/game/9134', ['id' => 9134, 'name' => 'Hades', 'firstReleaseDate' => '2020-09-17', 'topCriticScore' => 92], 'opencritic', 'metacritic'],
    'OpenCritic game with an unreadable date' => ['opencritic-api.p.rapidapi.com/game/9134', ['id' => 9134, 'name' => 'Hades', 'firstReleaseDate' => 'soon™'], 'opencritic', 'metacritic'],
]);

test('without a RapidAPI key OpenCritic is null and never called', function () {
    config()->set('services.opencritic.rapidapi_key', null);
    fakeReviewSites();

    $this->getJson('/api/games/1145/review_scores')->assertOk()->assertJsonPath('opencritic', null)->assertJsonPath('metacritic.critics.score', 93);
    expect(sentTo('rapidapi'))->toBe(0);
});

test('a site that answers 429 is left alone for its Retry-After', function () {
    fakeReviewSites(['opencritic-api.p.rapidapi.com/game/search*' => Http::response('', 429, ['Retry-After' => '60'])]);

    $this->getJson('/api/games/1145/review_scores')->assertJsonPath('opencritic', null);
    $this->getJson('/api/games/1146/review_scores')->assertJsonPath('opencritic', null);
    expect(sentTo('game/search'))->toBe(1);

    $this->travel(2)->minutes();
    $this->getJson('/api/games/1146/review_scores');
    expect(sentTo('game/search'))->toBe(2);
});

test('a Retry-After is read as an HTTP date too, and never honoured past an hour', function (Closure $retryAfter, int $minutes) {
    $this->freezeSecond();
    fakeReviewSites(['opencritic-api.p.rapidapi.com/game/search*' => Http::response('', 429, ['Retry-After' => $retryAfter()])]);

    $this->getJson('/api/games/1145/review_scores')->assertJsonPath('opencritic', null);
    $this->travel($minutes - 1)->minutes();
    $this->getJson('/api/games/1146/review_scores');
    expect(sentTo('game/search'))->toBe(1);

    $this->travel(2)->minutes();
    $this->getJson('/api/games/1146/review_scores');
    expect(sentTo('game/search'))->toBe(2);
})->with([
    'an HTTP date' => [fn (): string => now()->addMinutes(10)->toRfc7231String(), 10],
    'over an hour' => [fn (): string => '86400', 60],
]);

test('with the searches spent, only games already matched reach OpenCritic', function () {
    fakeReviewSites(['opencritic-api.p.rapidapi.com/game/search*' => Http::response(
        [['id' => 9134, 'name' => 'Hades', 'dist' => 0]],
        headers: ['X-RateLimit-Searches-Remaining' => '0', 'X-RateLimit-Searches-Reset' => '200000'],
    )]);

    $this->getJson('/api/games/1145/review_scores')->assertJsonPath('opencritic', hadesOnOpenCritic());
    $this->getJson('/api/games/1146/review_scores')->assertJsonPath('opencritic', null);
    expect(sentTo('game/search'))->toBe(1);

    $this->travel(25)->hours();
    $this->getJson('/api/games/1145/review_scores')->assertJsonPath('opencritic', hadesOnOpenCritic());
    $this->getJson('/api/games/1146/review_scores')->assertJsonPath('opencritic', null);
    expect([sentTo('game/search'), sentTo('game/9134')])->toBe([1, 2]);

    $this->travel(31)->hours();
    $this->getJson('/api/games/1146/review_scores')->assertJsonPath('opencritic', hadesOnOpenCritic());
    expect(sentTo('game/search'))->toBe(2);
});

test('with the requests spent, OpenCritic is not called but its cached scores are served', function () {
    fakeReviewSites(['opencritic-api.p.rapidapi.com/game/9134' => openCriticGame(9134, 92.6, '2020-09-17', [
        'X-RateLimit-Requests-Remaining' => '0', 'X-RateLimit-Requests-Reset' => '3600',
    ])]);

    $this->getJson('/api/games/1145/review_scores')->assertJsonPath('opencritic', hadesOnOpenCritic());
    $this->getJson('/api/games/1145/review_scores')->assertJsonPath('opencritic', hadesOnOpenCritic());
    $this->getJson('/api/games/1146/review_scores')->assertJsonPath('opencritic', null);
    expect(sentTo('rapidapi'))->toBe(2);
});

test('an OpenCritic miss is asked again sooner around the release', function (int $releasedInDays, int $keptForHours) {
    fakeReviewSites([
        'api.igdb.com/v4/games' => igdbGame(1145, now()->addDays($releasedInDays)),
        'opencritic-api.p.rapidapi.com/game/search*' => Http::response([]),
    ]);

    $this->getJson('/api/games/1145/review_scores')->assertJsonPath('opencritic', null);
    $this->travel($keptForHours * 60 - 1)->minutes();
    $this->getJson('/api/games/1145/review_scores');
    expect(sentTo('game/search'))->toBe(1);

    $this->travel(2)->minutes();
    $this->getJson('/api/games/1145/review_scores');
    expect(sentTo('game/search'))->toBe(2);
})->with([
    'long released' => [-400, 7 * 24],
    'released last week' => [-7, 6],
    'out in three days' => [3, 6],
    'out in ten days: until a week before' => [10, 3 * 24],
    'out in a year' => [365, 7 * 24],
]);

test('reuses a matched OpenCritic id that the cache hands back as a string', function () {
    fakeReviewSites();
    Cache::put('review_scores.opencritic_id.1145', '9134');

    $this->getJson('/api/games/1145/review_scores')->assertJsonPath('opencritic', hadesOnOpenCritic());
    expect(sentTo('game/search'))->toBe(0);
});

test('keeps a match for a day, a miss for six hours and the OpenCritic id for longer', function () {
    fakeReviewSites(['backend.metacritic.com/finder/*' => metacriticSearch([])]);

    $this->getJson('/api/games/1145/review_scores')->assertJsonPath('metacritic', null)->assertJsonPath('opencritic', hadesOnOpenCritic());
    $this->getJson('/api/games/1145/review_scores')->assertJsonPath('opencritic', hadesOnOpenCritic());
    expect([sentTo('finder'), sentTo('game/search'), sentTo('game/9134')])->toBe([1, 1, 1]);

    $this->travel(7)->hours();
    $this->getJson('/api/games/1145/review_scores');
    expect([sentTo('finder'), sentTo('game/search'), sentTo('game/9134')])->toBe([2, 1, 1]);

    $this->travel(18)->hours();
    $this->getJson('/api/games/1145/review_scores')->assertJsonPath('opencritic', hadesOnOpenCritic());
    expect([sentTo('game/search'), sentTo('game/9134')])->toBe([1, 2]);
});

test('an unreachable IGDB is a 502', function (Closure $igdb) {
    Http::fake(['api.igdb.com/v4/games' => $igdb]);

    $this->getJson('/api/games/1145/review_scores')->assertStatus(502)->assertJsonPath('message', 'IGDB is temporarily unavailable.');
})->with([
    'failing' => [fn () => Http::response('', 503)],
    'timing out' => [fn () => throw new ConnectionException('timeout')],
]);

test('IGDB refusing the server its token is a 502', function () {
    Cache::flush();
    Http::fake(['id.twitch.tv/*' => Http::response('', 403)]);

    $this->getJson('/api/games/1145/review_scores')->assertStatus(502);
});

test('a game IGDB does not know is a 404', function () {
    fakeReviewSites(['api.igdb.com/v4/games' => Http::response([])]);

    $this->getJson('/api/games/1145/review_scores')->assertNotFound();
});

test('the id must be a positive integer', function (string $id) {
    $this->getJson("/api/games/{$id}/review_scores")->assertNotFound();
})->with(['0', '-1', 'abc']);
