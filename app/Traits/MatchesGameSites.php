<?php

declare(strict_types=1);

namespace App\Traits;

use App\Exceptions\QuotaExhaustedException;
use Carbon\CarbonImmutable;
use Closure;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/**
 * Looks an IGDB game up on a third-party site by name and first release year, and caches the
 * answer per site and game (CONTRACTS.md, "Review site scores" and "Site times to beat").
 */
trait MatchesGameSites
{
    /** Metacritic and HowLongToBeat answer browsers only. */
    private const string USER_AGENT = 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36';

    private const int HIT_TTL = 86_400;

    private const int MISS_TTL = 21_600;

    private const int MAX_RETRY_AFTER = 3_600;

    /**
     * A match is kept for a day, a miss for $missTtl. A timeout, a 5xx, a 429 or a spent quota is
     * not kept: the next request tries again, after the Retry-After of a 429 that has one.
     *
     * @template TResult of array
     *
     * @param  Closure(): (TResult|null)  $lookup
     * @return TResult|null
     */
    private function cached(string $site, int $igdbId, int $missTtl, Closure $lookup): ?array
    {
        $key = "review_scores.{$site}.{$igdbId}";
        $cached = Cache::get($key);
        if (is_array($cached)) {
            return $cached['scores'];
        }
        $throttledKey = "review_scores.{$site}.throttled";
        if (Cache::has($throttledKey)) {
            return null;
        }

        try {
            $scores = $lookup();
        } catch (QuotaExhaustedException) {
            return null;
        } catch (ConnectionException|RequestException $exception) {
            Log::warning('Review site lookup failed', ['site' => $site, 'igdb_id' => $igdbId, 'exception' => $exception]);
            $transient = $exception instanceof ConnectionException
                || $exception->response->serverError()
                || $exception->response->tooManyRequests();
            if ($exception instanceof RequestException && $exception->response->tooManyRequests() && $exception->response->hasHeader('Retry-After')) {
                $retryAfter = self::parseRetryAfter($exception->response->header('Retry-After'));
                if ($retryAfter !== null) {
                    Cache::put($throttledKey, true, $retryAfter);
                }
            }
            if (! $transient) {
                Cache::put($key, ['scores' => null], $missTtl);
            }

            return null;
        }

        // Wrapped so that a cached miss is told apart from no entry at all.
        Cache::put($key, ['scores' => $scores], $scores === null ? $missTtl : self::HIT_TTL);

        return $scores;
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

    /**
     * Parses a Retry-After header (delta-seconds or HTTP-date), clamped to [1, MAX_RETRY_AFTER].
     */
    private static function parseRetryAfter(string $header): ?int
    {
        $trimmed = trim($header);
        if ($trimmed === '') {
            return null;
        }

        if (ctype_digit($trimmed)) {
            $seconds = (int) $trimmed;

            return $seconds > 0 ? min($seconds, self::MAX_RETRY_AFTER) : null;
        }

        try {
            $seconds = (int) ceil(now()->diffInSeconds(CarbonImmutable::parse($trimmed), false));

            return $seconds > 0 ? min($seconds, self::MAX_RETRY_AFTER) : null;
        } catch (Throwable) {
            return null;
        }
    }
}
