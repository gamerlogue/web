<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\LibraryEntryStatus;
use App\Models\Activity;
use App\Models\LibraryEntry;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * A profile's year in review, as plain JSON: unlike the yearly statistics, the time played counts
 * what was played in the year (from the played time log), not the lifetime total of its games.
 */
class WrappedController
{
    private const int TOP_COUNT = 5;

    public function __invoke(Request $request, User $user): JsonResponse
    {
        abort_unless($request->user()?->tokenCan('library'), 403);
        $user->ensureProfileVisibleTo($request->user());
        $year = (int) $request->validate(['year' => ['required', 'integer', 'between:1900,9999']])['year'];

        // Arrays only: config/cache.php refuses to unserialize objects. Activities that aren't
        // library writes (lists, follows) don't bump the version: they show once the cache expires.
        return response()->json(Cache::remember(
            'wrapped:' . $user->id . ':' . LibraryEntry::statsVersion($user->id) . ':' . $year,
            now()->addDay(),
            fn (): array => $this->calculate($user->id, $year),
        ));
    }

    /**
     * @return array<string, mixed>
     */
    private function calculate(string $userId, int $year): array
    {
        $range = ["$year-01-01", ($year + 1) . '-01-01'];

        $games = [];
        $platforms = [];
        $monthlyPlayedTime = array_fill(0, 12, 0);
        $logs = DB::table('played_time_logs')
            ->join('library_entries', 'library_entries.id', '=', 'played_time_logs.library_entry_id')
            ->where('played_time_logs.user_id', $userId)
            ->where('logged_at', '>=', $range[0])
            ->where('logged_at', '<', $range[1])
            ->select(['played_time_logs.game_id', 'minutes', 'logged_at', 'platforms_ids']);
        foreach ($logs->cursor() as $log) {
            $games[$log->game_id] = ($games[$log->game_id] ?? 0) + $log->minutes;
            $monthlyPlayedTime[Carbon::parse($log->logged_at)->month - 1] += $log->minutes;
            foreach (array_unique(json_decode($log->platforms_ids, true, flags: JSON_THROW_ON_ERROR)) as $platformId) {
                $platforms[$platformId] = ($platforms[$platformId] ?? 0) + $log->minutes;
            }
        }
        // A lowered played time logs a negative change: a game, platform or month ends at zero at worst.
        $games = array_filter($games, static fn (int $minutes): bool => $minutes > 0);
        $platforms = array_filter($platforms, static fn (int $minutes): bool => $minutes > 0);
        arsort($games);
        arsort($platforms);

        $entries = LibraryEntry::where('user_id', $userId);
        $inYear = static fn (string $column) => (clone $entries)->where($column, '>=', $range[0])->where($column, '<', $range[1]);
        // An entry belongs to the year it ended, else the one it started, else the one it was added.
        $rated = (clone $entries)
            ->whereNotNull('rating')
            ->whereRaw('COALESCE(end_date, start_date, created_at) >= ? AND COALESCE(end_date, start_date, created_at) < ?', $range);
        $activities = Activity::where('user_id', $userId)->where('created_at', '>=', $range[0])->where('created_at', '<', $range[1]);
        $monthlyActivities = array_fill(0, 12, 0);
        foreach ($activities->pluck('created_at') as $createdAt) {
            $monthlyActivities[$createdAt->month - 1]++;
        }
        $average = (clone $rated)->avg('rating');

        return [
            'year' => $year,
            'played_time' => array_sum($games),
            'played_games_count' => count($games),
            'top_games' => array_map(
                static fn (int $gameId, int $minutes): array => ['game_id' => $gameId, 'played_time' => $minutes],
                array_keys(array_slice($games, 0, self::TOP_COUNT, true)),
                array_slice($games, 0, self::TOP_COUNT),
            ),
            'monthly_played_time' => array_map(static fn (int $minutes): int => max($minutes, 0), $monthlyPlayedTime),
            'platforms' => array_map(
                static fn (int $platformId, int $minutes): array => ['platform_id' => $platformId, 'played_time' => $minutes],
                array_keys($platforms),
                array_values($platforms),
            ),
            'added_count' => $inYear('created_at')->count(),
            'started_count' => $inYear('start_date')->count(),
            'completed' => $inYear('end_date')
                ->where('status', LibraryEntryStatus::Completed)
                ->orderBy('end_date')
                ->get(['game_id', 'end_date'])
                ->map(static fn (LibraryEntry $entry): array => ['game_id' => $entry->game_id, 'end_date' => $entry->end_date->toDateString()])
                ->all(),
            'top_rated' => (clone $rated)
                ->orderByDesc('rating')
                ->limit(self::TOP_COUNT)
                ->get(['game_id', 'rating'])
                ->map(static fn (LibraryEntry $entry): array => ['game_id' => $entry->game_id, 'rating' => $entry->rating])
                ->all(),
            'average_rating' => $average === null ? null : round((float) $average, 2),
            'reviews_count' => (clone $activities)->where('verb', 'reviewed')->count(),
            'monthly_activities' => $monthlyActivities,
        ];
    }
}
