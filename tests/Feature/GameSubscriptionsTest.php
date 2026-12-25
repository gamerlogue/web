<?php

declare(strict_types=1);

use App\Console\Commands\SyncGameSubscriptions;
use GuzzleHttp\Promise\PromiseInterface;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    config()->set('cache.default', 'array');
    config()->set('services.game_subscriptions.markets', ['IT' => 'it', 'US' => 'en']);
    config()->set('services.game_subscriptions.default_market', 'US');
    // The stores' own services on their own, unless a test configures an ITAD key.
    config()->set('services.game_subscriptions.itad.api_key', null);
    Cache::flush();
    Cache::put('igdb_cache.access_token', 'test-token');
    Http::preventStrayRequests();
});

/** @return array<string, string> */
function sigls(): array
{
    /** @var array<string, string> $sigls */
    $sigls = config('services.game_subscriptions.xbox.sigls');

    return $sigls;
}

/**
 * A sigl's body: the element describing the list, then one per product.
 *
 * @param  list<string>  $productIds
 * @return list<array<string, string>>
 */
function siglBody(array $productIds): array
{
    return array_merge(
        [['siglId' => 'x', 'title' => 'A list']],
        array_map(static fn (string $id): array => ['id' => $id], $productIds),
    );
}

/**
 * One page of a PlayStation category.
 *
 * @param  list<array{id: string, name: string}>  $products
 * @return array<string, mixed>
 */
function gridBody(array $products): array
{
    return ['data' => ['categoryGridRetrieve' => [
        'pageInfo' => ['totalCount' => count($products), 'offset' => 0, 'size' => 100, 'isLast' => true],
        'products' => $products,
    ]]];
}

function conceptPage(string $concept): PromiseInterface
{
    return Http::response('{"cache":{"concept":{"__ref":"Concept:' . $concept . '"}}}');
}

/**
 * Both stores and IGDB for one console game (`PCONSOLE`, IGDB 10) that is also in the PlayStation
 * Game Catalog (concept 777, IGDB 20). $stubs takes precedence over all of it.
 *
 * @param  array<string, mixed>  $stubs
 */
function fakeSubscriptionSources(array $stubs = []): void
{
    $sigls = sigls();

    Http::fake($stubs + [
        "catalog.gamepass.com/sigls/v2?id={$sigls['console']}*" => Http::response(siglBody(['PCONSOLE'])),
        "catalog.gamepass.com/sigls/v2?id={$sigls['pc']}*" => Http::response(siglBody(['PPC'])),
        "catalog.gamepass.com/sigls/v2?id={$sigls['ultimate']}*" => Http::response(siglBody(['PCONSOLE'])),
        "catalog.gamepass.com/sigls/v2?id={$sigls['ea_play']}*" => Http::response(siglBody(['PEA'])),
        "catalog.gamepass.com/sigls/v2?id={$sigls['premium']}*" => Http::response(siglBody(['PCONSOLE'])),
        "catalog.gamepass.com/sigls/v2?id={$sigls['essential']}*" => Http::response(siglBody(['PESSENTIAL'])),
        'web.np.playstation.com/api/graphql/*' => Http::response(gridBody([['id' => 'EP1-A', 'name' => 'Catalog Game']])),
        'store.playstation.com/*' => conceptPage('777'),
        'api.igdb.com/v4/external_games' => Http::response([
            ['uid' => 'PCONSOLE', 'game' => 10],
            ['uid' => 'PPC', 'game' => 11],
            ['uid' => 'PEA', 'game' => 12],
            ['uid' => 'PESSENTIAL', 'game' => 13],
            ['uid' => '777', 'game' => 20],
            ['uid' => '888', 'game' => 21],
            ['uid' => '999', 'game' => 30],
        ]),
        'api.igdb.com/v4/games' => Http::response([]),
    ]);
}

test('the snapshot maps every tier the stores include a game in', function () {
    fakeSubscriptionSources();

    $this->artisan('subscriptions:sync')->assertSuccessful();

    $snapshot = Cache::get(SyncGameSubscriptions::snapshotKey('US'));

    // Console and Premium, and Ultimate plays the console library.
    expect($snapshot[10])->toBe(['xbox_game_pass' => ['premium', 'ultimate']])
        // EA Play sits inside both Ultimate and PC Game Pass.
        ->and($snapshot[12])->toBe(['xbox_game_pass' => ['ultimate', 'pc']])
        ->and($snapshot[11])->toBe(['xbox_game_pass' => ['pc']])
        ->and($snapshot[13])->toBe(['xbox_game_pass' => ['essential']])
        // The Game Catalog is Extra, and Premium carries it.
        ->and($snapshot[20])->toBe(['playstation_plus' => ['extra', 'premium']]);
});

test('an Xbox product IGDB has no store id for is matched by the title the store gives it', function () {
    config()->set('services.game_subscriptions.markets', ['US' => 'en']);
    $sigls = sigls();
    fakeSubscriptionSources([
        // PUNKNOWN is in no external_games answer, so only its title can place it.
        "catalog.gamepass.com/sigls/v2?id={$sigls['pc']}*" => Http::response(siglBody(['PPC', 'PUNKNOWN'])),
        'displaycatalog.mp.microsoft.com/*' => Http::response(['Products' => [
            ['ProductId' => 'PUNKNOWN', 'LocalizedProperties' => [['ProductTitle' => 'Hollow Knight (Windows)']]],
        ]]),
        'api.igdb.com/v4/games' => Http::response([['id' => 77, 'name' => 'Hollow Knight']]),
    ]);

    $this->artisan('subscriptions:sync')->assertSuccessful();

    expect(Cache::get(SyncGameSubscriptions::snapshotKey('US'))[77])->toBe(['xbox_game_pass' => ['pc']]);
    // The title is asked for the leftovers alone, never for the products IGDB already placed.
    Http::assertSent(static fn (Request $request): bool => str_contains($request->url(), 'displaycatalog.mp.microsoft.com')
        && str_contains($request->url(), 'bigIds=PUNKNOWN')
        && ! str_contains($request->url(), 'PPC'));
});

test('an edition the store sells keeps its own IGDB game rather than the base one', function () {
    config()->set('services.game_subscriptions.markets', ['US' => 'en']);
    $sigls = sigls();
    fakeSubscriptionSources([
        "catalog.gamepass.com/sigls/v2?id={$sigls['pc']}*" => Http::response(siglBody(['PPC', 'PUNKNOWN'])),
        'displaycatalog.mp.microsoft.com/*' => Http::response(['Products' => [
            ['ProductId' => 'PUNKNOWN', 'LocalizedProperties' => [['ProductTitle' => 'Age of Empires III: Definitive Edition']]],
        ]]),
        'api.igdb.com/v4/games' => Http::response([
            ['id' => 299, 'name' => 'Age of Empires III'],
            ['id' => 110_194, 'name' => 'Age of Empires III: Definitive Edition'],
        ]),
    ]);

    $this->artisan('subscriptions:sync')->assertSuccessful();

    $snapshot = Cache::get(SyncGameSubscriptions::snapshotKey('US'));

    expect($snapshot)->toHaveKey(110_194)->and($snapshot)->not->toHaveKey(299);
});

test('an Xbox title that matches no single IGDB game is dropped', function () {
    config()->set('services.game_subscriptions.markets', ['US' => 'en']);
    $sigls = sigls();
    fakeSubscriptionSources([
        "catalog.gamepass.com/sigls/v2?id={$sigls['pc']}*" => Http::response(siglBody(['PPC', 'PUNKNOWN'])),
        'displaycatalog.mp.microsoft.com/*' => Http::response(['Products' => [
            ['ProductId' => 'PUNKNOWN', 'LocalizedProperties' => [['ProductTitle' => 'Doom']]],
        ]]),
        // Two games of the same title: which one the store means is unknown, so neither is taken.
        'api.igdb.com/v4/games' => Http::response([['id' => 77, 'name' => 'Doom'], ['id' => 78, 'name' => 'DOOM']]),
    ]);

    $this->artisan('subscriptions:sync')->assertSuccessful();

    expect(Cache::get(SyncGameSubscriptions::snapshotKey('US')))->not->toHaveKey(77)
        ->and(Cache::get(SyncGameSubscriptions::snapshotKey('US')))->not->toHaveKey(78);
});

test('a game only in the Classics Catalog is Premium but not Extra', function () {
    fakeSubscriptionSources([
        'web.np.playstation.com/api/graphql/*' => Http::sequence()
            // The Game Catalog then the Classics Catalog, for each of the two markets.
            ->push(gridBody([['id' => 'EP1-A', 'name' => 'Catalog Game']]))
            ->push(gridBody([['id' => 'EP1-B', 'name' => 'Classic Game']]))
            ->push(gridBody([['id' => 'EP1-A', 'name' => 'Catalog Game']]))
            ->push(gridBody([['id' => 'EP1-B', 'name' => 'Classic Game']])),
        'store.playstation.com/*EP1-A*' => conceptPage('777'),
        'store.playstation.com/*EP1-B*' => conceptPage('888'),
    ]);

    $this->artisan('subscriptions:sync')->assertSuccessful();

    $snapshot = Cache::get(SyncGameSubscriptions::snapshotKey('IT'));

    expect($snapshot[20]['playstation_plus'])->toBe(['extra', 'premium'])
        ->and($snapshot[21]['playstation_plus'])->toBe(['premium']);
});

test('a failing list keeps that service\'s previous snapshot and leaves the other alone', function () {
    config()->set('services.game_subscriptions.markets', ['US' => 'en']);
    $sigls = sigls();
    fakeSubscriptionSources([
        "catalog.gamepass.com/sigls/v2?id={$sigls['console']}*" => Http::sequence()
            ->push(siglBody(['PCONSOLE']))
            ->pushStatus(503),
        'web.np.playstation.com/api/graphql/*' => Http::sequence()
            ->push(gridBody([['id' => 'EP1-A', 'name' => 'Catalog Game']]))
            ->push(gridBody([['id' => 'EP1-A', 'name' => 'Catalog Game']]))
            ->push(gridBody([['id' => 'EP1-C', 'name' => 'New Game']]))
            ->push(gridBody([['id' => 'EP1-C', 'name' => 'New Game']])),
        'store.playstation.com/*EP1-A*' => conceptPage('777'),
        'store.playstation.com/*EP1-C*' => conceptPage('999'),
    ]);

    $this->artisan('subscriptions:sync')->assertSuccessful();
    $this->artisan('subscriptions:sync')->assertSuccessful();

    $snapshot = Cache::get(SyncGameSubscriptions::snapshotKey('US'));

    // Game Pass untouched by the failure, PlayStation Plus rebuilt around the new game.
    expect($snapshot[10]['xbox_game_pass'])->toBe(['premium', 'ultimate'])
        ->and($snapshot[30]['playstation_plus'])->toBe(['extra', 'premium'])
        ->and($snapshot)->not->toHaveKey(20);
});

test('an empty list is treated as a failing one', function () {
    config()->set('services.game_subscriptions.markets', ['US' => 'en']);
    $sigls = sigls();
    fakeSubscriptionSources([
        "catalog.gamepass.com/sigls/v2?id={$sigls['essential']}*" => Http::sequence()
            ->push(siglBody(['PESSENTIAL']))
            ->push(siglBody([])),
    ]);

    $this->artisan('subscriptions:sync')->assertSuccessful();
    $this->artisan('subscriptions:sync')->assertSuccessful();

    expect(Cache::get(SyncGameSubscriptions::snapshotKey('US'))[13]['xbox_game_pass'])->toBe(['essential']);
});

test('the stores are asked in the market language and never by the request', function () {
    fakeSubscriptionSources();

    $this->artisan('subscriptions:sync')->assertSuccessful();

    Http::assertSent(static fn (Request $request): bool => str_contains($request->url(), 'catalog.gamepass.com')
        && str_contains($request->url(), 'language=it-it')
        && str_contains($request->url(), 'market=IT'));
    Http::assertSent(static fn (Request $request): bool => str_contains($request->url(), 'web.np.playstation.com')
        && $request->header('x-psn-store-locale-override') === ['it-IT']
        && $request->header('content-type') === ['application/json']);
});

test('a product page is read on its own market storefront, where that market sells it', function () {
    config()->set('services.game_subscriptions.markets', ['IT' => 'it']);
    fakeSubscriptionSources();

    $this->artisan('subscriptions:sync')->assertSuccessful();

    // On en-us a European product answers a redirect instead of its page, and its concept is lost.
    Http::assertSent(static fn (Request $request): bool => $request->url() === 'https://store.playstation.com/it-it/product/EP1-A');
    Http::assertNotSent(static fn (Request $request): bool => str_contains($request->url(), 'store.playstation.com/en-us/'));
});

test('answers the services of the requested market, to guests', function () {
    Cache::forever(SyncGameSubscriptions::snapshotKey('IT'), [
        1145 => ['xbox_game_pass' => ['premium', 'ultimate', 'pc'], 'playstation_plus' => ['extra', 'premium']],
    ]);

    $this->getJson('/api/games/1145/subscriptions?market=it')
        ->assertOk()
        ->assertExactJson([
            ['service' => 'xbox_game_pass', 'tiers' => ['premium', 'ultimate', 'pc']],
            ['service' => 'playstation_plus', 'tiers' => ['extra', 'premium']],
        ]);
});

test('a game in no service, and a market with no snapshot, are both an empty array', function () {
    Cache::forever(SyncGameSubscriptions::snapshotKey('US'), [1145 => ['xbox_game_pass' => ['ultimate']]]);

    $this->getJson('/api/games/999/subscriptions')->assertOk()->assertExactJson([]);
    $this->getJson('/api/games/1145/subscriptions?market=IT')->assertOk()->assertExactJson([]);
});

test('a market outside the configured list falls back to the default one', function () {
    Cache::forever(SyncGameSubscriptions::snapshotKey('US'), [1145 => ['xbox_game_pass' => ['ultimate']]]);

    foreach (['DE', '', 'nonsense', null] as $market) {
        $this->getJson('/api/games/1145/subscriptions' . ($market === null ? '' : "?market={$market}"))
            ->assertOk()
            ->assertExactJson([['service' => 'xbox_game_pass', 'tiers' => ['ultimate']]]);
    }
});

/**
 * IGDB knowing one Steam entry for game 1145, ITAD resolving it, and ITAD answering $subs.
 *
 * @param  list<array{id: int, name: string, leaving: string|null}>  $subs
 * @param  array<string, mixed>  $stubs
 */
function fakeItad(array $subs, array $stubs = []): void
{
    config()->set('services.game_subscriptions.itad.api_key', 'test-key');

    Http::fake($stubs + [
        'api.igdb.com/v4/external_games' => Http::response([['uid' => '1145360', 'game' => 1145]]),
        'api.isthereanydeal.com/lookup/id/shop/61/v1*' => Http::response(['app/1145360' => '018d937f-0000-7000-8000-000000000001']),
        'api.isthereanydeal.com/games/subs/v1*' => Http::response([
            ['id' => '018d937f-0000-7000-8000-000000000001', 'subs' => $subs],
        ]),
    ]);
}

test('adds the Ubisoft+ and EA Play tiers IsThereAnyDeal reports', function () {
    Cache::forever(SyncGameSubscriptions::snapshotKey('US'), [1145 => ['xbox_game_pass' => ['ultimate']]]);
    fakeItad([
        ['id' => 1, 'name' => 'Prime Gaming', 'leaving' => null],
        ['id' => 6, 'name' => 'Game Pass', 'leaving' => null],
        ['id' => 9, 'name' => 'Ubisoft+ Classics', 'leaving' => null],
        ['id' => 4, 'name' => 'EA Play', 'leaving' => '2026-02-26T18:00:00+00:00'],
    ]);

    $this->getJson('/api/games/1145/subscriptions')
        ->assertOk()
        ->assertExactJson([
            ['service' => 'xbox_game_pass', 'tiers' => ['ultimate']],
            // Premium carries Classics, and Pro carries Play.
            ['service' => 'ubisoft_plus', 'tiers' => ['classics', 'premium']],
            ['service' => 'ea_play', 'tiers' => ['play', 'pro']],
        ]);

    Http::assertSent(static fn (Request $request): bool => str_contains($request->url(), 'games/subs/v1')
        && str_contains($request->url(), 'country=US')
        && $request->header('ITAD-API-Key') === ['test-key']
        && $request->data() === ['018d937f-0000-7000-8000-000000000001']);
});

test('a game only in the dearer tier does not gain the cheaper one', function () {
    fakeItad([
        ['id' => 10, 'name' => 'Ubisoft+ Premium', 'leaving' => null],
        ['id' => 5, 'name' => 'EA Play Pro', 'leaving' => null],
    ]);

    $this->getJson('/api/games/1145/subscriptions')
        ->assertOk()
        ->assertExactJson([
            ['service' => 'ubisoft_plus', 'tiers' => ['premium']],
            ['service' => 'ea_play', 'tiers' => ['pro']],
        ]);
});

test('the ITAD answer is kept for the next request', function () {
    fakeItad([['id' => 9, 'name' => 'Ubisoft+ Classics', 'leaving' => null]]);

    $this->getJson('/api/games/1145/subscriptions')->assertOk()->assertJsonPath('0.service', 'ubisoft_plus');
    $this->getJson('/api/games/1145/subscriptions')->assertOk()->assertJsonPath('0.service', 'ubisoft_plus');

    // One IGDB and two ITAD calls for the first request, nothing for the second.
    Http::assertSentCount(3);
});

test('a failing ITAD leaves the stores answer alone', function () {
    Cache::forever(SyncGameSubscriptions::snapshotKey('US'), [1145 => ['playstation_plus' => ['extra', 'premium']]]);
    fakeItad([], ['api.isthereanydeal.com/*' => Http::response('', 503)]);

    $this->getJson('/api/games/1145/subscriptions')
        ->assertOk()
        ->assertExactJson([['service' => 'playstation_plus', 'tiers' => ['extra', 'premium']]]);
});

test('IGDB refusing the server its token leaves the stores answer alone, and is asked again', function () {
    Cache::forget('igdb_cache.access_token');
    Cache::forever(SyncGameSubscriptions::snapshotKey('US'), [1145 => ['xbox_game_pass' => ['ultimate']]]);
    fakeItad([['id' => 1, 'name' => 'EA Play Pro', 'leaving' => null]], [
        'id.twitch.tv/*' => Http::sequence()->push('', 503)->push(['access_token' => 'test-token', 'expires_in' => 3600]),
    ]);

    $this->getJson('/api/games/1145/subscriptions')
        ->assertOk()
        ->assertExactJson([['service' => 'xbox_game_pass', 'tiers' => ['ultimate']]]);
    $this->getJson('/api/games/1145/subscriptions')->assertOk()->assertJsonPath('1.service', 'ea_play');
});

test('without a key ITAD is never called', function () {
    Cache::forever(SyncGameSubscriptions::snapshotKey('US'), [1145 => ['xbox_game_pass' => ['ultimate']]]);

    $this->getJson('/api/games/1145/subscriptions')
        ->assertOk()
        ->assertExactJson([['service' => 'xbox_game_pass', 'tiers' => ['ultimate']]]);

    Http::assertNothingSent();
});

test('a game ITAD cannot resolve adds nothing', function () {
    fakeItad([], ['api.isthereanydeal.com/lookup/id/shop/61/v1*' => Http::response(['app/1145360' => null])]);

    $this->getJson('/api/games/1145/subscriptions')->assertOk()->assertExactJson([]);

    Http::assertNotSent(static fn (Request $request): bool => str_contains($request->url(), 'games/subs/v1'));
});
