<?php

use App\Http\Controllers\Locale\LocaleController;
use Illuminate\Support\Facades\Route;

// Musi być w grupie z middleware('locales')
Route::get('/change/locale/{locale}', [LocaleController::class, 'update'])->name('locale.update');
