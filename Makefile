up:
	docker compose up -d
	@echo ""
	@echo "API: http://localhost:8000/api"
	@echo ""

down:
	docker compose down

exec:
	docker compose exec php $(c)
