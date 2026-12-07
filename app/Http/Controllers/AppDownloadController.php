<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\DownloadPlatform;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Redirects to the newest build for a platform, attached to the app's GitHub releases.
 *
 * Every release is a pre-release, which GitHub's `/releases/latest` permalink skips, and the
 * desktop assets carry the version in their name: so the newest release is looked up through the
 * API. When GitHub fails the last successful lookup is used; without one, or when the asset is
 * missing, the visitor lands on the releases page instead.
 */
class AppDownloadController
{
    public const string REPOSITORY = 'gamerlogue/app';

    public const string RELEASES_PAGE = 'https://github.com/' . self::REPOSITORY . '/releases';

    /** Unauthenticated API calls are capped at 60 an hour per IP: one lookup an hour is plenty. */
    private const int TTL = 3600;

    private const string CACHE_KEY = 'app_release_assets:v1';

    /**
     * The last successful lookup, kept without expiry: when GitHub fails it is served instead and
     * re-cached for another TTL, so an outage costs one retry an hour rather than one per visit.
     */
    private const string LAST_KNOWN_KEY = 'app_release_assets:last:v1';

    public function __invoke(DownloadPlatform $platform): RedirectResponse
    {
        try {
            $assets = Cache::remember(self::CACHE_KEY, self::TTL, self::latestAssets(...));
        } catch (ConnectionException|RequestException $exception) {
            /** @var array<string, string>|null $assets */
            $assets = Cache::get(self::LAST_KNOWN_KEY);
            Log::warning('App release lookup failed', [
                'platform' => $platform->value,
                'error' => $exception->getMessage(),
                'stale_fallback' => $assets !== null,
            ]);

            if ($assets === null) {
                return redirect()->away(self::RELEASES_PAGE);
            }

            Cache::put(self::CACHE_KEY, $assets, self::TTL);
        }

        foreach ($assets as $name => $url) {
            if (preg_match($platform->assetPattern(), $name) === 1) {
                return redirect()->away($url);
            }
        }

        Log::warning('App release has no asset for the platform', ['platform' => $platform->value]);

        return redirect()->away(self::RELEASES_PAGE);
    }

    /**
     * Download URLs of the newest release, pre-releases included, keyed by asset name.
     *
     * @return array<string, string>
     *
     * @throws ConnectionException
     * @throws RequestException
     */
    private static function latestAssets(): array
    {
        /** @var list<array{name: string, browser_download_url: string}> $assets */
        $assets = Http::acceptJson()
            ->timeout(5)
            ->get('https://api.github.com/repos/' . self::REPOSITORY . '/releases', ['per_page' => 1])
            ->throw()
            ->json('0.assets', []);

        $assets = array_column($assets, 'browser_download_url', 'name');
        Cache::forever(self::LAST_KNOWN_KEY, $assets);

        return $assets;
    }
}
