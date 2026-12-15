<?php

namespace App\Enums;

enum DealStatus: string
{
	case PROPOSAL_PREPARATION = 'proposal_preparation';
	case PROPOSAL_SENT = 'proposal_sent';
	case NEGOTIATIONS = 'negotiations';
	case LOST = 'lost';
	case WON = 'won';

	public static function values(): array
	{
		return array_column(self::cases(), 'value');
	}

	public static function array(): array
	{
		return array_combine(
			array_column(self::cases(), 'name'),
			array_column(self::cases(), 'value')
		);
	}

	public function probability(): int
	{
		return match ($this) {
			self::PROPOSAL_PREPARATION => 20,
			self::PROPOSAL_SENT        => 50,
			self::NEGOTIATIONS         => 75,
			self::WON                  => 100,
			self::LOST                 => 0,
		};
	}
}
