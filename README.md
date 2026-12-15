> **cPanel hosting:** see [CPANEL.md](CPANEL.md). Upload the zip to public_html and open the site; a one-time setup page connects MySQL.

# FDGLM — Fran Don Global Links Motors Ltd

Car dealership website with inventory, search and filters, car galleries, inspection booking, sell/swap requests, saved cars, and an admin panel.

**Stack:** plain PHP 8.3 + PDO (no framework). Uses PostgreSQL when `DATABASE_URL` is set, otherwise SQLite in `data/`.

## Pages
- `/` home · `/cars` listing with filters and sorting · `/cars/{slug}` detail (gallery, lightbox, WhatsApp enquiry, inspection booking, payment estimator)
- `/sell` sell or swap · `/saved` saved cars (stored in the browser) · `/about` · `/contact` · `/privacy` · `/terms` · `/sitemap.xml`
- `/admin` — dashboard, cars (add/edit/delete, multi-photo upload, cover photo, featured, sold/reserved/hidden), enquiries, business settings, password

## Gallery
`/gallery` shows photos and videos (uploaded in Admin › Gallery, or YouTube/TikTok/Instagram/Facebook links). Items can be linked to a car, which adds a **Buy on WhatsApp** button. Uploaded files go to Neon Object Storage (S3-compatible, 5 GB free); video cover images are made with ffmpeg.

## Environment variables
| Key | Purpose |
|---|---|
| `DATABASE_URL` | Postgres connection string (recommended in production so cars, photos and enquiries persist) |
| `ADMIN_EMAIL` / `ADMIN_PASSWORD` | First admin account, created on first boot |
| `DATA_DIR` | Optional SQLite folder (default `data/`) |
| `S3_ENDPOINT`, `S3_REGION`, `S3_BUCKET`, `S3_ACCESS_KEY`, `S3_SECRET_KEY` | Neon Object Storage for gallery photos/videos and car photos |
| `S3_PUBLIC_URL` | Optional public base URL for the bucket (defaults to endpoint/bucket) |

Uploaded photos are stored in the database, so they survive redeploys when Postgres is used.

## Run locally
```bash
php -S localhost:8000 -t public public/index.php
```

## Deploy (Render)
Render › New › Blueprint › this repo (uses `render.yaml`), then fill in the secret values. Or create a Docker web service manually. The build downloads the original listing photos into `public/uploads/seed/`.

Powered by [DWO](https://digitalweboracleict.com).
