<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator; // ✅ Pagination ke liye import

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
        // ✅ Laravel pagination Bootstrap design me show karega
        Paginator::useBootstrapFive(); 
        // agar Bootstrap 4 use kar rahi ho to:
        // Paginator::useBootstrapFour();
    }
}
