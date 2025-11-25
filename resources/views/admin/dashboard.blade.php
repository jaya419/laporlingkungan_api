@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Header Dashboard -->
    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl shadow-lg p-6 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-20 h-20 bg-white/10 rounded-full -translate-y-10 translate-x-10"></div>
        <div class="absolute bottom-0 left-0 w-16 h-16 bg-white/5 rounded-full -translate-x-8 translate-y-8"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between">
            <div class="mb-3 md:mb-0">
                <h1 class="text-xl font-bold mb-2">Selamat Datang di Dashboard</h1>
                <p class="text-blue-100/90">Kelola dan pantau aktivitas sistem dengan mudah</p>
            </div>
            <div>
                <div class="flex items-center space-x-2 bg-white/20 backdrop-blur rounded-lg px-4 py-2 border border-white/30">
                    <i class="fas fa-calendar-alt text-blue-200"></i>
                    <span class="text-blue-100 font-medium" id="realTimeDate">{{ now()->translatedFormat('d M Y') }}</span>
                    <span class="text-blue-100 font-medium" id="realTimeClock">{{ now()->format('H:i:s') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Total Pengguna -->
        <div class="group bg-white rounded-xl shadow-lg p-5 border-l-4 border-blue-500 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 bg-blue-50 rounded-full -translate-y-6 translate-x-6 group-hover:scale-110 transition-transform duration-300"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Total Pengguna</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $stats['total_users'] }}</p>
                    </div>
                    <div class="p-3 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow-lg group-hover:rotate-6 transition-transform duration-300">
                        <i class="fas fa-users text-white text-xl"></i>
                    </div>
                </div>
                <div class="flex items-center text-blue-600/70 text-sm">
                    <i class="fas fa-user-plus mr-1"></i>                    
                </div>
            </div>
        </div>

        <!-- Total Laporan -->
        <div class="group bg-white rounded-xl shadow-lg p-5 border-l-4 border-green-500 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 bg-green-50 rounded-full -translate-y-6 translate-x-6 group-hover:scale-110 transition-transform duration-300"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Total Laporan</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $stats['total_reports'] }}</p>
                    </div>
                    <div class="p-3 bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow-lg group-hover:rotate-6 transition-transform duration-300">
                        <i class="fas fa-flag text-white text-xl"></i>
                    </div>
                </div>
                <div class="flex items-center text-green-600/70 text-sm">
                    <i class="fas fa-chart-line mr-1"></i>                    
                </div>
            </div>
        </div>

        <!-- Total Profil -->
        <div class="group bg-white rounded-xl shadow-lg p-5 border-l-4 border-purple-500 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 bg-purple-50 rounded-full -translate-y-6 translate-x-6 group-hover:scale-110 transition-transform duration-300"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Telah Melengkapi Profil</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $stats['total_profiles'] }}</p>
                    </div>
                    <div class="p-3 bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg shadow-lg group-hover:rotate-6 transition-transform duration-300">
                        <i class="fas fa-id-card text-white text-xl"></i>
                    </div>
                </div>
                <div class="flex items-center text-purple-600/70 text-sm">
                    <i class="fas fa-check-circle mr-1"></i>                   
                </div>
            </div>
        </div>
    </div>

    <!-- Laporan Terbaru -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-orange-500/10 rounded-lg">
                        <i class="fas fa-clock text-orange-500"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-semibold text-gray-900">Laporan Terbaru</h3>
                        <p class="text-sm text-gray-600">Laporan yang baru saja diterima</p>
                    </div>
                </div>
                <a href="{{ route('admin.reports.index') }}" class="group flex items-center space-x-2 px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-all duration-200 text-sm font-medium shadow hover:shadow-md">
                    <span>Lihat Semua</span>
                    <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform duration-200"></i>
                </a>
            </div>
        </div>
        
        <div class="p-6">
            @if($stats['recent_reports']->count() > 0)
                <div class="overflow-hidden rounded-lg border border-gray-200">
                    <!-- Container dengan scroll horizontal -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider border-r border-gray-200 whitespace-nowrap">
                                        No
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider border-r border-gray-200 whitespace-nowrap">
                                        Laporan
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider border-r border-gray-200 whitespace-nowrap">
                                        Pelapor
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider border-r border-gray-200 whitespace-nowrap">
                                        Kategori
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider whitespace-nowrap">
                                        Tanggal
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($stats['recent_reports'] as $index => $report)
                                <tr class="hover:bg-blue-50/30 transition-colors duration-200 group">
                                    <td class="px-4 py-3 whitespace-nowrap border-r border-gray-100">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center shadow group-hover:scale-105 transition-transform duration-200">
                                                <span class="text-white font-bold text-sm">{{ $index + 1 }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap border-r border-gray-100">
                                        <div class="flex items-center space-x-3">
                                            <div class="p-2 bg-blue-100 rounded-lg shadow-sm group-hover:scale-105 transition-transform duration-200">
                                                <i class="fas fa-flag text-blue-600"></i>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="text-sm font-medium text-gray-900 truncate">{{ Str::limit($report->title, 30) }}</div>
                                                <div class="text-xs text-gray-500 mt-1">{{ Str::limit($report->description, 40) }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap border-r border-gray-100">
                                        <div class="flex items-center space-x-3">
                                            <div class="p-2 bg-purple-100 rounded-lg shadow-sm">
                                                <i class="fas fa-user text-purple-600"></i>
                                            </div>
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">{{ $report->user->name }}</div>
                                                <div class="text-xs text-gray-500">{{ $report->user->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap border-r border-gray-100">
                                        <span class="px-3 py-1.5 inline-flex items-center text-xs font-medium rounded-lg border shadow-sm transition-colors duration-200
                                            {{ $report->category == 'bug' ? 'bg-red-50 text-red-700 border-red-200' : 
                                               ($report->category == 'feature' ? 'bg-green-50 text-green-700 border-green-200' : 
                                               'bg-blue-50 text-blue-700 border-blue-200') }}">
                                            <i class="fas 
                                                {{ $report->category == 'bug' ? 'fa-bug' : 
                                                   ($report->category == 'feature' ? 'fa-star' : 'fa-info-circle') }} 
                                                mr-1.5"></i>
                                            {{ ucfirst($report->category) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="flex items-center space-x-3 text-sm text-gray-500">
                                            <div class="p-2 bg-orange-100 rounded-lg shadow-sm">
                                                <i class="fas fa-calendar-alt text-orange-600"></i>
                                            </div>
                                            <div>
                                                <div class="font-medium text-gray-900">{{ $report->created_at->format('d M Y') }}</div>
                                                <div class="text-xs text-gray-500">{{ $report->created_at->format('H:i') }}</div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="text-center py-12">
                    <div class="mx-auto w-16 h-16 bg-gray-100 rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-flag text-gray-400 text-xl"></i>
                    </div>
                    <h4 class="text-base font-semibold text-gray-900 mb-2">Tidak Ada Laporan</h4>
                    <p class="text-gray-500 text-sm max-w-md mx-auto mb-6">Belum ada laporan yang dibuat. Laporan dari pengguna akan muncul di sini.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
        <div class="flex items-center space-x-3 mb-4">
            <div class="p-2 bg-purple-500/10 rounded-lg">
                <i class="fas fa-history text-purple-500"></i>
            </div>
            <div>
                <h3 class="text-base font-semibold text-gray-900">Aktivitas Terbaru</h3>
                <p class="text-sm text-gray-600">3 aktivitas terbaru dalam 24 jam terakhir</p>
            </div>
        </div>
        
        <div class="space-y-3">
            @if(count($stats['recent_activities']) > 0)
                @foreach($stats['recent_activities'] as $activity)
                    <div class="flex items-center space-x-3 p-3 bg-gray-50 hover:bg-{{ $activity['color'] }}-50 rounded-lg transition-colors duration-200 border border-gray-100">
                        <div class="p-2 bg-{{ $activity['color'] }}-100 rounded shadow-sm">
                            <i class="fas fa-{{ $activity['icon'] }} text-{{ $activity['color'] }}-600"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">{{ $activity['title'] }}</p>
                            <p class="text-xs text-gray-500">{{ $activity['description'] }}</p>
                        </div>
                        <span class="px-2 py-1 bg-{{ $activity['color'] }}-100 text-{{ $activity['color'] }}-700 rounded text-xs font-medium whitespace-nowrap" 
                              data-time="{{ $activity['time']->format('Y-m-d H:i:s') }}">
                            {{ $activity['time']->diffForHumans() }}
                        </span>
                    </div>
                @endforeach
            @else
                <div class="text-center py-8">
                    <div class="mx-auto w-16 h-16 bg-gray-100 rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-history text-gray-400 text-xl"></i>
                    </div>
                    <h4 class="text-base font-semibold text-gray-900 mb-2">Tidak Ada Aktivitas</h4>
                    <p class="text-gray-500 text-sm">Tidak ada aktivitas dalam 24 jam terakhir.</p>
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
    .overflow-x-auto {
        scrollbar-width: thin;
        scrollbar-color: #cbd5e0 #f7fafc;
    }

    .overflow-x-auto::-webkit-scrollbar {
        height: 8px;
    }

    .overflow-x-auto::-webkit-scrollbar-track {
        background: #f7fafc;
        border-radius: 4px;
    }

    .overflow-x-auto::-webkit-scrollbar-thumb {
        background: #cbd5e0;
        border-radius: 4px;
    }

    .overflow-x-auto::-webkit-scrollbar-thumb:hover {
        background: #a0aec0;
    }

    /* Styling untuk tabel yang bisa digeser */
    .table-container {
        position: relative;
    }

    .table-scroll-indicator {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(59, 130, 246, 0.8);
        color: white;
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 10px;
        opacity: 0;
        transition: opacity 0.3s ease;
        pointer-events: none;
    }

    .table-container:hover .table-scroll-indicator {
        opacity: 1;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add fade-in animation to cards with stagger
        const cards = document.querySelectorAll('.bg-white');
        cards.forEach((card, index) => {
            card.style.animation = `fadeInUp 0.5s ease-out ${index * 0.1}s both`;
        });

        // Initialize real-time clock
        updateRealTimeClock();
        setInterval(updateRealTimeClock, 1000);

        // Initialize real-time activity timestamps
        updateActivityTimestamps();
        setInterval(updateActivityTimestamps, 60000); // Update every minute

        // Add scroll indicator to tables
        addTableScrollIndicators();
    });

    // Real-time clock function
    function updateRealTimeClock() {
        const now = new Date();
        
        // Format date
        const optionsDate = { 
            day: 'numeric', 
            month: 'short', 
            year: 'numeric' 
        };
        const dateString = now.toLocaleDateString('id-ID', optionsDate);
        
        // Format time
        const timeString = now.toLocaleTimeString('id-ID', { 
            hour: '2-digit', 
            minute: '2-digit',
            second: '2-digit',
            hour12: false 
        });

        // Update elements
        document.getElementById('realTimeDate').textContent = dateString;
        document.getElementById('realTimeClock').textContent = timeString;
    }

    // Update activity timestamps in real-time
    function updateActivityTimestamps() {
        const timeElements = document.querySelectorAll('[data-time]');
        
        timeElements.forEach(element => {
            const activityTime = new Date(element.getAttribute('data-time'));
            const now = new Date();
            const diffInSeconds = Math.floor((now - activityTime) / 1000);
            
            let timeText = '';
            
            if (diffInSeconds < 60) {
                timeText = 'Baru saja';
            } else if (diffInSeconds < 3600) {
                const minutes = Math.floor(diffInSeconds / 60);
                timeText = `${minutes} menit lalu`;
            } else if (diffInSeconds < 86400) {
                const hours = Math.floor(diffInSeconds / 3600);
                timeText = `${hours} jam lalu`;
            } else if (diffInSeconds < 2592000) {
                const days = Math.floor(diffInSeconds / 86400);
                timeText = `${days} hari lalu`;
            } else {
                const months = Math.floor(diffInSeconds / 2592000);
                timeText = `${months} bulan lalu`;
            }
            
            element.textContent = timeText;
        });
    }

    // Add scroll indicators to tables
    function addTableScrollIndicators() {
        const tableContainers = document.querySelectorAll('.overflow-x-auto');
        
        tableContainers.forEach(container => {
            // Check if table is scrollable
            const isScrollable = container.scrollWidth > container.clientWidth;
            
            if (isScrollable) {
                // Add scroll event listener
                container.addEventListener('scroll', function() {
                    const scrollLeft = this.scrollLeft;
                    const maxScroll = this.scrollWidth - this.clientWidth;
                    const scrollPercentage = (scrollLeft / maxScroll) * 100;
                    
                    // You can add visual feedback for scrolling here if needed
                    console.log(`Scrolled: ${scrollPercentage.toFixed(1)}%`);
                });
                
                // Add keyboard navigation
                container.setAttribute('tabindex', '0');
                container.addEventListener('keydown', function(e) {
                    if (e.key === 'ArrowLeft') {
                        this.scrollLeft -= 100;
                        e.preventDefault();
                    } else if (e.key === 'ArrowRight') {
                        this.scrollLeft += 100;
                        e.preventDefault();
                    }
                });
            }
        });
    }

    // Function to handle touch scrolling for mobile devices
    function enableTouchScrolling() {
        const tables = document.querySelectorAll('.overflow-x-auto');
        
        tables.forEach(table => {
            let startX;
            let scrollLeft;

            table.addEventListener('touchstart', function(e) {
                startX = e.touches[0].pageX - table.offsetLeft;
                scrollLeft = table.scrollLeft;
            });

            table.addEventListener('touchmove', function(e) {
                if (!startX) return;
                const x = e.touches[0].pageX - table.offsetLeft;
                const walk = (x - startX) * 2; // Scroll speed
                table.scrollLeft = scrollLeft - walk;
            });
        });
    }

    // Initialize touch scrolling
    enableTouchScrolling();
</script>
@endsection