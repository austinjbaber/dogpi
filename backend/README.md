# DogPi backend

This Laravel application runs locally with SQLite. Use `/up` to check that
Laravel boots. The Pi continues to log to its own file.

## Set up a checkout

Use Composer 2.2 or newer and PHP 8.4.1 or later in the PHP 8 series, with
PDO SQLite enabled for the command-line PHP executable. From the repository root, run

```sh
cd backend
composer run setup
php artisan migrate:status
```

Setup installs the versions in `composer.lock`, copies `.env.example` to `.env`
if needed, generates a missing application key, and prepares
`database/database.sqlite`. The cache migration should show **Ran**. You can
repeat setup to apply pending migrations without replacing your key or
recreating the database. Keep `.env` and the database local. Both are ignored
by Git.

Setup expects `DB_CONNECTION=sqlite` and an unset `DB_URL`. Leave `DB_DATABASE`
unset to use the default file.

If Composer reports a missing extension, use `php --ini` to locate the CLI
configuration and `composer check-platform-reqs --lock` to check dependencies.

## Verify the app

From `backend/`, run

```sh
composer test
composer run dev
```

The tests check the health response and run the migration in an in-memory
SQLite database. The development server listens on the loopback interface.
Open [the health check](http://127.0.0.1:8000/up) in a browser or run the
following command in a second terminal to request JSON.

```sh
curl -H "Accept: application/json" http://127.0.0.1:8000/up
```

Expect HTTP 200 with `{"status":"up"}`. Stop the server with Ctrl+C.
