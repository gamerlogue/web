<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Console\Commands\SyncGameSubscriptions;
use App\Traits\CachesSiteLookups;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use MariusGelez\IGDBLaravel\Builder;

/**
 * The subscription services a game is included with in a market (see CONTRACTS.md).
 *
 * Game Pass and PlayStation Plus come from the snapshot SyncGameSubscriptions rebuilds daily, so a
 * request never calls those stores: a game in neither, and a market with no snapshot yet, are both
 * the empty array. Ubisoft+ and EA Play publish no catalogue, and IsThereAnyDeal answers per game
 * rather than per catalogue, so those two are looked up on the first request for a game and cached
 * like the review scores.
 *
 * @phpstan-type Snapshot array<int, array<string, list<string>>>
 */
class GameSubscriptionsController
{
    use CachesSiteLookups;

    /** IGDB's external_game_source for Steam, which is how ITAD finds a game. */
    private const int STEAM_SOURCE = 1;

    /** ITAD takes at most 200 game ids per request; a game never has that many Steam entries. */
    private const int ITAD_BATCH = 200;

    public function __invoke(Request $request, int $igdbId): JsonResponse
    {
        $market = SyncGameSubscriptions::market($request->query('market'));
        /** @var Snapshot $snapshot */
        $snapshot = Cache::get(SyncGameSubscriptions::snapshotKey($market), []);
        $services = ($snapshot[$igdbId] ?? []) + $this->pcSubscriptions($igdbId, $market);

        $included = [];
        foreach (array_keys(SyncGameSubscriptions::TIERS) as $service) {
            $tiers = $services[$service] ?? [];
            if ($tiers !== []) {
                $included[] = ['service' => $service, 'tiers' => $tiers];
            }
        }

        return response()->json($included);
    }

    /**
     * @return array<string, list<string>> empty when there is no ITAD key, or when ITAD cannot be
     *                                     reached: the stores' own services answer either way
     */
    private function pcSubscriptions(int $igdbId, string $market): array
    {
        if (blank(config('services.game_subscriptions.itad.api_key'))) {
            Log::debug('No IsThereAnyDeal key: leaving the PC subscriptions out', ['igdb_id' => $igdbId]);

            return [];
        }

        return $this->cached("itad.{$market}", $igdbId, self::MISS_TTL, fn (): ?array => $this->itad($igdbId, $market)) ?? [];
    }

    /**
     * ITAD is keyed by its own game id, which it resolves from a shop's: IGDB's Steam entries are
     * the way in, so a game Steam does not sell is unknown to this source.
     *
     * @return array<string, list<string>>|null null when IGDB knows no Steam id yet, so that the
     *                                          answer is retried sooner than a settled one
     *
     * @throws ConnectionException
     * @throws RequestException
     */
    private function itad(int $igdbId, string $market): ?array
    {
        $shopIds = $this->steamShopIds($igdbId);
        if ($shopIds === []) {
            return null;
        }

        $shop = (int) config('services.game_subscriptions.itad.steam_shop_id');
        // Unmatched shop ids come back as null; the rest are ITAD's own game ids.
        /** @var iterable<array-key, mixed> $lookup */
        $lookup = $this->itadRequest()->post("/lookup/id/shop/{$shop}/v1", $shopIds)->throw()->json();
        $gameIds = collect($lookup)
            ->filter(static fn (mixed $gameId): bool => is_string($gameId) && $gameId !== '')
            ->unique()
            ->take(self::ITAD_BATCH)
            ->values()
            ->all();
        if ($gameIds === []) {
            return [];
        }

        $subscriptions = $this->itadRequest()
            ->withQueryParameters(['country' => $market])
            ->post('/games/subs/v1', $gameIds)
            ->throw()
            ->collect()
            ->flatMap(static fn (mixed $game): array => is_array($game) && is_array($game['subs'] ?? null) ? $game['subs'] : []);

        /** @var array<string, array{service: string, tiers: list<string>}> $known */
        $known = (array) config('services.game_subscriptions.itad.subscriptions');
        $found = [];
        foreach ($subscriptions as $subscription) {
            $name = is_array($subscription) && is_string($subscription['name'] ?? null) ? $subscription['name'] : '';
            $mapped = $known[$name] ?? null;
            if ($mapped === null) {
                continue;
            }
            foreach ($mapped['tiers'] as $tier) {
                $found[$mapped['service']][$tier] = true;
            }
        }

        $ordered = [];
        foreach ($found as $service => $tiers) {
            $ordered[$service] = array_values(array_filter(
                SyncGameSubscriptions::TIERS[$service],
                static fn (string $tier): bool => isset($tiers[$tier]),
            ));
        }

        return $ordered;
    }

    /**
     * @return list<string> the game's Steam entries as ITAD names them, `app/<appid>`
     */
    private function steamShopIds(int $igdbId): array
    {
        /** @var iterable<array-key, array<string, mixed>> $externals */
        $externals = (new Builder('external_games'))
            ->select(['uid'])
            ->where('external_game_source', self::STEAM_SOURCE)
            ->where('game', $igdbId)
            ->limit(50)
            ->get();

        return collect($externals)
            ->pluck('uid')
            ->filter(static fn (mixed $uid): bool => is_string($uid) && ctype_digit($uid))
            ->map(static fn (string $uid): string => 'app/' . $uid)
            ->unique()
            ->values()
            ->all();
    }

    private function itadRequest(): PendingRequest
    {
        return Http::baseUrl((string) config('services.game_subscriptions.itad.base_url'))
            ->withHeaders(['ITAD-API-Key' => (string) config('services.game_subscriptions.itad.api_key')])
            ->acceptJson()
            ->timeout(5);
    }
}
