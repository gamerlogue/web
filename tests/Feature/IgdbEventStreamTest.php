<?php

declare(strict_types=1);

use App\Events\IgdbEventGamesUpdated;
use Illuminate\Broadcasting\Channel;
use Illuminate\Support\Facades\Event;
use Illuminate\Testing\TestResponse;

beforeEach(function () {
    Event::fake([IgdbEventGamesUpdated::class]);
    config()->set('igdb.webhook_secret', 'webhook-secret');
});

function postEventWebhook(array $headers): TestResponse
{
    return test()->postJson(
        route('handle-igdb-webhook', ['model' => 'events', 'method' => 'update']),
        ['id' => 42, 'name' => 'Showcase', 'games' => [7, 9]],
        $headers,
    );
}

test('an IGDB event update broadcasts its game ids on the event channel', function () {
    postEventWebhook(['X-Secret' => 'webhook-secret'])->assertOk();

    Event::assertDispatched(IgdbEventGamesUpdated::class, function (IgdbEventGamesUpdated $event): bool {
        return $event->broadcastOn() == [new Channel('events.42')]
            && $event->broadcastAs() === 'games.updated'
            && $event->broadcastWith() === ['event_id' => 42, 'games' => [7, 9]];
    });
});

test('a webhook with the wrong secret broadcasts nothing', function () {
    postEventWebhook(['X-Secret' => 'nope'])->assertServerError();

    Event::assertNotDispatched(IgdbEventGamesUpdated::class);
});

test('the broadcasting endpoint hands out the public Reverb key only', function () {
    config()->set('broadcasting.default', 'reverb');
    config()->set('reverb.apps.apps.0', ['key' => 'public-key', 'secret' => 'app-secret', 'app_id' => '123']);

    $this->getJson('/api/broadcasting')->assertOk()->assertExactJson(['key' => 'public-key']);
});

test('the broadcasting endpoint is 404 without Reverb', function (string $connection, ?string $key) {
    config()->set('broadcasting.default', $connection);
    config()->set('reverb.apps.apps.0.key', $key);

    $this->getJson('/api/broadcasting')->assertNotFound();
})->with([
    'another connection' => ['log', 'public-key'],
    'no key' => ['reverb', null],
]);

test('nothing is broadcast while the webhook secret is unset', function () {
    config()->set('igdb.webhook_secret');

    postEventWebhook([])->assertOk();

    Event::assertNotDispatched(IgdbEventGamesUpdated::class);
});
