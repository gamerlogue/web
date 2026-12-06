<?php

declare(strict_types=1);

use App\Enums\LibraryEntryStatus;
use App\Models\LibraryEntry;
use App\Models\User;

test('played time migrates from hours to minutes and back', function (): void {
    $user = User::factory()->create();
    $entries = collect([3, null, 0])->map(fn (?int $hours, int $gameId) => LibraryEntry::create([
        'user_id' => $user->id, 'game_id' => $gameId + 1, 'status' => LibraryEntryStatus::Playing, 'owned' => false, 'played_time' => $hours,
    ]));
    $migration = require database_path('migrations/2026_12_06_181541_convert_library_entries_played_time_to_minutes.php');

    $migration->up();
    expect($entries->map(fn (LibraryEntry $entry) => $entry->fresh()->played_time)->all())->toBe([180, null, 0]);

    $migration->down();
    expect($entries->map(fn (LibraryEntry $entry) => $entry->fresh()->played_time)->all())->toBe([3, null, 0]);
});
