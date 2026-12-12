<?php

use Illuminate\Support\Facades\Route;

// Locales
Route::middleware(['locales'])->group(function () {
    require __DIR__ . '/web/locale.php';    
    require __DIR__ . '/web/website.php';    
    require __DIR__ . '/web/admin.php';
    require __DIR__ . '/settings.php';

    if (app()->isLocal()) {
        // Hidden in production
        // require __DIR__ . '/test/test.php';
    }

    // Custom pages, lead form, subscribe
    // require __DIR__ . '/web/fallback.php';
});