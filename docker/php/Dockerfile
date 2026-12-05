FROM composer:2.10.2 AS composer

FROM php:8.5.8-fpm-alpine3.23 AS base

RUN set -eux; \
    apk add --no-cache \
        fcgi \
        libzip \
        mysql-client \
        unzip; \
    apk add --no-cache --virtual .build-deps \
        $PHPIZE_DEPS \
        libzip-dev \
        linux-headers; \
    docker-php-ext-install -j"$(nproc)" \
        bcmath \
        pcntl \
        pdo_mysql \
        zip; \
    apk del .build-deps; \
    rm -rf /tmp/pear /var/cache/apk/*

COPY --from=composer /usr/bin/composer /usr/local/bin/composer
COPY --chmod=755 docker/php/scripts/php-fpm-healthcheck.sh /usr/local/bin/php-fpm-healthcheck.sh

RUN echo 'pm.status_path = /status' >> /usr/local/etc/php-fpm.d/zz-docker.conf

EXPOSE 9000

FROM base AS development

ARG INSTALL_XDEBUG=false
ARG XDEBUG_VERSION=3.5.3
ARG USER_ID
ARG GROUP_ID

RUN set -eux; \
    test -n "${USER_ID}"; \
    test -n "${GROUP_ID}"; \
    if [ "${INSTALL_XDEBUG}" = 'true' ]; then \
        apk add --no-cache --virtual .xdebug-build-deps \
            $PHPIZE_DEPS \
            linux-headers; \
        pecl install "xdebug-${XDEBUG_VERSION}"; \
        docker-php-ext-enable xdebug; \
        apk del .xdebug-build-deps; \
        rm -rf /tmp/pear /var/cache/apk/*; \
    fi; \
    deluser www-data; \
    if getent group www-data > /dev/null; then delgroup www-data; fi; \
    existing_group="$(getent group "${GROUP_ID}" | cut -d: -f1 || true)"; \
    if [ -n "${existing_group}" ]; then delgroup "${existing_group}"; fi; \
    addgroup -g "${GROUP_ID}" -S www-data; \
    adduser -D -u "${USER_ID}" -S -G www-data www-data

RUN apk add --no-cache bash curl git

COPY docker/php/conf/development.ini /usr/local/etc/php/conf.d/zzz-overrides.ini
COPY --chmod=755 docker/php/scripts/00-laravel-init.sh /usr/local/bin/00-laravel-init.sh
COPY --chmod=755 docker/php/scripts/01-migrate.sh /usr/local/bin/01-migrate.sh
COPY --chmod=755 docker/php/scripts/02-seeders.sh /usr/local/bin/02-seeders.sh
COPY --chmod=755 docker/php/scripts/laravel-setup.sh /usr/local/bin/laravel-setup.sh

USER www-data

CMD ["php-fpm"]
