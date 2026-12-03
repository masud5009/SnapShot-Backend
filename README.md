# SnapShot Backend

Laravel 13 + MySQL upload server, public screenshot viewer, and admin-only dashboard for the **SnapShot** Windows desktop application.

> **Desktop App Repository:** Download or build the Windows screenshot client from **[SnapShot](https://github.com/masud5009/SnapShot)**.

---

## Features

- **Desktop Upload API** (`POST /api/snapshot/upload`) matching the SnapShot client contract with per-client rate limiting and optional shared API key (`X-SnapShot-Key`)
- **Public Share Pages** (`GET /s/{code}` and `GET /i/{code}`) with copy link, raw view, download, and view counter
- **Admin-Only Panel** (`/login` and `/admin`):
  - No public registration; only users with `is_admin = true` can sign in
  - Paginated screenshot list (20 per page), search (`code`, `client_id`, `ip_address`, `original_name`), storage & view stats, and delete (removes DB row + stored file)
- **cPanel-Friendly Design**:
  - Pure Blade views with self-contained CSS (no React, Vue, Vite, or Node build step required)
  - Images stream through Laravel routes (`GET /i/{code}`) so `php artisan storage:link` symlinks are never needed

---

## Security Practices

- **No hardcoded credentials**: Admin credentials (`SNAPSHOT_ADMIN_EMAIL`, `SNAPSHOT_ADMIN_PASSWORD`) and optional upload key (`SNAPSHOT_API_KEY`) are read from `.env` only.
- **Admin-only access**: `AuthController` requires `is_admin = true` at login, and `EnsureAdmin` middleware protects all `/admin` routes.
- **Ignored sensitive files**: `.env`, `vendor/`, and `storage/app/private/*` (uploaded screenshots) are excluded from Git.

---

## Local Setup (Laragon / localhost)

### 1. Clone & install PHP dependencies

```sh
git clone https://github.com/masud5009/SnapShot-Backend.git
cd SnapShot-Backend
composer install
```

### 2. Configure `.env`

Copy `.env.example` to `.env` and generate the app key:

```sh
cp .env.example .env
php artisan key:generate
```

Create a MySQL database (e.g. `snapshot`) and update `.env`:

```env
APP_NAME=SnapShot
APP_ENV=local
APP_DEBUG=true
APP_URL=http://snapshot.test

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=snapshot
DB_USERNAME=root
DB_PASSWORD=

SNAPSHOT_API_KEY=
SNAPSHOT_ADMIN_EMAIL=admin@example.com
SNAPSHOT_ADMIN_PASSWORD=your-strong-password
```

### 3. Migrate & seed the admin user

```sh
php artisan migrate
php artisan db:seed
```

### 4. Open in browser & connect the desktop app

- **Admin Panel**: `http://snapshot.test/admin` (or run `php artisan serve` and open `http://127.0.0.1:8000/admin`)
- **Desktop Client**: Follow the [SnapShot README](https://github.com/masud5009/SnapShot#connecting-to-your-backend-safe-configuration) to set `upload_url` to `http://snapshot.test/api/snapshot/upload` (or `http://127.0.0.1:8000/api/snapshot/upload`).

---

## cPanel Deployment Guide

1. **Create a MySQL database & user** in cPanel (`MySQL Databases`) and assign all privileges.
2. **Upload the project** (with `vendor/` included, or run `composer install --no-dev --optimize-autoloader` via cPanel Terminal).
3. **Set Document Root (recommended)**: Point your domain/subdomain document root to the `public/` folder.
   - If you must upload into `public_html/` directly, the included root `.htaccess` blocks access to `.env` and internal folders while routing requests to `public/`.
4. **Create `.env`** on the server (copy `.env.example`) with production values:
   ```env
   APP_NAME=SnapShot
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://your-domain.com

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=your_cpanel_db
   DB_USERNAME=your_cpanel_user
   DB_PASSWORD=your_cpanel_password

   SNAPSHOT_API_KEY=your-optional-random-secret
   SNAPSHOT_ADMIN_EMAIL=your-admin@example.com
   SNAPSHOT_ADMIN_PASSWORD=your-strong-password
   ```
5. **Run migrations & seeder** (via cPanel Terminal, or import your local MySQL dump):
   ```sh
   php artisan key:generate --force
   php artisan migrate --force
   php artisan db:seed --force
   php artisan optimize
   ```
6. **Permissions**: Ensure `storage/` and `bootstrap/cache/` are writable (`755`).
7. **Connect desktop app**: Set `DEFAULT_UPLOAD_URL = "https://your-domain.com/api/snapshot/upload"` (and `DEFAULT_API_KEY` if configured) in `uploader.py` in the [SnapShot](https://github.com/masud5009/SnapShot) desktop repo and run `build.bat`.

---

## API Reference

### `POST /api/snapshot/upload`

- **Headers**:
  - `X-Client-Id`: Optional client identifier (used for rate limiting & admin tracking)
  - `X-SnapShot-Key`: Required only if `SNAPSHOT_API_KEY` is set in `.env`
  - `Accept`: `application/json`
- **Body**: `multipart/form-data` with field `image` (`png`, `jpg`, `jpeg`, `webp`; max `SNAPSHOT_MAX_UPLOAD_KB`, default 20 MB)
- **Success (`201`)**: `{"url": "https://your-domain.com/s/Xk29aB7q"}`
- **Error (`4xx/5xx`)**: `{"message": "Human readable reason"}`

---

## Running Tests

Tests run against the `snapshot_testing` MySQL database configured in `phpunit.xml`:

```sh
php artisan test
```
