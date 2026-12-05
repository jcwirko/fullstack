#!/bin/ash

set -eu

# Install the locked dependencies. It is a no-op when vendor/ already matches
# composer.lock, and it picks up lock changes after a pull.
composer install --no-interaction

# Generate the application key only when .env does not contain one
if ! grep -q '^APP_KEY=.' .env; then
    php artisan key:generate --no-interaction
fi

# Remove framework caches (if any was created). The cache store is the
# database, whose table may not exist yet on a fresh install.
php artisan optimize:clear --except=cache
