<?php

declare(strict_types=1);

use App\Models\DeviceToken;
use App\Models\User;
use App\Notifications\SocialNotification;
use Kreait\Firebase\Contract\Messaging;
use Kreait\Firebase\Exception\Messaging\NotFound;
use Kreait\Firebase\Exception\Messaging\ServerUnavailable;
use Kreait\Firebase\Messaging\MessageTarget;
use Kreait\Firebase\Messaging\MulticastSendReport;
use Kreait\Firebase\Messaging\SendReport;
use NotificationChannels\Fcm\FcmMessage;

test('a device token is registered, refreshed and moved to whoever registers it last', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();

    actingAsNative($user)->postJson('/api/device-tokens', ['token' => 'abc', 'platform' => 'android'])->assertNoContent();
    $registeredAt = DeviceToken::sole()->updated_at;

    $this->travel(1)->minutes();
    actingAsNative($user)->postJson('/api/device-tokens', ['token' => 'abc', 'platform' => 'android'])->assertNoContent();
    expect(DeviceToken::sole()->updated_at->isAfter($registeredAt))->toBeTrue();

    actingAsNative($other)->postJson('/api/device-tokens', ['token' => 'abc', 'platform' => 'android'])->assertNoContent();
    expect(DeviceToken::sole()->user_id)->toBe($other->id);
});

test('registering a device token needs the profile ability', function () {
    $this->postJson('/api/device-tokens', ['token' => 'abc', 'platform' => 'android'])->assertUnauthorized();
    actingAsNative(User::factory()->create(), ['library'])->postJson('/api/device-tokens', ['token' => 'abc', 'platform' => 'android'])->assertForbidden();

    expect(DeviceToken::count())->toBe(0);
});

test('a malformed device token is rejected', function (array $body, string $field) {
    actingAsNative(User::factory()->create())->postJson('/api/device-tokens', $body)
        ->assertUnprocessable()
        ->assertJsonValidationErrors($field);
})->with([
    'no token' => [['platform' => 'android'], 'token'],
    'token too long' => [['token' => str_repeat('a', 4097), 'platform' => 'android'], 'token'],
    'no platform' => [['token' => 'abc'], 'platform'],
    'unknown platform' => [['token' => 'abc', 'platform' => 'ios'], 'platform'],
]);

test('a notification is pushed to every device of its recipient', function () {
    $owner = User::factory()->create();
    $fan = User::factory()->create(['nickname' => 'fan']);
    DeviceToken::create(['user_id' => $owner->id, 'token' => 'phone', 'platform' => 'android']);
    DeviceToken::create(['user_id' => $owner->id, 'token' => 'tablet', 'platform' => 'android']);
    $this->mock(Messaging::class)->shouldReceive('sendMulticast')->once()
        ->with(Mockery::capture($message), ['phone', 'tablet'])
        ->andReturn(MulticastSendReport::withItems([]));

    actingAsNative($fan)->postJson('/api/follows', ['data' => ['type' => 'Follow', 'attributes' => ['followable_id' => $owner->id]]], jsonApiHeaders())->assertCreated();

    expect($message)->toBeInstanceOf(FcmMessage::class)
        ->and($message->toArray())->toBe([
            'data' => ['notification_id' => $owner->notifications()->sole()->id, 'type' => 'new_follower'],
            'notification' => ['title' => 'New follower', 'body' => 'fan started following you'],
            'android' => ['notification' => ['channel_id' => 'followers']],
        ]);
});

test('each type is pushed on its Android channel, with its type and id', function (string $type, array $extra, string $title, string $body, string $channel) {
    $notification = new SocialNotification($type, User::factory()->make(['nickname' => 'fan']), null, $extra);
    $notification->id = 'abc';

    expect($notification->toFcm(new User)->toArray())->toBe([
        'data' => ['notification_id' => 'abc', 'type' => $type],
        'notification' => ['title' => $title, 'body' => $body],
        'android' => ['notification' => ['channel_id' => $channel]],
    ]);
})->with([
    'new_follower' => ['new_follower', [], 'New follower', 'fan started following you', 'followers'],
    'mention' => ['mention', ['comment_id' => 1], 'New mention', 'fan mentioned you in a comment', 'mentions'],
    'completed' => ['followed_user_activity', ['verb' => 'completed', 'game_name' => 'Doom', 'list_name' => null], 'New activity', 'fan completed Doom', 'following'],
    'reviewed' => ['followed_user_activity', ['verb' => 'reviewed', 'game_name' => 'Doom', 'list_name' => null], 'New activity', 'fan reviewed Doom', 'following'],
    'list_created' => ['followed_user_activity', ['verb' => 'list_created', 'game_name' => null, 'list_name' => 'Top'], 'New activity', 'fan created the list Top', 'following'],
    'badge_earned' => ['badge_earned', ['badge' => 'first_review'], 'New badge', 'You earned the first_review badge', 'badges'],
    'review_liked' => ['review_liked', [], 'New like', 'fan liked your review', 'social'],
]);

test('nothing is pushed to a recipient without devices', function () {
    $owner = User::factory()->create();
    $this->mock(Messaging::class)->shouldNotReceive('sendMulticast');

    actingAsNative(User::factory()->create())->postJson('/api/follows', ['data' => ['type' => 'Follow', 'attributes' => ['followable_id' => $owner->id]]], jsonApiHeaders())->assertCreated();

    expect($owner->notifications()->count())->toBe(1);
});

test('a token FCM no longer knows is forgotten, one failing for other reasons is kept', function () {
    $owner = User::factory()->create();
    DeviceToken::create(['user_id' => $owner->id, 'token' => 'gone', 'platform' => 'android']);
    DeviceToken::create(['user_id' => $owner->id, 'token' => 'busy', 'platform' => 'android']);
    $this->mock(Messaging::class)->shouldReceive('sendMulticast')->once()->andReturn(MulticastSendReport::withItems([
        SendReport::failure(MessageTarget::with(MessageTarget::TOKEN, 'gone'), NotFound::becauseTokenNotFound('gone')),
        SendReport::failure(MessageTarget::with(MessageTarget::TOKEN, 'busy'), new ServerUnavailable('Unavailable')),
    ]));

    actingAsNative(User::factory()->create())->postJson('/api/follows', ['data' => ['type' => 'Follow', 'attributes' => ['followable_id' => $owner->id]]], jsonApiHeaders())->assertCreated();

    expect(DeviceToken::pluck('token')->all())->toBe(['busy']);
});

test('a social notification falls back when the actor has no nickname and serializes no User model', function () {
    $actor = User::factory()->make(['nickname' => null, 'first_name' => null, 'last_name' => null, 'password' => 'secret-hash']);
    $notification = new SocialNotification('new_follower', $actor, null, []);
    $notification->id = 'def';

    expect($notification->toFcm(new User)->toArray()['notification']['body'])->toBe('Someone started following you')
        ->and(serialize($notification))->not->toContain('secret-hash');
});
