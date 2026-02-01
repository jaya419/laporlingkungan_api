@extends('admin.layouts.app')

@section('title', 'Tambah NIK Valid')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl shadow-lg p-6 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-20 h-20 bg-white/10 rounded-full -translate-y-10 translate-x-10"></div>
        <div class="absolute bottom-0 left-0 w-16 h-16 bg-white/5 rounded-full -translate-x-8 translate-y-8"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between">
            <div class="mb-3 md:mb-0">
                <h1 class="text-xl font-bold mb-2">Tambah NIK Valid</h1>
                <p class="text-blue-100/90">Tambahkan NIK baru ke dalam sistem verifikasi</p>
            </div>
        </div>
    </div>

    <!-- Form Section -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <div class="flex items-center space-x-3">
                <div class="p-2 bg-blue-500/10 rounded-lg">
                    <i class="fas fa-id-card text-blue-500 text-sm"></i>
                </div>
                <div>
                    <h3 class="text-base font-semibold text-gray-900">Form Tambah NIK</h3>
                    <p class="text-sm text-gray-600">Isi form berikut untuk menambahkan NIK baru</p>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <form action="{{ route('admin.valid-niks.store') }}" method="POST" class="space-y-6">
                @csrf
                
                <!-- NIK Input -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <span class="flex items-center">
                            <i class="fas fa-fingerprint mr-2 text-blue-500 text-xs"></i>
                            Nomor Induk Kependudukan (NIK)
                            <span class="text-red-500 ml-1">*</span>
                        </span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-hashtag text-gray-400 text-xs"></i>
                        </div>
                        <input type="text" name="nik" 
                               class="pl-10 w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 font-mono text-sm @error('nik') border-red-500 @enderror"
                               value="{{ old('nik') }}" 
                               placeholder="Masukkan 10-16 digit angka" min="10" max="16">
                    </div>
                    @error('nik')
                    <div class="mt-2 flex items-center text-sm text-red-600">
                        <i class="fas fa-exclamation-circle mr-2 text-xs"></i>
                        <span class="text-xs">{{ $message }}</span>
                    </div>
                    @enderror
                    <p class="mt-2 text-xs text-gray-500">
                        <i class="fas fa-info-circle mr-1 text-xs"></i>
                        Pastikan NIK terdiri dari 10-16 digit angka tanpa karakter khusus
                    </p>
                </div>

                <!-- Full Name Input -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <span class="flex items-center">
                            <i class="fas fa-user mr-2 text-blue-500 text-xs"></i>
                            Nama Lengkap
                            <span class="text-red-500 ml-1">*</span>
                        </span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-user-circle text-gray-400 text-xs"></i>
                        </div>
                        <input type="text" name="full_name" 
                               class="pl-10 w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-sm @error('full_name') border-red-500 @enderror"
                               value="{{ old('full_name') }}" 
                               placeholder="Masukkan nama lengkap sesuai KTP"
                               required>
                    </div>
                    @error('full_name')
                    <div class="mt-2 flex items-center text-sm text-red-600">
                        <i class="fas fa-exclamation-circle mr-2 text-xs"></i>
                        <span class="text-xs">{{ $message }}</span>
                    </div>
                    @enderror
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pt-6 border-t border-gray-200">
                    <div class="mb-3 sm:mb-0">
                        <p class="text-xs text-gray-600">
                            <i class="fas fa-shield-alt mr-1 text-xs"></i>
                            Data NIK akan diverifikasi dan disimpan secara aman
                        </p>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.valid-niks.index') }}" 
                           class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-all duration-200 font-medium flex items-center space-x-1.5 text-sm">
                            <i class="fas fa-times text-xs"></i>
                            <span class="text-xs">Batal</span>
                        </a>
                        <button type="submit" 
                                class="px-4 py-2 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white rounded-lg transition-all duration-200 font-medium shadow hover:shadow-md flex items-center space-x-1.5 text-sm group">
                            <i class="fas fa-save text-xs group-hover:rotate-12 transition-transform duration-200"></i>
                            <span class="text-xs">Simpan data</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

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
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add fade-in animation
        const cards = document.querySelectorAll('.bg-white, .bg-gradient-to-r');
        cards.forEach((card, index) => {
            card.style.animation = `fadeInUp 0.5s ease-out ${index * 0.1}s both`;
        });

        // NIK input formatting
        const nikInput = document.querySelector('input[name="nik"]');
        if (nikInput) {
            nikInput.addEventListener('input', function(e) {
                // Remove non-numeric characters
                this.value = this.value.replace(/\D/g, '');
                
                // Limit to 16 characters
                if (this.value.length > 16) {
                    this.value = this.value.slice(0, 16);
                }
            });
        }

        // Form validation
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                const nikValue = nikInput?.value;
                const nikLength = nikValue?.length || 0;
                
                if (nikLength < 10 || nikLength > 16) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Panjang NIK Tidak Valid',
                        text: 'NIK harus terdiri dari 10-16 digit angka',
                        confirmButtonText: 'OK'
                    });
                    nikInput.focus();
                    return false;
                }
                
                // Validate numeric only
                if (!/^\d+$/.test(nikValue)) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Format NIK Salah',
                        text: 'NIK hanya boleh berisi angka',
                        confirmButtonText: 'OK'
                    });
                    nikInput.focus();
                    return false;
                }
            });
        }
    });
</script>

<!-- Include SweetAlert2 -->
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection