<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\MedicationsService;
use App\Repositories\MedicationsRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(MedicationsService::class);
        $this->app->bind(MedicationsRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
