<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\IgdbEventGamesUpdated;
use MariusGelez\IGDBLaravel\Events\EventUpdated;

class BroadcastIgdbEventGames
{
    /**
     * The package's webhook route compares X-Secret with `===`, so with IGDB_WEBHOOK_SECRET unset a
     * request without the header passes: refuse to broadcast anything in that case.
     */
    public function handle(EventUpdated $event): void
    {
        if (blank(config('igdb.webhook_secret'))) {
            return;
        }

        IgdbEventGamesUpdated::dispatch(
            (int) $event->data->getAttribute('id'),
            array_map(intval(...), $event->data->getAttribute('games') ?? []),
        );
    }
}
