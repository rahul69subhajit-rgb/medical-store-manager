# MediStock progress

Checklist for the project plan. Status values: DONE, PARTIAL, NOT STARTED, UNVERIFIED.
DONE means the code exists, works, is committed and is pushed. Update this file after
every completed item and commit it with the related work.

## 0 Audit

- [DONE] Legacy app audited; findings recorded in `docs/audit.md`.
- [DONE] Legacy MySQL files, duplicate handlers and static mockups removed.

## 1 NeonDB migration

- [DONE] PDO pgsql singleton with TLS and endpoint option in `app/Core/Database.php`.
- [DONE] `database/schema.sql` with 14 tables, indexes, triggers and constraints.
- [DONE] `database/seed.sql` with default admin, staff and demo pharmacy data.
- [DONE] `database/migrate.php` with create, incremental and `--fresh` modes.
- [DONE] All local MySQL code and SQL files removed; live schema rebuilt from the new files.

## 2 Environment

- [DONE] `.env.example`, ignored `.env`, env loader and hardened session config.

## 3 Login

- [DONE] Animated split screen login with Lucide icons.
- [DONE] Admin `admin@medistock.com` / `admin@123` seeded with a verified bcrypt hash.
- [DONE] Login limiter, CSRF, session regeneration and activity logging.

## 4 Legal pages

- [DONE] Terms and Privacy pages with routes, views and footer links.

## 5 UI redesign

- [DONE] Deep blue gradient tokens and self hosted fonts in `base.css`.
- [DONE] Concentric circle line motif on login, landing and workspace.
- [DONE] Pill navbar and pill buttons, Lucide icons only, no emojis or long dashes.
- [DONE] Layouts, shared panels, tables, toasts, modals and responsive breakpoints.

## 6 Animation system

- [DONE] Anime.js `motion.js` with essential and secondary tiers.
- [DONE] Persistent per user Animations toggle in the topbar and profile.
- [DONE] Page transitions, staggered entrances, counters and decorative rings.
- [DONE] `prefers-reduced-motion` and `data-motion="off"` respected throughout.

## 7 Features

- [DONE] Landing, dashboard, medicines, categories, inventory and suppliers.
- [DONE] Purchases with batch creation, customers with history and FEFO billing.
- [DONE] Sales history, printable invoices and five report types with CSV export.
- [DONE] Users and roles, settings, profile, activity log, 404 and 500 pages.

## 8 PHP quality

- [DONE] Final review, `php -l` on all PHP files and `node --check` on all scripts.
- [DONE] No PHP errors or warnings in the final authenticated HTTP pass.

## 9 Git workflow

- [DONE] Main only, small lowercase imperative commits, pushed to origin after sections.

## 10 Documentation

- [DONE] README rewritten for NeonDB setup, features, security and layout.

## 11 Testing

- [DONE] Infrastructure: PHP 8.2 with pdo_pgsql, Neon connection, schema and seed verified.
- [DONE] Login success, failure, CSRF rejection, logout and protected route redirects.
- [DONE] CRUD for categories, medicines, suppliers, customers, users and settings.
- [DONE] Purchases, stock adjustment, billing end to end, FEFO deduction and CSV export.
- [DONE] All GET feature routes, 404, 500 view render and animation toggle persisted.
- [DONE] Apache subfolder deployment verified over HTTP: root, login, protected routes,
  assets, blocked app paths, login and logout redirects.
- [UNVERIFIED] Browser visual confirmation at 360px, 768px and 1280px, and live
  reduced motion emulation. CSS breakpoints and JS guards exist and were statically
  checked, but no browser was driven in this environment.

## 12 Final report

- [DONE] `REPORT.md` written with the full delivery summary and commit list.

## Next action

Open the app in a browser at 360px, 768px and 1280px and record the visual and reduced motion results in this file.
