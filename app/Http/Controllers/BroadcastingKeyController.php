<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

/**
 * The public Reverb key the client needs to open the event stream (CONTRACTS.md, "Event
 * streaming"). The app id and secret sign server-side publishes and never leave the server.
 */
class BroadcastingKeyController
{
    public function __invoke(): JsonResponse
    {
        $key = config('reverb.apps.apps.0.key');
        abort_if(config('broadcasting.default') !== 'reverb' || blank($key), 404);

        return response()->json(['key' => (string) $key]);
    }
}
