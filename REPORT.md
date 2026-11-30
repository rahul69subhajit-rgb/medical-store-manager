# MediStock final report

## Summary

MediStock was rebuilt from a broken legacy MySQL demo into a single PHP
application backed by NeonDB serverless PostgreSQL. The legacy app consisted of
two incompatible codebases, duplicate handlers and static mockups that could not
run together. It was audited, documented and removed. The new application uses
one front controller, a small router, repositories for all queries, controllers
for each feature area, PHP views inside shared layouts, and a design system
driven by tokens. Every plan section except live browser viewport verification
is complete.

## Database migration

- All persistence now goes through a PDO pgsql singleton with TLS.
- `database/schema.sql` defines 14 tables: users, settings, categories,
  suppliers, customers, medicines, purchases, purchase_items, stock_batches,
  sales, sale_items, stock_adjustments, activity_logs and login_attempts.
- The schema adds constraints, updated_at triggers, trigram indexes for fuzzy
  search and btree indexes for dates, foreign keys and audit lookups.
- `database/seed.sql` loads the admin `admin@medistock.com` with bcrypt hashed
  `admin@123`, a staff account, store settings, nine categories, five suppliers,
  five customers, 15 medicines, 20 stock batches, 3 purchases, 8 sales and
  sample audit data.
- `database/migrate.php` creates the schema when missing, adds the
  `animations_enabled` column incrementally on older databases, seeds empty
  databases and supports `--fresh` for a destructive rebuild.
- All local MySQL code and SQL files were deleted. Schema, seed and README were
  updated together when the animation preference column was added.
- The live Neon database was rebuilt with `--fresh` after testing, returning it
  to the documented seed state.

## Pages and features

- Landing page with feature overview and calls to action.
- Animated sign in, terms of service and privacy policy.
- Dashboard with today sales, today profit, entity counts, recent sales, low
  stock watch and expiry watch.
- Medicines with filters, status badges, create, edit and archive.
- Categories, suppliers and customers with search, pagination and CRUD.
- Customer purchase history and printable sales invoices.
- Inventory batch listing with expiry badges and recorded stock adjustments.
- Purchases with multiple lines, automatic tax calculation and stock batch
  creation.
- Billing with a live cart and server side first expiry first out allocation.
  Stock is deducted inside a transaction and expired or empty batches are
  skipped.
- Sales history with date filters and invoice print view.
- Reports for sales, purchases, profit, stock and expiry with CSV export that
  neutralises spreadsheet formula prefixes.
- Users and roles, store settings, self service password change, animation
  preference and an activity log.
- Styled 404 and 500 pages with central error handling.

## Security measures

- Every POST route requires a CSRF token checked with `hash_equals`.
- All SQL uses prepared statements or fixed literal queries, with no
  interpolation of request values.
- All dynamic view output passes through the `e()` helper. JSON embedded in
  script tags uses hex escaping.
- Sessions are hardened with HttpOnly, SameSite=Lax, HTTPS aware Secure cookie,
  strict mode, lifetime checks and ID regeneration on login.
- Passwords are bcrypt hashes; failed logins are rate limited per email and IP
  using database backed counters.
- The default admin credential is clearly marked for rotation after first
  login. No secret is stored in source; `.env` is ignored and untracked.
- The root `.htaccess` blocks direct access to application, database, storage
  and view directories.

## Animation system

- `public/assets/js/motion.js` exposes an essential tier and a secondary tier.
- Essential feedback uses short Anime.js transitions for toasts and validation.
- Secondary motion covers ring drift, staggered entrances, reveal on scroll,
  number counters and page transitions.
- Secondary motion runs only when the persistent Animations toggle is on. The
  preference is a `users.animations_enabled` column, mirrored in the session,
  and is switchable from the topbar and profile page.
- `prefers-reduced-motion` is checked at runtime and in CSS, and
  `html[data-motion="off"]` forces transitions to near zero duration.
- Icons are Lucide SVG elements from a local vendor build. There are no emojis,
  no em dashes and no en dashes in the application copy or documentation.

## Performance work

- One front controller and router avoid repeated bootstrap code.
- Repository queries are parameterised, indexed and paginated at 20 rows per
  page.
- Billing, purchases and stock adjustments run inside single transactions with
  row locks on the batches they allocate.
- Assets are self hosted, cache busted by file modification time and served
  with compression and expiry headers from `public/.htaccess`.
- Static queries for dashboard counts are collapsed into one database round
  trip where practical.

## Folder structure

```text
app/Core            env, database, session, auth, csrf, router, view, logging
app/Controllers     one controller per feature area
app/Repositories    all SQL and transaction logic
app/Support         pagination and validation
app/routes.php      route map and middleware
views/layouts       app, public and auth layouts
views/              feature views and a pagination partial
public/index.php    front controller
public/assets       css, js, fonts and vendor libraries
database            schema.sql, seed.sql and migrate.php
docs/audit.md       legacy audit findings
storage/logs        runtime logs
PROGRESS.md         plan checklist and next action
README.md           setup and feature guide
```

## Full commit list on main

- `d452a19` chore: snapshot legacy mysql codebase before revamp
- `2cb6f76` feat: add app skeleton with env loader, pdo postgres singleton, router and front controller
- `dd819b1` feat: add postgres schema, seed data and neondb migrate script
- `5a58c31` fix: use plain endpoint option form for neon dsn and unit constraint
- `99b1439` style: add design system base stylesheet and progress tracker
- `4d25af7` chore: remove legacy mysql app and record audit
- `9fb911c` feat: add repositories, validation and pagination helpers
- `47b600d` feat: add controllers and routes for all features
- `15cdf0e` feat: add views and responsive stylesheets
- `85db187` feat: add anime motion and interaction scripts
- `ad32751` docs: update readme and progress tracker
- final commit: docs: add final delivery report

## Setup and run

1. Clone the repository on branch `main`.
2. Copy `.env.example` to `.env` and fill in the Neon connection details.
3. Run `php database/migrate.php`, or `--fresh` on a disposable database.
4. Serve the project root with Apache so the root `.htaccess` routes to
   `public/index.php`, or point a virtual host docroot at `public/`.
5. Open `http://localhost/MedicalStoreManagement/` and sign in with
   `admin@medistock.com` and `admin@123`. Change the password immediately.

For a local CLI smoke server use `php -S 127.0.0.1:8765 -t public` with a small
router that returns false for existing static files and otherwise requires
`public/index.php`.

## Testing performed

- `php -l` passed on every PHP file and `node --check` passed on every app
  JavaScript file.
- HTTP pass: landing, terms, privacy, login, 404, all authenticated GET routes,
  CSV headers and guest redirects.
- Login success and failure, missing CSRF rejection, logout and protected route
  redirect.
- CRUD for categories, medicines, suppliers, customers, users and settings.
- Purchase creation increased stock, an inventory adjustment was recorded, a
  bill created a sale and deducted stock from the earliest expiry batch, and
  the CSV body contained the expected header and rows.
- Animation toggle off and on persisted across requests, password change and
  restore worked, and no PHP errors were logged in the final pass.

## Known limitations and next steps

- Browser driven visual verification at 360px, 768px and 1280px, and live
  reduced motion emulation, are UNVERIFIED. No browser automation driver was
  available in this environment. The responsive CSS breakpoints and reduced
  motion guards were reviewed statically and are present in the shipped files.
- The demo stock includes batches with future and past expiries driven by the
  current date in `seed.sql`; rerun the seed on a fresh database to refresh
  those relative dates.
- Next step: open the app in a browser at the three target widths, confirm the
  motion toggle and OS reduced motion behaviour visually, then note the result
  in `PROGRESS.md`.
