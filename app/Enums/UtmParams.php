<?php

namespace App\Enums;

use App\Traits\Enums\HasValues;

enum UtmParams: string
{
	use HasValues;

	case SOURCE = 'utm_source';
	case MEDIUM = 'utm_medium';
	case CAMPAIGN = 'utm_campaign';
	case TERM = 'utm_term';
	case CONTENT = 'utm_content';
	case SOURCE_PLATFORM = 'utm_source_platform';
	case ID = 'utm_id';
}
