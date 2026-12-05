#!/bin/ash

set -eu

# Seed DB
php artisan db:seed --no-interaction
