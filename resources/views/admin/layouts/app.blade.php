<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Panel Admin - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        /* Sidebar Styles */
        .sidebar-link {
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }
        .sidebar-link:hover {
            background-color: rgba(255, 255, 255, 0.05);
        }
        .sidebar-link.active {
            background-color: rgba(255, 255, 255, 0.1);
        }
        .sidebar-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 3px;
            background-color: #60a5fa;
        }
        
        /* Mobile Menu */
        .mobile-menu-open {
            transform: translateX(0);
        }
        .mobile-menu-closed {
            transform: translateX(-100%);
        }
        
        /* Card Styles */
        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 4px -1px rgba(0, 0, 0, 0.05), 0 1px 2px -1px rgba(0, 0, 0, 0.03);
            transition: all 0.2s ease;
        }
        .card:hover {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.08), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
        }
        
        /* Gradients */
        .gradient-bg {
            background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);
        }
        .user-avatar {
            background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%);
        }
        .header-gradient {
            background: linear-gradient(90deg, #ffffff 0%, #f8fafc 100%);
        }
        
        /* Dropdown */
        .dropdown-menu {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
            border: 1px solid #f1f5f9;
            animation: fadeIn 0.15s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-5px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.2s ease;
        }
        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        .modal-content {
            background: white;
            border-radius: 12px;
            width: 90%;
            max-width: 400px;
            transform: scale(0.95);
            opacity: 0;
            transition: all 0.2s ease;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .modal-overlay.active .modal-content {
            transform: scale(1);
            opacity: 1;
        }
        
        /* Status Indicator */
        .status-indicator {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 6px;
        }
        .status-online {
            background-color: #10b981;
        }
        
        /* Burger Animation - Hanya aktif saat ditekan */
        .burger-line {
            width: 20px;
            height: 2px;
            background-color: #1e3a8a; /* Warna biru gelap */
            margin: 4px 0;
            transition: all 0.3s ease;
        }
        
        /* State ketika burger aktif (menu terbuka) */
        .burger-active .burger-line:nth-child(1) {
            transform: rotate(45deg) translate(5px, 5px);
        }
        .burger-active .burger-line:nth-child(2) {
            opacity: 0;
        }
        .burger-active .burger-line:nth-child(3) {
            transform: rotate(-45deg) translate(7px, -6px);
        }
        
        /* Sidebar Collapse Effect - PERUBAHAN UTAMA DI SINI */
        .sidebar-collapsed {
            width: 64px !important; /* Lebar sidebar saat dikecilkan, cukup untuk ikon */
        }
        .sidebar-collapsed .sidebar-text {
            display: none !important;
        }
        .sidebar-collapsed .sidebar-brand {
            justify-content: center !important;
            padding-right: 8px !important; /* Tambah padding kanan untuk memberi ruang pada tombol collapse */
        }
        .sidebar-collapsed .sidebar-brand-text {
            display: none !important;
        }
        .sidebar-collapsed .user-info {
            flex-direction: column !important;
            align-items: center !important;
        }
        .sidebar-collapsed .user-name {
            display: none !important;
        }
        .sidebar-collapsed .user-status {
            display: none !important;
        }
        .sidebar-collapsed .nav-link {
            justify-content: center !important;
            padding-left: 0.75rem !important;
            padding-right: 0.75rem !important;
        }
        .sidebar-collapsed .nav-icon {
            margin-right: 0 !important;
            transform: scale(1.1);
        }
        .sidebar-collapsed .sidebar-footer {
            display: none !important;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar-desktop {
                display: none;
            }
        }
        @media (max-width: 640px) {
            .header-title {
                font-size: 1rem;
            }
            .header-subtitle {
                font-size: 0.75rem;
            }
        }
        
        /* Smooth Transition */
        .sidebar-desktop {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        /* Collapse Button - PERUBAHAN UTAMA DI SINI */
        .collapse-btn {
            position: absolute;
            right: -12px; /* Pindahkan tombol ke luar sidebar */
            top: 50%;
            transform: translateY(-50%);
            background: #1e40af; /* Warna sama dengan sidebar */
            border: 2px solid white; /* Tambah border putih untuk kontras */
            width: 24px; /* Ukuran tombol */
            height: 24px; /* Ukuran tombol */
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 30; /* Z-index tinggi untuk memastikan tombol selalu di atas */
            transition: all 0.2s ease;
            border-radius: 50%; /* Bentuk bulat */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2); /* Tambah shadow */
        }
        .collapse-btn:hover {
            opacity: 0.9;
            background: #1e3a8a; /* Hover effect */
        }
        .collapse-btn i {
            color: white;
            font-size: 12px; /* Ukuran ikon yang lebih kecil */
            transition: all 0.3s ease;
        }
        
        /* Tambahkan padding khusus untuk sidebar yang dikecilkan */
        .sidebar-collapsed .sidebar-brand {
            padding-right: 8px !important; /* Pastikan ada ruang untuk tombol collapse */
        }
        
        /* Overlay untuk mobile menu */
        .overlay-active {
            opacity: 1;
            visibility: visible;
        }
        .overlay-inactive {
            opacity: 0;
            visibility: hidden;
        }
        
        /* Button Styles */
        .btn-primary {
            background-color: #3b82f6;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .btn-primary:hover {
            background-color: #2563eb;
        }
        .btn-danger {
            background-color: #ef4444;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .btn-danger:hover {
            background-color: #dc2626;
        }
        .btn-secondary {
            background-color: #f1f5f9;
            color: #475569;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .btn-secondary:hover {
            background-color: #e2e8f0;
        }
    </style>
</head>
<body class="bg-gray-50 text-sm">
    <!-- Tombol Menu Mobile -->
    <div class="lg:hidden fixed top-3 left-3 z-50">
        <button id="mobileMenuToggle" class="bg-blue-800 text-white p-2.5 rounded-lg shadow-md transition-all duration-200">
            <div class="burger-icon">
                <div class="burger-line"></div>
                <div class="burger-line"></div>
                <div class="burger-line"></div>
            </div>
        </button>
    </div>

    <!-- Overlay Sidebar Mobile -->
    <div id="mobileOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-30 overlay-inactive transition-all duration-200"></div>

    <!-- Modal Konfirmasi Logout -->
    <div id="logoutModal" class="modal-overlay">
        <div class="modal-content">
            <div class="p-5">
                <!-- Modal Header -->
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center mr-3">
                        <i class="fas fa-sign-out-alt text-red-600 text-sm"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-semibold text-gray-900">Konfirmasi Keluar</h3>
                        <p class="text-xs text-gray-600 mt-0.5">Anda yakin ingin keluar dari sistem?</p>
                    </div>
                </div>

                <!-- Modal Body -->
                <div class="mb-5">
                    <div class="flex items-start p-3 bg-amber-50 rounded-lg border border-amber-100">
                        <i class="fas fa-exclamation-triangle text-amber-500 text-sm mt-0.5 mr-2"></i>
                        <p class="text-xs text-amber-800">Pastikan semua perubahan telah disimpan sebelum keluar dari sistem.</p>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="flex justify-end space-x-2">
                    <button id="cancelLogout" class="btn-secondary px-4 py-2 text-sm">
                        Batal
                    </button>
                    <form method="POST" action="{{ route('admin.logout') }}" id="logoutForm" class="inline">
                        @csrf
                        <button type="submit" class="btn-danger px-4 py-2 text-sm flex items-center">
                            <i class="fas fa-sign-out-alt mr-1.5 text-xs"></i>
                            Ya, Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="flex min-h-screen">
        <!-- Sidebar Desktop -->
        <div id="desktopSidebar" class="sidebar-desktop gradient-bg text-white w-56 min-h-screen flex flex-col z-20 shadow-lg relative">
            <!-- Collapse Button - Pindah ke dalam header sidebar -->
            <div class="p-4 flex items-center justify-between border-b border-blue-700 sidebar-brand relative">
                <div class="flex items-center">
                    <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center shadow-sm">
                        <!-- KODE BARU -->
                        <img src="{{ asset('logo.jpg') }}" alt="Logo" class="w-8 h-8 rounded-lg object-cover shadow-sm bg-white/10">
                    </div>
                    <h1 class="text-base font-bold ml-2.5 sidebar-brand-text">DLH KOTA PALU</h1>
                </div>
                <button id="collapseBtn" class="collapse-btn" title="Toggle Sidebar">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            
            <!-- Info Pengguna -->
            <div class="p-3 border-b border-blue-700 flex items-center user-info">
                <div class="w-10 h-10 rounded-full user-avatar flex items-center justify-center shadow-sm">
                    <!-- KODE BARU -->
                    <img src="{{ asset('logo.jpg') }}" alt="Admin" class="w-10 h-10 rounded-full object-cover border-2 border-blue-400/30 shadow-sm">
                </div>
                <div class="ml-2.5">
                    <p class="font-medium text-sm user-name">{{ Auth::guard('admin')->user()->name }}</p>
                    <div class="flex items-center mt-0.5 user-status">                       
                        <p class="text-xs text-blue-200">Admin</p>
                    </div>
                </div>
            </div>
            
            <!-- Navigasi -->
            <nav class="mt-3 flex-1 px-1.5 space-y-0.5">
                <a href="{{ route('admin.dashboard') }}" 
                   class="sidebar-link nav-link block py-2.5 px-3 rounded-lg flex items-center {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt text-xs w-5 text-center nav-icon"></i>
                    <span class="ml-2.5 font-medium text-sm sidebar-text">Beranda</span>
                </a>
                
                <a href="{{ route('admin.reports.index') }}" 
                   class="sidebar-link nav-link block py-2.5 px-3 rounded-lg flex items-center {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <i class="fas fa-flag text-xs w-5 text-center nav-icon"></i>
                    <span class="ml-2.5 font-medium text-sm sidebar-text">Laporan</span>
                </a>
                
                <a href="{{ route('admin.profiles.index') }}" 
                   class="sidebar-link nav-link block py-2.5 px-3 rounded-lg flex items-center {{ request()->routeIs('admin.profiles.*') ? 'active' : '' }}">
                    <i class="fas fa-users text-xs w-5 text-center nav-icon"></i>
                    <span class="ml-2.5 font-medium text-sm sidebar-text">Akun Pengguna</span>
                </a>

                <a href="{{ route('admin.valid-niks.index') }}" 
                   class="sidebar-link nav-link block py-2.5 px-3 rounded-lg flex items-center {{ request()->routeIs('admin.valid-niks.*') ? 'active' : '' }}">
                    <i class="fas fa-id-card text-xs w-5 text-center nav-icon"></i>
                    <span class="ml-2.5 font-medium text-sm sidebar-text">Data Penduduk</span>
                </a>
            </nav>
            
            <!-- Footer Sidebar -->
            <div class="p-3 border-t border-blue-700 text-xs text-blue-300 sidebar-footer">
                <p>© 2024 Dinas Lingkungan Hidup Kota Palu</p>
            </div>
        </div>

        <!-- Sidebar Mobile -->
        <div id="mobileSidebar" class="fixed inset-y-0 left-0 z-40 gradient-bg text-white w-56 min-h-screen flex flex-col transition-all duration-200 mobile-menu-closed lg:hidden shadow-xl">
            <div class="p-4 flex items-center justify-between border-b border-blue-700">
                <div class="flex items-center">
                    <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center shadow-sm">
                        <i class="fas fa-cogs text-sm"></i>
                    </div>
                    <h1 class="text-base font-bold ml-2.5">Panel Admin</h1>
                </div>
                <button id="mobileClose" class="text-white hover:text-blue-200 transition-colors duration-150 p-1 rounded hover:bg-blue-700 w-7 h-7 flex items-center justify-center">
                    <i class="fas fa-times text-xs"></i>
                </button>
            </div>
            
            <!-- Info Pengguna -->
            <div class="p-3 border-b border-blue-700 flex items-center">
                <div class="w-10 h-10 rounded-full user-avatar flex items-center justify-center shadow-sm">
                    <i class="fas fa-user text-white text-sm"></i>
                </div>
                <div class="ml-2.5">
                    <p class="font-medium text-sm">{{ Auth::guard('admin')->user()->name }}</p>
                    <div class="flex items-center mt-0.5">
                        <span class="status-indicator status-online"></span>
                        <p class="text-xs text-blue-200">Administrator</p>
                    </div>
                </div>
            </div>
            
            <!-- Navigasi -->
            <nav class="mt-3 flex-1 px-1.5 space-y-0.5">
                <a href="{{ route('admin.dashboard') }}" 
                   onclick="closeMobileMenu()"
                   class="sidebar-link block py-2.5 px-3 rounded-lg flex items-center {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt text-xs w-5 text-center"></i>
                    <span class="ml-2.5 font-medium text-sm">Beranda</span>
                </a>
                
                <a href="{{ route('admin.reports.index') }}" 
                   onclick="closeMobileMenu()"
                   class="sidebar-link block py-2.5 px-3 rounded-lg flex items-center {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <i class="fas fa-flag text-xs w-5 text-center"></i>
                    <span class="ml-2.5 font-medium text-sm">Laporan</span>
                </a>
                
                <a href="{{ route('admin.profiles.index') }}" 
                   onclick="closeMobileMenu()"
                   class="sidebar-link block py-2.5 px-3 rounded-lg flex items-center {{ request()->routeIs('admin.profiles.*') ? 'active' : '' }}">
                    <i class="fas fa-users text-xs w-5 text-center"></i>
                    <span class="ml-2.5 font-medium text-sm">Akun Pengguna</span>
                </a>

                <a href="{{ route('admin.valid-niks.index') }}" 
                   onclick="closeMobileMenu()"
                   class="sidebar-link block py-2.5 px-3 rounded-lg flex items-center {{ request()->routeIs('admin.valid-niks.*') ? 'active' : '' }}">
                    <i class="fas fa-id-card text-xs w-5 text-center"></i>
                    <span class="ml-2.5 font-medium text-sm">Data Penduduk</span>
                </a>
            </nav>
            
            <!-- Footer Sidebar -->
            <div class="p-3 border-t border-blue-700 text-xs text-blue-300">
                <p>© 2024 Panel Admin v2.0</p>
            </div>
        </div>

        <!-- Konten Utama -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Header -->
            <header class="header-gradient shadow-sm border-b border-gray-200">
                <div class="flex justify-between items-center px-4 py-3 sm:px-5">
                    <div>
                        <h2 class="text-base font-semibold text-gray-800 header-title">@yield('title')</h2>
                        <p class="text-xs text-gray-500 mt-0.5 header-subtitle">Selamat datang, {{ Auth::guard('admin')->user()->name }}</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <!-- Menu Pengguna -->
                        <div class="relative">
                            <button id="userMenuButton" class="flex items-center space-x-1.5 focus:outline-none bg-gray-50 hover:bg-gray-100 rounded-lg py-1.5 px-2.5 transition-colors duration-150">
                                <div class="w-7 h-7 rounded-full user-avatar flex items-center justify-center text-white shadow-xs">
                                    <!-- KODE BARU -->
                                    <img src="{{ asset('logo.jpg') }}" alt="Admin" class="w-7 h-7 rounded-full object-cover">
                                </div>
                                <span class="hidden sm:block text-gray-700 font-medium text-sm">{{ Str::limit(Auth::guard('admin')->user()->name, 15) }}</span>
                                <i class="fas fa-chevron-down text-gray-500 text-xs"></i>
                            </button>
                            
                            <!-- Menu Dropdown -->
                            <div id="userDropdown" class="absolute right-0 mt-1.5 w-40 bg-white rounded-lg dropdown-menu py-1.5 z-10 hidden">
                                <button type="button" id="logoutButton" class="block w-full text-left px-3 py-2 text-xs text-red-600 hover:bg-gray-50 transition-colors duration-150 flex items-center">
                                    <i class="fas fa-sign-out-alt text-xs mr-2"></i>Keluar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Konten -->
            <main class="flex-1 p-4 sm:p-5 overflow-auto bg-gradient-to-br from-gray-50 to-blue-50/20">
                <!-- Breadcrumb -->
                <div class="mb-4">
                    <nav class="flex" aria-label="Breadcrumb">
                        <ol class="inline-flex items-center space-x-1 md:space-x-2">
                            <li class="inline-flex items-center">
                                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center text-xs font-medium text-gray-700 hover:text-blue-600 transition-colors duration-150">
                                    <i class="fas fa-home text-xs mr-1.5"></i>
                                    Beranda
                                </a>
                            </li>
                            <li aria-current="page">
                                <div class="flex items-center">
                                    <i class="fas fa-chevron-right text-gray-300 mx-1 text-xs"></i>
                                    <span class="ml-1 text-xs font-medium text-gray-500">@yield('title')</span>
                                </div>
                            </li>
                        </ol>
                    </nav>
                </div>

                <!-- Pesan Alert -->
                @if(session('success'))
                    <div class="card p-3 mb-4 border-l-3 border-green-500 bg-gradient-to-r from-green-50 to-white">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center">
                                    <i class="fas fa-check text-green-600 text-xs"></i>
                                </div>
                            </div>
                            <div class="ml-2.5">
                                <h3 class="text-xs font-medium text-green-800">Berhasil</h3>
                                <p class="text-xs text-green-700 mt-0.5">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="card p-3 mb-4 border-l-3 border-red-500 bg-gradient-to-r from-red-50 to-white">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-6 h-6 rounded-full bg-red-100 flex items-center justify-center">
                                    <i class="fas fa-exclamation text-red-600 text-xs"></i>
                                </div>
                            </div>
                            <div class="ml-2.5">
                                <h3 class="text-xs font-medium text-red-800">Terjadi Kesalahan</h3>
                                <p class="text-xs text-red-700 mt-0.5">{{ session('error') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="card p-3 mb-4 border-l-3 border-yellow-500 bg-gradient-to-r from-yellow-50 to-white">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-6 h-6 rounded-full bg-yellow-100 flex items-center justify-center">
                                    <i class="fas fa-exclamation-triangle text-yellow-600 text-xs"></i>
                                </div>
                            </div>
                            <div class="ml-2.5">
                                <h3 class="text-xs font-medium text-yellow-800">Perhatian</h3>
                                <p class="text-xs text-yellow-700 mt-0.5">{{ session('warning') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Konten Halaman -->
                <div class="card p-4 sm:p-5">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script>
        // State untuk mobile menu
        let isMobileMenuOpen = false;
        let isSidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
        
        // Fungsi utama
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuToggle = document.getElementById('mobileMenuToggle');
            const mobileSidebar = document.getElementById('mobileSidebar');
            const mobileOverlay = document.getElementById('mobileOverlay');
            const userMenuButton = document.getElementById('userMenuButton');
            const userDropdown = document.getElementById('userDropdown');
            const collapseBtn = document.getElementById('collapseBtn');
            const desktopSidebar = document.getElementById('desktopSidebar');
            const logoutButton = document.getElementById('logoutButton');
            const logoutModal = document.getElementById('logoutModal');
            const cancelLogout = document.getElementById('cancelLogout');
            
            // Initialize states
            initializeStates();
            
            // Toggle mobile menu
            if (mobileMenuToggle) {
                mobileMenuToggle.addEventListener('click', toggleMobileMenu);
            }
            
            // Toggle sidebar collapse
            if (collapseBtn) {
                collapseBtn.addEventListener('click', toggleSidebarCollapse);
            }
            
            // Toggle user dropdown
            if (userMenuButton) {
                userMenuButton.addEventListener('click', function(e) {
                    e.stopPropagation();
                    userDropdown.classList.toggle('hidden');
                });
            }
            
            // Event listeners untuk logout modal
            if (logoutButton) {
                logoutButton.addEventListener('click', function(e) {
                    e.preventDefault();
                    // Tutup dropdown user
                    userDropdown.classList.add('hidden');
                    // Tampilkan modal logout
                    showLogoutModal();
                });
            }
            
            if (cancelLogout) {
                cancelLogout.addEventListener('click', hideLogoutModal);
            }
            
            // Tutup modal saat klik overlay
            if (logoutModal) {
                logoutModal.addEventListener('click', function(e) {
                    if (e.target === logoutModal) {
                        hideLogoutModal();
                    }
                });
            }
            
            // Event listeners untuk close
            setupCloseEvents();
            
            // Keyboard shortcuts
            document.addEventListener('keydown', handleKeyboardShortcuts);
            
            // Responsive behavior
            window.addEventListener('resize', handleResize);
            
            // Auto-collapse di mobile
            if (window.innerWidth < 768 && desktopSidebar) {
                desktopSidebar.classList.add('sidebar-collapsed');
            }
        });
        
        // Initialize states
        function initializeStates() {
            const desktopSidebar = document.getElementById('desktopSidebar');
            
            // Set initial sidebar state
            if (desktopSidebar) {
                if (isSidebarCollapsed) {
                    desktopSidebar.classList.add('sidebar-collapsed');
                } else {
                    desktopSidebar.classList.remove('sidebar-collapsed');
                }
            }
            
            // Set initial mobile menu state
            updateMobileMenuState();
        }
        
        // Toggle mobile menu
        function toggleMobileMenu() {
            isMobileMenuOpen = !isMobileMenuOpen;
            updateMobileMenuState();
        }
        
        // Update mobile menu visual state
        function updateMobileMenuState() {
            const mobileSidebar = document.getElementById('mobileSidebar');
            const mobileOverlay = document.getElementById('mobileOverlay');
            const mobileMenuToggle = document.getElementById('mobileMenuToggle');
            
            if (isMobileMenuOpen) {
                // Buka menu
                mobileSidebar.classList.remove('mobile-menu-closed');
                mobileSidebar.classList.add('mobile-menu-open');
                mobileOverlay.classList.remove('overlay-inactive');
                mobileOverlay.classList.add('overlay-active');
                mobileMenuToggle.classList.add('burger-active');
                document.body.style.overflow = 'hidden'; // Prevent body scroll
            } else {
                // Tutup menu
                mobileSidebar.classList.remove('mobile-menu-open');
                mobileSidebar.classList.add('mobile-menu-closed');
                mobileOverlay.classList.remove('overlay-active');
                mobileOverlay.classList.add('overlay-inactive');
                mobileMenuToggle.classList.remove('burger-active');
                document.body.style.overflow = ''; // Restore body scroll
            }
        }
        
        // Close mobile menu
        function closeMobileMenu() {
            isMobileMenuOpen = false;
            updateMobileMenuState();
        }
        
        // Toggle sidebar collapse
        function toggleSidebarCollapse() {
            const desktopSidebar = document.getElementById('desktopSidebar');
            if (!desktopSidebar) return;
            
            isSidebarCollapsed = !isSidebarCollapsed;
            desktopSidebar.classList.toggle('sidebar-collapsed');
            
            // Hapus perubahan ikon untuk menjaga ikon tetap sama
            // Icon burger tetap sama tidak berubah saat sidebar dikecilkan/diperbesar
            
            // Save to localStorage
            localStorage.setItem('sidebarCollapsed', isSidebarCollapsed);
        }
        
        // Show logout modal
        function showLogoutModal() {
            const logoutModal = document.getElementById('logoutModal');
            if (logoutModal) {
                logoutModal.classList.add('active');
                document.body.style.overflow = 'hidden'; // Prevent scrolling
            }
        }
        
        // Hide logout modal
        function hideLogoutModal() {
            const logoutModal = document.getElementById('logoutModal');
            if (logoutModal) {
                logoutModal.classList.remove('active');
                document.body.style.overflow = ''; // Restore scrolling
            }
        }
        
        // Setup close events
        function setupCloseEvents() {
            const mobileClose = document.getElementById('mobileClose');
            const mobileOverlay = document.getElementById('mobileOverlay');
            
            // Close dengan tombol X
            if (mobileClose) {
                mobileClose.addEventListener('click', closeMobileMenu);
            }
            
            // Close dengan klik overlay
            if (mobileOverlay) {
                mobileOverlay.addEventListener('click', closeMobileMenu);
            }
            
            // Close dropdown dengan klik di luar
            document.addEventListener('click', function(event) {
                const userMenuButton = document.getElementById('userMenuButton');
                const userDropdown = document.getElementById('userDropdown');
                
                if (userMenuButton && userDropdown && 
                    !userMenuButton.contains(event.target) && 
                    !userDropdown.contains(event.target)) {
                    userDropdown.classList.add('hidden');
                }
            });
        }
        
        // Handle keyboard shortcuts
        function handleKeyboardShortcuts(e) {
            if (e.key === 'Escape') {
                // Close mobile menu
                if (isMobileMenuOpen) {
                    closeMobileMenu();
                }
                
                // Close user dropdown
                const userDropdown = document.getElementById('userDropdown');
                if (userDropdown && !userDropdown.classList.contains('hidden')) {
                    userDropdown.classList.add('hidden');
                }
                
                // Close logout modal
                const logoutModal = document.getElementById('logoutModal');
                if (logoutModal && logoutModal.classList.contains('active')) {
                    hideLogoutModal();
                }
            }
        }
        
        // Handle window resize
        function handleResize() {
            const desktopSidebar = document.getElementById('desktopSidebar');
            
            // Close mobile menu di desktop
            if (window.innerWidth >= 1024 && isMobileMenuOpen) {
                closeMobileMenu();
            }
            
            // Auto-collapse sidebar di mobile
            if (desktopSidebar) {
                if (window.innerWidth < 768) {
                    desktopSidebar.classList.add('sidebar-collapsed');
                    isSidebarCollapsed = true;
                    localStorage.setItem('sidebarCollapsed', 'true');
                }
            }
        }
        
        // Export fungsi untuk onclick di HTML
        window.closeMobileMenu = closeMobileMenu;
    </script>
</body>
</html>