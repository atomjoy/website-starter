<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// php artisan db:populate-utm-logs
class PopulateUtmLogsCommand extends Command
{
    protected $signature = 'db:populate-utm-logs {--count=3000 : Liczba rekordów UTM do wygenerowania}';
    protected $description = 'Wypełnia tabelę utm_logs realistycznymi danymi kampanii z ostatnich 3 miesięcy';

    public function handle(): int
    {
        $count = (int) $this->option('count');
        $startDate = Carbon::now()->subMonths(3)->startOfDay();
        $endDate = Carbon::now();

        // Pobieramy istniejące ID z bazy, aby nie złamać kluczy obcych
        $userIds = Schema::hasTable('users') ? DB::table('users')->pluck('id')->toArray() : [];
        $orderIds = Schema::hasTable('orders') ? DB::table('orders')->pluck('id')->toArray() : [];

        if (empty($userIds)) {
            $this->warn('Brak użytkowników w tabeli users – pole user_id będzie ustawiane jako NULL.');
        }
        if (empty($orderIds)) {
            $this->warn('Brak zamówień w tabeli orders – pole order_id będzie ustawiane jako NULL.');
        }

        $this->info("Generowanie {$count} wpisów w tabeli utm_logs (ostatnie 3 miesiące)...");

        // Realistyczne zestawy kampanii
        $campaigns = [
            [
                'source'   => 'google',
                'medium'   => 'cpc',
                'campaign' => ['brand_search_2026', 'black_friday_promo', 'remarketing_display', 'oferta_jesien'],
                'terms'    => ['tani sklep', 'najlepsza oferta', 'kup online', 'promocja', null],
                'contents' => ['ad_v1_tekst', 'ad_v2_banner', 'responsive_search'],
                'id'       => 'cmp_ggl_9821',
                'platform' => 'Google Ads',
                'weight'   => 35,
            ],
            [
                'source'   => 'facebook',
                'medium'   => 'paid_social',
                'campaign' => ['fb_lookalike_pl', 'karuzela_bestsellery', 'retargeting_koszyk'],
                'terms'    => [null],
                'contents' => ['video_15s', 'grafika_kwadrat_1', 'karuzela_produktow'],
                'id'       => 'cmp_meta_4410',
                'platform' => 'Meta Ads',
                'weight'   => 30,
            ],
            [
                'source'   => 'instagram',
                'medium'   => 'paid_social',
                'campaign' => ['ig_stories_promo', 'reels_wiosna', 'influencer_collab'],
                'terms'    => [null],
                'contents' => ['story_swipe_up', 'reel_cover_a'],
                'id'       => 'cmp_meta_4412',
                'platform' => 'Meta Ads',
                'weight'   => 15,
            ],
            [
                'source'   => 'newsletter',
                'medium'   => 'email',
                'campaign' => ['weekly_digest', 'porzucony_koszyk', 'kod_rabatowy_10'],
                'terms'    => [null],
                'contents' => ['header_cta_button', 'footer_link', 'product_card_1'],
                'id'       => 'cmp_mail_1102',
                'platform' => 'MailerLite',
                'weight'   => 12,
            ],
            [
                'source'   => 'linkedin',
                'medium'   => 'social',
                'campaign' => ['b2b_lead_gen', 'case_study_post'],
                'terms'    => [null],
                'contents' => ['post_link', 'sponsorowany_artykul'],
                'id'       => null,
                'platform' => 'LinkedIn Campaign Manager',
                'weight'   => 8,
            ],
        ];

        $batch = [];
        $batchSize = 1000;
        $inserted = 0;

        $bar = $this->output->createProgressBar($count);
        $bar->start();

        for ($i = 0; $i < $count; $i++) {
            $preset = $this->pickWeightedPreset($campaigns);
            $createdAt = Carbon::createFromTimestamp(rand($startDate->timestamp, $endDate->timestamp));

            // 65% ruchu to goście niezalogowani (user_id = null), 35% ma przypisanego usera
            $userId = (!empty($userIds) && rand(1, 100) <= 35)
                ? $userIds[array_rand($userIds)]
                : null;

            // 15% wpisów zakończyło się zamówieniem (order_id != null)
            $orderId = (!empty($orderIds) && rand(1, 100) <= 15)
                ? $orderIds[array_rand($orderIds)]
                : null;

            // Jeśli jest zamówienie, zwiększamy szansę, że user_id też jest przypisany
            if ($orderId !== null && $userId === null && !empty($userIds) && rand(1, 100) <= 70) {
                $userId = $userIds[array_rand($userIds)];
            }

            $batch[] = [
                'user_id'             => $userId,
                'order_id'            => $orderId,
                'utm_source'          => $preset['source'],
                'utm_medium'          => $preset['medium'],
                'utm_campaign'        => $preset['campaign'][array_rand($preset['campaign'])],
                'utm_term'            => $preset['terms'][array_rand($preset['terms'])],
                'utm_content'         => $preset['contents'][array_rand($preset['contents'])],
                'utm_id'              => $preset['id'],
                'utm_source_platform' => $preset['platform'],
                'created_at'          => $createdAt->toDateTimeString(),
                'updated_at'          => $createdAt->toDateTimeString(),
            ];

            if (count($batch) >= $batchSize) {
                DB::table('utm_logs')->insert($batch);
                $inserted += count($batch);
                $batch = [];
            }

            $bar->advance();
        }

        if (!empty($batch)) {
            DB::table('utm_logs')->insert($batch);
            $inserted += count($batch);
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("Zakończono! Wstawiono {$inserted} rekordów do tabeli utm_logs.");

        return self::SUCCESS;
    }

    private function pickWeightedPreset(array $presets): array
    {
        $rand = rand(1, 100);
        $current = 0;

        foreach ($presets as $preset) {
            $current += $preset['weight'];
            if ($rand <= $current) {
                return $preset;
            }
        }

        return $presets[0];
    }
}
