<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Support\Reglages;
use Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);
        Reglages::appliquer(); // Refonte-BO (B6, B9) : destinataires, durée de conservation, statistiques saisis dans le BO
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
    }
}
