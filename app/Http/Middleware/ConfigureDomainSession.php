<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

// Set for multiple domains
// SESSION_DOMAIN=

// Route multiple domains
// Route::domain('{domain}')->group(function () {
// 	Route::get('/', function ($domain) {
// 		return $domain;
// 	});
// });

// Users login
// Set for Auth::attempt() w $credentials
// $table->string('domain')->nullable();
// $domain = $request->route('domain');
// $credentials['domain'] = $domain;
// if (Auth::attempt($credentials, $request->boolean('remember'))) {
//     $request->session()->regenerate();
//     return redirect()->intended('/dashboard');
// }

// Middleware
// ->withMiddleware(function (Middleware $middleware) {
//     $middleware->web(prepend: [
//         // Na górze
//         \App\Http\Middleware\ConfigureDomainSession::class,
//     ]);
// })
class ConfigureDomainSession
{
    public function handle(Request $request, Closure $next)
    {
        $host = $request->getHost();

        Config::set('session.domain', $host);

        $safeCookieName = 'domain_session_' . md5($host);

        Config::set('session.cookie', $safeCookieName);

        return $next($request);
    }
}
