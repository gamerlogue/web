<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\AccountSetting;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * The app settings the caller's devices share. Every write takes the user's next revision and must
 * come from a device that saw the current one, so no device overwrites a change it doesn't know.
 *
 * Values travel as JSON text: as plain JSON, the middleware would trim the strings inside them and
 * PHP would turn empty objects into arrays.
 */
class AccountSettingsController
{
    private const int MAX_SETTINGS = 500;

    /**
     * The settings changed after the revision `since`; all of them without it.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $this->user($request);
        $since = (int) ($request->validate(['since' => ['integer', 'min:0']])['since'] ?? 0);
        $settings = AccountSetting::where('user_id', $user->id)->where('revision', '>', $since)
            ->orderBy('key')->get(['key', 'value', 'revision']);

        return response()->json([
            // From the rows sent, not a second query: a write in between would be skipped for good.
            'revision' => $settings->max('revision') ?? $this->revision($user, $since),
            'settings' => $settings->map->only(['key', 'value']),
        ]);
    }

    /**
     * Writes settings, null deleting one; `409` when another device wrote after `revision`.
     */
    public function update(Request $request): JsonResponse
    {
        $user = $this->user($request);
        $validated = $request->validate([
            'revision' => ['required', 'integer', 'min:0'],
            'settings' => ['required', 'list', 'max:' . self::MAX_SETTINGS],
            'settings.*.key' => ['required', 'string', 'max:100', 'regex:/\A[A-Za-z0-9_.\/-]+\z/', 'distinct:strict'],
            'settings.*.value' => ['present', 'nullable', 'string', 'json', 'max:5000000'],
        ]);

        return DB::transaction(function () use ($user, $validated): JsonResponse {
            User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $current = $this->revision($user);
            if ($current !== (int) $validated['revision']) {
                return response()->json(['revision' => $current], 409);
            }

            $revision = $current + 1;
            AccountSetting::upsert(
                array_map(static fn (array $setting): array => [
                    'user_id' => $user->id,
                    'key' => $setting['key'],
                    'value' => $setting['value'],
                    'revision' => $revision,
                ], $validated['settings']),
                ['user_id', 'key'],
                ['value', 'revision'],
            );
            abort_if(AccountSetting::where('user_id', $user->id)->count() > self::MAX_SETTINGS, 422, 'Too many settings.');

            return response()->json(['revision' => $revision]);
        });
    }

    /** The user's revision, or 0 before the first write; at most `$upTo` when given. */
    private function revision(User $user, ?int $upTo = null): int
    {
        return (int) AccountSetting::where('user_id', $user->id)
            ->when($upTo !== null, static fn ($query) => $query->where('revision', '<=', $upTo))
            ->max('revision');
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();
        abort_unless($user->tokenCan('profile'), 403);

        return $user;
    }
}
