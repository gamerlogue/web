<?php

declare(strict_types=1);

namespace App\Observers;

use App\Enums\LibraryEntryStatus;
use App\Models\Activity;
use App\Models\LibraryEntry;
use BackedEnum;
use Illuminate\Support\Facades\DB;

/**
 * Turns library writes into activities, or into the single activity of an import.
 */
class LibraryEntryObserver
{
    public function created(LibraryEntry $entry): void
    {
        $this->logPlayedTime($entry, 0);
        if (Activity::importing()) {
            Activity::recordImported($entry->user_id);

            return;
        }

        Activity::record($entry->user_id, 'library_added', $entry, ['game_id' => $entry->game_id, 'status' => $entry->status->value]);
        $this->recordFacts($entry, true);
    }

    /**
     * Likes and comments belong to the review: clearing it, text, details and rating, clears them.
     */
    public function updated(LibraryEntry $entry): void
    {
        if ($entry->wasChanged(['review', 'rating_details', 'rating']) && ! $entry->hasReview()) {
            $entry->forgetCommunity();
        }
        if ($entry->wasChanged('played_time')) {
            $this->logPlayedTime($entry, (int) $entry->getOriginal('played_time'));
        }
        if (Activity::importing()) {
            return;
        }

        if ($entry->wasChanged('status')) {
            $old = $entry->getOriginal('status');
            Activity::record($entry->user_id, 'status_changed', $entry, [
                'game_id' => $entry->game_id,
                'old' => $old instanceof BackedEnum ? $old->value : $old,
                'new' => $entry->status->value,
            ]);
        }
        $this->recordFacts($entry, false);
    }

    public function deleted(LibraryEntry $entry): void
    {
        Activity::forget($entry);
        $entry->forgetCommunity();
    }

    /**
     * Logs the change of played time, for the time played in a year. The first time known, on
     * creation or from nothing, was played before: like an import's lifetime total, it is a baseline
     * dated the way the yearly statistics place the entry. Later changes were played now.
     */
    private function logPlayedTime(LibraryEntry $entry, int $old): void
    {
        $minutes = (int) $entry->played_time - $old;
        if ($minutes === 0) {
            return;
        }

        DB::table('played_time_logs')->insert([
            'user_id' => $entry->user_id,
            'library_entry_id' => $entry->id,
            'game_id' => $entry->game_id,
            'minutes' => $minutes,
            'logged_at' => $old === 0 ? ($entry->end_date ?? $entry->start_date ?? $entry->created_at) : now(),
        ]);
    }

    /**
     * Completion, rating and review: on creation whatever is set, on update whatever changed.
     */
    private function recordFacts(LibraryEntry $entry, bool $created): void
    {
        $payload = ['game_id' => $entry->game_id];
        $changed = static fn (string $attribute): bool => $created || $entry->wasChanged($attribute);

        if ($changed('status') && $entry->status === LibraryEntryStatus::Completed) {
            Activity::record($entry->user_id, 'completed', $entry, $payload + ['completion_status' => $entry->completion_status?->value]);
        }
        if ($changed('rating') && $entry->rating !== null) {
            Activity::record($entry->user_id, 'rated', $entry, $payload + ['rating' => $entry->rating]);
        }
        // A rating alone is already told by `rated`: `reviewed` needs text or details.
        if (($changed('review') || $changed('rating_details')) && ((string) $entry->review !== '' || $entry->rating_details !== null)) {
            Activity::record($entry->user_id, 'reviewed', $entry, $payload + ['review_spoiler' => $entry->review_spoiler]);
        }
    }
}
