# DogPi backend

This Laravel application runs locally with SQLite and a file cache. Use
`/up` to check that Laravel boots. The Pi continues to log to its own file.

## Set up a checkout

Use Composer 2.2 or newer and PHP 8.4.1 or later in the PHP 8 series, with
PDO SQLite enabled for the command-line PHP executable. From the repository
root, run

```sh
cd backend
composer run setup
```

Setup installs the versions in `composer.lock`, copies `.env.example` to `.env`
if needed, generates a missing application key, and creates
`database/database.sqlite` if missing. It queries SQLite and prints the
version to confirm the connection. Setup creates no tables. Running it
again preserves your key and data. Git ignores `.env` and the database.

Setup expects `DB_CONNECTION=sqlite` and an unset `DB_URL`. Leave `DB_DATABASE`
unset to use the default file.

Laravel stores cached values under `storage/framework/cache/data`. If your
existing `.env` sets `CACHE_STORE=database`, change it to `CACHE_STORE=file`
and run `php artisan config:clear`. You can leave existing cache tables in
place.

If Composer reports a missing extension, use `php --ini` to locate the CLI
configuration and `composer check-platform-reqs --lock` to check dependencies.

## Verify the app

From `backend/`, run

```sh
php artisan about --only=drivers
composer test
composer run dev
```

The driver list should show `file` for Cache and `sqlite` for Database.
The tests check the health response and run a query against an isolated
in-memory SQLite database. They use an in-memory cache as well.

The development server listens on the loopback interface.
Open [the health check](http://127.0.0.1:8000/up) in a browser or run the
following command in a second terminal to request JSON.

```sh
curl -H "Accept: application/json" http://127.0.0.1:8000/up
```

Expect HTTP 200 with `{"status":"up"}`. Stop the server with Ctrl+C.
