<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\Router;

class SpatieProvider extends ServiceProvider
{
    public function boot(Router $router): void
    {
        $this->permissionMiddleware($router);

        // Policy declaration
        // Gate::policy(Subscriber::class, SubscriberPolicy::class);

        // Policy use in controller
        // Gate::authorize('create', Subscriber::class);

        // Implicitly grant "Super Admin" role all permissions
        // This works in the app by using gate-related functions like auth()->user->can() and @can()
        Gate::before(function ($user, $ability) {
            return $user->hasRole('superadmin') ? true : null;
        });
    }

    // Load permission middleware
    public function permissionMiddleware(Router $router)
    {
        $router->aliasMiddleware('role', \Spatie\Permission\Middleware\RoleMiddleware::class);
        $router->aliasMiddleware('permission', \Spatie\Permission\Middleware\PermissionMiddleware::class);
        $router->aliasMiddleware('role_or_permission', \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class);
    }

    // If the user has blocking permission, deny access
    public function blockUserPermissions()
    {
        Gate::before(function ($user, $ability) {
            try {
                return $user->hasPermissionTo("can.not.{$ability}") ? true : null;
            } catch (\Throwable $e) {
                return null;
            }
        });
    }
}
