<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Contracts\ContaRepositoryInterface;
use App\Contracts\ContaServiceInterface;
use App\Repositories\ContaRepository;
use App\Services\ContaService;


class AppServiceProvider extends ServiceProvider
{
  
    public function register(): void
    {
        // Repository Pattern
        $this->app->bind(
            ContaRepositoryInterface::class,
            ContaRepository::class
        );

        // Service Layer
        $this->app->bind(
            ContaServiceInterface::class,
            ContaService::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}

