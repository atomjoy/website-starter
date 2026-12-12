<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class PublicDirectoryProvider extends ServiceProvider
{
	public function register(): void
	{
		// Create symlinks
		config(['filesystems.links' => [
			public_path('storage') => storage_path('app/public'),
			base_path('public_html') => base_path('public')
		]]);

		// Change directory
		$this->app->bind('path.public', function () {
			return base_path('public_html');
		});
	}

	public function boot(): void
	{
		//
	}
}
