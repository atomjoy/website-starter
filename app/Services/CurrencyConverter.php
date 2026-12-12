<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\MoneyConvertible;

class CurrencyConverter
{
	public function __construct(
		private readonly NbpExchangeRateService $exchangeRateService,
	) {}

	/**
	 * Sums up any collection or array of items, converting each one into the target currency.
	 *
	 * $grouped = Donation::where('status', 'paid')
	 * ->selectRaw('currency, SUM(amount) as amount')
	 * ->groupBy('currency')->get();
	 *
	 * @param iterable<MoneyConvertible|object{amount: float|int|numeric-string, currency: string}> $items
	 */
	public function sum(iterable $items, string $toCurrency = 'PLN'): float
	{
		$to = strtoupper(trim($toCurrency));
		$toRate = $this->exchangeRateService->getRate($to);

		$ratesCache = [
			'PLN' => 1.0,
			$to   => $toRate,
		];

		$total = 0.0;

		foreach ($items as $item) {
			if ($item instanceof MoneyConvertible) {
				$from = $item->getCurrency();
				$amount = $item->getAmount();
			} else {
				$from = (string) $item->currency;
				$amount = (float) $item->amount;
			}

			$from = strtoupper(trim($from));

			if ($from === $to) {
				$total += round($amount, 2);
				continue;
			}

			if (!isset($ratesCache[$from])) {
				$ratesCache[$from] = $this->exchangeRateService->getRate($from);
			}

			$total += round(($amount * $ratesCache[$from]) / $toRate, 2);
		}

		return round($total, 2);
	}

	/**
	 * Convert amount to currency.
	 */
	public function toCurrency(float $amount, string $fromCurrency, string $toCurrency = 'PLN'): float
	{
		$from = strtoupper(trim($fromCurrency));
		$to = strtoupper(trim($toCurrency));

		if ($from === $to) {
			return round($amount, 2);
		}

		$fromRate = $this->exchangeRateService->getRate($from);
		$toRate = $this->exchangeRateService->getRate($to);

		return round(($amount * $fromRate) / $toRate, 2);
	}
}
