# VibeTest Platform



One complete scaffold for a subscription SaaS that tests AI/vibe-coded projects.

- `platform/`: Symfony backend + Twig frontend for users, subscriptions, newsletter, investor leads, dashboard, queued test runs.
- `worker/`: Python FastAPI service for repo intake, stack detection, requirement extraction, command execution, validation, risks and reports.
- `docker-compose.yml`: platform + worker + Postgres.

## Run

```bash
cp .env.example .env
docker compose up --build
```

Open:

- Platform: http://localhost:8080
- Worker docs: http://localhost:8001/docs

## Setup

```bash
docker compose exec platform composer install
docker compose exec platform php bin/console doctrine:database:create --if-not-exists
docker compose exec platform php bin/console doctrine:schema:update --force
docker compose exec platform php bin/console app:create-admin admin@example.com ChangeMe123!
docker compose exec platform php bin/console messenger:consume async -vv
```

By Simona Thrussell Phd
nxdtech.nl
sdthrussell.nl
*There's nothing I can't do, given enough coffee and computation power*
Check out my otehr stuff on nxdtech.com and sdthrussell.nl, I make things you didn't know you needed