@extends('admin.layouts.app')

@section('title', 'Detail Profil Pengguna')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl shadow-lg p-6 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-20 h-20 bg-white/10 rounded-full -translate-y-10 translate-x-10"></div>
        <div class="absolute bottom-0 left-0 w-16 h-16 bg-white/5 rounded-full -translate-x-8 translate-y-8"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between">
            <div class="mb-3 md:mb-0">
                <h1 class="text-xl font-bold mb-2">Detail Profil Pengguna</h1>
                <p class="text-blue-100/90 text-sm">Informasi lengkap profil pengguna sistem</p>
            </div>
            <div class="flex items-center space-x-2 bg-white/20 backdrop-blur rounded-lg px-4 py-2 border border-white/30">
                <i class="fas fa-id-card text-blue-200"></i>
                <span class="text-blue-100 font-medium text-sm">Detail Profil</span>
            </div>
        </div>
    </div>

    <!-- Content Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Informasi Profil -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <div class="flex items-center space-x-3">
                        <div class="p-2 bg-blue-500/10 rounded-lg">
                            <i class="fas fa-user-circle text-blue-500"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-semibold text-gray-900">Informasi Profil</h3>
                            <p class="text-sm text-gray-600">Data lengkap profil pengguna</p>
                        </div>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Kolom Kiri -->
                        <div class="space-y-5">
                            <!-- Nama Lengkap -->
                            <div class="flex items-start space-x-4 p-4 bg-blue-50 rounded-xl border border-blue-100">
                                <div class="p-2 bg-blue-100 rounded-lg shadow-sm">
                                    <i class="fas fa-signature text-blue-600"></i>
                                </div>
                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-blue-700 mb-1">Nama Lengkap</label>
                                    <p class="text-base font-semibold text-gray-900">{{ $profile->full_name }}</p>
                                </div>
                            </div>

                            <!-- NIK -->
                            <div class="flex items-start space-x-4 p-4 bg-purple-50 rounded-xl border border-purple-100">
                                <div class="p-2 bg-purple-100 rounded-lg shadow-sm">
                                    <i class="fas fa-id-card text-purple-600"></i>
                                </div>
                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-purple-700 mb-1">NIK</label>
                                    <p class="text-base font-semibold text-gray-900">{{ $profile->nik }}</p>
                                    <p class="text-xs text-gray-500 mt-1">Nomor Induk Kependudukan</p>
                                </div>
                            </div>

                            <!-- Jenis Kelamin -->
                            <div class="flex items-start space-x-4 p-4 bg-pink-50 rounded-xl border border-pink-100">
                                <div class="p-2 bg-pink-100 rounded-lg shadow-sm">
                                    <i class="fas fa-venus-mars text-pink-600"></i>
                                </div>
                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-pink-700 mb-1">Jenis Kelamin</label>
                                    <span class="px-3 py-1.5 inline-flex items-center text-sm font-medium rounded-lg border shadow-sm
                                        {{ $profile->gender == 'Laki-laki' ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-pink-50 text-pink-700 border-pink-200' }}">
                                        <i class="fas {{ $profile->gender == 'Laki-laki' ? 'fa-mars' : 'fa-venus' }} mr-1.5"></i>
                                        {{ $profile->gender }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Kolom Kanan -->
                        <div class="space-y-5">
                            <!-- Nomor Telepon -->
                            <div class="flex items-start space-x-4 p-4 bg-green-50 rounded-xl border border-green-100">
                                <div class="p-2 bg-green-100 rounded-lg shadow-sm">
                                    <i class="fas fa-phone text-green-600"></i>
                                </div>
                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-green-700 mb-1">Nomor Telepon</label>
                                    <p class="text-base font-semibold text-gray-900">{{ $profile->phone_number }}</p>
                                    <p class="text-xs text-gray-500 mt-1">Kontak yang dapat dihubungi</p>
                                </div>
                            </div>

                            <!-- Alamat -->
                            <div class="flex items-start space-x-4 p-4 bg-orange-50 rounded-xl border border-orange-100">
                                <div class="p-2 bg-orange-100 rounded-lg shadow-sm">
                                    <i class="fas fa-map-marker-alt text-orange-600"></i>
                                </div>
                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-orange-700 mb-1">Alamat</label>
                                    <p class="text-sm text-gray-900 leading-relaxed">{{ $profile->address }}</p>
                                </div>
                            </div>

                            <!-- Tanggal Dibuat -->
                            <div class="flex items-start space-x-4 p-4 bg-gray-50 rounded-xl border border-gray-100">
                                <div class="p-2 bg-gray-100 rounded-lg shadow-sm">
                                    <i class="fas fa-calendar-alt text-gray-600"></i>
                                </div>
                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Dibuat Pada</label>
                                    <p class="text-sm font-semibold text-gray-900">{{ $profile->created_at->format('d F Y') }}</p>
                                    <p class="text-xs text-gray-500">{{ $profile->created_at->format('H:i') }} WITA</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informasi Akun & Foto Profil -->
        <div class="space-y-6">
            <!-- Informasi Akun -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <div class="flex items-center space-x-3">
                        <div class="p-2 bg-purple-500/10 rounded-lg">
                            <i class="fas fa-user text-purple-500"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-semibold text-gray-900">Informasi Akun</h3>
                            <p class="text-sm text-gray-600">Data akun pengguna</p>
                        </div>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="space-y-4">
                        <!-- Nama Pengguna -->
                        <div class="flex items-center space-x-4 p-4 bg-purple-50 rounded-xl border border-purple-100">
                            <div class="p-2 bg-purple-100 rounded-lg shadow-sm">
                                <i class="fas fa-user text-purple-600"></i>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-purple-700">Nama Pengguna</label>
                                <p class="text-base font-semibold text-gray-900">{{ $profile->user->name }}</p>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="flex items-center space-x-4 p-4 bg-blue-50 rounded-xl border border-blue-100">
                            <div class="p-2 bg-blue-100 rounded-lg shadow-sm">
                                <i class="fas fa-envelope text-blue-600"></i>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-blue-700">Email</label>
                                <p class="text-base font-semibold text-gray-900">{{ $profile->user->email }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Foto Profil -->
            @if($profile->photo)
            <div class="bg-gradient-to-br from-gray-50 to-orange-50 rounded-xl p-4 border border-gray-200 shadow-sm">
                <div class="flex items-center space-x-2 mb-4">
                    <div class="bg-orange-500 p-1.5 rounded-lg text-white">
                        <i class="fas fa-camera text-sm"></i>
                    </div>
                    <h4 class="text-base font-bold text-gray-800">Foto Profil</h4>
                </div>
                
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                    <!-- Thumbnail Foto dengan Overlay Effect -->
                    <div class="relative group cursor-pointer" onclick="openImageModal('{{ asset('storage/' . $profile->photo) }}')">
                        <img src="{{ asset('storage/' . $profile->photo) }}" 
                             alt="Foto Profil" 
                             class="w-full h-48 object-cover transition-transform duration-500 group-hover:scale-105">
                        
                        <!-- Overlay Effect -->
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-all duration-300 flex items-center justify-center">
                            <div class="transform translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">
                                <div class="bg-white/90 backdrop-blur-sm rounded-full p-3 shadow-lg">
                                    <i class="fas fa-expand text-gray-700 text-lg"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tombol Aksi -->
                    <div class="p-4">
                    <button onclick="openImageModal('{{ asset('storage/' . $profile->photo) }}')"
                            class="w-full bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white py-2 px-3 rounded-lg font-semibold transition-all duration-200 shadow-sm hover:shadow-md flex items-center justify-center space-x-2 text-xs group">
                        <i class="fas fa-expand text-xs"></i>
                        <span>Lihat Foto Lengkap</span>
                    </button>
                    </div>
                </div>
            </div>
            @endif

            <!-- Actions -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <div class="flex items-center space-x-3">
                        <div class="p-2 bg-red-500/10 rounded-lg">
                            <i class="fas fa-cog text-red-500"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-semibold text-gray-900">Aksi</h3>
                            <p class="text-sm text-gray-600">Kelola profil pengguna</p>
                        </div>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="space-y-3">
                        <a href="{{ route('admin.profiles.index') }}" 
                        class="w-full flex items-center justify-center space-x-2 px-3 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-all duration-200 text-sm font-medium shadow hover:shadow-md">
                            <i class="fas fa-arrow-left"></i>
                            <span>Kembali ke Daftar</span>
                        </a>    
                        
                        <!-- Tombol Hapus dengan Modal -->
                        <button type="button" 
                                onclick="openDeleteModal('{{ $user->id }}', '{{ $user->name }}')"
                                class="w-full flex items-center justify-center space-x-2 px-3 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg transition-all duration-200 text-sm font-medium shadow hover:shadow-md">
                            <i class="fas fa-trash"></i>
                            <span>Hapus User</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div id="deleteConfirmationModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-auto transform transition-all duration-300 scale-95 opacity-0"
         id="modalContent">
        <!-- Header Modal -->
        <div class="p-6 border-b border-gray-200 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-t-2xl">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                    <i class="fas fa-exclamation-triangle text-white"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold">Konfirmasi Penghapusan</h3>
                    <p class="text-red-100 text-sm mt-1">Tindakan ini tidak dapat dibatalkan</p>
                </div>
            </div>
        </div>
        
        <!-- Body Modal -->
        <div class="p-6">
            <div class="flex items-start space-x-4">
                <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-trash text-red-600 text-lg"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">Hapus User & Profil?</h4>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Anda akan menghapus user <span class="font-semibold text-red-600" id="userNameText">{{ $user->name }}</span> 
                        beserta semua data profil, laporan, dan informasi terkait. 
                        <span class="font-medium text-red-500">Tindakan ini permanen dan tidak dapat dikembalikan!</span>
                    </p>
                </div>
            </div>
            
            <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded-xl">
                <div class="flex items-start space-x-2">
                    <i class="fas fa-info-circle text-yellow-600 mt-0.5"></i>
                    <div>
                        <p class="text-yellow-800 text-xs font-medium">Data yang akan dihapus:</p>
                        <ul class="text-yellow-700 text-xs mt-1 list-disc list-inside space-y-1">
                            <li>Akun user: <span id="userNameList">{{ $user->name }}</span></li>
                            <li>Profil user: {{ $profile->full_name }}</li>
                            <li>Foto profil</li>
                            <li>Semua laporan terkait</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer Modal -->
        <div class="p-6 border-t border-gray-200 bg-gray-50 rounded-b-2xl">
            <div class="flex space-x-3">
                <button type="button" 
                        onclick="closeDeleteModal()"
                        class="flex-1 px-3 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-xl font-semibold transition-all duration-200 transform hover:scale-105 shadow hover:shadow-md flex items-center justify-center text-sm">
                    <i class="fas fa-times mr-1.5"></i>
                    Batal
                </button>
                <form id="deleteForm" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="w-full px-3 py-2 bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white rounded-xl font-semibold transition-all duration-200 transform hover:scale-105 shadow hover:shadow-md flex items-center justify-center text-sm">
                        <i class="fas fa-trash mr-1.5"></i>
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk Foto Lengkap -->
@if($profile->photo)
<div id="imageModal" class="fixed inset-0 bg-black bg-opacity-90 z-50 hidden flex items-center justify-center p-4">
    <div class="relative bg-white rounded-lg shadow-2xl max-w-3xl w-full max-h-[90vh] flex flex-col">
        <!-- Header Modal -->
        <div class="flex items-center justify-between p-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Foto Profil</h3>
            <button onclick="closeImageModal()" 
                    class="text-gray-400 hover:text-gray-600 transition-colors duration-200">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <!-- Konten Gambar -->
        <div class="flex-1 overflow-hidden p-4">
            <img id="modalImage" src="" alt="Foto Profil Lengkap" 
                 class="w-full h-full object-contain rounded">
        </div>
        
        <!-- Footer Modal -->
        <div class="p-4 border-t border-gray-200 bg-gray-50 rounded-b-lg">
            <div class="flex justify-between items-center text-sm text-gray-600">
                <span>Foto profil asli</span>
                <button onclick="closeImageModal()"
                        class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition-colors duration-200 text-sm">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
@endif

<script>
 // Fungsi untuk modal hapus - versi lebih cepat
    function openDeleteModal(userId, userName) {
        const modal = document.getElementById('deleteConfirmationModal');
        const form = document.getElementById('deleteForm');
        const modalContent = document.getElementById('modalContent');
        
        // Set action form
        form.action = "{{ route('admin.profiles.destroy', '') }}/" + userId;
        
        // Update nama user di modal
        document.getElementById('userNameText').textContent = userName;
        document.getElementById('userNameList').textContent = userName;
        
        // Show modal langsung tanpa delay yang signifikan
        modal.classList.remove('hidden');
        // Hampir tanpa delay
        requestAnimationFrame(() => {
            modalContent.classList.remove('scale-95', 'opacity-0');
            modalContent.classList.add('scale-100', 'opacity-100');
        });
        
        document.body.style.overflow = 'hidden';
    }

    function closeDeleteModal() {
        const modal = document.getElementById('deleteConfirmationModal');
        const modalContent = document.getElementById('modalContent');
        
        // Hide modal dengan animasi lebih cepat
        modalContent.classList.remove('scale-100', 'opacity-100');
        modalContent.classList.add('scale-95', 'opacity-0');
        
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 150); // Hanya 150ms delay
    }

    // Fungsi untuk modal gambar
    function openImageModal(imageSrc) {
        const modal = document.getElementById('imageModal');
        const modalImage = document.getElementById('modalImage');
        
        modalImage.src = imageSrc;
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        
        const img = new Image();
        img.onload = function() {
            console.log('Ukuran gambar asli:', img.width, 'x', img.height);
        };
        img.src = imageSrc;
    }

    function closeImageModal() {
        document.getElementById('imageModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    // Event listeners untuk keyboard dan klik outside
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeDeleteModal();
            closeImageModal();
        }
    });

    document.getElementById('deleteConfirmationModal').addEventListener('click', function(event) {
        if (event.target === this) {
            closeDeleteModal();
        }
    });

    document.getElementById('imageModal').addEventListener('click', function(event) {
        if (event.target === this) {
            closeImageModal();
        }
    });

    // Animasi untuk elemen saat load
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.bg-white');
        cards.forEach((card, index) => {
            card.style.animation = `fadeInUp 0.5s ease-out ${index * 0.1}s both`;
        });
    });
</script>

<style>
    /* Animasi untuk modal konfirmasi hapus */
    #deleteConfirmationModal {
        backdrop-filter: blur(8px);
    }
    
    #modalContent {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    /* Animasi untuk modal gambar */
    #imageModal {
        backdrop-filter: blur(4px);
        animation: fadeIn 0.2s ease-out;
    }
    
    #imageModal > div {
        animation: slideUp 0.3s ease-out;
    }
    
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
    
    .animate-fade-in-up {
        animation: fadeInUp 0.5s ease-out;
    }
    
    /* Pastikan gambar tidak melebihi viewport */
    #modalImage {
        max-width: 100%;
        max-height: calc(90vh - 120px);
        object-fit: contain;
    }
    
    /* Hover effects untuk tombol */
    button {
        transition: all 0.2s ease-in-out;
    }
    
    button:hover {
        transform: translateY(-1px);
    }

    /* Custom scrollbar */
    .overflow-x-auto::-webkit-scrollbar {
        height: 8px;
    }

    .overflow-x-auto::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 4px;
    }

    .overflow-x-auto::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }

    .overflow-x-auto::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
</style>
@endsection