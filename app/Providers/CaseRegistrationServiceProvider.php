<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class CaseRegistrationServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind('App\Interface\CaseRegistrationInterface','App\Repository\CaseRegistrationRepository');
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
