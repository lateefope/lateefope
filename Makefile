.PHONY: deploy-test down logs health lint validate

deploy-test:
	docker compose up --build -d
	@echo "PrimeWear is available at http://localhost:8080"
	@echo "Health check: http://localhost:8080/health"

health:
	curl -fsS http://localhost:8080/health

logs:
	docker compose logs -f app

down:
	docker compose down

lint:
	find app public routes config -name '*.php' -print0 | xargs -0 -n1 php -l

validate:
	composer validate --strict
