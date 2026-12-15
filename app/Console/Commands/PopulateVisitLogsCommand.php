<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

// php artisan db:populate-analytics
class PopulateVisitLogsCommand extends Command
{
    protected $signature = 'db:populate-analytics {--visitors=2500 : Liczba unikalnych użytkowników do wygenerowania}';
    protected $description = 'Wypełnia tabelę visit_logs realistycznymi danymi z ostatnich 3 miesięcy';

    public function handle(): int
    {
        $totalVisitors = (int) $this->option('visitors');
        $startDate = Carbon::now()->subMonths(3)->startOfDay();
        $endDate = Carbon::now();

        $this->info("Generowanie ruchu dla {$totalVisitors} unikalnych użytkowników (ostatnie 3 miesiące)...");

        $locations = [
            ['country' => 'PL', 'cities' => ['Warszawa', 'Kraków', 'Wrocław', 'Poznań', 'Gdańsk', 'Przasnysz', 'Łódź', 'Szczecin'], 'weight' => 75],
            ['country' => 'DE', 'cities' => ['Berlin', 'Monachium', 'Hamburg'], 'weight' => 10],
            ['country' => 'GB', 'cities' => ['Londyn', 'Manchester'], 'weight' => 7],
            ['country' => 'US', 'cities' => ['Nowy Jork', 'Chicago', 'San Francisco'], 'weight' => 5],
            ['country' => 'XX', 'cities' => [null], 'weight' => 3],
        ];

        $paths = ['/', '/oferta', '/kontakt', '/o-nas', '/blog', '/blog/jak-zaczac', '/blog/nowosci-2026', '/cennik', '/polityka-prywatnosci'];
        $referrers = ['Bezpośrednie', 'google.com', 'facebook.com', 'instagram.com', 'linkedin.com', 'bing.com', 'wykop.pl'];

        $agents = [
            ['os' => 'Windows', 'browser' => 'Chrome', 'ua' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/131.0.0.0 Safari/537.36'],
            ['os' => 'Windows', 'browser' => 'Edge', 'ua' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Edg/131.0.0.0'],
            ['os' => 'iOS', 'browser' => 'Safari', 'ua' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_1 like Mac OS X) AppleWebKit/605.1.15 Version/18.1 Mobile/15E148 Safari/604.1'],
            ['os' => 'Android', 'browser' => 'Chrome', 'ua' => 'Mozilla/5.0 (Linux; Android 15; Pixel 9) AppleWebKit/537.36 Chrome/131.0.0.0 Mobile Safari/537.36'],
            ['os' => 'macOS', 'browser' => 'Safari', 'ua' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 14_7) AppleWebKit/605.1.15 Version/18.0 Safari/605.1.15'],
            ['os' => 'Linux', 'browser' => 'Firefox', 'ua' => 'Mozilla/5.0 (X11; Ubuntu; Linux x86_64; rv:133.0) Gecko/20100101 Firefox/133.0'],
        ];

        $batch = [];
        $batchSize = 1000;
        $insertedCount = 0;

        $bar = $this->output->createProgressBar($totalVisitors);
        $bar->start();

        for ($i = 0; $i < $totalVisitors; $i++) {
            // Stałe cechy dla danego użytkownika
            $visitorUid = (string) Str::uuid();
            $ip = fake()->ipv4();
            $loc = $this->pickWeightedLocation($locations);
            $city = $loc['cities'][array_rand($loc['cities'])];
            $agent = $agents[array_rand($agents)];

            // Data pierwszej wizyty użytkownika w oknie 3 miesięcy
            $firstVisitAt = Carbon::createFromTimestamp(rand($startDate->timestamp, $endDate->timestamp));

            // 70% użytkowników wpada tylko raz, 30% wraca (od 2 do 6 sesji)
            $sessionsCount = rand(1, 100) <= 70 ? 1 : rand(2, 6);
            $currentSessionTime = $firstVisitAt->copy();

            for ($s = 0; $s < $sessionsCount; $s++) {
                if ($currentSessionTime->greaterThan($endDate)) {
                    break;
                }

                $sessionHash = hash('sha256', $visitorUid . '_' . $s . '_' . Str::random(8));
                $referrer = $referrers[array_rand($referrers)];
                $pagesInSession = rand(1, 5);
                $pageTime = $currentSessionTime->copy();

                for ($p = 0; $p < $pagesInSession; $p++) {
                    if ($pageTime->greaterThan($endDate)) {
                        break;
                    }

                    $batch[] = [
                        'ip_address'        => $ip,
                        'country_code'      => $loc['country'],
                        'city'              => $city,
                        'url_path'          => $p === 0 && rand(0, 1) ? '/' : $paths[array_rand($paths)],
                        'user_agent'        => $agent['ua'],
                        'session_hash'      => $sessionHash,
                        'created_at'        => $pageTime->toDateTimeString(),
                        'referrer_host'     => $p === 0 ? $referrer : 'Bezpośrednie',
                        'visitor_uid'       => $visitorUid,
                        'os_name'           => $agent['os'],
                        'browser_name'      => $agent['browser'],
                        'is_brand_new_user' => ($s === 0 && $p === 0),
                        'is_new_session'    => ($p === 0),
                    ];

                    if (count($batch) >= $batchSize) {
                        DB::table('visit_logs')->insert($batch);
                        $insertedCount += count($batch);
                        $batch = [];
                    }

                    // Kolejna odsłona w sesji po 15 sek - 4 minutach
                    $pageTime->addSeconds(rand(15, 240));
                }

                // Kolejna sesja tego użytkownika za 1 do 20 dni
                $currentSessionTime->addDays(rand(1, 20))->addHours(rand(0, 23));
            }

            $bar->advance();
        }

        if (!empty($batch)) {
            DB::table('visit_logs')->insert($batch);
            $insertedCount += count($batch);
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("Zakończono! Wstawiono łącznie {$insertedCount} rekordów do tabeli visit_logs.");

        return self::SUCCESS;
    }

    private function pickWeightedLocation(array $locations): array
    {
        $rand = rand(1, 100);
        $current = 0;

        foreach ($locations as $location) {
            $current += $location['weight'];
            if ($rand <= $current) {
                return $location;
            }
        }

        return $locations[0];
    }
}
