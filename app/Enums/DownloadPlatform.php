<?php

declare(strict_types=1);

namespace App\Enums;

/** A platform with a build attached to the app's GitHub releases. */
enum DownloadPlatform: string
{
    case Android = 'android';
    case Windows = 'windows';
    case Macos = 'macos';
    case Linux = 'linux';

    /**
     * Matches the release asset for this platform. Android ships two flavors that differ only in
     * the launcher icon: `beta` is the default one.
     */
    public function assetPattern(): string
    {
        return match ($this) {
            self::Android => '/^androidApp-beta-release\.apk$/',
            self::Windows => '/\.exe$/',
            self::Macos => '/\.dmg$/',
            self::Linux => '/\.deb$/',
        };
    }
}
