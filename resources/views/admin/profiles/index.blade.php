@extends('admin.layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl shadow-lg p-6 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-20 h-20 bg-white/10 rounded-full -translate-y-10 translate-x-10"></div>
        <div class="absolute bottom-0 left-0 w-16 h-16 bg-white/5 rounded-full -translate-x-8 translate-y-8"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between">
            <div class="mb-3 md:mb-0">
                <h1 class="text-xl font-bold mb-2">Kelola Data Pengguna</h1>
                <p class="text-blue-100/90">Kelola dan pantau semua pengguna sistem</p>
            </div>
            <div class="flex items-center space-x-2 bg-white/20 backdrop-blur rounded-lg px-4 py-2 border border-white/30">
                <i class="fas fa-users text-blue-200"></i>
                <span class="text-blue-100 font-medium">{{ $users->total() }} Pengguna Ditemukan</span>
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-blue-500/10 rounded-lg">
                        <i class="fas fa-users text-blue-500"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-semibold text-gray-900">Daftar Pengguna</h3>
                        <p class="text-sm text-gray-600">Semua pengguna yang terdaftar dalam sistem</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            @if($users->count() > 0)
                <div class="overflow-x-auto">
                    <div class="inline-block min-w-full align-middle">
                        <div class="overflow-hidden rounded-lg border border-gray-200">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider border-r border-gray-200">
                                            <div class="flex items-center space-x-2">
                                                <i class="fas fa-list-ol text-gray-400"></i>
                                                <span>No</span>
                                            </div>
                                        </th>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-600 uppercase tracking-wider border-r border-gray-200">
                                            <div class="flex items-center space-x-2">
                                                <i class="fas fa-user text-gray-400"></i>
                                                <span>Pengguna</span>
                                            </div>
                                        </th>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-600 uppercase tracking-wider border-r border-gray-200">
                                            <div class="flex items-center space-x-2">
                                                <i class="fas fa-envelope text-gray-400"></i>
                                                <span>Email</span>
                                            </div>
                                        </th>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-600 uppercase tracking-wider border-r border-gray-200">
                                            <div class="flex items-center space-x-2">
                                                <i class="fas fa-calendar text-gray-400"></i>
                                                <span>Tanggal Daftar</span>
                                            </div>
                                        </th>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-600 uppercase tracking-wider border-r border-gray-200">
                                            <div class="flex items-center space-x-2">
                                                <i class="fas fa-info-circle text-gray-400"></i>
                                                <span>Status Profil</span>
                                            </div>
                                        </th>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                            <div class="flex items-center space-x-2">
                                                <i class="fas fa-cog text-gray-400"></i>
                                                <span>Aksi</span>
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($users as $index => $user)
                                    <tr class="hover:bg-blue-50/30 transition-colors duration-200 group">
                                        <td class="px-4 py-3 whitespace-nowrap border-r border-gray-100">
                                            <div class="flex items-center">
                                                <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center shadow group-hover:scale-105 transition-transform duration-200">
                                                    <span class="text-white font-bold text-sm">{{ $users->firstItem() + $index }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap border-r border-gray-100">
                                            <div class="flex items-center space-x-3">
                                                <div class="p-2 bg-purple-100 rounded-lg shadow-sm">
                                                    <i class="fas fa-user text-purple-600"></i>
                                                </div>
                                                <div>
                                                    <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>                                                    
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap border-r border-gray-100">
                                            <div class="flex items-center space-x-3">
                                                <div class="p-2 bg-blue-100 rounded-lg shadow-sm">
                                                    <i class="fas fa-envelope text-blue-600"></i>
                                                </div>
                                                <div>
                                                    <div class="text-sm font-medium text-gray-900">{{ $user->email }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap border-r border-gray-100">
                                            <div class="flex items-center space-x-3">
                                                <div class="p-2 bg-green-100 rounded-lg shadow-sm">
                                                    <i class="fas fa-calendar text-green-600"></i>
                                                </div>
                                                <div>
                                                    <div class="text-sm font-medium text-gray-900">{{ $user->created_at->format('d F Y') }}</div>
                                                    <div class="text-xs text-gray-500">{{ $user->created_at->format('H:i') }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap border-r border-gray-100">
                                            @if($user->profile)
                                                <span class="px-3 py-1.5 inline-flex items-center text-xs font-medium rounded-lg border shadow-sm transition-colors duration-200 bg-green-50 text-green-700 border-green-200">
                                                    <i class="fas fa-check-circle mr-1.5"></i>
                                                    Profil Lengkap
                                                </span>
                                            @else
                                                <span class="px-3 py-1.5 inline-flex items-center text-xs font-medium rounded-lg border shadow-sm bg-yellow-50 text-yellow-700 border-yellow-200">
                                                    <i class="fas fa-exclamation-triangle mr-1.5"></i>
                                                    Belum Lengkap
                                                </span>
                                            @endif
                                        </td>
<td class="px-6 py-4 whitespace-nowrap">
    <div class="flex items-center space-x-3">
        <!-- PERBAIKAN: Tombol detail selalu bisa diklik -->
        @if($user->profile)
            <a href="{{ route('admin.profiles.show', $user->profile->id) }}" 
            class="group flex items-center space-x-1 px-2 py-1.5 bg-blue-500 hover:bg-blue-600 text-white rounded transition-all duration-200 text-xs font-medium shadow hover:shadow-md">
                <i class="fas fa-eye text-xs"></i>
                <span>Detail</span>
            </a>
        @else
            <a href="{{ route('admin.users.show', $user->id) }}" 
            class="group flex items-center space-x-1 px-2 py-1.5 bg-yellow-500 hover:bg-yellow-600 text-white rounded transition-all duration-200 text-xs font-medium shadow hover:shadow-md" 
            title="Lihat detail pengguna (profil belum lengkap)">
                <i class="fas fa-eye text-xs"></i>
                <span>Detail</span>
            </a>
        @endif                                            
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
                    <p class="text-sm text-gray-700">
                        Menampilkan 
                        <span class="font-medium">{{ $users->firstItem() }}</span> 
                        sampai 
                        <span class="font-medium">{{ $users->lastItem() }}</span> 
                        dari 
                        <span class="font-medium">{{ $users->total() }}</span> 
                        pengguna
                    </p>
                    
                    @if($users->hasPages())
                    <div class="flex space-x-2">
                        @if($users->onFirstPage())
                        <span class="px-3 py-2 bg-gray-100 text-gray-400 rounded-lg text-sm font-medium cursor-not-allowed">
                            <i class="fas fa-chevron-left mr-1"></i> Sebelumnya
                        </span>
                        @else
                        <a href="{{ $users->previousPageUrl() }}" class="px-3 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-sm font-medium transition-colors duration-200">
                            <i class="fas fa-chevron-left mr-1"></i> Sebelumnya
                        </a>
                        @endif

                        @if($users->hasMorePages())
                        <a href="{{ $users->nextPageUrl() }}" class="px-3 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-sm font-medium transition-colors duration-200">
                            Selanjutnya <i class="fas fa-chevron-right ml-1"></i>
                        </a>
                        @else
                        <span class="px-3 py-2 bg-gray-100 text-gray-400 rounded-lg text-sm font-medium cursor-not-allowed">
                            Selanjutnya <i class="fas fa-chevron-right ml-1"></i>
                        </span>
                        @endif
                    </div>
                    @endif
                </div>
            @else
                <div class="text-center py-12">
                    <div class="mx-auto w-16 h-16 bg-gray-100 rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-users text-gray-400 text-xl"></i>
                    </div>
                    <h4 class="text-base font-semibold text-gray-900 mb-2">Tidak Ada Pengguna</h4>
                    <p class="text-gray-500 text-sm max-w-md mx-auto mb-6">Belum ada pengguna yang terdaftar dalam sistem.</p>
                </div>
            @endif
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

    /* Custom scrollbar untuk tabel */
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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add fade-in animation to cards with stagger
        const cards = document.querySelectorAll('.bg-white');
        cards.forEach((card, index) => {
            card.style.animation = `fadeInUp 0.5s ease-out ${index * 0.1}s both`;
        });
    });
</script>
@endsection