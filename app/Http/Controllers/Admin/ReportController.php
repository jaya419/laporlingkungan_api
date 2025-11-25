<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::with(['user', 'userProfile'])
            ->orderBy('created_at', 'desc')
            ->get();
        return view('admin.reports.index', compact('reports'));
    }

    public function show($id)
    {
        $report = Report::with(['user', 'userProfile'])->findOrFail($id);
        return view('admin.reports.show', compact('report'));
    }

    // METHOD UPDATE STATUS - DIPERBARUI DENGAN STATUS YANG LENGKAP
    public function updateStatus(Request $request, $id)
    {
        $report = Report::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai,ditolak'
        ]);

        $report->update([
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Status laporan berhasil diubah!');
    }

    public function destroy($id)
    {
        try {
            $report = Report::findOrFail($id);
            
            // Delete image if exists
            if ($report->image) {
                \Storage::disk('public')->delete($report->image);
            }

            $report->delete();

            return redirect()->route('admin.reports.index')->with('success', 'Laporan berhasil dihapus!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus laporan: ' . $e->getMessage());
        }
    }

    // METHOD TAMBAHAN UNTUK API (jika diperlukan)
    public function apiUpdateStatus(Request $request, $id)
    {
        try {
            $report = Report::findOrFail($id);
            
            $request->validate([
                'status' => 'required|in:menunggu,diproses,selesai,ditolak'
            ]);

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
}