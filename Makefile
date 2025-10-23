.PHONY: help install up composer_install migrations sh stop test auth-process-outbox analysis cs-fixer-fix

help: ## Show this help
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}; {printf "%-20s %s\n", $$1, $$2}'

DOCKER_COMPOSE=docker compose
DOCKER_COMPOSE_EXEC=$(DOCKER_COMPOSE) exec

install: up composer_install migrations ## Install the project

up: ## Start the project
	$(DOCKER_COMPOSE) up --build -d

composer_install: ## Run composer install
	$(DOCKER_COMPOSE_EXEC) php composer install

migrations: ## Run database migrations
	$(DOCKER_COMPOSE_EXEC) php bin/console doctrine:migrations:migrate

sh: ## Run container
	$(DOCKER_COMPOSE_EXEC) -it php sh

stop: ## Stop the project
	$(DOCKER_COMPOSE) down --remove-orphans

test: ## Run tests with phpunit-watcher in testdox mode
	$(DOCKER_COMPOSE_EXEC) php ./vendor/bin/phpunit-watcher watch --testdox

consume-user-created: ## Launch user created consumer
	$(DOCKER_COMPOSE_EXEC) -it php bin/console app:notification:consume-user-created

auth-process-outbox: ## Process auth outbox messages
	$(DOCKER_COMPOSE_EXEC) php bin/console app:auth:process-outbox

analysis: ## Run PHPStan and PHP CS Fixer in dry mode
	$(DOCKER_COMPOSE_EXEC) php vendor/bin/phpstan analyse
	$(DOCKER_COMPOSE_EXEC) php vendor/bin/php-cs-fixer fix --dry-run --diff

cs-fixer-fix: ## Run PHP CS Fixer fix
	$(DOCKER_COMPOSE_RUN_CI) vendor/bin/php-cs-fixer fix --diff