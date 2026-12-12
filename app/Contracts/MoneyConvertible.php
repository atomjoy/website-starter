<?php

declare(strict_types=1);

namespace App\Contracts;

interface MoneyConvertible
{
	public function getAmount(): float; // 22.55

	public function getCurrency(): string; // PLN
}
