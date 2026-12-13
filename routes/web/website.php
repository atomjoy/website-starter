<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Track only get routes
Route::middleware(['track.unique', 'track.utm'])->group(function () {
    // Website
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/kontakt', [HomeController::class, 'index'])->name('kontakt');
});

// Client panel
Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});
