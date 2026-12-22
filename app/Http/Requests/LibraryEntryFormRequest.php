<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\LibraryEntryCompletionStatus;
use App\Enums\LibraryEntryStatus;
use App\Models\LibraryEntry;
use Carbon\CarbonImmutable;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class LibraryEntryFormRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'data.attributes.user_id' => [
                Rule::requiredIf($this->isMethod('POST')),
                Rule::prohibitedIf(! $this->isMethod('POST')),
                'uuid',
                'exists:users,id',
            ],
            'data.attributes.game_id' => [
                Rule::requiredIf($this->isMethod('POST')),
                'integer',
                'min:1',
                // A game appears once per library; without this the unique index surfaces as a 500.
                Rule::unique('library_entries', 'game_id')
                    ->where('user_id', $this->user()?->id)
                    ->ignore($this->route('id')),
            ],
            'data.attributes.status' => [Rule::requiredIf($this->isMethod('POST')), Rule::enum(LibraryEntryStatus::class)],
            'data.attributes.completion_status' => ['nullable', Rule::enum(LibraryEntryCompletionStatus::class)],
            'data.attributes.owned' => [Rule::requiredIf($this->isMethod('POST')), 'boolean'],
            'data.attributes.editions_ids' => ['nullable', 'array'],
            'data.attributes.editions_ids.*' => ['integer', 'min:1'],
            'data.attributes.platforms_ids' => ['nullable', 'array'],
            'data.attributes.platforms_ids.*' => ['integer', 'min:1'],
            // These columns are not nullable: null would surface as a 500.
            'data.attributes.owned_on' => ['sometimes', 'array'],
            'data.attributes.owned_on.*' => ['string', 'max:32', 'distinct'],
            'data.attributes.owned_platforms_ids' => ['sometimes', 'array'],
            'data.attributes.owned_platforms_ids.*' => ['integer', 'min:1', 'distinct'],
            'data.attributes.start_date' => ['nullable', 'date'],
            'data.attributes.end_date' => ['nullable', 'date', 'after_or_equal:data.attributes.start_date'],
            'data.attributes.added_at' => ['nullable', 'string', 'date'],
            'data.attributes.service_updated_at' => ['nullable', 'string', 'date'],
            'data.attributes.played_time' => ['nullable', 'integer', 'min:0'],
            'data.attributes.rating' => ['nullable', 'numeric:strict', 'between:0,100'],
            'data.attributes.rating_details' => ['bail', 'nullable', 'array', 'max:20', static function (string $attribute, array $value, Closure $fail): void {
                // A JSON list decodes to sequential keys; an object always has named, non-blank ones.
                if (array_is_list($value) && $value !== []) {
                    $fail('The :attribute field must be an object keyed by aspect.');
                }
                if (collect($value)->keys()->contains(static fn (int|string $key): bool => trim((string) $key) === '')) {
                    $fail('The :attribute keys must not be blank.');
                }
            }],
            'data.attributes.rating_details.*' => ['array:rating,review,weight'],
            'data.attributes.rating_details.*.rating' => ['required', 'integer:strict', 'between:0,100'],
            'data.attributes.rating_details.*.review' => ['present', 'nullable', 'string', 'max:5000'],
            'data.attributes.rating_details.*.weight' => ['sometimes', 'integer:strict', 'between:0,100'],
            'data.attributes.review' => ['nullable', 'string', 'max:20000'],
            'data.attributes.review_spoiler' => ['sometimes', 'boolean:strict'],
            'data.relationships.user' => [Rule::prohibitedIf(! $this->isMethod('POST'))],
        ];
    }

    /**
     * Checks start_date <= end_date on partial PATCH updates where only one of the two dates is sent.
     *
     * @return list<Closure(Validator): void>
     */
    public function after(): array
    {
        return [function (Validator $validator): void {
            if (! $this->isMethod('PATCH') || $validator->errors()->isNotEmpty()) {
                return;
            }

            $attributes = $this->input('data.attributes');
            if (! is_array($attributes)) {
                return;
            }

            $hasStart = array_key_exists('start_date', $attributes);
            $hasEnd = array_key_exists('end_date', $attributes);
            if ($hasStart === $hasEnd) {
                return;
            }

            $entry = LibraryEntry::where('user_id', $this->user()?->id)->find($this->route('id'));
            if ($entry === null) {
                return;
            }

            $start = $hasStart
                ? ($attributes['start_date'] !== null ? CarbonImmutable::parse($attributes['start_date'])->startOfDay() : null)
                : $entry->start_date?->toImmutable()->startOfDay();
            $end = $hasEnd
                ? ($attributes['end_date'] !== null ? CarbonImmutable::parse($attributes['end_date'])->startOfDay() : null)
                : $entry->end_date?->toImmutable()->startOfDay();

            if ($start !== null && $end !== null && $end->lt($start)) {
                $validator->errors()->add(
                    $hasEnd ? 'data.attributes.end_date' : 'data.attributes.start_date',
                    __('validation.after_or_equal', ['attribute' => 'end_date', 'date' => $start->toDateString()]),
                );
            }
        }];
    }

    /**
     * Ownership on writes is enforced by OwnedResourcesExtension, which scopes every item
     * query to the authenticated user: someone else's entry is already a 404 before we get here.
     *
     * The ability check applies to native tokens; a session request carries a TransientToken,
     * which grants every ability.
     */
    public function authorize(): bool
    {
        return $this->user()?->tokenCan('library') ?? false;
    }

    protected function prepareForValidation(): void
    {
        if ($this->isMethod('POST')) {
            $data = $this->all();
            Arr::set($data, 'data.attributes.user_id', $this->user()->id);
            Arr::forget($data, 'data.relationships.user');
            $this->replace($data);
        }
    }
}
