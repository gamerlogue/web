<?php

declare(strict_types=1);

namespace App\Observers;

use App\Jobs\NotifyFollowersOfActivity;
use App\Models\Activity;
use App\Models\User;
use App\Notifications\SocialNotification;

/**
 * Turns some new activities into notifications: a few verbs to the actor's followers, an earned
 * badge to the actor. An activity folded into a recent one is not new and notifies nobody again.
 */
class ActivityObserver
{
    /** The verbs notified to followers as followed_user_activity. */
    public const array FOLLOWER_VERBS = ['completed', 'reviewed', 'list_created'];

    public function created(Activity $activity): void
    {
        if ($activity->verb === 'badge_earned') {
            // The only notification about one's own action, hence not through send().
            $user = User::findOrFail($activity->user_id);
            $user->notify(new SocialNotification('badge_earned', $user, null, ['badge' => $activity->payload['badge']]));

            return;
        }
        if (! in_array($activity->verb, self::FOLLOWER_VERBS, true)) {
            return;
        }

        // Queued: the IGDB lookup and the fan-out stay out of the request that did the thing.
        NotifyFollowersOfActivity::dispatch($activity->id);
    }
}
