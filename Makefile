.PHONY: help setup up down test migrate seed

help: 
	@echo "Comandos disponíveis:"
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-20s\033[0m %s\n", $$1, $$2}'

setup: 
	@echo "🚀 Configurando Funcional Bank API..."
	@if [ ! -f .env ]; then cp .env.example .env; fi
	@composer install
	@php artisan key:generate
	@echo "✅ Setup concluído!"

up: 
	docker-compose up -d
	
	docker-compose down

test: 
	php artisan test

test-coverage: 
	php artisan test --coverage

migrate: 
	php artisan migrate

seed: 
	php artisan db:seed --class=ContaSeeder

fresh: 
	php artisan migrate:fresh --seed

