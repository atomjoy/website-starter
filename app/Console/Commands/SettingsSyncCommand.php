<?php

namespace App\Console\Commands;

use App\Models\Setting;
use Database\Seeders\SettingSeeder;
use Illuminate\Console\Command;

// php artisan settings:sync
class SettingsSyncCommand extends Command
{
    protected $signature = 'settings:sync {--fresh : Reset all settings to their default values}';

    protected $description = 'Synchronize default CMS setting keys with the database';

    public function handle(): int
    {
        if ($this->option('fresh')) {
            if (! $this->confirm('Are you sure you want to delete existing settings and restore defaults?')) {
                return self::INVALID;
            }

            Setting::truncate();
        }

        $this->call(SettingSeeder::class);

        $this->info('Settings have been synchronized with the database.');

        return self::SUCCESS;
    }
}
