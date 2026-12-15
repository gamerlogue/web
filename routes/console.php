<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Schedule;

Schedule::command('telescope:prune --hours=48')->daily();

// Without it the Horizon dashboard's metrics stay empty.
Schedule::command('horizon:snapshot')->everyFiveMinutes();

// The only thing that fills the snapshot /games/{igdbId}/subscriptions answers from. Stores change
// their catalogues on the first of the month and mid-month, so a daily rebuild is plenty.
Schedule::command('subscriptions:sync')->daily()->withoutOverlapping();

// IGDB deactivates a webhook after five failed deliveries; registering the same URL again
// reactivates it rather than adding a second one. Feeds the event streaming (IgdbEventGamesUpdated).
Schedule::command('igdb:webhooks:create Event --method=update')
    ->daily()
    ->environments('production')
    ->when(static fn (): bool => filled(config('igdb.webhook_secret')));
