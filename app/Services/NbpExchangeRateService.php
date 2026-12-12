<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class NbpExchangeRateService
{
	// https://api.nbp.pl/api/exchangerates/rates/a/{$currency}?format=json
	private const BASE_URL = 'https://api.nbp.pl/api/exchangerates/rates/a';

	private const FALLBACK_RATES = [
		'PLN' => 1.00,
		'USD' => 4.00,
		'EUR' => 4.30,
		'CHF' => 4.50,
		'GBP' => 5.20,
	];

	public function getRate(string $currency): float
	{
		$currency = strtoupper(trim($currency));

		if ($currency === 'PLN') {
			return 1.0;
		}

		$cacheKey = "nbp_rate_{$currency}";

		if (Cache::has($cacheKey)) {
			return (float) Cache::get($cacheKey);
		}

		try {
			$response = Http::baseUrl(self::BASE_URL)
				->timeout(3)
				->retry(2, 100)
				->get("{$currency}", ['format' => 'json']);

			if ($response->successful() && $rate = $response->json('rates.0.mid')) {
				$floatRate = (float) $rate;
				Cache::put($cacheKey, $floatRate, now()->addHours(1));

				return $floatRate;
			}

			Log::warning('Failed to retrieve the exchange rate from the NBP API', [
				'currency' => $currency,
				'status'   => $response->status(),
			]);
		} catch (Throwable $e) {
			Log::error('NBP API connection exception', [
				'currency' => $currency,
				'message'  => $e->getMessage(),
			]);
		}

		$fallback = self::FALLBACK_RATES[$currency] ?? 1.0;

		if ($fallback <= 0.0) {
			$fallback = 1.0;
		}

		Cache::put($cacheKey, $fallback, now()->addMinutes(15));

		return $fallback;
	}
}
