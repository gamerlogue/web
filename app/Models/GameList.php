<?php

declare(strict_types=1);

namespace App\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\QueryParameter;
use App\Enums\Visibility;
use App\Http\Requests\GameListRequest;
use App\Models\Concerns\HasLikesAndComments;
use App\Models\Concerns\OwnedByAuthenticatedUser;
use App\Observers\GameListObserver;
use Database\Factories\GameListFactory;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Symfony\Component\TypeInfo\Type\BuiltinType;
use Symfony\Component\TypeInfo\Type\NullableType;
use Symfony\Component\TypeInfo\TypeIdentifier;

#[ObservedBy(GameListObserver::class)]
#[ApiResource(
    shortName: 'List',
    description: 'A custom, optionally ranked list of games curated by a user.',
    operations: [
        new GetCollection(uriTemplate: '/lists', order: ['id' => 'ASC']),
        new Get(uriTemplate: '/lists/{id}'),
        new Post(uriTemplate: '/lists'),
        new Patch(uriTemplate: '/lists/{id}'),
        new Delete(uriTemplate: '/lists/{id}'),
    ],
    rules: GameListRequest::class
)]
#[ApiProperty(description: 'The user who owns this list, always the authenticated user on creation.', property: 'user', writable: false)]
#[ApiProperty(property: 'user_id', writable: false)]
#[ApiProperty(description: 'The games of the list, ordered by position.', property: 'items', writable: false)]
#[ApiProperty(description: 'How many games the list holds.', property: 'items_count', writable: false)]
#[ApiProperty(description: 'How many users liked the list.', property: 'likes_count', writable: false)]
#[ApiProperty(description: 'Whether the caller liked the list.', property: 'liked_by_me', writable: false)]
#[ApiProperty(description: 'How many comments the list has, replies excluded.', property: 'comments_count', writable: false)]
#[ApiProperty(
    description: 'Null for a plain list; for a tier list its tiers, best first, each {id: string up to 36 chars, label, color: #RRGGBB}. Items of a removed tier go back to no tier.',
    property: 'tiers',
    nativeType: new NullableType(new BuiltinType(TypeIdentifier::ARRAY))
)]
#[ApiProperty(property: 'comments', readable: false, writable: false)]
#[ApiProperty(property: 'reactions', readable: false, writable: false)]
#[ApiProperty(property: 'reaction_counts', readable: false, writable: false)]
#[QueryParameter('filter[user]', description: "Read another user's public lists instead of the caller's", constraints: ['uuid'])]
#[QueryParameter('filter[contains_game]', description: 'Only lists holding this IGDB game', constraints: ['integer', 'min:1'])]
class GameList extends Model
{
    /** @use HasFactory<GameListFactory> */
    use HasFactory;

    use HasLikesAndComments;
    use OwnedByAuthenticatedUser;

    protected $hidden = ['id'];

    protected $fillable = ['user_id', 'name', 'description', 'visibility', 'is_ranked', 'tiers'];

    /** @var array<string, mixed> */
    protected $attributes = ['visibility' => 'public', 'is_ranked' => false];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['is_ranked' => 'boolean', 'visibility' => Visibility::class, 'tiers' => 'array'];
    }

    protected static function booted(): void
    {
        // An item never points at a tier the list no longer has.
        static::saved(static function (self $list): void {
            if ($list->wasChanged('tiers')) {
                ListItem::where('list_id', $list->id)
                    ->whereNotNull('tier')
                    ->whereNotIn('tier', $list->tierIds())
                    ->update(['tier' => null]);
            }
        });
    }

    /**
     * @return list<string>
     */
    public function tierIds(): array
    {
        return array_column($this->tiers ?? [], 'id');
    }

    /**
     * Someone else's private list does not exist for the caller; a list of a profile they may not
     * see is refused like the profile.
     */
    public function ensureVisibleTo(User $viewer): void
    {
        if ($this->user_id === $viewer->id) {
            return;
        }
        User::findOrFail($this->user_id)->ensureProfileVisibleTo($viewer);
        abort_if($this->visibility !== Visibility::Public, 404);
    }

    /**
     * Every counter a list document shows: its items, likes and comments.
     *
     * @param  Builder<static>  $query
     */
    public function scopeWithCounters(Builder $query): void
    {
        $query->withCount('items')->withInteractionCounts();
    }

    /**
     * Counted by the query (withCounters) on reads; a write response counts on its own.
     *
     * @return Attribute<int, never>
     */
    protected function itemsCount(): Attribute
    {
        return Attribute::get(fn (?int $value): int => $value ?? $this->items()->count());
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<ListItem, $this>
     */
    public function items(): HasMany
    {
        // chaperone() hands every item its list, which the JSON:API linkage of an included item reads.
        return $this->hasMany(ListItem::class, 'list_id')->orderBy('position')->orderBy('id')->chaperone('list');
    }
}
