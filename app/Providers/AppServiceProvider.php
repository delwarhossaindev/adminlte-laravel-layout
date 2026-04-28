<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Workaround for older MySQL/MariaDB key length limits.
        // Only applies to MySQL — SQLite ignores VARCHAR length, PostgreSQL doesn't need it.
        if (DB::connection()->getDriverName() === 'mysql') {
            Schema::defaultStringLength(191);
        }

        Paginator::useBootstrapFive();
    }
}
