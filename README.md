# NAP Monitoring System

Laravel 13 application for managing network inventory and subscriber connections. It provides administrator and department-role sign-in, OLT/LCP/NAP and subscriber management, a network map, dashboard summaries, and period-based reports.

## Monitoring scope

The application currently manages saved inventory and status fields. It does not poll equipment or communicate with OLTs, LCPs, or NAPs over SNMP, SSH, or a vendor API. Device health, alerting, and polling schedules require a separately designed integration.

Billing, invoices, and payments are outside the system scope. Reports summarize subscriber and network equipment additions and activity.

## Requirements

- PHP 8.3+
- Composer
- MySQL-compatible database
- Node.js and npm to build frontend assets

## Fresh local setup

These migrations are for an empty database. Existing databases need a schema and migration-history review before migrations are applied.

1. Create a new database for the application.
2. Install dependencies and configure the environment:

   ```powershell
   composer install
   Copy-Item .env.example .env
   php artisan key:generate
   ```

3. Set the database connection values in `.env`, then create the schema:

   ```powershell
   php artisan migrate
   ```

4. Build assets and start the local server:

   ```powershell
   npm install
   npm run build
   php artisan serve
   ```

5. Open `/setup` to create the first administrator. The database seeder does not create a default login account.

## Existing database adoption

The current project and existing database migration history do not match: the repository’s base migrations are pending in the configured database, while later role migrations are recorded as applied. Do not run `php artisan migrate`, `migrate:fresh`, or rollback commands against an existing database until its schema has been compared with these repository migrations and a backup is available. The project does not automatically adopt or alter an existing schema.

## Production checklist

- Set `APP_ENV=production`, `APP_DEBUG=false`, and `SESSION_SECURE_COOKIE=true` behind HTTPS.
- Keep `.env` and production credentials outside version control and deliver them through the deployment environment.
- Install production dependencies and build assets:

  ```sh
  composer install --no-dev --optimize-autoloader
  npm ci
  npm run build
  ```

- Back up the database before any schema change. Review migration status and the target database before applying migrations.
- Cache application configuration and routes after production environment values are set:

  ```sh
  php artisan config:cache
  php artisan route:cache
  php artisan view:cache
  ```

- Queue configuration currently defaults to synchronous processing and the application has no queued monitoring jobs. No worker or scheduler setup is currently required by application code.
- Configure external database backups, error reporting, and uptime monitoring in the deployment environment. Laravel’s `/up` endpoint provides a basic application health check.
