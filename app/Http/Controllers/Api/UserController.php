<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    // ======================================================
    // 🔹 DELETE ACCOUNT
    // ======================================================
    public function deleteAccount(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|current_password'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Password tidak valid'
            ], 422);
        }

        $user = $request->user();
        
        // Hapus token user
        $user->tokens()->delete();
        
        // Hapus user
        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'Akun berhasil dihapus'
        ]);
    }

    // ======================================================
    // 🔹 GET USER DATA
    // ======================================================
    public function getUserData(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'data' => [
                'user' => $user,
            ]
        ]);
    }

    // ======================================================
    // 🔹 PROFILE (sama dengan getUserData)
    // ======================================================
    public function profile(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'data' => [
                'user' => $user,
            ]
        ]);
    }

        public function deleteUserByEmail(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email|exists:users,email',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first(),
                ], 400);
            }

            $email = $request->email;
            
            // Cari user berdasarkan email
            $user = User::where('email', $email)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak ditemukan',
                ], 404);
            }

            // Hapus semua data terkait user
            \DB::transaction(function () use ($user) {
                // Hapus profile jika ada
                if ($user->profile) {
                    $user->profile->delete();
                }

                // Hapus reports jika ada
                if ($user->reports) {
                    $user->reports()->delete();
                }

                // Hapus token sanctum
                $user->tokens()->delete();

                // Hapus user
                $user->delete();
            });

            return response()->json([
                'success' => true,
                'message' => 'User berhasil dihapus dari sistem',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }
}
