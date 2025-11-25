<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        .sidebar-link {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }
        .sidebar-link:hover {
            transform: translateX(5px);
            background-color: rgba(255, 255, 255, 0.05);
        }
        .sidebar-link.active {
            background-color: rgba(255, 255, 255, 0.1);
            border-left: 4px solid #60a5fa;
        }
        .sidebar-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background-color: #60a5fa;
        }
        .mobile-menu-open {
            transform: translateX(0);
        }
        .mobile-menu-closed {
            transform: translateX(-100%);
        }
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            transition: all 0.3s ease;
        }
        .card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        .gradient-bg {
            background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);
        }
        .user-avatar {
            background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%);
        }
        .header-gradient {
            background: linear-gradient(90deg, #ffffff 0%, #f8fafc 100%);
        }
        .breadcrumb-item {
            transition: color 0.2s ease;
        }
        .breadcrumb-item:hover {
            color: #3b82f6;
        }
        .dropdown-menu {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            border: 1px solid #f1f5f9;
            animation: fadeIn 0.2s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .status-indicator {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 8px;
        }
        .status-online {
            background-color: #10b981;
        }
        .status-offline {
            background-color: #6b7280;
        }
        @media (max-width: 768px) {
            .sidebar-desktop {
                display: none;
            }
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Tombol Menu Mobile -->
    <div class="lg:hidden fixed top-4 left-4 z-50">
        <button id="mobileMenuToggle" class="bg-blue-800 text-white p-3 rounded-xl shadow-lg transition-all duration-300 hover:bg-blue-700 hover:shadow-xl">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <!-- Overlay Sidebar Mobile -->
    <div id="mobileOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-30 hidden transition-opacity duration-300"></div>

    <div class="flex min-h-screen">
        <!-- Sidebar Desktop -->
        <div class="sidebar-desktop gradient-bg text-white w-64 min-h-screen flex flex-col z-20 shadow-xl">
            <div class="p-5 flex items-center border-b border-blue-700">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center shadow-md">
                        <i class="fas fa-cogs text-lg"></i>
                    </div>
                    <h1 class="text-xl font-bold ml-3">Panel Admin</h1>
                </div>
            </div>
            
            <!-- Info Pengguna -->
            <div class="p-4 border-b border-blue-700 flex items-center">
                <div class="w-12 h-12 rounded-full user-avatar flex items-center justify-center shadow-md">
                    <i class="fas fa-user text-white"></i>
                </div>
                <div class="ml-3">
                    <p class="font-medium">{{ Auth::guard('admin')->user()->name }}</p>
                    <div class="flex items-center mt-1">
                        <span class="status-indicator status-online"></span>
                        <p class="text-xs text-blue-200">Admin</p>
                    </div>
                </div>
            </div>
            
            <!-- Navigasi -->
            <nav class="mt-4 flex-1 px-2">
                <a href="{{ route('admin.dashboard') }}" 
                   class="sidebar-link block py-3 px-4 rounded-lg mb-1 flex items-center {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt w-6 text-center"></i>
                    <span class="ml-3 font-medium">Dashboard</span>
                </a>
                
                <a href="{{ route('admin.reports.index') }}" 
                   class="sidebar-link block py-3 px-4 rounded-lg mb-1 flex items-center {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <i class="fas fa-flag w-6 text-center"></i>
                    <span class="ml-3 font-medium">Laporan</span>
                </a>
                
                <a href="{{ route('admin.profiles.index') }}" 
                   class="sidebar-link block py-3 px-4 rounded-lg mb-1 flex items-center {{ request()->routeIs('admin.profiles.*') ? 'active' : '' }}">
                    <i class="fas fa-id-card w-6 text-center"></i>
                    <span class="ml-3 font-medium">Akun Pengguna</span>
                </a>
            </nav>
            
            <!-- Footer Sidebar -->
            <div class="p-4 border-t border-blue-700 text-xs text-blue-300">
                <p>© 2023 Panel Admin v2.0</p>
            </div>
        </div>

        <!-- Sidebar Mobile -->
        <div id="mobileSidebar" class="fixed inset-y-0 left-0 z-40 gradient-bg text-white w-64 min-h-screen flex flex-col transition-all duration-300 mobile-menu-closed lg:hidden shadow-2xl">
            <div class="p-5 flex items-center justify-between border-b border-blue-700">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center shadow-md">
                        <i class="fas fa-cogs text-lg"></i>
                    </div>
                    <h1 class="text-xl font-bold ml-3">Panel Admin</h1>
                </div>
                <button id="mobileClose" class="text-white hover:text-blue-200 transition-colors duration-200 p-1 rounded-full hover:bg-blue-700 w-8 h-8 flex items-center justify-center">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <!-- Info Pengguna -->
            <div class="p-4 border-b border-blue-700 flex items-center">
                <div class="w-12 h-12 rounded-full user-avatar flex items-center justify-center shadow-md">
                    <i class="fas fa-user text-white"></i>
                </div>
                <div class="ml-3">
                    <p class="font-medium">{{ Auth::guard('admin')->user()->name }}</p>
                    <div class="flex items-center mt-1">
                        <span class="status-indicator status-online"></span>
                        <p class="text-xs text-blue-200">Administrator Online</p>
                    </div>
                </div>
            </div>
            
            <!-- Navigasi -->
            <nav class="mt-4 flex-1 px-2">
                <a href="{{ route('admin.dashboard') }}" 
                   class="sidebar-link block py-3 px-4 rounded-lg mb-1 flex items-center {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt w-6 text-center"></i>
                    <span class="ml-3 font-medium">Dashboard</span>
                </a>
                
                <a href="{{ route('admin.reports.index') }}" 
                   class="sidebar-link block py-3 px-4 rounded-lg mb-1 flex items-center {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <i class="fas fa-flag w-6 text-center"></i>
                    <span class="ml-3 font-medium">Laporan</span>
                </a>
                
                <a href="{{ route('admin.profiles.index') }}" 
                   class="sidebar-link block py-3 px-4 rounded-lg mb-1 flex items-center {{ request()->routeIs('admin.profiles.*') ? 'active' : '' }}">
                    <i class="fas fa-id-card w-6 text-center"></i>
                    <span class="ml-3 font-medium">Profil</span>
                </a>
            </nav>
            
            <!-- Footer Sidebar -->
            <div class="p-4 border-t border-blue-700 text-xs text-blue-300">
                <p>© 2023 Panel Admin v2.0</p>
            </div>
        </div>

        <!-- Konten Utama -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Header -->
            <header class="header-gradient shadow-sm border-b">
                <div class="flex justify-between items-center px-6 py-4">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-800">@yield('title')</h2>
                        <p class="text-sm text-gray-500 mt-1">Selamat datang kembali, {{ Auth::guard('admin')->user()->name }}</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <!-- Menu Pengguna -->
                        <div class="relative">
                            <button id="userMenuButton" class="flex items-center space-x-2 focus:outline-none bg-gray-50 hover:bg-gray-100 rounded-lg py-2 px-3 transition-colors duration-200">
                                <div class="w-8 h-8 rounded-full user-avatar flex items-center justify-center text-white shadow-sm">
                                    <i class="fas fa-user text-sm"></i>
                                </div>
                                <span class="hidden md:block text-gray-700 font-medium">{{ Auth::guard('admin')->user()->name }}</span>
                                <i class="fas fa-chevron-down text-gray-500 text-xs"></i>
                            </button>
                            
                            <!-- Menu Dropdown - Hanya Logout -->
                            <div id="userDropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-xl dropdown-menu py-2 z-10 hidden">
                                <form method="POST" action="{{ route('admin.logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-3 text-sm text-red-600 hover:bg-gray-50 transition-colors duration-150 flex items-center">
                                        <i class="fas fa-sign-out-alt mr-3"></i>Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Konten -->
            <main class="flex-1 p-6 overflow-auto bg-gradient-to-br from-gray-50 to-blue-50/30">
                <!-- Breadcrumb -->
                <div class="mb-6">
                    <nav class="flex" aria-label="Breadcrumb">
                        <ol class="inline-flex items-center space-x-1 md:space-x-3">
                            <li class="inline-flex items-center">
                                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600 breadcrumb-item">
                                    <i class="fas fa-home mr-2"></i>
                                    Dashboard
                                </a>
                            </li>
                            <li aria-current="page">
                                <div class="flex items-center">
                                    <i class="fas fa-chevron-right text-gray-400 mx-2 text-xs"></i>
                                    <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">@yield('title')</span>
                                </div>
                            </li>
                        </ol>
                    </nav>
                </div>

                <!-- Pesan Alert -->
                @if(session('success'))
                    <div class="card p-4 mb-6 border-l-4 border-green-500 bg-gradient-to-r from-green-50 to-white">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center">
                                    <i class="fas fa-check text-green-600"></i>
                                </div>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-green-800">Berhasil</h3>
                                <p class="text-sm text-green-700 mt-1">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="card p-4 mb-6 border-l-4 border-red-500 bg-gradient-to-r from-red-50 to-white">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center">
                                    <i class="fas fa-exclamation text-red-600"></i>
                                </div>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800">Terjadi Kesalahan</h3>
                                <p class="text-sm text-red-700 mt-1">{{ session('error') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Konten Halaman -->
                <div class="card p-6">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script>
        // Fungsi menu mobile
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuToggle = document.getElementById('mobileMenuToggle');
            const mobileSidebar = document.getElementById('mobileSidebar');
            const mobileClose = document.getElementById('mobileClose');
            const mobileOverlay = document.getElementById('mobileOverlay');
            const userMenuButton = document.getElementById('userMenuButton');
            const userDropdown = document.getElementById('userDropdown');

            // Toggle menu mobile
            if (mobileMenuToggle) {
                mobileMenuToggle.addEventListener('click', function() {
                    mobileSidebar.classList.remove('mobile-menu-closed');
                    mobileSidebar.classList.add('mobile-menu-open');
                    mobileOverlay.classList.remove('hidden');
                    setTimeout(() => {
                        mobileOverlay.style.opacity = '1';
                    }, 10);
                });
            }

            // Tutup menu mobile
            if (mobileClose) {
                mobileClose.addEventListener('click', function() {
                    mobileSidebar.classList.remove('mobile-menu-open');
                    mobileSidebar.classList.add('mobile-menu-closed');
                    mobileOverlay.style.opacity = '0';
                    setTimeout(() => {
                        mobileOverlay.classList.add('hidden');
                    }, 300);
                });
            }

            // Tutup menu mobile saat klik overlay
            if (mobileOverlay) {
                mobileOverlay.addEventListener('click', function() {
                    mobileSidebar.classList.remove('mobile-menu-open');
                    mobileSidebar.classList.add('mobile-menu-closed');
                    mobileOverlay.style.opacity = '0';
                    setTimeout(() => {
                        mobileOverlay.classList.add('hidden');
                    }, 300);
                });
            }

            // Toggle dropdown pengguna
            if (userMenuButton && userDropdown) {
                userMenuButton.addEventListener('click', function(e) {
                    e.stopPropagation();
                    userDropdown.classList.toggle('hidden');
                });

                // Tutup dropdown saat klik di luar
                document.addEventListener('click', function(event) {
                    if (!userMenuButton.contains(event.target) && !userDropdown.contains(event.target)) {
                        userDropdown.classList.add('hidden');
                    }
                });
            }
        });
    </script>
</body>
</html>