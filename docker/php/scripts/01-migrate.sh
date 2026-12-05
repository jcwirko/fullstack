#!/bin/ash

set -eu

# Migrate DB (tests use in-memory SQLite, see phpunit.xml)
php artisan migrate --no-interaction
