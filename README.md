# MediStock

MediStock is a PHP medical store manager built on NeonDB serverless PostgreSQL.
It covers the counter workflow from supplier delivery to printed invoice, with
batch level stock control and first expiry first out allocation.

## Requirements

- PHP 8.2 or newer with `pdo_pgsql`, `mbstring` and `openssl`
- Apache with `mod_rewrite` (XAMPP works)
- A NeonDB PostgreSQL database and its connection string details

## Setup

1. Put the project in `C:\xampp\htdocs\MedicalStoreManagement`.
2. Copy `.env.example` to `.env` and fill in the real Neon values:
   `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`, and
   `DB_ENDPOINT_ID` when the PHP build needs explicit SNI routing.
   Keep `APP_ENV=local` while developing.
3. Create the schema and seed data:

   ```bash
   php database/migrate.php
   ```

   Use `php database/migrate.php --fresh` to drop, rebuild and reseed.
   This is destructive and should only be used on a disposable database.
4. Point Apache at the project root. The root `.htaccess` sends every request
   to `public/index.php` and blocks access to `app`, `database`, `storage` and
   `views`. With a virtual host, point the document root at `public/` instead.
5. Open `http://localhost/MedicalStoreManagement/`.

## Demo login

- Email: `admin@medistock.com`
- Password: `admin@123`
- Staff: `staff@medistock.com` with the password from your seed file

The admin password is stored as a bcrypt hash. Change it after the first sign
in from the profile page.

## Features

- Landing page, animated sign in, terms and privacy pages
- Dashboard with KPIs, low stock and expiry watch lists
- Medicine catalogue with categories, search, filters and pagination
- Batch inventory with expiry tracking and recorded stock adjustments
- Suppliers, purchases and multi line stock inward entries
- Customers with purchase history
- Billing that allocates the earliest expiring batch first and deducts stock
- Sales history, invoice view and a printable invoice
- Sales, purchase, profit, stock and expiry reports with CSV export
- User accounts with admin and staff roles
- Store settings, self service password change and an activity log
- 404 and 500 error pages

## Animation system

Anime.js powers two tiers. Essential feedback stays quick and clear, while
decorative motion (concentric rings, staggered entrances, counters and page
transitions) runs only when the Animations toggle is on. The toggle is stored
per user in the database. Both tiers honour `prefers-reduced-motion`. Icons are
Lucide SVGs loaded from a local vendor file, and fonts are self hosted.

## Security

- One front controller with a small router and per route middleware
- NeonDB access only through PDO pgsql with TLS and prepared statements
- CSRF tokens required on every POST and checked with `hash_equals`
- Session hardening, regeneration on login and a database backed login limiter
- Escaped output in every view and no credentials in source files
- Central error handling with logs stored under `storage/logs/`

## Project layout

```text
app/Core        session, auth, csrf, env, database, router, view and helpers
app/Controllers one controller per feature area
app/Repositories all database queries and transactions
app/Support      pagination and validation helpers
app/routes.php  the route map
views/          layouts, feature views and shared partials
public/         front controller, CSS, JavaScript, fonts and vendor scripts
database/       PostgreSQL schema, seed data and migrate.php
docs/           legacy audit notes
storage/logs/   runtime application logs
PROGRESS.md     plan checklist and next action
```

## Testing and checks

- `php -l` passes for all PHP files and `node --check` passes for all app scripts
- Login success and failure, logout, CSRF rejection and all feature routes were
  exercised over HTTP against the seeded Neon database
- CRUD was exercised for categories, medicines, suppliers, customers, users and
  settings; purchases and billing were exercised end to end including stock
  increase, FEFO deduction and CSV export
- Visual checks at 360px, 768px and 1280px and browser animation checks are
  described in `REPORT.md`

## Documentation

- `PROGRESS.md` tracks plan status and the next action
- `docs/audit.md` records the legacy application audit
- `REPORT.md` is the final delivery report
