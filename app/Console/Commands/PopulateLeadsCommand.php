<?php

namespace App\Console\Commands;

use App\Models\Lead;
use Illuminate\Console\Command;

// php artisan db:populate-leads
class PopulateLeadsCommand extends Command
{
	protected $signature = 'db:populate-leads {count=6 : Liczba elementów do utworzenia}';

	protected $description = 'Generuje modele leads';

	public function handle()
	{
		$count = (int) $this->argument('count');

		$this->info("Rozpoczynam generowanie {$count} elementów...");

		$bar = $this->output->createProgressBar($count);

		$bar->start();

		for ($i = 0; $i < $count; $i++) {
			Lead::factory()->create();

			if ($i == 3) {
				Lead::factory()->lost()->create();
			}

			$bar->advance();
		}

		$bar->finish();
		$this->newLine(2);
		$this->info("Sukces! Wygenerowano {$count} artykułów w strukturze katalogów leads/{id}.");
		$this->comment('Upewnij się, że wykonałeś: php artisan storage:link');
		return Command::SUCCESS;
	}
}
