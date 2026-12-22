<?php

declare(strict_types=1);

use App\Enums\LibraryEntryCompletionStatus;
use App\Enums\LibraryEntryStatus;
use App\Models\Activity;
use App\Models\LibraryEntry;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();

    $entries = [
        [1, LibraryEntryStatus::Playing, null, true, '2026-01-10', null, 6.5, 10, ['STEAM']],
        [2, LibraryEntryStatus::Completed, LibraryEntryCompletionStatus::Full100, false, '2026-03-01', '2026-04-01', 9.0, 80, []],
        [3, LibraryEntryStatus::Completed, LibraryEntryCompletionStatus::MainStory, true, '2026-05-20', '2026-06-15', 7.5, 40, ['STEAM', 'GOG']],
    ];

    foreach ($entries as [$gameId, $status, $completionStatus, $owned, $startDate, $endDate, $rating, $playedTime, $ownedOn]) {
        LibraryEntry::create([
            'user_id' => $this->user->id,
            'game_id' => $gameId,
            'status' => $status,
            'completion_status' => $completionStatus,
            'owned' => $owned,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'rating' => $rating,
            'played_time' => $playedTime,
            'owned_on' => $ownedOn,
        ]);
    }
});

/**
 * @return list<int>
 */
function filteredGameIds(string $query): array
{
    return collect(
        actingAsNative(test()->user)
            ->getJson("/api/library_entries?$query", jsonApiHeaders())
            ->assertOk()
            ->json('data')
    )->pluck('attributes.game_id')->all();
}

test('entries can be filtered', function (string $query, array $expectedGameIds) {
    expect(filteredGameIds($query))->toEqualCanonicalizing($expectedGameIds);
})->with([
    'status' => ['filter[status]=COMPLETED', [2, 3]],
    'completion status' => ['filter[completion_status]=MAIN_STORY', [3]],
    'owned' => ['filter[owned]=false', [2]],
    'start date range' => ['filter[start_date][gte]=2026-03-01&filter[start_date][lt]=2026-05-20', [2]],
    'end date' => ['filter[end_date][eq]=2026-06-15', [3]],
    'rating range' => ['filter[rating][gt]=7', [2, 3]],
    'played time range' => ['filter[played_time][lte]=40', [1, 3]],
    'combined' => ['filter[status]=COMPLETED&filter[owned]=true', [3]],
    'game id' => ['filter[game_id]=2', [2]],
    'owned on a service' => ['filter[owned_on]=STEAM', [1, 3]],
    'owned on another service' => ['filter[owned_on]=GOG', [3]],
    'several game ids' => ['filter[game_id][0]=1&filter[game_id][1]=3&filter[game_id][2]=99', [1, 3]],
]);

test('entries can be sorted', function (string $sort, array $expectedGameIds) {
    expect(filteredGameIds("sort=$sort"))->toBe($expectedGameIds);
})->with([
    'ascending' => ['played_time', [1, 3, 2]],
    'descending' => ['-rating', [2, 3, 1]],
    'a field that is not sortable is ignored' => ['review,-rating', [2, 3, 1]],
]);

/**
 * RangeFilter iterates the value as an operator => bound map and indexes its operator table with
 * each key, so anything else used to surface as a 500.
 */
test('malformed filters are rejected', function (string $query) {
    actingAsNative($this->user)
        ->getJson("/api/library_entries?$query", jsonApiHeaders())
        ->assertUnprocessable();
})->with([
    'unknown status' => ['filter[status]=NOPE'],
    'unknown completion status' => ['filter[completion_status]=NOPE'],
    'non-boolean owned' => ['filter[owned]=maybe'],
    'range without an operator' => ['filter[rating]=4'],
    'range with an unknown operator' => ['filter[played_time][foo]=1'],
]);

test('an entry can be owned with no intent to play and list where it is owned', function () {
    actingAsNative($this->user)->postJson('/api/library_entries', [
        'data' => ['type' => 'LibraryEntry', 'attributes' => [
            'game_id' => 4, 'status' => 'OWNED', 'owned' => true, 'owned_on' => ['STEAM'], 'owned_platforms_ids' => [6],
        ]],
    ], jsonApiHeaders())->assertCreated()
        ->assertJsonPath('data.attributes.status', 'OWNED')
        ->assertJsonPath('data.attributes.owned_on', ['STEAM'])
        ->assertJsonPath('data.attributes.owned_platforms_ids', [6]);

    expect(filteredGameIds('filter[status]=OWNED'))->toBe([4]);
});

/**
 * Game 1 was added and changed on a service, game 2 only added, game 3 neither: it counts from its
 * creation here.
 */
function setServiceDates(): void
{
    LibraryEntry::where('game_id', 3)->update(['created_at' => '2024-05-01 12:00:00']);
    LibraryEntry::firstWhere('game_id', 1)->update(['added_at' => '2020-03-10', 'service_updated_at' => '2025-02-01T10:00:00Z']);
    LibraryEntry::firstWhere('game_id', 2)->update(['added_at' => '2025-07-01']);
}

test('entries can be filtered and sorted by the dates of the services', function (string $query, array $expectedGameIds) {
    setServiceDates();

    expect(filteredGameIds($query))->toBe($expectedGameIds);
})->with([
    'added ascending' => ['sort=added_at', [1, 3, 2]],
    'added descending' => ['sort=-added_at', [2, 3, 1]],
    'added range' => ['filter[added_at][gte]=2024-05-01&filter[added_at][lte]=2025-07-01&sort=added_at', [3, 2]],
    'added on the day' => ['filter[added_at][gte]=2020-03-10&filter[added_at][lte]=2020-03-10', [1]],
    'unreadable bound' => ['filter[added_at][gte]=nope&sort=added_at', [1, 3, 2]],
    'changed ascending, none last' => ['sort=service_updated_at,played_time', [1, 3, 2]],
    'changed descending, none last' => ['sort=-service_updated_at,played_time', [1, 3, 2]],
    'changed range' => ['filter[service_updated_at][gte]=2025-01-01', [1]],
]);

test('importing the dates of a service keeps their instant and is not an edit', function (string $sent, string $instant) {
    config(['app.timezone' => 'Europe/Rome']);
    $defaultTimezone = date_default_timezone_get();
    date_default_timezone_set('Europe/Rome');

    try {
        $entry = LibraryEntry::firstWhere('game_id', 1);
        $patch = fn (array $attributes) => actingAsNative($this->user)->patchJson("/api/library_entries/$entry->id", [
            'data' => ['type' => 'LibraryEntry', 'id' => (string) $entry->id, 'attributes' => $attributes],
        ], jsonApiHeaders());
        $activities = Activity::count();

        $this->travel(1)->days();
        $response = $patch(['added_at' => $sent, 'service_updated_at' => $sent])->assertOk();

        foreach (['added_at', 'service_updated_at'] as $attribute) {
            expect(CarbonImmutable::parse($response->json("data.attributes.$attribute"))->utc()->toIso8601ZuluString())->toBe($instant);
        }
        expect($entry->fresh()->updated_at->equalTo($entry->updated_at))->toBeTrue()
            ->and(Activity::count())->toBe($activities);

        $patch(['added_at' => null, 'played_time' => 20])->assertOk()->assertJsonPath('data.attributes.added_at', null);
        expect($entry->fresh()->updated_at->isAfter($entry->updated_at))->toBeTrue();
    } finally {
        date_default_timezone_set($defaultTimezone);
    }
})->with([
    'plain day' => ['2024-07-10', '2024-07-10T00:00:00Z'],
    'UTC instant with milliseconds' => ['2024-01-10T23:30:00.500Z', '2024-01-10T23:30:00Z'],
    'instant with an offset' => ['2024-07-10T01:00:00+05:00', '2024-07-09T20:00:00Z'],
]);

test('an unreadable service date is rejected', function () {
    $entry = LibraryEntry::firstWhere('game_id', 1);

    actingAsNative($this->user)->patchJson("/api/library_entries/$entry->id", [
        'data' => ['type' => 'LibraryEntry', 'id' => (string) $entry->id, 'attributes' => ['added_at' => 'nope']],
    ], jsonApiHeaders())->assertUnprocessable();
});
