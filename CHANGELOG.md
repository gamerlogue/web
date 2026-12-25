# Changelog

<a name="0.1.0"></a>
## 0.1.0

> Released on December 25, 2026

### ✨ Features

- [`9657a39`](https://github.com/gamerlogue/web/commit/9657a3987975d5f6e82429af383351dad0d3fb4d) Initial commit
- [`419630b`](https://github.com/gamerlogue/web/commit/419630bfdf1685f371352bb94104c7c3ba7e702a) Update Telescope access control to use environment variable for admin email
- [`9d7dde2`](https://github.com/gamerlogue/web/commit/9d7dde2447d81045e39d78995bec40f980afd7ad) Migrate tests to Pest framework and update composer dependencies
- [`f5d6682`](https://github.com/gamerlogue/web/commit/f5d66827c0757e00921c0c2acf8668298a37c4bd) Remove unused socialite service configurations
- [`9d1e777`](https://github.com/gamerlogue/web/commit/9d1e777053cc162319d86907b3c1ce3b44bc744e) Configure Pest as the testing framework and update project settings
- [`ed56bea`](https://github.com/gamerlogue/web/commit/ed56bea1bdad99c4c95fde2eea12819983374e5a) Implement IGDB proxy controller with caching and rate limiting
- [`17d2495`](https://github.com/gamerlogue/web/commit/17d2495a227630226a3d5dcb50ed8eb0dbe8d6c7) Add IGDB proxy routes with throttling middleware
- [`1585c2f`](https://github.com/gamerlogue/web/commit/1585c2ffdc1cc6d9c9832a8f5427e4e0f13c2aab) Integrate IGDB Laravel package and update proxy controller for caching
- <details><summary><a href="https://github.com/gamerlogue/web/commit/a5d16d16000e7aa90f921cb93b61354cdba379fd"><code>a5d16d1</code></a> <b>auth:</b> 🔑 Integrate OpenID Connect authentication</summary>

  > Integrates OpenID Connect to enable single sign-on (SSO) and leverage external identity providers for user authentication. This enhances security and simplifies user management by delegating authentication responsibilities.
  >
  > The `User` model is updated to utilize the OIDC trait for user mapping, simplifying its structure by removing direct activity logging which can be handled by other means or is not directly relevant to the OIDC user synchronization.
  >
  > Additional proxy ranges are trusted to ensure correct IP resolution in containerized or load-balanced environments, which is crucial for secure OIDC interactions. IDE and static analysis configurations are added to maintain code quality and consistency with the new dependencies.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/569bab48241faba35b48f0f0b277b4f34d83fc3a"><code>569bab4</code></a> <b>horizon:</b> :gear: Make Horizon admin email configurable</summary>

  > This change moves the Horizon admin email from a hardcoded value to an environment variable. This improves flexibility and maintainability, allowing the admin email to be configured without code changes. It also enhances security by not embedding a specific email in the codebase.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/8137896e9040ad66ac5767546399220862e8dc56"><code>8137896</code></a> ✨ Add specific trusted proxy headers</summary>

  > This change ensures the application correctly identifies the client's IP address, host, port, and protocol when deployed behind various proxy configurations. Explicitly trusting these `X-Forwarded-*` headers prevents issues with routing, session management, and security features that rely on accurate client information.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/d529a24f02dba9664352f87b872eeb895fbcfa08"><code>d529a24</code></a> <b>auth:</b> ✨ Add Sanctum API token generation endpoint</summary>

  > This change integrates Laravel Sanctum to enable secure API token generation. It allows authenticated users to obtain personal access tokens, which client applications can then use for stateless authentication when interacting with the API. This provides a robust solution for token-based authentication for SPAs and mobile applications.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/da8448d8d5ddb0ed13f86ae9bde58c4c65b26a14"><code>da8448d</code></a> ✨ Create personal access tokens table</summary>

  > This migration establishes the database structure required for managing personal access tokens. It enables secure API authentication, allowing users to generate and manage tokens for accessing application resources.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/a3a42a63005cf323a320a219018b202e3d820b1a"><code>a3a42a6</code></a> <b>auth:</b> ✨ Redirect with token and user ID</summary>

  > This change facilitates client-side authentication for external applications.
  > Redirecting with the token and user ID allows clients to directly capture details from the URL.
  > This streamlines the login process and improves integration with native applications.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/9571ab26310fbbe8e3419cc23a22b751571e6611"><code>9571ab2</code></a> <b>api:</b> ✨ Implement game library entries API</summary>

  > This change establishes the core infrastructure for users to manage their personal game libraries.
  > By integrating Api-Platform, it provides a robust and standardized JSON:API interface
  > for creating, reading, updating, and deleting `LibraryEntry` resources. This facilitates
  > future development of client-side applications that interact with user game data.
  > The setup includes custom serialization logic for plain IDs and error handling,
  > along with authentication redirects and user-specific data filtering to ensure security
  > and compliance with JSON:API specifications.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/3cd2fc05bbef954f9e6b84da4e4d249a79d3d302"><code>3cd2fc0</code></a> 📜 Add MIT license file</summary>

  > This ensures clear legal terms for the project, defining how the software can be used, modified, and distributed. It provides legal clarity for both contributors and users, fostering open-source collaboration.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/e8622bb3b8a7ae84a53c5694035bd19484fd0b13"><code>e8622bb</code></a> <b>logging:</b> ✨ Add deprecations logging channel</summary>

  > This dedicated channel ensures that deprecation warnings are captured and can be monitored separately from general application logs. It helps proactively identify and address deprecated code usage.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/3fdc96348db852287d7b23898eb68f87fc70a155"><code>3fdc963</code></a> <b>config:</b> ⚙️ Prioritize Redis for cache and queue failover</summary>

  > This change ensures that Redis is the first fallback option for both caching and queueing systems. This leverages Redis's in-memory data store for significantly faster and more resilient failover, improving overall application performance and reliability when primary connections are unavailable.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/4115f63e1effa9ba073711b72af0280827a5891b"><code>4115f63</code></a> 🔒 Define log viewer authorization gate</summary>

  > This gate restricts access to the log viewer to only the administrative user defined in the application configuration. This ensures sensitive log information remains protected and accessible only by authorized personnel.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/95d6d9f6ceb875534d5f52a40f1039121525d758"><code>95d6d9f</code></a> <b>logging:</b> ⚙️ Replace dynamic deprecation log channels with a file path</summary>

  > This update transitions the deprecation logging configuration from a dynamic set of channels to a fixed file path. This change simplifies the management and monitoring of PHP deprecation warnings by ensuring they are consistently written to a single, dedicated file. The previous setup, relying on `LOG_STACK` and server name, could lead to varied logging destinations, making it difficult to track all deprecation notices effectively.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/96fdba5f5b07058556bf77e1c5628711e9fd65e0"><code>96fdba5</code></a> <b>logs:</b> 🛂 Allow local access to log viewer</summary>

  > This change simplifies local development by granting direct access to the log viewer. It removes the need for developers to configure a specific admin email or log in as an administrator when working in a local environment, streamlining debugging efforts.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/700284faa86499d0a893f8ea63f1f82ecd559773"><code>700284f</code></a> <b>dev-tools:</b> ✨ Replace Laravel Debugbar with Clockwork</summary>

  > This change swaps out Laravel Debugbar for Clockwork as the primary local development debugging tool. Clockwork offers a more performant and less intrusive debugging experience, reducing resource overhead and providing clearer insights into application requests directly within the browser developer tools.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/c3c7e6d2a17822c63c451a3b94600cf0c2eb43f6"><code>c3c7e6d</code></a> <b>deps:</b> ✨ Add Laravel Boost package</summary>

  > Integrates Laravel Boost to leverage AI-assisted development. This package provides essential context and structure for AI models, aiming to enhance productivity and code quality within the Laravel application by streamlining the development process with intelligent assistance.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/44d83610c459b3fa57c53cd5e8bfd83d4b26f868"><code>44d8361</code></a> <b>root:</b> ✨ Show user login status on root endpoint</summary>

  > Previously, the root endpoint only returned a static "OK". This change enhances its utility by dynamically displaying the current authentication status and the logged-in user's name, providing immediate feedback for testing and debugging.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/eb7db281b74462f74df8f7cf1612ce53fcfc7352"><code>eb7db28</code></a> <b>prod-compose:</b> 🐳 Expose port 8000 for Laravel service</summary>

  > This port mapping is essential to make the Laravel application accessible from outside the Docker network in the production environment. It enables external systems, such as a reverse proxy or direct browser access, to connect to the web server running within the container.

  </details>
- [`6775545`](https://github.com/gamerlogue/web/commit/67755458389e1d5b86268f25e934d201bedee2b3) **db:** 🗃️ create notifications table migration
- [`96c4052`](https://github.com/gamerlogue/web/commit/96c4052b2306aa90330a31d87391501203e76251) **auth:** 🔒 restrict PATCH user requests to resource owner via UserFormRequest
- [`960b14c`](https://github.com/gamerlogue/web/commit/960b14c06dc65fd487ca99d368fe054758646535) **mcp:** 🚀 add MCP server configuration for Laravel Boost
- <details><summary><a href="https://github.com/gamerlogue/web/commit/404b7aa7f21639748ba087a0b8a2c44a92bf6afc"><code>404b7aa</code></a> <b>library:</b> ✨ add editions and platforms IDs to LibraryEntry model</summary>

  > - Updated LibraryEntryFormRequest to validate editions_ids and platforms_ids as arrays.
  > - Modified LibraryEntry model to include editions_ids and platforms_ids properties.
  > - Added migration to alter library_entries table for new editions_ids field.
  > - Enhanced LibraryEntryAuthorizationTest to check for new fields during entry creation.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/68859b2b5c4be3243a1d1de421d61b62f70fab11"><code>68859b2</code></a> <b>mcp:</b> 🚀 add MCP server configuration for Laravel Boost</summary>

  > - Introduced new configuration files for MCP server settings.
  > - Added command and arguments for Laravel Boost to streamline development.
  > - Updated .gitignore to exclude specific Laravel Boost files.

  </details>
- [`dfe5e74`](https://github.com/gamerlogue/web/commit/dfe5e74483f1bf8e7048223cce051c2ec490c81e) ⬆️ Upgrade to Laravel 13
- [`253401e`](https://github.com/gamerlogue/web/commit/253401ee7f18c0a5e5cca8d781d764f301c3df84) Feat(validation): ✨ add new validation messages for encoding and credential formats
- <details><summary><a href="https://github.com/gamerlogue/web/commit/f83bebea5530240f3a8ce8947ae54c403f287e9a"><code>f83bebe</code></a> <b>igdb:</b> Update event cache lifetime handling and improve tests</summary>

  > - Set a fixed cache lifetime of 5 seconds for event responses.
  > - Adjusted tests to verify caching behavior for event requests.
  > - Enhanced clarity and maintainability of cache logic in IgdbProxyController.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/50ce34a22bf0f34792d1e6b72dcaaf44a936db28"><code>50ce34a</code></a> 🔓 open the IGDB proxy to every endpoint and to guests</summary>

  > The allowlist limited the proxy to games and events, and auth:sanctum locked out
  > guests; both are gone. The route pattern keeps {path} to a single endpoint name,
  > so it cannot be used to reach anything but an IGDB endpoint.
  >
  > Rate limiting was already written to fall back to the client IP when there is no
  > authenticated user — until now dead code, since the middleware rejected guests
  > first. It is the main branch from here: IGDB_PROXY_RATE_LIMIT requests per minute
  > per IP.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/06d57cce6d0eb9e58e702fa8929acd03a3947163"><code>06d57cc</code></a> <b>queue:</b> ✨ run the queue under Horizon on Redis</summary>

  > Horizon was installed but the container ran queue:work, so the dashboard had
  > nothing to show and no snapshots were ever taken. compose.yaml and
  > compose.prod.yaml now extend a horizon service; the plain queue service stays
  > in the common file as a template.
  >
  > Three details that would have failed quietly:
  >
  > - healthcheck-horizon, not healthcheck-queue. The latter greps for the
  >   "queue:work" process while Horizon's supervisors run "horizon:work", so it
  >   would have restarted a healthy container.
  > - Redis moves from allkeys-lru to volatile-lru. It holds the queue, and
  >   eviction is not a connection failure: at maxmemory, pending jobs were
  >   disappearing with nothing to fall back to. Queue lists carry no TTL, so
  >   volatile-lru can only take cache entries that have one.
  > - stop_grace_period, because Docker's default 10s is below the supervisor's
  >   60s job timeout and tries is 1, so a long job would be killed rather than
  >   retried on every deploy.
  >
  > config/horizon.php keys supervisors by APP_ENV, and an environment missing from
  > that list is not an error: Horizon starts, supervises nothing and the queue
  > never drains. HorizonConfigurationTest fails if that mapping breaks.
  >
  > The failover connection stays in config/queue.php so that an environment still
  > set to it degrades to something that works, but it cannot be the default:
  > Horizon only watches the connection its supervisors name.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/b78a98eb7cd5e818cc69b9e4e79c65eaa7bf84a9"><code>b78a98e</code></a> <b>auth:</b> 🔒 bind the native authorization code with PKCE</summary>

  > The code handed to a native client was not tied to anything: whoever
  > intercepted the redirect on gamerlogue://auth/callback could redeem it, and any
  > app is free to register that scheme. issue() now requires a code_challenge with
  > S256 as the only accepted method — plain would bind the code to a value
  > readable in the very redirect it was stolen from — and exchange() requires the
  > verifier. The code is pulled from the cache before the challenge is checked, so
  > a wrong verifier burns it instead of leaving it up for another attempt.
  >
  > state is required too, and returned to the client untouched. That is a second
  > break for the client on top of PKCE, but it is the same coordinated release and
  > leaving it optional means the cross-app request forgery hole never closes.
  >
  > Tokens now expire after 30 days and carry explicit abilities instead of ['*'],
  > enforced in the two form requests. Note this covers reads as well: API Platform
  > routes every operation declared in `rules:` through them, GET included. Browser
  > sessions are unaffected, because Sanctum authenticates them with a
  > TransientToken that grants every ability — there is a test for that, since it
  > is how this would have locked the web out without anyone noticing.
  >
  > The redirect is built with Uri::withQuery(), which merges, so an allowlisted
  > HTTPS App Link that already carries a query keeps it.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/79c129c4eac15bdb376e3e34c67e57568e99e25a"><code>79c129c</code></a> <b>auth:</b> ✨ serve the Digital Asset Links statement</summary>

  > NATIVE_AUTH_REDIRECT_URIS already accepted an HTTPS redirect, so the App Link
  > that replaces the private-use scheme needed no backend change — only the part
  > that makes it verifiable. Package name and certificate fingerprints come from
  > the environment, so the client's values stay out of the repository and debug
  > and release can be configured per environment. Unset, the route 404s.
  >
  > The path is reachable in production: Caddy's (security) snippet rejects
  > dot-prefixed path segments but exempts /.well-known/* per RFC 8615. That
  > exemption is also why this works while /api/.well-known/genid/{id} does not.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/d982b4b4ac283b9c87595b30a983a9bca317bb18"><code>d982b4b</code></a> <b>security:</b> 🔒 trust only the application&#x27;s own hosts</summary>

  > localhost is on the list deliberately: the base image's HEALTHCHECK calls
  > http://localhost:${CADDY_HTTP_PORT}${HEALTHCHECK_PATH}. Caddy answers that path
  > itself today, but pointing HEALTHCHECK_PATH at Laravel's /up would otherwise
  > turn every healthcheck into a 403 and restart-loop the container.
  >
  > Trusted proxies were already restricted to the private ranges the Compose
  > network uses, so they are left alone.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/726ab5bca51f6cc48b3703dfda95011792325b38"><code>726ab5b</code></a> <b>observability:</b> 🔒 gate the Pulse dashboard</summary>

  > Pulse samples everything at 100% and had no gate at all, unlike Telescope,
  > Horizon and the log viewer. It now shares the same admin check, and the gate
  > test covers all four.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/365b05bda0862a6de2bb45c119b8c27d3bdbe59d"><code>365b05b</code></a> <b>jsonSchemas:</b> ✨ add schema for dependabot configuration</summary>

  > - Introduced a new entry for dependabot-v2.json schema.
  > - This allows for better validation and integration of dependabot configuration files.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/900e5f187d11118e93d11ddc7a24cd0257604f58"><code>900e5f1</code></a> <b>auth:</b> ✨ make the native authorize endpoint navigable</summary>

  > A CustomTabsIntent cannot drive a POST, so the client had no way to start the
  > flow: it opens a URL. GET /sanctum/token now mirrors OAuth 2.0's /authorize,
  > which is GET for the same reason.
  >
  > Dropping CSRF protection is acceptable here only because of what replaced it.
  > A cross-site trigger mints a code bound to a challenge whose verifier the
  > triggering page cannot pair, landing on an allowlisted redirect it cannot read,
  > and the request creates no token by itself — prefetchers and scanners produce
  > codes that expire unredeemed. Both are covered by tests. Should PKCE ever
  > become optional again, this endpoint stops being safe as a GET.
  >
  > An unauthenticated visitor is sent through OIDC and the intended URL carries
  > the parameters back, so the client does not reissue the request after login.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/d512b26227b4ea31e3e05afd0a940cd801caf714"><code>d512b26</code></a> <b>api:</b> ✨ scope the user collection to the caller</summary>

  > The client authenticates before it knows its own id, so it needs a way to ask
  > who it is. Rather than a parallel /api/me with its own serialisation, the
  > collection becomes that endpoint: OwnedResourcesExtension narrows it to the
  > caller, the way it already did for library entries, so GET /api/users returns
  > exactly one resource in the same JSON:API shape as everything else.
  >
  > The extension covers item operations too, so another user's resource is now a
  > 404 rather than a 403: the query is scoped before authorization runs, and the
  > response no longer reveals that the resource exists. Same shape as library
  > entries.
  >
  > The test that asserted the collection was closed now asserts something more
  > useful — four users exist and the caller sees one. That is what fails if the
  > extension ever stops being applied, where the old assertion would have passed
  > while the endpoint leaked the whole table.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/5cc92feb045c6d3d11fe8e495c35e5f1e0d5999e"><code>5cc92fe</code></a> <b>auth:</b> ✨ authenticate the web client through the session cookie</summary>

  > The web client was expected to hold a bearer token because the session could
  > not reach the API: statefulApi() was never called, and the API Platform routes
  > carry neither StartSession nor EnsureFrontendRequestsAreStateful. Both are
  > needed — statefulApi() alone would not have covered those routes, which are not
  > part of the 'api' middleware group.
  >
  > CORS moves off the wildcard, which a browser rejects outright once credentials
  > are allowed, to explicit origins from the environment. The native authorize
  > endpoint needs no CORS entry: the browser navigates to it rather than fetching
  > it.
  >
  > Not yet verified end to end. That needs the web client on its own subdomain and
  > a real OIDC session; what is verified here is the middleware chain, which is
  > the part that was missing. SANCTUM_STATEFUL_DOMAINS, SESSION_DOMAIN and
  > CORS_ALLOWED_ORIGINS have to be filled in per environment.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/e73b183313cee66cb3ddd6d41a0a8c3d07dd112d"><code>e73b183</code></a> <b>auth:</b> ✨ answer the App Link callback instead of 404ing</summary>

  > Nothing serves ${APP_URL}/auth/callback, so whenever Android does not intercept
  > the link — a desktop browser, an unverified install, a debug build before asset
  > links are published — the user meets a 404 holding an authorization code, at
  > the moment something has already gone wrong.
  >
  > The page processes nothing: the code in its URL is inert without the verifier
  > that never left the app.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/09071ef3535730ecbd9b70b789e733dd7776a03c"><code>09071ef</code></a> <b>dependencies:</b> ✨ add `phpdocumentor&#x2F;type-resolver` to project dependencies</summary>

  > - Updated `composer.json` and `composer.lock` to include `phpdocumentor/type-resolver@^2.0`.
  > - Ensures compatibility with PHP 7.4+ and resolves types for better static analysis.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/723c682394f16b2bbcf87b8880a1e3db18f1340c"><code>723c682</code></a> <b>dependencies:</b> ✨ add `reiarseni&#x2F;sanctum-refresh-token` to project dependencies</summary>

  > Refresh tokens for Sanctum with token families, rotation and reuse detection. Its
  > own suite passes on our stack — PHP 8.5.9, Laravel 13.30.1, Sanctum 4.3.3 — with 150
  > tests green and the two concurrency cases skipped, since row-level locking needs the
  > MySQL or PostgreSQL the package proves them on in CI.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/588587b93cba2fd17e4fdd8edf32d75bf7b2f076"><code>588587b</code></a> <b>auth:</b> ✨ leave a trace when a refresh token is replayed</summary>

  > A replayed refresh token means someone holds a credential they should not. The
  > family is already gone by the time the event fires, so without these listeners the
  > only symptom is a user complaining they were logged out.
  >
  > The listeners stay synchronous because they read the client address off the request;
  > the mail is queued because the request has already been refused and should not wait
  > on SMTP. The alert is deduped for five minutes per user — a stolen token gets
  > replayed in a loop, not once — and is skipped entirely when no ADMIN_EMAIL is set.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/fa09dacaf0acbee2287c16acac1a07da3d974e01"><code>fa09dac</code></a> <b>auth:</b> ✨ hand the native client a rotating token pair</summary>

  > The 30-day personal access token becomes a 15-minute access token plus a refresh
  > token that rotates on every use. /token/exchange keeps its PKCE entry point and
  > answers with the pair; /token/refresh trades a refresh token for the next
  > generation of its family, unauthenticated because the refresh token is the
  > credential and the access token it replaces is expected to be dead.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/d55089ece55fc8da1701128bdaf8311e3e36dec9"><code>d55089e</code></a> <b>auth:</b> ✨ end a native session with `&#x2F;token&#x2F;revoke`</summary>

  > Without it a client that signs out only forgets its tokens: the family stays live,
  > and a refresh token lifted off a dismissed device keeps working until the 180-day
  > cap — worse than the personal access token it replaced, whose 30 days at least did
  > not slide.
  >
  > Idempotent, and unauthenticated for the same reason as refresh. An unknown token
  > answers 204 too: a logout that can fail is a logout a client retries, and there is
  > nothing here worth telling an unauthenticated caller apart.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/d1cd1ec7cdf9a8adb5c3cb46e5bacdf2b9321623"><code>d1cd1ec</code></a> <b>auth:</b> ✨ answer the web client&#x27;s sign-out with a POST</summary>

  > The client was calling POST /logout, which did not exist. The only logout was the
  > OIDC package's GET /oidc/logout: right behaviour, wrong shape — a 302, and a
  > navigable one, so it can be triggered from any page the user visits.
  >
  > This one is 204, not navigable, and inside the web group where the CSRF middleware
  > sees it. Unauthenticated on purpose so it is idempotent: a client whose session
  > already died gets the same 204 rather than a redirect into the flow it is trying to
  > leave. GET /oidc/logout still works and is untouched.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/f573ae8c9ae383ea34247467e1c574851b5ba3ef"><code>f573ae8</code></a> <b>api:</b> ✨ add JSON:API filters and sorting to library entries</summary>

  > Equality filters on status and completion_status, a boolean filter on
  > owned, date filters on start_date/end_date, range filters on rating and
  > played_time, and a JSON:API `sort` over the dates, rating, played time
  > and timestamps.
  >
  > The range filters require an operator map: RangeFilter iterates the value
  > and indexes its operator table with each key, so a scalar or an unknown
  > operator surfaced as a 500. The status filters validate against their
  > enums instead of silently matching nothing.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/c6604da5153200e16c6d536d9094b71daacc6533"><code>c6604da</code></a> <b>api:</b> ✨ add public user profiles and review metadata</summary>

  > Users can read each other's profiles: email, email_verified_at and
  > picture_edit_url only reach the owner, and a private profile shows
  > others just id, nickname, name, picture and visibility, also when the
  > user is included as a relationship. The owner edits bio, banner,
  > platforms, visibility and a case-insensitive unique
  > nickname; users can be searched with filter[search].
  >
  > Library entries gain review_spoiler, a read-only review_updated_at that
  > follows the review text only, and the filter[user] and
  > filter[has_review] filters. A private library answers 403 with the
  > stable profile_private code.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/69fcdb8ba91bc91b174ac083cab4fb9f96732fa3"><code>69fcdb8</code></a> <b>api:</b> ✨ add cached profile statistics</summary>

  > GET /api/users/{id}/stats summarises a library, optionally for one
  > year: counts by status and completion status, owned entries, played
  > time, average rating and histogram, per-platform totals, completions
  > and starts by year, and reviews. Results are cached per user and year
  > and invalidated by any library entry write.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/9db7ecaa05c6a08501c1a1478ffd88e59416c7f7"><code>9db7eca</code></a> <b>api:</b> ✨ add custom game lists</summary>

  > Users curate lists of IGDB games, public or private and optionally
  > ranked, with full CRUD limited to the owner. List items keep a
  > position, appended at the end by default, and a whole list is reordered
  > transactionally through POST /api/lists/{id}/reorder. Lists are
  > filtered by owner and by contained game; someone else's private list
  > is a 404, and every list of a private profile is a 403 profile_private.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/87f6e2ea3a75c25a0a4529be0cbc1bbfde6c2b92"><code>87f6e2e</code></a> <b>api:</b> ✨ add follows, blocks, reports and activities</summary>

  > Users follow each other through overtrue/laravel-follow and expose
  > followers_count, following_count, is_followed_by_me and follows_me,
  > computed in subqueries; followers and following are listed per user.
  > Blocking ends follows in both directions and hides each user from the
  > other everywhere, answering 403 with the stable user_blocked code.
  >
  > Reports of users, library entries and lists are stored for moderation,
  > one per author and subject.
  >
  > Library, list and follow writes record activities, folded within a
  > 30-minute window and removed with their subject. Writes sent with an
  > X-Library-Import batch header record a single library_imported
  > activity per batch instead. Profiles and the follow feed read them
  > back under the privacy and block rules.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/724994f9140a00af38e3f48f5eeb63612674cc40"><code>724994f</code></a> <b>api:</b> ✨ add reactions, comments and notifications</summary>

  > Reviews and lists are liked through the `like` reaction of
  > qirolab/laravel-reactions; comments take any single emoji. Counters
  > (likes_count, liked_by_me, comments_count, replies_count, the reaction
  > summary) are computed in subqueries.
  >
  > Comments use beyondcode/laravel-comments: a reply is a comment on a
  > comment, to any depth, published at once with profanity masked by
  > blaspsoft/blasp against Italian and English dictionaries. The author
  > edits; the author or the thread's owner deletes, taking the whole
  > subtree along. Clearing a review or deleting content removes its
  > likes, comments and notifications. Hidden content, private profiles
  > and blocks are enforced on every interaction.
  >
  > Likes, comments, replies, reactions and follows notify their recipient
  > as database notifications, readable, markable and countable through
  > /api/notifications.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/a515b32dfbdd40b7d69f274a5da78842f04050ba"><code>a515b32</code></a> <b>api:</b> ✨ add account deletion and data export</summary>

  > DELETE /api/account removes the user for good with all their content,
  > the interactions hanging off it, tokens, refresh tokens and sessions;
  > reports about the user stay for moderation. GET /api/account/export
  > downloads their data as one JSON document.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/89f1c5aaef677ca4993e75494d6b951edd1d4a4d"><code>89f1c5a</code></a> ✨ count rating details or a rating alone as a review</summary>

  > An entry has a review when its text, its rating_details or its rating is
  > set. filter[has_review], review_required, reviews_count and the clearing of
  > likes and comments follow this rule. The reviewed activity requires text or
  > details: a rating alone is already reported by rated.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/2e4bbeedba8ed358525e4512c67d72f21ff30ec8"><code>2e4bbee</code></a> ✨ list a game&#x27;s reviews from every visible user</summary>

  > filter[game_id] with filter[has_review]=true, and neither filter[user] nor
  > current_user, returns the reviews of that game by every user the caller may
  > see: private profiles other than the caller's and blocks in either direction
  > are excluded. meta.average_rating carries the mean rating over the same
  > filters, added by a decorator of the JSON:API collection normalizer. sort
  > also accepts likes_count.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/2e53b08eeeeccfc9318e3de1e5230ccbe19feb77"><code>2e53b08</code></a> ✨ register native clients&#x27; FCM device tokens</summary>

  > POST /api/device-tokens upserts by token, so a token re-registered by another user moves to them. Tokens go with the account through the foreign key cascade.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/76fa528d08b47a7a7db585c66856341e20a4d73d"><code>76fa528</code></a> ✨ push social notifications through FCM</summary>

  > SocialNotification adds the FCM channel for recipients with a device, queued while the database row stays synchronous. Tokens FCM reports as unregistered or invalid are deleted.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/5239581c98ecf40df1fbba125628d016d2ece5c2"><code>5239581</code></a> ✨ push new-follower notifications on their own Android channel</summary>

  > The channel follows the client's NotificationChannel.ofNotificationType; every type without a channel of its own stays on social.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/46e3eaa28c1f312c715998d79b84611de2e9d2f6"><code>46e3eaa</code></a> ✨ notify the users a new comment mentions</summary>

  > Every distinct @nickname among the first ten of a comment, case-insensitive, naming a user who can read the thread. Whoever already gets the comment's own notification gets only that one; edits notify nobody.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/2927ed101bf8884a0aefd82c2cfdacc091e58a7b"><code>2927ed1</code></a> ✨ notify followers of what followed users complete, review or list</summary>

  > One followed_user_activity per follower who can see the subject, sent from a queued job that looks the game name up on IGDB. Deleting the activity deletes them.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/2b75926d042b7b09e3f09dad8bc5105ee0e0bb1b"><code>2b75926</code></a> ✨ notify users of the badges they earn</summary>

  > Sent with the badge_earned activity, to the user who earned it and with that user as actor, pushed on the badges channel. Nothing records that activity yet.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/2f2e24f10eeb5bf44a8e19f557f55f2236f39e78"><code>2f2e24f</code></a> ✨ serve a game&#x27;s Metacritic and OpenCritic scores</summary>

  > GET /api/games/{igdbId}/review_scores, public and rate-limited per IP. The server matches the
  > IGDB name and first release year (within a year, even for a single same-titled result) on both
  > sites; a site with no match or failing is null without failing the other.
  >
  > Metacritic's user stats without a platform cover the lead platform only and the site publishes
  > no aggregate, so the user score is the average of every platform's weighted by ratings.
  >
  > OpenCritic goes through RapidAPI, whose free plan allows 25 searches and 200 requests a day: the
  > matched id is kept for 30 days, a miss for a week away from release and six hours around it, and
  > the X-RateLimit-* headers stop searches or every call before the quota earns 429s.

  </details>
- [`3196287`](https://github.com/gamerlogue/web/commit/319628715aa2265325fd529c79d49a973dda6879) **events:** ✨ stream IGDB event game list changes over WebSocket
- <details><summary><a href="https://github.com/gamerlogue/web/commit/e1480bc1f40caf1867349d6f0aed799b6ccae658"><code>e1480bc</code></a> <b>events:</b> ✨ expose the public Reverb key at GET &#x2F;api&#x2F;broadcasting</summary>

  > The client reads the key before each connection, since the server can be
  > changed in the app. Plain JSON, unauthenticated, 404 without Reverb; the app
  > id and secret never leave the server.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/25efe2939911ded8508c384e8879ff813ed77f93"><code>25efe29</code></a> <b>games:</b> ✨ add HowLongToBeat times at GET &#x2F;api&#x2F;games&#x2F;{id}&#x2F;time_to_beat</summary>

  > HLTB has no public API: the server calls the site's own search as its page
  > does, a token from /api/search/site/init then POST /api/search/site, and
  > matches the result like the review scores. Unofficial and fragile by nature:
  > any failure answers howlongtobeat: null. Not yet verified live.

  </details>
- [`214fc33`](https://github.com/gamerlogue/web/commit/214fc33c7cf4468a7d5d6f9b0bc4c3516cbde30b) **library:** 🗃️ store played_time in minutes, migrating existing hours
- <details><summary><a href="https://github.com/gamerlogue/web/commit/dd2ecb3e350c6dac6393c57c45fa9bd418fd381b"><code>dd2ecb3</code></a> <b>db:</b> 🗃️ make the migrations run on PostgreSQL</summary>

  > Generated columns become stored instead of virtual, UUID defaults use uuidv7(),
  > and the char-to-uuid conversions go through ALTER ... USING.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/b97f239621dedb81c0fd82e1f742d541adca9c27"><code>b97f239</code></a> <b>landing:</b> ✨ replace the Inertia&#x2F;Vue SPA with a Blade landing page</summary>

  > The landing at / is plain Blade with Material Web components and links to
  > the native app builds through /download/{platform}. Inertia, Wayfinder, Vue
  > and their tooling are gone from the PHP and JS dependencies, the Vite and
  > TypeScript configs, the Docker build and the CI stylelint job.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/bc002ee9ffbc9bb2181d57ff99f028e8a8f6c1c8"><code>bc002ee</code></a> <b>download:</b> ✨ serve the last known release while GitHub is unavailable</summary>

  > Keep the last successful asset lookup without expiry and fall back to it when the GitHub API fails, re-caching it for another hour so an outage costs one retry an hour instead of one per visit.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/d98e2e1e19bb52ea87f1d4d1a66adfe371580c7d"><code>d98e2e1</code></a> <b>stats:</b> ✨ add a wrapped endpoint counting the time played in a year</summary>

  > The statistics sum each entry's lifetime played time, so a year cannot
  > tell how much of it was played in it. Log every change of played_time
  > instead, and read the year's minutes, months, games and platforms from
  > that log.
  >
  > The first time known for an entry — a creation with time, a change from
  > zero, an import's lifetime total — is a baseline that was played earlier,
  > dated the way the statistics place the entry; the totals saved before the
  > log are baselines too, so past years stay approximate.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/c137e9916eeb3a76998f12c09b8ae300bd0ce1c1"><code>c137e99</code></a> <b>lists:</b> ✨ let a list group its games in tiers</summary>

  > A list carries up to ten tiers, best first, and each item the id of the
  > one holding it. The reorder endpoint takes those ids alongside the order,
  > so moving a game to another tier and reordering stay one transaction; a
  > removed tier sends its games back to unranked.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/00258453769a9d1c39e3898fe4860d1635325de2"><code>0025845</code></a> <b>games:</b> ✨ answer which subscriptions include a game</summary>

  > `GET /games/{igdbId}/subscriptions?market=IT` lists the Game Pass and
  > PlayStation Plus tiers a game is included with, plus Ubisoft+ and EA Play on
  > PC. A game in none of them is the empty array, never a 404, so a client can
  > tell "not included" from "no such endpoint".
  >
  > The stores are read by a daily command, never during a request, and a source
  > that fails or comes back empty leaves that service's part of the previous
  > snapshot in place rather than emptying a tier for everyone. Ubisoft+ and EA
  > Play publish no catalogue at all, so those come from IsThereAnyDeal per game,
  > cached like the review scores; without an `ITAD_API_KEY` they are left out and
  > the rest still answers.
  >
  > Matching to IGDB is never guessed. Microsoft store ids and PlayStation concept
  > ids go through `external_games`, and what IGDB has no id for falls back to the
  > title the store gives it, which is accepted only when exactly one IGDB game on
  > the service's platforms carries that name. The full title is tried before the
  > edition tail is dropped: "Age of Empires III: Definitive Edition" is its own
  > IGDB game, not the 2005 one.
  >
  > A PlayStation product page is read on its own market's storefront. On `en-us` a
  > European product answers a redirect, which cost the Italian catalogue 38% of
  > its entries and sent most of the rest down the name fallback.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/2098cd25fe24a5c24a7eac9f69cf334360a53e61"><code>2098cd2</code></a> <b>library:</b> ✨ add the OWNED status and where an entry is owned</summary>

  > OWNED is an owned game with no intent to play it yet, outside the
  > backlog. owned_on lists the connected services (client names) whose
  > import found the game owned, filtered with filter[owned_on]. On pgsql
  > the status check constraint is rewritten by hand: change() cannot
  > alter an enum there.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/5f38ca21e4790afcdf6a1dd224e6ab793f725cd8"><code>5f38ca2</code></a> <b>library:</b> ✨ record the platforms an entry is owned on</summary>

  > owned_platforms_ids lists the IGDB platforms the user owns the game
  > on, apart from platforms_ids, the ones it is played on.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/9c41c2b990b895612ce739f2e3879f42e4fe89cf"><code>9c41c2b</code></a> <b>library:</b> ✨ accept a weight for each rating_details aspect</summary>

  > A detailed review can weigh its aspects: each one takes an optional
  > integer weight (0–100), kept as sent and absent when every aspect counts
  > the same.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/52c81b6d5dca06b5baa0f2a1fc729f26ad3f8686"><code>52c81b6</code></a> <b>library:</b> ✨ store the dates of the external services</summary>

  > Entries accept added_at and service_updated_at, filled by the linked
  > services sync, with filters and sorts. added_at falls back to created_at
  > where no service reported it. Writing only these two leaves updated_at
  > alone, so an import does not mark the whole library as just updated.
  >
  > Both are converted to the application timezone before storing: the
  > datetime cast drops the offset sent, which would shift the instant.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/5bb6d090480b24fc2ad064aa319bbb5141b32fdd"><code>5bb6d09</code></a> <b>account:</b> ✨ share the app settings between a user&#x27;s devices</summary>

  > GET and PATCH account/settings keep opaque values under one revision per
  > user. A write must name the current revision, so a device can't overwrite
  > a change it hasn't seen: it gets a 409, merges and writes again. Deleted
  > settings stay as null for the devices still to hear of it. The settings
  > are part of the account export and go with the account.

  </details>

### 🐛 Bug Fixes

- [`d3ffb51`](https://github.com/gamerlogue/web/commit/d3ffb5120cf4774d822ce92a92db134cbb4a561b) **igdb:** 🐛 Use getContent to correctly retrieve raw request body
- [`fb9a775`](https://github.com/gamerlogue/web/commit/fb9a775f54c3cbde0717e207d3e980da47728c66) **docker:** Update healthcheck ownership to use UID variable
- [`c89fad2`](https://github.com/gamerlogue/web/commit/c89fad246dab04dafd008c9846d505944f79dac4) **docker:** Create user home directory and subfolders to prevent root ownership
- [`0676762`](https://github.com/gamerlogue/web/commit/0676762d266b70ca25156af4e19b771b3a9c0958) **docker:** Create user home directory and subfolders to prevent root ownership
- [`33c68ed`](https://github.com/gamerlogue/web/commit/33c68edf851aca41d601179d2b4e597a20fbfc35) **igdb:** Handle request exceptions in IGDB API calls
- [`2d274ca`](https://github.com/gamerlogue/web/commit/2d274ca81f9950be1b87d6ff025579d6f0d89ebc) **tests:** Reduce PHP matrix versions to 8.4
- [`1cc7243`](https://github.com/gamerlogue/web/commit/1cc72436cfd94f5cbd187d81a98bf446425f3396) **navigation:** Comment out unused routes in NavigationDrawer and TopAppBar
- <details><summary><a href="https://github.com/gamerlogue/web/commit/e5e64fa3c4805e6729122c00f417b1a890845397"><code>e5e64fa</code></a> <b>docs:</b> 📝 Correct production compose file extension</summary>

  > The previous documentation used the `.yml` extension, which was a typo. This change updates the command to use the standard `.yaml` extension for Docker Compose files, ensuring the provided instructions are accurate and functional for users.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/616e88eddf82d8beec90ccdc327a1b9275815be3"><code>616e88e</code></a> <b>i18n:</b> 🐛 Correct various translation errors and inconsistencies</summary>

  > These changes address several grammatical mistakes, spelling errors, and inconsistencies across Turkish, Romanian, Ukrainian, and Greek language files. The goal is to improve the overall quality and accuracy of the application's localization for a better user experience.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/92f87d793df595d233a0ac1f650c4daa72d93a4e"><code>92f87d7</code></a> <b>config:</b> 🐛 Correct MariaDB connection port</summary>

  > The previous port 3307 was incorrect for the local MariaDB instance. This change ensures proper connection by using the standard port 3306.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/7accea2445a5d4b7c74f8b94577c72e88c4a2e61"><code>7accea2</code></a> <b>locale:</b> 🐛 Ensure application locale is set correctly</summary>

  > The standard `App::setLocale()` method fires a `LocaleUpdated` event. This event causes Carbon to attempt loading the Laravel config service, which results in an application crash. To prevent this, the locale is now set directly on the translator service, Carbon, and the application configuration, effectively bypassing the problematic event. Additionally, the session access was updated for consistency.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/2a1703cd6ce67df60dff102828eff4e4595e485c"><code>2a1703c</code></a> <b>locale:</b> 🐛 Simplify locale middleware by disabling Carbon auto-discovery</summary>

  > The `LocaleMiddleware` previously used a workaround to avoid a crash when setting the application locale, as `App::setLocale()` would trigger an event that caused issues with Carbon's service provider loading the Laravel config. Disabling Carbon's auto-discovery in `composer.json` resolves this conflict, enabling the use of the standard `app()->setLocale()` method and simplifying the middleware logic. This ensures a more robust and conventional approach to locale management without encountering service provider conflicts.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/ec7c0990c30101e9b5b5ad1396428063887e10c3"><code>ec7c099</code></a> 🐛 Register ApiPlatform DefinitionNameFactory as singleton</summary>

  > Registers the `DefinitionNameFactory` as a singleton to address a deprecation warning. ApiPlatform's default instantiation was triggering this warning, requiring an explicit binding.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/933daca7d668dfff97574e373318d54f59b17f27"><code>933daca</code></a> <b>locale:</b> 🐛 Pass array of locales to getPreferredLanguage and add type hint</summary>

  > The `getPreferredLanguage` method expects an array of strings as its argument, but it was previously receiving a `Collection` object. Explicitly calling `->all()` ensures the correct argument type is passed, preventing potential implicit type coercion issues. The added PHPDoc type hint improves code readability and provides better static analysis for the `$available_locales` variable.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/4cb25786a42e63a4a374f4abe386bd4a3daf0d4a"><code>4cb2578</code></a> 🐛 run the test suite against sqlite instead of the real database</summary>

  > compose injects the whole .env into the container, so $_SERVER already held the
  > real values and phpunit.xml's <env> entries never took effect — not even with
  > force="true", which only writes putenv() and $_ENV. Laravel reads $_SERVER
  > first, so the suite has been writing to the development mariadb all along.
  > <server> entries are overwritten unconditionally.
  >
  > API Platform derives its routes from the Eloquent metadata it reads from the
  > database while the providers boot, so an empty schema produces item routes
  > without their {id} and every /api/<resource>/{id} request 404s. RefreshDatabase
  > migrates too late and :memory: is empty again on the next boot, so
  > tests/bootstrap.php migrates a file database up front. It refuses to run unless
  > DB_CONNECTION is sqlite, and restores the exception handlers Laravel installs,
  > which otherwise make PHPUnit flag every test as risky.
  >
  > users.nickname was NOT NULL without a default, inherited from the name column it
  > was renamed from, which made every User factory call fail.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/33bf5218f7d4b6b8b419f17930099302c7f5ff81"><code>33bf521</code></a> 🔒 assign the library entry owner server-side</summary>

  > API Platform persists the deserialized payload, not the validated data, so the
  > FormRequest could reject a foreign owner but never replace it: a POST carrying
  > someone else's user_id stored it verbatim, and one without it died on the NOT
  > NULL constraint. A creating hook on the model assigns auth()->id() instead.
  >
  > Deserialization also runs before validation, so an unknown enum case or an
  > ill-typed attribute surfaced as a 500; NotNormalizableValueException now maps to
  > 422.
  >
  > Drops CurrentUserFilter's query parameters and the eight array accessors: the
  > casts cover them, as the round-trip assertions on POST, GET and PATCH show. The
  > findOrFail in authorize() goes too, since OwnedLibraryEntriesExtension already
  > scopes item queries to the owner.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/2a888d84728c59191c1499ce0077c9c88922e1f4"><code>2a888d8</code></a> 🔒 share one admin gate and register the Horizon provider</summary>

  > Four copies of the same "is this the admin" check, written three different ways,
  > become one 'admin' gate the others delegate to. HorizonServiceProvider was never
  > listed in bootstrap/providers.php, so its gate and mail routing never applied
  > and /horizon fell back to local-only; its hardcoded notification address now
  > comes from app.admin_email like everything else.
  >
  > The GDPR export listed an activities relation that does not exist — CausesActivity
  > only provides actions() — and hid passkeys columns for a relation the model does
  > not have.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/4e9bbed482d55e2ddd497a40d1b4462da81e5556"><code>4e9bbed</code></a> 🔒 create the Sanctum token when the code is redeemed</summary>

  > The token was minted at issue time and parked in the cache, so a code that was
  > never redeemed left a valid token behind forever while the code itself expired
  > after a minute. Only the intent is stored now, and the token is created during
  > the exchange.
  >
  > Both halves move into SanctumTokenController, which also removes the cache key
  > convention that was duplicated verbatim across the two route files.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/afdd1086f55640e467af2e3543cb197eccabe9e7"><code>afdd108</code></a> 🐳 give the docker build a database to introspect</summary>

  > The build has been failing at composer dump-autoload: package:discover boots the
  > application, API Platform reads the Eloquent metadata from the database, and
  > there is none. Even past that point wayfinder:generate would have emitted routes
  > without their {id}, since an empty schema yields no identifiers.
  >
  > A throwaway sqlite database now provides the schema, and the metadata dump
  > generated right after carries it into the image so the workers no longer
  > introspect the real database on every boot. The dump stays out of git: its
  > fingerprint hashes migration mtimes, which git does not preserve.
  >
  > Telescope defaults its own connection to mysql, hence the explicit
  > DB_CONNECTION. Re-enables the inertia-modal copy into the frontend stage, without
  > which the bundle cannot resolve the module.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/1b6f94e7d4f618c1a0e46e95635597081dbfe702"><code>1b6f94e</code></a> 🐛 reject a duplicate game with 422 instead of 500</summary>

  > A unique index covers (game_id, user_id), and adding the same game twice — an
  > ordinary mistake — let the QueryException reach the client as a 500. Validation
  > catches it now, scoped to the authenticated user so the same game can still sit
  > in other libraries.
  >
  > Also covers the declared filter[game_id] parameter and the pagination defaults,
  > neither of which had a test.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/37c89997584d457c967f522e7b23e7fa8070313a"><code>37c8999</code></a> 🔒 stop the API from serialising email, password and remember_token</summary>

  > #[Fillable] and #[Hidden] are applied by the model constructor, but API Platform
  > inspects models through newInstanceWithoutConstructor(): getHidden() came back
  > empty, so the serializer happily emitted every column. GET /api/users/{id}
  > returned the email, the password hash and the remember token.
  >
  > Declaring them as properties fixes it, since those are set at class level. The
  > new test asserts the response never carries the email, alongside the guest and
  > cross-user checks the API Platform routes never had — their middleware lives in
  > config/api-platform.php, where nothing in routes/ hints that dropping it would
  > open every resource.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/c6e72ebc13543da5597c5101d8ee114a0ba9f47d"><code>c6e72eb</code></a> 👷 create the sqlite database before composer install in CI</summary>

  > composer install triggers package:discover, which boots the application, and
  > API Platform reads the Eloquent metadata from the database — so the file has to
  > exist by then. Same reason the docker build provisions one; the workflow needs
  > it too, and only an empty file, since the test suite migrates its own database
  > in tests/bootstrap.php.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/e421c7ce3219a1b49228e1842523667d6f49a3a8"><code>e421c7c</code></a> 👷 point the CI at sqlite instead of the Sail services</summary>

  > .env.example configures mariadb, a database session driver and failover cache
  > and queue stores — none of which exist on the runner — and every artisan call
  > boots the application, so key:generate died resolving the mariadb host. Job-level
  > environment variables take precedence because Laravel loads .env immutably.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/b9d3aa40a334a928194a24fe8f39a55be88f3e90"><code>b9d3aa4</code></a> <b>compose:</b> 🔒 close the published MariaDB port in production</summary>

  > compose.common.yaml published 3306 while defaulting MARIADB_ROOT_PASSWORD to
  > DB_PASSWORD, so root was reachable from outside with the application password.
  > The port stays published in compose.yaml, where MARIADB_ALLOW_EMPTY_PASSWORD
  > makes it acceptable for development.
  >
  > The required-variable check cannot live in the common file: Compose interpolates
  > each file at load time, before the merge, so a `:?` there would fail every
  > `extends` from compose.yaml regardless of the override. It sits in
  > compose.prod.yaml instead.
  >
  > Also adds the restart policy the database was missing, which left the
  > application coming back up without it after a host reboot.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/41b68c312f39f14088fa9a7268bab5284ead919f"><code>41b68c3</code></a> <b>cache:</b> 🐛 stop the cache failing over to an in-memory store</summary>

  > The failover chain ended in `array`, so a Redis outage would have turned locks,
  > single-use authorization codes and rate limits into state local to one Octane
  > worker instead of failing loudly.
  >
  > Note the chain has the same blind spot the queue had: an out-of-memory reply
  > from Redis is not a connection failure, so the fallback to `database` may not
  > fire on its own.

  </details>
- [`135e3ab`](https://github.com/gamerlogue/web/commit/135e3ab212beb2fae6b7daf2b9cab7f7b6b343d5) **mcpServer:** 🐛 update port configuration from 8643 to 8644
- <details><summary><a href="https://github.com/gamerlogue/web/commit/3f2e10df2625d8692281abe045a5efd30f32a226"><code>3f2e10d</code></a> <b>auth:</b> 🐛 let asset links describe more than one app</summary>

  > Debug and release ship as separate packages, so Digital Asset Links needs one
  > statement each: a single statement carrying both fingerprints verifies neither.
  > The previous shape could only express one package, and its test passed because
  > it only ever asserted one.
  >
  > Configured as `package=FINGERPRINT[,FINGERPRINT...]`, semicolon separated. The
  > separator is `=` rather than `:` because a SHA-256 fingerprint is itself
  > colon-separated, which made the earlier format unreadable. Parsing is exercised
  > against a real fingerprint rather than a placeholder.

  </details>
- [`a863892`](https://github.com/gamerlogue/web/commit/a86389231a6a1634c4694e74bd88463ef7d061bf) **api:** 🐛 update IGDB route path regex to allow optional .pb extension
- <details><summary><a href="https://github.com/gamerlogue/web/commit/048c06cfe0f250c0abfc25175848401db4fd84b7"><code>048c06c</code></a> <b>migration:</b> 🐛 change refresh_tokens tokenable_id to UUID</summary>

  > - Updated the tokenable_id column to use UUID instead of unsigned bigint.
  > - This change resolves issues with MariaDB truncating UUIDs, ensuring proper token exchanges.
  > - Aligns refresh tokens with Sanctum's personal_access_tokens table structure.

  </details>
- [`346900e`](https://github.com/gamerlogue/web/commit/346900e733bd9b8ef6d21bbbe10fb43d17cd0709) 🐛 scope sqlite connection to build operations
- <details><summary><a href="https://github.com/gamerlogue/web/commit/b84967f1d8c8867422910abdb43b48e19eca936b"><code>b84967f</code></a> <b>script:</b> 🐛 surface artisan boot errors when reading octane.watch</summary>

  > Artisan prints boot failures (e.g. an unreachable database, which API
  > Platform reads at boot) on stdout, so piping it straight into awk
  > swallowed the error and left only a generic message.

  </details>
- [`a9d45d6`](https://github.com/gamerlogue/web/commit/a9d45d675158dfef087944fa5fa2b0bd2b3845ba) **api:** 🐛 stop offering the documentation as JSON:API
- <details><summary><a href="https://github.com/gamerlogue/web/commit/613439eaa1adc9f849f9cd989a1a2a07bbe9b861"><code>613439e</code></a> <b>auth:</b> 🐛 accept a loopback redirect uri on any port</summary>

  > A desktop client binds an ephemeral loopback port, so an allowlist entry pinned to one port never
  > matches. Per RFC 8252 §7.3, http redirects to 127.0.0.1, [::1] and localhost are now compared
  > without their port; every other host still needs an exact match.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/88fa884e705e93c2b673edd1b85be97c0e913585"><code>88fa884</code></a> <b>auth:</b> 🐛 show a rejected native authorization instead of redirecting back</summary>

  > The browser reaching /sanctum/token was sent to the session's previous URL on a validation
  > failure, which could be any page from another tab (e.g. a Telescope API entry). It now gets a 400
  > carrying the error; JSON requests keep the 422.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/2c00874a76577c47f65147c6431a75f019154290"><code>2c00874</code></a> <b>auth:</b> 🐛 isolate Sanctum token rate limits</summary>

  > Raise authorization to 30 requests per minute and give each token endpoint its own throttle counter. Cover quota isolation, limits, and expiry.

  </details>
- [`de311d8`](https://github.com/gamerlogue/web/commit/de311d8a6d2c539175354a035e181cc1a06017e9) **api:** 🐛 publish current API documentation assets
- <details><summary><a href="https://github.com/gamerlogue/web/commit/95cdf1a8d363a159168364442a475ed6597b34be"><code>95cdf1a</code></a> <b>api:</b> 🐛 make the library entry user relationship read-only</summary>

  > A JSON:API client sending `relationships.user.data: null` crashed the
  > denormalizer with a 500: API Platform only accepts full resource linkage
  > for writable relations. The owner is assigned server-side, so the
  > relationship is now ignored on writes.

  </details>
- [`c3a124a`](https://github.com/gamerlogue/web/commit/c3a124a32cd11cc7079c5781095ebd60af4efed4) **db:** 🐛 support notification UUID migration on MariaDB
- <details><summary><a href="https://github.com/gamerlogue/web/commit/2cba06c303c6cec6ea6b8e8d240123b8a006fcf0"><code>2cba06c</code></a> <b>user:</b> 🐛 always serialize picture as an http(s) URL or null</summary>

  > The identity provider may send the keyword "gravatar" instead of a URL.
  > The accessor falls back to the SHA-256 Gravatar of the email (d=404),
  > built with forxer/laravel-gravatar, or null without an email; the stored
  > value stays the provider's.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/693b6566df69ee807b1388ffa9fe285881e34299"><code>693b656</code></a> 🐛 serialize rating_details as an object or null, never []</summary>

  > Empty details now read back as null, and each entry is validated as
  > {rating: int 0-100, review: string} under a non-blank key.

  </details>
- [`b6a8827`](https://github.com/gamerlogue/web/commit/b6a882730429384aa16e76f9f41ca2dc7fb31ae0) 🐛 run actionlint using the official Docker image
- <details><summary><a href="https://github.com/gamerlogue/web/commit/7bcb64204d33e88d4c209e77dae498dc99169751"><code>7bcb642</code></a> 🐛 correct Eloquent types for static analysis</summary>

  > Enable Larastan cast parsing and specify model types at API query boundaries. Align attribute assignments and cover missing OIDC nickname claims.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/49975981ce92aa1e86a8f9c555f18a3b60e63097"><code>4997598</code></a> 🐛 restore the sqlite test setup lost in the template merge</summary>

  > The template merge reverted phpunit.xml to the :memory:/<env> configuration, dropping tests/bootstrap.php, and re-added a second create_telescope_entries_table migration. Every test failed on the duplicate table.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/204c68e22cd702a59cdfab90609f914c7d974b40"><code>204c68e</code></a> 🐛 restrict social notification types to the known kinds</summary>

  > toFcm() matches on the type without a default arm, so an unknown kind threw UnhandledMatchError in the queued push. The literal union makes PHPStan prove the match exhaustive and check every caller.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/1b948b28147e53505606657223f5e103223b07a3"><code>1b948b2</code></a> <b>db:</b> 🐛 store library_entries.rating_details as jsonb</summary>

  > Postgres has no equality operator for json, so the has_review filter's
  > NOT IN ('{}', '[]') failed. jsonb() is still json on MariaDB and text on sqlite.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/19fa06223b79735a1c82e321173b8c37f015085f"><code>19fa062</code></a> <b>activities:</b> 🐛 cast game list ids when matching activity subjects</summary>

  > activities.subject_id is a string column and Postgres has no varchar = bigint
  > operator, so the activity feed query failed.

  </details>
- [`a14560e`](https://github.com/gamerlogue/web/commit/a14560e3f3015e2187504b255e43f5bc22226cd2) **deps:** 🔒️ upgrade web-token/jwt-library to 4.3.1
- <details><summary><a href="https://github.com/gamerlogue/web/commit/d47f90eeed400b784a51e9483f76c08aac6a81f6"><code>d47f90e</code></a> <b>activities:</b> 🐛 count library imports after commit under a per-batch lock</summary>

  > Concurrent import requests read and rewrote the same library_imported
  > activity inside their save transaction: lost updates, duplicate
  > activities for a batch, and MariaDB error 1020 under snapshot isolation.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/f046831d6b0a6f41462fc03ee2854f945bc78311"><code>f046831</code></a> <b>social:</b> 🐛 set the followable type before API Platform resolves relations</summary>

  > PersistProcessor checks the followable morphTo before saving; with no
  > type yet it queried followables on an empty column, which MariaDB
  > rejects on every POST /api/follows.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/1a3c4816566920275ea673955f8c56ba21a3da40"><code>1a3c481</code></a> <b>comments:</b> 🐛 declare the required comment filters in their constraints</summary>

  > API Platform only derives the required rule from required: true when a
  > parameter has no constraints of its own, so a request without filters
  > reached the provider and answered 500 instead of 422.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/d6d0009683415b982fae6f25bc3381fd0a11ec78"><code>d6d0009</code></a> <b>vite:</b> 🐛 include resources&#x2F;images in the Vite production manifest</summary>

  > landing.blade.php references resources/images/gamerlogue.webp through Vite::asset() without importing it from any entrypoint, so vite build omitted it from manifest.json. Declaring resources/images/** in laravel-vite-plugin's assets option emits and versions it for production builds.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/b46cda917489231e1fc7e8dcac6524c6fcb9e3d2"><code>b46cda9</code></a> <b>db:</b> 🗃️ convert notifications.data to jsonb and add missing indexes</summary>

  > Convert notifications.data from text to jsonb on PostgreSQL (json on MySQL/MariaDB) so JSON path queries succeed instead of throwing SQLSTATE[42883]. Add composite and FK indexes on notifications, library_entries, game_lists, list_items, activities, comments, reactions, and device_tokens, and add ON DELETE CASCADE on library_entries.user_id.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/9aff0f418089a5a7a1f8e99f7a8644209ee675b3"><code>9aff0f4</code></a> <b>security:</b> 🔒 harden API authorization, visibility, blocks and redaction</summary>

  > - Enforce library ability on Activity via ActivityRequest and support GET /activities/{id} for public profiles.
  > - Restrict GET /library_entries/{id} strictly to the owner even with collection filters.
  > - Validate UUID and integer path identifiers before queries to return 404 instead of PostgreSQL 22P02 500s.
  > - Walk the entire comment ancestor chain in Comment::ensureVisibleTo() and exclude blocked users in count fallbacks and eager-loaded commentables.
  > - Guard ReactionRequest::after() on GET/DELETE and enforce visibility/block/review checks on PATCH.
  > - Exclude soft-deleted users in FollowRequest/BlockRequest, validate reportable_id format and private target visibility in ReportRequest.
  > - Redact OAuth/refresh token/password params in Telescope, add /logout to CORS paths, and remove redundant LogViewer::auth().

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/0cfc9c2e980fe35a3175c24189dec181f89c15b0"><code>0cfc9c2</code></a> <b>api:</b> 🐛 fix validation gaps, serializer guards, headers and observers</summary>

  > - Include X-Error-Code header in ApiDomainException::render().
  > - Guard JsonApiResourceTypeDenormalizer against non-array payloads and non-string type values.
  > - Remove unused DenormalizesIris trait (eliminating arbitrary IRI query amplification).
  > - Validate User name, picture URL/length (max 255), handle blank/null name setter safely, and check soft-deleted users for nickname_key uniqueness.
  > - Require owned on LibraryEntry POST, validate review_spoiler and payload bounds, and check partial PATCH start_date/end_date ordering against persisted values.
  > - Mark UserBlock.user non-writable, append list_item_added game_ids incrementally, sync comment_reacted notification on reaction updates, and clean up followed activity for soft-deleted users.
  > - Use half-open year bounds in ProfileStatsController, parse HTTP-date Retry-After headers in MatchesGameSites, and separate path/query in IgdbProxyController cache keys.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/6d7b5aa5a2a2bdc2b87f9f261b53827ae4d49406"><code>6d7b5aa</code></a> <b>config:</b> ⚙️ fix logging, Octane watch, OIDC&#x2F;Reverb defaults and Pulse</summary>

  > Use single driver for deprecations log channel, remove single-file Octane watch entries to prevent FrankenPHP SIGSEGV, publish OIDC (S256 PKCE, 10s timeout) and Reverb (configurable origins, connection cap, rate limiting) configs, ignore internal endpoints and disable unused Servers recorder in Pulse, and expose WEB_APP_URL.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/a4fc4c40ecedbbbb10f1047faad316fc28f5e5c8"><code>a4fc4c4</code></a> <b>landing:</b> 🎨 harden landing page, auth headers, JS guards and CSS</summary>

  > Add locale fallback in flag component, no-store/no-referrer/anti-framing headers on /sanctum/token and /auth/callback, rel=noopener noreferrer, aria-controls/aria-expanded, lazy image decoding and WEB_APP_URL usage on landing page; guard DOM lookups, handle locale errors with rollback, pause autoplay on tab hidden/hover/focus, use aria-current=page, load 600/800 font weights, expand reduced-motion rules, and remove dead CSS/i18n keys.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/0eccbd2851234c6e8cc9a9746c0a1fe0a3897663"><code>0eccbd2</code></a> <b>infra:</b> 🐳 harden Docker Compose, Horizon, Redis, Caddy, PHP and CI</summary>

  > Add env_file to prod horizon, set AUTORUN_ENABLED=false on worker services, add stop_grace_period/terminationGracePeriodSeconds 70s, remove unused queue service, pin Redis 8 with noeviction for queues and dedicated LRU redis-cache, lock prod PHP limits in Dockerfile, tighten .dockerignore, add Caddy security headers, and add PHPStan/tsc/audit jobs to GitLab CI.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/8c27aa39e5195e6b5007f6e5d53136ee49de4cfa"><code>8c27aa3</code></a> <b>db:</b> 🐛 drop the activities folding index, too long for InnoDB</summary>

  > user_id (char(36) utf8mb4) plus three varchar(255) and created_at add up to
  > 3209 bytes, past InnoDB's 3072-byte key limit: MariaDB rejects it with error
  > 1071, leaving the migration half-applied since its DDL autocommits. The
  > folding query is already served by the (user_id, created_at) index.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/81780d9efeebd2544a3c470655a2b40b9f40d641"><code>81780d9</code></a> <b>db:</b> 🐛 restore foreign keys around index drops in the rollback</summary>

  > InnoDB drops a foreign key's implicit index once another index starts with
  > its column, so the new user_id indexes end up backing those foreign keys and
  > MariaDB refuses to drop them (errno 150). Drop each foreign key first and
  > restore it after the index.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/efb262c9df45064110d9c57e0cf2b0fbd73bc3c6"><code>efb262c</code></a> <b>api:</b> 🐛 pass use_iri_as_id to the JSON:API denormalizer</summary>

  > api-platform/laravel 5.1.0 builds the JSON:API ItemDenormalizer without
  > the jsonapi.use_iri_as_id setting, so it falls back to true while the
  > normalizer reads false. The new PATCH id check then compares the scalar
  > data.id with the resource IRI and answers 409 to every update. Register
  > the denormalizer with the same wiring plus the flag until upstream
  > passes it.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/f03b781ea11e8944e8c66e7b2659fc5a740c4234"><code>f03b781</code></a> <b>games:</b> 🐛 answer null when a site changes the shape of its answer</summary>

  > A missing field was a 500 for review_scores and time_to_beat, and took the
  > other review site down with it. It is now logged and kept like a miss.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/675ea91d70e8ce8cf854f1f2496717404936b7e4"><code>675ea91</code></a> <b>games:</b> 🐛 answer 502 when IGDB cannot be reached</summary>

  > review_scores and time_to_beat need the game's name from IGDB, and were a
  > 500 whenever it, or the Twitch token behind it, failed.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/f5a0c08c2e4300b4e250119684ef93edc306fefe"><code>f5a0c08</code></a> <b>games:</b> 🐛 keep the store subscriptions when IGDB refuses its token</summary>

  > The lookup behind the PC subscriptions let the authentication error through,
  > so the whole endpoint was a 500 instead of answering from the snapshot.

  </details>

### ⚡ Performance Improvements

- <details><summary><a href="https://github.com/gamerlogue/web/commit/be8cf4f7ab7f8dee86baa640b35cfa99651db2ef"><code>be8cf4f</code></a> <b>octane:</b> ⚡ Exclude vendor files from Octane warm-up</summary>

  > Warming vendor files is often redundant as these files are static dependencies and rarely change during runtime. Removing them from the warm list reduces unnecessary overhead during Octane's boot process, potentially improving performance and reducing memory footprint.

  </details>

### 💄 UI & Style

- <details><summary><a href="https://github.com/gamerlogue/web/commit/f18b87a5cff38055f5e066219f60b963b8627c26"><code>f18b87a</code></a> <b>tests:</b> 🎨 Improve formatting in IgdbProxyTest</summary>

  > These minor adjustments enhance code readability and consistency. Removing an unnecessary empty line reduces visual clutter, and standardizing spacing around the concatenation operator aligns with common PHP style guidelines.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/e1225fbea550d33518f69509d3892f8f51e269e2"><code>e1225fb</code></a> 🎨 Add blank line to redirect route</summary>

  > This change improves code readability by visually separating the token generation and user ID assignment logic from the final redirect statement.

  </details>
- [`f0cf43c`](https://github.com/gamerlogue/web/commit/f0cf43cb068ada2743fad0523e27d661598640c5) 🎨 enforce strict types and apply Laravel Pint styling
- [`3cacb05`](https://github.com/gamerlogue/web/commit/3cacb056f789f3b887a0d2278f48590f18c098ae) **lang:** 🎨 reformat validation messages and update Pint config
- <details><summary><a href="https://github.com/gamerlogue/web/commit/addf65ac8af770f11ba88c3e68dc7397f74f0668"><code>addf65a</code></a> 🎨 run pint over the whole repository</summary>

  > Migrations, config, lang files and a few stragglers had never been formatted, so
  > the CI's `pint --test` step failed regardless of the change under review. No
  > logic touched: declare(strict_types=1), import order and spacing only.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/bc22cdefc52d6f0a9c39218b8016e25ed168f863"><code>bc22cde</code></a> 🎨 format localization files for consistency</summary>

  > - Adjusted whitespace for better readability in auth.php, pagination.php, passwords.php, and validation.php.
  > - Ensured uniformity in key-value pairs across localization files.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/cd944956e4d03bf40b47a2136cf360541b0ba190"><code>cd94495</code></a> 🎨 format localization files for consistency</summary>

  > - Adjusted spacing for better readability in localization files
  > - Ensured uniform formatting across multiple language files

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/9379a4b49fb315e782692935001648108d0d65ab"><code>9379a4b</code></a> 🎨 declare strict types in the base controller</summary>

  > Pint's declare_strict_types rule failed the tests job before PHPStan and the test suite could run.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/3cccf1b14e9c962dcf940cb280e9ad0b4c52ab72"><code>3cccf1b</code></a> 💄 fix the Stylelint errors</summary>

  > Drops indentation and no-eol-whitespace, removed in Stylelint 16, and disables the naming patterns only on the Cookiescript, Zoho and vue3-loading-shimmer selectors, which are not ours to rename. The rest is --fix.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/cac9d3a15d8fb6d2fce1c03ec13b118f510dcb63"><code>cac9d3a</code></a> 🚨 fix the ESLint errors</summary>

  > Mostly --fix: import order, unused imports, comment spacing. The Credits link gets href="#" so the a11y rules see it as interactive.

  </details>

### ♻️ Code Refactoring

- [`f8da666`](https://github.com/gamerlogue/web/commit/f8da666c9e7c3be479132397378d14e58a427590) Comment out exception handling logic in app.php
- <details><summary><a href="https://github.com/gamerlogue/web/commit/992091a75e4dee73fd9ef9f9d158faa241c99b2d"><code>992091a</code></a> <b>core:</b> :fire: Remove Vite configuration</summary>

  > This commit removes the Vite configuration and related files.
  >
  > - Removes `app.js`, `bootstrap.js`, and `vite.config.js`.
  > - Simplifies the project structure.
  >
  > This change is part of a larger refactoring effort.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/aabb51686fc0d1ebfc22467eacef626d265bf7eb"><code>aabb516</code></a> <b>lang-af:</b> 🌐 Refactor Afrikaans translation for &#x27;OK&#x27;</summary>

  > Change the Afrikaans translation of "OK" from "Ok" to "Goed" to use a more appropriate and natural term in the language.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/f056c20170ca1195a7467efe7f951b82b12bbf06"><code>f056c20</code></a> <b>vite:</b> 🔧 Align SSL certificate paths with XDG_DATA_HOME</summary>

  > Updates the paths to adhere to the XDG Base Directory Specification. Using XDG_DATA_HOME for configuration files ensures better compliance with modern Linux standards for user-specific data.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/d3d6bf4c5b01add06e3b4ced9d8e850c1ef4200e"><code>d3d6bf4</code></a> <b>docker:</b> 🏗️ Streamline Dockerfile with dedicated dev and prod stages</summary>

  > This commit introduces a significant refactoring of the Dockerfile structure to improve separation between development and production environments. By creating distinct `base`, `dev`, and `prod-base` stages, we aim to:
  > * Reduce the final production image size by separating build tools and development-only dependencies.
  > * Enhance clarity and maintainability of the Dockerfile configurations.
  > * Provide a more consistent and flexible user management system across environments, aligning with Laravel Sail's `WWWUSER` for development and a dedicated `laravel` user for production.
  > * Improve observability by enabling Caddy access logging and providing a utility script to parse its JSON output.
  > * Ensure immediate log output from supervised processes in development through the use of `unbuffer`.
  > * Optimize the development experience with dedicated PHP.ini settings for opcache and JIT.
  >
  > This refactor lays the groundwork for more robust and efficient container deployments.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/da91b6c6c8aa33c28b84374b9610966b8cd17ddb"><code>da91b6c</code></a> ♻️ Refactor admin email access to use config helper</summary>

  > This change updates how the `ADMIN_EMAIL` environment variable is accessed by routing it through the `config()` helper instead of direct `env()` calls. This centralizes environment variable access within the `config/app.php` file, promoting better maintainability and consistency. It also allows for defining default values and benefits from Laravel's configuration caching, which enhances performance in production environments.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/991b5f28cf938b2e54938c76d1e1328041875f06"><code>991b5f2</code></a> <b>locale:</b> 🔧 Use LaravelLang to retrieve available locales</summary>

  > This change replaces the manual file system scan for available locales with the `LaravelLang\Locales` package. This provides a more robust and reliable method for discovering installed languages, ensuring better consistency and reducing the potential for errors compared to directly checking JSON files in the `lang` directory. It leverages a dedicated package designed for locale management within Laravel, offering a more maintainable approach.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/9170917426d9ba4c1b7adce39867f065f434b708"><code>9170917</code></a> <b>bootstrap:</b> 🔥 Remove DenormalizeIriMiddleware import</summary>

  > The `DenormalizeIriMiddleware` is no longer utilized by the application. Removing its import cleans up the bootstrap configuration and eliminates an unnecessary dependency.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/a45942a9dfa841abf9f3b000b1e22dbd069a79e2"><code>a45942a</code></a> <b>scripts:</b> 🚚 Rename Octane server script to .sh</summary>

  > This change explicitly communicates the file's type as a shell script. It improves clarity for developers and enhances compatibility with tools that rely on file extensions for proper identification and processing.

  </details>
- [`7681572`](https://github.com/gamerlogue/web/commit/7681572c8d3b0bf58bb78f3ea6a5163abd48f6b7) ♻️ extract Symfony serializer boilerplate to DecoratesSerializer trait
- [`f081898`](https://github.com/gamerlogue/web/commit/f081898dfe32f255c51345d3050de684c9740629) **app:** ♻️ update LogViewer auth callback to use admin email config
- [`e75f94c`](https://github.com/gamerlogue/web/commit/e75f94c60d82f4d49bb14e6f992490e8826c621e) **vite:** ♻️ use node:path resolve in Vite configuration
- <details><summary><a href="https://github.com/gamerlogue/web/commit/fb8f9068597cc4e49d8b1fde4c998309e1ac9e82"><code>fb8f906</code></a> ♻️ validate locales through Locales::isAvailable</summary>

  > The available-locale list was built in two places: cached for a day in the
  > middleware, recomputed on every request in the form request. The form request
  > asks the package directly instead.
  >
  > The middleware caches a plain array rather than a Collection: with
  > cache.serializable_classes set to false, a serialized object comes back as
  > __PHP_Incomplete_Class, which is what the "incomplete object" errors in the logs
  > were. The cache key is bumped accordingly.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/c42c62b7e8c6b21e00a1ea05d3635a41abbbad65"><code>c42c62b</code></a> ♻️ resolve JSON:API types from the resource metadata</summary>

  > buildIri matched the type against a hardcoded list of two classes, so every new
  > resource had to be added by hand. The mapping now comes from the short names API
  > Platform already knows, memoized per instance.
  >
  > An unknown type raises NotNormalizableValueException rather than
  > UnexpectedValueException, which turns it into a 422 through the existing mapping
  > instead of a 500.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/56fb837bfe84c2b049b84a1b094e1be12697b545"><code>56fb837</code></a> <b>auth:</b> 🔥 drop Fortify, since OIDC is the only way in</summary>

  > The guard is oidc, but Fortify kept registering registration, password reset,
  > two-factor and passkey routes that nothing could reach. No PHP file referenced
  > it and no frontend source imported the Wayfinder functions it generated, so
  > removing the package took laravel/passkeys with it and left nothing behind.
  >
  > One frontend site did depend on it: UserPopout imported the `logout` route that
  > Fortify registered, through the ~/routes barrel. It now points at oidc.logout,
  > and navigates rather than using router.visit — oidc.logout lands on
  > redirect_path_after_logout, a plain response Inertia would reject, and leaving
  > the SPA is the right semantics for a logout anyway.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/6f258d0b38ac5491f34bf04ed812eafd585efb44"><code>6f258d0</code></a> <b>DiscordProjectSettings:</b> 🔄 remove unused options from project settings</summary>

  > - Cleaned up the DiscordProjectSettings component by removing unnecessary options.
  > - This simplifies the configuration and improves maintainability.

  </details>
- [`a928b0a`](https://github.com/gamerlogue/web/commit/a928b0ac28ff5e0696fe336d3f9afb532d3e7cec) **auth:** ♻️ extract refresh token listeners
- <details><summary><a href="https://github.com/gamerlogue/web/commit/434cb4a08defcdfb268251a63a739760d016e2da"><code>434cb4a</code></a> <b>api:</b> ♻️ migrate JSON:API serializer decorators to API Platform 5</summary>

  > API Platform 5 emits plain JSON:API ids (`use_iri_as_id` now defaults
  > to false) and string error statuses natively, so the decorators that
  > did both are gone. Denormalization moved to `ItemDenormalizer`, which
  > left the `type` check unreachable and accepted a mismatched type with
  > 200: it now lives in a decorator of that class and answers 409 Conflict,
  > as the JSON:API spec requires, instead of 422.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/3f20a52e58f43f2db347b328f5234b87af5895f7"><code>3f20a52</code></a> <b>requests:</b> 🔧 remove unnecessary &#x27;relationships&#x27; validation rules from request classes</summary>

  > - Simplified validation rules in multiple request classes by removing 'data.relationships' entries that were not needed.
  > - This change enhances code clarity and maintainability.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/87d1b37f6c4271040c0b2410ee60496ed24e760b"><code>87d1b37</code></a> <b>games:</b> ♻️ share site matching and cache in MatchesGameSites</summary>

  > The review scores' lookup cache, title/year matching and browser User-Agent
  > move to a trait so the HowLongToBeat lookup can reuse them. Cache keys are
  > unchanged.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/485aeea2794094763e7297b715c2bade76e794f0"><code>485aeea</code></a> <b>jobs:</b> ♻️ extract NotifyFollowersOfActivity job and slim notifications</summary>

  > - Replace anonymous closure dispatch in ActivityObserver with NotifyFollowersOfActivity job (ShouldQueueAfterCommit, tries/backoff, SQL block filtering, chunked fan-out, early exit when no eligible followers).
  > - Store scalar snapshot fields in SocialNotification so queued payloads never hold User/Model instances or sensitive attributes, add ShouldQueueAfterCommit and retry backoff, and fall back gracefully when actor has no nickname.
  > - Add bounded retries and backoff to RefreshTokenReuseAlert and IgdbEventGamesUpdated.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/488a3592bfa930fdb70c482984fb58c0c32396f6"><code>488a359</code></a> <b>models:</b> ♻️ extract OwnedByAuthenticatedUser and clean dead code</summary>

  > Extract shared authenticated-owner assignment into OwnedByAuthenticatedUser, collapse User::blockedUserIds() into one SQL query, remove unused soved/laravel-gdpr, empty Controller, shadowed rating_details cast and stale patch, fix composer package name, and limit RefreshDatabase to Feature tests.

  </details>
- [`5c99c1b`](https://github.com/gamerlogue/web/commit/5c99c1b3b22abe49f09840a5de94ed50b138cac3) **auth:** ♻️ build the asset links with a plain array_map
- <details><summary><a href="https://github.com/gamerlogue/web/commit/984354dd8d8bfaef61db03f043f4202f968dff3e"><code>984354d</code></a> <b>api:</b> ♻️ define the list and comment counters once</summary>

  > The counters of a list were spelled out in four queries, those of a comment
  > in two. A test now covers the counters of an included parent, which had none.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/1e5c6743c9de60443ea95f3c6d3f1f78af5b37df"><code>1e5c674</code></a> <b>games:</b> ♻️ split the site cache from the title matching</summary>

  > MatchesGameSites did both, so the classes needing one half carried unused
  > constants PHPStan had to be told to ignore. The cache keys do not change.
  > Tests now cover the HTTP date form of Retry-After and its one hour cap.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/095a54e851dd5461defa67855f96c8939911860a"><code>095a54e</code></a> <b>landing:</b> ♻️ split the stylesheet into one partial per section</summary>

  > The compiled CSS is byte for byte the same.

  </details>

### 📝 Docs changes

- <details><summary><a href="https://github.com/gamerlogue/web/commit/066acee0413fd4d99b7780801af0212175fdb05f"><code>066acee</code></a> 📝 record the API Platform metadata pitfalls</summary>

  > Boot-time database introspection is what shapes the routes, so it explains both
  > the test bootstrap and why api-platform.cache has to stay on the array store,
  > and writes go through the serializer rather than the validated data.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/0f102eddacebdc1b2b240ed485ad7cd3182c806c"><code>0f102ed</code></a> 📝 regenerate the agent guidelines</summary>

  > They declared Laravel 12, Pest 4 and PHPUnit 12 against a project on 13, 5 and
  > 13. The current Boost guidelines no longer list package versions at all —
  > they point at `composer show` instead — so the mismatch cannot come back.
  > GEMINI.md is not one of Boost's targets and was aligned by hand.

  </details>
- [`c3766bd`](https://github.com/gamerlogue/web/commit/c3766bd63dfbdeaa5a488dc60558325c23658112) **auth:** 📝 record the native token contract
- [`f4250d6`](https://github.com/gamerlogue/web/commit/f4250d6ba82bd9b81f131fc030496e34d669ab30) **api:** 📝 document the profile API contracts
- [`b9e6e57`](https://github.com/gamerlogue/web/commit/b9e6e5728affa2b5435a3af18b16d7bf0779b0cb) **api:** 📝 document the list API contracts
- [`58af5ac`](https://github.com/gamerlogue/web/commit/58af5ac68406ca063cfc7e16b1cfe81055f959fb) **api:** 📝 document the social API contracts
- [`8f8e848`](https://github.com/gamerlogue/web/commit/8f8e8486f1e02a5cded434ef2d2b5b8bb0b61fe0) **api:** 📝 document the interaction API contracts
- [`397daef`](https://github.com/gamerlogue/web/commit/397daef361374804da089479a3a1606c068697b5) **api:** 📝 document the account API contracts
- [`7c3b8d7`](https://github.com/gamerlogue/web/commit/7c3b8d7ae82f45ec2ab690f84e05d4be4da844cf) 📝 record the profile section conventions
- [`019c7f1`](https://github.com/gamerlogue/web/commit/019c7f19f5004e3cc5e28dd32073fc216971acda) 🗑️ remove outdated README template
- <details><summary><a href="https://github.com/gamerlogue/web/commit/7dbfa312481f93257226e11b36f7ee14d24111ed"><code>7dbfa31</code></a> 📝 specify mention, followed-user activity and badge notifications</summary>

  > Adds the three notification types the client handles, still marked as not implemented on the server, and the Android channel each push goes to.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/47ef375f0e5086f2d9d4c9896bf668c0b68ae27b"><code>47ef375</code></a> 📝 sync CONTRACTS.md, DECISIONS.md and CLAUDE.md</summary>

  > - Document GET /activities/{id} visibility and error codes in CONTRACTS.md and remove stale push-notifications and soved/laravel-gdpr notes.
  > - Sync deployment/DECISIONS.md with the build-time SQLite metadata dump, Caddy baseline security headers, Redis pinning/split (noeviction vs allkeys-lru), and active Horizon setup.
  > - Update CLAUDE.md for NotifyFollowersOfActivity, OwnedByAuthenticatedUser, and notifications.data jsonb.

  </details>
- [`42a5304`](https://github.com/gamerlogue/web/commit/42a5304ea858cc44a9cfa510b6d013be7046a5df) **library:** 📝 document filter[game_id] as a list of games
- [`2422388`](https://github.com/gamerlogue/web/commit/242238883d08473359a0b60ba1edb070b4637f02) **api:** 📝 link the upstream issue for the denormalizer workaround

### ✅ Tests

- [`05ace14`](https://github.com/gamerlogue/web/commit/05ace14f0c32128ff683d60407c6d3b21f9b168e) ✅ add authorization tests for users and library entries
- [`1c479c3`](https://github.com/gamerlogue/web/commit/1c479c321addc180efddd3ddde63f262a886433f) **igdb:** 🧪 enhance IGDB proxy feature test assertions and HTTP mocking
- [`6f3b6f4`](https://github.com/gamerlogue/web/commit/6f3b6f45a17803be6431aada86baebf3fcda2cdc) ♻️ share the jsonApiHeaders helper across feature tests
- [`ea1679c`](https://github.com/gamerlogue/web/commit/ea1679cac9aa4552d425d0a38550622bcea0dfd2) ✅ cover blocks in the followed-user activity fan-out
- [`a76ccd1`](https://github.com/gamerlogue/web/commit/a76ccd1c5e009800b4d0bb61bd1ce37a7ca1b1ce) **library:** ✅ cover filtering entries by several game ids

### 👷 Building scripts changes

- [`96342a1`](https://github.com/gamerlogue/web/commit/96342a16c20342b38684e1a8aebb34482ad379b1) **Dockerfile:** 🏗️ Refactor to use dedicated stages for PHP extensions and frontend assets
- <details><summary><a href="https://github.com/gamerlogue/web/commit/8d87055f90b372ba2320396b68abc8ea9769d11c"><code>8d87055</code></a> 🏗️ Update Dockerfile build context file list</summary>

  > This update modifies the files copied into the Docker build context. The `patches`
  > directory is now explicitly included to ensure that project-specific
  > modifications and dependency patches are available during the build process.
  > Simultaneously, `tailwind.config.js` and `postcss.config.js` are removed from
  > this specific `COPY` operation, as they are either no longer required in this
  > context or are handled by other means.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/c69d2d135d7c29cfa4acfd454f2dd9f5e6691ee9"><code>c69d2d1</code></a> <b>Dockerfile:</b> 📦 Copy patches directory before pnpm install</summary>

  > Ensure patches are available in the build context before `pnpm install`.
  > This prevents issues where subsequent steps might depend on these
  > modifications, avoiding potential build failures.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/00a3df34800b4783930feaf45b17a6be70e0c88d"><code>00a3df3</code></a> <b>vite:</b> 🔧 Conditionally load Wayfinder plugin</summary>

  > The Wayfinder plugin is only necessary during local development to generate frontend routes. Loading it conditionally avoids unnecessary processing and potential overhead in production environments, optimizing the build process for different deployment targets.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/e3f690bed6628156c924a83cd110ce1256aeeef8"><code>e3f690b</code></a> <b>docker:</b> 📦 Standardize user&#x2F;group IDs and add Inertia modal vendor</summary>

  > Standardize user and group IDs by replacing `WWWUSER`/`WWWGROUP` with `UID`/`GID` variables. This enhances flexibility and security by allowing arbitrary user and group IDs to be configured at build or runtime, improving host system integration. Additionally, explicitly copy the `emargareten/inertia-modal` vendor directory to ensure all application assets are correctly included in the image, preventing runtime errors related to missing dependencies.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/97928d9a24e4ba85cebe7e5f9de5ac0a745186a4"><code>97928d9</code></a> <b>deps:</b> 🐳 Switch database driver to MySQL</summary>

  > The application utilizes MySQL, not PostgreSQL. This change updates the Dockerfile to remove PostgreSQL development dependencies and the `pdo_pgsql` extension, replacing it with `pdo_mysql` to align with the actual database requirements.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/64b7f6009322aa29b2f1975de5d2755680df4123"><code>64b7f60</code></a> <b>deployment:</b> 🚀 Enhance Docker image and runtime configuration</summary>

  > This commit aims to create a more robust and performant deployment environment.
  > Docker image optimizations reduce build complexity and improve maintainability.
  > PHP configuration adjustments significantly boost application runtime performance
  > and support larger data transfers. Supervisord changes ensure more reliable
  > process control and graceful shutdowns, preventing data loss or unexpected
  > service interruptions. Caddyfile updates streamline local development by
  > removing certificate management overhead.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/039ca8fe6ed8f2b540d4a539868ed3a80b02acc9"><code>039ca8f</code></a> 🗑️ Remove Vite configuration file</summary>

  > The `vite.config.js` file has been deleted as the project no longer uses Vite for its build process. This file was obsolete and is no longer required for development or production builds.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/559e0dc2dcd8b0f53a4427d7ead3dc51fa001741"><code>559e0dc</code></a> <b>deps:</b> 📦 Add phpdocumentor&#x2F;type-resolver and update dependencies</summary>

  > The 'phpdocumentor/type-resolver' dependency is added to support improved static analysis and type checking within the project. This enhances code quality and maintainability by providing robust type resolution capabilities. Other package updates reflect the latest compatible versions pulled during the dependency refresh.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/58cbd5d3fc108e407e0b40be6536452a2fa45210"><code>58cbd5d</code></a> <b>dev:</b> ⚙️ Wait for PHP server before starting Vite</summary>

  > This change ensures that the Vite development server only starts after the backend PHP server is available. This prevents errors that occur when Vite tries to communicate with a non-existent or uninitialized backend, improving the reliability and consistency of the development environment startup process.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/4a16ae9d96911b6c51820a18a51d2083d371d8ed"><code>4a16ae9</code></a> <b>deps:</b> 📦 Move Laravel Pail to production dependencies</summary>

  > Laravel Pail is a crucial tool for real-time log monitoring and debugging in production environments. Moving it from `require-dev` to `require` ensures its availability for operational tasks and enhanced observability on deployed instances, supporting faster issue diagnosis and system health checks.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/0b497456375060c30cff4bf93c1de9bc10a1a55e"><code>0b49745</code></a> <b>deps:</b> 📦 Migrate Laravel Lang to modular package setup</summary>

  > Replaces the monolithic `laravel-lang/common` package with individual components. This change aligns with the new modular structure of the Laravel Lang ecosystem, allowing for more granular control over included translation features and reducing unnecessary dependencies.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/1b9e2dad2adbfb01c85a64446e6e5f705c1916a2"><code>1b9e2da</code></a> <b>docker:</b> 🔨 Make Docker scripts executable and remove .sh extensions</summary>

  > This change ensures that shell scripts copied into `/usr/local/bin` within the Docker image are made directly executable. By removing the `.sh` file extension, script invocation becomes simpler and more aligned with standard Unix practices for command-line tools, improving usability and consistency within the container environment.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/9a45d81a3aa6673418cf3dd0d7d4cae6ac9d1994"><code>9a45d81</code></a> ⚡ Optimize Dockerfile for production and permissions</summary>

  > These changes enhance the Docker build process by explicitly managing file permissions and implementing production optimizations. Setting file ownership with `--chown` during `COPY` operations and running `composer install` as the designated user prevents runtime permission errors. The new `composer dump-autoload` step optimizes the application's autoloader for production, improving performance. This approach simplifies the Dockerfile by removing redundant `chown` commands and explicit cache mounts, relying on consistent ownership management.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/284c51fda9730bf299465674c46507ff51987666"><code>284c51f</code></a> <b>docker:</b> 🐳 Configure API Platform build steps and assets in Dockerfile</summary>

  > These changes are necessary to correctly integrate API Platform into the Docker image. API Platform requires database migrations and asset publishing to function. A dummy SQLite database is introduced for running migrations during the build without needing a persistent database connection, which is then removed. Additionally, clearing Laravel's caches prevents potential conflicts and ensures API Platform's proper initialization within the built application.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/4089936eaf5aacc4a4d1dd249b04b857dadfad7b"><code>4089936</code></a> <b>docker:</b> 🐳 Manage &#x2F;tmp permissions, cleanup, and cache ownership</summary>

  > Relocating the /tmp directory cleanup and permission setup ensures that these critical settings are applied consistently at the appropriate build stages. This prevents potential permission issues with temporary files and directories, especially after user switches or file copies that could alter their state. Explicitly setting the opcache-file-cache ownership guarantees the application has the necessary write permissions.

  </details>
- [`a84cd3f`](https://github.com/gamerlogue/web/commit/a84cd3f458398c126d2406d0afbf766ff4aac677) **composer:** 🔧 update laravel/boost dependency to version 2.0
- [`badd178`](https://github.com/gamerlogue/web/commit/badd178b28c20c54500a3e10f3d95c3143357ea9) **changelog:** 📝 configure git-cliff for backend releases
- [`6b6f05a`](https://github.com/gamerlogue/web/commit/6b6f05a3138312cbf06aaad790fe115763c34572) 🔧 update Dockerfile to use updated non-dev base PHP image
- [`a34d39b`](https://github.com/gamerlogue/web/commit/a34d39b012429670ac025dc37b821f79e6912c62) 🔧 ignore abandoned Composer packages in Docker build
- <details><summary><a href="https://github.com/gamerlogue/web/commit/f2568c155a3f3cb7d19d0aba0a7ad58147f144b8"><code>f2568c1</code></a> 🔧 serve plaintext HTTP on any host in the dev container</summary>

  > Caddy served plaintext only for the listed addresses (SERVER_NAME,
  > 10.0.2.2, localhost). Any other host, like the LAN IP a physical device
  > uses, fell into the HTTP->HTTPS redirect and then failed the TLS
  > handshake with an internal_error alert, since Caddy has no certificate
  > for a bare IP. A :80 catch-all replaces the per-address list; HTTPS on
  > SERVER_NAME keeps working for the browser.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/632b9623bd5a494f8483670e9a8ef23079721d50"><code>632b962</code></a> <b>docker:</b> 🐳 run Reverb as a stack service behind Caddy</summary>

  > Caddy proxies only the WebSocket path /app/* to REVERB_UPSTREAM (default reverb:8080):
  > the app publishes over the internal network, so the /apps/* HTTP API stays private.

  </details>

### 👷 CI changes

- [`1a14165`](https://github.com/gamerlogue/web/commit/1a14165fe7946617ffa4b53d3a7e1457aaf88509) **docker:** Update build and push workflow for dynamic image tagging
- [`9c7f13d`](https://github.com/gamerlogue/web/commit/9c7f13d126ab3d98b019db30dd941e5333281a89) **docker:** Normalize image path for dynamic tagging in build workflow
- <details><summary><a href="https://github.com/gamerlogue/web/commit/231ded3cc482f081374e70fa37d6e76df90078ad"><code>231ded3</code></a> 🔒 Inject Twitch credentials into test workflow</summary>

  > This ensures that tests relying on Twitch API access can execute successfully within the CI environment. The application's Twitch integration requires these credentials, and their absence would lead to failures in automated checks.

  </details>
- [`152f77c`](https://github.com/gamerlogue/web/commit/152f77c45098605599ccabd2d51e998fe4449ad5) Update package ecosystem to 'composer' in dependabot.yml
- <details><summary><a href="https://github.com/gamerlogue/web/commit/07348fdebb51a3214788c181d011e4b42761a125"><code>07348fd</code></a> 👷 audit dependencies and scan the published image</summary>

  > composer audit runs alongside the existing validate step. The Trivy scan runs
  > after the push rather than gating it: a failing scan should be visible on an
  > image that exists, not silently stop the branch tag from being published.

  </details>
- [`baa4c37`](https://github.com/gamerlogue/web/commit/baa4c3724a7903335eac857769d6bfcaaa96acd9) 🚦 reuse validation and Docker builds for automated releases
- <details><summary><a href="https://github.com/gamerlogue/web/commit/d378150cae282d20a7b2e39d7e44658312a2c662"><code>d378150</code></a> 🔧 configure composer audit to ignore abandoned packages</summary>

  > - Updated the CI configuration to allow composer audit to bypass specific abandoned packages required by Laravel Lang.
  > - This change ensures that the audit process does not fail due to these dependencies.

  </details>
- [`b9ed946`](https://github.com/gamerlogue/web/commit/b9ed94638183aaef40ae4a6c89f2881b483e3e25) 👷 move the CI to the maicol07/actions reusable workflows
- [`7978e95`](https://github.com/gamerlogue/web/commit/7978e95eee7de3f29ad46359897c9c82c0a802ca) 👷 deploy to the Portainer stacks listed in PORTAINER_STACKS
- [`bb39f53`](https://github.com/gamerlogue/web/commit/bb39f534a6fb77d46e8b4f1299cd9a2721742a54) 👷 add the quality jobs
- [`b70c43c`](https://github.com/gamerlogue/web/commit/b70c43cd2ac5e8b496de76469d25528cd497095d) 👷 gate the release on ESLint and Stylelint
- [`f5c547d`](https://github.com/gamerlogue/web/commit/f5c547d2a46210023e758139db57fe679714521d) 👷 pass the Gemini key to the release job
- [`d812f0e`](https://github.com/gamerlogue/web/commit/d812f0ef8222df62f294202ce1626b19f84bd327) 🐛 run the release and its jobs on a release merge

### Other changes

- [`36c6cde`](https://github.com/gamerlogue/web/commit/36c6cdebf08cd081ca2da1a9c15014277a3a1d34) **deps:** Updated dependencies
- [`eef815f`](https://github.com/gamerlogue/web/commit/eef815f0295c8371a9f2bb0d2cc0cbe285d13f9e) **turnstile:** 🔧 Temporarily disable script meta tag
- <details><summary><a href="https://github.com/gamerlogue/web/commit/ee2d97e85f37e2d762701a84c8526832b3705b80"><code>ee2d97e</code></a> ⚙️ Add TERMINAL_EMULATOR env var to compose</summary>

  > This variable allows the application inside the container to detect the host's terminal emulator. This enables better integration and feature support, especially when working with JetBrains IDEs, which can leverage this information for enhanced terminal interactions.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/4a600d6f39f6f551910be7cfaba7772b3366c908"><code>4a600d6</code></a> 🧹 Correct IntelliJ module file name</summary>

  > The `account.iml` file was an incorrectly named IntelliJ module file. This commit removes the erroneous file and updates `modules.xml` to correctly reference `gamerlogue_web.iml`, ensuring proper project recognition and structure within the IDE.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/cc68d429245fad19ef4bbedbf5fb63c07e6196b3"><code>cc68d42</code></a> 🔧 update IntelliJ IDEA project configuration</summary>

  > This commit standardizes the project setup within the IDE. It ensures correct SQL dialect mappings and data source paths, integrates the AI Commit plugin, and refines TypeScript compiler settings for improved development workflow and consistency.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/b2fea47bfc543d1e929e4b57dbaf2fd14ebf17a8"><code>b2fea47</code></a> <b>docker:</b> 🎨 standardize docker compose file extension to .yaml</summary>

  > The `.yaml` extension is the officially recommended file extension for YAML files. This change standardizes all Docker Compose files to use this extension for better consistency and to adhere to community best practices.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/74a21b71744b51e04ca133df70139a48779482f5"><code>74a21b7</code></a> <b>idea:</b> ⚙️ Update TypeScript service types configuration</summary>

  > This commit updates the IntelliJ IDEA configuration for TypeScript's service-powered types. The option name and its corresponding value have been adjusted to align with the latest IDE standards, ensuring the project uses current and compatible settings for TypeScript compilation.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/6562bafe961376af2d85371d9ca0dc9fbbbedba3"><code>6562baf</code></a> <b>config:</b> ⚙️ Update IDE settings for compose file extensions</summary>

  > This update aligns the IDE's internal configuration with the standardized `.yaml`
  > file extension for Docker Compose files. It ensures the IDE correctly recognizes
  > and processes these files, preventing issues with schema validation or service
  > management that rely on accurate file paths.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/a64ca5a7303ff22fc6da9512681a1db4dcf89810"><code>a64ca5a</code></a> <b>deps:</b> ⬆️ Bump PHP to 8.5 and Pest to v4</summary>

  > This update primarily raises the minimum PHP version requirement to 8.5 and upgrades Pest to its fourth major release. These bumps allow the project to leverage the latest language features, performance improvements, and testing framework enhancements. Additionally, other Composer dependencies are refreshed to their latest compatible versions to ensure security, stability, and ongoing compatibility with the updated core components.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/48ddab3ea3f950e26f22133d44b3a38db0a25a20"><code>48ddab3</code></a> <b>config:</b> ⚙️ Update example environment for failover connections</summary>

  > Update the `.env.example` file to reflect the new default connection strategy for queues and cache. Using `failover` instead of a direct `redis` connection improves application resilience by providing a robust fallback mechanism, ensuring higher availability and preventing service interruptions if the primary Redis instance fails.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/3b20eb944c4d152a38c6cc0e3576ff4098a78751"><code>3b20eb9</code></a> <b>config:</b> ⚙️ Update example environment for failover connections</summary>

  > Update the `.env.example` file to reflect the new default connection strategy for queues and cache. Using `failover` instead of a direct `redis` connection improves application resilience by providing a robust fallback mechanism, ensuring higher availability and preventing service interruptions if the primary Redis instance fails.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/d579a1c2fc11b15ed1b01f08757eff5918b6234f"><code>d579a1c</code></a> <b>composer:</b> 🎨 Reorder ext-pdo dependency</summary>

  > This change improves the readability and consistency of the `composer.json` file by ensuring that PHP extensions are listed in a logical order, making it easier to scan and maintain the project's dependencies.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/cedf5237b7c72decbaee433a78b73660f835c957"><code>cedf523</code></a> <b>ide:</b> ⚙️ Sync PHPStorm vendor paths</summary>

  > Keeps the project's PHPStorm configuration in sync with the current Composer dependencies. This ensures accurate code analysis, autocompletion, and navigation within the IDE.

  </details>
- [`66a499e`](https://github.com/gamerlogue/web/commit/66a499e7a6a6d1f76a0ffb9647a9677939010f46) **i18n:** 🌐 Updated language files
- <details><summary><a href="https://github.com/gamerlogue/web/commit/1775750afdcf046dea1e3ad58056c7642341691a"><code>1775750</code></a> <b>ide:</b> ⚙️ Update PhpStorm configuration files</summary>

  > These changes reflect updates to the PhpStorm project configuration files.
  > They ensure the IDE correctly indexes project dependencies and excludes
  > generated Laravel Idea plugin files from version control, improving
  > IDE performance and consistency across development environments.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/ba136b4f5d0ab36151355ef2d1c1ab0e739ce6d2"><code>ba136b4</code></a> <b>deps:</b> ⬆️ update composer dependencies</summary>

  > Updates the composer.lock file to reflect the latest versions of project dependencies.
  > This update ensures the application benefits from recent bug fixes, performance enhancements, and security patches. Keeping dependencies current maintains a stable and secure development environment.

  </details>
- [`b6bbde9`](https://github.com/gamerlogue/web/commit/b6bbde9cfaadfee4ffd448299823096df13e4bca) 🙈 Added Pail .gitignore
- [`cfb0a25`](https://github.com/gamerlogue/web/commit/cfb0a251498aeaa16e3880bdca69f33be9ed53c2) **i18n:** 🔥 🌐 Removed unused translations
- <details><summary><a href="https://github.com/gamerlogue/web/commit/148a376e1dccba04648471d6ea07a72ba20b8bbe"><code>148a376</code></a> <b>config:</b> 🔒 Add .ash_history to .gitignore</summary>

  > This prevents local shell history files from being inadvertently committed to the repository, safeguarding user-specific data and maintaining a clean project history.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/cacd0a15bcbdf90c58fb87caf9b92d2320f97c6d"><code>cacd0a1</code></a> <b>docker:</b> 🐳 Refactor Dockerfile for build optimization and clarity</summary>

  > The Dockerfile has been refactored to optimize build performance and improve maintainability. BuildKit cache mounts are now utilized for Composer and PNPM, dramatically reducing dependency installation times on subsequent builds. Virtual build dependencies ensure smaller final image sizes by allowing for their removal in production stages. Consolidating RUN commands reduces the number of image layers, which contributes to faster builds and more efficient caching. Additionally, the structure is clearer, and the development image now includes doas for a more familiar sudo-like experience.

  </details>
- [`e94f312`](https://github.com/gamerlogue/web/commit/e94f312bdc1b84dec7baa32c0f00f497066c01e0) **ide:** 🔧 update IDE settings and configuration files
- [`6fb04c2`](https://github.com/gamerlogue/web/commit/6fb04c2bc045d4f9784860586d507c64561a9a23) **deps:** ➕ add Larastan/PHPStan and configure static analysis in CI
- [`7f48062`](https://github.com/gamerlogue/web/commit/7f480626b96953157282b4bf9fa049804a84e67d) **config:** 🔧 add approval mode for Laravel Boost search-docs
- [`35de443`](https://github.com/gamerlogue/web/commit/35de44322aed4738b11dcd0d12230ba5d3b2b28c) **idea:** 🔧 update IDE project configuration
- [`9633fb9`](https://github.com/gamerlogue/web/commit/9633fb9b753b2b0d98fc4a3abcda4a739dd79d6a) **docker:** 🔧 fix Sail service alias and MariaDB compose config
- [`b4da314`](https://github.com/gamerlogue/web/commit/b4da31412e363405c54feefba1cea16f635ea25f) **db:** 🗑️ remove obsolete Telescope entries table migration
- [`6770d1b`](https://github.com/gamerlogue/web/commit/6770d1bceef0387c4328341346e42ca5797f80d6) **deps:** ⬆️ update npm dependencies and lockfiles
- [`a1499d8`](https://github.com/gamerlogue/web/commit/a1499d88109b9da33fe80c6fddd74cdbfa16d286) **ai:** 🔧 add agent guidelines and Boost MCP configuration
- [`0ae998f`](https://github.com/gamerlogue/web/commit/0ae998f081bc630dd76322bfe57e215c79ce2025) 🔥 remove unused ClaudeCodeEditorTabs configuration file
- <details><summary><a href="https://github.com/gamerlogue/web/commit/42513f7fb37f903b9329bde3ea6ec2158cf3f503"><code>42513f7</code></a> 🔥 remove deprecated configuration files and scripts</summary>

  > - Deleted unused Caddyfile, supervisord configuration files, and related scripts to streamline the project structure.
  > - These files were no longer necessary and removing them helps reduce clutter and potential confusion for future development.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/14c68f6f37fdd5f929871ef3c206a2c640e0a96e"><code>14c68f6</code></a> 🔥 remove dead code and overlapping dependencies</summary>

  > - app/helpers.php: its only function had no callers and was force-loaded through
  >   composer's autoload.files
  > - CurrentUserFilter: OwnedLibraryEntriesExtension, auto-registered by API Platform,
  >   already scopes every query to the owner
  > - the inertiaModal route macro: unused (the inertia-modal package itself stays,
  >   resources/ts imports it)
  > - the hourly inspire command, which only wrote to the log
  > - clockwork, which overlapped with Telescope, and its route exclusions
  > - laravel/pail duplicated in require-dev, phpdocumentor/type-resolver required
  >   directly though it is transitive
  >
  > DenormalizesIris no longer defines prepareForValidation: LibraryEntryFormRequest
  > overrode it and called denormalizeIris() by hand anyway. Controller stays only
  > because soved/laravel-gdpr extends it; application controllers no longer do.

  </details>
- [`d41df15`](https://github.com/gamerlogue/web/commit/d41df158ef095983d4a0e603f0d95bc58b70e246) 🔥 clean up unused source folders and redundant dependencies
- <details><summary><a href="https://github.com/gamerlogue/web/commit/2cf33147b78c5aab3860159644b7ff7f04e09bfa"><code>2cf3314</code></a> 🐳 raise the dev memory limit to 1G</summary>

  > PHPStan exhausts the 256M default while analysing the API Platform metadata and
  > crashes its parallel workers. Development image only; production stays at 256M.

  </details>
- [`1f3b2cb`](https://github.com/gamerlogue/web/commit/1f3b2cb54d5611386a3d43cd04df941acfe83070) 🐳 update Redis image to use 'redis:alpine' for consistency
- <details><summary><a href="https://github.com/gamerlogue/web/commit/92f1f6bac54897742d13449b836cb1f7e47fa9c8"><code>92f1f6b</code></a> 🐳 add volume mapping for local development environment</summary>

  > - This change allows the local directory to be mounted into the container, facilitating easier development and testing.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/67a04b6c87c0a55a88455349be0b4c9b71fed992"><code>67a04b6</code></a> 🔥 drop the scaffolding example tests</summary>

  > One asserted that true is true; the other that / returns 200, which any of the
  > 51 remaining tests would catch first. tests/Unit keeps a .gitkeep: phpunit.xml
  > declares the suite, and git does not track empty directories, so a fresh clone
  > would otherwise fail with "Test directory not found".

  </details>
- [`9043d23`](https://github.com/gamerlogue/web/commit/9043d23c29b8e53dd0bb1a2936c0884c15feb3c4) 🔥 remove pnpm workspace configuration file
- <details><summary><a href="https://github.com/gamerlogue/web/commit/c10970e6e951f99d9dca31ef97f434d1b76925f1"><code>c10970e</code></a> 🔥 remove activate script for sail environment setup</summary>

  > - The activate.sh script has been removed as it is no longer needed for the sail environment setup.
  > - This change helps to streamline the project by eliminating unnecessary files.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/f168d11611c30a59a6c5b065ddec197c5c40a5c0"><code>f168d11</code></a> <b>idea:</b> 🔧 update GrepConsole tail history</summary>

  > Ensure IDE application logs from newer PhpStorm installations remain accessible directly within the GrepConsole plugin interface to streamline local debugging.

  </details>
- [`8c85cde`](https://github.com/gamerlogue/web/commit/8c85cde10809ca6ed1f1e73c0fbc7372fd63172d) 🔧 add default interpreter configuration for Laravel Pint
- <details><summary><a href="https://github.com/gamerlogue/web/commit/d6b691d963d990dd4eee0d3ac8cf8eea271f6196"><code>d6b691d</code></a> <b>deps:</b> Bump the github-actions group across 1 directory with 4 updates</summary>

  > Bumps the github-actions group with 4 updates in the / directory: [actions/checkout](https://github.com/actions/checkout), [docker/login-action](https://github.com/docker/login-action), [docker/setup-buildx-action](https://github.com/docker/setup-buildx-action) and [docker/build-push-action](https://github.com/docker/build-push-action).
  >
  >
  > Updates `actions/checkout` from 5 to 7
  > - [Release notes](https://github.com/actions/checkout/releases)
  > - [Commits](https://github.com/actions/checkout/compare/v5...v7)
  >
  > Updates `docker/login-action` from 3 to 4
  > - [Release notes](https://github.com/docker/login-action/releases)
  > - [Commits](https://github.com/docker/login-action/compare/v3...v4)
  >
  > Updates `docker/setup-buildx-action` from 3 to 4
  > - [Release notes](https://github.com/docker/setup-buildx-action/releases)
  > - [Commits](https://github.com/docker/setup-buildx-action/compare/v3...v4)
  >
  > Updates `docker/build-push-action` from 6 to 7
  > - [Release notes](https://github.com/docker/build-push-action/releases)
  > - [Commits](https://github.com/docker/build-push-action/compare/v6...v7)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: actions/checkout
  >   dependency-version: '7'
  >   dependency-type: direct:production
  >   update-type: version-update:semver-major
  >   dependency-group: github-actions
  > - dependency-name: docker/build-push-action
  >   dependency-version: '7'
  >   dependency-type: direct:production
  >   update-type: version-update:semver-major
  >   dependency-group: github-actions
  > - dependency-name: docker/login-action
  >   dependency-version: '4'
  >   dependency-type: direct:production
  >   update-type: version-update:semver-major
  >   dependency-group: github-actions
  > - dependency-name: docker/setup-buildx-action
  >   dependency-version: '4'
  >   dependency-type: direct:production
  >   update-type: version-update:semver-major
  >   dependency-group: github-actions
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/f7cf94e2ea98670721ab91720108cba62612ed35"><code>f7cf94e</code></a> <b>deps:</b> 🔧 update Laravel package versions for compatibility</summary>

  > - Bumped versions of several Laravel packages to ensure compatibility with the latest framework updates.
  > - Updated `laravel/fortify`, `laravel/horizon`, `laravel/octane`, and others to their respective stable versions.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/9cdd04b77288fb427ace2c16668af6b41c711719"><code>9cdd04b</code></a> <b>deps:</b> 🔧 update package versions in composer.lock</summary>

  > - Updated various package versions for compatibility and improvements
  > - Ensured alignment with the latest dependencies for better performance

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/56591864ed4c8ec154edda7d40d830ea202e978b"><code>5659186</code></a> 🔧 remove Composer audit step from CI workflow</summary>

  > - Simplifies the CI process by eliminating the Composer audit step, which is not critical for the current testing requirements.
  > - Already handled by Dependabot

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/79c319615b489e7e46cc63177f2af224676f9985"><code>79c3196</code></a> <b>deps:</b> 🔧 update dependabot configuration for multiple ecosystems</summary>

  > - Added support for bun, docker, docker-compose, and pre-commit ecosystems.
  > - Set weekly update schedule and cooldown for all dependencies.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/6b6a442a02b96cd363cc317dd90d91eca540c582"><code>6b6a442</code></a> 🔧 remove activity log migrations and unused trait from User model</summary>

  > - Cleaned up the codebase by deleting unused migration files related to activity logging.
  > - Removed the CausesActivity trait from the User model as it is no longer needed.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/cf5534c0997168e4a8d2f48b7a5657215e8e7555"><code>cf5534c</code></a> <b>deps:</b> Bump https:&#x2F;&#x2F;github.com&#x2F;commit-check&#x2F;commit-check</summary>

  > Bumps the pre-commit-hooks group with 1 update: [https://github.com/commit-check/commit-check](https://github.com/commit-check/commit-check).
  >
  >
  > Updates `https://github.com/commit-check/commit-check` from v2.6.0 to 2.13.1
  > - [Release notes](https://github.com/commit-check/commit-check/releases)
  > - [Commits](https://github.com/commit-check/commit-check/compare/v2.6.0...v2.13.1)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: https://github.com/commit-check/commit-check
  >   dependency-version: 2.13.1
  >   dependency-type: direct:production
  >   dependency-group: pre-commit-hooks
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/39ec2fe2119c801734ca3e6c5a4b6c07756297f7"><code>39ec2fe</code></a> <b>deps:</b> Bump mariadb in the docker-compose-images group</summary>

  > Bumps the docker-compose-images group with 1 update: mariadb.
  >
  >
  > Updates `mariadb` from 11 to 12
  >
  > ---
  > updated-dependencies:
  > - dependency-name: mariadb
  >   dependency-version: '12'
  >   dependency-type: direct:production
  >   update-type: version-update:semver-major
  >   dependency-group: docker-compose-images
  > ...

  </details>
- [`0188558`](https://github.com/gamerlogue/web/commit/0188558ef8119e8251e516cd114c35827d46937d) **compose:** 🔧 enable automatic upgrades for MariaDB
- <details><summary><a href="https://github.com/gamerlogue/web/commit/5eafdcbbb80303e394c5de7a9755a31cbe947cd3"><code>5eafdcb</code></a> <b>phpstan:</b> ⬆️ raise to level 6 and drop the baseline</summary>

  > The three baselined errors in User were real and are fixed rather than hidden:
  > the Attribute generics were incomplete, `explode(...)[0] ?? null` guarded an
  > offset that always exists, and email_verified_at was assigned a Carbon instance
  > where the column types as a string.
  >
  > That last one is worth knowing about: Larastan reads the $casts property but
  > not the casts() method, and types the attribute from the migration. LibraryEntry
  > uses casts(), so the style stays and mapOIDCUserinfo assigns a date string that
  > the cast parses back on read. It is the only runtime behaviour this commit
  > changes, and OidcUserMappingTest now covers it.
  >
  > Level 6 needed twelve PHPDoc annotations across form requests, models and the
  > serializer. Level 7 leaves nine errors — union narrowing on Symfony
  > interfaces, User::find() with a mixed id, serializer return types — which are
  > their own piece of work.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/373487fa04cd6e85778c2ab81c41ac0413f21619"><code>373487f</code></a> <b>env:</b> 🔧 document the variables the new setup needs</summary>

  > DB_ROOT_PASSWORD is required in production and must differ from DB_PASSWORD.
  > QUEUE_CONNECTION points at redis, the connection Horizon supervises. The two
  > NATIVE_AUTH_ANDROID_* keys drive the assetlinks route.
  >
  > SESSION_SECURE_COOKIE stays commented out: this file is the development
  > template and Sail serves plain HTTP, where a secure-only cookie would loop the
  > local login.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/bb54e74348c87790daa30b526827bf8c2e9fe5b7"><code>bb54e74</code></a> <b>dependencies:</b> 🔧 update composer packages and remove unused configurations</summary>

  > - Updated dependencies including `brick/math`, `guzzlehttp`, `laravel/framework`, and others in `composer.lock`.
  > - Removed unused vendor exclusions and paths from `.idea` files.

  </details>
- [`5435d1e`](https://github.com/gamerlogue/web/commit/5435d1e76d98825b1604f7c93457bd47abb98621) 🔥 remove unused data source mapping file
- <details><summary><a href="https://github.com/gamerlogue/web/commit/7d02e0f884d103724f548c9c8169669dbd594ebc"><code>7d02e0f</code></a> <b>deps:</b> Bump https:&#x2F;&#x2F;github.com&#x2F;commit-check&#x2F;commit-check</summary>

  > Bumps the pre-commit-hooks group with 1 update in the / directory: [https://github.com/commit-check/commit-check](https://github.com/commit-check/commit-check).
  >
  >
  > Updates `https://github.com/commit-check/commit-check` from v2.13.1 to 2.15.1
  > - [Release notes](https://github.com/commit-check/commit-check/releases)
  > - [Commits](https://github.com/commit-check/commit-check/compare/v2.13.1...v2.15.1)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: https://github.com/commit-check/commit-check
  >   dependency-version: 2.13.4
  >   dependency-type: direct:production
  >   dependency-group: pre-commit-hooks
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/e05553eee611926751e7dc1f1a7a1311d4599ec0"><code>e05553e</code></a> <b>deps:</b> Bump the bun-dependencies group across 1 directory with 9 updates</summary>

  > Bumps the bun-dependencies group with 9 updates in the / directory:
  >
  > | Package | From | To |
  > | --- | --- | --- |
  > | [@inertiajs/vue3](https://github.com/inertiajs/inertia/tree/HEAD/packages/vue3) | `3.6.1` | `3.7.0` |
  > | [vue-i18n](https://github.com/intlify/vue-i18n/tree/HEAD/packages/vue-i18n) | `11.4.8` | `11.4.10` |
  > | [@intlify/unplugin-vue-i18n](https://github.com/intlify/bundle-tools/tree/HEAD/packages/unplugin-vue-i18n) | `11.2.4` | `11.2.5` |
  > | [@types/node](https://github.com/DefinitelyTyped/DefinitelyTyped/tree/HEAD/types/node) | `26.2.0` | `26.3.0` |
  > | [eslint](https://github.com/eslint/eslint) | `10.8.1` | `10.9.1` |
  > | [fontaine](https://github.com/unjs/fontaine/tree/HEAD/packages/fontaine) | `0.8.0` | `0.8.1` |
  > | [laravel-vite-plugin](https://github.com/laravel/vite-plugin) | `3.1.3` | `3.2.0` |
  > | [sass-embedded](https://github.com/sass/embedded-host-node) | `1.100.0` | `1.103.1` |
  > | [vite](https://github.com/vitejs/vite/tree/HEAD/packages/vite) | `8.2.1` | `8.2.2` |
  >
  >
  >
  > Updates `@inertiajs/vue3` from 3.6.1 to 3.7.0
  > - [Release notes](https://github.com/inertiajs/inertia/releases)
  > - [Changelog](https://github.com/inertiajs/inertia/blob/3.x/CHANGELOG.md)
  > - [Commits](https://github.com/inertiajs/inertia/commits/v3.7.0/packages/vue3)
  >
  > Updates `vue-i18n` from 11.4.8 to 11.4.10
  > - [Release notes](https://github.com/intlify/vue-i18n/releases)
  > - [Changelog](https://github.com/intlify/vue-i18n/blob/v11.4.10/CHANGELOG.md)
  > - [Commits](https://github.com/intlify/vue-i18n/commits/v11.4.10/packages/vue-i18n)
  >
  > Updates `@intlify/unplugin-vue-i18n` from 11.2.4 to 11.2.5
  > - [Release notes](https://github.com/intlify/bundle-tools/releases)
  > - [Changelog](https://github.com/intlify/bundle-tools/blob/v11.2.5/CHANGELOG.md)
  > - [Commits](https://github.com/intlify/bundle-tools/commits/v11.2.5/packages/unplugin-vue-i18n)
  >
  > Updates `@types/node` from 26.2.0 to 26.3.0
  > - [Release notes](https://github.com/DefinitelyTyped/DefinitelyTyped/releases)
  > - [Commits](https://github.com/DefinitelyTyped/DefinitelyTyped/commits/HEAD/types/node)
  >
  > Updates `eslint` from 10.8.1 to 10.9.1
  > - [Release notes](https://github.com/eslint/eslint/releases)
  > - [Commits](https://github.com/eslint/eslint/compare/v10.8.1...v10.9.1)
  >
  > Updates `fontaine` from 0.8.0 to 0.8.1
  > - [Release notes](https://github.com/unjs/fontaine/releases)
  > - [Commits](https://github.com/unjs/fontaine/commits/fontaine@0.8.1/packages/fontaine)
  >
  > Updates `laravel-vite-plugin` from 3.1.3 to 3.2.0
  > - [Release notes](https://github.com/laravel/vite-plugin/releases)
  > - [Changelog](https://github.com/laravel/vite-plugin/blob/3.x/CHANGELOG.md)
  > - [Commits](https://github.com/laravel/vite-plugin/compare/v3.1.3...v3.2.0)
  >
  > Updates `sass-embedded` from 1.100.0 to 1.103.1
  > - [Changelog](https://github.com/sass/embedded-host-node/blob/main/CHANGELOG.md)
  > - [Commits](https://github.com/sass/embedded-host-node/compare/1.100.0...1.103.1)
  >
  > Updates `vite` from 8.2.1 to 8.2.2
  > - [Release notes](https://github.com/vitejs/vite/releases)
  > - [Changelog](https://github.com/vitejs/vite/blob/main/packages/vite/CHANGELOG.md)
  > - [Commits](https://github.com/vitejs/vite/commits/v8.2.2/packages/vite)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: "@inertiajs/vue3"
  >   dependency-version: 3.7.0
  >   dependency-type: direct:production
  >   update-type: version-update:semver-minor
  >   dependency-group: bun-dependencies
  > - dependency-name: vue-i18n
  >   dependency-version: 11.4.10
  >   dependency-type: direct:production
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > - dependency-name: "@intlify/unplugin-vue-i18n"
  >   dependency-version: 11.2.5
  >   dependency-type: direct:development
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > - dependency-name: "@types/node"
  >   dependency-version: 26.3.0
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: bun-dependencies
  > - dependency-name: eslint
  >   dependency-version: 10.9.1
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: bun-dependencies
  > - dependency-name: fontaine
  >   dependency-version: 0.8.1
  >   dependency-type: direct:development
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > - dependency-name: laravel-vite-plugin
  >   dependency-version: 3.2.0
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: bun-dependencies
  > - dependency-name: sass-embedded
  >   dependency-version: 1.103.1
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: bun-dependencies
  > - dependency-name: vite
  >   dependency-version: 8.2.2
  >   dependency-type: direct:development
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/ab1cfae5b54dd8cabf8b5f3ca7e3e176a7236d7b"><code>ab1cfae</code></a> <b>deps:</b> 🔧 update dependencies in composer.json and package.json</summary>

  > - Bump versions for several packages to ensure compatibility and access to new features.
  > - Updated `emargareten/inertia-modal` to version `3.4`, `inertiajs/inertia-laravel` to `3.0`, and various other dependencies for improved functionality and security.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/bcb999f253ae69a0b071b5a15794f5112eaf8d10"><code>bcb999f</code></a> <b>deps:</b> Bump https:&#x2F;&#x2F;github.com&#x2F;commit-check&#x2F;commit-check</summary>

  > Bumps the pre-commit-hooks group with 1 update: [https://github.com/commit-check/commit-check](https://github.com/commit-check/commit-check).
  >
  >
  > Updates `https://github.com/commit-check/commit-check` from v2.15.1 to 2.16.0
  > - [Release notes](https://github.com/commit-check/commit-check/releases)
  > - [Commits](https://github.com/commit-check/commit-check/compare/v2.15.1...v2.16.0)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: https://github.com/commit-check/commit-check
  >   dependency-version: 2.16.0
  >   dependency-type: direct:production
  >   dependency-group: pre-commit-hooks
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/aa009d06e5d50946e2520bf76622b85bece3f961"><code>aa009d0</code></a> <b>compose:</b> 🔧 update CADDY_HTTP_SERVER_ADDRESS for Android emulator compatibility</summary>

  > - Added support for the Android emulator to access the server through a specific IP address.
  > - Adjusted SSL_MODE to mixed to accommodate the emulator's limitations with HTTPS.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/57bd714a55e2a670059c337ea5e34da3fc9f4e38"><code>57bd714</code></a> <b>compose:</b> 🔧 update CADDY_HTTP_SERVER_ADDRESS for native dev client compatibility</summary>

  > - Added localhost to CADDY_HTTP_SERVER_ADDRESS to support desktop app connections.
  > - Improved comments for clarity on SSL_MODE and certificate trust issues.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/eb03d9beaa4f7909584765d73b46c4008b9d1cb0"><code>eb03d9b</code></a> 🔧 exclude inertia-devtools folder from project configuration</summary>

  > - Added exclusion for the storage/inertia-devtools folder in the project files to streamline the development environment.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/c2e2b1428bde88fc49720f6ec86b4fa0da263531"><code>c2e2b14</code></a> <b>deps:</b> Bump the bun-dependencies group across 1 directory with 12 updates</summary>

  > Bumps the bun-dependencies group with 12 updates in the / directory:
  >
  > | Package | From | To |
  > | --- | --- | --- |
  > | [@inertiajs/vue3](https://github.com/inertiajs/inertia/tree/HEAD/packages/vue3) | `3.7.0` | `3.7.1` |
  > | [@vueuse/core](https://github.com/vueuse/vueuse/tree/HEAD/packages/core) | `14.4.0` | `15.0.0` |
  > | [vue](https://github.com/vuejs/core) | `3.5.42` | `3.5.43` |
  > | [vue-i18n](https://github.com/intlify/vue-i18n/tree/HEAD/packages/vue-i18n) | `11.4.10` | `11.4.12` |
  > | [@maicol07/eslint-config](https://github.com/maicol07/eslint-config) | `3.0.0` | `3.1.2` |
  > | [@types/node](https://github.com/DefinitelyTyped/DefinitelyTyped/tree/HEAD/types/node) | `26.4.1` | `26.6.2` |
  > | [@vitejs/plugin-vue](https://github.com/vitejs/vite-plugin-vue/tree/HEAD/packages/plugin-vue) | `6.0.8` | `6.0.9` |
  > | [eslint](https://github.com/eslint/eslint) | `10.10.0` | `10.11.0` |
  > | [fontaine](https://github.com/unjs/fontaine/tree/HEAD/packages/fontaine) | `0.8.1` | `1.0.0` |
  > | [sass-embedded](https://github.com/sass/embedded-host-node) | `1.104.0` | `1.105.0` |
  > | [type-fest](https://github.com/sindresorhus/type-fest) | `5.9.0` | `5.10.0` |
  > | [vite](https://github.com/vitejs/vite/tree/HEAD/packages/vite) | `8.2.2` | `8.3.0` |
  >
  >
  >
  > Updates `@inertiajs/vue3` from 3.7.0 to 3.7.1
  > - [Release notes](https://github.com/inertiajs/inertia/releases)
  > - [Changelog](https://github.com/inertiajs/inertia/blob/3.x/CHANGELOG.md)
  > - [Commits](https://github.com/inertiajs/inertia/commits/v3.7.1/packages/vue3)
  >
  > Updates `@vueuse/core` from 14.4.0 to 15.0.0
  > - [Release notes](https://github.com/vueuse/vueuse/releases)
  > - [Commits](https://github.com/vueuse/vueuse/commits/v15.0.0/packages/core)
  >
  > Updates `vue` from 3.5.42 to 3.5.43
  > - [Release notes](https://github.com/vuejs/core/releases)
  > - [Changelog](https://github.com/vuejs/core/blob/main/CHANGELOG.md)
  > - [Commits](https://github.com/vuejs/core/compare/v3.5.42...v3.5.43)
  >
  > Updates `vue-i18n` from 11.4.10 to 11.4.12
  > - [Release notes](https://github.com/intlify/vue-i18n/releases)
  > - [Changelog](https://github.com/intlify/vue-i18n/blob/v11.4.12/CHANGELOG.md)
  > - [Commits](https://github.com/intlify/vue-i18n/commits/v11.4.12/packages/vue-i18n)
  >
  > Updates `@maicol07/eslint-config` from 3.0.0 to 3.1.2
  > - [Commits](https://github.com/maicol07/eslint-config/commits)
  >
  > Updates `@types/node` from 26.4.1 to 26.6.2
  > - [Release notes](https://github.com/DefinitelyTyped/DefinitelyTyped/releases)
  > - [Commits](https://github.com/DefinitelyTyped/DefinitelyTyped/commits/HEAD/types/node)
  >
  > Updates `@vitejs/plugin-vue` from 6.0.8 to 6.0.9
  > - [Release notes](https://github.com/vitejs/vite-plugin-vue/releases)
  > - [Changelog](https://github.com/vitejs/vite-plugin-vue/blob/main/packages/plugin-vue/CHANGELOG.md)
  > - [Commits](https://github.com/vitejs/vite-plugin-vue/commits/plugin-vue@6.0.9/packages/plugin-vue)
  >
  > Updates `eslint` from 10.10.0 to 10.11.0
  > - [Release notes](https://github.com/eslint/eslint/releases)
  > - [Commits](https://github.com/eslint/eslint/compare/v10.10.0...v10.11.0)
  >
  > Updates `fontaine` from 0.8.1 to 1.0.0
  > - [Release notes](https://github.com/unjs/fontaine/releases)
  > - [Commits](https://github.com/unjs/fontaine/commits/fontaine@1.0.0/packages/fontaine)
  >
  > Updates `sass-embedded` from 1.104.0 to 1.105.0
  > - [Changelog](https://github.com/sass/embedded-host-node/blob/main/CHANGELOG.md)
  > - [Commits](https://github.com/sass/embedded-host-node/compare/1.104.0...1.105.0)
  >
  > Updates `type-fest` from 5.9.0 to 5.10.0
  > - [Release notes](https://github.com/sindresorhus/type-fest/releases)
  > - [Commits](https://github.com/sindresorhus/type-fest/compare/v5.9.0...v5.10.0)
  >
  > Updates `vite` from 8.2.2 to 8.3.0
  > - [Release notes](https://github.com/vitejs/vite/releases)
  > - [Changelog](https://github.com/vitejs/vite/blob/main/packages/vite/CHANGELOG.md)
  > - [Commits](https://github.com/vitejs/vite/commits/create-vite@8.3.0/packages/vite)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: "@inertiajs/vue3"
  >   dependency-version: 3.7.1
  >   dependency-type: direct:production
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > - dependency-name: "@vueuse/core"
  >   dependency-version: 15.0.0
  >   dependency-type: direct:production
  >   update-type: version-update:semver-major
  >   dependency-group: bun-dependencies
  > - dependency-name: vue
  >   dependency-version: 3.5.43
  >   dependency-type: direct:production
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > - dependency-name: vue-i18n
  >   dependency-version: 11.4.12
  >   dependency-type: direct:production
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > - dependency-name: "@maicol07/eslint-config"
  >   dependency-version: 3.1.2
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: bun-dependencies
  > - dependency-name: "@types/node"
  >   dependency-version: 26.6.2
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: bun-dependencies
  > - dependency-name: "@vitejs/plugin-vue"
  >   dependency-version: 6.0.9
  >   dependency-type: direct:development
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > - dependency-name: eslint
  >   dependency-version: 10.11.0
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: bun-dependencies
  > - dependency-name: fontaine
  >   dependency-version: 1.0.0
  >   dependency-type: direct:development
  >   update-type: version-update:semver-major
  >   dependency-group: bun-dependencies
  > - dependency-name: sass-embedded
  >   dependency-version: 1.105.0
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: bun-dependencies
  > - dependency-name: type-fest
  >   dependency-version: 5.10.0
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: bun-dependencies
  > - dependency-name: vite
  >   dependency-version: 8.3.0
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: bun-dependencies
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/e13ebe121e62ba801e71104ac664bb8974e51b80"><code>e13ebe1</code></a> <b>deps:</b> Bump https:&#x2F;&#x2F;github.com&#x2F;commit-check&#x2F;commit-check</summary>

  > Bumps the pre-commit-hooks group with 1 update: [https://github.com/commit-check/commit-check](https://github.com/commit-check/commit-check).
  >
  >
  > Updates `https://github.com/commit-check/commit-check` from v2.16.0 to 2.17.0
  > - [Release notes](https://github.com/commit-check/commit-check/releases)
  > - [Commits](https://github.com/commit-check/commit-check/compare/v2.16.0...v2.17.0)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: https://github.com/commit-check/commit-check
  >   dependency-version: 2.17.0
  >   dependency-type: direct:production
  >   dependency-group: pre-commit-hooks
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/ca25a1e2ed15504e3dbe34d7a1d183d97f79c38b"><code>ca25a1e</code></a> <b>deps:</b> Bump the composer-dependencies group across 1 directory with 15 updates</summary>

  > Bumps the composer-dependencies group with 15 updates in the / directory:
  >
  > | Package | From | To |
  > | --- | --- | --- |
  > | [api-platform/laravel](https://github.com/api-platform/laravel) | `4.3.18` | `5.0.0` |
  > | [emargareten/inertia-modal](https://github.com/emargareten/inertia-modal) | `3.4.0` | `3.5.0` |
  > | [inertiajs/inertia-laravel](https://github.com/inertiajs/inertia-laravel) | `3.3.3` | `3.4.0` |
  > | [laravel/framework](https://github.com/laravel/framework) | `13.30.1` | `13.33.0` |
  > | [laravel/horizon](https://github.com/laravel/horizon) | `5.48.3` | `5.50.0` |
  > | [laravel/octane](https://github.com/laravel/octane) | `2.19.1` | `2.20.0` |
  > | [laravel/telescope](https://github.com/laravel/telescope) | `5.23.0` | `5.25.0` |
  > | [maicol07/laravel-oidc-client](https://github.com/maicol07/laravel-oidc-client) | `1.1.3` | `1.1.4` |
  > | [larastan/larastan](https://github.com/larastan/larastan) | `3.11.0` | `3.12.2` |
  > | [laravel-lang/lang](https://github.com/Laravel-Lang/lang) | `15.34.8` | `15.36.0` |
  > | [laravel/boost](https://github.com/laravel/boost) | `2.7.0` | `2.9.1` |
  > | [laravel/pint](https://github.com/laravel/pint) | `1.30.5` | `1.32.1` |
  > | [laravel/pao](https://github.com/laravel/pao) | `1.1.4` | `1.1.5` |
  > | [laravel/sail](https://github.com/laravel/sail) | `1.67.0` | `1.68.0` |
  > | [pestphp/pest](https://github.com/pestphp/pest) | `5.1.3` | `5.2.1` |
  >
  >
  >
  > Updates `api-platform/laravel` from 4.3.18 to 5.0.0
  > - [Commits](https://github.com/api-platform/laravel/compare/v4.3.18...v5.0.0)
  >
  > Updates `emargareten/inertia-modal` from 3.4.0 to 3.5.0
  > - [Release notes](https://github.com/emargareten/inertia-modal/releases)
  > - [Changelog](https://github.com/emargareten/inertia-modal/blob/master/CHANGELOG.md)
  > - [Commits](https://github.com/emargareten/inertia-modal/compare/v3.4.0...v3.5.0)
  >
  > Updates `inertiajs/inertia-laravel` from 3.3.3 to 3.4.0
  > - [Release notes](https://github.com/inertiajs/inertia-laravel/releases)
  > - [Changelog](https://github.com/inertiajs/inertia-laravel/blob/3.x/CHANGELOG.md)
  > - [Commits](https://github.com/inertiajs/inertia-laravel/compare/v3.3.3...v3.4.0)
  >
  > Updates `laravel/framework` from 13.30.1 to 13.33.0
  > - [Release notes](https://github.com/laravel/framework/releases)
  > - [Changelog](https://github.com/laravel/framework/blob/13.x/CHANGELOG.md)
  > - [Commits](https://github.com/laravel/framework/compare/v13.30.1...v13.33.0)
  >
  > Updates `laravel/horizon` from 5.48.3 to 5.50.0
  > - [Release notes](https://github.com/laravel/horizon/releases)
  > - [Changelog](https://github.com/laravel/horizon/blob/5.x/CHANGELOG.md)
  > - [Commits](https://github.com/laravel/horizon/compare/v5.48.3...v5.50.0)
  >
  > Updates `laravel/octane` from 2.19.1 to 2.20.0
  > - [Release notes](https://github.com/laravel/octane/releases)
  > - [Changelog](https://github.com/laravel/octane/blob/2.x/CHANGELOG.md)
  > - [Commits](https://github.com/laravel/octane/compare/v2.19.1...v2.20.0)
  >
  > Updates `laravel/telescope` from 5.23.0 to 5.25.0
  > - [Release notes](https://github.com/laravel/telescope/releases)
  > - [Changelog](https://github.com/laravel/telescope/blob/5.x/CHANGELOG.md)
  > - [Commits](https://github.com/laravel/telescope/compare/v5.23.0...v5.25.0)
  >
  > Updates `maicol07/laravel-oidc-client` from 1.1.3 to 1.1.4
  > - [Release notes](https://github.com/maicol07/laravel-oidc-client/releases)
  > - [Commits](https://github.com/maicol07/laravel-oidc-client/compare/1.1.3...1.1.4)
  >
  > Updates `larastan/larastan` from 3.11.0 to 3.12.2
  > - [Release notes](https://github.com/larastan/larastan/releases)
  > - [Changelog](https://github.com/larastan/larastan/blob/3.x/RELEASE.md)
  > - [Commits](https://github.com/larastan/larastan/compare/v3.11.0...v3.12.2)
  >
  > Updates `laravel-lang/lang` from 15.34.8 to 15.36.0
  > - [Release notes](https://github.com/Laravel-Lang/lang/releases)
  > - [Commits](https://github.com/Laravel-Lang/lang/compare/15.34.8...15.36.0)
  >
  > Updates `laravel/boost` from 2.7.0 to 2.9.1
  > - [Release notes](https://github.com/laravel/boost/releases)
  > - [Changelog](https://github.com/laravel/boost/blob/main/CHANGELOG.md)
  > - [Commits](https://github.com/laravel/boost/compare/v2.7.0...v2.9.1)
  >
  > Updates `laravel/pint` from 1.30.5 to 1.32.1
  > - [Release notes](https://github.com/laravel/pint/releases)
  > - [Changelog](https://github.com/laravel/pint/blob/main/CHANGELOG.md)
  > - [Commits](https://github.com/laravel/pint/compare/v1.30.5...v1.32.1)
  >
  > Updates `laravel/pao` from 1.1.4 to 1.1.5
  > - [Release notes](https://github.com/laravel/pao/releases)
  > - [Commits](https://github.com/laravel/pao/compare/v1.1.4...v1.1.5)
  >
  > Updates `laravel/sail` from 1.67.0 to 1.68.0
  > - [Release notes](https://github.com/laravel/sail/releases)
  > - [Changelog](https://github.com/laravel/sail/blob/1.x/CHANGELOG.md)
  > - [Commits](https://github.com/laravel/sail/compare/v1.67.0...v1.68.0)
  >
  > Updates `pestphp/pest` from 5.1.3 to 5.2.1
  > - [Release notes](https://github.com/pestphp/pest/releases)
  > - [Changelog](https://github.com/pestphp/pest/blob/5.x/RELEASE.md)
  > - [Commits](https://github.com/pestphp/pest/compare/v5.1.3...v5.2.1)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: api-platform/laravel
  >   dependency-version: 5.0.0
  >   dependency-type: direct:production
  >   update-type: version-update:semver-major
  >   dependency-group: composer-dependencies
  > - dependency-name: emargareten/inertia-modal
  >   dependency-version: 3.5.0
  >   dependency-type: direct:production
  >   update-type: version-update:semver-minor
  >   dependency-group: composer-dependencies
  > - dependency-name: inertiajs/inertia-laravel
  >   dependency-version: 3.4.0
  >   dependency-type: direct:production
  >   update-type: version-update:semver-minor
  >   dependency-group: composer-dependencies
  > - dependency-name: laravel/framework
  >   dependency-version: 13.33.0
  >   dependency-type: direct:production
  >   update-type: version-update:semver-minor
  >   dependency-group: composer-dependencies
  > - dependency-name: laravel/horizon
  >   dependency-version: 5.50.0
  >   dependency-type: direct:production
  >   update-type: version-update:semver-minor
  >   dependency-group: composer-dependencies
  > - dependency-name: laravel/octane
  >   dependency-version: 2.20.0
  >   dependency-type: direct:production
  >   update-type: version-update:semver-minor
  >   dependency-group: composer-dependencies
  > - dependency-name: laravel/telescope
  >   dependency-version: 5.25.0
  >   dependency-type: direct:production
  >   update-type: version-update:semver-minor
  >   dependency-group: composer-dependencies
  > - dependency-name: maicol07/laravel-oidc-client
  >   dependency-version: 1.1.4
  >   dependency-type: direct:production
  >   update-type: version-update:semver-patch
  >   dependency-group: composer-dependencies
  > - dependency-name: larastan/larastan
  >   dependency-version: 3.12.2
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: composer-dependencies
  > - dependency-name: laravel-lang/lang
  >   dependency-version: 15.36.0
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: composer-dependencies
  > - dependency-name: laravel/boost
  >   dependency-version: 2.9.1
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: composer-dependencies
  > - dependency-name: laravel/pint
  >   dependency-version: 1.32.1
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: composer-dependencies
  > - dependency-name: laravel/pao
  >   dependency-version: 1.1.5
  >   dependency-type: direct:development
  >   update-type: version-update:semver-patch
  >   dependency-group: composer-dependencies
  > - dependency-name: laravel/sail
  >   dependency-version: 1.68.0
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: composer-dependencies
  > - dependency-name: pestphp/pest
  >   dependency-version: 5.2.1
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: composer-dependencies
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/8d6521a5888baaa1c99aa517a27b5870eb35f5a3"><code>8d6521a</code></a> <b>deps:</b> Bump mariadb in the docker-compose-images group</summary>

  > Bumps the docker-compose-images group with 1 update: mariadb.
  >
  >
  > Updates `mariadb` from 12 to 13
  >
  > ---
  > updated-dependencies:
  > - dependency-name: mariadb
  >   dependency-version: '13'
  >   dependency-type: direct:production
  >   update-type: version-update:semver-major
  >   dependency-group: docker-compose-images
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/661bbe545ce8fecc37b9fdb87846fe06814414a5"><code>661bbe5</code></a> <b>deps:</b> Bump league&#x2F;commonmark from 2.10.0 to 2.10.3</summary>

  > Bumps [league/commonmark](https://github.com/thephpleague/commonmark) from 2.10.0 to 2.10.3.
  > - [Release notes](https://github.com/thephpleague/commonmark/releases)
  > - [Changelog](https://github.com/thephpleague/commonmark/blob/2.10/CHANGELOG.md)
  > - [Commits](https://github.com/thephpleague/commonmark/compare/2.10.0...2.10.3)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: league/commonmark
  >   dependency-version: 2.10.3
  >   dependency-type: indirect
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/df2df73c01a81e5409dbd51538acb4b52ea29df7"><code>df2df73</code></a> <b>deps:</b> Bump https:&#x2F;&#x2F;github.com&#x2F;commit-check&#x2F;commit-check</summary>

  > Bumps the pre-commit-hooks group with 1 update: [https://github.com/commit-check/commit-check](https://github.com/commit-check/commit-check).
  >
  >
  > Updates `https://github.com/commit-check/commit-check` from v2.17.0 to 2.18.2
  > - [Release notes](https://github.com/commit-check/commit-check/releases)
  > - [Commits](https://github.com/commit-check/commit-check/compare/v2.17.0...v2.18.2)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: https://github.com/commit-check/commit-check
  >   dependency-version: 2.18.2
  >   dependency-type: direct:production
  >   dependency-group: pre-commit-hooks
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/8fb551fa130df9990a3fca76a0e5790b0eae86c9"><code>8fb551f</code></a> <b>deps:</b> Bump the composer-dependencies group with 6 updates</summary>

  > Bumps the composer-dependencies group with 6 updates:
  >
  > | Package | From | To |
  > | --- | --- | --- |
  > | [api-platform/laravel](https://github.com/api-platform/laravel) | `5.0.0` | `5.0.1` |
  > | [laravel/framework](https://github.com/laravel/framework) | `13.33.0` | `13.34.0` |
  > | [phpdocumentor/type-resolver](https://github.com/phpDocumentor/TypeResolver) | `2.0.0` | `2.1.0` |
  > | [fumeapp/modeltyper](https://github.com/fumeapp/modeltyper) | `3.13.0` | `3.14.0` |
  > | [laravel-lang/lang](https://github.com/Laravel-Lang/lang) | `15.36.0` | `15.37.1` |
  > | [laravel/boost](https://github.com/laravel/boost) | `2.9.1` | `2.10.0` |
  >
  >
  > Updates `api-platform/laravel` from 5.0.0 to 5.0.1
  > - [Commits](https://github.com/api-platform/laravel/compare/v5.0.0...v5.0.1)
  >
  > Updates `laravel/framework` from 13.33.0 to 13.34.0
  > - [Release notes](https://github.com/laravel/framework/releases)
  > - [Changelog](https://github.com/laravel/framework/blob/13.x/CHANGELOG.md)
  > - [Commits](https://github.com/laravel/framework/compare/v13.33.0...v13.34.0)
  >
  > Updates `phpdocumentor/type-resolver` from 2.0.0 to 2.1.0
  > - [Release notes](https://github.com/phpDocumentor/TypeResolver/releases)
  > - [Commits](https://github.com/phpDocumentor/TypeResolver/compare/2.0.0...2.1.0)
  >
  > Updates `fumeapp/modeltyper` from 3.13.0 to 3.14.0
  > - [Release notes](https://github.com/fumeapp/modeltyper/releases)
  > - [Commits](https://github.com/fumeapp/modeltyper/compare/v3.13.0...v3.14.0)
  >
  > Updates `laravel-lang/lang` from 15.36.0 to 15.37.1
  > - [Release notes](https://github.com/Laravel-Lang/lang/releases)
  > - [Commits](https://github.com/Laravel-Lang/lang/compare/15.36.0...15.37.1)
  >
  > Updates `laravel/boost` from 2.9.1 to 2.10.0
  > - [Release notes](https://github.com/laravel/boost/releases)
  > - [Changelog](https://github.com/laravel/boost/blob/main/CHANGELOG.md)
  > - [Commits](https://github.com/laravel/boost/compare/v2.9.1...v2.10.0)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: api-platform/laravel
  >   dependency-version: 5.0.1
  >   dependency-type: direct:production
  >   update-type: version-update:semver-patch
  >   dependency-group: composer-dependencies
  > - dependency-name: laravel/framework
  >   dependency-version: 13.34.0
  >   dependency-type: direct:production
  >   update-type: version-update:semver-minor
  >   dependency-group: composer-dependencies
  > - dependency-name: phpdocumentor/type-resolver
  >   dependency-version: 2.1.0
  >   dependency-type: direct:production
  >   update-type: version-update:semver-minor
  >   dependency-group: composer-dependencies
  > - dependency-name: fumeapp/modeltyper
  >   dependency-version: 3.14.0
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: composer-dependencies
  > - dependency-name: laravel-lang/lang
  >   dependency-version: 15.37.1
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: composer-dependencies
  > - dependency-name: laravel/boost
  >   dependency-version: 2.10.0
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: composer-dependencies
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/ea74957042ff4372d1043da9f03965d9ed5a439c"><code>ea74957</code></a> <b>deps-dev:</b> Bump the bun-dependencies group with 2 updates</summary>

  > Bumps the bun-dependencies group with 2 updates: [@types/node](https://github.com/DefinitelyTyped/DefinitelyTyped/tree/HEAD/types/node) and [vite](https://github.com/vitejs/vite/tree/HEAD/packages/vite).
  >
  >
  > Updates `@types/node` from 26.6.2 to 26.6.3
  > - [Release notes](https://github.com/DefinitelyTyped/DefinitelyTyped/releases)
  > - [Commits](https://github.com/DefinitelyTyped/DefinitelyTyped/commits/HEAD/types/node)
  >
  > Updates `vite` from 8.3.0 to 8.3.1
  > - [Release notes](https://github.com/vitejs/vite/releases)
  > - [Changelog](https://github.com/vitejs/vite/blob/main/packages/vite/CHANGELOG.md)
  > - [Commits](https://github.com/vitejs/vite/commits/v8.3.1/packages/vite)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: "@types/node"
  >   dependency-version: 26.6.3
  >   dependency-type: direct:development
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > - dependency-name: vite
  >   dependency-version: 8.3.1
  >   dependency-type: direct:development
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > ...

  </details>
- [`4b128cb`](https://github.com/gamerlogue/web/commit/4b128cb1d71d6a80bf45b89ed7f467fbe2220fbe) **vcs:** ✨ add commit message inspection profile for better formatting checks
- <details><summary><a href="https://github.com/gamerlogue/web/commit/22322c1061b0f97462d6b89fd7ae31284762f385"><code>22322c1</code></a> <b>mcpServer:</b> ✨ add auto-approve and review options</summary>

  > - Enabled auto-approval for agent edits to streamline the editing process.
  > - Added an option to show reviews in the editor for better visibility.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/257a9d89ce8ec5a5e14c485c00785a94d459b636"><code>257a9d8</code></a> 🔧 update project configuration to include additional test directories and vendor paths</summary>

  > - Added new test source folders for Feature and Unit tests
  > - Updated include paths for various vendor packages

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/d87638c4afef4a1e7c2945336a81113fff6f13ff"><code>d87638c</code></a> <b>deps:</b> Bump shivammathur&#x2F;setup-php (#36)</summary>

  > Bumps the github-actions group with 1 update: [shivammathur/setup-php](https://github.com/shivammathur/setup-php).
  >
  >
  > Updates `shivammathur/setup-php` from 2.37.2 to 2.40.0
  > - [Release notes](https://github.com/shivammathur/setup-php/releases)
  > - [Commits](https://github.com/shivammathur/setup-php/compare/f3e473d116dcccaddc5834248c87452386958240...eb7c497e18156a6bbabfef1d3a82760b9eda3962)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: shivammathur/setup-php
  >   dependency-version: 2.40.0
  >   dependency-type: direct:production
  >   update-type: version-update:semver-minor
  >   dependency-group: github-actions
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/e85cf5df6994ce0b7e84f7fa27f950bd7fa1d6b7"><code>e85cf5d</code></a> <b>deps:</b> Bump the composer-dependencies group across 1 directory with 11 updates</summary>

  > Bumps the composer-dependencies group with 11 updates in the / directory:
  >
  > | Package | From | To |
  > | --- | --- | --- |
  > | [api-platform/laravel](https://github.com/api-platform/laravel) | `5.0.1` | `5.0.3` |
  > | [inertiajs/inertia-laravel](https://github.com/inertiajs/inertia-laravel) | `3.4.0` | `3.5.1` |
  > | [laravel/framework](https://github.com/laravel/framework) | `13.34.0` | `13.37.0` |
  > | [laravel/horizon](https://github.com/laravel/horizon) | `5.50.0` | `5.50.1` |
  > | [laravel/octane](https://github.com/laravel/octane) | `2.20.0` | `2.21.0` |
  > | [laravel/telescope](https://github.com/laravel/telescope) | `5.25.0` | `5.26.0` |
  > | [larastan/larastan](https://github.com/larastan/larastan) | `3.12.2` | `3.13.0` |
  > | [laravel-lang/lang](https://github.com/Laravel-Lang/lang) | `15.37.1` | `15.37.4` |
  > | [laravel/boost](https://github.com/laravel/boost) | `2.10.0` | `2.10.3` |
  > | [laravel/sail](https://github.com/laravel/sail) | `1.68.0` | `1.69.0` |
  > | [pestphp/pest](https://github.com/pestphp/pest) | `5.2.1` | `5.3.2` |
  >
  >
  >
  > Updates `api-platform/laravel` from 5.0.1 to 5.0.3
  > - [Commits](https://github.com/api-platform/laravel/compare/v5.0.1...v5.0.3)
  >
  > Updates `inertiajs/inertia-laravel` from 3.4.0 to 3.5.1
  > - [Release notes](https://github.com/inertiajs/inertia-laravel/releases)
  > - [Changelog](https://github.com/inertiajs/inertia-laravel/blob/3.x/CHANGELOG.md)
  > - [Commits](https://github.com/inertiajs/inertia-laravel/compare/v3.4.0...v3.5.1)
  >
  > Updates `laravel/framework` from 13.34.0 to 13.37.0
  > - [Release notes](https://github.com/laravel/framework/releases)
  > - [Changelog](https://github.com/laravel/framework/blob/13.x/CHANGELOG.md)
  > - [Commits](https://github.com/laravel/framework/compare/v13.34.0...v13.37.0)
  >
  > Updates `laravel/horizon` from 5.50.0 to 5.50.1
  > - [Release notes](https://github.com/laravel/horizon/releases)
  > - [Changelog](https://github.com/laravel/horizon/blob/5.x/CHANGELOG.md)
  > - [Commits](https://github.com/laravel/horizon/compare/v5.50.0...v5.50.1)
  >
  > Updates `laravel/octane` from 2.20.0 to 2.21.0
  > - [Release notes](https://github.com/laravel/octane/releases)
  > - [Changelog](https://github.com/laravel/octane/blob/2.x/CHANGELOG.md)
  > - [Commits](https://github.com/laravel/octane/compare/v2.20.0...v2.21.0)
  >
  > Updates `laravel/telescope` from 5.25.0 to 5.26.0
  > - [Release notes](https://github.com/laravel/telescope/releases)
  > - [Changelog](https://github.com/laravel/telescope/blob/5.x/CHANGELOG.md)
  > - [Commits](https://github.com/laravel/telescope/compare/v5.25.0...v5.26.0)
  >
  > Updates `larastan/larastan` from 3.12.2 to 3.13.0
  > - [Release notes](https://github.com/larastan/larastan/releases)
  > - [Changelog](https://github.com/larastan/larastan/blob/3.x/RELEASE.md)
  > - [Commits](https://github.com/larastan/larastan/compare/v3.12.2...v3.13.0)
  >
  > Updates `laravel-lang/lang` from 15.37.1 to 15.37.4
  > - [Release notes](https://github.com/Laravel-Lang/lang/releases)
  > - [Commits](https://github.com/Laravel-Lang/lang/compare/15.37.1...15.37.4)
  >
  > Updates `laravel/boost` from 2.10.0 to 2.10.3
  > - [Release notes](https://github.com/laravel/boost/releases)
  > - [Changelog](https://github.com/laravel/boost/blob/main/CHANGELOG.md)
  > - [Commits](https://github.com/laravel/boost/compare/v2.10.0...v2.10.3)
  >
  > Updates `laravel/sail` from 1.68.0 to 1.69.0
  > - [Release notes](https://github.com/laravel/sail/releases)
  > - [Changelog](https://github.com/laravel/sail/blob/1.x/CHANGELOG.md)
  > - [Commits](https://github.com/laravel/sail/compare/v1.68.0...v1.69.0)
  >
  > Updates `pestphp/pest` from 5.2.1 to 5.3.2
  > - [Release notes](https://github.com/pestphp/pest/releases)
  > - [Changelog](https://github.com/pestphp/pest/blob/5.x/RELEASE.md)
  > - [Commits](https://github.com/pestphp/pest/compare/v5.2.1...v5.3.2)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: api-platform/laravel
  >   dependency-version: 5.0.3
  >   dependency-type: direct:production
  >   update-type: version-update:semver-patch
  >   dependency-group: composer-dependencies
  > - dependency-name: inertiajs/inertia-laravel
  >   dependency-version: 3.5.1
  >   dependency-type: direct:production
  >   update-type: version-update:semver-minor
  >   dependency-group: composer-dependencies
  > - dependency-name: laravel/framework
  >   dependency-version: 13.37.0
  >   dependency-type: direct:production
  >   update-type: version-update:semver-minor
  >   dependency-group: composer-dependencies
  > - dependency-name: laravel/horizon
  >   dependency-version: 5.50.1
  >   dependency-type: direct:production
  >   update-type: version-update:semver-patch
  >   dependency-group: composer-dependencies
  > - dependency-name: laravel/octane
  >   dependency-version: 2.21.0
  >   dependency-type: direct:production
  >   update-type: version-update:semver-minor
  >   dependency-group: composer-dependencies
  > - dependency-name: laravel/telescope
  >   dependency-version: 5.26.0
  >   dependency-type: direct:production
  >   update-type: version-update:semver-minor
  >   dependency-group: composer-dependencies
  > - dependency-name: larastan/larastan
  >   dependency-version: 3.13.0
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: composer-dependencies
  > - dependency-name: laravel-lang/lang
  >   dependency-version: 15.37.4
  >   dependency-type: direct:development
  >   update-type: version-update:semver-patch
  >   dependency-group: composer-dependencies
  > - dependency-name: laravel/boost
  >   dependency-version: 2.10.3
  >   dependency-type: direct:development
  >   update-type: version-update:semver-patch
  >   dependency-group: composer-dependencies
  > - dependency-name: laravel/sail
  >   dependency-version: 1.69.0
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: composer-dependencies
  > - dependency-name: pestphp/pest
  >   dependency-version: 5.3.2
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: composer-dependencies
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/bfae8349c0fcfcc0080cad1af1bceaa094231afc"><code>bfae834</code></a> <b>deps:</b> Bump the bun-dependencies group across 1 directory with 11 updates</summary>

  > Bumps the bun-dependencies group with 11 updates in the / directory:
  >
  > | Package | From | To |
  > | --- | --- | --- |
  > | [@inertiajs/vue3](https://github.com/inertiajs/inertia/tree/HEAD/packages/vue3) | `3.7.1` | `3.9.1` |
  > | [ts-pattern](https://github.com/gvergnaud/ts-pattern) | `5.9.0` | `5.9.1` |
  > | [vue](https://github.com/vuejs/core) | `3.5.43` | `3.5.44` |
  > | [vue-i18n](https://github.com/intlify/vue-i18n/tree/HEAD/packages/vue-i18n) | `11.4.12` | `11.4.14` |
  > | [@types/node](https://github.com/DefinitelyTyped/DefinitelyTyped/tree/HEAD/types/node) | `26.6.3` | `26.6.5` |
  > | [@vitejs/plugin-vue](https://github.com/vitejs/vite-plugin-vue/tree/HEAD/packages/plugin-vue) | `6.0.9` | `6.0.10` |
  > | [eslint](https://github.com/eslint/eslint) | `10.11.0` | `10.12.0` |
  > | [fontaine](https://github.com/unjs/fontaine/tree/HEAD/packages/fontaine) | `1.0.0` | `1.0.1` |
  > | [sass-embedded](https://github.com/sass/embedded-host-node) | `1.105.0` | `1.105.1` |
  > | [stylelint](https://github.com/stylelint/stylelint) | `17.15.0` | `17.16.0` |
  > | [vite](https://github.com/vitejs/vite/tree/HEAD/packages/vite) | `8.3.1` | `8.3.4` |
  >
  >
  >
  > Updates `@inertiajs/vue3` from 3.7.1 to 3.9.1
  > - [Release notes](https://github.com/inertiajs/inertia/releases)
  > - [Changelog](https://github.com/inertiajs/inertia/blob/3.x/CHANGELOG.md)
  > - [Commits](https://github.com/inertiajs/inertia/commits/v3.9.1/packages/vue3)
  >
  > Updates `ts-pattern` from 5.9.0 to 5.9.1
  > - [Release notes](https://github.com/gvergnaud/ts-pattern/releases)
  > - [Commits](https://github.com/gvergnaud/ts-pattern/compare/v5.9.0...v5.9.1)
  >
  > Updates `vue` from 3.5.43 to 3.5.44
  > - [Release notes](https://github.com/vuejs/core/releases)
  > - [Changelog](https://github.com/vuejs/core/blob/main/CHANGELOG.md)
  > - [Commits](https://github.com/vuejs/core/compare/v3.5.43...v3.5.44)
  >
  > Updates `vue-i18n` from 11.4.12 to 11.4.14
  > - [Release notes](https://github.com/intlify/vue-i18n/releases)
  > - [Changelog](https://github.com/intlify/vue-i18n/blob/v11.4.14/CHANGELOG.md)
  > - [Commits](https://github.com/intlify/vue-i18n/commits/v11.4.14/packages/vue-i18n)
  >
  > Updates `@types/node` from 26.6.3 to 26.6.5
  > - [Release notes](https://github.com/DefinitelyTyped/DefinitelyTyped/releases)
  > - [Commits](https://github.com/DefinitelyTyped/DefinitelyTyped/commits/HEAD/types/node)
  >
  > Updates `@vitejs/plugin-vue` from 6.0.9 to 6.0.10
  > - [Release notes](https://github.com/vitejs/vite-plugin-vue/releases)
  > - [Changelog](https://github.com/vitejs/vite-plugin-vue/blob/main/packages/plugin-vue/CHANGELOG.md)
  > - [Commits](https://github.com/vitejs/vite-plugin-vue/commits/plugin-vue@6.0.10/packages/plugin-vue)
  >
  > Updates `eslint` from 10.11.0 to 10.12.0
  > - [Release notes](https://github.com/eslint/eslint/releases)
  > - [Commits](https://github.com/eslint/eslint/compare/v10.11.0...v10.12.0)
  >
  > Updates `fontaine` from 1.0.0 to 1.0.1
  > - [Release notes](https://github.com/unjs/fontaine/releases)
  > - [Commits](https://github.com/unjs/fontaine/commits/fontaine@1.0.1/packages/fontaine)
  >
  > Updates `sass-embedded` from 1.105.0 to 1.105.1
  > - [Changelog](https://github.com/sass/embedded-host-node/blob/main/CHANGELOG.md)
  > - [Commits](https://github.com/sass/embedded-host-node/compare/1.105.0...1.105.1)
  >
  > Updates `stylelint` from 17.15.0 to 17.16.0
  > - [Release notes](https://github.com/stylelint/stylelint/releases)
  > - [Changelog](https://github.com/stylelint/stylelint/blob/main/CHANGELOG.md)
  > - [Commits](https://github.com/stylelint/stylelint/compare/17.15.0...17.16.0)
  >
  > Updates `vite` from 8.3.1 to 8.3.4
  > - [Release notes](https://github.com/vitejs/vite/releases)
  > - [Changelog](https://github.com/vitejs/vite/blob/main/packages/vite/CHANGELOG.md)
  > - [Commits](https://github.com/vitejs/vite/commits/v8.3.4/packages/vite)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: "@inertiajs/vue3"
  >   dependency-version: 3.9.1
  >   dependency-type: direct:production
  >   update-type: version-update:semver-minor
  >   dependency-group: bun-dependencies
  > - dependency-name: ts-pattern
  >   dependency-version: 5.9.1
  >   dependency-type: direct:production
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > - dependency-name: vue
  >   dependency-version: 3.5.44
  >   dependency-type: direct:production
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > - dependency-name: vue-i18n
  >   dependency-version: 11.4.14
  >   dependency-type: direct:production
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > - dependency-name: "@types/node"
  >   dependency-version: 26.6.5
  >   dependency-type: direct:development
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > - dependency-name: "@vitejs/plugin-vue"
  >   dependency-version: 6.0.10
  >   dependency-type: direct:development
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > - dependency-name: eslint
  >   dependency-version: 10.12.0
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: bun-dependencies
  > - dependency-name: fontaine
  >   dependency-version: 1.0.1
  >   dependency-type: direct:development
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > - dependency-name: sass-embedded
  >   dependency-version: 1.105.1
  >   dependency-type: direct:development
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > - dependency-name: stylelint
  >   dependency-version: 17.16.0
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: bun-dependencies
  > - dependency-name: vite
  >   dependency-version: 8.3.4
  >   dependency-type: direct:development
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/e3d5dd0a59e0abe6b1bc60afc2fad54d43add3c7"><code>e3d5dd0</code></a> <b>deps:</b> Bump https:&#x2F;&#x2F;github.com&#x2F;commit-check&#x2F;commit-check</summary>

  > Bumps the pre-commit-hooks group with 1 update: [https://github.com/commit-check/commit-check](https://github.com/commit-check/commit-check).
  >
  >
  > Updates `https://github.com/commit-check/commit-check` from v2.18.2 to 2.18.3
  > - [Release notes](https://github.com/commit-check/commit-check/releases)
  > - [Commits](https://github.com/commit-check/commit-check/compare/v2.18.2...v2.18.3)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: https://github.com/commit-check/commit-check
  >   dependency-version: 2.18.3
  >   dependency-type: direct:production
  >   dependency-group: pre-commit-hooks
  > ...

  </details>
- [`4e7a77c`](https://github.com/gamerlogue/web/commit/4e7a77c863412cc55972cfc61c9fd81e1d1d136a) **deps:** 🔄 update dependencies in composer.lock
- [`e99f01a`](https://github.com/gamerlogue/web/commit/e99f01a4ce900856a407d686a73f36090d2d73d5) **lang:** 🌐 update translations for environment file and password messages in 'en' and 'it'
- <details><summary><a href="https://github.com/gamerlogue/web/commit/6f15cec179dd5787e5cf8df4317467c17b5e4fb3"><code>6f15cec</code></a> 🔧 update project files to include new vendor paths in IDE settings</summary>

  > - Added include and exclude paths for `forxer/gravatar`, `forxer/laravel-gravatar`, and `symfony/polyfill-time` in `.idea/php.xml` and `.idea/gamerlogue_web.iml`.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/f3e54e2b936d460a822dac6738108ce5ca345ae8"><code>f3e54e2</code></a> <b>deps:</b> Bump taiki-e&#x2F;install-action (#41)</summary>

  > Bumps the github-actions group with 1 update: [taiki-e/install-action](https://github.com/taiki-e/install-action).
  >
  >
  > Updates `taiki-e/install-action` from 2.87.27 to 2.87.29
  > - [Release notes](https://github.com/taiki-e/install-action/releases)
  > - [Changelog](https://github.com/taiki-e/install-action/blob/main/CHANGELOG.md)
  > - [Commits](https://github.com/taiki-e/install-action/compare/ab6895351a88b908e96a4697860d4ffea5e57dbe...8cca0918f8471c33515202b73f56ab27f2bed283)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: taiki-e/install-action
  >   dependency-version: 2.87.29
  >   dependency-type: direct:production
  >   update-type: version-update:semver-patch
  >   dependency-group: github-actions
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/b8cef59d2a0f50e6a95daf00b0cbe705744e0290"><code>b8cef59</code></a> <b>deps:</b> Bump the bun-dependencies group with 7 updates</summary>

  > Bumps the bun-dependencies group with 7 updates:
  >
  > | Package | From | To |
  > | --- | --- | --- |
  > | [ts-pattern](https://github.com/gvergnaud/ts-pattern) | `5.9.1` | `5.9.2` |
  > | [vue-i18n](https://github.com/intlify/vue-i18n/tree/HEAD/packages/vue-i18n) | `11.4.14` | `11.4.16` |
  > | [@intlify/unplugin-vue-i18n](https://github.com/intlify/bundle-tools/tree/HEAD/packages/unplugin-vue-i18n) | `11.2.5` | `11.2.7` |
  > | [@laravel/vite-plugin-wayfinder](https://github.com/laravel/vite-plugin-wayfinder) | `0.1.10` | `0.1.11` |
  > | [@maicol07/eslint-config](https://github.com/maicol07/eslint-config) | `3.1.2` | `3.1.3` |
  > | [eslint](https://github.com/eslint/eslint) | `10.12.0` | `10.13.0` |
  > | [sass-embedded](https://github.com/sass/embedded-host-node) | `1.105.1` | `1.105.2` |
  >
  >
  > Updates `ts-pattern` from 5.9.1 to 5.9.2
  > - [Release notes](https://github.com/gvergnaud/ts-pattern/releases)
  > - [Commits](https://github.com/gvergnaud/ts-pattern/compare/v5.9.1...v5.9.2)
  >
  > Updates `vue-i18n` from 11.4.14 to 11.4.16
  > - [Release notes](https://github.com/intlify/vue-i18n/releases)
  > - [Changelog](https://github.com/intlify/vue-i18n/blob/v11.4.16/CHANGELOG.md)
  > - [Commits](https://github.com/intlify/vue-i18n/commits/v11.4.16/packages/vue-i18n)
  >
  > Updates `@intlify/unplugin-vue-i18n` from 11.2.5 to 11.2.7
  > - [Release notes](https://github.com/intlify/bundle-tools/releases)
  > - [Changelog](https://github.com/intlify/bundle-tools/blob/v11.2.7/CHANGELOG.md)
  > - [Commits](https://github.com/intlify/bundle-tools/commits/v11.2.7/packages/unplugin-vue-i18n)
  >
  > Updates `@laravel/vite-plugin-wayfinder` from 0.1.10 to 0.1.11
  > - [Release notes](https://github.com/laravel/vite-plugin-wayfinder/releases)
  > - [Changelog](https://github.com/laravel/vite-plugin-wayfinder/blob/main/CHANGELOG.md)
  > - [Commits](https://github.com/laravel/vite-plugin-wayfinder/compare/v0.1.10...v0.1.11)
  >
  > Updates `@maicol07/eslint-config` from 3.1.2 to 3.1.3
  > - [Commits](https://github.com/maicol07/eslint-config/compare/3.1.2...3.1.3)
  >
  > Updates `eslint` from 10.12.0 to 10.13.0
  > - [Release notes](https://github.com/eslint/eslint/releases)
  > - [Commits](https://github.com/eslint/eslint/compare/v10.12.0...v10.13.0)
  >
  > Updates `sass-embedded` from 1.105.1 to 1.105.2
  > - [Changelog](https://github.com/sass/embedded-host-node/blob/main/CHANGELOG.md)
  > - [Commits](https://github.com/sass/embedded-host-node/compare/1.105.1...1.105.2)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: ts-pattern
  >   dependency-version: 5.9.2
  >   dependency-type: direct:production
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > - dependency-name: vue-i18n
  >   dependency-version: 11.4.16
  >   dependency-type: direct:production
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > - dependency-name: "@intlify/unplugin-vue-i18n"
  >   dependency-version: 11.2.7
  >   dependency-type: direct:development
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > - dependency-name: "@laravel/vite-plugin-wayfinder"
  >   dependency-version: 0.1.11
  >   dependency-type: direct:development
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > - dependency-name: "@maicol07/eslint-config"
  >   dependency-version: 3.1.3
  >   dependency-type: direct:development
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > - dependency-name: eslint
  >   dependency-version: 10.13.0
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: bun-dependencies
  > - dependency-name: sass-embedded
  >   dependency-version: 1.105.2
  >   dependency-type: direct:development
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/b467928e33393af548dcc1201b2eae79e863d3c7"><code>b467928</code></a> <b>deps:</b> Bump https:&#x2F;&#x2F;github.com&#x2F;commit-check&#x2F;commit-check</summary>

  > Bumps the pre-commit-hooks group with 1 update: [https://github.com/commit-check/commit-check](https://github.com/commit-check/commit-check).
  >
  >
  > Updates `https://github.com/commit-check/commit-check` from v2.18.3 to 2.19.2
  > - [Release notes](https://github.com/commit-check/commit-check/releases)
  > - [Commits](https://github.com/commit-check/commit-check/compare/v2.18.3...v2.19.2)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: https://github.com/commit-check/commit-check
  >   dependency-version: 2.19.2
  >   dependency-type: direct:production
  >   dependency-group: pre-commit-hooks
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/3b0930b34ab950fd00e3adfff74501de27f36618"><code>3b0930b</code></a> <b>deps:</b> Bump taiki-e&#x2F;install-action (#44)</summary>

  > Bumps the github-actions group with 1 update: [taiki-e/install-action](https://github.com/taiki-e/install-action).
  >
  >
  > Updates `taiki-e/install-action` from 2.87.29 to 2.87.32
  > - [Release notes](https://github.com/taiki-e/install-action/releases)
  > - [Changelog](https://github.com/taiki-e/install-action/blob/main/CHANGELOG.md)
  > - [Commits](https://github.com/taiki-e/install-action/compare/8cca0918f8471c33515202b73f56ab27f2bed283...5488ac5a951645ce95062214902ac4b6bc1a1037)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: taiki-e/install-action
  >   dependency-version: 2.87.32
  >   dependency-type: direct:production
  >   update-type: version-update:semver-patch
  >   dependency-group: github-actions
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/dcfb1c3aad268d091fd8d815ba3f747847f2b20a"><code>dcfb1c3</code></a> <b>env:</b> 🔧 update IGDB proxy rate limit to 100</summary>

  > - Increased the default rate limit for the IGDB proxy to improve performance and accommodate higher traffic.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/607e039997a47147aa50fb66368e683f09effd74"><code>607e039</code></a> <b>deps:</b> Bump taiki-e&#x2F;install-action (#46)</summary>

  > Bumps the github-actions group with 1 update: [taiki-e/install-action](https://github.com/taiki-e/install-action).
  >
  >
  > Updates `taiki-e/install-action` from 2.87.32 to 2.90.0
  > - [Release notes](https://github.com/taiki-e/install-action/releases)
  > - [Changelog](https://github.com/taiki-e/install-action/blob/main/CHANGELOG.md)
  > - [Commits](https://github.com/taiki-e/install-action/compare/5488ac5a951645ce95062214902ac4b6bc1a1037...b80e2bb2635f28eb98b9fce1e2f0887e1535c6b2)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: taiki-e/install-action
  >   dependency-version: 2.90.0
  >   dependency-type: direct:production
  >   update-type: version-update:semver-minor
  >   dependency-group: github-actions
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/3e8b7600ee53ebd9c0a5a029a5dc6702a27f0b9b"><code>3e8b760</code></a> <b>deps:</b> Bump taiki-e&#x2F;install-action (#48)</summary>

  > Bumps the github-actions group with 1 update: [taiki-e/install-action](https://github.com/taiki-e/install-action).
  >
  >
  > Updates `taiki-e/install-action` from 2.90.0 to 2.90.3
  > - [Release notes](https://github.com/taiki-e/install-action/releases)
  > - [Changelog](https://github.com/taiki-e/install-action/blob/main/CHANGELOG.md)
  > - [Commits](https://github.com/taiki-e/install-action/compare/b80e2bb2635f28eb98b9fce1e2f0887e1535c6b2...cfdb7ed4ccc7c7dce37759eae89dc5674b469b39)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: taiki-e/install-action
  >   dependency-version: 2.90.3
  >   dependency-type: direct:production
  >   update-type: version-update:semver-patch
  >   dependency-group: github-actions
  > ...

  </details>
- [`68e04f8`](https://github.com/gamerlogue/web/commit/68e04f8c96694d0f0e18e1f4a3745a21b0b83bd3) **deps:** Update dependencies
- [`98ef940`](https://github.com/gamerlogue/web/commit/98ef940b8d0bd037864795f5993050b5b3fd8729) **deps:** ➕ add laravel-notification-channels/fcm
- [`535873b`](https://github.com/gamerlogue/web/commit/535873bfbfbb113413fb01203d6b827ff8e503b7) **ide:** 🔧 update PhpStorm vendor paths
- <details><summary><a href="https://github.com/gamerlogue/web/commit/d09f708fd7d9fd36522a4614eca717f06685aee6"><code>d09f708</code></a> <b>deps:</b> Bump taiki-e&#x2F;install-action (#53)</summary>

  > Bumps the github-actions group with 1 update: [taiki-e/install-action](https://github.com/taiki-e/install-action).
  >
  >
  > Updates `taiki-e/install-action` from 2.90.3 to 2.90.5
  > - [Release notes](https://github.com/taiki-e/install-action/releases)
  > - [Changelog](https://github.com/taiki-e/install-action/blob/main/CHANGELOG.md)
  > - [Commits](https://github.com/taiki-e/install-action/compare/cfdb7ed4ccc7c7dce37759eae89dc5674b469b39...ab49d3c64680143e184118bed66a46419fc15519)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: taiki-e/install-action
  >   dependency-version: 2.90.5
  >   dependency-type: direct:production
  >   update-type: version-update:semver-patch
  >   dependency-group: github-actions
  > ...

  </details>
- [`27e6024`](https://github.com/gamerlogue/web/commit/27e60244b38235b52c498cc28b6781a8dfe38478) **deps:** ⬆️ Upgrade dependencies
- <details><summary><a href="https://github.com/gamerlogue/web/commit/e518647d11cbe39d977dd93b12752f95dcc9ffff"><code>e518647</code></a> <b>deps:</b> ⬆️ upgrade Laravel-Lang to Mona 20.0-rc9</summary>

  > No stable 20.x is published yet. The transitive laravel-lang packages are
  > required at ^20.0@rc as well so minimum-stability can stay stable; drop them
  > and switch the rest to ^20.0 once 20.0 ships.
  >
  > LocaleData no longer exposes the enum: the middleware reads the canonical
  > codes straight from Locales::available(false).

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/1cea7e5a07544f0628775ef5a3db050bb8ab75a6"><code>1cea7e5</code></a> <b>lang:</b> 🌐 refresh translations with lang:update</summary>

  > The Mona dictionary reverts a few Italian strings to English (Register,
  > Showing, of, results, to, the error count and pagination links): those
  > keep their previous Italian values and will revert again on the next
  > lang:update until upstream translates them.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/4058646b5506da9c9ad0889be65157aba805172b"><code>4058646</code></a> <b>deps:</b> Bump the github-actions group with 7 updates</summary>

  > Bumps the github-actions group with 7 updates:
  >
  > | Package | From | To |
  > | --- | --- | --- |
  > | [maicol07/actions/.github/workflows/security.yml](https://github.com/maicol07/actions) | `1` | `2` |
  > | [maicol07/actions/.github/workflows/commit-lint.yml](https://github.com/maicol07/actions) | `1` | `2` |
  > | [maicol07/actions/.github/workflows/js.yml](https://github.com/maicol07/actions) | `1` | `2` |
  > | [maicol07/actions/.github/workflows/release.yml](https://github.com/maicol07/actions) | `1` | `2` |
  > | [maicol07/actions/.github/workflows/docker.yml](https://github.com/maicol07/actions) | `1` | `2` |
  > | [maicol07/actions/.github/workflows/portainer.yml](https://github.com/maicol07/actions) | `1` | `2` |
  > | [taiki-e/install-action](https://github.com/taiki-e/install-action) | `2.90.5` | `2.90.8` |
  >
  >
  > Updates `maicol07/actions/.github/workflows/security.yml` from 1 to 2
  > - [Release notes](https://github.com/maicol07/actions/releases)
  > - [Commits](https://github.com/maicol07/actions/compare/v1...v2)
  >
  > Updates `maicol07/actions/.github/workflows/commit-lint.yml` from 1 to 2
  > - [Release notes](https://github.com/maicol07/actions/releases)
  > - [Commits](https://github.com/maicol07/actions/compare/v1...v2)
  >
  > Updates `maicol07/actions/.github/workflows/js.yml` from 1 to 2
  > - [Release notes](https://github.com/maicol07/actions/releases)
  > - [Commits](https://github.com/maicol07/actions/compare/v1...v2)
  >
  > Updates `maicol07/actions/.github/workflows/release.yml` from 1 to 2
  > - [Release notes](https://github.com/maicol07/actions/releases)
  > - [Commits](https://github.com/maicol07/actions/compare/v1...v2)
  >
  > Updates `maicol07/actions/.github/workflows/docker.yml` from 1 to 2
  > - [Release notes](https://github.com/maicol07/actions/releases)
  > - [Commits](https://github.com/maicol07/actions/compare/v1...v2)
  >
  > Updates `maicol07/actions/.github/workflows/portainer.yml` from 1 to 2
  > - [Release notes](https://github.com/maicol07/actions/releases)
  > - [Commits](https://github.com/maicol07/actions/compare/v1...v2)
  >
  > Updates `taiki-e/install-action` from 2.90.5 to 2.90.8
  > - [Release notes](https://github.com/taiki-e/install-action/releases)
  > - [Changelog](https://github.com/taiki-e/install-action/blob/main/CHANGELOG.md)
  > - [Commits](https://github.com/taiki-e/install-action/compare/ab49d3c64680143e184118bed66a46419fc15519...fe3acb53a98b62c772db35de75ce0e4595e7ca8c)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: maicol07/actions/.github/workflows/security.yml
  >   dependency-version: '2'
  >   dependency-type: direct:production
  >   update-type: version-update:semver-major
  >   dependency-group: github-actions
  > - dependency-name: maicol07/actions/.github/workflows/commit-lint.yml
  >   dependency-version: '2'
  >   dependency-type: direct:production
  >   update-type: version-update:semver-major
  >   dependency-group: github-actions
  > - dependency-name: maicol07/actions/.github/workflows/js.yml
  >   dependency-version: '2'
  >   dependency-type: direct:production
  >   update-type: version-update:semver-major
  >   dependency-group: github-actions
  > - dependency-name: maicol07/actions/.github/workflows/release.yml
  >   dependency-version: '2'
  >   dependency-type: direct:production
  >   update-type: version-update:semver-major
  >   dependency-group: github-actions
  > - dependency-name: maicol07/actions/.github/workflows/docker.yml
  >   dependency-version: '2'
  >   dependency-type: direct:production
  >   update-type: version-update:semver-major
  >   dependency-group: github-actions
  > - dependency-name: maicol07/actions/.github/workflows/portainer.yml
  >   dependency-version: '2'
  >   dependency-type: direct:production
  >   update-type: version-update:semver-major
  >   dependency-group: github-actions
  > - dependency-name: taiki-e/install-action
  >   dependency-version: 2.90.8
  >   dependency-type: direct:production
  >   update-type: version-update:semver-patch
  >   dependency-group: github-actions
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/e73f25c2174f8fd38e0ce7c19b645e5399f873d8"><code>e73f25c</code></a> <b>deps:</b> Bump the bun-dependencies group with 3 updates</summary>

  > Bumps the bun-dependencies group with 3 updates: [@formkit/auto-animate](https://github.com/formkit/auto-animate), [@vueuse/core](https://github.com/vueuse/vueuse/tree/HEAD/packages/core) and [@types/node](https://github.com/DefinitelyTyped/DefinitelyTyped/tree/HEAD/types/node).
  >
  >
  > Updates `@formkit/auto-animate` from 0.10.2 to 0.11.0
  > - [Release notes](https://github.com/formkit/auto-animate/releases)
  > - [Commits](https://github.com/formkit/auto-animate/compare/v0.10.2...v0.11.0)
  >
  > Updates `@vueuse/core` from 15.0.0 to 15.1.0
  > - [Release notes](https://github.com/vueuse/vueuse/releases)
  > - [Commits](https://github.com/vueuse/vueuse/commits/v15.1.0/packages/core)
  >
  > Updates `@types/node` from 26.6.6 to 26.6.7
  > - [Release notes](https://github.com/DefinitelyTyped/DefinitelyTyped/releases)
  > - [Commits](https://github.com/DefinitelyTyped/DefinitelyTyped/commits/HEAD/types/node)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: "@formkit/auto-animate"
  >   dependency-version: 0.11.0
  >   dependency-type: direct:production
  >   update-type: version-update:semver-minor
  >   dependency-group: bun-dependencies
  > - dependency-name: "@vueuse/core"
  >   dependency-version: 15.1.0
  >   dependency-type: direct:production
  >   update-type: version-update:semver-minor
  >   dependency-group: bun-dependencies
  > - dependency-name: "@types/node"
  >   dependency-version: 26.6.7
  >   dependency-type: direct:development
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/25069a8c4ccc2d38be8fd46b0b65e4b3d8e47f85"><code>25069a8</code></a> <b>deps:</b> Bump the pre-commit-hooks group across 1 directory with 2 updates</summary>

  > Bumps the pre-commit-hooks group with 2 updates in the / directory: [https://github.com/betterleaks/betterleaks](https://github.com/betterleaks/betterleaks) and [https://github.com/commit-check/commit-check](https://github.com/commit-check/commit-check).
  >
  >
  > Updates `https://github.com/betterleaks/betterleaks` from v1.9.0 to 1.10.1
  > - [Release notes](https://github.com/betterleaks/betterleaks/releases)
  > - [Commits](https://github.com/betterleaks/betterleaks/compare/v1.9.0...v1.10.1)
  >
  > Updates `https://github.com/commit-check/commit-check` from v2.19.2 to 2.24.2
  > - [Release notes](https://github.com/commit-check/commit-check/releases)
  > - [Commits](https://github.com/commit-check/commit-check/compare/v2.19.2...v2.24.2)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: https://github.com/betterleaks/betterleaks
  >   dependency-version: 1.10.1
  >   dependency-type: direct:production
  >   dependency-group: pre-commit-hooks
  > - dependency-name: https://github.com/commit-check/commit-check
  >   dependency-version: 2.20.5
  >   dependency-type: direct:production
  >   dependency-group: pre-commit-hooks
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/65f50a6b99df44a78e75bd85f892336887ad83c7"><code>65f50a6</code></a> <b>deps:</b> ➕ add laravel&#x2F;reverb</summary>

  > WebSocket server for the event streaming. Its config is the package default, merged by
  > its service provider, so neither reverb.php nor broadcasting.php is published.

  </details>
- [`c8775da`](https://github.com/gamerlogue/web/commit/c8775dab873faba3aae0225353f62831b9749017) **idea:** 🔧 update the PhpStorm include paths for the new dependencies
- <details><summary><a href="https://github.com/gamerlogue/web/commit/3397289c52da3035812fd6fe0a2ef0bcce17de30"><code>3397289</code></a> <b>deps:</b> Bump taiki-e&#x2F;install-action (#59)</summary>

  > Bumps the github-actions group with 1 update: [taiki-e/install-action](https://github.com/taiki-e/install-action).
  >
  >
  > Updates `taiki-e/install-action` from 2.90.8 to 2.90.12
  > - [Release notes](https://github.com/taiki-e/install-action/releases)
  > - [Changelog](https://github.com/taiki-e/install-action/blob/main/CHANGELOG.md)
  > - [Commits](https://github.com/taiki-e/install-action/compare/fe3acb53a98b62c772db35de75ce0e4595e7ca8c...43dc658ea8a4fa76c68a84c0acd17c34169b6e2a)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: taiki-e/install-action
  >   dependency-version: 2.90.12
  >   dependency-type: direct:production
  >   update-type: version-update:semver-patch
  >   dependency-group: github-actions
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/7ad15e6b95eb8e2d0cca1f09778b0c3ddd2f47d6"><code>7ad15e6</code></a> <b>deps:</b> Bump https:&#x2F;&#x2F;github.com&#x2F;commit-check&#x2F;commit-check</summary>

  > Bumps the pre-commit-hooks group with 1 update: [https://github.com/commit-check/commit-check](https://github.com/commit-check/commit-check).
  >
  >
  > Updates `https://github.com/commit-check/commit-check` from v2.24.2 to 2.25.0
  > - [Release notes](https://github.com/commit-check/commit-check/releases)
  > - [Commits](https://github.com/commit-check/commit-check/compare/v2.24.2...v2.25.0)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: https://github.com/commit-check/commit-check
  >   dependency-version: 2.25.0
  >   dependency-type: direct:production
  >   dependency-group: pre-commit-hooks
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/aaa3c7c19eff408cb6ad19f7546a465f8e67e6bd"><code>aaa3c7c</code></a> <b>deps-dev:</b> Bump the bun-dependencies group across 1 directory with 5 updates</summary>

  > Bumps the bun-dependencies group with 5 updates in the / directory:
  >
  > | Package | From | To |
  > | --- | --- | --- |
  > | [@types/node](https://github.com/DefinitelyTyped/DefinitelyTyped/tree/HEAD/types/node) | `26.6.7` | `26.6.11` |
  > | [eslint](https://github.com/eslint/eslint) | `10.15.0` | `10.16.0` |
  > | [fontaine](https://github.com/made-in-common/fontaine/tree/HEAD/packages/fontaine) | `1.0.3` | `1.1.0` |
  > | [stylelint](https://github.com/stylelint/stylelint) | `18.1.0` | `18.2.0` |
  > | [vite](https://github.com/vitejs/vite/tree/HEAD/packages/vite) | `8.3.8` | `8.4.1` |
  >
  >
  >
  > Updates `@types/node` from 26.6.7 to 26.6.11
  > - [Release notes](https://github.com/DefinitelyTyped/DefinitelyTyped/releases)
  > - [Commits](https://github.com/DefinitelyTyped/DefinitelyTyped/commits/HEAD/types/node)
  >
  > Updates `eslint` from 10.15.0 to 10.16.0
  > - [Release notes](https://github.com/eslint/eslint/releases)
  > - [Commits](https://github.com/eslint/eslint/compare/v10.15.0...v10.16.0)
  >
  > Updates `fontaine` from 1.0.3 to 1.1.0
  > - [Release notes](https://github.com/made-in-common/fontaine/releases)
  > - [Commits](https://github.com/made-in-common/fontaine/commits/fontaine@1.1.0/packages/fontaine)
  >
  > Updates `stylelint` from 18.1.0 to 18.2.0
  > - [Release notes](https://github.com/stylelint/stylelint/releases)
  > - [Changelog](https://github.com/stylelint/stylelint/blob/main/CHANGELOG.md)
  > - [Commits](https://github.com/stylelint/stylelint/compare/18.1.0...18.2.0)
  >
  > Updates `vite` from 8.3.8 to 8.4.1
  > - [Release notes](https://github.com/vitejs/vite/releases)
  > - [Changelog](https://github.com/vitejs/vite/blob/main/packages/vite/CHANGELOG.md)
  > - [Commits](https://github.com/vitejs/vite/commits/v8.4.1/packages/vite)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: "@types/node"
  >   dependency-version: 26.6.11
  >   dependency-type: direct:development
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > - dependency-name: eslint
  >   dependency-version: 10.16.0
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: bun-dependencies
  > - dependency-name: fontaine
  >   dependency-version: 1.1.0
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: bun-dependencies
  > - dependency-name: stylelint
  >   dependency-version: 18.2.0
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: bun-dependencies
  > - dependency-name: vite
  >   dependency-version: 8.4.1
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: bun-dependencies
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/c946e3b3645e28a7916ac07c22efdd5c80b08741"><code>c946e3b</code></a> <b>deps:</b> ⬆️ update dependencies and fix the plural error translations</summary>

  > Regenerate composer.lock, add orchestra/sidekick to the PhpStorm include
  > paths and collapse the "(and :count more errors)" entries in en.json and
  > it.json to their plural form.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/01be9efdfbd6b79bfdc7f38caa0f51c523b1abcd"><code>01be9ef</code></a> <b>git:</b> 🔧 drop conflicting commit-check hook and ignore runtime dirs</summary>

  > Remove commit-check's check-message hook which rejects gitmoji prefixes (already handled by the local conventional-commit hook), and ignore Laravel runtime storage and bootstrap/cache directories in eslint.config.ts.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/c22ed04afa7a5c04544df7645feab92a31ce895a"><code>c22ed04</code></a> <b>deps:</b> Bump taiki-e&#x2F;install-action (#62)</summary>

  > Bumps the github-actions group with 1 update: [taiki-e/install-action](https://github.com/taiki-e/install-action).
  >
  >
  > Updates `taiki-e/install-action` from 2.90.12 to 2.90.17
  > - [Release notes](https://github.com/taiki-e/install-action/releases)
  > - [Changelog](https://github.com/taiki-e/install-action/blob/main/CHANGELOG.md)
  > - [Commits](https://github.com/taiki-e/install-action/compare/43dc658ea8a4fa76c68a84c0acd17c34169b6e2a...9f78f439ff4ba5688fff80825994fe9316579347)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: taiki-e/install-action
  >   dependency-version: 2.90.17
  >   dependency-type: direct:production
  >   update-type: version-update:semver-patch
  >   dependency-group: github-actions
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/e3f48dfb0fd86771cd1b3d010569429e44463a9c"><code>e3f48df</code></a> <b>deps:</b> Bump https:&#x2F;&#x2F;github.com&#x2F;commit-check&#x2F;commit-check</summary>

  > Bumps the pre-commit-hooks group with 1 update: [https://github.com/commit-check/commit-check](https://github.com/commit-check/commit-check).
  >
  >
  > Updates `https://github.com/commit-check/commit-check` from v2.25.0 to 2.26.2
  > - [Release notes](https://github.com/commit-check/commit-check/releases)
  > - [Commits](https://github.com/commit-check/commit-check/compare/v2.25.0...v2.26.2)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: https://github.com/commit-check/commit-check
  >   dependency-version: 2.26.2
  >   dependency-type: direct:production
  >   dependency-group: pre-commit-hooks
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/278f1d75a7b0dadab8946338e0122dd1af3b83ff"><code>278f1d7</code></a> <b>deps-dev:</b> Bump vite</summary>

  > Bumps the bun-dependencies group with 1 update: [vite](https://github.com/vitejs/vite/tree/HEAD/packages/vite).
  >
  >
  > Updates `vite` from 8.4.1 to 8.4.2
  > - [Release notes](https://github.com/vitejs/vite/releases)
  > - [Changelog](https://github.com/vitejs/vite/blob/main/packages/vite/CHANGELOG.md)
  > - [Commits](https://github.com/vitejs/vite/commits/v8.4.2/packages/vite)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: vite
  >   dependency-version: 8.4.2
  >   dependency-type: direct:development
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > ...

  </details>
- [`6ad3c2b`](https://github.com/gamerlogue/web/commit/6ad3c2b250d175b71e5a7cc599a4298d6fd7c04e) **docker:** 🐳 track floating serversideup/php 8.5 tag and ignore PHP bumps in Dependabot
- <details><summary><a href="https://github.com/gamerlogue/web/commit/481693d3dfb93eb275b45d0c04e0885d5df17d2f"><code>481693d</code></a> <b>deps:</b> Bump pgautoupgrade&#x2F;pgautoupgrade</summary>

  > Bumps the docker-compose-images group with 1 update: pgautoupgrade/pgautoupgrade.
  >
  >
  > Updates `pgautoupgrade/pgautoupgrade` from 18-alpine to 19-alpine
  >
  > ---
  > updated-dependencies:
  > - dependency-name: pgautoupgrade/pgautoupgrade
  >   dependency-version: 19-alpine
  >   dependency-type: direct:production
  >   dependency-group: docker-compose-images
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/4285dce1311980c0b11fb04cfd64b314eb597825"><code>4285dce</code></a> <b>deps:</b> Bump https:&#x2F;&#x2F;github.com&#x2F;commit-check&#x2F;commit-check</summary>

  > Bumps the pre-commit-hooks group with 1 update: [https://github.com/commit-check/commit-check](https://github.com/commit-check/commit-check).
  >
  >
  > Updates `https://github.com/commit-check/commit-check` from v2.26.2 to 2.27.0
  > - [Release notes](https://github.com/commit-check/commit-check/releases)
  > - [Commits](https://github.com/commit-check/commit-check/compare/v2.26.2...v2.27.0)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: https://github.com/commit-check/commit-check
  >   dependency-version: 2.27.0
  >   dependency-type: direct:production
  >   dependency-group: pre-commit-hooks
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/f77a722b3cf7149d6ed3f6984ee6101599ae0fb7"><code>f77a722</code></a> <b>deps:</b> Bump taiki-e&#x2F;install-action (#68)</summary>

  > Bumps the github-actions group with 1 update: [taiki-e/install-action](https://github.com/taiki-e/install-action).
  >
  >
  > Updates `taiki-e/install-action` from 2.90.17 to 2.91.1
  > - [Release notes](https://github.com/taiki-e/install-action/releases)
  > - [Changelog](https://github.com/taiki-e/install-action/blob/main/CHANGELOG.md)
  > - [Commits](https://github.com/taiki-e/install-action/compare/9f78f439ff4ba5688fff80825994fe9316579347...062d82859d20a0f57c83c675991076a8024f2d02)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: taiki-e/install-action
  >   dependency-version: 2.91.1
  >   dependency-type: direct:production
  >   update-type: version-update:semver-minor
  >   dependency-group: github-actions
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/757a8e7b62db938afc0f71575dbe865021b53e32"><code>757a8e7</code></a> <b>deps-dev:</b> Bump the bun-dependencies group with 5 updates</summary>

  > Bumps the bun-dependencies group with 5 updates:
  >
  > | Package | From | To |
  > | --- | --- | --- |
  > | [@types/node](https://github.com/DefinitelyTyped/DefinitelyTyped/tree/HEAD/types/node) | `26.6.11` | `26.6.12` |
  > | [eslint](https://github.com/eslint/eslint) | `10.16.0` | `10.17.0` |
  > | [fontaine](https://github.com/made-in-common/fontaine/tree/HEAD/packages/fontaine) | `1.1.0` | `1.1.1` |
  > | [sass-embedded](https://github.com/sass/embedded-host-node) | `1.108.2` | `1.109.0` |
  > | [vite](https://github.com/vitejs/vite/tree/HEAD/packages/vite) | `8.4.2` | `8.4.3` |
  >
  >
  > Updates `@types/node` from 26.6.11 to 26.6.12
  > - [Release notes](https://github.com/DefinitelyTyped/DefinitelyTyped/releases)
  > - [Commits](https://github.com/DefinitelyTyped/DefinitelyTyped/commits/HEAD/types/node)
  >
  > Updates `eslint` from 10.16.0 to 10.17.0
  > - [Release notes](https://github.com/eslint/eslint/releases)
  > - [Commits](https://github.com/eslint/eslint/compare/v10.16.0...v10.17.0)
  >
  > Updates `fontaine` from 1.1.0 to 1.1.1
  > - [Release notes](https://github.com/made-in-common/fontaine/releases)
  > - [Commits](https://github.com/made-in-common/fontaine/commits/fontaine@1.1.1/packages/fontaine)
  >
  > Updates `sass-embedded` from 1.108.2 to 1.109.0
  > - [Changelog](https://github.com/sass/embedded-host-node/blob/main/CHANGELOG.md)
  > - [Commits](https://github.com/sass/embedded-host-node/compare/1.108.2...1.109.0)
  >
  > Updates `vite` from 8.4.2 to 8.4.3
  > - [Release notes](https://github.com/vitejs/vite/releases)
  > - [Changelog](https://github.com/vitejs/vite/blob/main/packages/vite/CHANGELOG.md)
  > - [Commits](https://github.com/vitejs/vite/commits/v8.4.3/packages/vite)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: "@types/node"
  >   dependency-version: 26.6.12
  >   dependency-type: direct:development
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > - dependency-name: eslint
  >   dependency-version: 10.17.0
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: bun-dependencies
  > - dependency-name: fontaine
  >   dependency-version: 1.1.1
  >   dependency-type: direct:development
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > - dependency-name: sass-embedded
  >   dependency-version: 1.109.0
  >   dependency-type: direct:development
  >   update-type: version-update:semver-minor
  >   dependency-group: bun-dependencies
  > - dependency-name: vite
  >   dependency-version: 8.4.3
  >   dependency-type: direct:development
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > ...

  </details>
- [`d4a4ab5`](https://github.com/gamerlogue/web/commit/d4a4ab5f45283020cc980e6629068656d3664366) **deps:** ⬆️ update composer dependencies and lang files
- [`76ca1af`](https://github.com/gamerlogue/web/commit/76ca1af7f50cdf1fbdd9c3c29607d7209426622f) **deps:** ⬆️ bump richarddobron/blade-google-material-symbols-500 to ^0.51.0
- <details><summary><a href="https://github.com/gamerlogue/web/commit/a94fb0e5e608c0d217735ed5beb94aa9c3bf4911"><code>a94fb0e</code></a> <b>deps:</b> Bump taiki-e&#x2F;install-action (#72)</summary>

  > Bumps the github-actions group with 1 update: [taiki-e/install-action](https://github.com/taiki-e/install-action).
  >
  >
  > Updates `taiki-e/install-action` from 2.91.1 to 2.91.2
  > - [Release notes](https://github.com/taiki-e/install-action/releases)
  > - [Changelog](https://github.com/taiki-e/install-action/blob/main/CHANGELOG.md)
  > - [Commits](https://github.com/taiki-e/install-action/compare/062d82859d20a0f57c83c675991076a8024f2d02...796b71f44efba433c90f3fb578eeb2fc2e0c364c)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: taiki-e/install-action
  >   dependency-version: 2.91.2
  >   dependency-type: direct:production
  >   update-type: version-update:semver-patch
  >   dependency-group: github-actions
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/c2bccff5b005e2c307f4353a8bbcd59bcd3db7c5"><code>c2bccff</code></a> <b>deps:</b> ⬆️ update league&#x2F;commonmark to 2.11.1</summary>

  > Fixes GHSA-3jp3-hwvj-8g9p (memory exhaustion from crafted Markdown),
  > which made composer audit fail the CI.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/ca897624a4227cea84eaf2b24c243346bad36cdf"><code>ca89762</code></a> <b>deps-dev:</b> Bump vite</summary>

  > Bumps the bun-dependencies group with 1 update: [vite](https://github.com/vitejs/vite/tree/HEAD/packages/vite).
  >
  >
  > Updates `vite` from 8.4.3 to 8.4.4
  > - [Release notes](https://github.com/vitejs/vite/releases)
  > - [Changelog](https://github.com/vitejs/vite/blob/main/packages/vite/CHANGELOG.md)
  > - [Commits](https://github.com/vitejs/vite/commits/v8.4.4/packages/vite)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: vite
  >   dependency-version: 8.4.4
  >   dependency-type: direct:development
  >   update-type: version-update:semver-patch
  >   dependency-group: bun-dependencies
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/5e07a167a16422c81d5842d6a8706f09ca9ec045"><code>5e07a16</code></a> <b>deps:</b> Bump the pre-commit-hooks group with 2 updates</summary>

  > Bumps the pre-commit-hooks group with 2 updates: [https://github.com/betterleaks/betterleaks](https://github.com/betterleaks/betterleaks) and [https://github.com/commit-check/commit-check](https://github.com/commit-check/commit-check).
  >
  >
  > Updates `https://github.com/betterleaks/betterleaks` from v1.10.1 to 2.0.2
  > - [Release notes](https://github.com/betterleaks/betterleaks/releases)
  > - [Commits](https://github.com/betterleaks/betterleaks/compare/v1.10.1...v2.0.2)
  >
  > Updates `https://github.com/commit-check/commit-check` from v2.27.0 to 2.28.0
  > - [Release notes](https://github.com/commit-check/commit-check/releases)
  > - [Commits](https://github.com/commit-check/commit-check/compare/v2.27.0...v2.28.0)
  >
  > ---
  > updated-dependencies:
  > - dependency-name: https://github.com/betterleaks/betterleaks
  >   dependency-version: 2.0.2
  >   dependency-type: direct:production
  >   dependency-group: pre-commit-hooks
  > - dependency-name: https://github.com/commit-check/commit-check
  >   dependency-version: 2.28.0
  >   dependency-type: direct:production
  >   dependency-group: pre-commit-hooks
  > ...

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/e59dde942bc8f3342b33602048b2dce54f14db14"><code>e59dde9</code></a> <b>config:</b> 🔥 drop the config of packages no longer installed</summary>

  > typescriptable and localizator left composer.json, their config files and
  > the ignore rule for the generated typings did not.

  </details>
- <details><summary><a href="https://github.com/gamerlogue/web/commit/be4f459148e801dd9119dac8ed39e3fc5f765cf9"><code>be4f459</code></a> <b>deps:</b> ⬆️ update spomky-labs&#x2F;pki-framework to 1.7.0</summary>

  > Fixes GHSA-p4fv-3wh4-fgcj, which made composer audit fail the CI.

  </details>

### 🔀 Pull Requests

- [`9e93378`](https://github.com/gamerlogue/web/commit/9e933787abc254995969f624a3e9e683d82d9d39) Merge pull request #9 from gamerlogue/dependabot/github_actions/github-actions-132c9c4db3
- [`b0e096f`](https://github.com/gamerlogue/web/commit/b0e096f90547bf38387f4c0e5f82feda51f48ca6) Merge pull request #12 from gamerlogue/dependabot/pre_commit/pre-commit-hooks-c62041ce64
- [`c8063d3`](https://github.com/gamerlogue/web/commit/c8063d353c8e19d98c60edcce7b92b7fa7cd97e0) Merge pull request #11 from gamerlogue/dependabot/docker_compose/docker-compose-images-a1b5506db0
- [`0fb8ac7`](https://github.com/gamerlogue/web/commit/0fb8ac75c23434041da0e44ae87150477c4665c0) Merge pull request #15 from gamerlogue/dependabot/pre_commit/pre-commit-hooks-6101c9e4d7
- [`8a51bbf`](https://github.com/gamerlogue/web/commit/8a51bbfa9c362c4e5154699264b782c16579941a) Merge pull request #20 from gamerlogue/dependabot/bun/bun-dependencies-e05504b0e4
- [`2c86d8d`](https://github.com/gamerlogue/web/commit/2c86d8dc003b67c014861950294fe0e5f7b29f85) Merge pull request #21 from gamerlogue/dependabot/pre_commit/pre-commit-hooks-9077b8d074
- [`d01346e`](https://github.com/gamerlogue/web/commit/d01346efa9245c98efd55beba3e702e67690e3fa) Merge pull request #29 from gamerlogue/dependabot/bun/bun-dependencies-1b2c4440e2
- [`ae501a3`](https://github.com/gamerlogue/web/commit/ae501a31e6543264a498d50c45f4b9081d78df57) Merge pull request #22 from gamerlogue/dependabot/pre_commit/pre-commit-hooks-ee7afe7a9b
- [`367b7d0`](https://github.com/gamerlogue/web/commit/367b7d0dce1c65439a768b7545f90177b4300985) Merge pull request #28 from gamerlogue/dependabot/composer/composer-dependencies-b09f1f805c
- [`051fe8d`](https://github.com/gamerlogue/web/commit/051fe8d6e0216c0af4debb231590e60abc620220) Merge pull request #27 from gamerlogue/dependabot/docker_compose/docker-compose-images-05a7aa8077
- [`c9cacd8`](https://github.com/gamerlogue/web/commit/c9cacd80d82548771cfd5731920ff883f4bfd553) Merge pull request #30 from gamerlogue/dependabot/composer/league/commonmark-2.10.3
- [`add89f0`](https://github.com/gamerlogue/web/commit/add89f02fc1fddb1a05ba3f65ee466065f2aa17e) Merge pull request #31 from gamerlogue/dependabot/pre_commit/pre-commit-hooks-d1f85338cf
- [`8a43a5b`](https://github.com/gamerlogue/web/commit/8a43a5b7c2515e8531b4d4da05d7af7b5abdf92f) Merge pull request #32 from gamerlogue/dependabot/composer/composer-dependencies-865ae9ec70
- [`3977ecd`](https://github.com/gamerlogue/web/commit/3977ecdb081cac1b4a28cde07dde7a05f29e354d) Merge pull request #33 from gamerlogue/dependabot/bun/bun-dependencies-83bb08f1e0
- [`d762701`](https://github.com/gamerlogue/web/commit/d762701daf2041a37ef4b4a6dcc7a0904a4f8f8d) Merge pull request #38 from gamerlogue/dependabot/composer/composer-dependencies-e2fc297e84
- [`9420877`](https://github.com/gamerlogue/web/commit/942087719a53109a4465f2a84171722bfdc402aa) Merge pull request #39 from gamerlogue/dependabot/bun/bun-dependencies-46a72d5b50
- [`d25b61f`](https://github.com/gamerlogue/web/commit/d25b61fe339f21ac3943bf10abb874055c6ff73f) Merge pull request #37 from gamerlogue/dependabot/pre_commit/pre-commit-hooks-7fef37da5c
- [`88dc3f8`](https://github.com/gamerlogue/web/commit/88dc3f8004c68121a8028215ccc4d62db4d72ca0) Merge pull request #42 from gamerlogue/dependabot/bun/bun-dependencies-c1beb756c9
- [`2a02515`](https://github.com/gamerlogue/web/commit/2a02515b8b72bea8b81cdf7ef2e87a2d3a5a7e71) Merge pull request #40 from gamerlogue/dependabot/pre_commit/pre-commit-hooks-5a799eed95
- [`16e3929`](https://github.com/gamerlogue/web/commit/16e3929436267d7c71085a009b7b48131e4fae1d) Merge pull request #55 from gamerlogue/dependabot/github_actions/github-actions-5b4b861976
- [`b96a859`](https://github.com/gamerlogue/web/commit/b96a859b12bf01b7ffbe3176c7e750bd2ee73fc6) Merge pull request #54 from gamerlogue/dependabot/bun/bun-dependencies-320b92347b
- [`73b0eb7`](https://github.com/gamerlogue/web/commit/73b0eb764fce8b09eb7ba4b45bf11c04fcf1a54e) Merge pull request #50 from gamerlogue/dependabot/pre_commit/pre-commit-hooks-8dff27b487
- [`0524842`](https://github.com/gamerlogue/web/commit/0524842dcbcad1e126ad19dbb626be499a13c0ee) Merge pull request #58 from gamerlogue/dependabot/pre_commit/pre-commit-hooks-ca12aee5b9
- [`3cc6b80`](https://github.com/gamerlogue/web/commit/3cc6b805033ef3868147ec5286c59edb26441022) Merge pull request #61 from gamerlogue/dependabot/bun/bun-dependencies-beb6db14a8
- [`e632910`](https://github.com/gamerlogue/web/commit/e632910becea8892813a7920cb7b8ba8239374ae) Merge pull request #64 from gamerlogue/dependabot/pre_commit/pre-commit-hooks-505c300dde
- [`b5760ed`](https://github.com/gamerlogue/web/commit/b5760edefef261916384d19b1e9b287825768e18) Merge pull request #65 from gamerlogue/dependabot/bun/bun-dependencies-cfc9f19589
- [`9da5648`](https://github.com/gamerlogue/web/commit/9da5648aa31277a1235ec961f08ab4f73f36bd5d) Merge pull request #66 from gamerlogue/dependabot/docker_compose/docker-compose-images-8d653c5453
- [`4ff6b1c`](https://github.com/gamerlogue/web/commit/4ff6b1cc2f190d79c04b81223bd337dcaee32720) Merge pull request #67 from gamerlogue/dependabot/pre_commit/pre-commit-hooks-7d0fbc667b
- [`821e771`](https://github.com/gamerlogue/web/commit/821e771cfe31e9fcf54efa938dcb8d908fd3fe43) Merge pull request #69 from gamerlogue/dependabot/bun/bun-dependencies-26212bb65d
- [`86e3286`](https://github.com/gamerlogue/web/commit/86e32867b9e9d12891182dde529d50f8ada7070e) Merge pull request #71 from gamerlogue/dependabot/bun/bun-dependencies-ab4088e3aa
- [`3ea1619`](https://github.com/gamerlogue/web/commit/3ea16196c2b28fd50eecb7b43f0c708e13a93533) Merge pull request #70 from gamerlogue/dependabot/pre_commit/pre-commit-hooks-8fbdf179ed

