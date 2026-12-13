<?php

use App\Http\Controllers\Fallback\PageController;
use Illuminate\Support\Facades\Route;

// Track only get routes
Route::middleware(['track.unique', 'track.utm'])->group(function () {
	// Custom pages (with slug)
	Route::get('{path}', [PageController::class, 'index'])
		// ->where('path', '.*') // all routes
		->where('path', '[a-z0-9]+(?:-[a-z0-9]+)*') // with slug
		->name('page');
});
