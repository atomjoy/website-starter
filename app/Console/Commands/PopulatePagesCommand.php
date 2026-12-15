<?php

namespace App\Console\Commands;

use App\Models\MenuItem;
use App\Models\Page;
use Illuminate\Console\Command;

class PopulatePagesCommand extends Command
{
	protected $signature = 'db:populate-pages {count=6 : Liczba elementów do utworzenia}';

	protected $description = 'Generuje elementy w bazie danych.';

	public function handle()
	{
		$count = (int) $this->argument('count');

		$this->info("Rozpoczynam generowanie {$count} elementów...");

		$bar = $this->output->createProgressBar($count);

		$bar->start();

		for ($i = 0; $i < $count; $i++) {
			// Czyść tylko gdy błędy
			// MenuItem::query()->delete();
			// Page::query()->delete();

			Page::factory()->create(['menu' => true, 'footer' => true]);
			$bar->advance();
		}

		$bar->finish();
		$this->newLine(2);
		$this->info("Sukces! Wygenerowano {$count} artykułów w strukturze katalogów pages/{id}.");
		$this->comment('Upewnij się, że wykonałeś: php artisan storage:link');
		return Command::SUCCESS;
	}
}
