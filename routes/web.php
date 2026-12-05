<?php

use App\Http\Controllers\Admin\ApiKeyController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PasswordController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ScreenshotController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\ShareController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('admin.dashboard'));

Route::get('/s/{code}', [ShareController::class, 'show'])
    ->where('code', '[A-Za-z0-9_-]+')
    ->middleware('throttle:30,1')
    ->name('share.show');

Route::get('/i/{code}', [ShareController::class, 'raw'])
    ->where('code', '[A-Za-z0-9_-]+')
    ->name('share.raw');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/screenshots', [ScreenshotController::class, 'index'])->name('screenshots.index');
    Route::get('/screenshots/export', [ScreenshotController::class, 'export'])->name('screenshots.export');
    Route::delete('/screenshots', [ScreenshotController::class, 'bulkDestroy'])->name('screenshots.bulkDestroy');
    Route::delete('/screenshots/{screenshot}', [ScreenshotController::class, 'destroy'])->name('screenshots.destroy')->whereNumber('screenshot');
    Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/api-keys', [ApiKeyController::class, 'index'])->name('api-keys.index');
    Route::post('/api-keys', [ApiKeyController::class, 'store'])->name('api-keys.store');
    Route::patch('/api-keys/{apiKey}', [ApiKeyController::class, 'update'])->name('api-keys.update');
    Route::delete('/api-keys/{apiKey}', [ApiKeyController::class, 'destroy'])->name('api-keys.destroy');
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
});
