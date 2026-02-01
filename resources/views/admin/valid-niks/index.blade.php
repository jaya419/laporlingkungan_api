@extends('admin.layouts.app')

@section('title', 'Kelola Nomor Penduduk ')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl shadow-lg p-6 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-20 h-20 bg-white/10 rounded-full -translate-y-10 translate-x-10"></div>
        <div class="absolute bottom-0 left-0 w-16 h-16 bg-white/5 rounded-full -translate-x-8 translate-y-8"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between">
            <div class="mb-3 md:mb-0">
                <h1 class="text-xl font-bold mb-2">Kelola Nomor Penduduk Warga Kota Palu</h1>
                <p class="text-blue-100/90">Kelola dan pantau semua NIK yang terdaftar dalam sistem</p>
            </div>
            <div class="flex items-center space-x-1.5 bg-white/20 backdrop-blur rounded-lg px-3 py-1.5 border border-white/30">
                <i class="fas fa-id-card text-blue-200 text-xs"></i>
                <span class="text-blue-100 font-medium text-xs">{{ $niks->total() }} NIK Ditemukan</span>
            </div>
        </div>
    </div>

    <!-- Filter & Actions Card -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-blue-500/10 rounded-lg">
                        <i class="fas fa-filter text-blue-500 text-sm"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-semibold text-gray-900">Filter & Pencarian</h3>
                        <p class="text-sm text-gray-600">Filter NIK berdasarkan kriteria tertentu</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-2">
                    <button type="button" 
                            onclick="openUploadModal()"
                            class="px-3 py-1.5 bg-green-500 hover:bg-green-600 text-white rounded-lg text-xs font-medium transition-all duration-200 shadow hover:shadow-md flex items-center space-x-1.5">
                        <i class="fas fa-upload text-xs"></i>
                        <span class="text-xs">Upload CSV</span>
                    </button>
                    
                    <button type="button" 
                            onclick="deleteAllNiks()"
                            class="px-3 py-1.5 bg-red-500 hover:bg-red-600 text-white rounded-lg text-xs font-medium transition-all duration-200 shadow hover:shadow-md flex items-center space-x-1.5">
                        <i class="fas fa-trash-alt text-xs"></i>
                        <span class="text-xs">Hapus Semua</span>
                    </button>
                    
                    <a href="{{ route('admin.valid-niks.create') }}" 
                       class="px-3 py-1.5 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-xs font-medium transition-all duration-200 shadow hover:shadow-md flex items-center space-x-1.5">
                        <i class="fas fa-plus text-xs"></i>
                        <span class="text-xs">Tambah data penduduk</span>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <form method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-search mr-2 text-xs"></i>Cari NIK/Nama
                        </label>
                        <input type="text" name="search" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-sm" 
                               placeholder="Masukkan NIK atau nama lengkap..." 
                               value="{{ request('search') }}">
                    </div>
                    
                    <div class="flex items-end">
                        <button type="submit" class="px-3 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg font-medium transition-all duration-200 shadow hover:shadow-md flex items-center justify-center space-x-1.5 text-sm">
                            <i class="fas fa-search text-xs"></i>
                            <span class="text-xs">Cari</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <div class="flex items-center space-x-3">
                <div class="p-2 bg-blue-500/10 rounded-lg">
                    <i class="fas fa-id-card text-blue-500 text-sm"></i>
                </div>
                <div>
                    <h3 class="text-base font-semibold text-gray-900">Daftar Nomor Penduduk Warga Kota Palu</h3>
                    <p class="text-sm text-gray-600">Semua NIK yang terdaftar dalam sistem</p>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            @if($niks->count() > 0)
                <div class="overflow-x-auto">
                    <div class="inline-block min-w-full align-middle">
                        <div class="overflow-hidden rounded-lg border border-gray-200">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider border-r border-gray-200">
                                            <div class="flex items-center space-x-1.5">
                                                <i class="fas fa-list-ol text-gray-400 text-xs"></i>
                                                <span class="text-xs">No</span>
                                            </div>
                                        </th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider border-r border-gray-200">
                                            <div class="flex items-center space-x-1.5">
                                                <i class="fas fa-fingerprint text-gray-400 text-xs"></i>
                                                <span class="text-xs">NIK</span>
                                            </div>
                                        </th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider border-r border-gray-200">
                                            <div class="flex items-center space-x-1.5">
                                                <i class="fas fa-user text-gray-400 text-xs"></i>
                                                <span class="text-xs">Nama Lengkap</span>
                                            </div>
                                        </th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider border-r border-gray-200">
                                            <div class="flex items-center space-x-1.5">
                                                <i class="fas fa-user-shield text-gray-400 text-xs"></i>
                                                <span class="text-xs">Ditambahkan Oleh</span>
                                            </div>
                                        </th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider border-r border-gray-200">
                                            <div class="flex items-center space-x-1.5">
                                                <i class="fas fa-calendar text-gray-400 text-xs"></i>
                                                <span class="text-xs">Tanggal</span>
                                            </div>
                                        </th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                            <div class="flex items-center space-x-1.5">
                                                <i class="fas fa-cog text-gray-400 text-xs"></i>
                                                <span class="text-xs">Aksi</span>
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($niks as $index => $nik)
                                    <tr class="hover:bg-blue-50/30 transition-colors duration-200 group">
                                        <td class="px-4 py-3 whitespace-nowrap border-r border-gray-100">
                                            <div class="flex items-center">
                                                <div class="w-6 h-6 bg-gradient-to-br from-blue-500 to-indigo-600 rounded flex items-center justify-center shadow group-hover:scale-105 transition-transform duration-200">
                                                    <span class="text-white font-bold text-xs">{{ $niks->firstItem() + $index }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap border-r border-gray-100">
                                            <div class="flex items-center space-x-2">
                                                <div class="p-1.5 bg-purple-100 rounded-lg shadow-sm">
                                                    <i class="fas fa-fingerprint text-purple-600 text-xs"></i>
                                                </div>
                                                <div>
                                                    <div class="text-xs font-medium text-gray-900 font-mono">{{ $nik->nik }}</div>
                                                    <div class="text-xs text-gray-500">{{ strlen($nik->nik) }} digit</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap border-r border-gray-100">
                                            <div class="flex items-center space-x-2">
                                                <div class="p-1.5 bg-blue-100 rounded-lg shadow-sm">
                                                    <i class="fas fa-user text-blue-600 text-xs"></i>
                                                </div>
                                                <div>
                                                    <div class="text-xs font-medium text-gray-900">{{ $nik->full_name }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap border-r border-gray-100">
                                            <div class="flex items-center space-x-2">
                                                <div class="p-1.5 bg-green-100 rounded-lg shadow-sm">
                                                    <i class="fas fa-user-shield text-green-600 text-xs"></i>
                                                </div>
                                                <div>
                                                    <div class="text-xs font-medium text-gray-900">{{ $nik->admin->name ?? 'System' }}</div>
                                                    <div class="text-xs text-gray-500">Admin</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap border-r border-gray-100">
                                            <div class="flex items-center space-x-2">
                                                <div class="p-1.5 bg-yellow-100 rounded-lg shadow-sm">
                                                    <i class="fas fa-calendar text-yellow-600 text-xs"></i>
                                                </div>
                                                <div>
                                                    <div class="text-xs font-medium text-gray-900">{{ $nik->created_at->format('d F Y') }}</div>
                                                    <div class="text-xs text-gray-500">{{ $nik->created_at->format('H:i') }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <div class="flex items-center space-x-1">
                                                <a href="{{ route('admin.valid-niks.edit', $nik->id) }}" 
                                                   class="group flex items-center space-x-1 px-2 py-1 bg-blue-500 hover:bg-blue-600 text-white rounded transition-all duration-200 text-xs font-medium shadow hover:shadow-md">
                                                    <i class="fas fa-edit text-xs"></i>
                                                    <span class="text-xs">Edit</span>
                                                </a>
                                                
                                                <form action="{{ route('admin.valid-niks.destroy', $nik->id) }}" 
                                                      method="POST" class="d-inline"
                                                      onsubmit="return confirmDeleteSingle(event)">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="flex items-center space-x-1 px-2 py-1 bg-red-500 hover:bg-red-600 text-white rounded transition-all duration-200 text-xs font-medium shadow hover:shadow-md">
                                                        <i class="fas fa-trash text-xs"></i>
                                                        <span class="text-xs">Hapus</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Pagination -->
                <div class="mt-6 flex items-center justify-between">
                    <p class="text-xs text-gray-700">
                        Menampilkan 
                        <span class="font-medium text-xs">{{ $niks->firstItem() }}</span> 
                        sampai 
                        <span class="font-medium text-xs">{{ $niks->lastItem() }}</span> 
                        dari 
                        <span class="font-medium text-xs">{{ $niks->total() }}</span> 
                        NIK
                    </p>
                    
                    @if($niks->hasPages())
                    <div class="flex space-x-1.5">
                        @if($niks->onFirstPage())
                        <span class="px-2 py-1.5 bg-gray-100 text-gray-400 rounded text-xs font-medium cursor-not-allowed">
                            <i class="fas fa-chevron-left mr-0.5 text-xs"></i> Sebelumnya
                        </span>
                        @else
                        <a href="{{ $niks->previousPageUrl() }}" class="px-2 py-1.5 bg-blue-500 hover:bg-blue-600 text-white rounded text-xs font-medium transition-colors duration-200">
                            <i class="fas fa-chevron-left mr-0.5 text-xs"></i> Sebelumnya
                        </a>
                        @endif

                        @if($niks->hasMorePages())
                        <a href="{{ $niks->nextPageUrl() }}" class="px-2 py-1.5 bg-blue-500 hover:bg-blue-600 text-white rounded text-xs font-medium transition-colors duration-200">
                            Selanjutnya <i class="fas fa-chevron-right ml-0.5 text-xs"></i>
                        </a>
                        @else
                        <span class="px-2 py-1.5 bg-gray-100 text-gray-400 rounded text-xs font-medium cursor-not-allowed">
                            Selanjutnya <i class="fas fa-chevron-right ml-0.5 text-xs"></i>
                        </span>
                        @endif
                    </div>
                    @endif
                </div>
            @else
                <div class="text-center py-12">
                    <div class="mx-auto w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-id-card text-blue-400 text-lg"></i>
                    </div>
                    <h4 class="text-base font-semibold text-gray-900 mb-2">Tidak Ada Data NIK</h4>
                    <p class="text-gray-500 text-xs max-w-md mx-auto mb-6">Belum ada NIK yang terdaftar dalam sistem. Mulai dengan menambahkan NIK baru.</p>                    
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Upload Modal -->
<div id="uploadModal" class="fixed inset-0 z-50 overflow-y-auto hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <!-- Background overlay -->
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>

        <!-- Modal panel -->
        <div class="inline-block align-bottom bg-white rounded-xl shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-green-500 text-white rounded-t-xl p-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold flex items-center space-x-2">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <span>Upload NIK dari CSV/TXT</span>
                    </h3>
                    <button type="button" onclick="closeUploadModal()" class="text-white hover:text-gray-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            
            <form id="uploadCsvForm" action="{{ route('admin.valid-niks.bulk-upload') }}" 
                  method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-3">
                        <i class="fas fa-file-import mr-2"></i>Pilih File CSV/TXT
                    </label>
                    <div class="flex items-center justify-center w-full">
                        <label id="uploadLabel" for="fileInput" class="flex flex-col w-full h-40 border-4 border-dashed border-gray-300 hover:border-green-500 hover:bg-green-50 transition-all duration-200 rounded-xl cursor-pointer">
                            <div id="uploadContent" class="flex flex-col items-center justify-center pt-10">
                                <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-3"></i>
                                <p class="text-sm text-gray-600 font-medium">Klik atau drag file CSV/TXT ke sini</p>
                            </div>
                            <input type="file" 
                                   name="file" 
                                   id="fileInput"
                                   class="opacity-0 absolute" 
                                   accept=".csv,.txt" 
                                   required>
                        </label>
                    </div>
                </div>                             
                
                <!-- Error messages -->
                @if(session('upload_errors'))
                <div class="mb-4 bg-red-50 rounded-lg p-3 border border-red-200">
                    <h6 class="font-semibold text-red-800 mb-2 flex items-center text-sm">
                        <i class="fas fa-exclamation-triangle mr-2"></i>Terjadi Kesalahan
                    </h6>
                    <ul class="text-xs text-red-700 space-y-1 list-disc pl-4">
                        @foreach(session('upload_errors') as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                
                @if(session('success') && request()->is('admin/valid-niks*'))
                <div class="mb-4 bg-green-50 rounded-lg p-3 border border-green-200">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        <span class="text-green-700 font-medium text-sm">{{ session('success') }}</span>
                    </div>
                </div>
                @endif
                
                <!-- Progress bar (hidden by default) -->
                <div id="uploadProgress" class="mb-4 hidden">
                    <div class="flex justify-between text-xs text-gray-600 mb-1">
                        <span>Mengupload...</span>
                        <span id="progressPercent">0%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div id="progressBar" class="bg-green-500 h-2 rounded-full" style="width: 0%"></div>
                    </div>
                </div>
                
                <!-- Modal buttons -->
                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                    <button type="button" 
                            onclick="closeUploadModal()"
                            class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-all duration-200 font-medium text-sm">
                        <i class="fas fa-times mr-2"></i>Batal
                    </button>
                    <button type="submit" 
                            id="submitUploadBtn"
                            class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg transition-all duration-200 font-medium shadow hover:shadow-md text-sm">
                        <i class="fas fa-upload mr-2"></i>Upload Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteConfirmationModal" class="fixed inset-0 z-50 overflow-y-auto hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <!-- Background overlay -->
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>

        <!-- Modal panel -->
        <div class="inline-block align-bottom bg-white rounded-xl shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full">
            <div class="bg-red-500 text-white rounded-t-xl p-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold flex items-center space-x-2">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span>Konfirmasi Hapus Semua Data</span>
                    </h3>
                    <button type="button" onclick="closeDeleteConfirmationModal()" class="text-white hover:text-gray-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            
            <div class="p-6">
                <div class="text-center mb-6">
                    <div class="mx-auto w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-trash-alt text-red-500 text-2xl"></i>
                    </div>
                    <h4 class="text-lg font-semibold text-gray-900 mb-2">Hapus Semua Data?</h4>
                    <p class="text-sm text-gray-600 mb-4">
                        Anda akan menghapus <span class="font-bold text-red-600">{{ $niks->total() }} data</span> secara permanen. Tindakan ini tidak dapat dibatalkan!
                    </p>
                </div>
                
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-keyboard mr-2"></i>Ketik "Hapus Semua" untuk konfirmasi
                    </label>
                    <input type="text" 
                           id="confirmationInput"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-200 text-sm" 
                           placeholder="Ketik HAPUS SEMUA di sini..."
                           onkeyup="checkConfirmationInput()">                    
                </div>
                
                <!-- Modal buttons -->
                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                    <button type="button" 
                            onclick="closeDeleteConfirmationModal()"
                            class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-all duration-200 font-medium text-sm">
                        <i class="fas fa-times mr-2"></i>Batal
                    </button>
                    <button type="button" 
                            id="confirmDeleteButton"
                            onclick="processDeleteAll()"
                            disabled
                            class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg transition-all duration-200 font-medium shadow hover:shadow-md text-sm disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="fas fa-trash-alt mr-2"></i>Ya, Hapus Semua
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include SweetAlert2 for better alerts -->
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    /* Custom animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-fade-in-up {
        animation: fadeInUp 0.5s ease-out;
    }
    
    /* Modal animations */
    @keyframes modalFadeIn {
        from {
            opacity: 0;
            transform: translateY(-20px) scale(0.95);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
    
    .modal-enter {
        animation: modalFadeIn 0.3s ease-out;
    }
    
    /* Custom scrollbar untuk tabel */
    .overflow-x-auto::-webkit-scrollbar {
        height: 6px;
    }
    
    .overflow-x-auto::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 3px;
    }
    
    .overflow-x-auto::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 3px;
    }
    
    .overflow-x-auto::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
    
    /* Custom styles for delete modal */
    #confirmDeleteButton:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none !important;
    }
    
    #confirmDeleteButton:disabled:hover {
        background-color: #ef4444 !important;
        box-shadow: none !important;
    }
    
    /* Animation for delete modal */
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
        20%, 40%, 60%, 80% { transform: translateX(5px); }
    }
    
    .shake {
        animation: shake 0.5s cubic-bezier(.36,.07,.19,.97) both;
    }
    
    /* File upload preview */
    #uploadLabel.dragover {
        border-color: #10b981 !important;
        background-color: #ecfdf5 !important;
        transform: scale(1.02);
        transition: all 0.3s ease;
    }
    
    /* Upload Modal Specific Styles */
    #uploadLabel {
        transition: all 0.3s ease;
    }
    
    #uploadLabel:hover {
        border-color: #10b981;
        background-color: #ecfdf5;
    }
    
    #uploadLabel.dragover {
        border-color: #059669 !important;
        background-color: #d1fae5 !important;
        transform: scale(1.02);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }
    
    /* File preview animation */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    #uploadContent {
        animation: fadeIn 0.3s ease-out;
    }
    
    /* Progress bar animation */
    #progressBar {
        transition: width 0.3s ease;
    }
    
    /* Modal backdrop blur effect */
    #uploadModal .fixed.inset-0,
    #deleteConfirmationModal .fixed.inset-0 {
        backdrop-filter: blur(2px);
    }
    
    /* Button loading state */
    #submitUploadBtn:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }
    
    #submitUploadBtn:disabled:hover {
        transform: none !important;
        box-shadow: none !important;
    }
    
    /* Custom SweetAlert2 styles */
    .swal2-popup {
        font-size: 0.875rem !important;
        border-radius: 0.75rem !important;
        padding: 1.5rem !important;
        width: auto !important;
        max-width: 400px !important;
    }
    
    .swal2-title {
        font-size: 1.125rem !important;
        font-weight: 600 !important;
        margin-bottom: 0.75rem !important;
    }
    
    .swal2-html-container {
        font-size: 0.875rem !important;
        margin-top: 0 !important;
        margin-bottom: 1rem !important;
    }
    
    .swal2-actions {
        margin-top: 1rem !important;
    }
    
    .swal2-confirm,
    .swal2-cancel {
        font-size: 0.875rem !important;
        padding: 0.5rem 1rem !important;
        border-radius: 0.5rem !important;
    }
    
    .swal2-icon {
        width: 3rem !important;
        height: 3rem !important;
        margin: 0.5rem auto 1rem !important;
    }
    
    .swal2-icon .swal2-icon-content {
        font-size: 1.5rem !important;
    }
    
    .swal2-show {
        animation: swal2-show 0.3s !important;
    }
</style>

<script>
    // Upload Modal Functions
    function openUploadModal() {
        console.log('Opening upload modal...');
        const modal = document.getElementById('uploadModal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('modal-enter');
            document.body.classList.add('overflow-hidden');
            
            // Reset form
            const form = modal.querySelector('form');
            if (form) {
                form.reset();
            }
            
            // Reset preview
            const uploadContent = document.getElementById('uploadContent');
            if (uploadContent) {
                uploadContent.innerHTML = `
                    <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-3"></i>
                    <p class="text-sm text-gray-600 font-medium">Klik atau drag file CSV/TXT ke sini</p>
                `;
            }
            
            // Reset label styling
            const uploadLabel = document.getElementById('uploadLabel');
            if (uploadLabel) {
                uploadLabel.classList.remove('border-red-500', 'bg-red-50', 'border-green-500', 'bg-green-50');
                uploadLabel.classList.add('border-gray-300', 'hover:border-green-500', 'hover:bg-green-50');
            }
            
            // Hide progress bar
            const progressContainer = document.getElementById('uploadProgress');
            if (progressContainer) {
                progressContainer.classList.add('hidden');
            }
            
            // Enable submit button
            const submitBtn = document.getElementById('submitUploadBtn');
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-upload mr-2"></i>Upload Data';
            }
        } else {
            console.error('Modal not found!');
        }
    }
    
    function closeUploadModal() {
        const modal = document.getElementById('uploadModal');
        if (modal) {
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    }
    
    function closeDeleteConfirmationModal() {
        const modal = document.getElementById('deleteConfirmationModal');
        if (modal) {
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    }
    
    // File preview function
    function previewFile(input) {
        const uploadLabel = document.getElementById('uploadLabel');
        const uploadContent = document.getElementById('uploadContent');
        
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const fileName = file.name;
            const fileSize = (file.size / 1024).toFixed(2); // Size in KB
            const fileType = file.type;
            
            // Validasi ukuran file (max 2MB)
            if (file.size > 2 * 1024 * 1024) {
                // Reset input
                input.value = '';
                
                // Tampilkan pesan error
                uploadContent.innerHTML = `
                    <i class="fas fa-exclamation-triangle text-4xl text-red-400 mb-3"></i>
                    <p class="text-sm text-red-600 font-medium">File terlalu besar!</p>
                    <p class="text-xs text-red-500 mt-1">Maksimal 2MB. Ukuran file: ${fileSize} KB</p>
                `;
                
                // Highlight dengan warna merah
                uploadLabel.classList.add('border-red-500', 'bg-red-50');
                uploadLabel.classList.remove('border-gray-300', 'hover:border-green-500', 'hover:bg-green-50', 'border-green-500', 'bg-green-50');
                
                return;
            }
            
            // Validasi tipe file
            const validTypes = ['text/csv', 'text/plain', 'application/vnd.ms-excel'];
            const validExtensions = ['.csv', '.txt'];
            const hasValidExtension = validExtensions.some(ext => fileName.toLowerCase().endsWith(ext));
            
            if (!validTypes.includes(fileType) && !hasValidExtension) {
                // Reset input
                input.value = '';
                
                // Tampilkan pesan error
                uploadContent.innerHTML = `
                    <i class="fas fa-exclamation-triangle text-4xl text-red-400 mb-3"></i>
                    <p class="text-sm text-red-600 font-medium">Format file tidak didukung!</p>
                    <p class="text-xs text-red-500 mt-1">Hanya file CSV atau TXT yang diperbolehkan</p>
                `;
                
                // Highlight dengan warna merah
                uploadLabel.classList.add('border-red-500', 'bg-red-50');
                uploadLabel.classList.remove('border-gray-300', 'hover:border-green-500', 'hover:bg-green-50', 'border-green-500', 'bg-green-50');
                
                return;
            }
            
            // Tampilkan preview file
            uploadContent.innerHTML = `
                <i class="fas fa-file-csv text-4xl text-green-400 mb-3"></i>
                <p class="text-sm text-gray-700 font-medium">${fileName}</p>
                <p class="text-xs text-gray-500 mt-1">${fileSize} KB</p>
                <p class="text-xs text-green-600 mt-1"><i class="fas fa-check-circle mr-1"></i> File siap diupload</p>
            `;
            
            // Highlight dengan warna hijau
            uploadLabel.classList.add('border-green-500', 'bg-green-50');
            uploadLabel.classList.remove('border-gray-300', 'hover:border-green-500', 'hover:bg-green-50', 'border-red-500', 'bg-red-50');
        }
    }
    
    // Delete All Functions
    function deleteAllNiks() {
        const modal = document.getElementById('deleteConfirmationModal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('modal-enter');
            document.body.classList.add('overflow-hidden');
            
            // Reset input
            const input = document.getElementById('confirmationInput');
            const button = document.getElementById('confirmDeleteButton');
            if (input) input.value = '';
            if (button) {
                button.disabled = true;
            }
        }
    }
    
    function checkConfirmationInput() {
        const input = document.getElementById('confirmationInput');
        const button = document.getElementById('confirmDeleteButton');
        
        if (input && button) {
            const confirmationText = input.value.trim().toUpperCase();
            if (confirmationText === 'HAPUS SEMUA') {
                button.disabled = false;
                button.classList.remove('opacity-50', 'cursor-not-allowed');
            } else {
                button.disabled = true;
                button.classList.add('opacity-50', 'cursor-not-allowed');
            }
        }
    }
    
    // Single delete confirmation
    function confirmDeleteSingle(event) {
        event.preventDefault();
        const form = event.target.closest('form');
        
        Swal.fire({
            title: 'Hapus NIK?',
            text: "Data NIK ini akan dihapus secara permanen",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
                popup: 'swal2-popup',
                title: 'swal2-title',
                htmlContainer: 'swal2-html-container',
                confirmButton: 'swal2-confirm',
                cancelButton: 'swal2-cancel'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }
    
// Process delete all
async function processDeleteAll() {
    const input = document.getElementById('confirmationInput');
    
    if (!input || input.value.trim().toUpperCase() !== 'HAPUS SEMUA') {
        Swal.fire({
            icon: 'error',
            title: 'Kesalahan',
            text: 'Silakan ketik "HAPUS SEMUA" untuk konfirmasi!',
            customClass: {
                popup: 'swal2-popup',
                title: 'swal2-title',
                htmlContainer: 'swal2-html-container',
                confirmButton: 'swal2-confirm'
            }
        });
        return;
    }
    
    // Konfirmasi ulang dengan SweetAlert yang lebih kecil
    const confirmResult = await Swal.fire({
        title: 'Yakin ingin menghapus semua data?',
        html: `Akan menghapus <strong>{{ $niks->total() }} data NIK</strong> secara permanen!<br><br>
               <small class="text-red-600">Semua akun yang menggunakan NIK ini juga akan dihapus!</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus Semua!',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        customClass: {
            popup: 'swal2-popup',
            title: 'swal2-title',
            htmlContainer: 'swal2-html-container',
            confirmButton: 'swal2-confirm',
            cancelButton: 'swal2-cancel'
        }
    });
    
    if (!confirmResult.isConfirmed) {
        return;
    }
    
    // Show loading dengan ukuran lebih kecil
    Swal.fire({
        title: 'Menghapus...',
        text: 'Sedang menghapus semua data NIK dan akun terkait',
        allowOutsideClick: false,
        showConfirmButton: false,
        customClass: {
            popup: 'swal2-popup',
            title: 'swal2-title',
            htmlContainer: 'swal2-html-container'
        },
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    try {
        // Get CSRF token
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        // PERBAIKAN: Gunakan FormData untuk mengirim data
        const formData = new FormData();
        formData.append('confirmation', 'HAPUS SEMUA');
        formData.append('_token', csrfToken);
        formData.append('delete_related_accounts', 'true'); // Flag untuk hapus akun terkait
        
        // Send POST request dengan FormData
        const response = await fetch("{{ route('admin.valid-niks.delete-all') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData // PERBAIKAN: Gunakan FormData, bukan JSON
        });
        
        const data = await response.json();
        
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                html: data.message + `<br><br><small>${data.related_accounts || ''}</small>`,
                timer: 3000,
                showConfirmButton: false,
                customClass: {
                    popup: 'swal2-popup',
                    title: 'swal2-title',
                    htmlContainer: 'swal2-html-container'
                }
            }).then(() => {
                window.location.reload();
            });
        } else {
            if (data.message.includes('tidak ada data') || data.count === 0) {
                Swal.fire({
                    icon: 'info',
                    title: 'Informasi',
                    text: data.message,
                    confirmButtonText: 'OK',
                    customClass: {
                        popup: 'swal2-popup',
                        title: 'swal2-title',
                        htmlContainer: 'swal2-html-container',
                        confirmButton: 'swal2-confirm'
                    }
                }).then(() => {
                    window.location.reload();
                });
            } else {
                throw new Error(data.message);
            }
        }
        
    } catch (error) {
        console.error('Delete All Error:', error);
        
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            html: error.message || 'Terjadi kesalahan saat menghapus data',
            confirmButtonText: 'OK',
            customClass: {
                popup: 'swal2-popup',
                title: 'swal2-title',
                htmlContainer: 'swal2-html-container',
                confirmButton: 'swal2-confirm'
            }
        });
    } finally {
        closeDeleteConfirmationModal();
    }
}
    
    // Initialize when DOM is loaded
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM loaded, initializing upload modal...');
        
        const uploadLabel = document.getElementById('uploadLabel');
        const fileInput = document.getElementById('fileInput');
        
        // Setup file input change event
        if (fileInput) {
            fileInput.addEventListener('change', function(e) {
                previewFile(this);
            });
        }
        
        // Drag and drop functionality
        if (uploadLabel && fileInput) {
            // Prevent default drag behaviors
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                uploadLabel.addEventListener(eventName, preventDefaults, false);
                document.body.addEventListener(eventName, preventDefaults, false);
            });
            
            // Highlight drop area when item is dragged over it
            ['dragenter', 'dragover'].forEach(eventName => {
                uploadLabel.addEventListener(eventName, highlight, false);
            });
            
            ['dragleave', 'drop'].forEach(eventName => {
                uploadLabel.addEventListener(eventName, unhighlight, false);
            });
            
            // Handle dropped files
            uploadLabel.addEventListener('drop', handleDrop, false);
        }
        
        // Close modal when clicking outside
        const uploadModal = document.getElementById('uploadModal');
        if (uploadModal) {
            uploadModal.addEventListener('click', function(e) {
                if (e.target === uploadModal) {
                    closeUploadModal();
                }
            });
        }
        
        const deleteModal = document.getElementById('deleteConfirmationModal');
        if (deleteModal) {
            deleteModal.addEventListener('click', function(e) {
                if (e.target === deleteModal) {
                    closeDeleteConfirmationModal();
                }
            });
        }
        
        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeUploadModal();
                closeDeleteConfirmationModal();
            }
        });
        
        // Handle form submission untuk prevent double click
        const uploadForm = document.getElementById('uploadCsvForm');
        if (uploadForm) {
            uploadForm.addEventListener('submit', function(e) {
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Mengupload...';
                }
            });
        }
    });
    
    // Drag and drop helper functions
    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }
    
    function highlight() {
        const uploadLabel = document.getElementById('uploadLabel');
        if (uploadLabel) {
            uploadLabel.classList.add('dragover');
        }
    }
    
    function unhighlight() {
        const uploadLabel = document.getElementById('uploadLabel');
        if (uploadLabel) {
            uploadLabel.classList.remove('dragover');
        }
    }
    
    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        
        if (files.length > 0) {
            const fileInput = document.getElementById('fileInput');
            if (fileInput) {
                fileInput.files = files;
                previewFile(fileInput);
            }
        }
    }
</script>
@endsection