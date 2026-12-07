<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\LocaleUpdateRequest;
use Illuminate\Http\JsonResponse;

class LocaleController
{
    public function update(LocaleUpdateRequest $request): JsonResponse
    {
        $locale = $request->validated('locale');
        session()->put('locale', $locale);

        return response()->json(compact('locale'));
    }
}
