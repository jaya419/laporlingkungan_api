@extends('admin.layouts.app')

@section('title', 'Kelola Laporan')

@section('content')

<div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl shadow-lg p-6 text-white relative overflow-hidden">
    <div class="absolute top-0 right-0 w-20 h-20 bg-white/10 rounded-full -translate-y-10 translate-x-10"></div>
    <div class="absolute bottom-0 left-0 w-16 h-16 bg-white/5 rounded-full -translate-x-8 translate-y-8"></div>
    
    <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between">
        <div class="mb-3 md:mb-0">
            <div class="flex items-center space-x-3">
                <div class="p-2 bg-white/20 backdrop-blur rounded-lg border border-white/30">
                    <i class="fas fa-file-alt text-white text-lg"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold mb-2">Kelola Laporan</h1>
                    <p class="text-blue-100/90">
                        <span class="font-medium">{{ $reports->count() }}</span> laporan ditemukan
                    </p>
                </div>
            </div>
        </div>
        <div>
            <div class="flex items-center space-x-2 bg-white/20 backdrop-blur rounded-lg px-4 py-2 border border-white/30">
                <i class="fas fa-map-marker-alt text-blue-200"></i>
                <span class="text-blue-100 font-medium">Peta Interaktif</span>
            </div>
        </div>
    </div>
</div>
    
<div class="p-5">
    @if($reports->count() > 0)
        <!-- Bagian Peta - Ukuran Besar dan Lebar -->
        <div class="bg-gradient-to-br from-gray-50/80 to-blue-50/80 rounded-xl p-4 mb-6 border border-gray-200/70 shadow-sm backdrop-blur-sm">
            <div class="flex items-center gap-3 mb-4">
                <div class="bg-blue-100 p-2 rounded-lg">
                    <i class="fas fa-map text-blue-600 text-sm"></i>
                </div>
                <div>
                    <h4 class="text-base font-semibold text-gray-800">Peta Lokasi Laporan</h4>
                    <p class="text-xs text-gray-600 mt-0.5">Klik marker untuk detail laporan</p>
                </div>
            </div>
            <div id="map" class="h-[500px] w-full rounded-lg border-2 border-white/50 shadow-sm"></div>
        </div>

        <!-- Tabel Laporan - Lebih Kompak -->
        <div class="overflow-hidden rounded-xl border border-gray-200/70 shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200/70">
                    <thead class="bg-gradient-to-r from-gray-50/90 to-blue-50/90">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-r border-gray-200/50 whitespace-nowrap">
                                No
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-r border-gray-200/50 whitespace-nowrap">
                                Laporan
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-r border-gray-200/50 whitespace-nowrap">
                                Pelapor
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-r border-gray-200/50 whitespace-nowrap">
                                Status
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-r border-gray-200/50 whitespace-nowrap">
                                Lokasi
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider whitespace-nowrap">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200/50">
                        @foreach($reports as $index => $report)
                        <tr class="hover:bg-blue-50/30 transition-colors duration-150">
                            <td class="px-4 py-3 whitespace-nowrap border-r border-gray-100">
                                <div class="flex items-center">
                                    <div class="w-7 h-7 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center shadow-sm">
                                        <span class="text-white text-xs font-bold">{{ $index + 1 }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap border-r border-gray-100">
                                <div class="flex items-center">
                                    <div class="bg-blue-100/80 p-1.5 rounded-lg mr-3 shadow-sm">
                                        <i class="fas fa-file-alt text-blue-600 text-xs"></i>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="text-sm font-medium text-gray-900 truncate max-w-[180px]">{{ Str::limit($report->title, 35) }}</div>
                                        <div class="text-xs text-gray-500 mt-0.5">
                                            <span class="category-badge-small @if($report->category == 'Infrastruktur') category-infrastruktur
                                                @elseif($report->category == 'Lingkungan') category-lingkungan
                                                @elseif($report->category == 'Keamanan') category-keamanan
                                                @elseif($report->category == 'Kesehatan') category-kesehatan
                                                @else category-lainnya
                                                @endif">
                                                <i class="fas @if($report->category == 'Infrastruktur') fa-road 
                                                    @elseif($report->category == 'Lingkungan') fa-leaf 
                                                    @elseif($report->category == 'Keamanan') fa-shield-alt 
                                                    @elseif($report->category == 'Kesehatan') fa-heart 
                                                    @else fa-tag @endif mr-1"></i>
                                                {{ $report->category }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap border-r border-gray-100">
                                <div class="flex items-center">
                                    <div class="bg-purple-100/80 p-1.5 rounded-lg mr-3 shadow-sm">
                                        <i class="fas fa-user text-purple-600 text-xs"></i>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="text-sm font-medium text-gray-900 truncate max-w-[120px]">{{ $report->userProfile->full_name ?? 'N/A' }}</div>
                                        <div class="text-xs text-gray-500 truncate max-w-[120px]">{{ $report->user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap border-r border-gray-100">
                                <div class="flex items-center">
                                    <div class="bg-{{ $report->status == 'selesai' ? 'green' : 'yellow' }}-100/80 p-1.5 rounded-lg mr-3 shadow-sm">
                                        <i class="fas fa-{{ $report->status == 'selesai' ? 'check-circle' : 'clock' }} text-{{ $report->status == 'selesai' ? 'green' : 'yellow' }}-600 text-xs"></i>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                            @if($report->status == 'selesai') bg-green-100 text-green-800
                                            @else bg-yellow-100 text-yellow-800 @endif">
                                            {{ $report->status == 'selesai' ? 'Selesai' : 'Menunggu' }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap border-r border-gray-100">
                                <div class="flex items-center">
                                    <div class="bg-orange-100/80 p-1.5 rounded-lg mr-3 shadow-sm">
                                        <i class="fas fa-map-marker-alt text-orange-600 text-xs"></i>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="text-sm font-medium text-gray-900 truncate max-w-[130px]">{{ Str::limit($report->location, 22) }}</div>
                                        <div class="text-xs text-gray-500 truncate max-w-[130px]">{{ Str::limit($report->address, 25) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="flex items-center gap-1.5">
                                    <!-- Tombol Lihat Detail -->
                                    <a href="{{ route('admin.reports.show', $report->id) }}" 
                                       class="inline-flex items-center px-2.5 py-1.5 bg-gradient-to-r from-blue-500 to-blue-600 text-white text-xs font-medium rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all duration-200 shadow-sm hover:shadow-md">
                                        <i class="fas fa-eye mr-1"></i> Detail                 
                                    </a>                                    
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <!-- State kosong yang lebih kompak -->
        <div class="text-center py-10">
            <div class="bg-gradient-to-br from-gray-50/80 to-blue-50/80 rounded-2xl p-6 max-w-md mx-auto border border-gray-200/70 shadow-sm backdrop-blur-sm">
                <div class="w-14 h-14 bg-blue-100/80 rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm">
                    <i class="fas fa-inbox text-blue-500 text-xl"></i>
                </div>
                <h3 class="text-base font-semibold text-gray-800 mb-2">Tidak Ada Laporan</h3>
                <p class="text-gray-600 text-xs">Belum ada laporan yang dibuat oleh pengguna.</p>
            </div>
        </div>
    @endif
</div>

@if($reports->count() > 0)
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Inisialisasi peta dengan scroll wheel zoom dinonaktifkan
        var map = L.map('map', {
            scrollWheelZoom: false,
            doubleClickZoom: false,
            zoomControl: true,
            dragging: true,
            tap: false
        }).setView([-6.2, 106.8], 10);

        // Tambahkan tile OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        // Cegah zoom dengan scroll wheel
        map.on('wheel', function (e) {
            e.originalEvent.preventDefault();
        });

        // Cegah zoom dengan double click
        map.on('dblclick', function (e) {
            e.originalEvent.preventDefault();
        });

        // Array untuk menyimpan lokasi laporan
        var reportLocations = [
            @foreach($reports as $report)
            {
                id: {{ $report->id }},
                title: "{{ addslashes($report->title) }}",
                description: "{{ addslashes($report->description) }}",
                location: "{{ addslashes($report->location) }}",
                address: "{{ addslashes($report->address ?? '') }}",
                category: "{{ $report->category }}",
                status: "{{ $report->status }}",
                date: "{{ $report->created_at->format('d M Y') }}",
                time: "{{ $report->created_at->format('H:i') }}",
                full_name: "{{ addslashes($report->userProfile->full_name ?? 'Tidak tersedia') }}",
                locationName: "{{ addslashes($report->location) }}"
            },
            @endforeach
        ];

        // Warna berbeda untuk setiap kategori dan status
        const categoryColors = {
            'Infrastruktur': '#3B82F6',
            'Lingkungan': '#10B981', 
            'Keamanan': '#EF4444',
            'Kesehatan': '#8B5CF6',
            'Lainnya': '#6B7280'
        };

        // Variabel global untuk markers
        let markers = [];

        // Fungsi untuk mendapatkan warna marker berdasarkan status dan kategori
        function getMarkerColor(report) {
            // Jika status selesai, gunakan warna hijau
            if (report.status === 'selesai') {
                return '#10B981'; // Green color for completed reports
            }
            // Jika status menunggu, gunakan warna berdasarkan kategori
            return categoryColors[report.category] || '#3B82F6';
        }

        // Fungsi untuk mendapatkan ikon berdasarkan status
        function getMarkerIcon(report) {
            const color = getMarkerColor(report);
            const iconClass = report.status === 'selesai' ? 'fa-check-circle' : 'fa-exclamation-circle';
            
            return L.divIcon({
                className: 'modern-marker',
                html: `
                    <div class="modern-pin" style="--pin-color: ${color}">
                        <div class="pin-shape">
                            <div class="pin-top"></div>
                            <div class="pin-body">
                                <i class="fas ${iconClass}"></i>
                            </div>
                            <div class="pin-shadow"></div>
                        </div>
                        <div class="pulse-ring"></div>
                    </div>
                `,
                iconSize: [28, 38],
                iconAnchor: [14, 38]
            });
        }

        // Fungsi untuk geocode nama lokasi ke koordinat
        function geocodeLocation(locationName, report) {
            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(locationName)}&limit=1`)
                .then(response => response.json())
                .then(data => {
                    if (data && data.length > 0) {
                        var lat = parseFloat(data[0].lat);
                        var lng = parseFloat(data[0].lon);
                        addMarkerToMap(lat, lng, report);
                    } else {
                        addMarkerToMap(-6.2 + (Math.random() - 0.5) * 0.2, 106.8 + (Math.random() - 0.5) * 0.2, report);
                    }
                })
                .catch(error => {
                    addMarkerToMap(-6.2 + (Math.random() - 0.5) * 0.2, 106.8 + (Math.random() - 0.5) * 0.2, report);
                });
        }

        // Fungsi untuk menambahkan marker modern ke peta
        function addMarkerToMap(lat, lng, report) {
            var marker = L.marker([lat, lng], {icon: getMarkerIcon(report)}).addTo(map);
            
            // Konten popup yang lebih modern
            var popupContent = `
<div class="modern-popup">
    <div class="popup-content">
        <!-- Header dengan warna solid -->
        <div class="popup-header">
            <div class="header-icon">
                <i class="fas fa-${report.status === 'selesai' ? 'check-circle' : 'clock'}"></i>
            </div>
            <div class="header-text">
                <h3 class="popup-title">${report.title}</h3>
                <div class="status-badge ${report.status === 'selesai' ? 'status-completed' : 'status-pending'}">
                    ${report.status === 'selesai' ? 'Selesai' : 'Menunggu'}
                </div>
            </div>
        </div>

        <!-- Informasi utama dalam grid yang lebih rapi -->
        <div class="info-grid">
            <!-- Baris 1: Pelapor dan Kategori -->
            <div class="info-row">
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="info-content">
                        <label>Pelapor</label>
                        <span class="info-text">${report.full_name}</span>
                    </div>
                </div>
            </div>

            <!-- Baris 2: Lokasi -->
            <div class="info-row">
                <div class="info-item full-width">
                    <div class="info-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="info-content">
                        <label>Lokasi</label>
                        <span class="info-text">${report.address || report.location}</span>
                    </div>
                </div>
            </div>

            <!-- Baris 3: Deskripsi -->
            <div class="info-row">
                <div class="info-item full-width">
                    <div class="info-icon">
                        <i class="fas fa-align-left"></i>
                    </div>
                    <div class="info-content">
                        <label>Deskripsi</label>
                        <p class="description-text">${report.description || 'Tidak ada deskripsi'}</p>
                    </div>
                </div>
            </div>

            <div class="info-row">
                <div class="info-item full-width">
                    <div class="info-icon">
                        <i class="fas fa-tag"></i>
                    </div>
                    <div class="info-content">
                        <label>Kateogri</label>
                        <span class="info-text">${report.category}</span>
                    </div>
                </div>
            </div>                           

        <!-- Tombol Aksi -->
        <div class="popup-actions">
            <a href="/admin/reports/${report.id}" class="action-btn view-detail">
                <i class="fas fa-eye"></i>
                Lihat Detail Lengkap
            </a>
        </div>
    </div>
</div>`;
            
            marker.bindPopup(popupContent, {
                maxWidth: 350,
                className: 'modern-popup-wrapper'
            });

            // Simpan data report ke marker untuk referensi nanti
            marker.reportData = report;
            
            markers.push(marker);
            
            if (markers.length === reportLocations.length) {
                var group = new L.featureGroup(markers);
                map.fitBounds(group.getBounds().pad(0.1));
            }
        }

        // Fungsi untuk memperbarui warna marker berdasarkan status
        function updateMarkerColor(reportId, newStatus) {
            markers.forEach(marker => {
                if (marker.reportData && marker.reportData.id === reportId) {
                    // Update data status
                    marker.reportData.status = newStatus;
                    
                    // Buat ikon baru dengan warna yang diperbarui
                    const newIcon = getMarkerIcon(marker.reportData);
                    
                    // Set ikon baru ke marker
                    marker.setIcon(newIcon);
                }
            });
        }

        // Fungsi untuk menghapus laporan dari popup
        window.deleteReport = function(reportId) {
            if (confirm('Apakah Anda yakin ingin menghapus laporan ini?')) {
                fetch(`/admin/reports/${reportId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                }).then(response => {
                    if (response.ok) {
                        location.reload();
                    } else {
                        alert('Gagal menghapus laporan');
                    }
                });
            }
        };

        // Fungsi global untuk update status (bisa dipanggil dari luar)
        window.updateReportStatus = function(reportId, newStatus) {
            updateMarkerColor(reportId, newStatus);
        };

        // Geocode semua lokasi laporan
        reportLocations.forEach(function(report) {
            geocodeLocation(report.locationName, report);
        });

        // Tambahkan indikator loading
        var loadingControl = L.control({position: 'topright'});
        loadingControl.onAdd = function(map) {
            var div = L.DomUtil.create('div', 'loading-control');
            div.innerHTML = `
                <div class="loading-indicator">
                    <div class="spinner"></div>
                    <span>Memuat peta...</span>
                </div>
            `;
            return div;
        };
        loadingControl.addTo(map);

        setTimeout(function() {
            map.removeControl(loadingControl);
        }, 3000);

    });
</script>

<style>
    #map {
        height: 500px;
        width: 100%;
        border-radius: 10px;
        z-index: 1;
    }
    
    /* Category Badge Styles */
    .category-badge-small {
        display: inline-flex;
        align-items: center;
        padding: 2px 8px;
        border-radius: 10px;
        font-size: 9px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.2px;
        transition: all 0.3s ease;
        border: 1px solid transparent;
    }
    
    .category-infrastruktur {
        background: linear-gradient(135deg, #3B82F6, #1D4ED8);
        color: white;
        box-shadow: 0 1px 4px rgba(59, 130, 246, 0.3);
    }
    
    .category-lingkungan {
        background: linear-gradient(135deg, #10B981, #047857);
        color: white;
        box-shadow: 0 1px 4px rgba(16, 185, 129, 0.3);
    }
    
    .category-keamanan {
        background: linear-gradient(135deg, #EF4444, #DC2626);
        color: white;
        box-shadow: 0 1px 4px rgba(239, 68, 68, 0.3);
    }
    
    .category-kesehatan {
        background: linear-gradient(135deg, #8B5CF6, #7C3AED);
        color: white;
        box-shadow: 0 1px 4px rgba(139, 92, 246, 0.3);
    }
    
    .category-lainnya {
        background: linear-gradient(135deg, #6B7280, #4B5563);
        color: white;
        box-shadow: 0 1px 4px rgba(107, 114, 128, 0.3);
    }
    
    /* Modern Marker Styles */
    .modern-marker {
        background: transparent;
        border: none;
    }
    
    .modern-pin {
        position: relative;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .modern-pin:hover {
        transform: translateY(-2px);
    }
    
    .pin-shape {
        position: relative;
        z-index: 2;
    }
    
    .pin-top {
        width: 6px;
        height: 6px;
        background: var(--pin-color);
        border-radius: 50%;
        margin: 0 auto 2px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }
    
    .pin-body {
        width: 28px;
        height: 28px;
        background: var(--pin-color);
        border-radius: 50% 50% 50% 0;
        transform: rotate(-45deg);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        transition: all 0.3s ease;
    }
    
    .pin-body i {
        color: white;
        font-size: 11px;
        transform: rotate(45deg);
    }
    
    .pin-shadow {
        width: 20px;
        height: 6px;
        background: rgba(0,0,0,0.2);
        border-radius: 50%;
        margin: 4px auto 0;
        filter: blur(2px);
    }
    
    .pulse-ring {
        position: absolute;
        top: -8px;
        left: -8px;
        width: 44px;
        height: 44px;
        border: 2px solid var(--pin-color);
        border-radius: 50%;
        animation: pulse-ring 2s infinite;
        opacity: 0;
        z-index: 1;
    }
    
    @keyframes pulse-ring {
        0% {
            transform: scale(0.8);
            opacity: 0.8;
        }
        100% {
            transform: scale(1.5);
            opacity: 0;
        }
    }
    
    /* Modern Popup Styles */
/* Modern Popup Styles - DIKECILKAN DAN WARNA SOLID */
.modern-popup-wrapper .leaflet-popup-content-wrapper {
    background: transparent;
    box-shadow: 0 12px 40px rgba(0,0,0,0.12);
    border-radius: 12px;
    overflow: hidden;
    border: none;
}

.modern-popup-wrapper .leaflet-popup-content {
    margin: 0;
    padding: 0;
    width: 320px !important; /* Dikecilkan dari 350px */
}

.modern-popup {
    background: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid #e5e7eb;
    position: relative;
}

.modern-popup::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: #3b82f6; /* Warna solid biru seperti button */
    z-index: 1;
}

.popup-content {
    padding: 0;
}

/* Header Popup - WARNA SOLID */
.popup-header {
    background: #3b82f6; /* Warna solid biru seperti button */
    padding: 16px; /* Dikecilkan dari 20px */
    color: white;
    display: flex;
    align-items: flex-start;
    gap: 10px; /* Dikecilkan dari 12px */
    position: relative;
    overflow: hidden;
}

.header-icon {
    width: 36px; /* Dikecilkan dari 40px */
    height: 36px; /* Dikecilkan dari 40px */
    background: rgba(255,255,255,0.2);
    border-radius: 10px; /* Dikecilkan dari 12px */
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid rgba(255,255,255,0.3);
    flex-shrink: 0;
}

.header-icon i {
    font-size: 16px; /* Dikecilkan dari 18px */
    color: white;
}

.header-text {
    flex: 1;
    min-width: 0;
}

.popup-title {
    font-size: 15px; /* Dikecilkan dari 16px */
    font-weight: 700;
    margin: 0 0 6px 0; /* Dikecilkan dari 8px */
    line-height: 1.3;
    color: white;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    padding: 3px 8px; /* Dikecilkan dari 4px 10px */
    border-radius: 16px; /* Dikecilkan dari 20px */
    font-size: 10px; /* Dikecilkan dari 11px */
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.4px; /* Dikecilkan dari 0.5px */
    background: rgba(255,255,255,0.2);
    border: 1px solid rgba(255,255,255,0.3);
}

.status-completed {
    background: rgba(16, 185, 129, 0.9);
    color: white;
}

.status-pending {
    background: rgba(245, 158, 11, 0.9);
    color: white;
}

/* Info Grid - DIKECILKAN */
.info-grid {
    padding: 16px; /* Dikecilkan dari 20px */
}

.info-row {
    display: flex;
    gap: 10px; /* Dikecilkan dari 12px */
    margin-bottom: 14px; /* Dikecilkan dari 16px */
}

.info-row:last-child {
    margin-bottom: 0;
}

.info-item {
    flex: 1;
    display: flex;
    align-items: flex-start;
    gap: 8px; /* Dikecilkan dari 10px */
}

.info-item.full-width {
    flex: 1 1 100%;
}

.info-icon {
    width: 28px; /* Dikecilkan dari 32px */
    height: 28px; /* Dikecilkan dari 32px */
    background: #3b82f6; /* Warna solid biru seperti button */
    border-radius: 6px; /* Dikecilkan dari 8px */
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    margin-top: 1px; /* Dikecilkan dari 2px */
}

.info-icon i {
    color: white;
    font-size: 12px; /* Dikecilkan dari 14px */
}

.info-content {
    flex: 1;
    min-width: 0;
}

.info-content label {
    display: block;
    font-size: 10px; /* Dikecilkan dari 11px */
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.4px; /* Dikecilkan dari 0.5px */
    margin-bottom: 3px; /* Dikecilkan dari 4px */
}

.info-text {
    display: block;
    font-size: 12px; /* Dikecilkan dari 13px */
    font-weight: 500;
    color: #1e293b;
    line-height: 1.4;
}

.category-tag {
    display: inline-flex;
    align-items: center;
    padding: 3px 6px; /* Dikecilkan dari 4px 8px */
    border-radius: 5px; /* Dikecilkan dari 6px */
    font-size: 10px; /* Dikecilkan dari 11px */
    font-weight: 600;
    color: white;
    text-transform: uppercase;
    letter-spacing: 0.2px; /* Dikecilkan dari 0.3px */
}

.category-infrastruktur {
    background: #3B82F6; /* Warna solid */
}

.category-lingkungan {
    background: #10B981; /* Warna solid */
}

.category-keamanan {
    background: #EF4444; /* Warna solid */
}

.category-kesehatan {
    background: #8B5CF6; /* Warna solid */
}

.category-lainnya {
    background: #6B7280; /* Warna solid */
}

.description-text {
    font-size: 12px; /* Dikecilkan dari 13px */
    color: #475569;
    line-height: 1.4; /* Dikecilkan dari 1.5 */
    margin: 0;
    background: #f8fafc;
    padding: 6px; /* Dikecilkan dari 8px */
    border-radius: 5px; /* Dikecilkan dari 6px */
    border-left: 2px solid #3b82f6; /* Dikecilkan dari 3px */
}

/* Tombol Aksi - DIKECILKAN */
.popup-actions {
    padding: 12px 16px 16px; /* Dikecilkan dari 16px 20px 20px */
    border-top: 1px solid #e2e8f0;
    background: #f8fafc;
}

.action-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    padding: 10px 14px; /* Dikecilkan dari 12px 16px */
    background: #3b82f6; /* Warna solid seperti button di tabel */
    color: white !important;
    text-decoration: none;
    border-radius: 8px; /* Dikecilkan dari 10px */
    font-size: 12px; /* Dikecilkan dari 13px */
    font-weight: 600;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3); /* Dikecilkan dari 4px 12px */
}

.action-btn:hover {
    background: #2563eb; /* Warna solid untuk hover */
    transform: translateY(-1px); /* Dikecilkan dari -2px */
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4); /* Dikecilkan dari 6px 20px */
    color: white;
}

.action-btn i {
    margin-right: 6px; /* Dikecilkan dari 8px */
    font-size: 12px; /* Dikecilkan dari 14px */
}
    
    /* Loading Indicator */
    .loading-indicator {
        background: white;
        padding: 10px 12px;
        border-radius: 6px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        font-weight: 500;
        color: #4B5563;
    }
    
    .spinner {
        width: 14px;
        height: 14px;
        border: 2px solid #E5E7EB;
        border-top: 2px solid #3B82F6;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    /* Zoom Controls */
    .leaflet-control-zoom {
        border: none !important;
        border-radius: 10px !important;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
    }
    
    .leaflet-control-zoom a {
        background: white !important;
        color: #6B7280 !important;
        border: none !important;
        font-size: 14px !important;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    
    .leaflet-control-zoom a:hover {
        background: #F3F4F6 !important;
        color: #374151 !important;
    }
    
    .leaflet-control-zoom a:first-child {
        border-bottom: 1px solid #F3F4F6 !important;
    }
</style>
@endif
@endsection