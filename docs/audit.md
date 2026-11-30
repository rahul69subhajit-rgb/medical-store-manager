# Legacy audit

The snapshot before the rebuild contained two parallel apps plus static mockups.

## Findings

- Root pages and `php/*` handlers called `require_login()`, `getDB()` and similar
  helpers that were never defined, so they failed at startup.
- Two incompatible MySQL schemas existed: `database/medical_store.sql` and
  `database/database.sql`. Importing either broke part of the old app.
- `php/config.php` held a real database password in source, and a diagnostic
  page printed database errors without authentication.
- `css/php/` was a stray duplicate of application PHP files.
- `index.html` and `dashboard.html` were static mockups with no working form
  handler or navigation.
- Store identity, tax rate and category lists were hardcoded in several pages.
- All SQL used parameters and most output was escaped, but there was no CSRF
  protection on GET based delete links and no central error handling.

## Resolution

The legacy app, its SQL files and the static mockups were removed. The rebuild
uses one front controller, NeonDB through PDO pgsql, a single schema and seed,
prepared statements, CSRF on every POST, central error handling and escaped
output in views.
