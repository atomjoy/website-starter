<?php

namespace App\Providers;

use App\Http\Middleware\LocaleMiddleware;
use Illuminate\Support\ServiceProvider;

class LocaleProvider extends ServiceProvider
{
    public function register(): void
    {
        // Add middleware aliases
        $this->app->router->aliasMiddleware('locales', LocaleMiddleware::class);
        $this->app->router->pushMiddlewareToGroup('web', LocaleMiddleware::class);
    }

    public function boot(): void {}
}
