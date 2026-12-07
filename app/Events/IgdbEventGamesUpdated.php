<?php

declare(strict_types=1);

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;

/**
 * An IGDB event's game list changed. Queued so the IGDB webhook answers well inside its 15 s limit
 * even when Reverb is slow or down: five failed deliveries deactivate the webhook.
 *
 * Carries the ids rather than a "refetch" ping: the proxy serves `events` from a flexible cache
 * keyed on the client's query, which cannot be invalidated here, so a refetch could read the old list.
 */
class IgdbEventGamesUpdated implements ShouldBroadcast
{
    use Dispatchable;

    public int $tries = 3;

    /** @var list<int> */
    public array $backoff = [5, 15, 60];

    /**
     * @param  list<int>  $games
     */
    public function __construct(public int $eventId, public array $games) {}

    /**
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [new Channel("events.{$this->eventId}")];
    }

    public function broadcastAs(): string
    {
        return 'games.updated';
    }

    /**
     * @return array{event_id: int, games: list<int>}
     */
    public function broadcastWith(): array
    {
        return ['event_id' => $this->eventId, 'games' => $this->games];
    }
}
