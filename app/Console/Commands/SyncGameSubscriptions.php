<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Traits\MatchesGameSites;
use Closure;
use Illuminate\Console\Command;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use MariusGelez\IGDBLaravel\Builder;
use Psr\Http\Message\StreamInterface;
use Throwable;

/**
 * Rebuilds, per market, the snapshot of the games included with Xbox Game Pass and PlayStation
 * Plus (CONTRACTS.md, "Subscription services"). GameSubscriptionsController only reads it, so a
 * request never waits on Microsoft, Sony or IGDB.
 *
 * A source that fails or comes back empty leaves that service's part of the market's previous
 * snapshot in place: a bad day at one store must not empty a tier for everyone.
 *
 * @phpstan-type Snapshot array<int, array<string, list<string>>>
 * @phpstan-type Product array{id: string, name: string}
 */
final class SyncGameSubscriptions extends Command
{
    use MatchesGameSites;

    public const string XBOX = 'xbox_game_pass';

    public const string PLAYSTATION = 'playstation_plus';

    public const string UBISOFT = 'ubisoft_plus';

    public const string EA_PLAY = 'ea_play';

    /**
     * The tiers each service can report, in the order the endpoint answers them. The last two have
     * no catalogue to walk and are looked up per request instead (GameSubscriptionsController).
     *
     * @var array<string, list<string>>
     */
    public const array TIERS = [
        self::XBOX => ['essential', 'premium', 'ultimate', 'pc'],
        self::PLAYSTATION => ['extra', 'premium'],
        self::UBISOFT => ['classics', 'premium'],
        self::EA_PLAY => ['play', 'pro'],
    ];

    /** IGDB's external_game_source for the Microsoft Store and the PlayStation Store. */
    private const int MICROSOFT_SOURCE = 11;

    private const int PLAYSTATION_SOURCE = 36;

    /** PS1, PS2, PS3, PSP, PS Vita, PS4 and PS5 on IGDB, for the name fallback. */
    private const array PLAYSTATION_PLATFORMS = [7, 8, 9, 38, 46, 48, 167];

    /** Windows, Xbox, Xbox 360, Xbox One and Xbox Series X|S on IGDB, for the same fallback. */
    private const array XBOX_PLATFORMS = [6, 11, 12, 49, 169];

    /** The display catalog answers a few dozen products per call; it is asked only about leftovers. */
    private const int PRODUCT_TITLE_BATCH = 50;

    /** IGDB answers at most 500 rows per query. */
    private const int IGDB_BATCH = 500;

    private const int PLAYSTATION_PAGE = 100;

    /** A store id resolved to an IGDB game stays resolved; one IGDB does not know yet may appear. */
    private const int RESOLUTION_TTL = 30 * 86_400;

    private const int RESOLUTION_MISS_TTL = 7 * 86_400;

    /** The concept sits in the first tenth of a product page: the rest is never read. */
    private const int PRODUCT_PAGE_BYTES = 262_144;

    private const int PRODUCT_PAGE_POOL = 8;

    protected $signature = 'subscriptions:sync';

    protected $description = 'Rebuilds the per-market snapshot of the games included with Xbox Game Pass and PlayStation Plus';

    /** @var array<string, array{external: int, name: int, dropped: int}> */
    private array $matches = [];

    public function handle(): int
    {
        /** @var array<string, string> $markets */
        $markets = (array) config('services.game_subscriptions.markets');

        foreach ($markets as $market => $language) {
            $this->syncMarket($market, $language);
        }

        return self::SUCCESS;
    }

    public static function snapshotKey(string $market): string
    {
        return 'game_subscriptions.market.' . $market;
    }

    /**
     * The market a client asked for: uppercased, and the configured default when it is not one of
     * the markets the snapshots are built for.
     */
    public static function market(mixed $market): string
    {
        /** @var array<string, string> $markets */
        $markets = (array) config('services.game_subscriptions.markets');
        $normalized = is_string($market) ? Str::upper($market) : '';

        return array_key_exists($normalized, $markets)
            ? $normalized
            : (string) config('services.game_subscriptions.default_market');
    }

    private function syncMarket(string $market, string $language): void
    {
        $key = self::snapshotKey($market);
        /** @var Snapshot $previous */
        $previous = Cache::get($key, []);
        $this->matches = [];

        $fresh = [
            self::XBOX => $this->source($market, self::XBOX, fn (): ?array => $this->xbox($market, $language)),
            self::PLAYSTATION => $this->source($market, self::PLAYSTATION, fn (): ?array => $this->playstation($market, $language)),
        ];

        $snapshot = [];
        foreach ($fresh as $service => $tiersByGame) {
            $tiersByGame ??= self::serviceOf($previous, $service);
            foreach ($tiersByGame as $igdbId => $tiers) {
                $snapshot[$igdbId][$service] = $tiers;
            }
        }

        Cache::forever($key, $snapshot);

        $this->components->info(sprintf(
            '%s: %d games, %d on Game Pass, %d on PlayStation Plus. %s',
            $market,
            count($snapshot),
            count($fresh[self::XBOX] ?? []),
            count($fresh[self::PLAYSTATION] ?? []),
            collect($this->matches)
                ->map(static fn (array $counts, string $service): string => sprintf(
                    '%s: %d by store id, %d by name, %d dropped',
                    $service,
                    $counts['external'],
                    $counts['name'],
                    $counts['dropped'],
                ))
                ->implode('; '),
        ));
    }

    /**
     * @param  Closure(): (array<int, list<string>>|null)  $fetch
     * @return array<int, list<string>>|null null when the service must keep its previous snapshot
     */
    private function source(string $market, string $service, Closure $fetch): ?array
    {
        try {
            $fetched = $fetch();
        } catch (Throwable $exception) {
            Log::warning('Game subscription source failed', ['market' => $market, 'service' => $service, 'exception' => $exception]);

            return null;
        }

        if ($fetched === null) {
            Log::warning('Game subscription source came back empty', ['market' => $market, 'service' => $service]);
        }

        return $fetched;
    }

    /**
     * @param  Snapshot  $snapshot
     * @return array<int, list<string>>
     */
    private static function serviceOf(array $snapshot, string $service): array
    {
        $tiersByGame = [];
        foreach ($snapshot as $igdbId => $services) {
            if (isset($services[$service])) {
                $tiersByGame[$igdbId] = $services[$service];
            }
        }

        return $tiersByGame;
    }

    /**
     * @return array<int, list<string>>|null
     */
    private function xbox(string $market, string $language): ?array
    {
        /** @var array<string, string> $sigls */
        $sigls = (array) config('services.game_subscriptions.xbox.sigls');
        $lists = [];
        foreach ($sigls as $name => $sigl) {
            $products = $this->sigl($sigl, $market, $language);
            if ($products === []) {
                Log::warning('Game Pass list is empty', ['market' => $market, 'sigl' => $name]);

                return null;
            }
            $lists[$name] = $products;
        }

        $games = $this->resolveXbox(array_values(array_unique(array_merge(...array_values($lists)))), $market, $language);

        // Ultimate plays the console library and includes EA Play; PC Game Pass includes EA Play too.
        return self::tiersByGame(self::XBOX, [
            'essential' => $lists['essential'],
            'premium' => $lists['premium'],
            'ultimate' => array_merge($lists['ultimate'], $lists['console'], $lists['ea_play']),
            'pc' => array_merge($lists['pc'], $lists['ea_play']),
        ], $games);
    }

    /**
     * IGDB carries only part of the Microsoft Store's ids, so a product it has none for falls back
     * to the store's own title. The title costs a call, so it is asked for the leftovers only, and
     * a game found that way is kept under the product's resolution key like any other.
     *
     * @param  list<string>  $productIds
     * @return array<string, int> product id => IGDB game
     */
    private function resolveXbox(array $productIds, string $market, string $language): array
    {
        $games = $this->resolveExternal(self::XBOX, self::MICROSOFT_SOURCE, $productIds);
        $this->count(self::XBOX, 'external', count($games));

        foreach ($this->productTitles(array_values(array_diff($productIds, array_keys($games))), $market, $language) as $productId => $title) {
            $igdbId = $this->igdbGameByName($title, self::XBOX_PLATFORMS);
            if ($igdbId === null) {
                continue;
            }
            Cache::put(self::resolutionKey(self::XBOX, $productId), ['igdb_id' => $igdbId], self::RESOLUTION_TTL);
            $games[$productId] = $igdbId;
            $this->count(self::XBOX, 'name', 1);
        }

        $this->count(self::XBOX, 'dropped', count($productIds) - count($games));

        return $games;
    }

    /**
     * The store's own titles, which its catalog lists do not carry.
     *
     * @param  list<string>  $productIds
     * @return array<string, string> product id => title, the ones the catalog answers only
     */
    private function productTitles(array $productIds, string $market, string $language): array
    {
        $titles = [];
        foreach (array_chunk($productIds, self::PRODUCT_TITLE_BATCH) as $batch) {
            /** @var iterable<array-key, mixed> $products */
            $products = Http::acceptJson()
                ->timeout(15)
                ->get((string) config('services.game_subscriptions.xbox.display_catalog_url') . '/v7.0/products', [
                    'bigIds' => implode(',', $batch),
                    'market' => $market,
                    'languages' => $language . '-' . Str::lower($market),
                ])
                ->throw()
                ->json('Products', []);

            foreach ($products as $product) {
                $productId = data_get($product, 'ProductId');
                $title = data_get($product, 'LocalizedProperties.0.ProductTitle');
                if (is_string($productId) && is_string($title) && $title !== '') {
                    $titles[Str::upper($productId)] = $title;
                }
            }
        }

        return $titles;
    }

    private function count(string $service, string $kind, int $by): void
    {
        $this->matches[$service] ??= ['external' => 0, 'name' => 0, 'dropped' => 0];
        $this->matches[$service][$kind] += $by;
    }

    /**
     * @return list<string> the Microsoft Store ids in the list; its first element describes the
     *                      list itself and carries no product id
     */
    private function sigl(string $sigl, string $market, string $language): array
    {
        return Http::acceptJson()
            ->timeout(15)
            ->get((string) config('services.game_subscriptions.xbox.catalog_url') . '/sigls/v2', [
                'id' => $sigl,
                'language' => $language . '-' . Str::lower($market),
                'market' => $market,
            ])
            ->throw()
            ->collect()
            ->pluck('id')
            ->filter(static fn (mixed $id): bool => is_string($id) && $id !== '')
            ->map(static fn (string $id): string => Str::upper($id))
            ->unique()
            ->values()
            ->all();
    }

    /**
     * @return array<int, list<string>>|null
     */
    private function playstation(string $market, string $language): ?array
    {
        /** @var array<string, string> $categories */
        $categories = (array) config('services.game_subscriptions.playstation.categories');
        /** @var array<string, Collection<int, Product>> $lists */
        $lists = [];
        foreach ($categories as $name => $category) {
            $products = $this->category($category, $market, $language);
            if ($products->isEmpty()) {
                Log::warning('PlayStation Plus category is empty', ['market' => $market, 'category' => $name]);

                return null;
            }
            $lists[$name] = $products;
        }

        /** @var Collection<int, Product> $all */
        $all = $lists['catalog']->concat($lists['classics'])->unique('id');
        $games = $this->resolvePlaystation($all, $market, $language);

        // Premium carries the Game Catalog on top of the Classics Catalog.
        return self::tiersByGame(self::PLAYSTATION, [
            'extra' => $lists['catalog']->pluck('id')->all(),
            'premium' => $all->pluck('id')->all(),
        ], $games);
    }

    /**
     * @return Collection<int, Product>
     */
    private function category(string $category, string $market, string $language): Collection
    {
        /** @var Collection<int, Product> $products */
        $products = collect();
        $total = 0;
        $offset = 0;

        do {
            $grid = $this->playstationRequest($market, $language)
                ->get('/api/graphql/v1/op', [
                    'operationName' => 'categoryGridRetrieve',
                    'variables' => json_encode([
                        'id' => $category,
                        'pageArgs' => ['size' => self::PLAYSTATION_PAGE, 'offset' => $offset],
                        'sortBy' => null,
                        'filterBy' => [],
                        'facetOptions' => [],
                    ], JSON_THROW_ON_ERROR),
                    'extensions' => json_encode([
                        'persistedQuery' => [
                            'version' => 1,
                            'sha256Hash' => (string) config('services.game_subscriptions.playstation.persisted_query_hash'),
                        ],
                    ], JSON_THROW_ON_ERROR),
                ])
                ->throw()
                ->json('data.categoryGridRetrieve');

            $total = max($total, (int) data_get($grid, 'pageInfo.totalCount', 0));
            /** @var iterable<array-key, mixed> $rows */
            $rows = data_get($grid, 'products', []);
            $page = collect($rows)
                ->filter(static fn (mixed $product): bool => is_array($product) && is_string($product['id'] ?? null) && is_string($product['name'] ?? null))
                ->map(static fn (array $product): array => ['id' => (string) $product['id'], 'name' => (string) $product['name']])
                ->values();
            $products = $products->concat($page);
            $offset += self::PLAYSTATION_PAGE;
        } while ($page->isNotEmpty() && $offset < $total);

        return $products->unique('id')->values();
    }

    private function playstationRequest(string $market, string $language): PendingRequest
    {
        return Http::baseUrl('https://web.np.playstation.com')
            ->acceptJson()
            ->withHeaders([
                // Required even on a GET: without it the store answers 400 for a missing CSRF token.
                'content-type' => 'application/json',
                'x-psn-store-locale-override' => $language . '-' . $market,
            ])
            ->timeout(15);
    }

    /**
     * The catalog lists products while IGDB knows the concept behind them, so each product is
     * resolved to its concept first. A product neither route finds is dropped, never guessed.
     *
     * @param  Collection<int, Product>  $products
     * @return array<string, int> product id => IGDB game
     */
    private function resolvePlaystation(Collection $products, string $market, string $language): array
    {
        $concepts = $this->concepts($products->pluck('id')->all(), $market, $language);
        $games = $this->resolveExternal(self::PLAYSTATION, self::PLAYSTATION_SOURCE, array_values(array_unique($concepts)));

        $resolved = [];
        foreach ($products as $product) {
            $byStoreId = $games[$concepts[$product['id']] ?? ''] ?? null;
            $igdbId = $byStoreId ?? $this->igdbGameByName($product['name'], self::PLAYSTATION_PLATFORMS);
            if ($igdbId === null) {
                $this->count(self::PLAYSTATION, 'dropped', 1);

                continue;
            }
            $this->count(self::PLAYSTATION, $byStoreId === null ? 'name' : 'external', 1);
            $resolved[$product['id']] = $igdbId;
        }

        return $resolved;
    }

    /**
     * The product page's embedded state is the only place the store tells which concept a product
     * belongs to. The concept never changes, so it is kept well past a daily run and only the
     * products the store added since cost a page; the pages still go a handful at a time, because
     * a market's first run has several hundred of them and the store answers each in seconds.
     *
     * @param  list<string>  $productIds
     * @return array<string, string> product id => concept, the resolved ones only
     */
    private function concepts(array $productIds, string $market, string $language): array
    {
        // A market's own products answer only on its own storefront: a European id redirects on en-us.
        $locale = $language . '-' . Str::lower($market);

        $resolved = [];
        $unknown = [];
        foreach (array_unique($productIds) as $productId) {
            $cached = Cache::get(self::conceptKey($productId));
            if (! is_array($cached)) {
                $unknown[] = $productId;

                continue;
            }
            if ($cached['concept'] !== null) {
                $resolved[$productId] = $cached['concept'];
            }
        }

        foreach (array_chunk($unknown, self::PRODUCT_PAGE_POOL) as $batch) {
            // A pooled request never throws: a failure comes back in place of its response.
            $responses = Http::pool(static fn (Pool $pool): array => array_map(
                static fn (string $productId): mixed => $pool->withUserAgent(self::USER_AGENT)
                    ->timeout(15)
                    ->withOptions(['stream' => true])
                    ->get("https://store.playstation.com/{$locale}/product/{$productId}"),
                $batch,
            ));

            foreach ($batch as $index => $productId) {
                $response = $responses[$index] ?? null;
                if (! $response instanceof Response || $response->failed()) {
                    continue;
                }
                $concept = self::conceptIn($response->toPsrResponse()->getBody());
                Cache::put(
                    self::conceptKey($productId),
                    ['concept' => $concept],
                    $concept === null ? self::RESOLUTION_MISS_TTL : self::RESOLUTION_TTL,
                );
                if ($concept !== null) {
                    $resolved[$productId] = $concept;
                }
            }
        }

        return $resolved;
    }

    private static function resolutionKey(string $service, string $storeId): string
    {
        return 'game_subscriptions.' . $service . '.' . $storeId;
    }

    private static function conceptKey(string $productId): string
    {
        return 'game_subscriptions.playstation_concept.' . $productId;
    }

    /**
     * Reads the page only as far as the concept, a fraction of the hundreds of kilobytes the store
     * serves. The stream is left to the response to close: closing it here would detach a body that
     * is answered more than once.
     */
    private static function conceptIn(StreamInterface $body): ?string
    {
        if ($body->isSeekable()) {
            $body->rewind();
        }

        $read = '';
        while (! $body->eof() && strlen($read) < self::PRODUCT_PAGE_BYTES) {
            $read .= $body->read(16_384);
            if (preg_match('/"Concept:(\d+)"/', $read, $matches) === 1) {
                return $matches[1];
            }
        }

        return null;
    }

    /**
     * The fallback for a product IGDB has no store id for: a single same-titled game on one of the
     * service's platforms, compared with the review sites' rules. Anything else is dropped.
     *
     * @param  list<int>  $platforms
     */
    private function igdbGameByName(string $name, array $platforms): ?int
    {
        // The title as the store gives it comes first: an edition is often a release of its own on
        // IGDB ("Age of Empires III: Definitive Edition" is not the 2005 game), and dropping the
        // tail outright hands the catalogue's entry to the wrong game.
        foreach (array_unique([self::storeTitle($name), self::withoutEdition(self::storeTitle($name))]) as $title) {
            if ($title === '') {
                continue;
            }

            /** @var iterable<array-key, array<string, mixed>> $games */
            $games = (new Builder('games'))
                ->select(['id', 'name'])
                ->where('name', '~', $title)
                ->whereIn('platforms', $platforms)
                ->limit(50)
                ->get();
            $candidates = collect($games)
                ->filter(static fn (array $game): bool => self::sameTitle((string) ($game['name'] ?? ''), $title))
                ->values();

            if ($candidates->count() === 1) {
                return (int) $candidates->first()['id'];
            }
        }

        return null;
    }

    /** Drops the platform tails the store appends, and the quotes IGDB cannot take. */
    private static function storeTitle(string $name): string
    {
        $stripped = preg_replace(
            [
                '/[\[(][^)\]]*(?:PS[0-9]|Xbox|Windows|PC|Game Preview)[^)\]]*[\])]/iu',
                '/\s*[-–—:]?\s*(?:for\s+)?Windows(?:\s*10|\s*11)?\s*$/iu',
                '/\s*[-–—:]?\s*Xbox(?:\s*(?:One|360|Series\s*X\|?S?|Series\s*S\|?X?))?(?:\s*(?:&|and|\+)\s*(?:PC|Windows|Xbox[^-–—]*))?\s*$/iu',
                '/\s*[-–—:]?\s*(?:Game Preview|Windows Edition|PC Edition|Console Edition)\s*$/iu',
                '/\s*[-–—:]?\s*PS[0-9](?:\s*(?:&|and)\s*PS[0-9])?\s*$/iu',
                '/["“”]/u',
            ],
            '',
            $name,
        );

        return trim((string) $stripped);
    }

    /** The same title without the edition the store sells it as, tried only when the full one found none. */
    private static function withoutEdition(string $title): string
    {
        $stripped = preg_replace(
            '/\s*[-–—:]?\s*(?:definitive|deluxe|ultimate|complete|standard|premium|gold|digital|remastered)\s+edition\s*$/iu',
            '',
            $title,
        );

        return trim((string) $stripped);
    }

    /**
     * @param  array<string, list<string>>  $tiers  the store ids in each tier
     * @param  array<string, int>  $games  store id => IGDB game
     * @return array<int, list<string>>
     */
    private static function tiersByGame(string $service, array $tiers, array $games): array
    {
        $byGame = [];
        foreach (self::TIERS[$service] as $tier) {
            foreach ($tiers[$tier] as $storeId) {
                $igdbId = $games[$storeId] ?? null;
                if ($igdbId !== null) {
                    $byGame[$igdbId][$tier] = true;
                }
            }
        }

        return array_map(static fn (array $included): array => array_keys($included), $byGame);
    }

    /**
     * Resolves store ids to IGDB games through external_games, keeping both hits and misses so a
     * daily run only asks IGDB about what the stores added since.
     *
     * @param  list<string>  $uids
     * @return array<string, int> the resolved store ids only
     */
    private function resolveExternal(string $service, int $source, array $uids): array
    {
        $resolved = [];
        $unknown = [];
        foreach ($uids as $uid) {
            $cached = Cache::get(self::resolutionKey($service, $uid));
            if (! is_array($cached)) {
                $unknown[] = $uid;

                continue;
            }
            if ($cached['igdb_id'] !== null) {
                $resolved[$uid] = $cached['igdb_id'];
            }
        }

        foreach (array_chunk($unknown, self::IGDB_BATCH) as $batch) {
            /** @var iterable<array-key, array<string, mixed>> $externals */
            $externals = (new Builder('external_games'))
                ->select(['uid', 'game'])
                ->where('external_game_source', $source)
                ->whereIn('uid', $batch)
                ->limit(self::IGDB_BATCH)
                ->get();
            $found = collect($externals)
                ->mapWithKeys(static fn (array $external): array => [Str::upper((string) ($external['uid'] ?? '')) => $external['game'] ?? null]);

            foreach ($batch as $uid) {
                $game = $found->get(Str::upper($uid));
                $igdbId = is_numeric($game) ? (int) $game : null;
                Cache::put(
                    self::resolutionKey($service, $uid),
                    ['igdb_id' => $igdbId],
                    $igdbId === null ? self::RESOLUTION_MISS_TTL : self::RESOLUTION_TTL,
                );
                if ($igdbId !== null) {
                    $resolved[$uid] = $igdbId;
                }
            }
        }

        return $resolved;
    }
}
