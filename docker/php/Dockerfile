FROM composer:2.10.2 AS composer

FROM php:8.5.8-fpm-alpine3.23 AS base

ARG REDIS_EXTENSION_VERSION=6.3.0

RUN set -eux; \
    apk add --no-cache \
        fcgi \
        freetype \
        icu-libs \
        libjpeg-turbo \
        libpng \
        libwebp \
        libxml2 \
        libzip \
        mysql-client \
        unzip; \
    apk add --no-cache --virtual .build-deps \
        $PHPIZE_DEPS \
        curl-dev \
        freetype-dev \
        icu-dev \
        libjpeg-turbo-dev \
        libpng-dev \
        libwebp-dev \
        libxml2-dev \
        libzip-dev \
        linux-headers; \
    docker-php-ext-configure gd \
        --with-freetype=/usr/include/ \
        --with-jpeg=/usr/include/ \
        --with-webp; \
    docker-php-ext-install -j"$(nproc)" \
        bcmath \
        curl \
        gd \
        intl \
        mysqli \
        pcntl \
        pdo \
        pdo_mysql \
        simplexml \
        soap \
        xml \
        zip; \
    pecl install "redis-${REDIS_EXTENSION_VERSION}"; \
    docker-php-ext-enable redis; \
    apk del .build-deps; \
    rm -rf /tmp/pear /var/cache/apk/*

COPY --from=composer /usr/bin/composer /usr/local/bin/composer
COPY --chmod=755 infra/docker/php/scripts/php-fpm-healthcheck.sh /usr/local/bin/php-fpm-healthcheck.sh

RUN echo 'pm.status_path = /status' >> /usr/local/etc/php-fpm.d/zz-docker.conf

ENV PATH="/usr/local/bin:/usr/bin:/bin:${PATH}"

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

COPY infra/docker/php/conf/development.ini /usr/local/etc/php/conf.d/zzz-overrides.ini
COPY --chmod=755 infra/docker/php/scripts/00-laravel-init.sh /usr/local/bin/00-laravel-init.sh
COPY --chmod=755 infra/docker/php/scripts/01-migrate.sh /usr/local/bin/01-migrate.sh
COPY --chmod=755 infra/docker/php/scripts/02-seeders.sh /usr/local/bin/02-seeders.sh
COPY --chmod=755 infra/docker/php/scripts/laravel-setup.sh /usr/local/bin/laravel-setup.sh

USER www-data

CMD ["php-fpm"]

FROM base AS production

COPY infra/docker/php/conf/production.ini /usr/local/etc/php/conf.d/zzz-overrides.ini
COPY --chmod=755 infra/docker/php/scripts/production-entrypoint.sh /usr/local/bin/production-entrypoint.sh

WORKDIR /var/www/finaldraw/nadal

COPY composer.json composer.lock ./
COPY app app
COPY bootstrap bootstrap
COPY config config
COPY database database
COPY lang lang
COPY contexts contexts
COPY public public
COPY resources resources
COPY routes routes
COPY artisan artisan

RUN composer install \
        --no-dev \
        --no-interaction \
        --prefer-dist \
        --optimize-autoloader \
        --no-scripts \
    && mkdir -p \
        storage/app/public \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
    && chown -R www-data:www-data /var/www/finaldraw/nadal \
    && rm -rf /tmp/* /var/cache/apk/*

USER www-data

ENTRYPOINT ["production-entrypoint.sh"]
CMD ["php-fpm"]
