<?php

declare(strict_types=1);

use App\Models\AccountSetting;
use App\Models\User;

test('a device gets the settings another one wrote, deletions included', function () {
    $user = User::factory()->create();
    $review = json_encode(['1942' => ['text' => " kept as is \n", 'empty' => '', 'none' => (object) []]], JSON_THROW_ON_ERROR);

    actingAsNative($user)->getJson('/api/account/settings')->assertOk()->assertExactJson(['revision' => 0, 'settings' => []]);
    actingAsNative($user)->patchJson('/api/account/settings', ['revision' => 0, 'settings' => [
        ['key' => 'service.STEAM.librarySync', 'value' => '"true"'],
        ['key' => 'review-sync/STEAM', 'value' => $review],
    ]])->assertOk()->assertExactJson(['revision' => 1]);
    actingAsNative($user)->patchJson('/api/account/settings', ['revision' => 1, 'settings' => [
        ['key' => 'service.STEAM.librarySync', 'value' => null],
    ]])->assertOk()->assertExactJson(['revision' => 2]);

    actingAsNative($user)->getJson('/api/account/settings')->assertExactJson(['revision' => 2, 'settings' => [
        ['key' => 'review-sync/STEAM', 'value' => $review],
        ['key' => 'service.STEAM.librarySync', 'value' => null],
    ]]);
    actingAsNative($user)->getJson('/api/account/settings?since=1')->assertExactJson(['revision' => 2, 'settings' => [
        ['key' => 'service.STEAM.librarySync', 'value' => null],
    ]]);
    actingAsNative($user)->getJson('/api/account/settings?since=2')->assertExactJson(['revision' => 2, 'settings' => []]);
});

test('a write from a device that missed a change is refused', function () {
    $user = User::factory()->create();
    $write = static fn (string $value) => ['revision' => 0, 'settings' => [['key' => 'RATING_SCALE', 'value' => $value]]];

    actingAsNative($user)->patchJson('/api/account/settings', $write('"TEN"'))->assertOk();
    actingAsNative($user)->patchJson('/api/account/settings', $write('"HUNDRED"'))->assertConflict()->assertExactJson(['revision' => 1]);

    expect(AccountSetting::sole()->value)->toBe('"TEN"');
});

test('settings are private to their user and go with the account', function () {
    [$user, $other] = User::factory()->count(2)->create();
    AccountSetting::create(['user_id' => $user->id, 'key' => 'RATING_SCALE', 'value' => '"TEN"', 'revision' => 4]);

    actingAsNative($other)->getJson('/api/account/settings')->assertExactJson(['revision' => 0, 'settings' => []]);
    expect(actingAsNative($user)->getJson('/api/account/export')->json('settings'))->toBe(['RATING_SCALE' => '"TEN"']);

    actingAsNative($user)->deleteJson('/api/account')->assertNoContent();
    expect(AccountSetting::count())->toBe(0);
});

test('settings need the profile ability', function () {
    $this->getJson('/api/account/settings')->assertUnauthorized();
    $user = User::factory()->create();
    actingAsNative($user, ['library'])->getJson('/api/account/settings')->assertForbidden();
    actingAsNative($user, ['library'])->patchJson('/api/account/settings', ['revision' => 0, 'settings' => []])->assertForbidden();
});

test('malformed settings are rejected', function (array $setting, string $field) {
    actingAsNative(User::factory()->create())
        ->patchJson('/api/account/settings', ['revision' => 0, 'settings' => [$setting]])
        ->assertUnprocessable()
        ->assertJsonValidationErrors($field);
})->with([
    'no value' => [['key' => 'a'], 'settings.0.value'],
    'not JSON' => [['key' => 'a', 'value' => 'nope'], 'settings.0.value'],
    'bad key' => [['key' => 'a b', 'value' => '1'], 'settings.0.key'],
]);

test('a user cannot pile up settings without end', function () {
    $user = User::factory()->create();
    $batch = static fn (string $prefix, int $count) => array_map(static fn (int $i) => ['key' => "$prefix$i", 'value' => '1'], range(1, $count));

    actingAsNative($user)->patchJson('/api/account/settings', ['revision' => 0, 'settings' => $batch('a', 500)])->assertOk();
    actingAsNative($user)->patchJson('/api/account/settings', ['revision' => 1, 'settings' => $batch('b', 1)])->assertUnprocessable();

    expect(AccountSetting::count())->toBe(500);
});
