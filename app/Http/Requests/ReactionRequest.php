<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Exceptions\ApiDomainException;
use App\Models\Comment;
use App\Models\GameList;
use App\Models\LibraryEntry;
use App\Models\Reaction;
use App\Traits\ResolvesInteractionTarget;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ReactionRequest extends FormRequest
{
    use ResolvesInteractionTarget;

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $creating = $this->isMethod('POST');
        if (! $creating && ! $this->isMethod('PATCH')) {
            return [];
        }

        return [
            'data.attributes.reactable_type' => [Rule::requiredIf($creating), Rule::prohibitedIf(! $creating), Rule::in(self::INTERACTION_TYPES)],
            'data.attributes.reactable_id' => [
                Rule::requiredIf($creating),
                Rule::prohibitedIf(! $creating),
                'integer:strict',
                'min:1',
                // One reaction per subject: changing it is a PATCH.
                Rule::unique('reactions', 'reactable_id')->where('user_id', $this->user()?->id)->where('reactable_type', $this->input('data.attributes.reactable_type')),
            ],
            'data.attributes.type' => ['required', 'string', 'max:32'],
        ];
    }

    /**
     * Reviews and lists only take a like; comments take a like or any single emoji.
     *
     * @return list<Closure(Validator): void>
     */
    public function after(): array
    {
        return [function (Validator $validator): void {
            if ((! $this->isMethod('POST') && ! $this->isMethod('PATCH')) || $validator->errors()->isNotEmpty()) {
                return;
            }

            if ($this->isMethod('POST')) {
                $target = $this->interactionTarget('data.attributes.reactable_type', 'data.attributes.reactable_id');
            } else {
                $reaction = Reaction::where('user_id', $this->user()?->id)->find($this->route('id'));
                if ($reaction === null) {
                    return;
                }
                /** @var LibraryEntry|GameList|Comment|null $target */
                $target = $reaction->reactable;
                if ($target !== null) {
                    $target->ensureVisibleTo($this->user());
                    if ($target instanceof LibraryEntry && ! $target->hasReview()) {
                        throw new ApiDomainException(422, 'review_required', 'Only a library entry with a review can be liked or commented.');
                    }
                }
            }

            if ($target === null) {
                $validator->errors()->add('data.attributes.reactable_id', __('validation.exists', ['attribute' => 'reactable_id']));

                return;
            }

            $type = (string) $this->input('data.attributes.type');
            $emoji = preg_match('/^\X$/u', $type) === 1 && preg_match('/\p{Extended_Pictographic}|\p{Regional_Indicator}|\x{20E3}/u', $type) === 1;
            if ($type !== Reaction::LIKE && ! ($target instanceof Comment && $emoji)) {
                $validator->errors()->add('data.attributes.type', 'Use "like", or a single emoji on a comment.');
            }
        }];
    }

    /**
     * Writes are limited to the caller's own reactions by OwnedResourcesExtension.
     */
    public function authorize(): bool
    {
        return $this->user()?->tokenCan('profile') ?? false;
    }
}
