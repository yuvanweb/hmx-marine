# HMX Marine — Hostinger Demo Deployment Guide

**Target environment:**
| | URL | Hostinger location |
|---|---|---|
| Frontend (Next.js static) | `https://hmx.blackraventechnologies.in` | Subdomain → public_html |
| Backend (Laravel API + Admin) | `https://apihmx.blackraventechnologies.in` | Subdomain → public_html/public |

---

## Prerequisites

### Hostinger account must have
- PHP **8.3** (or 8.4) available in hPanel → Advanced → PHP Configuration
- MySQL **8.0** database (already created: `u738044351_hmx`)
- SSH access enabled (hPanel → Advanced → SSH Access)
- Two subdomains configured:
  - `apihmx.blackraventechnologies.in` → document root pointing to `…/hmx-api/public`
  - `hmx.blackraventechnologies.in` → document root pointing to `…/hmx-frontend`
- SSL certificates active on both subdomains (hPanel → SSL → Let's Encrypt → enable for both)

### Local machine must have
- Node.js 18+ and npm (for the frontend build)

---

## Part 1 — Backend (Laravel API + Admin Panel)

### 1.1 Prepare the production `.env`

The production env is already saved as `backend/.env.production.backup`. Copy it to `backend/.env` before uploading:

```bash
cp backend/.env.production.backup backend/.env
```

Confirm the following values are correct (they should already be set):

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://apihmx.blackraventechnologies.in

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=u738044351_hmx
DB_USERNAME=u738044351_hmx
DB_PASSWORD="4>^qst$3Z"

FRONTEND_URL=https://hmx.blackraventechnologies.in
NEXT_REVALIDATE_URL=https://hmx.blackraventechnologies.in/api/revalidate
NEXT_REVALIDATE_SECRET=c21beec3d20f9ee65c4a624d7cd79dc49ea209dd0183167b90e74a4509f9c262

SESSION_SECURE_COOKIE=true
CORS_ALLOWED_ORIGINS=https://hmx.blackraventechnologies.in

ADMIN_EMAIL=admin@hmxmarine.com
ADMIN_PASSWORD=a55177c4b61c188f1663
```

> **Security note:** `APP_DEBUG=false` is mandatory in production. Never leave it `true` on a live server — it exposes stack traces and environment values.

---

### 1.2 Upload backend files

Upload the entire `backend/` directory to Hostinger (e.g. into `~/hmx-api/`), **excluding** the following:

| Exclude | Reason |
|---|---|
| `backend/.env.production.backup` | Sensitive — do not upload backup |
| `backend/node_modules/` | Rebuilt on server |
| `backend/vendor/` | Rebuilt on server via Composer (platform check will fail otherwise) |
| `backend/storage/logs/*.log` | Dev logs |
| `backend/.env` (local dev copy) | Will be overwritten with production one in step 1.1 |

**Recommended upload method:** SFTP using FileZilla or Hostinger File Manager zip upload.

Upload structure on server:
```
~/hmx-api/
  app/
  bootstrap/
  config/
  database/
  public/          ← Hostinger document root for apihmx subdomain
  resources/
  routes/
  storage/
  .env             ← the production .env from step 1.1
  artisan
  composer.json
  composer.lock
  …
```

**Set the subdomain document root** in hPanel → Domains → Subdomains:
- Subdomain: `apihmx`
- Document root: `/public_html/hmx-api/public`

---

### 1.3 Set PHP version

hPanel → Advanced → PHP Configuration → select **PHP 8.3** (or 8.4 if available).

---

### 1.4 Set file permissions via SSH

```bash
ssh u738044351@your-hostinger-server.hostinger.com
cd ~/public_html/hmx-api

chmod -R 755 .
chmod -R 775 storage bootstrap/cache
```

---

### 1.5 Install Composer dependencies via SSH

The `vendor/` directory was built on PHP 8.4 locally; running `composer install` on the server regenerates the platform check for the server's PHP version.

```bash
cd ~/public_html/hmx-api

# If Composer is not in PATH on Hostinger:
curl -sS https://getcomposer.org/installer | php
php composer.phar install --no-dev --optimize-autoloader --no-interaction

# If Composer is already available:
composer install --no-dev --optimize-autoloader --no-interaction
```

> If you get a PHP version error, add `--ignore-platform-req=php` to the command. The app itself runs fine on 8.3 — only the locally-compiled vendor check was stricter.

---

### 1.6 Run database migrations

The Hostinger database `u738044351_hmx` already exists. Run migrations via SSH:

```bash
cd ~/public_html/hmx-api
php artisan migrate --force
```

If this is the first deploy, also seed the essential data:

```bash
php artisan db:seed --force
```

> `--force` is required when `APP_ENV=production` to suppress the interactive prompt.

---

### 1.7 Create the storage symlink

```bash
cd ~/public_html/hmx-api
php artisan storage:link
```

This creates `public/storage → storage/app/public` so uploaded media files are web-accessible.

---

### 1.8 Build the admin CSS/JS assets

The compiled assets are already in `public/build/` — they were built locally. No action needed unless you change the admin CSS/JS, in which case:

```bash
# Locally (Hostinger shared hosting has no npm build support)
cd backend
npm run build
# Then re-upload public/build/
```

---

### 1.9 Optimise Laravel for production

```bash
cd ~/public_html/hmx-api
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

To clear all caches if needed:

```bash
php artisan optimize:clear
```

---

### 1.10 Verify backend

```bash
# Should return JSON with company data
curl https://apihmx.blackraventechnologies.in/api/v1/site

# Admin login page should load
curl -I https://apihmx.blackraventechnologies.in/admin/login
```

Expected: `HTTP/2 200` for both.

---

## Part 2 — Frontend (Next.js Static Export)

The frontend is pre-configured as a full static export (`output: 'export'` in `next.config.ts`). All 6 pages are pre-rendered at build time against the production API.

### 2.1 Build the static export

Do this locally before uploading.

**Switch `frontend/.env.local` back to production URLs:**

```dotenv
HMX_API_URL=https://apihmx.blackraventechnologies.in/api/v1
NEXT_PUBLIC_HMX_API_URL=https://apihmx.blackraventechnologies.in/api/v1
NEXT_PUBLIC_SITE_URL=https://hmx.blackraventechnologies.in
NEXT_REVALIDATE_SECRET=c21beec3d20f9ee65c4a624d7cd79dc49ea209dd0183167b90e74a4509f9c262
```

> These values are already in the file at the production values — only change them if they were overwritten for local dev.

**Run the build:**

```bash
cd frontend
npm install
npm run build
```

Output is written to `frontend/out/`. The directory structure matches the URL paths directly (e.g. `out/about/index.html` → `/about/`).

Optionally zip it for upload:

```bash
cd frontend/out
zip -r ../../hmx-frontend-static.zip .
```

---

### 2.2 Upload to Hostinger

Upload the **contents** of `frontend/out/` (not the folder itself) to the document root of the `hmx` subdomain.

Set up in hPanel → Domains → Subdomains:
- Subdomain: `hmx`
- Document root: `/public_html/hmx-frontend`

Then upload everything inside `out/` into `~/public_html/hmx-frontend/`:

```
~/public_html/hmx-frontend/
  index.html
  about/
    index.html
  electrical-automation/
    index.html
  vessel-inspection/
    index.html
  spare-parts-stores/
    index.html
  contact/
    index.html
  _next/        ← Next.js static assets (JS, CSS, images)
  404.html
  robots.txt
  sitemap.xml
```

---

### 2.3 Add `.htaccess` to the frontend root

Create `~/public_html/hmx-frontend/.htaccess` with the following content:

```apache
Options -MultiViews -Indexes
RewriteEngine On

# Serve pre-compressed brotli/gzip Next.js chunks
<IfModule mod_headers.c>
  <FilesMatch "\.(js|css)\.br$">
    Header set Content-Encoding br
    Header append Vary Accept-Encoding
  </FilesMatch>
  <FilesMatch "\.(js|css)\.gz$">
    Header set Content-Encoding gzip
    Header append Vary Accept-Encoding
  </FilesMatch>
</IfModule>

# Long-lived cache for hashed Next.js static chunks
<IfModule mod_expires.c>
  ExpiresActive On
  <FilesMatch "\/_next\/static\/">
    ExpiresDefault "access plus 1 year"
  </FilesMatch>
</IfModule>

# Security headers
<IfModule mod_headers.c>
  Header always set X-Frame-Options "DENY"
  Header always set X-Content-Type-Options "nosniff"
  Header always set Referrer-Policy "strict-origin-when-cross-origin"
  Header always set Permissions-Policy "camera=(), microphone=(), geolocation=(), payment=()"
  Header always set Cross-Origin-Opener-Policy "same-origin"
  Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains"
</IfModule>

# 404 fallback — Next.js generates a static 404.html
ErrorDocument 404 /404.html

# Force HTTPS
RewriteCond %{HTTPS} off
RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

---

### 2.4 Verify frontend

Open `https://hmx.blackraventechnologies.in` in a browser.

Check all 6 pages load:
- `/` — Home
- `/about/`
- `/electrical-automation/`
- `/vessel-inspection/`
- `/spare-parts-stores/`
- `/contact/`

Check the floating WhatsApp button appears bottom-right.

---

## Part 3 — Admin Panel

### 3.1 First login

```
URL:      https://apihmx.blackraventechnologies.in/admin/login
Email:    admin@hmxmarine.com
Password: a55177c4b61c188f1663
```

> Change the password after first login: Admin → Users → Edit.

### 3.2 Verify Global Settings

Navigate to **Administration → Global Settings** and confirm:

- Company details are populated
- WhatsApp number is correct (`971568177357`)
- SEO → Site URL is `https://hmxmarine.com`
- Brand & Theme Colours shows the three colour pickers

---

## Part 4 — Limitations of Static Export for Demo

Because the frontend is a static export (no live Node.js server), the following features behave differently from a full Next.js deployment:

| Feature | Full Next.js | Static export (demo) |
|---|---|---|
| CMS content changes | Reflect within 10 min (ISR) | Require a frontend rebuild + re-upload |
| Theme colour changes via admin | Reflect within 10 min | Require a rebuild + re-upload |
| `/api/revalidate` webhook | Triggers ISR tag flush | Endpoint does not exist — webhook will silently fail (safe) |
| RFQ form submission | Live → Laravel `/api/v1/inquiries` | Works — form posts directly to the API |
| WhatsApp float | Live | Works — reads from built-in settings |
| SEO / sitemaps | Dynamic | Pre-built at deploy time |

### Content update workflow for demo

Whenever content is updated in the admin and you want it reflected on the frontend:

```bash
# 1. Locally — rebuild with production env
cd frontend
npm run build

# 2. Zip the output
cd out && zip -r ../../../hmx-frontend-static.zip .

# 3. Upload hmx-frontend-static.zip to Hostinger File Manager
#    → extract into ~/public_html/hmx-frontend/ (overwrite all)

# 4. Keep .htaccess — it is not inside the zip
```

---

## Troubleshooting

### Backend returns 500
```bash
# Check the Laravel log
tail -50 ~/public_html/hmx-api/storage/logs/laravel.log
```

Common causes:
- Missing `APP_KEY` in `.env` → run `php artisan key:generate` and copy the key into `.env`
- `storage/` or `bootstrap/cache/` not writable → `chmod -R 775 storage bootstrap/cache`
- Config cache stale after `.env` change → `php artisan config:clear`

### Backend returns 403 Forbidden
- Document root is not set to the `public/` subfolder — confirm in hPanel Subdomain settings that the root is `…/hmx-api/public`, not `…/hmx-api/`

### Frontend pages show blank or 404
- Ensure all files from `out/` were uploaded, including the hidden `_next/` directory
- Check the `.htaccess` was created in the frontend root (not inside `_next/`)

### API CORS errors in browser console
- Confirm `CORS_ALLOWED_ORIGINS=https://hmx.blackraventechnologies.in` in backend `.env`
- Run `php artisan config:clear && php artisan config:cache` after any `.env` change

### Composer platform check error on server
```bash
composer install --no-dev --optimize-autoloader --ignore-platform-req=php
```

### Admin login rejected (credentials do not match)
The seeder only creates the admin user on first run. If migrating from a previous database that already had the user with a different password:
```bash
php artisan tinker --execute="App\Models\User::where('email','admin@hmxmarine.com')->update(['password' => Hash::make('a55177c4b61c188f1663')]);"
```

---

## Quick Reference — Key Files

| File | Purpose |
|---|---|
| `backend/.env.production.backup` | Production environment values — copy to `.env` before deploy |
| `frontend/.env.local` | Frontend API URLs — must point to production before build |
| `frontend/out/` | Pre-built static export — upload contents to Hostinger |
| `hmx-frontend-static.zip` | Zipped version of `out/` for quick upload |
| `docs/brand-assets/` | Official logo files and brochure PDF |
