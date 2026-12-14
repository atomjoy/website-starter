<?php

use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\UserRoleController;
use Illuminate\Support\Facades\Route;

// Admin
Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    // Admin
    Route::prefix('admin')->name('admin.')->group(function () {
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
    });
});

// Admin, moderator
Route::middleware(['auth', 'verified', 'role:admin|moderator'])->group(function () {
    //
});
