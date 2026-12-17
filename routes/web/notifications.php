<?php

use App\Http\Controllers\Notifications\NotificationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
	// Notifications
	Route::get('/notifications/page/{page}', [NotificationController::class, 'index'])->name('notifications.page');
	Route::get('/notifications/toggle/{id}', [NotificationController::class, 'toggle'])->name('notifications.toggle');
	Route::get('/notifications/remove/{id}', [NotificationController::class, 'remove'])->name('notifications.remove');
	Route::get('/notifications/unread', [NotificationController::class, 'unread'])->name('notifications.unread');
	Route::get('/notifications/readall', [NotificationController::class, 'readall'])->name('notifications.readall');
});
