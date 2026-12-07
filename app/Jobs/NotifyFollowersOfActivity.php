<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Enums\Visibility;
use App\Models\Activity;
use App\Models\GameList;
use App\Models\LibraryEntry;
use App\Models\User;
use App\Notifications\SocialNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Collection;
use MariusGelez\IGDBLaravel\Models\Game;

/**
 * Fans out a follower-visible activity into one notification per eligible follower.
 * Runs off the request path so the IGDB game-name lookup and fan-out never block writes.
 */
class NotifyFollowersOfActivity implements ShouldQueue, ShouldQueueAfterCommit
{
    use Queueable;

    public int $tries = 3;

    /** @var list<int> */
    public array $backoff = [10, 60, 300];

    public function __construct(public readonly int $activityId) {}

    public function handle(): void
    {
        $activity = Activity::find($this->activityId);
        $subject = $activity?->subject;
        if (! $subject instanceof LibraryEntry && ! $subject instanceof GameList) {
            return;
        }

        $actor = User::find($activity->user_id);
        if ($actor === null || $actor->visibility !== Visibility::Public) {
            return;
        }

        if ($subject instanceof GameList && $subject->visibility !== Visibility::Public) {
            return;
        }

        $followersQuery = User::whereIn('id', $actor->followers()->select('followables.user_id'))
            ->whereNotIn('id', $actor->blockedUserIds())
            ->whereKeyNot($actor->id);

        if (! $followersQuery->exists()) {
            return;
        }

        $gameId = $subject instanceof LibraryEntry ? $subject->game_id : null;
        $extra = [
            'activity_id' => $activity->id,
            'verb' => $activity->verb,
            'game_id' => $gameId,
            'game_name' => $gameId === null ? null : Game::select(['name'])->find($gameId)?->name,
            'list_name' => $subject instanceof GameList ? $subject->name : null,
        ];

        $followersQuery->chunkById(200, static function (Collection $followers) use ($actor, $subject, $extra): void {
            /** @var Collection<int, User> $followers */
            foreach ($followers as $follower) {
                $follower->notify(new SocialNotification('followed_user_activity', $actor, $subject, $extra));
            }
        });
    }
}
