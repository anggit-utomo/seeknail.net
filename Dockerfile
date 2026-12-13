FROM php:8.5.13-cli-bookworm@sha256:7594f2ba7a3bfef73dbf26d92b26d7247165a46040dc1950f015a9beb1242ccf

RUN apt-get update \
    && apt-get install --yes --no-install-recommends \
        libpq-dev=15.20-0+deb12u1 \
        libpq5=15.20-0+deb12u1 \
        libssl-dev=3.0.22-1~deb12u2 \
    && apt-mark manual libpq5 \
    && docker-php-ext-install pdo_pgsql \
    && apt-get purge --yes libpq-dev libssl-dev \
    && apt-get autoremove --yes \
    && rm -rf /var/lib/apt/lists/*

COPY .runtime/rr /usr/local/bin/rr
RUN chmod 0755 /usr/local/bin/rr

WORKDIR /app

CMD ["rr", "serve", "-c", ".rr.yaml"]
