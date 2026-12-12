<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 *  Only json response allowed
 *
 * @param  \Illuminate\Http\Request  $request
 * @param  \Closure  $next
 * @return mixed
 *
 */
class LocaleMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $lang =  session('locale', config('app.locale'));

        app()->setLocale(strtolower($lang));

        if ($request->has('locale')) {
            app()->setLocale(strtolower($request->query('locale')));
        }

        return $next($request);
    }
}
