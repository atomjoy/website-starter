<?php

namespace App\Providers;

use App\Http\Middleware\TrackUniqueVisits;
use App\Http\Middleware\TrackUtmParameters;
use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;

class TrackingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Only bind and config
    }

    public function boot(Router $router): void
    {
        $router->aliasMiddleware('track.utm', TrackUtmParameters::class);
        $router->aliasMiddleware('track.unique', TrackUniqueVisits::class);
    }
}
