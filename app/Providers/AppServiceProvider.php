<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Gunakan simple pagination (tanpa angka, hanya Next/Previous)
        Paginator::useBootstrapFive();
        Paginator::defaultView('pagination::simple-bootstrap-5');
    }
}