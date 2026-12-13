<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\Visibility;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GameListRequest extends FormRequest
{
    private const int MAX_TIERS = 10;

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'data.attributes.name' => [Rule::requiredIf($this->isMethod('POST')), 'string', 'max:100'],
            'data.attributes.description' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'data.attributes.visibility' => ['sometimes', Rule::enum(Visibility::class)],
            'data.attributes.is_ranked' => ['sometimes', 'boolean:strict'],
            'data.attributes.tiers' => ['sometimes', 'nullable', 'array', 'list', 'max:' . self::MAX_TIERS],
            'data.attributes.tiers.*.id' => ['required', 'string', 'max:36', 'distinct'],
            'data.attributes.tiers.*.label' => ['required', 'string', 'max:30'],
            'data.attributes.tiers.*.color' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ];
    }

    /**
     * Ownership on writes and visibility on reads are enforced by OwnedResourcesExtension.
     */
    public function authorize(): bool
    {
        return $this->user()?->tokenCan('library') ?? false;
    }
}
