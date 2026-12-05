# Fullstack API

A backend-only RESTful API built with Laravel 13 and PHP 8.5, running on Docker.

## Stack

| Service             | Purpose                                              |
| ------------------- | ---------------------------------------------------- |
| `fullstack-php`     | PHP 8.5 FPM running the Laravel application          |
| `fullstack-queue`   | Queue worker (`database` driver) for async jobs      |
| `fullstack-nginx`   | Web server, exposed on `http://localhost:8000`       |
| `fullstack-mysql`   | MySQL 8.4 database                                   |

Tests run against an in-memory SQLite database (see `phpunit.xml`), so they do not need MySQL.

## Requirements

- Docker with Docker Compose v2
- GNU Make

## Getting started

1. Clone the repository and move into it:

    ```bash
    git clone <repository-url> fullstack
    cd fullstack
    ```

2. Build the images, install dependencies, run migrations and seeders, and start the containers:

    ```bash
    make init
    ```

    This creates `.env` from `.env.example` if it does not exist, generates the application key, runs the migrations and seeds the database.

3. Check that everything is running:

    ```bash
    make ps
    ```

    The API is available at `http://localhost:8000`. Health check: `http://localhost:8000/up`.

## Common commands

Run `make help` to list every target.

| Command                          | Description                                      |
| -------------------------------- | ------------------------------------------------ |
| `make up` / `make down`          | Start / stop the containers                      |
| `make test`                      | Run the test suite (`make test f=<filter>`)      |
| `make logs s=fullstack-queue`    | Follow the queue worker logs                     |
| `make artisan c="route:list"`    | Run any Artisan command                          |
| `make fresh`                     | Drop all tables, migrate and seed again          |
| `make queue-restart`             | Reload the queue worker after code changes       |
| `make queue-failed`              | List failed queue jobs                           |
| `make shell`                     | Open a shell in the PHP container                |
| `make mysql`                     | Open a MySQL shell on the application database   |
| `make clean`                     | Remove containers, images and volumes            |

## Configuration

Docker reads its settings from `.env`. Useful variables:

| Variable          | Default     | Description                        |
| ----------------- | ----------- | ---------------------------------- |
| `NGINX_PORT`      | `8000`      | Host port for the API              |
| `FORWARD_DB_PORT` | `3307`      | Host port for MySQL                |
| `DB_DATABASE`     | `fullstack` | Database name                      |
| `DB_USERNAME`     | `fullstack` | Database user                      |
| `DB_PASSWORD`     | `secret`    | Database password                  |
| `INSTALL_XDEBUG`  | `false`     | Build the PHP image with Xdebug    |

Emails are not actually sent: `MAIL_MAILER=log` writes them to `storage/logs/laravel.log`.
