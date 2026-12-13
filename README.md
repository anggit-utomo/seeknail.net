# Seeknail

Internal local development foundation. This repository is currently limited to
M02.1 and synthetic-only work. It contains no provider integration or actual
market data.

## Requirements

- Docker Engine with Compose plugin
- PHP 8.5.13 and Composer 2 for local Composer commands
- ARM64 Linux containers for the bundled RoadRunner binary in this checkout

The dependency versions are pinned in `composer.json` and `composer.lock`. The
local Compose stack pins PHP, PostgreSQL and Caddy images by official image
digest.

## Local setup

1. Create the ignored local environment file:

   ```sh
   cp .env.example .env
   ```

2. Replace `DB_PASSWORD` with a random local-only value. Generate an
   `ENCRYPTION_KEY` as base64-encoded 32 random bytes, for example:

   ```sh
   php -r 'echo base64_encode(random_bytes(32)), PHP_EOL;'
   ```

   Keep `.env` private. It is ignored by Git. These credentials are for this
   local synthetic database only; do not reuse them elsewhere.

3. Resolve the committed lockfile on the expected PHP platform:

   ```sh
   composer install
   composer check-platform-reqs
   ```

4. Install the pinned Linux ARM64 RoadRunner binary when it is not present:

   ```sh
   mkdir -p .runtime
   vendor/bin/rr get-binary --no-config --no-interaction \
     --filter=3.4.0 --os=linux --arch=arm64 --location=.runtime
   ```

   The binary is ignored by Git and copied into the local app image at build
   time. Do not substitute a different binary version or architecture.

5. Start the loopback-only local stack:

   ```sh
   docker compose up -d --build
   ```

   Caddy is reachable at `http://localhost:8080`; RoadRunner and PostgreSQL
   have no published host ports. The app and database are attached only to
   internal Docker networks with no external route. Caddy alone joins the
   loopback-published ingress network; no TLS certificate or public ingress is
   configured. No provider credentials or provider transport are configured.

6. Check liveness, database readiness, and tests:

   ```sh
   curl --fail http://localhost:8080/health/live
   curl --fail http://localhost:8080/health/ready
   composer test
   ```

   Health responses disclose only generic state. Readiness executes `SELECT 1`
   against the local PostgreSQL service; it performs no provider requests.

## Stop and reset

Stop containers while preserving the synthetic database volume:

```sh
docker compose down
```

To deliberately erase the local synthetic database, run
`docker compose down --volumes`. This deletes the Compose-managed PostgreSQL
volume and cannot be undone. No production or provider data belongs in this
stack.

## Scope boundary

Do not add provider credentials, live Equticks calls, actual market data,
production connections, product features, or M02.2 work here. M01.3 remains
paused at 4/50; provider, licensing, legal, and release gates are unchanged.
