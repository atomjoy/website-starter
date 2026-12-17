<?php

use Illuminate\Support\Facades\Route;

// Locales
Route::middleware(['locales'])->group(function () {
    require __DIR__ . '/web/media.php';
    require __DIR__ . '/web/locale.php';
    require __DIR__ . '/web/website.php';
    require __DIR__ . '/web/admin.php';
    require __DIR__ . '/web/notifications.php';
    require __DIR__ . '/settings.php';

    // Hidden in production
    if (app()->isLocal()) {
        require __DIR__ . '/web/test.php';
    }

    // Custom pages, lead form, subscribe
    require __DIR__ . '/web/fallback.php';
});
