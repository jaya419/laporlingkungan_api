<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\ValidNikController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/verify-nik', [ValidNikController::class, 'verify']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user-data', [UserController::class, 'getUserData']);
    Route::get('/user', [UserController::class, 'profile']);
    Route::delete('/user/delete', [UserController::class, 'deleteAccount']);
    Route::post('/delete-account', [UserController::class, 'deleteAccount']);
    
    Route::post('/delete-user-by-email', [UserController::class, 'deleteUserByEmail']);

    Route::get('/current-user', function (Request $request) {
        return response()->json([
            'success' => true,
            'data' => $request->user(),
        ]);
    });

    Route::get('/profile/{userId}', [ProfileController::class, 'getProfile']);
    Route::post('/profile/complete', [ProfileController::class, 'completeProfile']);
    Route::post('/profile/update/{id}', [ProfileController::class, 'updateProfile']);

    Route::get('/reports', [ReportController::class, 'index']);
    Route::post('/reports', [ReportController::class, 'store']);
    Route::delete('/reports/{id}', [ReportController::class, 'destroy']);
    Route::get('/reports/recent', [ReportController::class, 'getRecentReports']);
    Route::get('/admin/reports', [ReportController::class, 'getAllReports']);
    Route::put('/reports/{id}/status', [ReportController::class, 'updateStatus']);
});