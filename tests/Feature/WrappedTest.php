<?php

declare(strict_types=1);

use App\Enums\LibraryEntryStatus;
use App\Enums\Visibility;
use App\Models\LibraryEntry;
use App\Models\User;

beforeEach(function () {
    $this->owner = User::factory()->create();
    $create = fn (array $attributes): LibraryEntry => LibraryEntry::create($attributes + [
        'user_id' => $this->owner->id, 'status' => LibraryEntryStatus::Playing, 'owned' => true,
    ]);

    // Played before 2026: its total is a 2025 baseline, only the later raises count.
    $this->travelTo('2025-03-01');
    $first = $create(['game_id' => 1, 'played_time' => 600, 'platforms_ids' => [48], 'rating' => 70]);
    $this->travelTo('2026-02-10');
    $first->update(['played_time' => 900]);
    $this->travelTo('2026-05-05');
    $first->update(['played_time' => 1000]);

    // Imported in 2026 with a lifetime total from 2015: only the raise after the import counts.
    $this->travelTo('2026-03-01');
    $imported = $create(['game_id' => 2, 'played_time' => 6000, 'start_date' => '2015-01-01', 'platforms_ids' => [6]]);
    $this->travelTo('2026-03-20');
    $imported->update(['played_time' => 6060]);

    // Added in 2026 without time: the first time set is a baseline of the day it was added.
    $this->travelTo('2026-04-01');
    $completed = $create(['game_id' => 3, 'played_time' => 0, 'platforms_ids' => [6, 6]]);
    $this->travelTo('2026-04-02');
    $completed->update([
        'played_time' => 120, 'status' => LibraryEntryStatus::Completed, 'end_date' => '2026-04-02',
        'rating' => 90, 'review' => 'Nice',
    ]);

    $this->travelTo('2026-12-12');
});

test('wrapped counts the time played in the year', function () {
    $wrapped = actingAsNative(User::factory()->create())
        ->getJson("/api/users/{$this->owner->id}/wrapped?year=2026")
        ->assertOk()
        ->json();

    expect($wrapped['year'])->toBe(2026)
        ->and($wrapped['played_time'])->toBe(580)
        ->and($wrapped['played_games_count'])->toBe(3)
        ->and($wrapped['top_games'])->toBe([
            ['game_id' => 1, 'played_time' => 400],
            ['game_id' => 3, 'played_time' => 120],
            ['game_id' => 2, 'played_time' => 60],
        ])
        ->and($wrapped['monthly_played_time'])->toBe([0, 300, 60, 120, 100, 0, 0, 0, 0, 0, 0, 0])
        ->and($wrapped['platforms'])->toBe([
            ['platform_id' => 48, 'played_time' => 400],
            ['platform_id' => 6, 'played_time' => 180],
        ])
        ->and($wrapped['added_count'])->toBe(2)
        ->and($wrapped['started_count'])->toBe(0)
        ->and($wrapped['completed'])->toBe([['game_id' => 3, 'end_date' => '2026-04-02']])
        ->and($wrapped['top_rated'])->toEqual([['game_id' => 3, 'rating' => 90]])
        ->and($wrapped['average_rating'])->toEqual(90)
        ->and($wrapped['reviews_count'])->toBe(1)
        ->and($wrapped['monthly_activities'][0])->toBe(0)
        ->and($wrapped['monthly_activities'][3])->toBeGreaterThan(0);
});

test('wrapped places baselines in the year they were played', function () {
    $wrapped = actingAsNative($this->owner)
        ->getJson("/api/users/{$this->owner->id}/wrapped?year=2015")
        ->json();

    expect($wrapped['top_games'])->toBe([['game_id' => 2, 'played_time' => 6000]]);
});

test('a lowered played time is taken back from the year', function () {
    LibraryEntry::where('game_id', 2)->firstOrFail()->update(['played_time' => 6000]);

    expect(actingAsNative($this->owner)->getJson("/api/users/{$this->owner->id}/wrapped?year=2026")->json('top_games'))
        ->toBe([['game_id' => 1, 'played_time' => 400], ['game_id' => 3, 'played_time' => 120]]);
});

test('wrapped needs a year, the library ability and a visible profile', function () {
    actingAsNative($this->owner)->getJson("/api/users/{$this->owner->id}/wrapped")->assertUnprocessable();
    actingAsNative($this->owner, ['profile'])->getJson("/api/users/{$this->owner->id}/wrapped?year=2026")->assertForbidden();

    $this->owner->update(['visibility' => Visibility::Private]);
    actingAsNative(User::factory()->create())
        ->getJson("/api/users/{$this->owner->id}/wrapped?year=2026")
        ->assertForbidden();
});
