<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            // Firma
            'company_name'        => 'Moja Firma Sp. z o.o.',
            'company_nip'         => '',
            'company_email'       => 'kontakt@mojafirma.org',
            'company_logo'        => null,

            // Transmisja
            'stream_start_at'     => null,
            'stream_url'          => '',
            'stream_active'       => '0',

            // SEO & Analytics
            'meta_title'          => 'Moja Strona WWW',
            'meta_description'    => '',
            'meta_keywords'       => '',
            'og_image'            => null,
            'google_analytics_id' => '',
        ];

        foreach ($defaults as $key => $value) {
            Setting::firstOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        Setting::clearCache();
    }
}
