#!/bin/ash

set -eu

# Migrate DB
php artisan migrate --no-interaction

# Migrate Testing DB
php artisan migrate --env testing --no-interaction
