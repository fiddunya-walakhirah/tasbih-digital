<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DhikrController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\UserAuthController;
use App\Http\Controllers\User\TasbihController;
use Illuminate\Support\Facades\Route;

// User Entry (Single access code >= 8 chars, no email required)
Route::get('/', [UserAuthController::class, 'showLoginForm'])->name('user.login');
Route::post('/enter', [UserAuthController::class, 'enter'])->name('user.enter');
Route::post('/logout', [UserAuthController::class, 'logout'])->name('user.logout');

// Authenticated Customer Routes (role:user)
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/tasbih', [TasbihController::class, 'tasbih'])->name('user.tasbih');
    Route::get('/dashboard', [TasbihController::class, 'dashboard'])->name('user.dashboard');

    Route::post('/tasbih/count', [TasbihController::class, 'increment'])->name('user.tasbih.count');
    Route::post('/tasbih/undo', [TasbihController::class, 'decrement'])->name('user.tasbih.undo');
    Route::post('/tasbih/reset', [TasbihController::class, 'resetToday'])->name('user.tasbih.reset');

    Route::post('/dashboard/target', [TasbihController::class, 'updateTarget'])->name('user.target.update');
    Route::post('/dashboard/password', [TasbihController::class, 'updatePassword'])->name('user.password.update');
});

// Admin Auth (Email + Password)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Authenticated Admin Routes (role:admin)
    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
        Route::post('/customers/{customer}/reset-password', [CustomerController::class, 'resetPassword'])->name('customers.reset-password');
        Route::post('/customers/{customer}/toggle-status', [CustomerController::class, 'toggleStatus'])->name('customers.toggle-status');

        Route::get('/dhikrs', [DhikrController::class, 'index'])->name('dhikrs.index');
        Route::post('/dhikrs', [DhikrController::class, 'store'])->name('dhikrs.store');
        Route::put('/dhikrs/{dhikr}', [DhikrController::class, 'update'])->name('dhikrs.update');
        Route::delete('/dhikrs/{dhikr}', [DhikrController::class, 'destroy'])->name('dhikrs.destroy');
    });
});
