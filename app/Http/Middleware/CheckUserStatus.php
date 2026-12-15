<?php

namespace App\Http\Middleware;

use App\Enums\Roles\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Closure;

/**
 * Ban user with role disable_login
 *
 * In service provider boot() method.
 * $router->aliasMiddleware('auth.check_user_status', CheckUserStatus::class);
 * $router->pushMiddlewareToGroup('web', CheckUserStatus::class);
 */
class CheckUserStatus
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return $next($request);
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Z blokadą logowania
        if ($user->hasRole(UserRole::DISABLE_LOGIN)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Twoje konto zostało zablokowane. Skontaktuj się z administratorem.',
            ])->onlyInput('email');
        }

        return $next($request);
    }
}
