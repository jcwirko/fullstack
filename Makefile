# ============================
# GENERAL VARIABLES
# ============================

ENV := development

include .env.${ENV}
export

# Docker Compose
COMPOSE_DEV := docker compose -f compose.yaml

.DEFAULT_GOAL := help

.PHONY: help up down restart init ps clean \
	build-fd docker-build docker-infrastructure \
	create-testing-database reset-testing-database add-testing-database \
	build-laravel docker-up docker-down docker-down-clear docker-clean docker-ps

# ============================
# MAIN COMMANDS
# ============================

help: ## Show available commands
	@awk 'BEGIN { FS = ":.*##"; printf "Usage: make <target>\n\nTargets:\n" } /^[a-zA-Z0-9_-]+:.*##/ { printf "  %-26s %s\n", $$1, $$2 }' $(MAKEFILE_LIST)

up: docker-up ## Start the development environment
down: docker-down ## Stop the development environment

restart: ## Restart the development environment
	$(MAKE) docker-down
	$(MAKE) docker-up

init: ## Initialize and start the development environment
	$(MAKE) build-fd
	$(MAKE) docker-up

ps: docker-ps ## Show development container status
clean: docker-clean ## Remove development containers, images, and volumes

# ============================
# BUILD TASKS
# ============================

build-fd: ## Build and initialize the development environment
	$(MAKE) docker-build
	$(MAKE) docker-infrastructure
	$(MAKE) copy-laravel-env
	$(MAKE) create-testing-database
	$(MAKE) build-minio
	$(MAKE) build-laravel

docker-build: ## Build the shared PHP image and Nginx image
	$(call print_banner, Building Docker images...)
	$(COMPOSE_DEV) build findra-php findra-nginx

docker-infrastructure: ## Start the development infrastructure services
	$(call print_banner, Starting infrastructure services...)
	$(COMPOSE_DEV) up -d --wait findra-mysql findra-redis findra-minio

copy-laravel-env: ## Copy .env.${ENV} to .env if it does not exist
	$(call print_banner, Checking if .env already exists...)
	$(COMPOSE_DEV) run --rm -T --workdir=$(BACKEND_CONTAINER_PATH) findra-laravel-builder sh -c \
		'test -f .env || cp .env.${ENV} .env'

create-testing-database: ## Create the testing database if it does not exist
	$(call print_banner, Creating the testing database...)
	$(COMPOSE_DEV) up -d --wait findra-mysql
	$(COMPOSE_DEV) exec -T findra-mysql sh -c \
		'MYSQL_PWD="$${MYSQL_ROOT_PASSWORD}" mysql -u root -e "CREATE USER IF NOT EXISTS '\''$${MYSQL_USER}'\''@'\''%'\'' IDENTIFIED BY '\''$${MYSQL_PASSWORD}'\''; GRANT ALL PRIVILEGES ON *.* TO '\''$${MYSQL_USER}'\''@'\''%'\'' WITH GRANT OPTION; FLUSH PRIVILEGES;"'
	$(COMPOSE_DEV) exec -T findra-mysql sh -c \
		'MYSQL_PWD="$${MYSQL_PASSWORD}" mysql -u "$${MYSQL_USER}" -e "CREATE DATABASE IF NOT EXISTS $(DB_DATABASE_TESTING);"'

reset-testing-database: ## Recreate the testing database and delete its data
	$(call print_banner, Resetting the testing database...)
	$(COMPOSE_DEV) up -d --wait findra-mysql
	$(COMPOSE_DEV) exec -T findra-mysql sh -c \
		'MYSQL_PWD="$${MYSQL_ROOT_PASSWORD}" mysql -u root -e "DROP DATABASE IF EXISTS $(DB_DATABASE_TESTING); CREATE DATABASE $(DB_DATABASE_TESTING);"'

add-testing-database: create-testing-database ## Deprecated alias for create-testing-database

build-laravel: ## Install dependencies, generate the app key, migrate, and seed
	$(call print_banner, Running Laravel setups...)
	$(COMPOSE_DEV) run --rm -T findra-laravel-builder /usr/local/bin/laravel-setup.sh

# ============================
# DOCKER TASKS
# ============================

docker-up: ## Start Docker containers
	$(call print_banner, Starting Docker containers...)

	$(COMPOSE_DEV) up -d --wait

docker-down: ## Stop Docker containers
	$(call print_banner, Stopping Docker containers...)
	$(COMPOSE_DEV) down

docker-down-clear: ## Stop and remove all Docker containers, images, and volumes
	$(MAKE) docker-clean

docker-clean: ## Clean Docker environment
	$(call print_banner, Cleaning Docker environment...)
	$(COMPOSE_DEV) down --rmi all --volumes

docker-ps: ## Show Docker containers' status
	$(call print_banner, Showing Docker containers' status...)
	$(COMPOSE_DEV) ps

# Define la función para imprimir mensajes decorativos
define print_banner
	@printf '\n#########################################\n'
	@printf '####  %s\n' '$(strip $(1))'
	@printf '#########################################\n\n'
endef
