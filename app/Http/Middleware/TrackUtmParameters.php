<?php

namespace App\Http\Middleware;

use App\Enums\UtmParams;
use App\Models\UtmLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use Closure;

// Utm urldecode
// ?utm_campaign=wyprzedaz&utm_medium=banner&utm_source=google
// ?utm_campaign=test&utm_medium=cpc&utm_source=facebook
// Rejestracja w grupie 'web' (zalecana dla sesji i ciasteczek)
// $middleware->web(append: [\App\Http\Middleware\TrackUtmParameters::class]);
// Użyj w middleware (ads redirect)
// UtmLog::createFromSession();
// Użyj przy rejestracji (controller)
// UtmLog::createFromSession(['user_id' => $user->id]);
// Użyj przy zamówieniu (controller)
// UtmLog::createFromSession(['order_id' => $order->id]);
class TrackUtmParameters
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Tylko GET
        if (!$request->isMethod('GET')) {
            return $next($request);
        }

        $utmData = [];
        $foundUtm = false;

        foreach (UtmParams::values() as $param) {
            if ($request->has($param)) {
                $utmData[$param] = Str::lower($request->query($param));
                $foundUtm = true;
            }
        }

        // Użytkownik przyszedł z linku z UTM (email, reklama)
        if ($foundUtm) {
            foreach ($utmData as $key => $value) {
                session([$key => $value]);
                cookie()->queue($key, $value, 60 * 24 * 30);
            }

            // Zablokuj session utm update
            session(['utm_captured' => true]);

            // Zapisujemy kliknięcia w reklamę. Pola user_id oraz order_id w bazie zostają jako NULL!
            UtmLog::createFromSession();
        } else {
            // UTM są w sesji
            if (session()->has('utm_captured')) {
                return $next($request);
            }

            $referrer = $request->headers->get('referer');

            if (str_starts_with($referrer, 'android-app://')) {
                $host = parse_url($referrer, PHP_URL_PATH); // Android
            } else {
                $host = parse_url($referrer, PHP_URL_HOST); // Browser
            }

            $myHost = $request->getHost();

            if ($host && $host !== $myHost) {
                $isGoogleSearch = preg_match('/^((www|images)\.)?google\.[a-z]{2,3}(\.[a-z]{2})?$/', $host);
                $isGoogleAndroidApp = ($host === 'com.google.android.googlequicksearchbox');

                if ($isGoogleSearch || $isGoogleAndroidApp) {
                    session([
                        'utm_source' => 'google',
                        'utm_medium' => 'organic',
                        'utm_campaign' => 'seo'
                    ]);

                    cookie()->queue('utm_source', 'google', 60 * 24 * 30);
                    cookie()->queue('utm_medium', 'organic', 60 * 24 * 30);
                    cookie()->queue('utm_campaign', 'seo', 60 * 24 * 30);

                    UtmLog::create([
                        'utm_source' => 'google',
                        'utm_medium' => 'organic',
                        'utm_campaign' => 'seo',
                    ]);
                }
            }
        }

        return $next($request);
    }
}
