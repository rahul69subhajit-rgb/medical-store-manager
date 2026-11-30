# MediStock progress

Checklist for the project plan. Status values: DONE, PARTIAL, NOT STARTED, UNVERIFIED.
DONE means the code exists, works, is committed and is pushed. Update this file after
every completed item and commit it with the related work.

## 0 Audit

- [PARTIAL] Legacy app audited. Findings are in local ignored `.ccode/` notes, not in the repo.

## 1 NeonDB migration

- [DONE] PDO pgsql singleton with TLS and endpoint option in `app/Core/Database.php`.
- [DONE] `database/schema.sql` with 14 tables, indexes, triggers and constraints.
- [DONE] `database/seed.sql` with default admin, staff and demo pharmacy data.
- [DONE] `database/migrate.php` with create and `--fresh` modes.
- [NOT STARTED] Remove all local MySQL code and SQL files.

## 2 Environment

- [DONE] `.env.example`, `.env` ignored, hardened session config and env loader.

## 3 Login

- [PARTIAL] Admin `admin@medistock.com` / `admin@123` seeded with a verified bcrypt hash.
- [NOT STARTED] Animated login controller, view and form handling.

## 4 Legal pages

- [NOT STARTED] Terms and Privacy routes exist, no controller or view.

## 5 UI redesign

- [PARTIAL] `public/assets/css/base.css` design system written, uncommitted at resume.
- [NOT STARTED] Layouts, pill navbar, concentric circle motif, Lucide icons in views.

## 6 Animation system

- [NOT STARTED] Anime.js vendor file present. No motion module, tiers, toggle or transitions.

## 7 Features

- [NOT STARTED] Routes declared. No controllers, repositories or feature views.
- [NOT STARTED] Landing, dashboard, medicines, categories, inventory, suppliers.
- [NOT STARTED] Purchases, customers, FEFO billing, sales history and invoices.
- [NOT STARTED] Reports with CSV export, users and roles, settings, activity log.
- [NOT STARTED] 404 and 500 error pages.

## 8 PHP quality

- [NOT STARTED] Final review, static checks and optimisation.

## 9 Git workflow

- [DONE] Main only, small lowercase imperative commits, pushed to origin after sections.
- [PARTIAL] Future commits still to follow the same convention.

## 10 Documentation

- [PARTIAL] README still describes the legacy MySQL app and old credentials.

## 11 Testing

- [PARTIAL] Infrastructure checked: PHP 8.2 with pdo_pgsql, Neon connected, schema and seed
  verified, admin hash verified. No functional or browser test pass yet.

## 12 Final report

- [NOT STARTED] `REPORT.md`.

## Next action

Commit `public/assets/css/base.css` together with this `PROGRESS.md`, then remove the legacy MySQL files.
