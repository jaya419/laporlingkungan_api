<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ======================================================
// 🔹 PUBLIC ROUTES
// ======================================================
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ======================================================
// 🔹 PROTECTED ROUTES (HARUS PAKAI TOKEN SANCTUM)
// ======================================================
Route::middleware('auth:sanctum')->group(function () {

    // AUTH
    Route::post('/logout', [AuthController::class, 'logout']);

    // USER
    Route::get('/user-data', [UserController::class, 'getUserData']);
    Route::get('/user', [UserController::class, 'profile']);
    Route::delete('/user/delete', [UserController::class, 'deleteAccount']);
    Route::post('/delete-account', [UserController::class, 'deleteAccount']);
    
    // ✅ ROUTE BARU: Delete user by email
    Route::post('/delete-user-by-email', [UserController::class, 'deleteUserByEmail']);

    // ✅ Tambahkan ini agar Flutter bisa ambil user login langsung dari Sanctum
    Route::get('/current-user', function (Request $request) {
        return response()->json([
            'success' => true,
            'data' => $request->user(),
        ]);
    });

    // PROFILE (sinkron Flutter)
    Route::get('/profile/{userId}', [ProfileController::class, 'getProfile']);
    Route::post('/profile/complete', [ProfileController::class, 'completeProfile']);
    Route::post('/profile/update/{id}', [ProfileController::class, 'updateProfile']); // gunakan POST agar mudah dari Flutter multipart

    // REPORT (sinkron Flutter) - DIPERBARUI
    Route::get('/reports', [ReportController::class, 'index']);
    Route::post('/reports', [ReportController::class, 'store']);
    Route::delete('/reports/{id}', [ReportController::class, 'destroy']);
    Route::get('/reports/recent', [ReportController::class, 'getRecentReports']);
    
    // ✅ ROUTE BARU: Get semua reports untuk admin (jika diperlukan)
    Route::get('/admin/reports', [ReportController::class, 'getAllReports']);
    
    // ✅ ROUTE BARU: Update status report
    Route::put('/reports/{id}/status', [ReportController::class, 'updateStatus']);
});

// ======================================================
// 🔹 ROUTES UNTUK ADMIN PANEL (WEB)
// ======================================================
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/reports', [Admin\ReportController::class, 'index']);
    Route::get('/reports/{id}', [Admin\ReportController::class, 'show']);
    Route::put('/reports/{id}/status', [Admin\ReportController::class, 'updateStatus']);
    Route::delete('/reports/{id}', [Admin\ReportController::class, 'destroy']);
});