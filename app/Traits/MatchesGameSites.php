<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Support\Str;

/**
 * Matches an IGDB game to a third-party site's by name and first release year (CONTRACTS.md,
 * "Review site scores" and "Site times to beat").
 */
trait MatchesGameSites
{
    /** Metacritic and HowLongToBeat answer browsers only. */
    private const string USER_AGENT = 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36';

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
