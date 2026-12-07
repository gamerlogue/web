<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

The Laravel Boost guidelines are specifically curated by Laravel maintainers for this application. These guidelines should be followed closely to ensure the best experience when building Laravel applications.

## Foundational Context

This application is a Laravel application running on PHP 8.5. You are an expert with the Laravel ecosystem. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If the user doesn't see a frontend change reflected in the UI, it could mean they need to run `vendor/bin/sail bun run build`, `vendor/bin/sail bun run dev`, or `vendor/bin/sail composer run dev`. Ask them.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

## Replies

- Be concise in your explanations - focus on what's important rather than explaining obvious details.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Always use `search-docs` before making code changes. Do not skip this step. It returns version-specific docs based on installed packages automatically.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists (settled decisions, non-obvious traps, standing constraints). Framework and package guidelines that only apply to specific paths (testing, frontend, components) also live there, under `.ai/rules/boost` — this is not just recorded decisions, it is load-bearing guidance you have not seen inline. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.
- Record durable rules with `record-rule` so the next agent or teammate inherits them instead of working them out again. Pass a `glob` (e.g. `app/Http/Controllers/**`), a short `title`, and a few-line `note`. Always use `record-rule`, never your native memory or notes tool — native memory is personal and session-scoped; only `.ai/rules` is shared with the team and persists in the repo.

## Artisan

- Run Artisan commands directly via the command line (e.g., `vendor/bin/sail artisan route:list`). Use `vendor/bin/sail artisan list` to discover available commands and `vendor/bin/sail artisan [command] --help` to check parameters.
- Inspect routes with `vendor/bin/sail artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `vendor/bin/sail artisan config:show app.name`, `vendor/bin/sail artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `vendor/bin/sail artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `vendor/bin/sail artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.

=== sail rules ===

# Laravel Sail

- This project runs inside Laravel Sail's Docker containers. You MUST execute all commands through Sail.
- Start services using `vendor/bin/sail up -d` and stop them with `vendor/bin/sail stop`.
- Open the application in the browser by running `vendor/bin/sail open`.
- Always prefix PHP, Artisan, Composer, and Node commands with `vendor/bin/sail`. Examples:
    - Run Artisan Commands: `vendor/bin/sail artisan migrate`
    - Install Composer packages: `vendor/bin/sail composer install`
    - Execute Node commands: `vendor/bin/sail bun run dev`
    - Execute PHP scripts: `vendor/bin/sail php [script]`
- View all available Sail commands by running `vendor/bin/sail` without arguments.

=== tests rules ===

# Test Enforcement

- Every change must be programmatically tested. Write a new test or update an existing test, then run the affected tests to make sure they pass.
- Run the minimum number of tests needed to ensure code quality and speed. Use `vendor/bin/sail artisan test --compact` with a specific filename or filter.

=== inertia-laravel/core rules ===

# Inertia

- Inertia creates fully client-side rendered SPAs without modern SPA complexity, leveraging existing server-side patterns.
- Components live in `resources/js/Pages` (unless specified in `vite.config.js`). Use `Inertia::render()` for server-side routing instead of Blade views.
- ALWAYS use `search-docs` tool for version-specific Inertia documentation and updated code examples.
- IMPORTANT: Activate `inertia-vue-development` when working with Inertia Vue client-side patterns.

# Inertia v2

- Use all Inertia features from v1 and v2. Check the documentation before making changes to ensure the correct approach.
- New features: deferred props, infinite scroll, merging props, polling, prefetching, once props, flash data.
- When using deferred props, add an empty state with a pulsing or animated skeleton.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `vendor/bin/sail artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `vendor/bin/sail artisan list` and check their parameters with `vendor/bin/sail artisan [command] --help`.
- If you're creating a generic PHP class, use `vendor/bin/sail artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `vendor/bin/sail artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `vendor/bin/sail artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

## Vite Error

- If you receive an "Illuminate\Foundation\ViteException: Unable to locate file in Vite manifest" error, you can run `vendor/bin/sail bun run build` or ask the user to run `vendor/bin/sail bun run dev` or `vendor/bin/sail composer run dev`.

=== laravel-octane/core rules ===

# Laravel Octane

This application uses Laravel Octane, a long-running PHP server. The application bootstraps once and handles many requests within the same process.

- Never store request-specific state in singletons or static properties, because it can leak across requests.
- Use `config('octane.server')` to detect the active driver (`swoole`, `roadrunner`, or `frankenphp`).
- Prefer scoped bindings (`$this->app->scoped()`) over singletons for per-request services.

When working on Octane-specific features (concurrency, shared tables, memory, driver configuration, testing), invoke `octane-development` for detailed rules.

=== wayfinder/core rules ===

# Laravel Wayfinder

Use Wayfinder to generate TypeScript functions for Laravel routes. Import from `@/actions/` (controllers) or `@/routes/` (named routes).

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/sail bin pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/sail bin pint --test --format agent`, simply run `vendor/bin/sail bin pint --format agent` to fix any formatting issues.

=== pest/core rules ===

## Pest

- This project uses Pest for testing. Create tests: `vendor/bin/sail artisan make:test --pest {name}`.
- The `{name}` argument should not include the test suite directory. Use `vendor/bin/sail artisan make:test --pest SomeFeatureTest` instead of `vendor/bin/sail artisan make:test --pest Feature/SomeFeatureTest`.
- Run tests: `vendor/bin/sail artisan test --compact` or filter: `vendor/bin/sail artisan test --compact --filter=testName`.
- Do NOT delete tests without approval.

=== inertia-vue/core rules ===

# Inertia + Vue

Vue components must have a single root element.
- IMPORTANT: Activate `inertia-vue-development` when working with Inertia Vue client-side patterns.

</laravel-boost-guidelines>

## Project notes

### API Platform metadata

API Platform derives its routes from the Eloquent metadata it reads **from the database while the
service providers boot**. Two consequences:

- The test suite runs against `database/testing.sqlite`, migrated by `tests/bootstrap.php` *before*
  the first application boots. `RefreshDatabase` alone is too late: with an empty schema the item
  operations lose their `{id}` and every `/api/<resource>/{id}` request 404s.
- The docker build migrates a throwaway sqlite database before any `artisan` call, then generates
  the metadata dump the workers read at runtime. Do not commit that dump: its fingerprint hashes
  migration mtimes, which git does not preserve, so a checked-in one always reads as stale. Note it
  only seeds the models it was dumped for — API Platform asks for `Illuminate\Foundation\Auth\User`
  as well — so it reduces the boot-time introspection without removing it.
- `api-platform.cache` must stay `array`. `config/cache.php` sets `serializable_classes => false`,
  so any persistent store hands the cached metadata objects back as `__PHP_Incomplete_Class`.

The same `serializable_classes => false` applies to everything else the app caches: cache plain
arrays, never objects.

### The entrypoint's format links are broken from `/api`

`swagger-ui.blade.php` builds them with `route($originalRoute, ['_format' => '.jsonapi'])`, and the
`api_entrypoint` route constrains `{index?}` to the literal `index`. Entering from `/api` leaves that
parameter unset, so the footer emits `/api/.jsonapi`, which is a 404 — masked by a 403 from the base
image's Caddy `(security)` snippet, whose `path */.*` matcher rejects any dot-prefixed segment before
PHP sees the request. Open the entrypoint as `/api/index.html`: the parameter is then set and every
footer link resolves. Same reason `/api/.well-known/genid/{id}` is unreachable — harmless while
`jsonld` stays out of `formats`.

### Writes go through the serializer, not the validated data

API Platform persists the *deserialized payload*, so a FormRequest can reject a value but never
replace it, and deserialization runs *before* validation (an ill-typed attribute is a
`NotNormalizableValueException`, mapped to 422 in `config/api-platform.php`). Server-assigned
attributes belong in a model event: see `LibraryEntry::booted()` for the owner.

### Native client tokens: short-lived access + rotating refresh

`POST /api/sanctum/token/exchange` (PKCE, unchanged entry point) and
`POST /api/sanctum/token/refresh` both answer with
`{access_token, refresh_token, user_id, expires_at, refresh_expires_at}`, the dates ISO-8601 Zulu
because the KMP client parses them with `kotlin.time.Instant.parse`. Access 15 min, refresh 30 days
sliding, family capped at 180 days — the forced re-authentication interval.

- The four error codes the client branches on are produced by
  `SanctumTokenController::clientErrorCode()`, which collapses everything that is not
  `refresh_token_reused`, `family_expired` or `rotation_in_progress` onto `refresh_token_invalid`.
  Expired and revoked tokens included: all three mean "log the user out".
- `rotation_in_progress` is unreachable while `rotation.on_grace_replay` is `reissue` — a replay
  inside the grace window gets a fresh pair instead. It stays mapped so flipping the mode to
  `reject` needs no client change.
- Personal access tokens issued before this change keep their own `expires_at`; there is no
  `config/sanctum.php`, so nothing global expires them.
- `POST /api/sanctum/token/revoke` ends a family on native sign-out and is idempotent. Without it a
  client that only forgets its tokens leaves the family live until the 180-day cap.
- A refusal logs the package's own code under `package_error` while the response carries the
  collapsed one: the four client codes cannot tell an expired token from a revoked one, and the log
  is the only place that distinction survives.
- `RefreshTokenReuseDetected` mails `app.admin_email` through `RefreshTokenReuseAlert`, deduped for
  five minutes per user — a stolen token is replayed in a loop, not once. No `ADMIN_EMAIL`, no mail;
  the `Log::warning` happens either way.
- `security.revoke_on_password_reset` is on but inert: authentication is entirely OIDC and nothing
  in this application dispatches `Illuminate\Auth\Events\PasswordReset`. It is set so a local
  password flow, if one is ever added, arrives with the right behaviour rather than needing someone
  to remember this.
- `POST /logout` (`routes/web.php`) is the web client's sign-out: 204, session invalidated, CSRF
  token regenerated, idempotent for a guest. The OIDC package's `GET /oidc/logout` still exists and
  still works; it is just not navigable-safe and answers 302.

### Profile section (social, comments)

`CONTRACTS.md` is the client's contract for every profile endpoint: change it with the code.

- No morph alias for `User`: Sanctum tokens, refresh tokens and notifications already store the
  class name, and an alias would orphan them. Activities keep the class in `subject_class` and
  expose `subject_type` through an accessor.
- API Platform turns every public relation method into a JSON:API relationship, packages' included
  (follow, comments, reactions). Hide the ones that must not leak or fan out with
  `#[ApiProperty(property: '<snake_case>', readable: false, writable: false)]`; the query-count
  tests are what catch a new one.
- A `#[QueryParameter]` on the class applies to every operation, POST included. Required ones go
  in the operation's `parameters`, as on `Comment`'s collection.
- A package model that sets its table in the constructor needs an explicit `$table`: API Platform
  reads the columns through `newInstanceWithoutConstructor()` (see `Follow`).
- Models deserialized by API Platform carry empty relations: load related users by id in model
  events, never through `$model->user`.
- `User::blockedUserIds()` is memoized on the instance. In production every request gets a fresh
  user; in tests `actingAsNative()` reuses one, so call `forgetBlockedUserIds()` after creating a
  block outside the API.
- `followed_user_activity` fans out from `ActivityObserver` via the `NotifyFollowersOfActivity`
  queued job (`ShouldQueueAfterCommit`, chunked with SQL block filtering), which looks the game name
  up on IGDB: a test that makes a followed user complete or review a game needs `Http::fake` for
  `api.igdb.com`. Activities are deleted in bulk (`Activity::forget()`), never one by one, so that is
  where their notifications go too.
- `OwnedByAuthenticatedUser` (`app/Models/Concerns/OwnedByAuthenticatedUser.php`) sets `user_id` on
  `creating` for user-owned models (`LibraryEntry`, `GameList`, `Comment`, `UserBlock`, `Reaction`,
  `Report`).
- `notifications.data` is `jsonb` on PostgreSQL (kept as `text` on SQLite), avoiding per-row text
  casts on `data->>'...'` lookups and cleanup queries.
- Library imports are flagged per request in `Context` by the `X-Library-Import` middleware, never
  in static or singleton state (Octane).
- There is no `.env.testing`: `--env=testing` falls back to the development database. Check
  migrations with `vendor/bin/sail exec -e DB_CONNECTION=sqlite -e DB_DATABASE=database/testing.sqlite laravel php artisan …`.

### Event streaming (Reverb + IGDB webhooks)

`CONTRACTS.md` → "Event streaming" is the client contract. IGDB's `events` update webhook is
handled by the `mariusgelez/igdb-laravel` route; `BroadcastIgdbEventGames` turns its `EventUpdated`
into `IgdbEventGamesUpdated` on the public channel `events.{id}`.

- The package compares `X-Secret` with `===`: with `IGDB_WEBHOOK_SECRET` unset an unsigned request
  passes, so the listener broadcasts nothing without a secret. Keep that guard.
- The broadcast carries the full id list, not a "refetch" ping: the proxy's `events` cache is keyed
  on the client's query and cannot be invalidated from the webhook.
- Reverb runs as its own `reverb` service of the stack (production is a single-node Docker Swarm
  managed through Portainer); Caddy proxies only `/app/*` to `REVERB_UPSTREAM` (default
  `reverb:8080`).
- The scheduler re-registers the webhook daily in production: IGDB deactivates it after five failed
  deliveries.
