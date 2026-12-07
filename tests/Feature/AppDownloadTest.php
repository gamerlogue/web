<?php

declare(strict_types=1);

use App\Http\Controllers\AppDownloadController;
use Illuminate\Support\Facades\Http;

beforeEach(function (): void {
    Cache::forget('app_release_assets:v1');
    Cache::forget('app_release_assets:last:v1');
});

function fakeRelease(string ...$names): void
{
    Http::fake(['api.github.com/repos/gamerlogue/app/releases*' => Http::response([[
        'tag_name' => '0.9.0',
        'prerelease' => true,
        'assets' => array_map(static fn (string $name): array => [
            'name' => $name,
            'browser_download_url' => "https://github.com/gamerlogue/app/releases/download/0.9.0/$name",
        ], $names),
    ]])]);
}

it('redirects each platform to its asset of the newest release', function (string $platform, string $asset): void {
    fakeRelease(
        'androidApp-alpha-release.apk', 'androidApp-beta-release.aab', 'androidApp-beta-release.apk',
        'it.maicol07.gamerlogue-0.9.0.exe', 'it.maicol07.gamerlogue-1.9.0.dmg', 'it.maicol07.gamerlogue_0.9.0_amd64.deb',
    );

    $this->get(route('download', $platform))
        ->assertRedirect("https://github.com/gamerlogue/app/releases/download/0.9.0/$asset");
})->with([
    ['android', 'androidApp-beta-release.apk'],
    ['windows', 'it.maicol07.gamerlogue-0.9.0.exe'],
    ['macos', 'it.maicol07.gamerlogue-1.9.0.dmg'],
    ['linux', 'it.maicol07.gamerlogue_0.9.0_amd64.deb'],
]);

it('asks GitHub once an hour at most', function (): void {
    fakeRelease('androidApp-beta-release.apk');

    $this->get(route('download', 'android'));
    $this->get(route('download', 'android'));

    Http::assertSentCount(1);
});

it('falls back to the releases page without the asset or without GitHub', function (Closure $fake): void {
    $fake();

    $this->get(route('download', 'windows'))->assertRedirect(AppDownloadController::RELEASES_PAGE);
})->with([
    'asset missing' => [static fn () => fakeRelease('androidApp-beta-release.apk')],
    'GitHub down' => [static fn () => Http::fake(['api.github.com/*' => Http::response(status: 503)])],
]);

it('serves the last known release while GitHub is down, retrying once an hour', function (): void {
    $url = 'https://github.com/gamerlogue/app/releases/download/0.9.0/androidApp-beta-release.apk';
    Cache::forever('app_release_assets:last:v1', ['androidApp-beta-release.apk' => $url]);
    Http::fake(['api.github.com/*' => Http::response(status: 503)]);

    $this->get(route('download', 'android'))->assertRedirect($url);
    $this->get(route('download', 'android'))->assertRedirect($url);

    Http::assertSentCount(1);
});

it('rejects an unknown platform', function (): void {
    $this->get('/download/ios')->assertNotFound();
});
