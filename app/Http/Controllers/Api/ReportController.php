<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReportController extends Controller
{
    /**
     * Get reports for authenticated user
     */
   public function index(Request $request)
    {
        try {
            $reports = Report::where('user_id', $request->user()->id)
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($report) {
                    return [
                        'id' => $report->id,
                        'title' => $report->title,
                        'description' => $report->description,
                        'category' => $report->category,
                        'location' => $report->location,
                        'address' => $report->address,
                        'image' => $report->image,
                        'status' => $report->status,
                        'created_at' => $report->created_at->toISOString(),
                        'updated_at' => $report->updated_at->toISOString(),
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $reports
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data laporan: ' . $e->getMessage()
            ], 500);
        }
    }


    /**
     * Create new report with Palu city validation
     */
 public function store(Request $request)
    {
        // ✅ Cek apakah user sudah melengkapi profil
        $profile = \App\Models\UserProfile::where('user_id', $request->user()->id)->first();

        if (!$profile) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan lengkapi profil Anda terlebih dahulu sebelum membuat laporan.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string',
            'address' => 'required|string',
            'category' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // 🔥 VALIDASI LOKASI KOTA PALU YANG LEBIH KETAT
        $location = $request->location;
        $address = $request->address;
        
        // Validasi 1: Cek teks alamat mengandung "Palu"
        $isPaluText = stripos($address, 'palu') !== false || 
                      stripos($location, 'palu') !== false;

        // Validasi 2: Cek koordinat berada dalam batas Kota Palu
        $isPaluCoordinate = false;
        $coordinates = explode(',', $location);
        if (count($coordinates) == 2) {
            $latitude = trim($coordinates[0]);
            $longitude = trim($coordinates[1]);
            
            if (is_numeric($latitude) && is_numeric($longitude)) {
                $isPaluCoordinate = $this->isCoordinateInPalu((float)$latitude, (float)$longitude);
            }
        }

        // 🔥 HARUS MEMENUHI KEDUA VALIDASI
        if (!$isPaluText || !$isPaluCoordinate) {
            \Log::warning('Attempt to create report outside Palu', [
                'user_id' => $request->user()->id,
                'location' => $location,
                'address' => $address,
                'is_palu_text' => $isPaluText,
                'is_palu_coordinate' => $isPaluCoordinate
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Laporan hanya dapat dibuat di dalam wilayah Kota Palu. Pastikan lokasi Anda berada di Kota Palu.',
            ], 403);
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('report_images', 'public');
        }

        $report = Report::create([
            'user_id' => $request->user()->id,
            'user_profile_id' => $profile->id,
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'address' => $request->address,
            'category' => $request->category,
            'image' => $imagePath,
            'status' => 'menunggu',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Laporan berhasil dikirim',
            'data' => $report
        ], 201);
    }

    /**
     * Check if coordinates are within Palu city boundaries
     */
private function isCoordinateInPalu(float $latitude, float $longitude): bool
    {
        // 🔥 BATAS WILAYAH KOTA PALU YANG LEBIH AKURAT
        // Berdasarkan koordinat administratif Kota Palu
        $paluBoundaries = [
            'min_lat' => -1.0,    // Batas paling selatan
            'max_lat' => -0.7,    // Batas paling utara
            'min_lng' => 119.7,   // Batas paling barat  
            'max_lng' => 120.0,   // Batas paling timur
        ];
        
        // Validasi 1: Cek koordinat berada dalam batas Kota Palu
        $isInBoundary = $latitude >= $paluBoundaries['min_lat'] && 
                       $latitude <= $paluBoundaries['max_lat'] && 
                       $longitude >= $paluBoundaries['min_lng'] && 
                       $longitude <= $paluBoundaries['max_lng'];
        
        if (!$isInBoundary) {
            \Log::info("Koordinat di luar batas Kota Palu", [
                'lat' => $latitude,
                'lng' => $longitude,
                'bounds' => $paluBoundaries
            ]);
            return false;
        }
        
        // 🔥 VALIDASI 2: CEK JARAK DARI PUSAT KOTA (Radius ~15km)
        $paluCenterLat = -0.894583;
        $paluCenterLng = 119.874722;
        
        // Hitung jarak menggunakan Haversine formula (dalam km)
        $earthRadius = 6371; // Radius bumi dalam km
        
        $latDiff = deg2rad($latitude - $paluCenterLat);
        $lngDiff = deg2rad($longitude - $paluCenterLng);
        
        $a = sin($latDiff / 2) * sin($latDiff / 2) + 
             cos(deg2rad($paluCenterLat)) * cos(deg2rad($latitude)) * 
             sin($lngDiff / 2) * sin($lngDiff / 2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distance = $earthRadius * $c;
        
        // Radius maksimal 15km dari pusat kota
        $maxDistance = 15;
        
        $isWithinDistance = $distance <= $maxDistance;
        
        if (!$isWithinDistance) {
            \Log::info("Koordinat di luar radius Kota Palu", [
                'lat' => $latitude,
                'lng' => $longitude,
                'distance_km' => round($distance, 2),
                'max_distance' => $maxDistance
            ]);
        }
        
        return $isWithinDistance;
    }

    /**
     * Delete report
     */
   public function destroy($id, Request $request)
    {
        try {
            $report = Report::where('id', $id)
                ->where('user_id', $request->user()->id)
                ->first();

            if (!$report) {
                return response()->json([
                    'success' => false,
                    'message' => 'Laporan tidak ditemukan'
                ], 404);
            }

            // Delete image if exists
            if ($report->image) {
                \Storage::disk('public')->delete($report->image);
            }

            $report->delete();

            return response()->json([
                'success' => true,
                'message' => 'Laporan berhasil dihapus'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus laporan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get recent reports (untuk home page)
     */
public function getRecentReports(Request $request)
    {
        try {
            $reports = Report::where('user_id', $request->user()->id)
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get()
                ->map(function ($report) {
                    return [
                        'id' => $report->id,
                        'title' => $report->title,
                        'description' => $report->description,
                        'category' => $report->category,
                        'location' => $report->location,
                        'image' => $report->image,
                        'status' => $report->status,
                        'created_at' => $report->created_at->toISOString(),
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $reports
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data laporan terbaru: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all reports (untuk admin)
     */
    public function getAllReports(Request $request)
    {
        try {
            // Cek jika user adalah admin
            if (!$request->user()->is_admin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access'
                ], 403);
            }

            $reports = Report::with(['user', 'userProfile'])
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($report) {
                    return [
                        'id' => $report->id,
                        'title' => $report->title,
                        'description' => $report->description,
                        'category' => $report->category,
                        'location' => $report->location,
                        'address' => $report->address,
                        'image' => $report->image,
                        'status' => $report->status,
                        'user_name' => $report->user->name,
                        'user_email' => $report->user->email,
                        'created_at' => $report->created_at->toISOString(),
                        'updated_at' => $report->updated_at->toISOString(),
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $reports
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data laporan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update report status
     */
    public function updateStatus(Request $request, $id)
    {
        try {
            // Cek jika user adalah admin
            if (!$request->user()->is_admin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access'
                ], 403);
            }

            $validator = Validator::make($request->all(), [
                'status' => 'required|in:menunggu,diproses,selesai,ditolak'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            $report = Report::find($id);

            if (!$report) {
                return response()->json([
                    'success' => false,
                    'message' => 'Laporan tidak ditemukan'
                ], 404);
            }

            $report->update([
                'status' => $request->status
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Status laporan berhasil diubah',
                'data' => $report
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get reports by status (untuk filtering)
     */
    public function getReportsByStatus(Request $request, $status)
    {
        try {
            $validStatuses = ['menunggu', 'diproses', 'selesai', 'ditolak'];
            
            if (!in_array($status, $validStatuses)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Status tidak valid'
                ], 422);
            }

            $reports = Report::where('user_id', $request->user()->id)
                ->where('status', $status)
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($report) {
                    return [
                        'id' => $report->id,
                        'title' => $report->title,
                        'description' => $report->description,
                        'category' => $report->category,
                        'location' => $report->location,
                        'address' => $report->address,
                        'image' => $report->image,
                        'status' => $report->status,
                        'created_at' => $report->created_at->toISOString(),
                        'updated_at' => $report->updated_at->toISOString(),
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $reports
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data laporan: ' . $e->getMessage()
            ], 500);
        }
    }
}