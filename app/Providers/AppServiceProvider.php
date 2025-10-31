<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\VariantSize;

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
        View::composer('*', function ($view) {
            $lowStockCount = VariantSize::whereColumn('current_stock', '<', 'minimum_stock')->count();
            $view->with('lowStockCount', $lowStockCount);
        });
    }
}
