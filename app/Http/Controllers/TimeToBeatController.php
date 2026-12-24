<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exceptions\UnexpectedResponseException;
use App\Traits\CachesSiteLookups;
use App\Traits\MatchesGameSites;
use Carbon\CarbonInterface;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use MariusGelez\IGDBLaravel\Models\Game;

/**
 * A game's HowLongToBeat averages, matched like the review scores (see CONTRACTS.md).
 *
 * HLTB has no public API: this calls the site's own search, which wants a token its page fetches
 * first. Unofficial and against the site's will, so it can break with any HLTB deploy; a failure is
 * `null`, never an error.
 *
 * ponytail: a fresh token per lookup, one extra request on a cache miss only. Keep it in the cache
 * and refresh on 403 if HLTB starts rate-limiting the init call.
 *
 * @phpstan-type Times array{main: int|null, main_extra: int|null, completionist: int|null}
 */
class TimeToBeatController
{
    use CachesSiteLookups;
    use MatchesGameSites;

    private const string HLTB = 'https://howlongtobeat.com';

    public function __invoke(int $igdbId): JsonResponse
    {
        $game = Game::select(['name', 'first_release_date'])->find($igdbId);
        abort_if($game === null, 404);

        $name = (string) $game->name;
        /** @var CarbonInterface|null $released */
        $released = $game->first_release_date;

        return response()->json([
            'howlongtobeat' => $this->cached('howlongtobeat', $igdbId, self::MISS_TTL, fn (): ?array => $this->howLongToBeat($name, $released?->year)),
        ]);
    }

    /**
     * @return Times|null
     *
     * @throws ConnectionException
     * @throws RequestException
     * @throws UnexpectedResponseException
     */
    private function howLongToBeat(string $name, ?int $year): ?array
    {
        $token = (string) $this->request()->get('/api/search/site/init', ['t' => now()->getTimestampMs()])->throw()->json('token');

        $games = $this->request()
            ->withHeaders(['x-auth-token' => $token])
            ->post('/api/search/site', self::searchBody($name))
            ->throw()
            ->collect('data')
            ->map(static fn (mixed $game): array => [
                'title' => (string) self::field($game, 'game_name'),
                // 0 when HLTB has no release year.
                'year' => ($game['release_world'] ?? 0) > 0 ? (int) $game['release_world'] : null,
                'game' => $game,
            ]);
        $match = self::pick($games->all(), $name, $year);
        if ($match === null) {
            return null;
        }
        $game = $games[$match]['game'];
        // Seconds; 0 means nobody submitted that time.
        $seconds = static fn (string $field): ?int => ($game[$field] ?? 0) > 0 ? (int) $game[$field] : null;

        return [
            'main' => $seconds('comp_main'),
            'main_extra' => $seconds('comp_plus'),
            'completionist' => $seconds('comp_100'),
        ];
    }

    /**
     * The body HLTB's own search page sends, with its default options.
     *
     * @return array<string, mixed>
     */
    private static function searchBody(string $name): array
    {
        $anything = ['mode' => 'include', 'values' => []];

        return [
            'searchType' => 'games',
            'searchTerms' => explode(' ', trim($name)),
            'searchPage' => 1,
            'size' => 20,
            'searchOptions' => [
                'games' => [
                    'userId' => 0,
                    'platform' => $anything,
                    'sortCategory' => 'popular',
                    'rangeCategory' => 'main',
                    'rangeTime' => ['min' => null, 'max' => null],
                    'gameplay' => ['perspective' => $anything, 'flow' => $anything, 'genre' => $anything],
                    'year' => $anything,
                    'modifier' => '',
                ],
                'users' => ['sortCategory' => 'postcount'],
                'lists' => ['sortCategory' => 'follows'],
                'filter' => '',
                'sort' => 0,
                'randomizer' => 0,
            ],
            'useCache' => true,
        ];
    }

    private function request(): PendingRequest
    {
        return Http::baseUrl(self::HLTB)
            ->withUserAgent(self::USER_AGENT)
            ->withHeaders(['Referer' => self::HLTB . '/', 'Origin' => self::HLTB])
            ->acceptJson()
            ->timeout(5);
    }
}
