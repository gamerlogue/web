<?php

declare(strict_types=1);

namespace App\Providers;

use ApiPlatform\JsonApi\Serializer\CollectionNormalizer;
use ApiPlatform\JsonApi\Serializer\ErrorNormalizer;
use ApiPlatform\JsonApi\Serializer\ItemDenormalizer;
use ApiPlatform\JsonApi\Serializer\ItemNormalizer as JsonApiItemNormalizer;
use ApiPlatform\Metadata\IriConverterInterface;
use ApiPlatform\Metadata\Property\Factory\PropertyMetadataFactoryInterface;
use ApiPlatform\Metadata\Property\Factory\PropertyNameCollectionFactoryInterface;
use ApiPlatform\Metadata\Resource\Factory\ResourceMetadataCollectionFactoryInterface;
use ApiPlatform\Metadata\ResourceAccessCheckerInterface;
use ApiPlatform\Metadata\ResourceClassResolverInterface;
use ApiPlatform\Metadata\SubtypeResolverInterface;
use App\Models\Comment;
use App\Models\GameList;
use App\Models\LibraryEntry;
use App\Models\ListItem;
use App\Models\User;
use App\Serializer\CollectionMetaNormalizer;
use App\Serializer\DomainErrorNormalizer;
use App\Serializer\JsonApiResourceTypeDenormalizer;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\PropertyAccess\PropertyAccessorInterface;
use Symfony\Component\Serializer\Mapping\Factory\ClassMetadataFactoryInterface;
use Symfony\Component\Serializer\NameConverter\NameConverterInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // api-platform/laravel 5.1.0 builds the JSON:API denormalizer without `jsonapi.use_iri_as_id`, so it falls back
        // to true while the normalizer reads false: the PATCH id check then compares a scalar data.id with an IRI and
        // answers 409 to every update. Same wiring as ApiPlatformProvider plus the flag; drop it once upstream passes it.
        // See https://github.com/api-platform/core/issues/9056
        $this->app->singleton(ItemDenormalizer::class, static function (Application $app): ItemDenormalizer {
            $config = $app['config'];
            $defaultContext = $config->get('api-platform.serializer', []);
            $defaultContext[JsonApiItemNormalizer::STRICT_RESOURCE_TYPE] = (bool) $config->get('api-platform.jsonapi.strict_resource_type', false);

            return new ItemDenormalizer(
                $app->make(PropertyNameCollectionFactoryInterface::class),
                $app->make(PropertyMetadataFactoryInterface::class),
                $app->make(IriConverterInterface::class),
                $app->make(ResourceClassResolverInterface::class),
                $app->make(PropertyAccessorInterface::class),
                $app->make(NameConverterInterface::class),
                $app->make(ClassMetadataFactoryInterface::class),
                $defaultContext,
                $app->make(ResourceMetadataCollectionFactoryInterface::class),
                $app->make(ResourceAccessCheckerInterface::class),
                useIriAsId: (bool) $config->get('api-platform.jsonapi.use_iri_as_id', false),
                subtypeResolver: $config->get('api-platform.serializer.discriminator_map', false) ? $app->make(SubtypeResolverInterface::class) : null,
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Aliases for polymorphic columns. Not for users: their existing morphs (Sanctum tokens
        // first) store the class name, and an alias would orphan them.
        Relation::morphMap([
            'library_entry' => LibraryEntry::class,
            'list' => GameList::class,
            'list_item' => ListItem::class,
            'comment' => Comment::class,
        ]);

        RateLimiter::for('igdb', function (Request $request) {
            $limit = (int) config('services.igdb_proxy.rate_limit', 30);

            return [
                Limit::perMinute($limit)->by($request->user()?->getAuthIdentifier() ?? $request->ip()),
            ];
        });

        Authenticate::redirectUsing(static function (Request $request) {
            return route('oidc.login');
        });

        /** Single source of truth for the admin check shared by Telescope, Pulse, Horizon and the log viewer. */
        Gate::define('admin', static function (?User $user): bool {
            $adminEmail = config('app.admin_email');

            return is_string($adminEmail) && $adminEmail !== '' && $user?->email === $adminEmail;
        });

        Gate::define('viewLogViewer', static fn (?User $user): bool => app()->isLocal() || Gate::forUser($user)->allows('admin'));

        Gate::define('viewPulse', static fn (?User $user): bool => Gate::forUser($user)->allows('admin'));

        $this->app->extend(ItemDenormalizer::class, fn (ItemDenormalizer $service) => new JsonApiResourceTypeDenormalizer($service));
        $this->app->extend(ErrorNormalizer::class, fn (ErrorNormalizer $service) => new DomainErrorNormalizer($service));
        $this->app->extend(CollectionNormalizer::class, fn (CollectionNormalizer $service) => new CollectionMetaNormalizer($service));
    }
}
