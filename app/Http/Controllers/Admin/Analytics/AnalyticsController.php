<?php

namespace App\Http\Controllers\Admin\Analytics;

use App\Http\Controllers\Controller;
use App\Models\VisitLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        // Obsługa dynamicznego zakresu dat z frontu (domyślnie 30 dni)
        $range = $request->input('range', '30');

        $days = match ($range) {
            '7' => 7,
            '90' => 90,
            '180' => 180,
            '365' => 365,
            default => 30
        };

        // Próg czasowy zakresu (początek dnia)
        $startDate = now()->subDays($days)->startOfDay();

        // 1. Ogólna liczba odsłon w okresie
        $totalPageviews = VisitLog::where('created_at', '>=', $startDate)->count();

        // 2. Ogólna liczba unikalnych użytkowników w wybranym okresie
        $totalUniqueUsers = VisitLog::where('created_at', '>=', $startDate)
            ->distinct('visitor_uid')
            ->count('visitor_uid');

        // 3. Liczenie nowy i powracających (MySQL 8.0+ / MariaDB)
        $returningAfterSeconds = 600; // Powracajacy jeżeli następne wejście było po upływie 10 min.
        $visitorStats = DB::table(function ($query) {
            $query->from('visit_logs')
                ->select(
                    'visitor_uid',
                    'created_at',
                    // Funkcja okienkowa LAG sprawdza czas poprzedniej odsłony tego samego użytkownika
                    DB::raw('LAG(created_at) OVER (PARTITION BY visitor_uid ORDER BY created_at ASC) as prev_created_at'),
                    // Wyciągamy absolutny początek historii użytkownika
                    DB::raw("MIN(created_at) OVER (PARTITION BY visitor_uid) as global_first_visit")
                );
        }, 'sub')
            ->where('created_at', '>=', $startDate)
            ->select(DB::raw("
            COUNT(DISTINCT CASE
                WHEN global_first_visit < '{$startDate->toDateTimeString()}' THEN visitor_uid
                WHEN prev_created_at IS NOT NULL AND TIMESTAMPDIFF(SECOND, prev_created_at, created_at) >= {$returningAfterSeconds} THEN visitor_uid
            END) as returning_visitors
        "))
            ->first();

        $returningVisitors = $visitorStats->returning_visitors ?? 0;

        // Matematyczna pewność, że nowi + powracający = unikalni
        $newVisitors = max(0, $totalUniqueUsers - $returningVisitors);

        // Procenty
        $newPercentage = $totalUniqueUsers > 0 ? round(($newVisitors / $totalUniqueUsers) * 100) : 0;
        $returningPercentage = $totalUniqueUsers > 0 ? round(($returningVisitors / $totalUniqueUsers) * 100) : 0;

        // 4. Powracający dzisiaj
        $today = now()->startOfDay();
        $returningUsersCount = VisitLog::where('created_at', '>=', $today)
            ->whereIn('visitor_uid', function ($query) use ($today) {
                $query->select('visitor_uid')
                    ->from('visit_logs')
                    ->where('created_at', '<', $today);
            })
            ->distinct('visitor_uid')
            ->count('visitor_uid');

        // 5. Dane do wykresu liniowego
        $chartData = VisitLog::where('created_at', '>=', $startDate)
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as pageviews'),
                DB::raw('COUNT(DISTINCT visitor_uid) as unique_users')
            )
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();

        // 6. Top listy (Referrers, Pages, Locations, OS, Browsers)
        $topReferrers = VisitLog::where('created_at', '>=', $startDate)
            ->select('referrer_host', DB::raw('COUNT(*) as count'))->groupBy('referrer_host')->orderByDesc('count')->take(10)->get();

        $topPages = VisitLog::where('created_at', '>=', $startDate)
            ->select('url_path', DB::raw('COUNT(*) as views'))->groupBy('url_path')->orderByDesc('views')->take(10)->get();

        $topLocations = VisitLog::where('created_at', '>=', $startDate)
            ->select('country_code', 'city', DB::raw('COUNT(*) as visits'))->groupBy('country_code', 'city')->orderByDesc('visits')->take(10)->get();

        $topOS = VisitLog::where('created_at', '>=', $startDate)
            ->select('os_name', DB::raw('COUNT(*) as count'))->groupBy('os_name')->orderByDesc('count')->take(5)->get();

        $topBrowsers = VisitLog::where('created_at', '>=', $startDate)
            ->select('browser_name', DB::raw('COUNT(*) as count'))->groupBy('browser_name')->orderByDesc('count')->take(5)->get();

        return Inertia::render('admin/analytics/Index', [
            'currentRange' => $range,
            'metrics' => [
                'pageviews' => $totalPageviews,
                'unique_users' => $totalUniqueUsers,
                'new_visitors' => $newVisitors,
                'returning_visitors' => $returningVisitors,
                'new_percentage' => $newPercentage,
                'returning_percentage' => $returningPercentage,
                'returning_users_today' => $returningUsersCount,
            ],
            'chartData' => $chartData,
            'topReferrers' => $topReferrers,
            'topPages' => $topPages,
            'topLocations' => $topLocations,
            'devices' => [
                'os' => $topOS,
                'browsers' => $topBrowsers
            ]
        ]);
    }
}
