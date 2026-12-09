# Database

Toyaab Handle uses MySQL through PDO with prepared statements.

- `schema.sql` - the full fresh-install schema through Phase 11.1, including
  service credential hashes, rate limits, admin roles, profile moderation,
  reserved handles, reports and admin audit logs.
  It drops/recreates tables: never import it over live data.
- `migrations/` - incremental `.sql` files, named `NNN_description.sql`, applied
  in order. Each phase that changes the database adds a migration here and
  records it in `Project_Notebook.md`.

Import on cPanel: phpMyAdmin > select the database > Import > choose the file.

For an existing Phase 9/10 installation apply only `008_admin_moderation.sql` once.
For an existing Phase 8.2 installation apply `007_security_rate_limits.sql` and
`008_admin_moderation.sql` in order.
For an existing Phase 7 installation apply `006_service_api.sql`,
`007_security_rate_limits.sql` and `008_admin_moderation.sql` in order.
Fresh imports already include migrations 001–008; do not apply them again.
No admin account, credential secret or production service row is seeded.
Use `php bin/admin-users.php grant <email-or-handle> admin` via CLI to promote
an administrator after setup, and see `docs/SERVICE_API.md` for service credentials.
