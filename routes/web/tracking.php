<?php

use App\Http\Controllers\Utils\TrackingController;
use Illuminate\Support\Facades\Route;

Route::get(
	'/track/newsletter/{newsletter}/{subscriber}',
	[TrackingController::class, 'newsletterImage']
)->name('track.newsletter.open');
