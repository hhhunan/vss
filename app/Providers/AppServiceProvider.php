<?php

namespace App\Providers;

use App\Contracts\VideoServiceContract;
use App\Contracts\VideoSessionServiceContract;
use App\Contracts\VideoStreamServiceContract;
use App\Services\VideoService;
use App\Services\VideoSessionService;
use App\Services\VideoStreamService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            VideoServiceContract::class,
            VideoService::class
        );
        $this->app->bind(
            VideoSessionServiceContract::class,
            VideoSessionService::class
        );

        $this->app->bind(
            VideoStreamServiceContract::class,
            VideoStreamService::class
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
