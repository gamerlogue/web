# Deployment decisions

The decisions taken on this template's Docker/Compose/Vite setup, each with its reason, its price and the
evidence behind it. The point is to avoid relitigating the same questions in six months, and to know what
breaks if you change them.

Every claim marked *Verified* was established by running the thing in the real image, not by reading the
source. Where a number of runs is given, it is because the behaviour turned out to be a race and a single
run was misleading.

---

## Architecture

### We use the image's Caddyfile, not Octane's stub
`--caddyfile=/etc/frankenphp/Caddyfile`, both in `compose.prod.yaml` and in `start-container-dev.sh`.

**Why**: that Caddyfile ships `trusted_proxies static` with the Docker/private/loopback ranges plus
Cloudflare's, `client_ip_headers CF-Connecting-IP X-Forwarded-For`, `import performance`,
`import security`, `encode zstd br gzip` and the healthcheck endpoint with `log_skip`. Octane's stub has
none of that: without `trusted_proxies`, behind a proxy Laravel sees the proxy's IP instead of the
client's. It also means dev and prod share the same configuration, which rules out a class of bugs that
only show up in production.

**Consequence**: `octane:start` sets `LARAVEL_OCTANE=1`, and the image's Caddyfile (serversideup/php v5)
switches to Octane mode on it: it generates the `worker { }` block itself (`public/frankenphp-worker.php`,
plus Octane's `num` and `watch` directives inside it), routes requests to the worker, and takes the admin
API address from Octane's `--admin-host`/`--admin-port`. So **do not define a worker in
`FRANKENPHP_CONFIG`**: FrankenPHP refuses to start with `global workers must not have duplicate
filenames`. Under Octane the image also ignores `CADDY_ADMIN` and `CADDY_GLOBAL_OPTIONS` (Octane sets the
latter for its own stub) and Octane overwrites `CADDY_SERVER_EXTRA_DIRECTIVES` (Mercure config). That is
why `deployment/global.caddyfile` and `deployment/site.caddyfile` are symlinked into
`/etc/frankenphp/caddyfile-global.d/` and `caddyfile-server.d/`, which the image imports by glob.

**Where they are set**: in the `Dockerfile`, so Kubernetes, which never reads the compose files, gets
them too. The `prod` stage's `CMD` is the same `octane:start` as `compose.prod.yaml`.

### Vite runs in plaintext behind Caddy, on the same public port
Vite listens on `127.0.0.1:5174` without TLS; Caddy terminates TLS on 5173 and proxies to it
(`deployment/dev/vite.caddyfile`).

**Why**: when Vite handles TLS itself, Vite 8 builds the dev server with `node:http2.createSecureServer`
(hard-coded in `resolveHttpServer`, with no opt-out) and the HTTP/1.1 `Upgrade` of the WebSocket
handshake never reaches its listener, so HMR gets a 403 on every attempt.

*Verified*, with `websocat --protocol vite-hmr --origin https://<host>`:

| Setup | Result |
|---|---|
| isolated, `server.https` set, WS on the dev server port | `403 Forbidden` |
| isolated, no `server.https`, WS on the same port | `{"type":"connected"}` |
| isolated, `server.ws.port = 24678` (dedicated HMR port) | `{"type":"connected"}` |
| **adopted**: Vite plaintext on 5174 + Caddy TLS on 5173 | `{"type":"connected"}` |

On the same TLS port, HTTP/2 requests answer 200 while HTTP/1.x requests answer 403, including the WS
handshake, and including the `vite-ping` subprotocol, which in Vite's `shouldHandle` bypasses both the
host check and the token check. If even `vite-ping` is refused, Vite's own code was never reached: it is
neither the token nor `allowedHosts`.

The dedicated-port variant works because of `createWebSocketServer`:
`const wsServer = wsCustomServer || (!wsPort || wsPort === config.server.port) && server;`, with
`ws.port ≠ server.port` Vite spins up a separate server through `node:https.createServer` (HTTP/1.1),
where the upgrade works. We preferred the reverse proxy so as not to publish a second port.

**Consequence**: the Caddy site block **must not carry any `tls` directive**. *Verified* with an empty
`XDG_DATA_HOME`, i.e. simulating a brand new project's first boot, the normal case for a template:

| Variant | Result |
|---|---|
| `tls <crt> <key>` pointing at Caddy's own certificates | ❌ `open …/<host>.crt: no such file or directory` → **Caddy does not start at all** |
| `tls internal` | ❌ `hostname appears in more than one automation policy, making certificate management ambiguous` |
| **no `tls` directive** | ✅ `certificate obtained successfully {"issuer":"local"}` from empty volumes, handshake OK |

With `CADDY_AUTO_HTTPS=on` (set by the `dev` stage) the block inherits the main site's automation policy,
so Caddy issues the certificate on the fly from its internal CA.

**Worth knowing when debugging HMR**: the client's `directSocketHost` stays on the internal port, 5174.
That is only the *fallback* URL; the primary one is `ws.host:clientPort`, i.e. 5173, and it works. An HMR
error message naming 5174 is the fallback, not the cause.

### PHP hot reload uses Octane's `--watch`, with a narrowed list
`start-container-dev.sh` passes `--watch` when `WEBSERVER` ends in `-watch`. Octane turns `octane.watch`
into `watch` directives, and the v5 Caddyfile places them inside the Octane `worker { }` block (the old
fork placed them under `frankenphp { }`, where `watch` is invalid, so the script used to build the
worker block by hand).

**`octane.watch` in `config/octane.php` deviates from Laravel's default on purpose**, and neither change
is optional:

- **no single file paths**: a `watch <file>` segfaults FrankenPHP (SIGSEGV, exit 139) when the watcher
  restarts the workers while they are still booting. Twelve runs of the real dev script
  (`octane:start` + `bun dev` under `concurrently`):

  | `watch` list | Runs | Crashes |
  |---|---|---|
  | contains `composer.lock` and/or `.env` (file paths) | 6 | **5** |
  | only `<dir>/**/*.php` patterns | 6 | **0** |

  It is a race, not a deterministic failure, so do not conclude anything from a single clean run;
- **directories narrowed to PHP files**, otherwise the `resources/ts` rewrites done by Vite/wayfinder and
  the `bootstrap/cache` ones done by Laravel cause a reload storm.

Side effect: no automatic reload on `composer.lock` and `.env`, which need manual intervention anyway
(`config:clear` after an `.env` change).

*Verified* on v5: the adapted config has a single worker with the 8 patterns; writing a file under
`routes/` logs `filesystem changes detected` and the app keeps answering 200.

---

## Build

### Throwaway SQLite database during the build
The `prod-base` stage creates a temporary `database/database.sqlite` file, runs `migrate --force`,
`package:discover`, `vendor:publish --tag=api-platform-assets`, and `api-platform:metadata:dump`, then
deletes the SQLite file in the same `RUN` layer.

**Why**: API Platform derives its routes from Eloquent metadata read from the database schema; without
a schema, item operations lose their `{id}` route parameters. Dumping the metadata into the image lets
production workers boot without introspecting PostgreSQL on every start.

**Consequence**: migrations must remain SQLite-compatible (guard Postgres-only statements with
`DB::getDriverName()`), no dummy database file survives into the final layer, and runtime config/route/view
caches are still built at boot via `AUTORUN_ENABLED=true` on the web container only (`AUTORUN_ENABLED=false`
on `task`, `horizon`, and `reverb`).

### `opcache.validate_timestamps` stays at 1, in production too
**Why**: in Octane worker mode `include`s happen once per worker lifetime, not per request, so the cost is
roughly one `stat()` per file, once, unlike PHP-FPM, where it would be per request. In exchange it lets
you edit a file inside a production container and see the effect after an `octane:reload`, without
recreating the container. serversideup/php v5 defaults to 0, hence the explicit
`PHP_OPCACHE_VALIDATE_TIMESTAMPS=1` in the `base` stage.

### JIT in production only
`PHP_OPCACHE_JIT=tracing` + `PHP_OPCACHE_JIT_BUFFER_SIZE=64M` in the `prod-base` stage, not in `base`.

**Why**: the base image default is `JIT_BUFFER_SIZE=0`, which keeps the JIT **off** even with
`PHP_OPCACHE_JIT=1`, *verified* with `php -i`. The buffer has to be set, otherwise it is a configuration
that looks enabled and isn't. In dev, with Xdebug loaded, the JIT is counterproductive anyway.

---

## Observability

### Logs to file **and** to stdout
`deployment/global.caddyfile` writes the runtime log to `/var/log/frankenphp/frankenphp.log` (access
entries excluded) and the access log to `access.log`, both with `roll_size`/`roll_keep`, in every stage.
The site's `access` logger in `deployment/site.caddyfile` goes to `CADDY_ACCESS_LOG_OUTPUT`: `stdout` in
the prod stage, discarded elsewhere; the file copy is a global logger subscribed to its namespace,
because a site keeps a single access logger.

**Why the rotation**: Docker does not rotate files inside the container; `logging: json-file` with
`max-size` only covers stdout.

**Why two distinct logger names** (`file` and `access`): with the same name one of the two is silently
dropped, *verified*, only `access.log` was being written.

**Why stdout as well**: in the global block of the image's Caddyfile an unnamed logger is rejected
(`duplicate global log option for: default`, since the image already imports one), so the default logger
stays on stderr and the runtime logs end up in both places. That is not a flaw: it is the only copy that
survives a redeploy, see the accepted risks.

`/var/log/frankenphp` is created and chowned in the `Dockerfile`, and chowned **again** in the `dev` stage
after `docker-php-serversideup-set-id`, which changes www-data's uid and would otherwise leave the
directory owned by an orphan uid.

### `FORCE_COLOR=1` instead of `unbuffer`
Coloured output used to come from wrapping commands in `unbuffer`, which fakes a pty so that the tools'
"am I on a terminal?" check passes. The cost was that PID 1 became `tclsh`: `/usr/bin/unbuffer` is an
expect script with no signal handlers, so on `docker stop` SIGTERM killed `tclsh`, the pty closed and
Octane got **SIGHUP** instead: no graceful shutdown, in-flight requests cut on every deploy, and no
zombie reaping either.

Every tool involved can be told to colour explicitly instead. *Verified* in the image, output piped to a
file:

| Tool | No pty | With `FORCE_COLOR=1` |
|---|---|---|
| artisan / Symfony Console | no colours | ✅ (`--ansi` works too) |
| `concurrently` prefixes | no colours | ✅ |
| Vite (`bun dev`) | no colours | ✅ |

`FORCE_COLOR=1` is set as an `ENV` in the Dockerfile's `base` stage, so it covers all three plus the
services whose `command` runs straight in its own container: `task`, `horizon`, `reverb` and the
production `laravel` never go through the dev script. Symfony reads it in `Output/StreamOutput.php`, so
it applies to every artisan command without touching them one by one.

The off switch is **`NO_COLOR=1`, not `FORCE_COLOR=0`**, *verified*: Symfony only looks at the first
character of the value, so `0` still reads as enabled. Set `NO_COLOR=1` on a service if a log collector
ever chokes on the ANSI escapes.

The flushing half of `unbuffer`'s name was never needed here: PHP CLI runs with `implicit_flush=On` and
`output_buffering=0`, *verified*: a script that prints, sleeps 4s and prints again has its first line in
the pipe after 2s.

**Consequence**: in production the commands are plain `["php", "artisan", …]`, so `php` is PID 1, gets
SIGTERM directly and Octane drains gracefully. In dev the script ends with `exec bunx concurrently`, which
becomes PID 1 and forwards SIGHUP/SIGINT/SIGTERM to its children.

---

## Security

### Baseline security headers in `deployment/site.caddyfile`
`X-Content-Type-Options: nosniff`, `?X-Frame-Options: SAMEORIGIN`,
`?Referrer-Policy: strict-origin-when-cross-origin`, and a restrictive `Permissions-Policy` are set at
the Caddy layer. Using the `?` prefix ensures stricter per-route headers set by Laravel (such as
`X-Frame-Options: DENY` and `Referrer-Policy: no-referrer` on auth callback/token routes) are preserved.

### Service ports are published in dev only
PostgreSQL, Redis, 443 and Caddy's admin API live in `compose.yaml`. `compose.common.yaml` (which
`compose.prod.yaml` also extends) publishes only the application port.

Beware when editing `compose.prod.yaml`: `depends_on` in short form **wins over** the long form inherited
through `extends`, silently downgrading `service_healthy` to `service_started`. Check with
`docker compose config` after touching it.

### The admin API listens on loopback
Caddy's admin API accepts `POST /load` with an arbitrary configuration, which is a full server takeover,
so it must not bind on every interface. Under Octane the image takes the address from Octane's
`--admin-host` (default `localhost`) and `--admin-port`, not from `CADDY_ADMIN` (*verified* on the
adapted config: `"admin":{"listen":"localhost:2019"}`). `CADDY_ADMIN="localhost:2019"` stays in the
`Dockerfile` because `start-container-dev.sh` extracts the port from it with `awk -F:`.

### `cap_drop: [ALL]` on pgsql and redis, not on laravel
On redis adding back `CHOWN`, `SETUID`, `SETGID` and `DAC_OVERRIDE` is enough. pgsql also needs `FOWNER`
(the entrypoint `chmod`s the data and socket directories) and `KILL` (pgautoupgrade's root wrapper
forwards SIGTERM to the postgres-owned server: without it `docker stop` ends in SIGKILL). *Verified*: both
come up healthy from a clean volume, database init and a 16 → 18 upgrade included, and pgsql stops cleanly. On the `laravel`
service it is not: FrankenPHP binds port 80, so it would need `CAP_NET_BIND_SERVICE` plus the capabilities
the entrypoint uses as root before dropping to `www-data`: a six-entry list that breaks on the first base
image update. `no-new-privileges`, enabled on every service, already closes the main privilege escalation
path.

### The application user is the PostgreSQL superuser
The image creates `POSTGRES_USER` as superuser, with no separate root account. A restricted application
role would need an init script; where it matters (production on Kubernetes) the database is RDS anyway.

### `env_file: .env` only where it is needed
Not on `pgsql` and `redis`. It would inject `APP_KEY`, SMTP credentials and API tokens into containers
that have no use for them (readable via `docker inspect` and `/proc/1/environ`) and it does not help
`${…}` interpolation anyway, which Compose resolves from the project directory's `.env`.

### log-viewer stays installed in production
It is fail-closed on its own: with `require_auth_in_production` (default `true`), in production and with
neither a `viewLogViewer` gate nor an auth callback, `AuthorizeLogViewer` calls `abort(403)`. If you ever
do want it in production, the gate has to be defined explicitly.

---

## Accepted risks

Known and deliberate. Each one has a price, written down here so that it stays a choice and does not
become a surprise.

### No volume for `/var/log/frankenphp`
The log files live in the container layer and disappear on every `docker compose up --force-recreate`.
The stdout copy, with `json-file` rotation, is the one that survives.

### Redis without a password
In dev the port is published on `0.0.0.0`, so Redis is reachable from the local network with no
authentication: the container says so in its own logs. In production the password is set by CI at deploy
time.

### Unpinned images
`axllent/mailpit:latest` (dev only): we want automatic updates. The PHP base image is release-pinned
(`8.5-frankenphp-alpine-vX.Y.Z`) and bumped by Renovate. Redis (`redis:8-alpine`) and PostgreSQL
(`pgautoupgrade/pgautoupgrade:18-alpine`) are pinned to their major versions; for PostgreSQL, Renovate
proposes the bump and the image runs `pg_upgrade` on the existing data directory at the first start of
the new major.

### Development tooling in the `base` stage
`vim`, `fish`, `git`, `postgresql18-client`, `micro`, `nss-tools`, `xh`, `wget` and `iputils` sit in `base` and
are therefore inherited by `prod`, because debugging in production does happen. The price is image size
and attack surface: an attacker who gets code execution finds a DB client and network tools ready to use.
`unzip` is genuinely needed, for Composer. `expect` used to be, for `unbuffer`, and was dropped once
`FORCE_COLOR` replaced it, after verifying that nothing in the image or the repo invokes `unbuffer` and
that `apk info --rdepends expect` lists no dependent package.

### No resource limits in the compose files
They depend on the host, so they are set per deployment. If you do add them: `--workers=auto` reads the
**host's** CPU count, not the cgroup limit, so it must be paired with an explicit `OCTANE_WORKERS`,
otherwise you get N workers fighting over a fraction of a CPU. It costs memory too, one copy of the app
per worker: *measured* on a 24-CPU host, `auto` put FrankenPHP at 830 MiB, `--workers=2` at 191 MiB, which
is why dev passes `--workers=2` (`EXTRA_OCTANE_FLAGS` in `compose.yaml`). A numeric value works with the
image's Caddyfile (*verified* on v5.1.2 with the production `octane:start` command: `num` lands inside the
`worker {}` block). Redis is split into two roles: `redis` (queues, sessions, Horizon, Reverb) runs with
`--maxmemory-policy noeviction` so jobs and sessions are never silently evicted, while `redis-cache`
(ephemeral application cache) runs with `--save ""` and `--maxmemory-policy allkeys-lru`. Horizon is the
active queue supervisor in both dev and prod (`stop_grace_period: 70s`, `terminationGracePeriodSeconds: 70`
in Helm) so in-flight jobs finish before SIGKILL.

---

## Looks wrong, isn't

Things that read like bugs and have already been checked. Please do not "fix" them without re-measuring.

| Apparent problem | Why it is fine |
|---|---|
| Healthchecks specify only `start_period`, no `interval`/`retries` | Compose **merges** with the image's `HEALTHCHECK`. Verified on a running container: `Interval:10s Timeout:3s StartInterval:3s Retries:3` all come from the image |
| log-viewer assets are never published in the image | v3.24.2 inlines them in the `@else` branch of its `index.blade.php`, and marks `assetsAreCurrent()` as `@deprecated` ("Publishing assets is no longer required") |
| `opcache.validate_timestamps` is 1 in production | See the Build section: in worker mode the cost is about one `stat()` per file, once, not per request |
| `bootstrap/cache` looks missing from `.dockerignore` | It is there, further down the file, as `bootstrap/cache/**/*` |
| The `CADDY_*` variables look unused | True only of Octane's stub. `/etc/frankenphp/Caddyfile`, which is the one in use, references all of them |
| `EXPOSE 80` without 2019 in the prod stage | Deliberate: the admin API is on loopback and no compose file publishes it |

### How to test the HMR WebSocket without wasting a day
**Any WebSocket test without `--protocol vite-hmr` is invalid.** Vite's `hmrServerWsListener` only handles
the upgrade if `sec-websocket-protocol` is `vite-hmr` or `vite-ping` **and** `pathname === config.base`;
anything else is dropped before any check and answers 403 for the wrong reason. Likewise `busybox wget`
speaks HTTP/1.0 and gets a 403 from Vite's TLS dev server regardless of configuration: a probe artifact,
not a finding. The command that gives a straight answer, from inside the container:

```sh
TOK=$(xh --verify=no -b GET "https://$SERVER_NAME:5173/@vite/client" | grep -aoE 'wsToken ?= ?"[^"]+"' | sed 's/.*"\(.*\)"/\1/')
websocat -k --protocol vite-hmr --origin "https://$SERVER_NAME" "wss://$SERVER_NAME:5173/?token=$TOK"
```

`{"type":"connected"}` means the whole chain is healthy and the problem, if any, is in the browser.

Two more probe traps worth remembering: `pgrep -f "<pattern>"` also matches the shell running the
command, so reading `/proc/<pid>/environ` that way can silently show you the shell's environment instead
of the server's; match on `/proc/*/comm` instead; and inside the container the Caddy local CA is not in
the system trust store, so any TLS client needs `-k`/`--verify=no` or it fails for reasons unrelated to
what you are testing.
