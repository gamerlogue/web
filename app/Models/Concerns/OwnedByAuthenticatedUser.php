<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;

/**
 * Assigns `user_id` to the authenticated user when creating a model.
 *
 * The owner cannot be taken from the request body: API Platform persists the deserialized
 * payload, not the validated data, so a FormRequest can reject a foreign owner but never
 * replace it. Assigning it here covers every write that happens for an authenticated user,
 * while leaving factories, seeders and console commands free to set it explicitly.
 */
trait OwnedByAuthenticatedUser
{
    protected static function bootOwnedByAuthenticatedUser(): void
    {
        static::creating(static function (Model $model): void {
            if (auth()->check()) {
                $model->setAttribute('user_id', auth()->id());
            }
        });
    }
}
