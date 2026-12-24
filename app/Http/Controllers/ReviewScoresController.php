<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exceptions\QuotaExhaustedException;
use App\Exceptions\UnexpectedResponseException;
use App\Traits\CachesSiteLookups;
use App\Traits\MatchesGameSites;
use Carbon\CarbonInterface;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use MariusGelez\IGDBLaravel\Models\Game;
use Psr\Http\Message\ResponseInterface;

/**
 * A game's Metacritic and OpenCritic scores, matched by the IGDB name and first release year (see
 * CONTRACTS.md). Each site is looked up and cached on its own, so one failing never fails the other.
 *
 * ponytail: the two sites run one after the other; only the requests within a site are pooled.
 * FrankenPHP has no Octane::concurrently and the process Concurrency driver boots the whole app per
 * task. Chain Http::async() promises if the uncached latency ever matters.
 *
 * @phpstan-type Score array{score: int, count: int, url: string}
 * @phpstan-type SiteScores array{critics: Score|null, users: Score|null}
 */
class ReviewScoresController
{
    use CachesSiteLookups;
    use MatchesGameSites;

    private const string METACRITIC = 'https://backend.metacritic.com';

    private const string OPENCRITIC_HOST = 'opencritic-api.p.rapidapi.com';

    /** Away from release a missing game rarely appears: misses then cost the free plan's 25 daily searches for nothing. */
    private const int OPENCRITIC_MISS_TTL = 7 * 86_400;

    /** A name matched to an OpenCritic id does not change: keeping it spares the free plan's few daily searches. */
    private const int OPENCRITIC_ID_TTL = 30 * 86_400;

    /** The free plan's two daily quotas, as RapidAPI names them in its X-RateLimit-* headers. */
    private const array OPENCRITIC_QUOTAS = ['Requests', 'Searches'];

    public function __invoke(int $igdbId): JsonResponse
    {
        $game = Game::select(['name', 'first_release_date'])->find($igdbId);
        abort_if($game === null, 404);

        $name = (string) $game->name;
        /** @var CarbonInterface|null $released */
        $released = $game->first_release_date;
        $year = $released?->year;

        return response()->json([
            'metacritic' => $this->cached('metacritic', $igdbId, self::MISS_TTL, fn (): ?array => $this->metacritic($name, $year)),
            'opencritic' => filled(config('services.opencritic.rapidapi_key'))
                ? $this->cached('opencritic', $igdbId, self::openCriticMissTtl($released), fn (): ?array => $this->openCritic($igdbId, $name, $year))
                : null,
        ]);
    }

    /**
     * Reviews, and often the OpenCritic page itself, arrive from a week before release to a month
     * after: a miss in that window is retried within hours, otherwise within a week, but never past
     * the window's start. Without a release date a game is far from it as far as anyone knows.
     */
    private static function openCriticMissTtl(?CarbonInterface $released): int
    {
        if ($released === null) {
            return self::OPENCRITIC_MISS_TTL;
        }
        $opens = $released->copy()->subWeek();
        $now = now();
        if ($now->between($opens, $released->copy()->addMonth())) {
            return self::MISS_TTL;
        }

        return $now->isBefore($opens)
            ? (int) max(self::MISS_TTL, min(self::OPENCRITIC_MISS_TTL, $now->diffInSeconds($opens)))
            : self::OPENCRITIC_MISS_TTL;
    }

    /**
     * @return SiteScores|null
     *
     * @throws ConnectionException
     * @throws RequestException
     * @throws UnexpectedResponseException
     */
    private function metacritic(string $name, ?int $year): ?array
    {
        $items = $this->metacriticRequest(self::http())
            ->get('/finder/metacritic/search/' . rawurlencode($name) . '/web', ['mcoTypeId' => 13])
            ->throw()
            ->collect('data.items')
            ->where('type', 'game-title')
            ->map(static fn (mixed $item): array => [
                'title' => (string) self::field($item, 'title'),
                'year' => is_numeric($item['premiereYear'] ?? null) ? (int) $item['premiereYear'] : null,
                'slug' => (string) self::field($item, 'slug'),
            ]);
        $match = self::pick($items->all(), $name, $year);
        if ($match === null) {
            return null;
        }
        $slug = $items[$match]['slug'];

        // The product is the document's first criticScoreSummary: the one across every platform.
        $product = $this->metacriticRequest(self::http())
            ->get("/composer/metacritic/pages/games/{$slug}/web")
            ->throw()
            ->collect('components')
            ->firstWhere('meta.componentName', 'product');
        $critics = data_get($product, 'data.item.criticScoreSummary');

        // The user stats without a platform are the lead platform's only, and Metacritic has no
        // aggregate across platforms: this one weighs each platform's average by its ratings.
        $platforms = array_map(
            static fn (mixed $platform): string => (string) self::field($platform, 'slug'),
            data_get($product, 'data.item.platforms.*', []),
        );
        $platformStats = collect(self::successful(Http::pool(fn (Pool $pool): array => array_map(
            fn (string $platform): mixed => $this->metacriticRequest($pool)->get("/reviews/metacritic/user/games/{$slug}/platform/{$platform}/stats/web"),
            $platforms,
        ))))
            ->map(static fn (Response $response): mixed => $response->json('data.item'))
            ->filter(static fn (mixed $stats): bool => is_array($stats) && is_numeric($stats['score'] ?? null) && ($stats['reviewCount'] ?? 0) > 0);
        $userCount = (int) $platformStats->sum('reviewCount');

        return [
            'critics' => is_numeric($critics['score'] ?? null) && ($critics['reviewCount'] ?? 0) > 0 ? [
                'score' => (int) $critics['score'],
                'count' => (int) $critics['reviewCount'],
                'url' => "https://www.metacritic.com/game/{$slug}/critic-reviews/",
            ] : null,
            'users' => $userCount > 0 ? [
                'score' => (int) round($platformStats->sum(static fn (array $stats): float => $stats['score'] * $stats['reviewCount']) / $userCount * 10),
                'count' => $userCount,
                'url' => "https://www.metacritic.com/game/{$slug}/user-reviews/",
            ] : null,
        ];
    }

    /**
     * @return SiteScores|null
     *
     * @throws ConnectionException
     * @throws RequestException
     * @throws QuotaExhaustedException
     * @throws UnexpectedResponseException
     */
    private function openCritic(int $igdbId, string $name, ?int $year): ?array
    {
        self::ensureOpenCriticQuota('Requests');
        $idKey = "review_scores.opencritic_id.{$igdbId}";
        $id = Cache::get($idKey);

        // Redis stores integers unserialized: the id comes back as a string there.
        if (is_numeric($id)) {
            $game = $this->openCriticRequest(self::http())->get("game/{$id}")->throw()->json();
        } else {
            // With the searches spent a game already matched still gets its scores: only new ones wait.
            self::ensureOpenCriticQuota('Searches');
            $candidates = $this->openCriticRequest(self::http())
                ->get('game/search', ['criteria' => $name])
                ->throw()
                ->collect()
                ->filter(static fn (mixed $result): bool => self::sameTitle((string) self::field($result, 'name'), $name));
            // Search results carry no release date: only the details tell same-named games apart.
            $details = collect(self::successful(Http::pool(fn (Pool $pool): array => $candidates
                ->map(fn (array $result): mixed => $this->openCriticRequest($pool)->get('game/' . self::field($result, 'id')))
                ->all())))
                ->map(static fn (Response $response): array => [
                    'title' => (string) $response->json('name'),
                    'year' => $response->json('firstReleaseDate') === null ? null : Carbon::parse(self::field($response->json(), 'firstReleaseDate'))->year,
                    'game' => $response->json(),
                ]);
            $match = self::pick($details->all(), $name, $year);
            if ($match === null) {
                return null;
            }
            $game = $details[$match]['game'];
            Cache::put($idKey, (int) self::field($game, 'id'), self::OPENCRITIC_ID_TTL);
        }

        $score = $game['topCriticScore'] ?? -1;

        return [
            'critics' => is_numeric($score) && $score >= 0 ? [
                'score' => (int) round($score),
                // The reviews behind the Top Critic Average, not every review.
                'count' => (int) ($game['numTopCriticReviews'] ?? 0),
                'url' => self::field($game, 'url') . '/reviews',
            ] : null,
            // OpenCritic publishes no player average.
            'users' => null,
        ];
    }

    /**
     * Pooled requests never throw: a failure comes back in place of its response.
     *
     * @param  array<array-key, Response|ConnectionException>  $responses
     * @return array<array-key, Response>
     *
     * @throws ConnectionException
     * @throws RequestException
     */
    private static function successful(array $responses): array
    {
        foreach ($responses as $response) {
            if ($response instanceof ConnectionException) {
                throw $response;
            }
            $response->throw();
        }

        /** @var array<array-key, Response> $responses */
        return $responses;
    }

    private static function http(): Factory
    {
        return Http::getFacadeRoot();
    }

    private function metacriticRequest(Pool|Factory $http): PendingRequest
    {
        return $http->baseUrl(self::METACRITIC)->withUserAgent(self::USER_AGENT)->acceptJson()->timeout(5);
    }

    private function openCriticRequest(Pool|Factory $http): PendingRequest
    {
        return $http->baseUrl('https://' . self::OPENCRITIC_HOST)
            ->withHeaders([
                'X-RapidAPI-Key' => (string) config('services.opencritic.rapidapi_key'),
                'X-RapidAPI-Host' => self::OPENCRITIC_HOST,
            ])
            ->acceptJson()
            ->timeout(5)
            // Every response tells what is left of each quota: stop at zero rather than earn 429s.
            ->withResponseMiddleware(static function (ResponseInterface $response): ResponseInterface {
                foreach (self::OPENCRITIC_QUOTAS as $quota) {
                    if ($response->getHeaderLine("X-RateLimit-{$quota}-Remaining") === '0') {
                        Cache::put(self::openCriticQuotaKey($quota), true, max(60, (int) $response->getHeaderLine("X-RateLimit-{$quota}-Reset")));
                    }
                }

                return $response;
            });
    }

    /**
     * @throws QuotaExhaustedException
     */
    private static function ensureOpenCriticQuota(string $quota): void
    {
        if (Cache::has(self::openCriticQuotaKey($quota))) {
            throw new QuotaExhaustedException("OpenCritic {$quota} quota spent.");
        }
    }

    private static function openCriticQuotaKey(string $quota): string
    {
        return 'review_scores.opencritic.' . Str::lower($quota) . '_spent';
    }
}
