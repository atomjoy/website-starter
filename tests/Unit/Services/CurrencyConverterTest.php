<?php

declare(strict_types=1);

use App\Contracts\MoneyConvertible;
use App\Facades\CurrencyConverter as CurrencyConverterFacade;
use App\Services\CurrencyConverter;
use App\Services\NbpExchangeRateService;

uses(Tests\TestCase::class);

it('converts cross currencies via PLN correctly', function () {
	$nbpMock = Mockery::mock(NbpExchangeRateService::class);

	// 1 USD = 4.00 PLN, 1 EUR = 5.00 PLN
	$nbpMock->shouldReceive('getRate')->once()->with('USD')->andReturn(4.00);
	$nbpMock->shouldReceive('getRate')->once()->with('EUR')->andReturn(5.00);

	$converter = new CurrencyConverter($nbpMock);

	// 100 USD * 4.00 = 400 PLN -> 400 / 5.00 = 80.00 EUR
	$result = $converter->toCurrency(100.00, 'USD', 'EUR');

	expect($result)->toBe(80.00);
});

it('returns exact amount when source and target currencies are identical', function () {
	$nbpMock = Mockery::mock(NbpExchangeRateService::class);
	$nbpMock->shouldNotReceive('getRate');

	$converter = new CurrencyConverter($nbpMock);

	expect($converter->toCurrency(123.456, 'usd', 'USD'))->toBe(123.46);
});

it('sums mixed items and caches rates during loop execution', function () {
	$nbpMock = Mockery::mock(NbpExchangeRateService::class);

	// Dla EUR i USD getRate() wywoła się dokładnie RAZ.
	// Dla PLN nie wywoła się wcale, bo 'PLN' => 1.0 jest już w tablicy $ratesCache!
	$nbpMock->shouldReceive('getRate')->once()->with('EUR')->andReturn(4.00);
	$nbpMock->shouldReceive('getRate')->once()->with('USD')->andReturn(3.00);
	$nbpMock->shouldNotReceive('getRate')->with('PLN');

	$converter = new CurrencyConverter($nbpMock);

	$interfaceItem = new class implements MoneyConvertible {
		public function getAmount(): float
		{
			return 10.0;
		}
		public function getCurrency(): string
		{
			return 'USD';
		}
	};

	$items = [
		$interfaceItem,                                   // 10 USD * 3 = 30 PLN -> / 4 = 7.50 EUR
		(object) ['amount' => 20.0, 'currency' => 'USD'], // 20 USD * 3 = 60 PLN -> / 4 = 15.00 EUR
		(object) ['amount' => 40.0, 'currency' => 'PLN'], // 40 PLN * 1 = 40 PLN -> / 4 = 10.00 EUR
		(object) ['amount' => 50.0, 'currency' => 'EUR'], // 50 EUR (bez przeliczania) = 50.00 EUR
	];

	// Suma w EUR: 7.50 + 15.00 + 10.00 + 50.00 = 82.50 EUR
	$total = $converter->sum($items, 'EUR');

	expect($total)->toBe(82.50);
});

it('works properly through the Laravel Facade', function () {
	$this->mock(NbpExchangeRateService::class, function ($mock) {
		$mock->shouldReceive('getRate')->once()->with('GBP')->andReturn(5.00);
		$mock->shouldReceive('getRate')->once()->with('USD')->andReturn(4.00);
	});

	// 100 GBP = 500 PLN -> 500 / 4 = 125.00 USD
	$result = CurrencyConverterFacade::toCurrency(100.0, 'GBP', 'USD');

	expect($result)->toBe(125.00);
});
