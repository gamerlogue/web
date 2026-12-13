<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\GameList;
use App\Models\ListItem;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Rewrites the order of a list in one go: the body names every item of the list exactly once,
 * and its position in `ids` becomes the item's position. A tier list can also take `tiers`, the
 * tier id (or null) of each item in `ids`; without it the items keep their tiers.
 */
class ReorderListController
{
    public function __invoke(Request $request, int $list): Response
    {
        abort_unless($request->user()?->tokenCan('library'), 403);
        $body = $request->validate([
            'ids' => ['present', 'array', 'list'],
            'ids.*' => ['integer:strict', 'distinct'],
            'tiers' => ['sometimes', 'array', 'list', 'size:' . count((array) $request->input('ids'))],
            'tiers.*' => ['nullable', 'string'],
        ]);
        $ids = $body['ids'];
        $tiers = $body['tiers'] ?? null;

        DB::transaction(static function () use ($request, $list, $ids, $tiers): void {
            // Someone else's list is a 404, as on every other write. The lock serialises concurrent reorders.
            $owned = GameList::whereKey($list)->where('user_id', $request->user()->id)->lockForUpdate()->firstOrFail();
            $current = $owned->items()->pluck('id')->all();
            if (count($ids) !== count($current) || array_diff($ids, $current) !== []) {
                throw ValidationException::withMessages(['ids' => 'List every item of this list exactly once.']);
            }

            if ($tiers !== null && array_diff(array_filter($tiers, is_string(...)), $owned->tierIds()) !== []) {
                throw ValidationException::withMessages(['tiers' => 'Use the tiers of this list.']);
            }

            foreach ($ids as $position => $id) {
                ListItem::whereKey($id)->update(['position' => $position] + ($tiers === null ? [] : ['tier' => $tiers[$position]]));
            }
            $owned->touch();
        });

        return response()->noContent();
    }
}
