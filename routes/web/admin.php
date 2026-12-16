<?php

use App\Http\Controllers\Admin\Analytics\AnalyticsController;
use App\Http\Controllers\Admin\Analytics\UtmReportController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\UserRoleController;
use App\Http\Controllers\Admin\Leads\LeadController;
use App\Http\Controllers\Admin\Deals\DealController;
use App\Http\Controllers\Admin\Pages\PageController;
use Illuminate\Support\Facades\Route;

// Admin
Route::prefix('admin')->name('admin.')->group(function () {

    // Admin
    Route::middleware(['auth', 'verified', 'role:admin|superadmin'])->group(function () {
        // Seos
        Route::resource('seo', SeoController::class)->except(['show']);
        // Users
        Route::resource('users', UserController::class)->except(['show']);
        Route::post('users/bulk-delete', [UserController::class, 'bulkDelete'])->name('users.bulkDelete');
        Route::get('/users/{user}/roles', [UserRoleController::class, 'edit'])->name('users.roles.edit');
        Route::put('/users/{user}/roles', [UserRoleController::class, 'update'])->name('users.roles.update');
        // Settings
        Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
        Route::delete('/settings/image/{key}', [SettingController::class, 'destroyImage'])->name('settings.image.destroy');
        // Restore trashed
        Route::put('leads/{lead}/restore', [LeadController::class, 'restore'])->withTrashed()->name('leads.restore');
        Route::put('deals/{deal}/restore', [DealController::class, 'restore'])->withTrashed()->name('deals.restore');
        // Analytics stats
        Route::get('analytics', [AnalyticsController::class, 'index'])->name('analytics');
        Route::get('utm-reports', [UtmReportController::class, 'index'])->name('utm-reports');
        // Pages
        Route::resource('pages', PageController::class);
        Route::post('pages/bulk-delete', [PageController::class, 'bulkDelete'])->name('pages.bulkDelete');
    });

    // Trader, Admin
    Route::middleware(['auth', 'role:trader|admin|superadmin', 'auth.check_user_status'])
        ->group(function () {
            // Leads
            Route::resource('leads', LeadController::class)->withTrashed(['show', 'edit', 'update', 'destroy']);
            Route::post('leads/bulk-delete', [LeadController::class, 'bulkDelete'])->name('leads.bulkDelete');

            Route::resource('deals', DealController::class)->withTrashed(['show', 'edit', 'update']);
            Route::post('deals/bulk-delete', [DealController::class, 'bulkDelete'])->name('deals.bulkDelete');
        });

    // Moderator, Admin
    Route::middleware(['auth', 'verified', 'role:admin|moderator|superadmin'])->group(function () {
        //
    });
});
