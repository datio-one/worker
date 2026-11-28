<?php

declare(strict_types=1);

namespace Datio\SourceOffeneregister;

use Illuminate\Support\ServiceProvider;
use Pdo\Sqlite;

class OffeneRegisterServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/openregister.php', 'openregister');

        $this->app->booting(function (): void {
            config([
                'database.connections.'.OffeneRegister::CONNECTION => [
                    'driver' => 'sqlite',
                    'database' => config('openregister.database'),
                    'prefix' => '',
                    'foreign_key_constraints' => false,
                    'busy_timeout' => null,
                    'journal_mode' => null,
                    'synchronous' => null,
                    'transaction_mode' => 'DEFERRED',
                    'options' => [
                        Sqlite::ATTR_OPEN_FLAGS => Sqlite::OPEN_READONLY,
                    ],
                ],
            ]);
        });
    }
}
