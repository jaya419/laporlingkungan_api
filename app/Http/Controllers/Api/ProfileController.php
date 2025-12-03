<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UserProfile;
use App\Models\ValidNik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function completeProfile(Request $request)
    {
        $user = auth()->user();   
        $existingProfile = UserProfile::where('user_id', $user->id)->first();
        if ($existingProfile) {
            return response()->json([
                'success' => false,
                'message' => 'Profil sudah lengkap, tidak dapat diubah lagi.',
            ], 422);
        }

        $validNik = ValidNik::where('nik', $request->nik)->first();

        if (!$validNik) {
            return response()->json([
                'success' => false,
                'message' => 'NIK tidak terdaftar atau tidak valid. Silakan hubungi admin.',
            ], 422);
        }

        $validator = Validator::make($request->all(), [
            'nik' => [
                'required',
                'string',
                'min:10',
                'max:16',
                'regex:/^[0-9]+$/',
                Rule::unique('user_profiles')
            ],
            'full_name' => 'required|string|max:100',
            'address' => 'required|string|max:255',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'phone_number' => [
                'required',
                'string',
                'min:10',
                'max:15',
                'regex:/^[0-9]+$/',
                Rule::unique('user_profiles')
            ],
            'photo' => 'required|image|max:10048|mimes:jpeg,png,jpg',
        ], [
            'nik.required' => 'NIK harus diisi',
            'nik.min' => 'NIK minimal 10 digit',
            'nik.max' => 'NIK maksimal 16 digit',
            'nik.regex' => 'NIK harus berupa angka',
            'nik.unique' => 'NIK sudah digunakan',
            'full_name.required' => 'Nama lengkap harus diisi',
            'address.required' => 'Alamat harus diisi',
            'phone_number.required' => 'Nomor telepon harus diisi',
            'phone_number.min' => 'Nomor telepon minimal 10 digit',
            'phone_number.max' => 'Nomor telepon maksimal 15 digit',
            'phone_number.regex' => 'Nomor telepon harus berupa angka',
            'phone_number.unique' => 'Nomor telepon sudah digunakan',
            'photo.required' => 'Foto profil harus diisi',
            'photo.image' => 'File harus berupa gambar',
            'photo.max' => 'Ukuran foto maksimal 10MB',
            'photo.mimes' => 'Format foto harus JPEG, PNG, atau JPG',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        try {
            $file = $request->file('photo');
            $path = $file->store('photos', 'public');

            $profile = UserProfile::create([
                'user_id' => $user->id,
                'nik' => $request->nik,
                'full_name' => $request->full_name,
                'address' => $request->address,
                'gender' => $request->gender,
                'phone_number' => $request->phone_number,
                'photo' => $path,
                'verified_nik_name' => $validNik->full_name,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Profil berhasil disimpan',
                'data' => $profile,
            ]);
        } catch (\Exception $e) {
            if (isset($path) && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getProfile($userId)
    {
        $profile = UserProfile::where('user_id', $userId)->first();

        if (!$profile) {
            return response()->json([
                'success' => false,
                'message' => 'Profil tidak ditemukan',
            ], 404);
        }

        $profile->photo_url = $profile->photo
            ? asset('storage/' . $profile->photo)
            : null;

        return response()->json([
            'success' => true,
            'data' => $profile,
        ]);
    }

    public function updateProfile(Request $request, $id)
    {
        $profile = UserProfile::find($id);

        if (!$profile) {
            return response()->json([
                'success' => false,
                'message' => 'Profil tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nik' => [
                'required',
                'string',
                'min:10',
                'max:16',
                'regex:/^[0-9]+$/',
                Rule::unique('user_profiles')->ignore($id)
            ],
            'full_name' => 'required|string|max:255',
            'address' => 'required|string',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'phone_number' => [
                'required',
                'string',
                'min:10',
                'max:15',
                'regex:/^[0-9]+$/',
                Rule::unique('user_profiles')->ignore($id)
            ],
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:10048',
        ], [
            'nik.required' => 'NIK harus diisi',
            'nik.min' => 'NIK minimal 10 digit',
            'nik.max' => 'NIK maksimal 16 digit',
            'nik.regex' => 'NIK harus berupa angka',
            'nik.unique' => 'NIK sudah digunakan',
            'phone_number.required' => 'Nomor telepon harus diisi',
            'phone_number.min' => 'Nomor telepon minimal 10 digit',
            'phone_number.max' => 'Nomor telepon maksimal 15 digit',
            'phone_number.regex' => 'Nomor telepon harus berupa angka',
            'phone_number.unique' => 'Nomor telepon sudah digunakan',
            'photo.required' => 'Foto profil harus diisi',
            'photo.image' => 'File harus berupa gambar',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        try {
            if ($request->hasFile('photo')) {
                if ($profile->photo && Storage::disk('public')->exists($profile->photo)) {
                    Storage::disk('public')->delete($profile->photo);
                }
                $profile->photo = $request->file('photo')->store('photos', 'public');
            }

            $profile->nik = $request->nik;
            $profile->full_name = $request->full_name;
            $profile->address = $request->address;
            $profile->gender = $request->gender;
            $profile->phone_number = $request->phone_number;
            $profile->save();

            return response()->json([
                'success' => true,
                'message' => 'Profil berhasil diperbarui',
                'data' => $profile,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }
}