<?php

declare(strict_types=1);

namespace App\Models;

use ApiPlatform\Laravel\Eloquent\Filter\BooleanFilter;
use ApiPlatform\Laravel\Eloquent\Filter\DateFilter;
use ApiPlatform\Laravel\Eloquent\Filter\EqualsFilter;
use ApiPlatform\Laravel\Eloquent\Filter\JsonApi\SortFilter;
use ApiPlatform\Laravel\Eloquent\Filter\RangeFilter;
use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\QueryParameter;
use App\Enums\LibraryEntryCompletionStatus;
use App\Enums\LibraryEntryStatus;
use App\Http\Middleware\LibraryImport;
use App\Http\Requests\LibraryEntryFormRequest;
use App\Models\Concerns\HasLikesAndComments;
use App\Models\Concerns\OwnedByAuthenticatedUser;
use App\Observers\LibraryEntryObserver;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Enum;
use Symfony\Component\TypeInfo\Type\BuiltinType;
use Symfony\Component\TypeInfo\Type\NullableType;
use Symfony\Component\TypeInfo\TypeIdentifier;

/**
 * @property int[] $editions_ids
 * @property int[] $platforms_ids
 * @property string[] $owned_on
 * @property int[] $owned_platforms_ids
 * @property array<string, array{rating: int, review: string, weight?: int}>|null $rating_details
 */
#[ObservedBy(LibraryEntryObserver::class)]
#[ApiResource(
    shortName: 'LibraryEntry',
    description: "A user's entry in their game library, representing their interaction with a specific game.",
    middleware: [LibraryImport::class],
    rules: LibraryEntryFormRequest::class
)]
#[ApiProperty(description: 'Whether the review reveals plot details.', property: 'review_spoiler')]
#[ApiProperty(description: 'How many users liked the review.', property: 'likes_count', writable: false)]
#[ApiProperty(description: 'Whether the caller liked the review.', property: 'liked_by_me', writable: false)]
#[ApiProperty(description: 'How many comments the review has, replies excluded.', property: 'comments_count', writable: false)]
#[ApiProperty(property: 'comments', readable: false, writable: false)]
#[ApiProperty(property: 'reactions', readable: false, writable: false)]
#[ApiProperty(property: 'reaction_counts', readable: false, writable: false)]
#[ApiProperty(description: 'When the review text last changed, null if there never was one.', property: 'review_updated_at', writable: false)]
#[ApiProperty(description: 'When the game entered the collection on the external service it was imported from, null when no service reported it.', property: 'added_at')]
#[ApiProperty(description: 'When the entry last changed on the external service it was imported from.', property: 'service_updated_at')]
#[ApiProperty(description: 'The unique identifier of the game associated with this library entry.', property: 'game_id')]
#[ApiProperty(description: 'The unique identifier of the user who owns this library entry.', property: 'user_id')]
#[ApiProperty(description: 'The user who owns this library entry, always the authenticated user.', writable: false, property: 'user')]
#[ApiProperty(
    description: 'The unique identifiers of the game editions associated with this library entry.',
    property: 'editions_ids',
    nativeType: new BuiltinType(TypeIdentifier::ARRAY)
)]
#[ApiProperty(
    description: 'The unique identifiers of the platforms associated with this library entry.',
    property: 'platforms_ids',
    nativeType: new BuiltinType(TypeIdentifier::ARRAY)
)]
#[ApiProperty(
    description: 'The connected services (client-defined names, e.g. STEAM) whose import found the game owned there.',
    property: 'owned_on',
    nativeType: new BuiltinType(TypeIdentifier::ARRAY)
)]
#[ApiProperty(
    description: 'The unique identifiers of the platforms the user owns the game on.',
    property: 'owned_platforms_ids',
    nativeType: new BuiltinType(TypeIdentifier::ARRAY)
)]
#[ApiProperty(
    description: 'Per-aspect ratings keyed by a predefined aspect (gameplay, story, cast, technical, audio, longevity) or a free title, each {rating: int 0-100, review: string, weight?: int 0-100}; weight is how much the aspect counts in the overall rating, absent when every aspect counts the same; null when there are none.',
    property: 'rating_details',
    nativeType: new NullableType(new BuiltinType(TypeIdentifier::ARRAY))
)]
#[QueryParameter('filter[user]', description: "Read another user's library instead of the caller's, subject to their profile visibility", constraints: ['uuid'])]
#[QueryParameter('filter[has_review]', description: 'Filter library entries by whether they have a non-empty review', constraints: ['in:true,false'])]
#[QueryParameter('filter[owned_on]', description: 'Filter library entries by a service listed in owned_on', constraints: ['string', 'max:32'])]
#[QueryParameter('filter[game_id]', filter: EqualsFilter::class, property: 'game_id', description: 'Filter library entries by the associated game ID, or by any of several as an array (filter[game_id][]=1&filter[game_id][]=2); with filter[has_review]=true and no filter[user], the reviews of that game by every visible user')]
#[QueryParameter('filter[status]', filter: EqualsFilter::class, property: 'status', description: 'Filter library entries by play status, one of the values of the status attribute', constraints: [new Enum(LibraryEntryStatus::class)])]
#[QueryParameter('filter[completion_status]', filter: EqualsFilter::class, property: 'completion_status', description: 'Filter library entries by completion status, one of the values of the completion_status attribute', constraints: [new Enum(LibraryEntryCompletionStatus::class)])]
#[QueryParameter('filter[owned]', filter: BooleanFilter::class, property: 'owned', description: 'Filter library entries by whether the user owns the game')]
#[QueryParameter('filter[start_date]', filter: DateFilter::class, property: 'start_date', description: 'Filter library entries by start date, with the eq, gt, lt, gte and lte operators')]
#[QueryParameter('filter[end_date]', filter: DateFilter::class, property: 'end_date', description: 'Filter library entries by end date, with the eq, gt, lt, gte and lte operators')]
#[QueryParameter('filter[added_at]', description: 'Filter library entries by the day they were added on the service, or created here when no service reported it, with the gte and lte operators', constraints: ['array:gte,lte'])]
#[QueryParameter('filter[service_updated_at]', filter: DateFilter::class, property: 'service_updated_at', description: 'Filter library entries by the day they last changed on the service, with the eq, gt, lt, gte and lte operators')]
#[QueryParameter('filter[rating]', filter: RangeFilter::class, property: 'rating', description: 'Filter library entries by rating, with the gt, lt, gte and lte operators', constraints: ['array:gt,lt,gte,lte'])]
#[QueryParameter('filter[played_time]', filter: RangeFilter::class, property: 'played_time', description: 'Filter library entries by played time, with the gt, lt, gte and lte operators', constraints: ['array:gt,lt,gte,lte'])]
#[QueryParameter(
    'sort',
    filter: SortFilter::class,
    description: 'Comma-separated fields to sort by, descending when prefixed with "-" (e.g. "-rating,start_date")',
    properties: ['start_date', 'end_date', 'rating', 'played_time', 'created_at', 'updated_at', 'review_updated_at', 'likes_count', 'added_at', 'service_updated_at']
)]
class LibraryEntry extends Model
{
    use HasLikesAndComments;
    use OwnedByAuthenticatedUser;

    /** Collection dates of the external services, filled by the sync. */
    private const array SERVICE_DATES = ['added_at', 'service_updated_at'];

    private const string STATS_VERSION_KEY = 'profile_stats_version:';

    protected $hidden = ['id'];

    protected $fillable = [
        'user_id',
        'game_id',
        'status',
        'completion_status',
        'owned',
        'editions_ids',
        'platforms_ids',
        'owned_on',
        'owned_platforms_ids',
        'start_date',
        'end_date',
        'played_time',
        'rating',
        'rating_details',
        'review',
        'review_spoiler',
        'added_at',
        'service_updated_at',
    ];

    /** @var array<string, mixed> */
    protected $attributes = ['review_spoiler' => false];

    protected static function booted(): void
    {
        // Null and empty both mean "no review", so moving between them is not an edit.
        static::saving(static function (self $entry): void {
            if ((string) $entry->review !== (string) $entry->getOriginal('review')) {
                $entry->review_updated_at = now();
            }
        });

        // Any write changes the owner's statistics; bumping the version orphans every cached year.
        // Bulk queries skip model events, so their changes show once the cache expires (a day).
        $invalidateStats = static fn (self $entry) => Cache::forever(self::STATS_VERSION_KEY . $entry->user_id, (string) Str::uuid());
        static::saved($invalidateStats);
        static::deleted($invalidateStats);
    }

    /**
     * Refuses a caller who may not see this entry's owner. Only reviews are interacted with, so
     * an entry without one has nothing to show either.
     */
    public function ensureVisibleTo(User $viewer): void
    {
        User::findOrFail($this->user_id)->ensureProfileVisibleTo($viewer);
    }

    /**
     * A review is its text, its per-aspect details or its rating: any one is enough.
     */
    public function hasReview(): bool
    {
        return (string) $this->review !== '' || $this->rating_details !== null || $this->rating !== null;
    }

    public static function statsVersion(string $userId): string
    {
        return Cache::get(self::STATS_VERSION_KEY . $userId, 'initial');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'game_id' => 'int',
            'review_spoiler' => 'boolean',
            'review_updated_at' => 'datetime',
            'owned' => 'boolean',
            'editions_ids' => 'array',
            'platforms_ids' => 'array',
            'owned_on' => 'array',
            'owned_platforms_ids' => 'array',
            'start_date' => 'date',
            'end_date' => 'date',
            'played_time' => 'int',
            'rating' => 'float',
            'status' => LibraryEntryStatus::class,
            'completion_status' => LibraryEntryCompletionStatus::class,
        ];
    }

    /**
     * Stored as a JSON object, never a list: PHP decodes `{}` to an empty array, which would
     * serialize back as `[]`, so an empty set reads as null instead. A null review reads as "":
     * ConvertEmptyStringsToNull makes the validator see "" as null, so both pass validation.
     *
     * A weight is kept only where it was sent: its absence means every aspect counts the same.
     *
     * @return Attribute<array<string, array{rating: int, review: string, weight?: int}>|null, array<string, array{rating: int, review: string|null, weight?: int}>|null>
     */
    protected function ratingDetails(): Attribute
    {
        return Attribute::make(
            get: static fn (?string $value): ?array => array_map(
                static fn (array $detail): array => ['rating' => $detail['rating'], 'review' => (string) $detail['review']]
                    + (isset($detail['weight']) ? ['weight' => $detail['weight']] : []),
                json_decode($value ?? '{}', true, flags: JSON_THROW_ON_ERROR),
            ) ?: null,
            set: static fn (?array $value): string => json_encode((object) ($value ?? []), JSON_THROW_ON_ERROR),
        );
    }

    /**
     * Importing the services' dates is not an edit: it would mark a whole library as just updated.
     *
     * @param  Builder<static>  $query
     */
    protected function performUpdate(Builder $query): bool
    {
        $timestamps = $this->timestamps;
        $this->timestamps = $timestamps && array_diff(array_keys($this->getDirty()), self::SERVICE_DATES) !== [];

        try {
            return parent::performUpdate($query);
        } finally {
            $this->timestamps = $timestamps;
        }
    }

    /**
     * @return Attribute<CarbonImmutable|null, string|null>
     */
    protected function addedAt(): Attribute
    {
        return self::serviceDate();
    }

    /**
     * @return Attribute<CarbonImmutable|null, string|null>
     */
    protected function serviceUpdatedAt(): Attribute
    {
        return self::serviceDate();
    }

    /**
     * A plain day is that day at 00:00 UTC. Converted to the application timezone before storing: the
     * datetime cast keeps the sent wall clock and drops its offset, so the instant would read back
     * shifted and the sync would send it again every time. API Platform fills the model before
     * validating, so an unreadable date is left as it is for the form request to refuse.
     *
     * @return Attribute<CarbonImmutable|null, string|null>
     */
    private static function serviceDate(): Attribute
    {
        return Attribute::make(
            get: static fn (?string $value): ?CarbonImmutable => $value === null ? null : CarbonImmutable::parse($value),
            set: static fn (?string $value): ?string => $value === null || strtotime($value) === false
                ? $value
                : CarbonImmutable::parse($value, 'UTC')->setTimezone(config('app.timezone'))->toDateTimeString(),
        );
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
