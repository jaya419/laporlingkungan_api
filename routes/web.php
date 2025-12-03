<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ValidNikController;
use App\Http\Controllers\Admin\UserProfileController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->group(function () {

    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('admin.register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    Route::middleware('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::resource('valid-niks', ValidNikController::class)->names([
            'index' => 'admin.valid-niks.index',
            'create' => 'admin.valid-niks.create',
            'store' => 'admin.valid-niks.store',
            'edit' => 'admin.valid-niks.edit',
            'update' => 'admin.valid-niks.update',
            'destroy' => 'admin.valid-niks.destroy'
        ]);
        
        Route::post('/valid-niks/bulk-upload', [ValidNikController::class, 'bulkUpload'])->name('admin.valid-niks.bulk-upload');
        Route::post('/valid-niks/delete-all', [ValidNikController::class, 'deleteAll'])->name('admin.valid-niks.delete-all');
            
        Route::get('/reports', [ReportController::class, 'index'])->name('admin.reports.index');
        Route::get('/reports/{id}', [ReportController::class, 'show'])->name('admin.reports.show');
        Route::put('/reports/{id}/status', [ReportController::class, 'updateStatus'])->name('admin.reports.updateStatus');
        Route::delete('/reports/{id}', [ReportController::class, 'destroy'])->name('admin.reports.destroy');
        
        Route::get('/profiles', [UserProfileController::class, 'index'])->name('admin.profiles.index');
        Route::get('/profiles/{id}', [UserProfileController::class, 'show'])->name('admin.profiles.show');
        Route::delete('/profiles/{id}', [UserProfileController::class, 'destroy'])->name('admin.profiles.destroy');
        
        Route::get('/users/{user}', [UserProfileController::class, 'showUser'])->name('admin.users.show');
    });
});