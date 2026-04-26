<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // Bind Repository interfaces to implementations
        $this->app->bind(
            \App\Repositories\Contracts\ProdukRepository::class,
            \App\Repositories\Eloquent\ProdukRepository::class
        );

        $this->app->bind(
            \App\Repositories\Contracts\UserRepository::class,
            \App\Repositories\Eloquent\UserRepository::class
        );

        $this->app->bind(
            \App\Repositories\Contracts\DashboardRepository::class,
            \App\Repositories\Eloquent\DashboardRepository::class
        );

        $this->app->bind(
            \App\Repositories\Contracts\ForecastRepository::class,
            \App\Repositories\Eloquent\ForecastRepository::class
        );

        $this->app->bind(
            \App\Repositories\Contracts\LaporanRepository::class,
            \App\Repositories\Eloquent\LaporanRepository::class
        );

        $this->app->bind(
            \App\Repositories\Contracts\PenjualanRepository::class,
            \App\Repositories\Eloquent\PenjualanRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
