<?php

declare(strict_types=1);

use App\Enums\LibraryEntryStatus;
use App\Models\LibraryEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a supplied owner is replaced with the authenticated user', function () {
    $user = User::factory()->create(['nickname' => 'owner']);
    $other = User::factory()->create(['nickname' => 'other']);

    actingAsNative($user)
        ->json('POST', '/api/library_entries', [
            'data' => [
                'type' => 'LibraryEntry',
                'attributes' => [
                    'user_id' => $other->id,
                    'game_id' => 1,
                    'status' => LibraryEntryStatus::Playing->value,
                    'owned' => true,
                ],
            ],
        ], jsonApiHeaders())
        ->assertCreated();

    expect(LibraryEntry::query()->sole()->user_id)->toBe($user->id);
});

test('an empty user relationship is ignored on create', function () {
    $user = User::factory()->create(['nickname' => 'owner']);

    actingAsNative($user)
        ->json('POST', '/api/library_entries', [
            'data' => [
                'type' => 'LibraryEntry',
                'attributes' => [
                    'game_id' => 1,
                    'status' => LibraryEntryStatus::Backlog->value,
                    'owned' => false,
                ],
                'relationships' => ['user' => ['data' => null]],
            ],
        ], jsonApiHeaders())
        ->assertCreated();

    expect(LibraryEntry::query()->sole()->user_id)->toBe($user->id);
});

test('a user can create their own library entry', function () {
    $user = User::factory()->create(['nickname' => 'owner']);

    actingAsNative($user)
        ->json('POST', '/api/library_entries', [
            'data' => [
                'type' => 'LibraryEntry',
                'attributes' => [
                    'game_id' => 1,
                    'status' => LibraryEntryStatus::Playing->value,
                    'owned' => true,
                    'editions_ids' => [123, 456],
                    'platforms_ids' => [48, 49],
                ],
            ],
        ], jsonApiHeaders())
        ->assertCreated();

    $entry = LibraryEntry::where('user_id', $user->id)->where('game_id', 1)->first();

    expect($entry)->not->toBeNull()
        ->and($entry->editions_ids)->toBe([123, 456])
        ->and($entry->platforms_ids)->toBe([48, 49]);

    // The array attributes must survive the round trip through the serializer, too.
    actingAsNative($user)
        ->getJson("/api/library_entries/{$entry->id}", jsonApiHeaders())
        ->assertOk()
        ->assertJsonPath('data.attributes.editions_ids', [123, 456])
        ->assertJsonPath('data.attributes.platforms_ids', [48, 49]);
});

test('a user can patch their own entry without resubmitting its owner', function () {
    $user = User::factory()->create();
    $entry = LibraryEntry::create([
        'user_id' => $user->id,
        'game_id' => 1,
        'status' => LibraryEntryStatus::Playing,
        'owned' => true,
    ]);

    actingAsNative($user)
        ->json('PATCH', "/api/library_entries/{$entry->id}", [
            'data' => [
                'type' => 'LibraryEntry',
                'id' => (string) $entry->id,
                'attributes' => [
                    'status' => LibraryEntryStatus::Completed->value,
                    'platforms_ids' => [6],
                ],
            ],
        ], jsonApiHeaders())
        ->assertOk();

    expect($entry->fresh()->status)->toBe(LibraryEntryStatus::Completed)
        ->and($entry->fresh()->platforms_ids)->toBe([6]);
});

test('a user cannot patch or delete another users library entry', function (string $method) {
    $user = User::factory()->create();
    $other = User::factory()->create();
    $entry = LibraryEntry::create([
        'user_id' => $other->id,
        'game_id' => 1,
        'status' => LibraryEntryStatus::Playing,
        'owned' => true,
    ]);

    actingAsNative($user)
        ->json($method, "/api/library_entries/{$entry->id}", [
            'data' => [
                'type' => 'LibraryEntry',
                'id' => (string) $entry->id,
                'attributes' => ['status' => LibraryEntryStatus::Completed->value],
            ],
        ], jsonApiHeaders())
        ->assertNotFound();

    expect($entry->fresh())->not->toBeNull();
})->with(['PATCH', 'DELETE']);

test('users only see their own library entries', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();

    LibraryEntry::create([
        'user_id' => $user->id,
        'game_id' => 1,
        'status' => LibraryEntryStatus::Playing,
        'owned' => true,
    ]);
    $otherEntry = LibraryEntry::create([
        'user_id' => $other->id,
        'game_id' => 2,
        'status' => LibraryEntryStatus::Playing,
        'owned' => true,
    ]);

    actingAsNative($user)
        ->getJson('/api/library_entries', jsonApiHeaders())
        ->assertOk()
        ->assertJsonCount(1, 'data');

    actingAsNative($user)
        ->getJson("/api/library_entries/{$otherEntry->id}", jsonApiHeaders())
        ->assertNotFound();
});

test('a user can delete their own library entry', function () {
    $user = User::factory()->create();
    $entry = LibraryEntry::create([
        'user_id' => $user->id,
        'game_id' => 1,
        'status' => LibraryEntryStatus::Playing,
        'owned' => true,
    ]);

    actingAsNative($user)
        ->json('DELETE', "/api/library_entries/{$entry->id}", headers: jsonApiHeaders())
        ->assertNoContent();

    expect($entry->fresh())->toBeNull();
});

test('a user cannot transfer an entry to another user', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    $entry = LibraryEntry::create([
        'user_id' => $user->id,
        'game_id' => 1,
        'status' => LibraryEntryStatus::Playing,
        'owned' => true,
    ]);

    actingAsNative($user)
        ->json('PATCH', "/api/library_entries/{$entry->id}", [
            'data' => [
                'type' => 'LibraryEntry',
                'id' => (string) $entry->id,
                'attributes' => ['user_id' => $other->id],
            ],
        ], jsonApiHeaders())
        ->assertUnprocessable()
        // JSON:API reports errors under "errors", not Laravel's "errors.<field>" shape.
        ->assertJsonPath('errors.0.code', fn (string $code) => str_ends_with($code, '/data.attributes.user_id'));

    expect($entry->fresh()->user_id)->toBe($user->id);
});

test('ill-typed attributes are rejected during deserialization', function (array $attributes) {
    $user = User::factory()->create();

    // Deserialization happens before validation, so these never reach the FormRequest rules.
    actingAsNative($user)
        ->json('POST', '/api/library_entries', [
            'data' => [
                'type' => 'LibraryEntry',
                'attributes' => ['game_id' => 1, 'status' => LibraryEntryStatus::Playing, ...$attributes],
            ],
        ], jsonApiHeaders())
        ->assertUnprocessable();
})->with([
    'unknown status' => [['status' => 'INVALID']],
    'scalar instead of array' => [['rating_details' => 'invalid']],
]);

test('validates library entry boundaries', function () {
    $user = User::factory()->create();

    $response = actingAsNative($user)
        ->json('POST', '/api/library_entries', [
            'data' => [
                'type' => 'LibraryEntry',
                'attributes' => [
                    'game_id' => 1,
                    'status' => LibraryEntryStatus::Playing,
                    'played_time' => -1,
                    'rating' => 101,
                    'start_date' => '2026-08-10',
                    'end_date' => '2026-08-09',
                ],
            ],
        ], jsonApiHeaders())
        ->assertUnprocessable();

    // JSON:API puts one entry per failed field under "errors", keyed by a "<hash>/<field>" code.
    $failedFields = collect($response->json('errors'))
        ->map(fn (array $error): string => str($error['code'])->afterLast('/')->toString())
        ->all();

    expect($failedFields)->toContain(
        'data.attributes.played_time',
        'data.attributes.rating',
        'data.attributes.end_date',
    );
});

test('rating details serialize as an object, or null when empty', function (?array $sent, ?array $expected) {
    $user = User::factory()->create();

    $id = actingAsNative($user)
        ->json('POST', '/api/library_entries', [
            'data' => [
                'type' => 'LibraryEntry',
                'attributes' => ['game_id' => 1, 'status' => LibraryEntryStatus::Playing, 'owned' => false, 'rating_details' => $sent],
            ],
        ], jsonApiHeaders())
        ->assertCreated()
        ->json('data.id');

    // assertJsonPath would not tell [] from {}; decoding to objects does. Null attributes are omitted.
    $body = actingAsNative($user)->getJson("/api/library_entries/{$id}", jsonApiHeaders())->assertOk()->getContent();

    expect(json_decode($body, false)->data->attributes->rating_details ?? null)
        ->toEqual($expected === null ? null : json_decode(json_encode($expected), false));
})->with([
    'details' => [
        ['gameplay' => ['rating' => 80, 'review' => 'Tight'], 'Boss fights' => ['rating' => 0, 'review' => ''], 'audio' => ['rating' => 100, 'review' => null]],
        ['gameplay' => ['rating' => 80, 'review' => 'Tight'], 'Boss fights' => ['rating' => 0, 'review' => ''], 'audio' => ['rating' => 100, 'review' => '']],
    ],
    'weighted details' => [
        ['gameplay' => ['rating' => 80, 'review' => '', 'weight' => 70], 'story' => ['rating' => 60, 'review' => '', 'weight' => 0]],
        ['gameplay' => ['rating' => 80, 'review' => '', 'weight' => 70], 'story' => ['rating' => 60, 'review' => '', 'weight' => 0]],
    ],
    'empty' => [[], null],
    'null' => [null, null],
]);

test('malformed rating details are rejected', function (array $details) {
    $user = User::factory()->create();

    actingAsNative($user)
        ->json('POST', '/api/library_entries', [
            'data' => [
                'type' => 'LibraryEntry',
                'attributes' => ['game_id' => 1, 'status' => LibraryEntryStatus::Playing, 'owned' => false, 'rating_details' => $details],
            ],
        ], jsonApiHeaders())
        ->assertUnprocessable();

    expect(LibraryEntry::query()->count())->toBe(0);
})->with([
    'list' => [[['rating' => 50, 'review' => 'x']]],
    'blank key' => [[' ' => ['rating' => 50, 'review' => 'x']]],
    'rating above 100' => [['story' => ['rating' => 101, 'review' => 'x']]],
    'rating as string' => [['story' => ['rating' => '50', 'review' => 'x']]],
    'fractional rating' => [['story' => ['rating' => 50.5, 'review' => 'x']]],
    'missing review' => [['story' => ['rating' => 50]]],
    'weight above 100' => [['story' => ['rating' => 50, 'review' => 'x', 'weight' => 101]]],
    'fractional weight' => [['story' => ['rating' => 50, 'review' => 'x', 'weight' => 50.5]]],
    'unknown field' => [['story' => ['rating' => 50, 'review' => 'x', 'extra' => 1]]],
    'scalar detail' => [['story' => 50]],
]);

test('an unknown resource type is rejected', function () {
    $user = User::factory()->create();
    $entry = LibraryEntry::create([
        'user_id' => $user->id,
        'game_id' => 1,
        'status' => LibraryEntryStatus::Playing,
        'owned' => true,
    ]);

    // JSON:API answers a type that does not match the endpoint's resource with 409 Conflict.
    actingAsNative($user)
        ->json('PATCH', "/api/library_entries/{$entry->id}", [
            'data' => [
                'type' => 'NotAResource',
                'id' => (string) $entry->id,
                'attributes' => ['status' => LibraryEntryStatus::Completed->value],
            ],
        ], jsonApiHeaders())
        ->assertConflict()
        // JSON:API requires the error status as a string; API Platform 5 emits it natively.
        ->assertJsonPath('errors.0.status', '409');

    expect($entry->fresh()->status)->toBe(LibraryEntryStatus::Playing);
});

test('a game cannot be added to the same library twice', function () {
    $user = User::factory()->create();
    LibraryEntry::create([
        'user_id' => $user->id,
        'game_id' => 7,
        'status' => LibraryEntryStatus::Playing,
        'owned' => true,
    ]);

    // A unique index covers (game_id, user_id); validation has to catch it before the database does.
    actingAsNative($user)
        ->json('POST', '/api/library_entries', [
            'data' => [
                'type' => 'LibraryEntry',
                'attributes' => [
                    'game_id' => 7,
                    'status' => LibraryEntryStatus::Playing->value,
                    'owned' => true,
                ],
            ],
        ], jsonApiHeaders())
        ->assertUnprocessable()
        ->assertJsonPath('errors.0.code', fn (string $code) => str_ends_with($code, '/data.attributes.game_id'));

    expect(LibraryEntry::query()->where('game_id', 7)->count())->toBe(1);
});

test('the same game may sit in two different libraries', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();

    LibraryEntry::create([
        'user_id' => $other->id,
        'game_id' => 7,
        'status' => LibraryEntryStatus::Playing,
        'owned' => true,
    ]);

    actingAsNative($user)
        ->json('POST', '/api/library_entries', [
            'data' => [
                'type' => 'LibraryEntry',
                'attributes' => [
                    'game_id' => 7,
                    'status' => LibraryEntryStatus::Playing->value,
                    'owned' => true,
                ],
            ],
        ], jsonApiHeaders())
        ->assertCreated();
});

test('entries can be filtered by game', function () {
    $user = User::factory()->create();

    foreach ([11, 22] as $gameId) {
        LibraryEntry::create([
            'user_id' => $user->id,
            'game_id' => $gameId,
            'status' => LibraryEntryStatus::Playing,
            'owned' => true,
        ]);
    }

    actingAsNative($user)
        ->getJson('/api/library_entries?filter[game_id]=22', jsonApiHeaders())
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.attributes.game_id', 22);
});

test('the collection is paginated', function () {
    $user = User::factory()->create();

    foreach (range(1, 31) as $gameId) {
        LibraryEntry::create([
            'user_id' => $user->id,
            'game_id' => $gameId,
            'status' => LibraryEntryStatus::Playing,
            'owned' => true,
        ]);
    }

    // pagination_items_per_page is 30, and the client cannot ask for more.
    actingAsNative($user)
        ->getJson('/api/library_entries', jsonApiHeaders())
        ->assertOk()
        ->assertJsonCount(30, 'data');

    actingAsNative($user)
        ->getJson('/api/library_entries?page=2', jsonApiHeaders())
        ->assertOk()
        ->assertJsonCount(1, 'data');
});

test('item reads stay restricted to the owner even when collection filters are passed', function () {
    $owner = User::factory()->create();
    $viewer = User::factory()->create();
    $entry = LibraryEntry::create([
        'user_id' => $owner->id,
        'game_id' => 42,
        'status' => LibraryEntryStatus::Completed,
        'owned' => true,
        'review' => 'Great game',
    ]);

    actingAsNative($viewer)
        ->getJson("/api/library_entries/{$entry->id}?filter[user]={$owner->id}", jsonApiHeaders())
        ->assertNotFound();

    actingAsNative($viewer)
        ->getJson("/api/library_entries/{$entry->id}?filter[game_id]=42&filter[has_review]=true", jsonApiHeaders())
        ->assertNotFound();
});

test('partial patches validate date ordering against persisted dates and reject invalid review_spoiler', function () {
    $user = User::factory()->create();
    $entry = LibraryEntry::create([
        'user_id' => $user->id,
        'game_id' => 99,
        'status' => LibraryEntryStatus::Playing,
        'owned' => true,
        'start_date' => '2026-08-10',
        'end_date' => '2026-08-20',
    ]);

    actingAsNative($user)
        ->patchJson("/api/library_entries/{$entry->id}", [
            'data' => ['type' => 'LibraryEntry', 'id' => (string) $entry->id, 'attributes' => ['end_date' => '2026-08-05']],
        ], jsonApiHeaders())
        ->assertUnprocessable();

    actingAsNative($user)
        ->patchJson("/api/library_entries/{$entry->id}", [
            'data' => ['type' => 'LibraryEntry', 'id' => (string) $entry->id, 'attributes' => ['start_date' => '2026-08-25']],
        ], jsonApiHeaders())
        ->assertUnprocessable();

    actingAsNative($user)
        ->patchJson("/api/library_entries/{$entry->id}", [
            'data' => ['type' => 'LibraryEntry', 'id' => (string) $entry->id, 'attributes' => ['review_spoiler' => 'yes']],
        ], jsonApiHeaders())
        ->assertUnprocessable();
});

test('non-string JSON:API resource types return 409 conflict instead of 500', function () {
    $user = User::factory()->create();

    actingAsNative($user)
        ->postJson('/api/library_entries', [
            'data' => ['type' => ['invalid'], 'attributes' => ['game_id' => 1, 'status' => 'PLAYING', 'owned' => true]],
        ], jsonApiHeaders())
        ->assertStatus(409);
});
