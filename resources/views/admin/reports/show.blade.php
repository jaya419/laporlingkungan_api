@extends('admin.layouts.app')

@section('title', 'Detail Laporan')

@section('content')
<div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden max-w-7xl mx-auto">
    <!-- Header -->
    <div class="px-6 py-4 bg-gradient-to-r from-blue-500 to-indigo-600 text-white">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="bg-white/20 p-2 rounded-xl backdrop-blur-sm">
                    <i class="fas fa-file-alt text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold">Detail Laporan</h3>
                    <p class="text-blue-100 text-xs opacity-90">Informasi lengkap laporan dari pengguna</p>
                </div>
            </div>
            <div class="flex items-center space-x-2">
                <!-- Status Badge -->
                <div class="bg-white/20 px-3 py-1 rounded-full border border-white/30 backdrop-blur-sm text-sm">
                    <span class="flex items-center space-x-1">
                        <i class="fas fa-{{ $report->status == 'selesai' ? 'check-circle' : 'clock' }} text-{{ $report->status == 'selesai' ? 'green' : 'yellow' }}-300"></i>
                        <span>{{ $report->status == 'selesai' ? 'Selesai' : 'Menunggu' }}</span>
                    </span>
                </div>
                <div class="bg-white/20 px-3 py-1 rounded-full border border-white/30 backdrop-blur-sm text-sm">
                    <i class="fas fa-calendar-alt mr-1"></i>
                    <span>{{ $report->created_at->format('d M Y') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="p-6">
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <!-- Informasi Laporan -->
            <div class="xl:col-span-2 bg-gradient-to-br from-gray-50 to-blue-50 rounded-xl p-4 border border-gray-200 shadow-sm">
                <div class="flex items-center space-x-2 mb-4">
                    <div class="bg-blue-500 p-1.5 rounded-lg text-white">
                        <i class="fas fa-info-circle text-sm"></i>
                    </div>
                    <h4 class="text-base font-bold text-gray-800">Informasi Laporan</h4>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-white p-3 rounded-lg border border-gray-200 shadow-sm">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">
                            <i class="fas fa-heading mr-1 text-blue-500 text-xs"></i>
                            Judul Laporan
                        </label>
                        <p class="text-gray-900 text-sm font-medium">{{ $report->title }}</p>
                    </div>

                    <div class="bg-white p-3 rounded-lg border border-gray-200 shadow-sm">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">
                            <i class="fas fa-tag mr-1 text-blue-500 text-xs"></i>
                            Kategori
                        </label>
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                            @if($report->category == 'Infrastruktur') bg-blue-100 text-blue-800
                            @elseif($report->category == 'Lingkungan') bg-green-100 text-green-800
                            @elseif($report->category == 'Keamanan') bg-red-100 text-red-800
                            @elseif($report->category == 'Kesehatan') bg-purple-100 text-purple-800
                            @else bg-gray-100 text-gray-800
                            @endif">
                            <i class="fas 
                                @if($report->category == 'Infrastruktur') fa-road 
                                @elseif($report->category == 'Lingkungan') fa-leaf 
                                @elseif($report->category == 'Keamanan') fa-shield-alt 
                                @elseif($report->category == 'Kesehatan') fa-heart 
                                @else fa-tag @endif mr-1 text-xs">
                            </i>
                            {{ $report->category }}
                        </span>
                    </div>

                    <div class="bg-white p-3 rounded-lg border border-gray-200 shadow-sm md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">
                            <i class="fas fa-align-left mr-1 text-blue-500 text-xs"></i>
                            Deskripsi
                        </label>
                        <p class="text-gray-900 text-sm leading-relaxed">{{ $report->description }}</p>
                    </div>

                    <div class="bg-white p-3 rounded-lg border border-gray-200 shadow-sm">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">
                            <i class="fas fa-map-marker-alt mr-1 text-blue-500 text-xs"></i>
                            Lokasi
                        </label>
                        <p class="text-gray-900 text-sm">{{ $report->location }}</p>
                    </div>

                    <div class="bg-white p-3 rounded-lg border border-gray-200 shadow-sm">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">
                            <i class="fas fa-home mr-1 text-blue-500 text-xs"></i>
                            Alamat Lengkap
                        </label>
                        <p class="text-gray-900 text-sm">{{ $report->address ?? 'Tidak tersedia' }}</p>
                    </div>

                    <div class="bg-white p-3 rounded-lg border border-gray-200 shadow-sm md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">
                            <i class="fas fa-clock mr-1 text-blue-500 text-xs"></i>
                            Waktu Dilaporkan
                        </label>
                        <p class="text-gray-900 text-sm">{{ $report->created_at->format('d F Y - H:i') }} WITA</p>
                    </div>
                </div>
            </div>

            <!-- Informasi Pengguna & Foto -->
            <div class="space-y-6">
                <!-- Informasi Pelapor -->
                <div class="bg-gradient-to-br from-gray-50 to-purple-50 rounded-xl p-4 border border-gray-200 shadow-sm">
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="bg-purple-500 p-1.5 rounded-lg text-white">
                            <i class="fas fa-user text-sm"></i>
                        </div>
                        <h4 class="text-base font-bold text-gray-800">Informasi Pelapor</h4>
                    </div>
                    
                    <div class="space-y-3">
                        @if($report->userProfile)
                        <div class="bg-white p-3 rounded-lg border border-gray-200 shadow-sm">
                            <label class="block text-xs font-semibold text-gray-700 mb-1">
                                <i class="fas fa-user-circle mr-1 text-purple-500 text-xs"></i>
                                Nama Lengkap
                            </label>
                            <p class="text-gray-900 text-sm font-medium">{{ $report->userProfile->full_name }}</p>
                        </div>
                        @endif

                        <div class="bg-white p-3 rounded-lg border border-gray-200 shadow-sm">
                            <label class="block text-xs font-semibold text-gray-700 mb-1">
                                <i class="fas fa-envelope mr-1 text-purple-500 text-xs"></i>
                                Email
                            </label>
                            <p class="text-gray-900 text-sm">{{ $report->user->email }}</p>
                        </div>
                    </div>
                </div>

                <!-- Status & Aksi -->
                <div class="bg-gradient-to-br from-gray-50 to-green-50 rounded-xl p-4 border border-gray-200 shadow-sm">
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="bg-green-500 p-1.5 rounded-lg text-white">
                            <i class="fas fa-cogs text-sm"></i>
                        </div>
                        <h4 class="text-base font-bold text-gray-800">Status & Aksi</h4>
                    </div>
                    
                    <div class="space-y-3">
                        <!-- Status Saat Ini -->
                        <div class="bg-white p-3 rounded-lg border border-gray-200 shadow-sm">
                            <label class="block text-xs font-semibold text-gray-700 mb-2">
                                <i class="fas fa-info-circle mr-1 text-green-500 text-xs"></i>
                                Status Saat Ini
                            </label>
                            <div class="flex items-center justify-between">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold
                                    @if($report->status == 'selesai') bg-green-100 text-green-800
                                    @else bg-yellow-100 text-yellow-800 @endif">
                                    <i class="fas fa-{{ $report->status == 'selesai' ? 'check-circle' : 'clock' }} mr-1 text-xs"></i>
                                    {{ $report->status == 'selesai' ? 'Selesai' : 'Menunggu' }}
                                </span>
                                <span class="text-xs text-gray-500">
                                    @if($report->status == 'selesai')
                                        Laporan telah diselesaikan
                                    @else
                                        Menunggu penanganan
                                    @endif
                                </span>
                            </div>
                        </div>

                        <!-- Tombol Ubah Status -->
                        <button onclick="openStatusModal()" 
                                class="w-full bg-gradient-to-r from-blue-500 to-blue-600 text-white py-2 px-3 rounded-lg font-semibold hover:from-blue-600 hover:to-blue-700 transition-all duration-200 shadow-sm hover:shadow-md flex items-center justify-center space-x-2 text-sm">
                            <i class="fas fa-edit text-xs"></i>
                            <span>Ubah Status Laporan</span>
                        </button>
                    </div>
                </div>

                <!-- Foto Laporan -->
                @if($report->image)
                <div class="bg-gradient-to-br from-gray-50 to-orange-50 rounded-xl p-4 border border-gray-200 shadow-sm">
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="bg-orange-500 p-1.5 rounded-lg text-white">
                            <i class="fas fa-camera text-sm"></i>
                        </div>
                        <h4 class="text-base font-bold text-gray-800">Foto Laporan</h4>
                    </div>
                    
                    <div class="space-y-3">
                        <div class="bg-white p-3 rounded-lg border border-gray-200 shadow-sm">
                            <!-- Thumbnail Foto -->
                            <div class="mb-3">
                                <img src="{{ asset('storage/' . $report->image) }}" 
                                     alt="Foto Laporan" 
                                     class="w-full h-48 object-contain rounded-lg shadow-md cursor-pointer transition-transform duration-200 hover:scale-105"
                                     id="reportImage"
                                     onclick="openImageModal('{{ asset('storage/' . $report->image) }}')">
                            </div>
                            
                            <!-- Tombol Lihat Foto Lengkap -->
                            <button onclick="openImageModal('{{ asset('storage/' . $report->image) }}')"
                                    class="w-full bg-gradient-to-r from-orange-500 to-orange-600 text-white py-2 px-3 rounded-lg font-semibold hover:from-orange-600 hover:to-orange-700 transition-all duration-200 shadow-sm hover:shadow-md flex items-center justify-center space-x-1 text-sm">
                                <i class="fas fa-expand mr-1 text-xs"></i>
                                <span>Lihat Foto Lengkap</span>
                            </button>
                        </div>
                    </div>
                </div>
                @else
                <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl p-4 border border-gray-200 shadow-sm">
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="bg-gray-500 p-1.5 rounded-lg text-white">
                            <i class="fas fa-camera text-sm"></i>
                        </div>
                        <h4 class="text-base font-bold text-gray-800">Foto Laporan</h4>
                    </div>
                    
                    <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm text-center">
                        <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-camera text-gray-400"></i>
                        </div>
                        <p class="text-gray-500 text-sm font-medium">Tidak ada foto yang dilampirkan</p>
                        <p class="text-gray-400 text-xs mt-1">Pengguna tidak mengirimkan foto untuk laporan ini</p>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="mt-6 flex flex-col sm:flex-row justify-between items-center space-y-3 sm:space-y-0">
            <a href="{{ route('admin.reports.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-gray-500 to-gray-600 text-white rounded-lg font-semibold hover:from-gray-600 hover:to-gray-700 transition-all duration-200 shadow-sm hover:shadow-md text-sm">
                <i class="fas fa-arrow-left mr-1 text-xs"></i>
                Kembali ke Daftar Laporan
            </a>
            
            <div class="flex space-x-2">
                <!-- Tombol Hapus Laporan -->
                <button onclick="openDeleteModal()"
                        class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-lg font-semibold hover:from-red-600 hover:to-red-700 transition-all duration-200 shadow-sm hover:shadow-md text-sm">
                    <i class="fas fa-trash mr-1 text-xs"></i>
                    Hapus Laporan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk Mengubah Status -->
<div id="statusModal" class="fixed inset-0 bg-black bg-opacity-90 z-50 hidden flex items-center justify-center p-4">
    <div class="relative bg-white rounded-xl shadow-2xl max-w-md w-full max-h-[90vh] flex flex-col">
        <!-- Header Modal -->
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <h3 class="text-lg font-bold text-gray-800">Ubah Status Laporan</h3>
            <button onclick="closeStatusModal()" 
                    class="text-gray-400 hover:text-gray-600 transition-colors duration-200">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <!-- Konten Modal -->
        <div class="flex-1 overflow-hidden p-6">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-exchange-alt text-blue-600 text-xl"></i>
                </div>
                <h4 class="text-base font-semibold text-gray-800 mb-2">Pilih Status Baru</h4>
                <p class="text-gray-600 text-sm">Ubah status laporan "<span class="font-medium">{{ $report->title }}</span>"</p>
            </div>

            <div class="space-y-4">
                <!-- Opsi Status Menunggu -->
                <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-blue-300 transition-all duration-200 status-option">
                    <input type="radio" name="status" value="menunggu" class="hidden" 
                           {{ $report->status == 'menunggu' ? 'checked' : '' }}>
                    <div class="flex items-center space-x-3 flex-1">
                        <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-clock text-yellow-600"></i>
                        </div>
                        <div class="text-left">
                            <div class="font-semibold text-gray-800">Status Menunggu</div>
                            <div class="text-xs text-gray-600">Laporan masih menunggu penanganan</div>
                        </div>
                    </div>
                    <div class="w-5 h-5 border-2 border-gray-300 rounded-full flex items-center justify-center status-radio">
                        <div class="w-3 h-3 bg-blue-600 rounded-full hidden status-dot"></div>
                    </div>
                </label>

                <!-- Opsi Status Selesai -->
                <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-green-300 transition-all duration-200 status-option">
                    <input type="radio" name="status" value="selesai" class="hidden"
                           {{ $report->status == 'selesai' ? 'checked' : '' }}>
                    <div class="flex items-center space-x-3 flex-1">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-check-circle text-green-600"></i>
                        </div>
                        <div class="text-left">
                            <div class="font-semibold text-gray-800">Status Selesai</div>
                            <div class="text-xs text-gray-600">Laporan telah selesai ditangani</div>
                        </div>
                    </div>
                    <div class="w-5 h-5 border-2 border-gray-300 rounded-full flex items-center justify-center status-radio">
                        <div class="w-3 h-3 bg-blue-600 rounded-full hidden status-dot"></div>
                    </div>
                </label>
            </div>
        </div>
        
        <!-- Footer Modal -->
        <div class="p-6 border-t border-gray-200 bg-gray-50 rounded-b-xl">
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="closeStatusModal()"
                        class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors duration-200 text-sm font-medium">
                    Batal
                </button>
                <button type="button" onclick="updateStatus()"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 text-sm font-medium flex items-center space-x-2">
                    <i class="fas fa-save text-xs"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk Foto Lengkap -->
@if($report->image)
<div id="imageModal" class="fixed inset-0 bg-black bg-opacity-90 z-50 hidden flex items-center justify-center p-4">
    <div class="relative bg-white rounded-lg shadow-2xl max-w-3xl w-full max-h-[90vh] flex flex-col">
        <!-- Header Modal -->
        <div class="flex items-center justify-between p-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Foto Laporan</h3>
            <button onclick="closeImageModal()" 
                    class="text-gray-400 hover:text-gray-600 transition-colors duration-200">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <!-- Konten Gambar -->
        <div class="flex-1 overflow-hidden p-4">
            <img id="modalImage" src="" alt="Foto Laporan Lengkap" 
                 class="w-full h-full object-contain rounded">
        </div>
        
        <!-- Footer Modal -->
        <div class="p-4 border-t border-gray-200 bg-gray-50 rounded-b-lg">
            <div class="flex justify-between items-center text-sm text-gray-600">
                <span>Foto asli dari laporan</span>
                <button onclick="closeImageModal()"
                        class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition-colors duration-200 text-sm">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Modal untuk Hapus Laporan -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-90 z-50 hidden flex items-center justify-center p-4">
    <div class="relative bg-white rounded-xl shadow-2xl max-w-md w-full max-h-[90vh] flex flex-col">
        <!-- Header Modal -->
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <h3 class="text-lg font-bold text-gray-800">Hapus Laporan</h3>
            <button onclick="closeDeleteModal()" 
                    class="text-gray-400 hover:text-gray-600 transition-colors duration-200">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <!-- Konten Modal -->
        <div class="flex-1 overflow-hidden p-6">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
                <h4 class="text-base font-semibold text-gray-800 mb-2">Konfirmasi Penghapusan</h4>
                <p class="text-gray-600 text-sm">Apakah Anda yakin ingin menghapus laporan "<span class="font-medium">{{ $report->title }}</span>"?</p>
                <p class="text-red-500 text-xs mt-2">Tindakan ini tidak dapat dibatalkan!</p>
            </div>

            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="flex items-start space-x-3">
                    <i class="fas fa-info-circle text-red-500 mt-0.5"></i>
                    <div>
                        <h5 class="text-sm font-semibold text-red-800">Informasi Penting</h5>
                        <ul class="text-xs text-red-600 mt-1 space-y-1">
                            <li>• Semua data laporan akan dihapus secara permanen</li>
                            <li>• Foto yang terkait dengan laporan juga akan dihapus</li>
                            <li>• Tindakan ini tidak dapat dikembalikan</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer Modal -->
        <div class="p-6 border-t border-gray-200 bg-gray-50 rounded-b-xl">
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="closeDeleteModal()"
                        class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors duration-200 text-sm font-medium">
                    Batal
                </button>
                <form action="{{ route('admin.reports.destroy', $report->id) }}" method="POST" id="deleteForm">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200 text-sm font-medium flex items-center space-x-2">
                        <i class="fas fa-trash text-xs"></i>
                        <span>Ya, Hapus Laporan</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Fungsi untuk Modal Status
    function openStatusModal() {
        const modal = document.getElementById('statusModal');
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        
        // Set radio button yang sesuai dengan status saat ini
        const currentStatus = '{{ $report->status }}';
        document.querySelector(`input[name="status"][value="${currentStatus}"]`).checked = true;
        updateRadioVisual();
    }

    function closeStatusModal() {
        document.getElementById('statusModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    // Fungsi untuk Modal Foto
    function openImageModal(imageSrc) {
        const modal = document.getElementById('imageModal');
        const modalImage = document.getElementById('modalImage');
        
        modalImage.src = imageSrc;
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeImageModal() {
        document.getElementById('imageModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    // Fungsi untuk Modal Hapus
    function openDeleteModal() {
        const modal = document.getElementById('deleteModal');
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    // Fungsi untuk update status
    function updateStatus() {
        const selectedStatus = document.querySelector('input[name="status"]:checked');
        
        if (!selectedStatus) {
            alert('Pilih status terlebih dahulu!');
            return;
        }

        const formData = new FormData();
        formData.append('status', selectedStatus.value);
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('_method', 'PUT');

        fetch('{{ route("admin.reports.updateStatus", $report->id) }}', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (response.ok) {
                closeStatusModal();
                location.reload();
            } else {
                alert('Gagal mengubah status laporan');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat mengubah status');
        });
    }

    // Fungsi untuk update visual radio button
    function updateRadioVisual() {
        document.querySelectorAll('.status-option').forEach(option => {
            const radio = option.querySelector('input[type="radio"]');
            const radioVisual = option.querySelector('.status-radio');
            const dot = option.querySelector('.status-dot');
            
            if (radio.checked) {
                radioVisual.classList.add('border-blue-500');
                dot.classList.remove('hidden');
                option.classList.add('border-blue-500', 'bg-blue-50');
            } else {
                radioVisual.classList.remove('border-blue-500');
                dot.classList.add('hidden');
                option.classList.remove('border-blue-500', 'bg-blue-50');
            }
        });
    }

    // Event listeners untuk radio buttons
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.status-option').forEach(option => {
            option.addEventListener('click', function() {
                const radio = this.querySelector('input[type="radio"]');
                radio.checked = true;
                updateRadioVisual();
            });
        });

        // Inisialisasi visual radio button
        updateRadioVisual();
    });

    // Close modal dengan ESC key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeStatusModal();
            closeImageModal();
            closeDeleteModal();
        }
    });

    // Close modal dengan klik di luar konten modal
    document.getElementById('statusModal').addEventListener('click', function(event) {
        if (event.target === this) {
            closeStatusModal();
        }
    });

    document.getElementById('imageModal').addEventListener('click', function(event) {
        if (event.target === this) {
            closeImageModal();
        }
    });

    document.getElementById('deleteModal').addEventListener('click', function(event) {
        if (event.target === this) {
            closeDeleteModal();
        }
    });
</script>

<style>
    /* Animasi untuk modal */
    #statusModal, #imageModal, #deleteModal {
        backdrop-filter: blur(4px);
        animation: fadeIn 0.2s ease-out;
    }
    
    #statusModal > div, #imageModal > div, #deleteModal > div {
        animation: slideUp 0.3s ease-out;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px) scale(0.95);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
    
    /* Pastikan gambar tidak melebihi viewport */
    #modalImage {
        max-width: 100%;
        max-height: calc(90vh - 120px);
        object-fit: contain;
    }
    
    /* Styling untuk opsi status */
    .status-option {
        transition: all 0.3s ease;
    }
    
    .status-option:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    
    .status-radio {
        transition: all 0.3s ease;
    }
    
    .status-dot {
        transition: all 0.3s ease;
    }
</style>
@endsection