<?php

declare(strict_types=1);

namespace App\Traits;

use Carbon\CarbonInterface;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Str;
use MariusGelez\IGDBLaravel\Exceptions\AuthenticationException;
use MariusGelez\IGDBLaravel\Models\Game;

/**
 * Matches an IGDB game to a third-party site's by name and first release year (CONTRACTS.md,
 * "Review site scores" and "Site times to beat").
 */
trait MatchesGameSites
{
    /** Metacritic and HowLongToBeat answer browsers only. */
    private const string USER_AGENT = 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36';

    /**
     * The name and first release date to match by. Without them there is nothing to look up: 404
     * for a game IGDB does not know, 502 when IGDB cannot be asked.
     *
     * @return array{string, CarbonInterface|null}
     */
    private static function igdbGame(int $igdbId): array
    {
        try {
            $game = Game::select(['name', 'first_release_date'])->find($igdbId);
            // The IGDB builder does not declare what its HTTP client throws.
            // @phpstan-ignore catch.neverThrown, catch.neverThrown, catch.neverThrown
        } catch (AuthenticationException|ConnectionException|RequestException $exception) {
            report($exception);
            abort(502, 'IGDB is temporarily unavailable.');
        }
        abort_if($game === null, 404);

        return [(string) $game->getAttribute('name'), $game->getAttribute('first_release_date')];
    }

    /**
     * @param  array<array-key, array{title: string, year: int|null}>  $candidates
     * @return array-key|null the key of the only candidate with the same title and, when IGDB has a
     *                        release year, released within one year of it; null when that leaves
     *                        none or more than one. The year holds for a single candidate too: a site
     *                        listing only the remake of a same-named game must not lend it its scores.
     */
    private static function pick(array $candidates, string $name, ?int $year): int|string|null
    {
        $matches = collect($candidates)->filter(static fn (array $candidate): bool => self::sameTitle($candidate['title'], $name)
            && ($year === null || ($candidate['year'] !== null && abs($candidate['year'] - $year) <= 1)));

        return $matches->count() === 1 ? $matches->keys()->first() : null;
    }

    private static function sameTitle(string $title, string $name): bool
    {
        $normalize = static fn (string $value): string => (string) preg_replace('/[^a-z0-9]/', '', Str::lower(Str::ascii((string) preg_replace('/[™®©℠]/u', '', $value))));
        $normalized = $normalize($title);

        return $normalized !== '' && $normalized === $normalize($name);
    }
}
