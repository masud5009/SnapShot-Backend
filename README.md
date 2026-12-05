<div align="center">

# SnapShot Backend

**Self-hosted upload API, public share viewer, and admin panel for the [SnapShot](https://github.com/masud5009/SnapShot) Windows desktop app.**

[![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0%2B-4479A1?style=flat-square&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Desktop Client](https://img.shields.io/badge/Client-SnapShot%20Windows-8a5fd5?style=flat-square&logo=windows)](https://github.com/masud5009/SnapShot)

[**Download Windows App**](https://github.com/masud5009/SnapShot/releases/latest) · [**Client Repository**](https://github.com/masud5009/SnapShot)

</div>

---

## Overview

- **Zero Node/Build Runtime**: Pure server-rendered Blade templates with self-contained CSS (no React, Vue, or Vite build required).
- **cPanel Shared Hosting Ready**: Streams images directly via `/i/{code}`, eliminating `php artisan storage:link` symlink issues on shared hosts.
- **Admin-Only Security**: No public registration, `is_admin`-enforced authentication, rate-limited login & upload endpoints, and environment-only secrets.

---

## Quick Start (Local / Laragon)

```sh
git clone https://github.com/masud5009/SnapShot-Backend.git
cd SnapShot-Backend
composer install
cp .env.example .env
php artisan key:generate
```

Create a MySQL database (e.g. `snapshot`), configure `.env` (see table below), then run:

```sh
php artisan migrate
php artisan db:seed
```

Open **`http://snapshot.test/admin`** (or start `php artisan serve` and open `http://127.0.0.1:8000/admin`) and sign in with the admin credentials you set in `.env`.

> To connect the Windows desktop client, follow the [SnapShot Client Configuration Guide](https://github.com/masud5009/SnapShot#connecting-to-your-backend).

---

## Environment Configuration (`.env`)

| Variable | Description | Example / Default |
| :--- | :--- | :--- |
| `APP_URL` | Public base URL of your backend | `https://your-domain.com` |
| `DB_DATABASE` | MySQL database name | `snapshot` |
| `DB_USERNAME` | MySQL user | `root` |
| `DB_PASSWORD` | MySQL password | *(empty locally)* |
| `SNAPSHOT_ADMIN_EMAIL` | Admin account email seeded by `DatabaseSeeder` | `admin@example.com` |
| `SNAPSHOT_ADMIN_PASSWORD` | Admin account password seeded by `DatabaseSeeder` | *(strong password)* |
| `SNAPSHOT_MAX_UPLOAD_KB` | Maximum upload file size in KB | `20480` *(20 MB)* |
| `SNAPSHOT_ADMIN_PER_PAGE` | Screenshots per page in `/admin` | `20` |

> **Security Note**: Never commit `.env`, database dumps, or `storage/app/private/*` to source control. `DatabaseSeeder` intentionally skips seeding if `SNAPSHOT_ADMIN_EMAIL` or `SNAPSHOT_ADMIN_PASSWORD` is empty.

---

## cPanel Deployment Guide

1. **Create Database**: In cPanel → *MySQL Databases*, create a database and user with full privileges.
2. **Upload Files**: Upload the project (including `vendor/`, or run `composer install --no-dev --optimize-autoloader` in cPanel Terminal).
3. **Configure Web Root**:
   - **Recommended**: Point your domain/subdomain **Document Root** to `public/`.
   - **Fallback (`public_html/`)**: The included root `.htaccess` blocks direct access to `.env` and internal folders while routing requests to `public/`.
4. **Configure `.env`**: Copy `.env.example` to `.env` with `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://your-domain.com`, and your cPanel MySQL credentials.
5. **Migrate & Optimize**:
   ```sh
   php artisan key:generate --force
   php artisan migrate --force
   php artisan db:seed --force
   php artisan optimize
   ```
6. **Permissions**: Ensure `storage/` and `bootstrap/cache/` are writable (`755`).

---

## Routes & API Contract

| Method & Path | Auth | Purpose |
| :--- | :--- | :--- |
| `POST /api/snapshot/upload` | Required `X-SnapShot-Key` | Accepts `multipart/form-data` (`image`), throttled at 30/min per IP; returns `201` `{"url": ".../s/{code}"}` |
| `GET /s/{code}` | Public | Screenshot share page with Copy Link, Raw Image, Download, and view counter |
| `GET /i/{code}` | Public | Streams stored image (`?download=1` triggers file download) |
| `GET /login`, `POST /login` | Guest | Admin sign-in (rejects non-admin accounts, rate-limited) |
| `GET /admin` | `auth` + `admin` | Dashboard with stats, 14-day upload chart, and recent uploads |
| `GET /admin/screenshots` | `auth` + `admin` | Filterable screenshot list (search, IP, date range, sort), bulk delete, CSV export |
| `DELETE /admin/screenshots/{id}` | `auth` + `admin` | Deletes database record and stored image file |

### Upload API Key

An upload key is **created automatically** on first `db:seed` and printed to the console once — copy it into the desktop app's `config.json` (`api_key`). To replace it later, run `php artisan screenshots:key-rotate` (old keys are disabled, the new one is printed once).

---

## Running Tests

Tests run against the `snapshot_testing` MySQL database configured in `phpunit.xml`:

```sh
php artisan test
```
