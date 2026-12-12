<?php

namespace App\Providers;

use App\Services\CurrencyConverter;
use App\Services\NbpExchangeRateService;
use Illuminate\Support\ServiceProvider;

class CurrencyProvider extends ServiceProvider
{
	public function register(): void
	{
		$this->app->singleton(NbpExchangeRateService::class);
		$this->app->singleton(CurrencyConverter::class);
	}

	public function boot(): void
	{
		//
	}
}
