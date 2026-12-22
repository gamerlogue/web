<?php

declare(strict_types=1);

namespace App\Extensions;

use ApiPlatform\Laravel\Eloquent\Extension\QueryExtensionInterface;
use ApiPlatform\Metadata\HttpOperation;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ParameterNotFound;
use App\Enums\Visibility;
use App\Exceptions\ApiDomainException;
use App\Models\Activity;
use App\Models\Comment;
use App\Models\Follow;
use App\Models\GameList;
use App\Models\LibraryEntry;
use App\Models\ListItem;
use App\Models\Notification;
use App\Models\Reaction;
use App\Models\Report;
use App\Models\User;
use App\Models\UserBlock;
use App\Serializer\CollectionMetaNormalizer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Context;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Scopes every query to what the authenticated user may see. Discovered automatically: API
 * Platform autoconfigures anything implementing QueryExtensionInterface.
 *
 * Writes are always limited to the caller's own resources, so someone else's is a 404.
 */
final class OwnedResourcesExtension implements QueryExtensionInterface
{
    /** When an entry entered the collection: on the service it came from, or else here. */
    private const string ADDED_AT = 'coalesce(added_at, created_at)';

    public function apply(Builder $builder, array $uriVariables, Operation $operation, mixed $context = []): Builder
    {
        $reading = request()->isMethod('GET');

        switch ($operation->getClass()) {
            case LibraryEntry::class:
                $this->assertValidIntegerId($uriVariables);
                /** @var Builder<LibraryEntry> $query */
                $query = $builder;
                $builder = $reading
                    ? $this->libraryEntries($query, $uriVariables, $operation)
                    : $query->where('user_id', auth()->id());
                break;
            case User::class:
                $this->assertValidUuidId($uriVariables);
                /** @var Builder<User> $query */
                $query = $builder;
                $builder = $reading
                    ? $this->users($query->withSocialContext(), $uriVariables, $operation)
                    : $query->whereKey(auth()->id());
                break;
            case GameList::class:
                $this->assertValidIntegerId($uriVariables);
                /** @var Builder<GameList> $query */
                $query = $builder;
                $builder = $reading
                    ? $this->lists($query, $uriVariables, $operation)
                    : $query->where('user_id', auth()->id());
                break;
            case ListItem::class:
                $this->assertValidIntegerId($uriVariables);
                /** @var Builder<ListItem> $query */
                $query = $builder;
                $builder = $reading
                    ? $this->listItems($query, $uriVariables, $operation)
                    : $query->whereHas('list', static fn (Builder $list) => $list->where('user_id', auth()->id()));
                break;
            case Report::class:
            case Follow::class:
            case UserBlock::class:
            case Reaction::class:
                $this->assertValidIntegerId($uriVariables);
                $builder->where('user_id', auth()->id());
                break;
            case Notification::class:
                $this->assertValidUuidId($uriVariables);
                /** @var Builder<Notification> $query */
                $query = $builder;
                $builder = $this->notifications($query, $operation);
                break;
            case Comment::class:
                $this->assertValidIntegerId($uriVariables);
                /** @var Builder<Comment> $query */
                $query = $builder;
                $builder = match (request()->method()) {
                    'GET' => $this->comments($query, $uriVariables, $operation),
                    // CommentRequest authorizes deletions, open to the thread's owner too.
                    'DELETE' => $query,
                    default => $query->where('user_id', auth()->id()),
                };
                break;
            case Activity::class:
                $this->assertValidIntegerId($uriVariables);
                /** @var Builder<Activity> $query */
                $query = $builder;
                $builder = $this->activities($query, $uriVariables, $operation);
                break;
        }

        /** @var Builder<Model> $builder */
        return $builder;
    }

    /**
     * The caller's library, another user's with filter[user], or with filter[game_id] and
     * filter[has_review]=true alone the reviews of that game by everyone the caller may see.
     *
     * @param  Builder<LibraryEntry>  $builder
     * @param  array<string, mixed>  $uriVariables
     * @return Builder<LibraryEntry>
     */
    private function libraryEntries(Builder $builder, array $uriVariables, Operation $operation): Builder
    {
        $builder->with(['user' => $this->socialContext(...)])->withInteractionCounts();

        if ($uriVariables !== []) {
            return $builder->where('user_id', auth()->id());
        }

        // Mirrors LibraryEntry::hasReview(): `{}` is what the mutator stores for no details, `[]` and
        // null what older rows may hold. `<>` and `NOT IN` are never true on null.
        $noDetails = ['{}', '[]'];
        $hasReview = $this->parameter($operation, 'filter[has_review]');
        match ($hasReview) {
            'true' => $builder->where(static fn (Builder $query) => $query->where('review', '<>', '')->orWhereNotIn('rating_details', $noDetails)->orWhereNotNull('rating')),
            'false' => $builder
                ->whereNull('rating')
                ->where(static fn (Builder $query) => $query->whereNull('review')->orWhere('review', ''))
                ->where(static fn (Builder $query) => $query->whereNull('rating_details')->orWhereIn('rating_details', $noDetails)),
            default => $builder,
        };

        $ownedOn = $this->parameter($operation, 'filter[owned_on]');
        if ($ownedOn !== null) {
            $builder->whereJsonContains('owned_on', $ownedOn);
        }

        $addedAt = $this->parameter($operation, 'filter[added_at]');
        foreach (['gte' => '>=', 'lte' => '<='] as $key => $operator) {
            $bound = $addedAt[$key] ?? null;
            // An unreadable date is ignored, as DateFilter does for the other dates.
            $day = is_string($bound) ? date_create_immutable($bound) : false;
            if ($day !== false) {
                $builder->whereDate(DB::raw(self::ADDED_AT), $operator, $day);
            }
        }
        $this->sortByServiceDates($builder);

        $gameReviews = $hasReview === 'true' && $this->parameter($operation, 'filter[game_id]') !== null
            && $this->parameter($operation, 'filter[user]') === null && ! request()->boolean('current_user');
        if (! $gameReviews) {
            $ownerId = $this->ownerFilter($operation);
            if ($ownerId !== null) {
                $this->assertProfileVisible(User::findOrFail($ownerId));
            }

            return $builder->where('user_id', $ownerId ?? auth()->id());
        }

        /** @var User $viewer */
        $viewer = auth()->user();
        $builder->whereNotIn('user_id', $viewer->blockedUserIds())
            ->where(static fn (Builder $query) => $query
                ->where('user_id', $viewer->id)
                ->orWhereIn('user_id', User::where('visibility', Visibility::Public)->select('id')));

        // FilterQueryExtension runs first, so every other filter is already on the builder.
        $average = (clone $builder)->toBase()->reorder()->avg('rating');
        Context::addHidden(CollectionMetaNormalizer::CONTEXT, ['average_rating' => $average === null ? null : round((float) $average, 2)]);

        return $builder;
    }

    /**
     * SortFilter only orders by plain columns: an entry no service dated counts from its creation
     * here, and one never changed on a service comes last in both directions.
     *
     * @param  Builder<LibraryEntry>  $builder
     */
    private function sortByServiceDates(Builder $builder): void
    {
        $query = $builder->getQuery();
        $query->orders = collect($query->orders)->map(static fn (array $order): array => match ($order['column'] ?? null) {
            'added_at' => ['type' => 'Raw', 'sql' => self::ADDED_AT . ' ' . $order['direction']],
            'service_updated_at' => ['type' => 'Raw', 'sql' => 'service_updated_at is null, service_updated_at ' . $order['direction']],
            default => $order,
        })->all() ?: null;
    }

    /**
     * Someone else's private list does not exist for the caller (404); every list of a private
     * profile is refused as such (403).
     *
     * @param  Builder<GameList>  $builder
     * @param  array<string, mixed>  $uriVariables
     * @return Builder<GameList>
     */
    private function lists(Builder $builder, array $uriVariables, Operation $operation): Builder
    {
        // The JSON:API document links every list to its owner and items, included or not.
        $builder->withCount('items')->with(['user' => $this->socialContext(...), 'items'])->withInteractionCounts();
        if ($uriVariables !== []) {
            $this->assertProfileVisible(GameList::find($uriVariables['id'])?->user);

            return $this->visibleLists($builder);
        }

        $ownerId = $this->ownerFilter($operation);
        if ($ownerId !== null) {
            $this->assertProfileVisible(User::findOrFail($ownerId));
            $builder->where('visibility', Visibility::Public);
        }
        $builder->where('user_id', $ownerId ?? auth()->id());

        $gameId = $this->parameter($operation, 'filter[contains_game]');
        if ($gameId !== null) {
            $builder->whereHas('items', static fn (Builder $items) => $items->where('game_id', $gameId));
        }

        return $builder;
    }

    /**
     * Items follow the visibility of their list.
     *
     * @param  Builder<ListItem>  $builder
     * @param  array<string, mixed>  $uriVariables
     * @return Builder<ListItem>
     */
    private function listItems(Builder $builder, array $uriVariables, Operation $operation): Builder
    {
        // An included list carries its items_count and its own item linkage.
        $builder->with(['list' => static fn ($list) => $list->withCount('items')->withInteractionCounts(), 'list.items']);
        $listId = $uriVariables === [] ? $this->parameter($operation, 'filter[list]') : ListItem::find($uriVariables['id'])?->list_id;
        if ($listId === null) {
            return $builder->whereHas('list', static fn (Builder $list) => $list->where('user_id', auth()->id()));
        }

        $this->assertProfileVisible(GameList::find($listId)?->user);

        return $builder->where('list_id', $listId)->whereHas('list', fn (Builder $list) => $this->visibleLists($list));
    }

    /**
     * Any profile can be read, except across a block; the serializer hides what a private one does
     * not share.
     *
     * @param  Builder<User>  $builder
     * @param  array<string, mixed>  $uriVariables
     * @return Builder<User>
     */
    private function users(Builder $builder, array $uriVariables, Operation $operation): Builder
    {
        /** @var User $viewer */
        $viewer = auth()->user();
        $template = $operation instanceof HttpOperation ? $operation->getUriTemplate() : null;

        if ($template === '/users/{id}/followers' || $template === '/users/{id}/following') {
            $owner = User::findOrFail($uriVariables['id']);
            $this->assertProfileVisible($owner);
            $relation = $template === '/users/{id}/followers' ? $owner->followers() : $owner->followings();

            return $builder->whereIn('users.id', $relation->getQuery()->select($template === '/users/{id}/followers' ? 'followables.user_id' : 'followable_id'))
                ->whereNotIn('users.id', $viewer->blockedUserIds());
        }
        if ($uriVariables !== []) {
            $user = User::find($uriVariables['id']);
            if ($user !== null && $viewer->isBlockedWith($user)) {
                throw ApiDomainException::userBlocked();
            }

            return $builder;
        }

        $search = $this->parameter($operation, 'filter[search]');
        if (! is_string($search)) {
            // Without a search the collection is the "current user" endpoint: it holds the caller
            // and no one else, so a client that does not know its own id can still fetch itself.
            return $builder->whereKey($viewer->id);
        }

        $builder->whereNotIn('users.id', $viewer->blockedUserIds());

        // Every word has to appear in the nickname, first or last name, so "mario ros" finds Mario Rossi.
        foreach (preg_split('/\s+/', mb_strtolower(trim($search)), flags: PREG_SPLIT_NO_EMPTY) ?: [] as $word) {
            $pattern = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $word) . '%';
            $builder->where(static fn (Builder $query) => $query
                ->whereRaw("LOWER(nickname) LIKE ? ESCAPE '!'", [$pattern])
                ->orWhereRaw("LOWER(first_name) LIKE ? ESCAPE '!'", [$pattern])
                ->orWhereRaw("LOWER(last_name) LIKE ? ESCAPE '!'", [$pattern]));
        }

        return $builder;
    }

    /**
     * @param  Builder<GameList>  $builder
     * @return Builder<GameList>
     */
    private function visibleLists(Builder $builder): Builder
    {
        return $builder->where(static fn (Builder $query) => $query
            ->where('user_id', auth()->id())
            ->orWhere('visibility', Visibility::Public));
    }

    /**
     * A profile's activities: the caller's own by default, another user's with filter[user], or
     * those of everyone the caller follows with filter[feed]=true. Activities of private profiles
     * and across blocks are recorded but never read by others, and neither is anything about
     * someone else's private list.
     *
     * @param  Builder<Activity>  $builder
     * @param  array<string, mixed>  $uriVariables
     * @return Builder<Activity>
     */
    private function activities(Builder $builder, array $uriVariables, Operation $operation): Builder
    {
        /** @var User $viewer */
        $viewer = auth()->user();
        $builder->with([
            'user' => $this->socialContext(...),
            // Each kind of subject with what its own document links or counts.
            'subject' => fn (MorphTo $subject) => $subject
                ->constrain([
                    User::class => static function (Builder $user): void {
                        /** @var Builder<User> $user */
                        $user->withSocialContext();
                    },
                    GameList::class => static function (Builder $list): void {
                        /** @var Builder<GameList> $list */
                        $list->withCount('items')->withInteractionCounts();
                    },
                    LibraryEntry::class => static function (Builder $entry): void {
                        /** @var Builder<LibraryEntry> $entry */
                        $entry->withInteractionCounts();
                    },
                ])
                ->morphWith([
                    LibraryEntry::class => ['user' => $this->socialContext(...)],
                    GameList::class => ['user' => $this->socialContext(...), 'items'],
                ]),
        ]);

        if ($uriVariables !== []) {
            $activity = Activity::with('user')->find($uriVariables['id']);
            if ($activity !== null && $activity->user_id !== $viewer->id) {
                $this->assertProfileVisible($activity->user);
            }
        } elseif ($this->parameter($operation, 'filter[feed]') === 'true') {
            $builder->whereIn('user_id', $viewer->followings()->select('followable_id'))
                ->whereNotIn('user_id', $viewer->blockedUserIds())
                ->whereIn('user_id', User::where('visibility', Visibility::Public)->select('id'));
        } else {
            $ownerId = $this->parameter($operation, 'filter[user]');
            if ($ownerId !== null && $ownerId !== $viewer->id) {
                $this->assertProfileVisible(User::findOrFail($ownerId));
            }
            $builder->where('user_id', $ownerId ?? $viewer->id);
        }

        return $builder
            ->where(static fn (Builder $query) => $query
                ->where('subject_class', '<>', (new GameList)->getMorphClass())
                ->orWhere('user_id', $viewer->id)
                // subject_id is a string column and Postgres has no varchar = bigint operator. CHAR(20) fits
                // any bigint on every driver; Postgres compares bpchar ignoring the padding.
                ->orWhereIn('subject_id', GameList::where('visibility', Visibility::Public)->selectRaw('CAST(id AS CHAR(20))')))
            // "A followed B" names B too, who may have blocked the caller.
            ->where(static fn (Builder $query) => $query
                ->where('subject_class', '<>', User::class)
                ->orWhereNotIn('subject_id', $viewer->blockedUserIds()));
    }

    /**
     * The comments on one review, list or comment, in a thread the caller may see. Comments by
     * users in a block with the caller are left out, as are their replies (unreachable without
     * them).
     *
     * @param  Builder<Comment>  $builder
     * @param  array<string, mixed>  $uriVariables
     * @return Builder<Comment>
     */
    private function comments(Builder $builder, array $uriVariables, Operation $operation): Builder
    {
        /** @var User $viewer */
        $viewer = auth()->user();
        if ($uriVariables !== []) {
            Comment::find($uriVariables['id'])?->ensureVisibleTo($viewer);
        } else {
            $type = (string) $this->parameter($operation, 'filter[commentable_type]');
            $id = (int) $this->parameter($operation, 'filter[commentable_id]');
            /** @var class-string<LibraryEntry|GameList|Comment> $class */
            $class = Relation::getMorphedModel($type);
            $class::findOrFail($id)->ensureVisibleTo($viewer);
            $builder->where('commentable_type', $type)->where('commentable_id', $id);
        }

        $blocked = $viewer->blockedUserIds();

        return $builder->whereNotIn('user_id', $blocked)
            ->with([
                'user' => $this->socialContext(...),
                'commentable' => static fn (MorphTo $commentable) => $commentable->constrain([
                    LibraryEntry::class => static function (Builder $entry): void {
                        /** @var Builder<LibraryEntry> $entry */
                        $entry->withInteractionCounts();
                    },
                    GameList::class => static function (Builder $list): void {
                        /** @var Builder<GameList> $list */
                        $list->withCount('items')->withInteractionCounts();
                    },
                    Comment::class => static function (Builder $comment) use ($blocked, $viewer): void {
                        $comment->with('reactionCounts')
                            ->withCount(['comments as replies_count' => static fn (Builder $replies) => $replies->whereNotIn('user_id', $blocked)])
                            ->withMax(['reactions as my_reaction' => static fn (Builder $reactions) => $reactions->where('user_id', $viewer->id)], 'type');
                    },
                ]),
                'reactionCounts',
            ])
            ->withCount(['comments as replies_count' => static fn (Builder $replies) => $replies->whereNotIn('user_id', $blocked)])
            ->withMax(['reactions as my_reaction' => static fn (Builder $reactions) => $reactions->where('user_id', $viewer->id)], 'type');
    }

    /**
     * @param  Builder<Notification>  $builder
     * @return Builder<Notification>
     */
    private function notifications(Builder $builder, Operation $operation): Builder
    {
        $builder->where('notifiable_type', User::class)->where('notifiable_id', auth()->id());

        return match ($this->parameter($operation, 'filter[unread]')) {
            'true' => $builder->whereNull('read_at'),
            'false' => $builder->whereNotNull('read_at'),
            default => $builder,
        };
    }

    /**
     * Counters and flags for every user a document embeds.
     *
     * @param  BelongsTo<User, covariant Model>  $relation
     */
    private function socialContext(BelongsTo $relation): void
    {
        $relation->getQuery()->withSocialContext();
    }

    /**
     * A missing owner means a missing resource, which the query itself turns into a 404.
     */
    private function assertProfileVisible(?User $owner): void
    {
        $owner?->ensureProfileVisibleTo(auth()->user());
    }

    /**
     * Rejects malformed UUID path parameters before PostgreSQL raises SQLSTATE[22P02].
     *
     * @param  array<string, mixed>  $uriVariables
     */
    private function assertValidUuidId(array $uriVariables): void
    {
        if (array_key_exists('id', $uriVariables) && (! is_string($uriVariables['id']) || ! Str::isUuid($uriVariables['id']))) {
            abort(404);
        }
    }

    /**
     * Rejects malformed integer path parameters before PostgreSQL raises SQLSTATE[22P02].
     *
     * @param  array<string, mixed>  $uriVariables
     */
    private function assertValidIntegerId(array $uriVariables): void
    {
        if (array_key_exists('id', $uriVariables) && preg_match('/^[1-9]\d*$/', (string) $uriVariables['id']) !== 1) {
            abort(404);
        }
    }

    /**
     * The other user named by filter[user], or null for the caller. current_user=true always means
     * the caller, whatever else is asked.
     */
    private function ownerFilter(Operation $operation): ?string
    {
        $ownerId = request()->boolean('current_user') ? null : $this->parameter($operation, 'filter[user]');

        return $ownerId === auth()->id() ? null : $ownerId;
    }

    private function parameter(Operation $operation, string $key): mixed
    {
        $value = $operation->getParameters()?->get($key)?->getValue();

        return $value instanceof ParameterNotFound ? null : $value;
    }
}
