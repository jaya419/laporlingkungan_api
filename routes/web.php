<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserProfileController;
use Illuminate\Support\Facades\Route;

// Admin Routes
Route::prefix('admin')->group(function () {
    // Auth Routes
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('admin.register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    // Protected Routes - menggunakan middleware 'admin'
    Route::middleware('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
        
        // Reports Management
        Route::get('/reports', [ReportController::class, 'index'])->name('admin.reports.index');
        Route::get('/reports/{id}', [ReportController::class, 'show'])->name('admin.reports.show');
        Route::put('/reports/{id}/status', [ReportController::class, 'updateStatus'])->name('admin.reports.updateStatus'); // TAMBAHKAN INI
        Route::delete('/reports/{id}', [ReportController::class, 'destroy'])->name('admin.reports.destroy');
        
        // Profiles Management
        Route::get('/profiles', [UserProfileController::class, 'index'])->name('admin.profiles.index');
        Route::get('/profiles/{id}', [UserProfileController::class, 'show'])->name('admin.profiles.show');
        Route::delete('/profiles/{id}', [UserProfileController::class, 'destroy'])->name('admin.profiles.destroy');
        
        // Users Management (untuk user tanpa profil)
        Route::get('/users/{user}', [UserProfileController::class, 'showUser'])->name('admin.users.show');
    });
});