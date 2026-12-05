#!/bin/ash

set -eu

00-laravel-init.sh
01-migrate.sh
02-seeders.sh
