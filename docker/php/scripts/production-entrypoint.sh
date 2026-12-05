#!/bin/sh
set -eu

cd /var/www/finaldraw/nadal

mkdir -p \
  storage/app/public \
  storage/framework/cache/data \
  storage/framework/sessions \
  storage/framework/views \
  storage/logs \
  bootstrap/cache

chmod -R ug+rwX storage bootstrap/cache

if [ "${APP_ENV}" = "production" ] && [ "${SKIP_LARAVEL_OPTIMIZE:-false}" != "true" ]; then
  rm -f bootstrap/cache/*.php
  php artisan package:discover --ansi
  php artisan config:cache
  php artisan route:cache
  php artisan view:cache
fi

exec docker-php-entrypoint "$@"
