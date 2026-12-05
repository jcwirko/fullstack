#!/bin/ash

set -eu

# If the vendor folder or the vendor/autoload.php file does not exist, run composer install
if [ ! -d "vendor" ] || [ ! -f "vendor/autoload.php" ]; then
    composer install --no-interaction
fi

# Generate the application key only when .env does not contain one
if ! grep -q '^APP_KEY=.' .env; then
    php artisan key:generate --no-interaction
fi

# Remove framework caches (if any was created). The cache store is the
# database, whose table may not exist yet on a fresh install.
php artisan optimize:clear --except=cache
