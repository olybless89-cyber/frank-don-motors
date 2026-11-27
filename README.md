# FDGLM — Fran Don Global Links Motors Ltd

Car dealership website with inventory, search and filters, car galleries, inspection booking, sell/swap requests, saved cars, and an admin panel.

**Stack:** plain PHP 8.3 + PDO (no framework). Uses PostgreSQL when `DATABASE_URL` is set, otherwise SQLite in `data/`.

## Pages
- `/` home · `/cars` listing with filters and sorting · `/cars/{slug}` detail (gallery, lightbox, WhatsApp enquiry, inspection booking, payment estimator)
- `/sell` sell or swap · `/saved` saved cars (stored in the browser) · `/about` · `/contact` · `/privacy` · `/terms` · `/sitemap.xml`
- `/admin` — dashboard, cars (add/edit/delete, multi-photo upload, cover photo, featured, sold/reserved/hidden), enquiries, business settings, password

## Environment variables
| Key | Purpose |
|---|---|
| `DATABASE_URL` | Postgres connection string (recommended in production so cars, photos and enquiries persist) |
| `ADMIN_EMAIL` / `ADMIN_PASSWORD` | First admin account, created on first boot |
| `DATA_DIR` | Optional SQLite folder (default `data/`) |

Uploaded photos are stored in the database, so they survive redeploys when Postgres is used.

## Run locally
```bash
php -S localhost:8000 -t public public/index.php
```

## Deploy (Render)
Docker web service from this repo. The build downloads the original listing photos into `public/uploads/seed/`.

Powered by [DWO](https://digitalweboracleict.com).
