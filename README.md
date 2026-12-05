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
- Node.js and npm (for the Git hooks)

## Getting started

1. Clone the repository, move into it and install the Git hooks:

    ```bash
    git clone <repository-url> fullstack
    cd fullstack
    npm install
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
    API documentation (Swagger UI): `http://localhost:8000/api/documentation`.

## Common commands

Run `make help` to list every target.

| Command                          | Description                                      |
| -------------------------------- | ------------------------------------------------ |
| `make up` / `make down`          | Start / stop the containers                      |
| `make test`                      | Run the test suite (`make test f=<filter>`)      |
| `make test-unit`                 | Run the unit tests                               |
| `make test-integration`          | Run the integration tests                        |
| `make logs s=fullstack-queue`    | Follow the queue worker logs                     |
| `make artisan c="route:list"`    | Run any Artisan command                          |
| `make swagger`                   | Generate the OpenAPI documentation               |
| `make fresh`                     | Drop all tables, migrate and seed again          |
| `make queue-restart`             | Reload the queue worker after code changes       |
| `make queue-failed`              | List failed queue jobs                           |
| `make shell`                     | Open a shell in the PHP container                |
| `make mysql`                     | Open a MySQL shell on the application database   |
| `make clean`                     | Remove containers, images and volumes            |

## Git hooks

[Husky](https://typicode.github.io/husky/) installs the hooks on `npm install`. They run inside the Docker containers, so the stack must be up (`make up`).

| Hook         | Runs                                                              |
| ------------ | ----------------------------------------------------------------- |
| `commit-msg` | Requires a single lowercase [Conventional Commits](https://www.conventionalcommits.org/en/v1.0.0/) line, at most 72 characters |
| `pre-commit` | Pint in check mode on the staged PHP files (`make lint-check`)    |
| `pre-push`   | PHPStan (`make analyse`) and the test suite (`make test`)         |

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
