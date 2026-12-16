<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('dogpi:setup', function (): int {
    if (config('database.default') !== 'sqlite' || config('database.connections.sqlite.url')) {
        $this->error('Local setup needs DB_CONNECTION=sqlite and no DB_URL.');

        return 1;
    }

    if (blank(config('app.key'))) {
        $this->call('key:generate');

        if (blank(config('app.key'))) {
            return 1;
        }
    }

    $database = config('database.connections.sqlite.database');
    if ($database !== ':memory:' && ! file_exists($database)) {
        touch($database);
    }

    return $this->call('migrate');
})->purpose('Prepare the local DogPi key and SQLite database');
