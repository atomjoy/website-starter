<?php

declare(strict_types=1);

namespace App\Facades;

use App\Services\CurrencyConverter as CurrencyConverterService;
use Illuminate\Support\Facades\Facade;

/**
 * @method static float sum(iterable<\App\Contracts\MoneyConvertible|object{amount: float|int|numeric-string, currency: string}> $items, string $toCurrency = 'PLN')
 * @method static float toCurrency(float $amount, string $fromCurrency, string $toCurrency = 'PLN')
 *
 * @see \App\Services\CurrencyConverter
 */
class CurrencyConverter extends Facade
{
	protected static function getFacadeAccessor(): string
	{
		return CurrencyConverterService::class;
	}
}

// Tests:
// CurrencyConverter::shouldReceive('toCurrency')->once()->with(100.0, 'EUR')->andReturn(430.0);