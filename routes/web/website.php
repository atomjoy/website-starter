<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Public\LeadController;
use Illuminate\Support\Facades\Route;

// Track only get routes
Route::middleware(['track.unique', 'track.utm'])->group(function () {
    // Website
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
});

// Leads contact form
Route::post('/form/leads', [LeadController::class, 'store'])->name('form.leads');

// Client panel
Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});
