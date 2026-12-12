<?php

namespace App\Console\Commands;

use App\Models\User;
use Database\Seeders\SettingSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use function Laravel\Prompts\confirm;
use function Laravel\Prompts\info;
use function Laravel\Prompts\password;
use function Laravel\Prompts\text;
use function Laravel\Prompts\warning;

// php artisan cms:install
class CmsInstallCommand extends Command
{
    protected $signature = 'cms:install {--force : Skip confirmation prompt in production}';

    protected $description = 'Install the CMS: configure .env, generate APP_KEY, run migrations, storage:link, seeders, and create admin user';

    public function handle(): int
    {
        info('Starting CMS installation...');

        if (app()->isProduction() && ! $this->option('force')) {
            if (! confirm('Application is in production mode. Do you wish to continue?', false)) {
                return self::INVALID;
            }
        }

        // 1. Create .env from .env.example if it does not exist
        $this->ensureEnvFileExists();

        // 2. Generate APP_KEY if empty
        if (empty(config('app.key'))) {
            $this->call('key:generate', ['--force' => true]);
            info('New application key (APP_KEY) generated.');
        }

        // 3. Run database migrations
        $this->call('migrate', ['--force' => true]);

        // 4. Create symbolic link for uploaded files
        if (! file_exists(public_path('storage'))) {
            $this->call('storage:link');
        }

        // 5. Seed default company and SEO settings
        $this->call(SettingSeeder::class);

        // 6. Create initial admin user
        if (confirm('Do you want to create an admin user now?', true)) {
            $this->createAdminUser();
        }

        // 7. Clear cached bootstrap files
        $this->call('optimize:clear');

        info('CMS installation completed successfully! You can now log in.');

        return self::SUCCESS;
    }

    private function ensureEnvFileExists(): void
    {
        $envPath = base_path('.env');
        $examplePath = base_path('.env.example');

        if (! File::exists($envPath) && File::exists($examplePath)) {
            File::copy($examplePath, $envPath);
            warning('Created .env file from .env.example. Make sure your database credentials are configured properly.');
        }
    }

    private function createAdminUser(): void
    {
        $name = text(
            label: 'Admin name',
            default: 'Administrator',
            required: true
        );

        $email = text(
            label: 'Admin email address',
            placeholder: 'admin@example.com',
            required: true,
            validate: fn (string $value) => match (true) {
                ! filter_var($value, FILTER_VALIDATE_EMAIL) => 'Please enter a valid email address.',
                User::where('email', $value)->exists() => 'A user with this email address already exists.',
                default => null,
            }
        );

        $plainPassword = password(
            label: 'Admin password (min. 8 characters)',
            required: true,
            validate: fn (string $value) => strlen($value) < 8
                ? 'Password must be at least 8 characters long.'
                : null
        );

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($plainPassword),
            'email_verified_at' => now(),
            // 'is_admin' => true,
        ]);

        info("Admin account created: {$email}");
    }
}
