<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Activity;
use App\Models\GameList;
use App\Models\ListItem;

class ListItemObserver
{
    /**
     * The subject is the list, so a burst of additions folds into one activity listing every game
     * added within the grouping window in insertion order.
     */
    public function created(ListItem $item): void
    {
        $list = GameList::findOrFail($item->list_id);
        $recent = Activity::where('user_id', $list->user_id)
            ->where('verb', 'list_item_added')
            ->whereMorphedTo('subject', $list)
            ->where('created_at', '>=', now()->subMinutes(Activity::GROUPING_MINUTES))
            ->latest('id')
            ->first();

        /** @var list<int> $gameIds */
        $gameIds = is_array($recent?->payload['game_ids'] ?? null) ? $recent->payload['game_ids'] : [];
        if (! in_array($item->game_id, $gameIds, true)) {
            $gameIds[] = $item->game_id;
        }

        Activity::record($list->user_id, 'list_item_added', $list, ['name' => $list->name, 'game_ids' => $gameIds]);
    }
}
