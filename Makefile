# ============================
# GENERAL VARIABLES
# ============================

# Host user/group so files created inside the containers keep the right owner.
export USER_ID ?= $(shell id -u)
export GROUP_ID ?= $(shell id -g)

COMPOSE := docker compose -f compose.yaml
PHP := fullstack-php
BUILDER := fullstack-laravel-builder
QUEUE := fullstack-queue
MYSQL := fullstack-mysql

.DEFAULT_GOAL := help

.PHONY: help init up down restart ps logs build env setup lint-check analyse swagger \
	shell artisan test test-unit test-integration pint fresh migrate seed queue-restart queue-failed \
	mysql clean

# ============================
# MAIN COMMANDS
# ============================

help: ## Show available commands
	@awk 'BEGIN { FS = ":.*##"; printf "Usage: make <target>\n\nTargets:\n" } /^[a-zA-Z0-9_-]+:.*##/ { printf "  %-16s %s\n", $$1, $$2 }' $(MAKEFILE_LIST)

init: ## Build images, prepare Laravel (deps, key, migrate, seed) and start everything
	$(MAKE) env
	$(MAKE) build
	$(MAKE) setup
	$(MAKE) up

up: ## Start the containers
	$(call print_banner, Starting containers...)
	$(COMPOSE) up -d --wait

down: ## Stop the containers
	$(call print_banner, Stopping containers...)
	$(COMPOSE) down

restart: down up ## Restart the containers

ps: ## Show container status
	$(COMPOSE) ps

logs: ## Follow logs (optional: s=<service>, e.g. make logs s=fullstack-queue)
	$(COMPOSE) logs -f --tail=100 $(s)

# ============================
# BUILD TASKS
# ============================

env: ## Create .env from .env.example if it does not exist
	@test -f .env || (cp .env.example .env && echo ".env created from .env.example")

build: ## Build the PHP and Nginx images
	$(call print_banner, Building Docker images...)
	$(COMPOSE) build $(PHP) fullstack-nginx

setup: ## Install composer deps, generate the app key, migrate and seed
	$(call print_banner, Running Laravel setup...)
	$(COMPOSE) run --rm -T $(BUILDER) laravel-setup.sh

# ============================
# LARAVEL TASKS
# ============================

shell: ## Open a shell in the PHP container
	$(COMPOSE) exec $(PHP) bash

artisan: ## Run an artisan command (e.g. make artisan c="route:list")
	$(COMPOSE) exec $(PHP) php artisan $(c)

test: ## Run the test suite (optional: f=<filter>)
	$(COMPOSE) exec -T $(PHP) php artisan test --compact $(if $(f),--filter=$(f))

test-unit: ## Run the unit tests (tests/Unit)
	$(COMPOSE) exec -T $(PHP) php artisan test --compact --testsuite=Unit

test-integration: ## Run the integration tests (tests/Integration)
	$(COMPOSE) exec -T $(PHP) php artisan test --compact --testsuite=Integration

pint: ## Format dirty PHP files with Pint
	$(COMPOSE) exec $(PHP) vendor/bin/pint --dirty --format agent

lint-check: ## Check code style without changing files (optional: files="a.php b.php")
	$(COMPOSE) exec -T $(PHP) vendor/bin/pint --test $(files)

analyse: ## Run static analysis with PHPStan (Larastan)
	$(COMPOSE) exec -T $(PHP) vendor/bin/phpstan analyse --no-progress --memory-limit=1G

swagger: ## Generate the OpenAPI docs (storage/api-docs/api-docs.json)
	$(COMPOSE) exec -T $(PHP) php artisan l5-swagger:generate

migrate: ## Run pending migrations
	$(COMPOSE) exec $(PHP) php artisan migrate --no-interaction

seed: ## Run the database seeders
	$(COMPOSE) exec $(PHP) php artisan db:seed --no-interaction

fresh: ## Drop all tables, migrate and seed again
	$(COMPOSE) exec $(PHP) php artisan migrate:fresh --seed --no-interaction

queue-restart: ## Restart the queue worker so it picks up code changes
	$(COMPOSE) exec $(PHP) php artisan queue:restart

queue-failed: ## List failed queue jobs
	$(COMPOSE) exec $(PHP) php artisan queue:failed

mysql: ## Open a MySQL shell on the application database
	$(COMPOSE) exec $(MYSQL) sh -c 'MYSQL_PWD="$${MYSQL_PASSWORD}" mysql -u "$${MYSQL_USER}" "$${MYSQL_DATABASE}"'

# ============================
# CLEANUP
# ============================

clean: ## Remove containers, images and volumes (deletes the database)
	$(call print_banner, Cleaning Docker environment...)
	$(COMPOSE) down --rmi all --volumes

define print_banner
	@printf '\n#########################################\n'
	@printf '####  %s\n' '$(strip $(1))'
	@printf '#########################################\n\n'
endef
