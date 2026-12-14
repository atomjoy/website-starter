<?php

namespace App\Providers;

use App\Http\Middleware\CheckUserStatus;
use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;

class UserServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Only bind and config
    }

    public function boot(Router $router): void
    {
        // Ban user with role: disable_login
        $router->aliasMiddleware('auth.check_user_status', CheckUserStatus::class);
        $router->pushMiddlewareToGroup('web', CheckUserStatus::class);
    }
}
