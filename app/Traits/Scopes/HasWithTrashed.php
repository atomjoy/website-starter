<?php

namespace App\Traits\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

trait HasWithTrashed
{

	/**
	 * Filtruj gdy użytkownik posiada rolę z tablicy.
	 */
	public function scopeFilterWithTrashed(Builder $query, array $onlyRoles = ['admin', 'superadmin']): Builder
	{
		if (!Auth::check()) {
			return $query;
		}

		if (!Auth::user()->hasRole($onlyRoles)) {
			return $query;
		}

		return $query->withTrashed();
	}
}
