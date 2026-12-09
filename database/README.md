# Database

Toyaab Handle uses MySQL through PDO with prepared statements.

- `schema.sql` - the full fresh-install schema through Phase 9.1, including
  service credential hashes, quota counters, redacted request logs and rate limits.
  It drops/recreates tables: never import it over live data.
- `migrations/` - incremental `.sql` files, named `NNN_description.sql`, applied
  in order. Each phase that changes the database adds a migration here and
  records it in `Project_Notebook.md`.

Import on cPanel: phpMyAdmin > select the database > Import > choose the file.

For an existing Phase 8.2 installation apply only `007_security_rate_limits.sql` once.
For an existing Phase 7 installation apply `006_service_api.sql` and
`007_security_rate_limits.sql` in order.
Fresh imports already include migrations 001–007; do not apply them again.
No credential secret or production service row is seeded. See
`docs/SERVICE_API.md` for private CLI credential provisioning after deployment.
