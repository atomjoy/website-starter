<?php

namespace App\Console\Commands;

use App\Actions\Settings\PicksumAvatar;
use App\Models\User;
use Illuminate\Console\Command;

// php artisan db:populate-users
class PopulateUsersCommand extends Command
{
	protected $signature = 'db:populate-users {count=50}';

	protected $description = 'Generuje losowych użytkowników za pomocą Factory do testów lokalnych';

	public function handle()
	{
		$count = (int) $this->argument('count');

		if (!class_exists(\Database\Factories\UserFactory::class) && !method_exists(User::class, 'factory')) {
			$this->error('Model User nie posiada zdefiniowanej fabryki (Factory).');
			return Command::FAILURE;
		}

		$this->info("Rozpoczynam generowanie {$count} użytkowników z losowymi statusami...");

		$bar = $this->output->createProgressBar($count);
		$bar->start();

		for ($i = 0; $i < $count; $i++) {
			// Losowanie: 80% szans na zweryfikowany e-mail, w przeciwnym razie null
			$emailVerifiedAt = (rand(1, 100) <= 80) ? now() : null;

			// Losowanie: 40% szans na włączone 2FA, w przeciwnym razie null
			$twoFactorConfirmedAt = (rand(1, 100) <= 40) ? now() : null;

			$user = User::factory()->create([
				'email_verified_at' => $emailVerifiedAt,
				'two_factor_confirmed_at' => $twoFactorConfirmedAt,
				'created_at' => now()->addDays(rand(-70, 7)),
			]);

			try {
				if ($user) {
					$filename = PicksumAvatar::randomImage();
					$user->update([
						'avatar' => $filename
					]);
				}
			} catch (\Exception $e) {
				$this->error("\nNie udało się pobrać zdjęcia dla ID: {$user->id} - " . $e->getMessage());
			}

			$bar->advance();
		}

		$bar->finish();
		$this->newLine(2);

		$this->info("Sukces! Pomyślnie dodano {$count} zróżnicowanych użytkowników.");
		return Command::SUCCESS;
	}
}
