<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\ReportReason;
use App\Enums\Visibility;
use App\Models\Comment;
use App\Models\GameList;
use App\Models\LibraryEntry;
use App\Models\Report;
use App\Models\User;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ReportRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        if (! $this->isMethod('POST')) {
            return [];
        }
        $type = $this->input('data.attributes.reportable_type');

        return [
            'data.attributes.reportable_type' => ['required', Rule::in(array_keys(Report::REPORTABLE_TYPES))],
            'data.attributes.reportable_id' => [
                'required',
                'string',
                'max:64',
                function (string $attribute, mixed $value, Closure $fail) use ($type): void {
                    if (! is_string($type) || ! is_string($value)) {
                        return;
                    }
                    $model = Report::REPORTABLE_TYPES[$type] ?? null;
                    if ($model === null) {
                        return;
                    }
                    if (! $this->isReportableTargetAccessible($model, $value)) {
                        $fail(__('validation.exists', ['attribute' => 'reportable_id']));
                    }
                },
                // One report per subject: a second one would only repeat the first.
                Rule::unique('reports', 'reportable_id')->where('user_id', $this->user()?->id)->where('reportable_type', $type),
            ],
            'data.attributes.reason' => ['required', Rule::enum(ReportReason::class)],
            'data.attributes.note' => ['sometimes', 'nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Validates ID format before querying (preventing PostgreSQL 22P02 errors) and ensures private
     * content belonging to other users cannot be enumerated, while still permitting reports across
     * blocks.
     *
     * @param  class-string<User|LibraryEntry|GameList|Comment>  $model
     */
    private function isReportableTargetAccessible(string $model, string $value): bool
    {
        if ($model === User::class) {
            return Str::isUuid($value) && User::whereKey($value)->exists();
        }

        if (preg_match('/^[1-9]\d*$/', $value) !== 1) {
            return false;
        }

        $target = $model::find((int) $value);
        if ($target === null) {
            return false;
        }

        $root = $target instanceof Comment ? $target->root() : $target;
        $viewerId = $this->user()?->id;

        if ($root instanceof GameList) {
            if ($root->user_id === $viewerId) {
                return true;
            }

            return $root->visibility === Visibility::Public && $root->user?->visibility === Visibility::Public;
        }

        return $root->user_id === $viewerId || $root->user?->visibility === Visibility::Public;
    }

    /**
     * Blocks do not stop a report: blocking an abuser and reporting them go together.
     */
    public function authorize(): bool
    {
        return $this->user()?->tokenCan('profile') ?? false;
    }
}
