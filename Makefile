.PHONY: help setup install db-reset migrate seed test serve dev fe-build ecr-login docker-build docker-push docker-deploy pull-ssm

.DEFAULT_GOAL := help

APP_URL      ?= http://127.0.0.1:8000
SQLITE       := database/database.sqlite
AWS_REGION   ?= us-east-1
ECR_REGISTRY ?= 907317102550.dkr.ecr.us-east-1.amazonaws.com
ECR_REPO     ?= hub-local-php
IMAGE_TAG    ?= latest

help: ## Show available targets
	@grep -E '^[a-zA-Z0-9_-]+:.*##' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*## "}; {printf "  \033[36m%-12s\033[0m %s\n", $$1, $$2}'

setup: install migrate ## First-time setup (.env, deps, SQLite, migrate)
	@echo "Ready: $(APP_URL)/app"

install: ## Composer + .env + app key + SQLite file
	composer install
	@test -f .env || cp .env.example .env
	@php artisan key:generate --ansi
	@touch $(SQLITE)

db-reset: ## Drop SQLite DB and rebuild (migrate)
	rm -f $(SQLITE)
	touch $(SQLITE)
	$(MAKE) migrate

migrate: ## Run migrations
	@test -f $(SQLITE) || touch $(SQLITE)
	php artisan migrate

seed: ## Run database seeders (optional)
	php artisan db:seed

test: ## Run PHPUnit (composer test)
	composer test

serve: ## Start dev server (UI at /app)
	@echo "UI: $(APP_URL)/app"
	php artisan serve

pull-ssm: ## Write .env.ssm from SSM (local dev; needs aws CLI + profile)
	@test -n "$(HUB_SSM_PREFIX)" || (echo "Usage: make pull-ssm HUB_SSM_PREFIX=/hub-local HUB_SSM_SERVICE=timelord" && exit 1)
	@command -v aws >/dev/null || (echo "aws CLI required" && exit 1)
	@echo "# Generated from SSM — review before merging into .env" > .env.ssm
	@HUB_SSM_LOAD=1 HUB_SSM_PREFIX="$(HUB_SSM_PREFIX)" HUB_SSM_SERVICE="$(HUB_SSM_SERVICE)" HUB_SSM_QUIET=1 AWS_REGION="$(AWS_REGION)" \
	  sh -c '. scripts/ssm-env.sh; env' | grep -E '^(APP_KEY|COGNITO_|DB_|JWT_|OPENAI_|ADMIN_PASSWORD)=' >> .env.ssm || true
	@echo "Wrote .env.ssm"

dev: ## Laravel dev stack (server, queue, logs, Vite) via composer
	composer run dev

fe-build: ## Build frontend assets (optional; UI works without this)
	npm install
	npm run build

ecr-login: ## Authenticate Docker to ECR
	aws ecr get-login-password --region $(AWS_REGION) | docker login --username AWS --password-stdin $(ECR_REGISTRY)

docker-build: ## Build the image for linux/amd64 (Fargate)
	docker build --platform linux/amd64 -t $(ECR_REGISTRY)/$(ECR_REPO):$(IMAGE_TAG) .

docker-push: ## Push the image to ECR
	docker push $(ECR_REGISTRY)/$(ECR_REPO):$(IMAGE_TAG)

docker-deploy: ecr-login docker-build docker-push ## Login, build, and push to ECR in one step
