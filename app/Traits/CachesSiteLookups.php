<?php

declare(strict_types=1);

namespace App\Traits;

use App\Exceptions\QuotaExhaustedException;
use App\Exceptions\UnexpectedResponseException;
use Carbon\CarbonImmutable;
use Carbon\Exceptions\InvalidFormatException;
use Closure;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use MariusGelez\IGDBLaravel\Exceptions\AuthenticationException;
use Throwable;

/**
 * Caches what a third-party site answers about an IGDB game, per site and game, and leaves alone a
 * site that asks for it.
 */
trait CachesSiteLookups
{
    private const int HIT_TTL = 86_400;

    private const int MISS_TTL = 21_600;

    private const int MAX_RETRY_AFTER = 3_600;

    /**
     * A match is kept for a day, a miss for $missTtl. A timeout, a 5xx, a 429, a spent quota or
     * IGDB refusing its token is not kept: the next request tries again, after the Retry-After of a
     * 429 that has one. An answer of an unexpected shape is kept like a miss: asking again would
     * only get the same.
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
        } catch (AuthenticationException|ConnectionException|RequestException|UnexpectedResponseException|InvalidFormatException $exception) {
            Log::warning('Review site lookup failed', ['site' => $site, 'igdb_id' => $igdbId, 'exception' => $exception]);
            $transient = $exception instanceof AuthenticationException
                || $exception instanceof ConnectionException
                || ($exception instanceof RequestException
                    && ($exception->response->serverError() || $exception->response->tooManyRequests()));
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
     * A field the lookup cannot do without, from a row of a site's answer.
     *
     * @throws UnexpectedResponseException
     */
    private static function field(mixed $row, string $key): int|string
    {
        $value = is_array($row) ? ($row[$key] ?? null) : null;
        if (! is_int($value) && ! is_string($value)) {
            throw new UnexpectedResponseException("The answer has no usable `{$key}`.");
        }

        return $value;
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
