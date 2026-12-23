# Laravel Filament

An admin panel for managing categories, posts (with image upload) and users, built with Filament and Livewire.

**Stack:** Laravel 12, Filament 3, PHP 8.2, MySQL 5.7, Nginx, Docker

## Requirements

- [Docker](https://docs.docker.com/get-docker/) with Docker Compose (on Windows, use Docker Desktop with WSL 2)
- Git
- Free ports `8081` and `3310`

PHP, Composer and MySQL run inside Docker, so you do not need to install them.

## Setup

1. Get the code:

   ```bash
   git clone https://github.com/musadiq-ciklum/laravel-filament.git
   cd laravel-filament
   ```

2. Create the environment file. The defaults work as they are:

   ```bash
   cp .env.example .env
   ```

3. Build and start the containers:

   ```bash
   docker compose up -d --build
   ```

4. Install the packages and prepare the application:

   ```bash
   docker compose exec app composer install
   docker compose exec app php artisan key:generate
   docker compose exec app php artisan migrate --seed
   docker compose exec app php artisan storage:link
   ```

5. Open http://localhost:8081 and log in:

   | Email | Password |
   |---|---|
   | `admin@admin.com` | `password` |

   This is a dummy account for local use only.

## Everyday commands

| Task | Command |
|---|---|
| Start | `docker compose up -d` |
| Stop (keeps the database) | `docker compose down` |
| Run the tests | `docker compose exec app php artisan test` |
| Run new migrations | `docker compose exec app php artisan migrate` |
| Open a shell in the app container | `docker compose exec app bash` |
| View container logs | `docker compose logs -f` |
| Reset the database (**deletes all data**) | `docker compose exec app php artisan migrate:fresh --seed` |

## Services

| Service | Address |
|---|---|
| Application | http://localhost:8081 |
| MySQL | Host `127.0.0.1`, port `3310`, database `laravel`, user `laravel`, password from `.env` |

Emails, such as password resets, are not sent. They are written to `storage/logs/laravel.log`.

## Code structure

Categories and posts follow these layers:

| Layer | Folder | Purpose |
|---|---|---|
| Resource and pages | `app/Filament/Resources` | Forms, tables and screens |
| Service | `app/Services` | Business rules |
| Repository | `app/Repositories` | Database access |
| Model | `app/Models` | Table, columns and relationships |

Tables are named `tbl...` with PascalCase columns, for example `tblpost.PostId`.

## Troubleshooting

- **Port already in use:** change the first number under `ports` in `docker-compose.yml`, for example `"8082:81"`. For the application port, also update `APP_URL` in `.env`.
- **Permission errors on Linux:** if `id -u` is not `1000`, add `HOST_UID` and `HOST_GID` to `.env` with your own values from `id -u` and `id -g`, then run `docker compose up -d --build`.
- **MySQL "Access denied" after changing passwords in `.env`:** MySQL only reads them the first time it starts. Run `docker compose down -v` (**deletes all data**) and repeat steps 3 and 4.
- **XLSX export does not work:** `openspout/openspout` is excluded in `composer.json` because of security advisory GHSA-84qc-g7hh-cwgg.
