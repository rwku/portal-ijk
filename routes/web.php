<?php

use App\Http\Controllers\Admin\PortalAppController;
use App\Http\Controllers\Admin\PortalSettingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortalController::class, 'index'])->name('portal.index');
Route::get('/go/{portalApp:slug}', [PortalController::class, 'launch'])->name('portal.go');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', fn () => redirect()->route('admin.apps.index'))->name('home');

    Route::get('/apps', [PortalAppController::class, 'index'])->name('apps.index');
    Route::get('/apps/create', [PortalAppController::class, 'create'])->name('apps.create');
    Route::post('/apps', [PortalAppController::class, 'store'])->name('apps.store');
    Route::get('/apps/{portalApp}/edit', [PortalAppController::class, 'edit'])->name('apps.edit');
    Route::put('/apps/{portalApp}', [PortalAppController::class, 'update'])->name('apps.update');
    Route::patch('/apps/{portalApp}/toggle', [PortalAppController::class, 'toggleStatus'])->name('apps.toggle');
    Route::delete('/apps/{portalApp}', [PortalAppController::class, 'destroy'])->name('apps.destroy');

    Route::get('/settings', [PortalSettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [PortalSettingController::class, 'update'])->name('settings.update');
});
