<?php

namespace App\Http\Middleware;

use App\Models\VisitLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use MaxMind\Db\Reader;
use Closure;

// Plik MaxMind goip w storage/app/geoip/GeoLite2-City.mmdb
class TrackUniqueVisits
{
    public function handle(Request $request, Closure $next)
    {
        $cookieName = 'visitor_uid';
        $visitorUid = $request->cookie($cookieName);

        // Sprawdzenie czy użytkownik w ogóle jest u nas po raz pierwszy w historii (brak cookie)
        $isBrandNewUser = false;
        if (!$visitorUid) {
            $visitorUid = (string) Str::uuid();
            $isBrandNewUser = true;
        }

        $response = $next($request);

        // Pomiń zalogowanych użytkowników
        if ($request->user() !== null) {
            return $response;
        }

        // Pomiń pliki pobierane z url
        if ($request->is('image/*', 'download/*', 'resize/*', 'storage/*', 'media/*', 'default/*', 'test/*', 'redirect/*', 'verify/*', 'stripe/*', 'subscribe/*', 'unsubscribe/*', 'docs/*', 'change/*', 'login/*', 'register/*', 'forgot-password/*')) {
            return $response;
        }

        // Pomiń pobierania pliku
        $contentDisposition = $response->headers->get('Content-Disposition');
        if ($contentDisposition && str_contains($contentDisposition, 'attachment')) {
            return $response;
        }

        // Pomin boty
        $userAgent = $request->userAgent() ?? '';
        $botKeywords = ['googlebot', 'bingbot', 'yandexbot', 'duckduckbot', 'baiduspider', 'bot', 'crawl', 'spider', 'slurp', 'facebook', 'curl', 'guzzle', 'python', 'scaper', 'ai', 'chatgpt', 'gptbot', 'claudebot', 'anthropic', 'perplexity', 'cohere', 'meta-external', 'bytespider', 'ccbot', 'headless'];

        if (Str::contains(strtolower($userAgent), $botKeywords)) {
            return $response;
        }

        // Bezpieczniejszy Anty-F5 na przeładowanie dokładnie tej samej strony sekunda po sekundzie
        // Ustawiamy próg np. na 30 sekund, a nie 5 minut, żeby nie gubić powrotów!
        $isSpamClick = VisitLog::where('visitor_uid', $visitorUid)
            ->where('url_path', $request->getPathInfo())
            ->where('created_at', '>=', now()->subSeconds(30))
            ->exists();

        if ($isSpamClick) {
            if ($isBrandNewUser && method_exists($response, 'withCookie')) {
                $response->withCookie(cookie()->forever($cookieName, $visitorUid));
            }
            return $response;
        }

        // Określenie czy to nowa sesja (np. brak aktywności przez ostatnie 30 minut)
        // Dzięki temu w raportach policzysz "wizyty" a nie tylko "kliknięcia"
        $hasRecentActivity = VisitLog::where('visitor_uid', $visitorUid)
            ->where('created_at', '>=', now()->subMinutes(30))
            ->exists();

        $isNewSession = !$hasRecentActivity;

        // Referrer, GeoIP, OS, Browser
        $referrerHost = 'Bezpośrednie';
        $rawReferrer = $request->headers->get('referer');
        if ($rawReferrer) {
            $parsedUrl = parse_url($rawReferrer);
            if (isset($parsedUrl['host'])) {
                $host = strtolower($parsedUrl['host']);
                $host = preg_replace('/^www\.|^m\./', '', $host);
                if ($host !== strtolower($request->getHost())) {
                    $referrerHost = $host;
                }
            }
        }

        $countryCode = 'XX';
        $cityName = 'Nieznane';
        $ip = $request->ip();

        if ($ip !== '127.0.0.1' && $ip !== '::1') {
            $dbPath = storage_path('app/geoip/GeoLite2-City.mmdb');
            if (file_exists($dbPath)) {
                try {
                    $reader = new Reader($dbPath);
                    $record = $reader->get($ip);
                    $reader->close();
                    if ($record) {
                        $countryCode = $record['country']['iso_code'] ?? 'XX';
                        $cityName = $record['city']['names']['en'] ?? 'Nieznane';
                    }
                } catch (\Exception $e) {
                    report($e);
                }
            }
        }

        $os = 'Nieznany';
        $browser = 'Nieznana';
        $uaLower = strtolower($userAgent);
        if (str_contains($uaLower, 'windows')) {
            $os = 'Windows';
        } elseif (str_contains($uaLower, 'android')) {
            $os = 'Android';
        } elseif (str_contains($uaLower, 'ipad') || str_contains($uaLower, 'iphone')) {
            $os = 'iOS';
        } elseif (str_contains($uaLower, 'macintosh') || str_contains($uaLower, 'mac os x')) {
            $os = 'macOS';
        } elseif (str_contains($uaLower, 'linux')) {
            $os = 'Linux';
        }

        if (str_contains($uaLower, 'edg')) {
            $browser = 'Edge';
        } elseif (str_contains($uaLower, 'opr') || str_contains($uaLower, 'opera')) {
            $browser = 'Opera';
        } elseif (str_contains($uaLower, 'chrome')) {
            $browser = 'Chrome';
        } elseif (str_contains($uaLower, 'safari')) {
            $browser = 'Safari';
        } elseif (str_contains($uaLower, 'firefox')) {
            $browser = 'Firefox';
        }

        $sessionHash = hash('sha256', $ip . $userAgent . date('Y-m-d'));

        VisitLog::create([
            'ip_address' => $ip,
            'country_code' => $countryCode,
            'city' => $cityName,
            'url_path' => $request->getPathInfo(),
            'referrer_host' => substr($referrerHost, 0, 100),
            'user_agent' => substr($userAgent, 0, 255),
            'session_hash' => $sessionHash,
            'visitor_uid' => $visitorUid,
            'os_name' => $os,
            'browser_name' => $browser,
            'is_brand_new_user' => $isBrandNewUser,
            'is_new_session' => $isNewSession,
        ]);

        if ($isBrandNewUser && method_exists($response, 'withCookie')) {
            $response->withCookie(cookie()->forever($cookieName, $visitorUid));
        }

        return $response;
    }
}
