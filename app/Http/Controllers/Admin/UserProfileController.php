<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserProfile;
use App\Models\User;
use Illuminate\Http\Request;

class UserProfileController extends Controller
{
    public function index()
    {
        $users = User::with('profile')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.profiles.index', compact('users'));
    }

    public function show($id)
    {
        $profile = UserProfile::with('user', 'reports')->findOrFail($id);
        
        // Ambil user dari relationship profile
        $user = $profile->user;
        
        return view('admin.profiles.show', compact('profile', 'user'));
    }

    /**
     * Menampilkan detail user yang belum melengkapi profil
     */
    public function showUser($id)
    {
        $user = User::with('profile')->findOrFail($id);
        
        return view('admin.users.show', compact('user'));
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Hapus photo profile jika ada
        if ($user->profile && $user->profile->photo) {
            \Storage::disk('public')->delete($user->profile->photo);
        }

        $user->delete();

        return redirect()->route('admin.profiles.index')->with('success', 'User dan profil berhasil dihapus!');
    }

    /**
     * API untuk Flutter - Cek status kelengkapan profil
     */
    public function checkProfileStatus(Request $request)
    {
        try {
            $user = $request->user(); // User yang sedang login
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak ditemukan'
                ], 404);
            }

            $profile = UserProfile::where('user_id', $user->id)->first();
            
            $requiredFields = ['nik', 'full_name', 'phone_number', 'address', 'gender'];
            $completedFields = 0;
            $missingFields = [];
            
            if ($profile) {
                foreach ($requiredFields as $field) {
                    if (!empty($profile->$field) && $profile->$field != '-') {
                        $completedFields++;
                    } else {
                        $missingFields[] = $field;
                    }
                }
            } else {
                $missingFields = $requiredFields;
            }
            
            $isComplete = $completedFields >= 3; // Minimal 3 field terisi
            $completionPercentage = ($completedFields / count($requiredFields)) * 100;
            
            return response()->json([
                'success' => true,
                'data' => [
                    'is_profile_complete' => $isComplete,
                    'completion_percentage' => $completionPercentage,
                    'completed_fields' => $completedFields,
                    'total_fields' => count($requiredFields),
                    'missing_fields' => $missingFields,
                    'profile_exists' => !is_null($profile)
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
}