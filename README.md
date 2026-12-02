# NAP Monitoring System

Laravel foundation for a network-only monitoring and subscriber management system.

## Scope

The planned network chain is **OLT → LCP → NAP → Subscriber**, with modem and package assignments. Billing, invoices, and payments are outside the system scope. The attached core documentation describes Laravel 13, PHP 8.3, MySQL, Livewire 3, and Filament 3 with `/admin` and `/portal` panels.

This repository currently contains the Laravel application scaffold and environment defaults. Domain models, migrations, Filament panels, authorization, and monitoring flows are follow-up work.

## Requirements

- PHP 8.3+
- Composer
- MySQL

## Local setup

1. Create a MySQL database named `nap_monitoring` (or update the database values in `.env`).
2. Install dependencies with `composer install`.
3. Run the migrations with `php artisan migrate`.
4. Start the app with `php artisan serve`.

The environment defaults use MySQL, file sessions, database cache, and a synchronous queue. Update local credentials in `.env`; do not commit that file.

