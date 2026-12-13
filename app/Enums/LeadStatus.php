<?php

namespace App\Enums;

enum LeadStatus: string
{
	case PENDING = 'pending';
	case CONTACTED = 'contacted';
	case DELAYED = 'delayed';
	case LOST = 'lost';
	case QUALIFIED = 'qualified';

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

	public function label(): string
	{
		return match ($this) {
			self::PENDING => 'Oczekujący',
			self::CONTACTED => 'W trakcie kontaktu',
			self::DELAYED => 'Odroczony',
			self::QUALIFIED => 'Zakwalifikowany',
			self::LOST => 'Stracony',
		};
	}
}
