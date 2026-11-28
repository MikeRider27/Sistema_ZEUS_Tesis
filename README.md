# Sistema ZEUS

**English** · [Español](README.es.md)

Management system for an auto repair shop and spare-parts store: customers,
vehicles, supplier purchasing, work orders, invoicing and cash register.

Thesis project by **Miguel Ángel Villalba Cabañas** for the degree of
**Licenciatura en Análisis de Sistemas Informáticos**, presented in
November 2019.

The original thesis was written in native procedural PHP (no framework). This
year the project was fully rewritten on Laravel using an MVC architecture,
keeping the original database and business logic. The 2019 native-PHP code is
kept in [`legacy/`](legacy/) for historical reference.

## Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 13 on **PHP 8.4.27** (pinned) |
| Database | PostgreSQL 16 |
| Infrastructure | Docker Compose: PHP-FPM, Nginx, PostgreSQL, queue worker |
| Frontend | AdminLTE (Bootstrap 3), inherited and adapted from the original system |

## Requirements

- Docker and Docker Compose v2

You don't need PHP, Composer or PostgreSQL installed locally. The whole stack,
database included, runs in containers.

## Getting started

```sh
cp .env.example .env        # optional: created automatically on first start
docker compose up -d --build
```

The application is available at **http://localhost:8100**.

On first start the `app` container automatically:

1. runs `composer install` if `vendor/` is missing (the source is bind-mounted,
   so the image's own `vendor/` is hidden),
2. creates `.env` from `.env.example` if it doesn't exist,
3. generates `APP_KEY` if it's empty,
4. runs pending migrations (`php artisan migrate --force`).

The first start can take a few minutes while dependencies install. Nginx and
the queue worker wait until PHP-FPM reports healthy.

### Host ports

| Service | Default | Variable in `.env` |
|---|---|---|
| Web app | `8100` | `APP_PORT` |
| PostgreSQL | `5433` | `DB_FORWARD_PORT` |

### Useful commands

```sh
docker compose ps                         # status and health of each service
docker compose logs -f app                # application / PHP-FPM logs
docker compose exec app php artisan test  # run the test suite
docker compose exec app php artisan tinker
docker compose down                       # stop (keeps the database volume)
docker compose down -v                    # stop AND delete the database volume
```

## Demo accounts

| Username | Password | Group |
|---|---|---|
| `MAVC` | `123` | ROOT (full access) |
| `LION` | `123` | General Manager |

## Database

By default `docker compose up` starts a `db` container with PostgreSQL 16
(`postgres:16.14-alpine`). On an **empty** `db_data` volume it loads
`docker/postgres/init.sql`, a full dump of the already-corrected schema and
data. If the volume already exists, Postgres skips the dump and keeps the
current data. To restore from scratch, run `docker compose down -v` and then
`docker compose up -d`.

Schema changes made after the dump live in `database/migrations/` and run
automatically when the `app` container starts. For example,
`add_audit_timestamps_to_document_tables` adds `created_at`/`updated_at` to
the 19 transactional document tables. The migrations are idempotent, so they
are safe to run on a database that already has the columns.

### Using an external PostgreSQL server

Edit `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD` in
`.env`. To load the initial data into that server:

```sh
docker run --rm -i -e PGPASSWORD=<password> postgres:16-alpine \
  psql -h <host> -U <user> -c "CREATE DATABASE golden_zeus"
docker run --rm -i -e PGPASSWORD=<password> postgres:16-alpine \
  psql -h <host> -U <user> -d golden_zeus < docker/postgres/init.sql
docker compose up -d   # applies pending migrations on top
```

### Origin of the schema

The original schema was restored from `legacy/golden_zeus.backup` (the legacy
system's backup) and corrected before the dump was generated:

- added auto-increment sequences to about 60 primary keys that had none (the
  legacy system generated IDs by hand),
- added missing indexes on foreign-key columns,
- fixed the type of `motivo_garantia.id_motgar`, which was `date` instead of
  integer,
- normalized `paginas.pag_direc` (the route slug for each module), replacing
  the original PHP file names with clean slugs.

## System structure

Access to each module is controlled per user group through a permission
matrix (read / create / edit / delete), managed from
**Administrar Accesos → Permisos**. Modules are grouped into:

- **Mantenimiento y Seguridad**: customers, vehicles, staff, suppliers, catalogs
- **Gestión de Compras**: purchase requests, purchase orders, purchase invoices, credit/debit notes, stock adjustments
- **Gestión de Servicios**: vehicle intake, diagnosis, quote, work order, quality control
- **Gestión de Facturación**: cash register open/close, invoicing, collections, cash count
- **Gestión de Informes**: purchasing, service, invoicing and reference-data reports
- **Configuraciones**: modules, pages, user manual
- **Administrar Accesos**: users and permissions

## Authentication and permissions

- The authenticatable model is `App\Models\Usuario` (table `usuario`), not
  Laravel's default `User`. Users log in with `usu_nick`, not with an email.
- Legacy passwords are stored as MD5. `LoginController` validates against MD5
  and transparently re-hashes the password with bcrypt on the first successful
  login.
- Permissions mirror the original `permisos` table: four booleans
  (read/create/edit/delete) per (group, page). `Usuario::puedeAcceder($slug,
  $accion)` checks them. The `permiso` middleware (`EnsurePermiso`) infers
  `$accion` from the controller method (index/show → read, create/store →
  create, edit/update → edit, destroy → delete).
- `Route::permittedResource($slug, Controller::class)` (a macro in
  `AppServiceProvider`) is equivalent to `Route::resource()` plus the `auth`
  and `permiso:$slug` middleware.
- The sidebar menu (`layouts/app.blade.php`) is built by `Usuario::menu()`,
  which reads `modulos`, `paginas` and `permisos` for the logged-in user's
  group.

## Code conventions

- Every table already has an Eloquent model in `app/Models/`, generated with
  `php artisan zeus:generate-models` from the live `information_schema` and
  `pg_constraint`. Primary keys use non-standard names (`id_cliente`, not
  `id`). `$timestamps = false` is the default, except on the transactional
  documents that carry an audit trail. Running the generator again skips
  existing files unless you pass `--force`.
- Simple single-table modules (e.g. `ciudad`, `cargo`) use a single
  `index.blade.php` with Bootstrap 3 modals for create/edit/delete.
- Modules with longer forms or foreign-key selects (e.g. `funcionario`,
  `vehiculo`, `usuario`) use separate `create`/`edit` pages.
- Header + detail transactional documents (`pedido`, `factura`, `ajuste`,
  etc.):
  - use full resource routes and a plain-JavaScript line editor (add/remove
    row),
  - wrap the header + detail writes in `DB::transaction()`,
  - always recalculate totals on the server and never trust client-sent
    values,
  - are cancelled by voiding them (`id_estado` → ANULADO) rather than being
    physically deleted, when the table has that column and/or other
    documents reference it.
- Module routes live in `routes/modulos/*.php` and are included automatically
  by `routes/modulos.php`.
- The look is defined in `public/assets/css/zeus-theme.css` (all pages) and
  `public/assets/css/login.css` (login). The theme loads after AdminLTE and
  restyles its standard markup (`box`, `table`, `btn`, `modal`, `label`…), so
  new views only need the usual AdminLTE/Bootstrap 3 classes. Avoid inline
  colours: they break the consistent look.

## Electronic invoicing (SIFEN)

The system is prepared for SIFEN (SET Paraguay's electronic invoicing). An
invoice is **always** created and valid in ZEUS; its electronic version is
tracked in the `factura_electronica` table and sent in the background (queue
worker), so a SIFEN outage never blocks a sale.

- **Today there is no integration** (`SIFEN_DRIVER=pendiente`): every invoice
  shows **"Pendiente de integración con la SIFEN"** in the list, in its detail
  page and in the message after creating it.
- **To integrate:** write a class implementing
  `App\Services\Sifen\Contracts\ClienteSifen` (direct SET web services or a
  third-party API), register it under `drivers` in `config/sifen.php`, fill
  the `SIFEN_*` variables in `.env` (RUC, certificate, CSC, ...), set
  `SIFEN_DRIVER` to its key and run
  `docker compose exec app php artisan sifen:enviar-pendientes` to send the
  backlog.
- `App\Services\Sifen\ConstructorDocumento` maps an invoice to the SIFEN
  document groups (`gTimb`, `gEmis`, `gDatRec`, `gCamItem`, ...) and lists
  the data still missing in `faltantes`.
- States: pending integration, pending send, in process, approved, approved
  with observations, rejected, cancelled, error (retried automatically).
  Voiding an approved invoice sends the SIFEN cancellation event.

## Security

- **Defaults are production-safe:** `APP_ENV=production`, `APP_DEBUG=false`
  (set `APP_DEBUG=true` only on your own machine; it shows stack traces,
  SQL and internal paths to anyone who triggers an error).
- **The database is only published on `127.0.0.1`.** Never expose port 5433
  to the network, and change `DB_PASSWORD` from the demo value before any
  real deployment.
- **Change the demo passwords** (`MAVC`/`LION` → `123`) before real use. New
  passwords need at least 8 characters with letters and numbers.
- **Login brute force:** 5 attempts per minute per username + IP, and 20 per
  15 minutes per username from any IP; unknown users take the same time to
  reject as wrong passwords, so valid usernames can't be guessed.
- **XSS:** never put Blade output inside inline event handlers
  (`onclick="...{{ $x }}"`); use `data-*` attributes and read them from JS.
  JavaScript that builds HTML must pass database text through `zeusEsc()`.
  Delete/void buttons use `<form data-confirm="...">`.
- **Query filters** go through `filtroTexto()`, `filtroEntero()` and
  `filtroFecha()` (base `Controller`), which drop malformed input instead of
  letting it reach PostgreSQL.
- **Permissions:** a non-CRUD controller action that changes data must
  declare its action (`permiso:slug,editar`); otherwise it is denied.
- `App\Http\Middleware\SecurityHeaders` sends a Content-Security-Policy,
  `X-Frame-Options`, `Permissions-Policy` and `no-store` for logged-in pages.
- Behind HTTPS, set `SESSION_SECURE_COOKIE=true`.
- `tests/Feature/SecurityTest.php` guards these rules.

## Docker infrastructure

| File | Purpose |
|---|---|
| `docker/php/Dockerfile` | PHP-FPM image on `php:8.4.27-fpm-alpine`. Build dependencies are removed after compiling extensions. FPM health check. |
| `docker/php/conf.d/zeus.ini` | OPcache, `America/Asuncion` timezone, upload limits, `expose_php=Off` |
| `docker/php/php-fpm.d/zz-zeus.conf` | Process pool and `/ping` endpoint for the health check |
| `docker/php/entrypoint.sh` | First-start setup (vendor, `.env`, `APP_KEY`, migrations) |
| `docker/nginx/default.conf` | Security headers, gzip, static-asset caching. Only `public/index.php` is executed. |
| `.dockerignore` | Keeps `.git`, `vendor/`, `legacy/` and `.env` out of the image |

### Performance on Docker Desktop (Windows/macOS)

Files bind-mounted from the host are ~700x slower to access from the
container than its own disk (measured: 25 s vs 34 ms to stat `vendor/`).
That's why `vendor/` and `storage/framework` live in named volumes
(`vendor`, `framework`) instead of the bind mount, and the app container
precompiles routes, events and views on start. Pages answer in ~50–150 ms.

Consequences while developing:

- After editing files in `routes/`, run
  `docker compose exec app php artisan route:cache` (or restart `app`).
- `composer require` must run inside the container
  (`docker compose exec app composer require ...`); dependencies are
  reinstalled automatically on start whenever `composer.lock` changes.
- Your editor's `vendor/` on the host may be stale; it isn't used at runtime.

To upgrade PHP, change `PHP_VERSION` in `docker-compose.yml` and
`docker/php/Dockerfile` together with `config.platform.php` in
`composer.json`, then run `docker compose up -d --build`.

## Author

Miguel Villalba
📧 mike.mavc27@gmail.com

## License

This project is licensed under the MIT License. See [LICENSE](LICENSE).
