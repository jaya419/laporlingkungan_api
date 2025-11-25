@extends('admin.layouts.app')

@section('title', 'Detail Pengguna - ' . $user->name)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-yellow-500 to-orange-600 rounded-xl shadow-lg p-6 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-20 h-20 bg-white/10 rounded-full -translate-y-10 translate-x-10"></div>
        <div class="absolute bottom-0 left-0 w-16 h-16 bg-white/5 rounded-full -translate-x-8 translate-y-8"></div>
        
        <div class="relative z-10">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-xl font-bold mb-2">Detail Pengguna</h1>
                    <p class="text-yellow-100/90">Informasi dasar pengguna (profil belum lengkap)</p>
                </div>
                <div class="flex items-center space-x-2 bg-white/20 backdrop-blur rounded-lg px-4 py-2 border border-white/30">
                    <i class="fas fa-exclamation-triangle text-yellow-200"></i>
                    <span class="text-yellow-100 font-medium">Profil Belum Lengkap</span>
                </div>
            </div>
        </div>
    </div>

    <!-- User Information -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <h3 class="text-base font-semibold text-gray-900">Informasi Dasar Pengguna</h3>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Basic Information -->
                <div class="space-y-4">
                    <h4 class="text-sm font-medium text-gray-900 uppercase tracking-wider">Data Akun</h4>
                    
                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg">
                        <div class="p-2 bg-blue-100 rounded-lg">
                            <i class="fas fa-user text-blue-600"></i>
                        </div>
                        <div>
                            <div class="text-sm text-gray-600">Nama Pengguna</div>
                            <div class="text-base font-medium text-gray-900">{{ $user->name }}</div>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg">
                        <div class="p-2 bg-green-100 rounded-lg">
                            <i class="fas fa-envelope text-green-600"></i>
                        </div>
                        <div>
                            <div class="text-sm text-gray-600">Email</div>
                            <div class="text-base font-medium text-gray-900">{{ $user->email }}</div>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg">
                        <div class="p-2 bg-purple-100 rounded-lg">
                            <i class="fas fa-calendar text-purple-600"></i>
                        </div>
                        <div>
                            <div class="text-sm text-gray-600">Tanggal Daftar</div>
                            <div class="text-base font-medium text-gray-900">{{ $user->created_at->format('d F Y H:i') }} WITA</div>
                        </div>
                    </div>
                </div>
                
                <!-- Status Information -->
                <div class="space-y-4">
                    <h4 class="text-sm font-medium text-gray-900 uppercase tracking-wider">Status</h4>
                    
                    <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-yellow-100 rounded-lg">
                                <i class="fas fa-exclamation-triangle text-yellow-600"></i>
                            </div>
                            <div>
                                <div class="text-sm font-medium text-yellow-800">Profil Belum Lengkap</div>
                                <div class="text-xs text-yellow-600 mt-1">
                                    Pengguna ini belum melengkapi informasi profil mereka.
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-blue-100 rounded-lg">
                                <i class="fas fa-info-circle text-blue-600"></i>
                            </div>
                            <div>
                                <div class="text-sm font-medium text-blue-800">Informasi Tambahan</div>
                                <div class="text-xs text-blue-600 mt-1">
                                    Pengguna dapat melengkapi profil mereka kapan saja melalui aplikasi.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="mt-6 pt-6 border-t border-gray-200 flex justify-between items-center">
                <a href="{{ route('admin.profiles.index') }}" 
                   class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors duration-200 text-sm font-medium">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
                
                <div class="flex space-x-3">
                    <!-- Tombol Hapus User -->
                    <button type="button" 
                            onclick="openDeleteModal('{{ $user->id }}', '{{ $user->name }}')"
                            class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg transition-colors duration-200 text-sm font-medium">
                        <i class="fas fa-trash mr-2"></i>Hapus User
                    </button>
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
                    <h4 class="font-semibold text-gray-900 mb-2">Hapus User?</h4>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Anda akan menghapus user <span class="font-semibold text-red-600" id="userNameText">{{ $user->name }}</span> 
                        beserta semua data terkait. 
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
                            <li>Email: {{ $user->email }}</li>
                            <li>Password </li>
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

    // Event listeners untuk keyboard dan klik outside
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeDeleteModal();
        }
    });

    document.getElementById('deleteConfirmationModal').addEventListener('click', function(event) {
        if (event.target === this) {
            closeDeleteModal();
        }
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
    
    /* Hover effects untuk tombol */
    button {
        transition: all 0.2s ease-in-out;
    }
    
    button:hover {
        transform: translateY(-1px);
    }
</style>
@endsection