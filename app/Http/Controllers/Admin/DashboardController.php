<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Report;
use App\Models\UserProfile;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_reports' => Report::count(),
            'total_profiles' => UserProfile::count(),
            'recent_reports' => Report::with('user')
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get(),
            'recent_activities' => $this->getRecentActivities()
        ];

        return view('admin.dashboard', compact('stats'));
    }

    private function getRecentActivities()
    {
        $activities = [];
        $twentyFourHoursAgo = Carbon::now()->subDay();

        // 1. Ambil 1 user terbaru
        $latestUser = User::where('created_at', '>=', $twentyFourHoursAgo)
            ->orderBy('created_at', 'desc')
            ->first();

        if ($latestUser) {
            $activities[] = [
                'type' => 'user_registered',
                'title' => 'Pengguna Baru',
                'description' => $latestUser->name . ' bergabung',
                'time' => $latestUser->created_at,
                'icon' => 'user-plus',
                'color' => 'blue'
            ];
        }

        // 2. Ambil 1 report terbaru
        $latestReport = Report::with('user')
            ->where('created_at', '>=', $twentyFourHoursAgo)
            ->orderBy('created_at', 'desc')
            ->first();

        if ($latestReport) {
            $activities[] = [
                'type' => 'report_created',
                'title' => 'Laporan Baru',
                'description' => $latestReport->user->name . ' membuat laporan: ' . Str::limit($latestReport->title, 30),
                'time' => $latestReport->created_at,
                'icon' => 'flag',
                'color' => 'green'
            ];
        }

        // 3. Ambil 1 profile completion terbaru
        $latestProfile = UserProfile::with('user')
            ->where('created_at', '>=', $twentyFourHoursAgo)
            ->orderBy('created_at', 'desc')
            ->first();

        if ($latestProfile) {
            $activities[] = [
                'type' => 'profile_completed',
                'title' => 'Profil Lengkap',
                'description' => $latestProfile->user->name . ' melengkapi profil',
                'time' => $latestProfile->created_at,
                'icon' => 'id-card',
                'color' => 'purple'
            ];
        }

        // 4. Jika masih kurang dari 3, tambahkan dari profile updates
        if (count($activities) < 3) {
            $latestProfileUpdate = UserProfile::with('user')
                ->where('updated_at', '>=', $twentyFourHoursAgo)
                ->whereColumn('updated_at', '>', 'created_at')
                ->orderBy('updated_at', 'desc')
                ->first();

            if ($latestProfileUpdate && count($activities) < 3) {
                // Cek apakah sudah ada profile dari user yang sama
                $existingProfile = collect($activities)->first(function($activity) use ($latestProfileUpdate) {
                    return $activity['type'] === 'profile_completed' && 
                           str_contains($activity['description'], $latestProfileUpdate->user->name);
                });

                if (!$existingProfile) {
                    $activities[] = [
                        'type' => 'profile_updated',
                        'title' => 'Profil Diperbarui',
                        'description' => $latestProfileUpdate->user->name . ' memperbarui profil',
                        'time' => $latestProfileUpdate->updated_at,
                        'icon' => 'sync-alt',
                        'color' => 'orange'
                    ];
                }
            }
        }

        // 5. Jika masih kurang dari 3, tambahkan aktivitas kedua dari masing-masing jenis
        if (count($activities) < 3) {
            // Cari report kedua terbaru
            $secondReport = Report::with('user')
                ->where('created_at', '>=', $twentyFourHoursAgo)
                ->where('id', '!=', $latestReport?->id)
                ->orderBy('created_at', 'desc')
                ->first();

            if ($secondReport && count($activities) < 3) {
                $activities[] = [
                    'type' => 'report_created',
                    'title' => 'Laporan Baru',
                    'description' => $secondReport->user->name . ' membuat laporan: ' . Str::limit($secondReport->title, 30),
                    'time' => $secondReport->created_at,
                    'icon' => 'flag',
                    'color' => 'green'
                ];
            }
        }

        if (count($activities) < 3) {
            // Cari user kedua terbaru
            $secondUser = User::where('created_at', '>=', $twentyFourHoursAgo)
                ->where('id', '!=', $latestUser?->id)
                ->orderBy('created_at', 'desc')
                ->first();

            if ($secondUser && count($activities) < 3) {
                $activities[] = [
                    'type' => 'user_registered',
                    'title' => 'Pengguna Baru',
                    'description' => $secondUser->name . ' bergabung',
                    'time' => $secondUser->created_at,
                    'icon' => 'user-plus',
                    'color' => 'blue'
                ];
            }
        }

        // Urutkan berdasarkan waktu terbaru
        usort($activities, function($a, $b) {
            return $b['time'] <=> $a['time'];
        });

        // Pastikan hanya 3 aktivitas
        return array_slice($activities, 0, 3);
    }
}