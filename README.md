# Summary Assignment

This project is a Laravel 12 notes API assignment. It supports authentication with Laravel Sanctum, CRUD operations for notes, Gemini-powered note summaries, and embedding-based note search. The existing API endpoints and frontend files are kept as they are; this repository adds Docker runtime support and a GitHub Actions CI/CD pipeline around the working application.

## Tech Stack

- PHP 8.3 and Laravel 12
- Laravel Sanctum for API token authentication
- MySQL 8.0 database
- Gemini API for summary and embedding generation
- Blade view with inline HTML, CSS, and JavaScript
- Docker, Docker Compose, and GitHub Actions

## Assignment Features

- User login returns a Sanctum bearer token.
- Notes can be created, listed, viewed, updated, and deleted.
- A note summary can be generated from the note content through Gemini.
- Note embeddings are generated when a note is created.
- Notes can be searched by semantic similarity through the embedding search endpoint.
- Database migrations create the users, notes, jobs, cache, Sanctum tokens, and notes embedding JSON column.
- A seeded test user is available for local testing.

## API Endpoints

Public endpoints:

| Method | Endpoint | Description |
| --- | --- | --- |
| `GET` | `/api/test` | Test API response |
| `POST` | `/api/auth/login` | Login and receive a bearer token |
| `GET` | `/ai-test` | Test Gemini text generation |

Protected endpoints require `Authorization: Bearer <token>`:

| Method | Endpoint | Description |
| --- | --- | --- |
| `GET` | `/api/notes` | List paginated notes |
| `POST` | `/api/notes` | Create a note and generate its embedding |
| `GET` | `/api/notes/{note}` | View one note |
| `PUT` | `/api/notes/{note}` | Update one note |
| `DELETE` | `/api/notes/{note}` | Delete one note |
| `GET` | `/api/notes/{note}/summary` | Generate and save a summary |
| `GET` | `/api/notes/search/embedding?q=keyword` | Search notes by embedding similarity |
| `POST` | `/api/auth/logout` | Revoke current user tokens |

## Default Test User

After running seeders, use:

```text
Email: test@example.com
Password: 12345678
```

## Environment Setup

Copy the example environment file:

```bash
cp .env.example .env
```

Set the Gemini key before using summary or embedding features:

```env
GEMINI_API_KEY=your_gemini_api_key_here
```

The Docker setup uses these database defaults:

```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=summary_assignment
DB_USERNAME=laravel
DB_PASSWORD=secret
APP_PORT=8000
FORWARD_DB_PORT=3307
```

## Run With Docker

Build and start the app:

```bash
docker compose up -d --build
```

The application will be available at:

```text
http://localhost:8000
```

The container entrypoint automatically:

- creates `.env` from `.env.example` if needed
- generates `APP_KEY` if it is empty
- clears Laravel cached config, routes, and views
- runs migrations when `RUN_MIGRATIONS=true`

Seed the default user:

```bash
docker compose exec app php artisan db:seed
```

Run tests:

```bash
docker compose exec app php artisan test
```

Stop the stack:

```bash
docker compose down
```

Remove containers and database volume:

```bash
docker compose down -v
```

## Run Without Docker

Install PHP dependencies:

```bash
composer install
```

Prepare the application:

```bash
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
```

Start Laravel locally:

```bash
php artisan serve
```

## API Usage Examples

Login:

```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"12345678"}'
```

Create a note:

```bash
curl -X POST http://localhost:8000/api/notes \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"title":"Laravel","content":"Laravel is a PHP framework for building modern web applications."}'
```

Generate a summary:

```bash
curl http://localhost:8000/api/notes/1/summary \
  -H "Authorization: Bearer YOUR_TOKEN"
```

Search by embedding:

```bash
curl "http://localhost:8000/api/notes/search/embedding?q=php%20framework" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

## Docker Files

- `Dockerfile` builds the PHP application image.
- `compose.yaml` starts PHP-FPM, Nginx, and MySQL.
- `docker/nginx/default.conf` routes web requests to Laravel through PHP-FPM.
- `docker/php/entrypoint.sh` performs startup preparation and migrations.
- `.dockerignore` keeps local dependencies, secrets, and generated files out of the Docker build context.

## GitHub CI/CD Pipeline

The workflow is stored at:

```text
.github/workflows/ci-cd.yml
```

It runs on pull requests, pushes to `main` or `master`, and manual dispatch.

Pipeline stages:

- checkout source code
- install PHP 8.3 with required extensions
- install Composer dependencies
- start MySQL
- run Laravel migrations
- run the Laravel test suite
- build the Docker image on pushes
- optionally deploy over SSH when deployment secrets and `ENABLE_SSH_DEPLOY=true` are configured

Required GitHub secret for Gemini-backed runtime behavior:

```text
GEMINI_API_KEY
```

Optional deployment configuration:

```text
Repository variable: ENABLE_SSH_DEPLOY=true
Secrets:
SSH_HOST
SSH_USER
SSH_PRIVATE_KEY
DEPLOY_PATH
```

When enabled, deployment connects to the server, pulls the latest `main` branch, rebuilds containers, and runs migrations.

## Important Notes

- API routes were not changed.
- Frontend files were not changed.
- The Blade frontend is self-contained, so Docker and CI do not run Vite or Node build steps.
- Docker and CI use MySQL because this assignment is configured to run with MySQL locally.
- Do not commit a real `.env` file or private API keys.
