<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ValidNik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ValidNikController extends Controller
{
    public function index(Request $request)
    {
        $query = ValidNik::with('admin')->latest();
        
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nik', 'like', "%{$search}%")
                  ->orWhere('full_name', 'like', "%{$search}%");
            });
        }
        
        $niks = $query->paginate(20);
        
        return view('admin.valid-niks.index', compact('niks'));
    }

    public function create()
    {
        return view('admin.valid-niks.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nik' => [
                'required',
                'string',
                'min:10',
                'max:16',
                Rule::unique('valid_niks'),
                'regex:/^[0-9]+$/'
            ],
            'full_name' => 'required|string|max:100'
        ], [
            'nik.required' => 'NIK harus diisi',
            'nik.min' => 'NIK minimal 10 digit',
            'nik.max' => 'NIK maksimal 16 digit',
            'nik.regex' => 'NIK harus berupa angka',
            'full_name.required' => 'Nama lengkap harus diisi'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        ValidNik::create([
            'nik' => $request->nik,
            'full_name' => $request->full_name,
            'added_by' => auth()->guard('admin')->id()
        ]);

        return redirect()->route('admin.valid-niks.index')
            ->with('success', 'NIK berhasil ditambahkan');
    }

    public function edit($id)
    {
        try {
            $nik = ValidNik::findOrFail($id);
            return view('admin.valid-niks.edit', compact('nik'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('admin.valid-niks.index')
                ->with('error', 'Data NIK tidak ditemukan');
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $nik = ValidNik::findOrFail($id);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('admin.valid-niks.index')
                ->with('error', 'Data NIK tidak ditemukan');
        }

        $validator = Validator::make($request->all(), [
            'nik' => [
                'required',
                'string',
                'min:10',
                'max:16',
                Rule::unique('valid_niks')->ignore($nik->id),
                'regex:/^[0-9]+$/'
            ],
            'full_name' => 'required|string|max:100'
        ], [
            'nik.required' => 'NIK harus diisi',
            'nik.min' => 'NIK minimal 10 digit',
            'nik.max' => 'NIK maksimal 16 digit',
            'nik.regex' => 'NIK harus berupa angka',
            'full_name.required' => 'Nama lengkap harus diisi'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $nik->update([
            'nik' => $request->nik,
            'full_name' => $request->full_name
        ]);

        return redirect()->route('admin.valid-niks.index')
            ->with('success', 'NIK berhasil diperbarui');
    }

    public function destroy($id)
    {
        try {
            $nik = ValidNik::findOrFail($id);
            $nik->delete();

            return redirect()->route('admin.valid-niks.index')
                ->with('success', 'NIK berhasil dihapus');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('admin.valid-niks.index')
                ->with('error', 'Data NIK tidak ditemukan');
        }
    }

    public function bulkUpload(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:csv,txt'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->with('error', 'File harus berupa CSV atau TXT');
        }

        try {
            $file = $request->file('file');
            $path = $file->getRealPath();
            $data = array_map('str_getcsv', file($path));
            
            $successCount = 0;
            $errorCount = 0;
            $errors = [];

            foreach ($data as $index => $row) {
                if ($index === 0 && (strtoupper($row[0]) === 'NIK' || strtoupper($row[0]) === 'NIK')) {
                    continue;
                }

                if (count($row) < 2) {
                    $errorCount++;
                    $errors[] = "Baris {$index}: Format tidak valid";
                    continue;
                }

                $nik = trim($row[0]);
                $fullName = trim($row[1]);

                if (strlen($nik) < 10 || strlen($nik) > 16 || !is_numeric($nik)) {
                    $errorCount++;
                    $errors[] = "Baris {$index}: NIK harus 10-16 digit angka";
                    continue;
                }

                if (ValidNik::where('nik', $nik)->exists()) {
                    $errorCount++;
                    $errors[] = "Baris {$index}: NIK {$nik} sudah terdaftar";
                    continue;
                }

                try {
                    ValidNik::create([
                        'nik' => $nik,
                        'full_name' => $fullName,
                        'added_by' => auth()->guard('admin')->id()
                    ]);
                    $successCount++;
                } catch (\Exception $e) {
                    $errorCount++;
                    $errors[] = "Baris {$index}: " . $e->getMessage();
                }
            }

            $message = "Upload selesai: {$successCount} berhasil, {$errorCount} gagal";
            
            if ($errorCount > 0) {
                return redirect()->back()
                    ->with('warning', $message)
                    ->with('upload_errors', $errors);
            }

            return redirect()->back()
                ->with('success', $message);

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }


    public function deleteAll(Request $request)
    {
        \Log::info('Delete All Request Received:', [
            'method' => $request->method(),
            'ajax' => $request->ajax(),
            'has_confirmation' => $request->has('confirmation'),
            'admin_id' => auth()->guard('admin')->check() ? auth()->guard('admin')->id() : null
        ]);
        
        if (!auth()->guard('admin')->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi telah berakhir. Silakan login kembali.',
                'redirect' => route('admin.login')
            ], 401);
        }
        
        if (!\Schema::hasTable('valid_niks')) {
            return response()->json([
                'success' => false,
                'message' => 'Tabel valid_niks tidak ditemukan di database.'
            ], 500);
        }
        
        $validator = Validator::make($request->all(), [
            'confirmation' => 'required|in:HAPUS SEMUA'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Konfirmasi tidak valid. Silakan ketik "HAPUS SEMUA".'
            ], 422);
        }
        
        try {
            $count = ValidNik::count();
            
            if ($count === 0) {
                return response()->json([
                    'success' => true,
                    'message' => 'Tidak ada data NIK untuk dihapus.',
                    'count' => 0
                ], 200);
            }
            
            ValidNik::truncate();        
            \Log::info('Semua data NIK berhasil dihapus:', [
                'deleted_count' => $count,
                'admin_id' => auth()->guard('admin')->id(),
                'admin_name' => auth()->guard('admin')->user()->name,
                'timestamp' => now()
            ]);
            
            return response()->json([
                'success' => true,
                'message' => "Semua data NIK ({$count} data) berhasil dihapus.",
                'count' => $count
            ], 200);
            
        } catch (\Exception $e) {
            \Log::error('Gagal menghapus semua data NIK:', [
                'error' => $e->getMessage(),
                'admin_id' => auth()->guard('admin')->id(),
                'timestamp' => now()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus semua data: ' . $e->getMessage()
            ], 500);
        }
    }

    private function handleDeleteAllResponse(Request $request, bool $success, string $message, int $count = 0)
    {
        $data = [
            'success' => $success,
            'message' => $message,
            'count' => $count,
            'timestamp' => now()->toDateTimeString()
        ];

        if ($request->ajax() || $request->wantsJson()) {
            $status = $success ? 200 : 422;
            return response()->json($data, $status)->header('Content-Type', 'application/json');
        }
        
        if ($success) {
            return redirect()->route('admin.valid-niks.index')
                ->with($count > 0 ? 'success' : 'info', $message);
        } else {
            return redirect()->route('admin.valid-niks.index')
                ->with('error', $message);
        }
    }
}