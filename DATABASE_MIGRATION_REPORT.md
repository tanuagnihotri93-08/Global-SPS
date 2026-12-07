# Global SPS Database Migration Report

## Summary

- **Conversion date:** 2026-12-07
- **Source:** SQLite at `database/database.sqlite`
- **Target:** MySQL-compatible MariaDB 10.4.32 (XAMPP), database `global_sps`
- **Laravel connection:** `mysql`
- **Result:** Converted; source and target row values match across all 18 tables.

The original SQLite database was not modified. A separate verified backup was created at:

`C:\xampp\htdocs\global-sps-backups\GlobalSPS_SQLITE_PRE_MYSQL_20261207_1135.sqlite`

The source and backup SHA-256 values match:

`A3B267CD43FBD516DF10BD4C43FBDDA1986BB6F7E6EA86C42561E27CD3298FB7`

## Database Analysis

- SQLite `PRAGMA integrity_check`: `ok`
- SQLite foreign-key violations: none
- Views/triggers: none
- Tables and migrations: 18 tables; all 9 recorded migrations were applied
- SQLite declared types were mapped by the Laravel migrations to MariaDB types, including unsigned integer IDs, `VARCHAR`, text, `TIMESTAMP`, and boolean `TINYINT(1)`. The enquiry `details` JSON column is represented by MariaDB as `LONGTEXT` with JSON validation.
- The target has 37 indexes, including 18 primary keys; 8 unique constraints; 4 foreign-key constraints; and 1 check constraint.
- IDs, timestamps, product soft-delete values, user-role assignments, permissions, and JSON enquiry details were preserved.

### Migrations

All source migration records are present in the MySQL `migrations` table:

1. `0001_01_01_000000_create_users_table`
2. `0001_01_01_000001_create_cache_table`
3. `0001_01_01_000002_create_jobs_table`
4. `2026_11_27_103332_create_permission_tables`
5. `2026_11_28_000001_create_products_table`
6. `2026_11_30_000001_create_categories_table`
7. `2026_11_30_000002_create_enquiries_table`
8. `2026_11_30_000003_add_is_active_to_users_table`
9. `2026_11_30_000004_create_settings_table`

## Record Counts

Counts are exact SQL `COUNT(*)` results. The converted MySQL database matches SQLite in every row below.

| Table | SQLite before | MySQL after |
|---|---:|---:|
| `cache` | 9 | 9 |
| `cache_locks` | 0 | 0 |
| `categories` | 3 | 3 |
| `enquiries` | 3 | 3 |
| `failed_jobs` | 0 | 0 |
| `job_batches` | 0 | 0 |
| `jobs` | 0 | 0 |
| `migrations` | 9 | 9 |
| `model_has_permissions` | 0 | 0 |
| `model_has_roles` | 2 | 2 |
| `password_reset_tokens` | 0 | 0 |
| `permissions` | 12 | 12 |
| `products` | 10 | 10 |
| `role_has_permissions` | 19 | 19 |
| `roles` | 3 | 3 |
| `sessions` | 2 | 2 |
| `settings` | 10 | 10 |
| `users` | 2 | 2 |

### Important data checks

| Data set | SQLite | MySQL | Result |
|---|---:|---:|---|
| Users | 2 | 2 | Match |
| Roles | 3 | 3 | Match |
| Permissions | 12 | 12 | Match |
| Products | 10 | 10 | Match |
| Categories | 3 | 3 | Match |
| Enquiries | 3 | 3 | Match |

Rows were compared table-by-table, not only by count. No column or row-value mismatches were found. All four MySQL foreign-key constraints have zero violations.

## Shareable MySQL Export

Created at the project root:

`GlobalSPS_MySQL_Database.sql`

- Contains MySQL-compatible table definitions, indexes, constraints, migrations, and application data.
- Includes all 18 table structures.
- The local `cache`, `cache_locks`, and `sessions` table contents are omitted; their empty table structures are retained.
- No `.env` file or environment configuration credentials are included.
- Size: 20,958 bytes
- SHA-256: `7B2D9833C8BE2C7739F52F2108FB34B9479C402B531752A8B03E3DA644EE1C0F`

The dump was imported into a fresh temporary MariaDB database. All 18 tables and all included rows matched the converted database, including exact values for the users, roles, permissions, products, categories, enquiries, settings, and migration tables. Cache/session tables were empty as intended. The temporary verification database was removed after the successful check.

**Sharing warning:** The dump contains application user records, including stored password hashes. Share it only in an authorized, private team channel; never post it publicly.

## Configuration and Testing

- `.env` now selects the MySQL connection and the local conversion database.
- `.env.example` documents MySQL settings with placeholder username/password values only.
- `php artisan migrate:status`: all 9 migrations reported `Ran`.
- Laravel MySQL smoke test: connected with driver `mysql`; read counts for users, roles, permissions, products, categories, and enquiries successfully.
- `php artisan test`: **35 passed, 220 assertions**.
- The test suite uses SQLite `:memory:` as configured in `phpunit.xml`; the full suite therefore did not execute against MySQL. MySQL was separately verified through Laravel’s connection, migration status, exact row comparisons, FK checks, and fresh-dump import.

## Warnings and Deployment Notes

1. The conversion target is XAMPP MariaDB 10.4.32, not Oracle MySQL. It uses Laravel’s MySQL driver and accepted the export, but validate against the exact database version and SQL mode used by the deployment server.
2. The local XAMPP account is for development only. Configure a dedicated least-privilege database account and a strong secret in the deployment server’s `.env`; do not commit or share those values.
3. Cache and session rows are intentionally absent from the shareable SQL export. The application will recreate these as needed.

### Deployment steps

1. Back up the deployment database and create an empty MySQL/MariaDB database with `utf8mb4`.
2. Configure the deployment `.env` with `DB_CONNECTION=mysql`, the deployment host/port/database, and its private database credentials.
3. Import the export into the selected database:

   ```sh
   mysql --host=<host> --port=<port> --user=<user> -p <database> < GlobalSPS_MySQL_Database.sql
   ```

4. Check `php artisan migrate:status`. The dump includes migration history; run `php artisan migrate --force` only to apply genuinely pending migrations.
5. Set production-safe application settings (including `APP_DEBUG=false`) and rebuild Laravel's config cache.
6. Verify admin authentication, CMS permissions, product listing, enquiries, and uploaded-file paths in the deployment environment.

### Rollback

The original `database/database.sqlite` remains unchanged, and the separate backup above is available. To return this local workspace to SQLite, restore its prior `DB_CONNECTION=sqlite` setting in `.env`; SQLite remains the original source database. For a deployed MySQL rollback, restore the pre-deployment MySQL backup and its previous connection configuration. Do not use `migrate:fresh` against either database.
