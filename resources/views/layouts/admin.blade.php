<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengaduan ITH - Admin</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50 font-sans antialiased">

    <div class="flex h-screen overflow-hidden" x-data="{ sidebarOpen: false }">
        
        <!-- Overlay -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-20 bg-black opacity-50 md:hidden"></div>

        <!-- SIDEBAR -->
        <aside class="fixed inset-y-0 left-0 z-30 w-64 bg-[#0079b5] text-white flex flex-col transition-transform duration-300 transform md:relative md:translate-x-0"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            
            <!-- Logo Header -->
            <div class="h-16 flex items-center justify-center border-b border-[#005f8d] bg-[#006291]">
                <div class="flex items-center">
                    <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-exclamation-triangle text-[#0079b5]"></i>
                    </div>
                    <span class="text-lg font-bold tracking-wider">PENGADUAN ITH</span>
                </div>
            </div>

            <!-- Menu Navigasi -->
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                
                <!-- MENU DASHBOARD -->
                <a href="/dashboard" class="flex items-center px-4 py-3 {{ request()->routeIs('dashboard') ? 'bg-[#005f8d] shadow-lg shadow-blue-900/20' : 'hover:bg-[#005f8d]' }} text-white rounded-lg mb-4">
                    <i class="fas fa-chart-line w-6"></i>
                    <span class="font-medium">Dashboard</span>
                </a>

                <!-- MANAJEMEN TIKET -->
                <p class="px-4 text-xs font-bold text-blue-200 uppercase mt-6 mb-2">Manajemen Tiket</p>
                
                <!-- Menu dengan badge count -->
                <a href="#" class="flex items-center justify-between px-4 py-2 text-blue-100 hover:bg-[#005f8d] hover:text-white rounded-lg transition-colors group">
                    <div class="flex items-center">
                        <i class="fas fa-inbox w-6"></i>
                        <span class="ml-2">Aduan Masuk</span>
                    </div>
                    <span class="bg-red-500 text-xs px-2 py-1 rounded-full">24</span>
                </a>
                
                <a href="#" class="flex items-center justify-between px-4 py-2 text-blue-100 hover:bg-[#005f8d] hover:text-white rounded-lg transition-colors group">
                    <div class="flex items-center">
                        <i class="fas fa-spinner w-6"></i>
                        <span class="ml-2">Sedang Diproses</span>
                    </div>
                    <span class="bg-yellow-500 text-xs px-2 py-1 rounded-full">12</span>
                </a>

                <a href="#" class="flex items-center justify-between px-4 py-2 text-blue-100 hover:bg-[#005f8d] hover:text-white rounded-lg transition-colors group">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle w-6"></i>
                        <span class="ml-2">Selesai</span>
                    </div>
                    <span class="bg-green-500 text-xs px-2 py-1 rounded-full">145</span>
                </a>

                <!-- SEMUA TIKET -->
                <a href="#" class="flex items-center px-4 py-2 text-blue-100 hover:bg-[#005f8d] hover:text-white rounded-lg transition-colors">
                    <i class="fas fa-list w-6"></i>
                    <span class="ml-2">Semua Tiket</span>
                </a>

                <!-- 🆕 DATA MASTER -->
                <p class="px-4 text-xs font-bold text-blue-200 uppercase mt-6 mb-2">Data Master</p>
                
                <a href="#" class="flex items-center px-4 py-2 text-blue-100 hover:bg-[#005f8d] hover:text-white rounded-lg transition-colors">
                    <i class="fas fa-users w-6"></i>
                    <span class="ml-2">Data Mahasiswa</span>
                </a>
                
                <a href="#" class="flex items-center px-4 py-2 text-blue-100 hover:bg-[#005f8d] hover:text-white rounded-lg transition-colors">
                    <i class="fas fa-tags w-6"></i>
                    <span class="ml-2">Kategori Aduan</span>
                </a>
                
                <a href="#" class="flex items-center px-4 py-2 text-blue-100 hover:bg-[#005f8d] hover:text-white rounded-lg transition-colors">
                    <i class="fas fa-flag w-6"></i>
                    <span class="ml-2">Prioritas</span>
                </a>

                <!-- 🆕 LAPORAN & ANALITIK -->
                <p class="px-4 text-xs font-bold text-blue-200 uppercase mt-6 mb-2">Laporan & Analitik</p>
                
                <a href="#" class="flex items-center px-4 py-2 text-blue-100 hover:bg-[#005f8d] hover:text-white rounded-lg transition-colors">
                    <i class="fas fa-file-pdf w-6"></i>
                    <span class="ml-2">Rekap Bulanan</span>
                </a>
                
                <a href="#" class="flex items-center px-4 py-2 text-blue-100 hover:bg-[#005f8d] hover:text-white rounded-lg transition-colors">
                    <i class="fas fa-chart-pie w-6"></i>
                    <span class="ml-2">Statistik Detail</span>
                </a>
                
                <a href="#" class="flex items-center px-4 py-2 text-blue-100 hover:bg-[#005f8d] hover:text-white rounded-lg transition-colors">
                    <i class="fas fa-file-export w-6"></i>
                    <span class="ml-2">Export Data</span>
                </a>

                <!-- 🆕 PENGATURAN SISTEM -->
                <p class="px-4 text-xs font-bold text-blue-200 uppercase mt-6 mb-2">Pengaturan</p>
                
                <a href="#" class="flex items-center px-4 py-2 text-blue-100 hover:bg-[#005f8d] hover:text-white rounded-lg transition-colors">
                    <i class="fas fa-cog w-6"></i>
                    <span class="ml-2">Pengaturan Sistem</span>
                </a>
                
                <a href="#" class="flex items-center px-4 py-2 text-blue-100 hover:bg-[#005f8d] hover:text-white rounded-lg transition-colors">
                    <i class="fas fa-envelope w-6"></i>
                    <span class="ml-2">Template Respon</span>
                </a>
                
                <a href="#" class="flex items-center px-4 py-2 text-blue-100 hover:bg-[#005f8d] hover:text-white rounded-lg transition-colors">
                    <i class="fas fa-bell w-6"></i>
                    <span class="ml-2">Notifikasi</span>
                </a>
            </nav>

            <!-- User Profile & Logout -->
            <div class="p-4 border-t border-[#005f8d] space-y-4">
                <!-- User Info -->
                <div class="flex items-center px-2">
                    <div class="w-8 h-8 rounded-full bg-blue-300 flex items-center justify-center mr-3">
                        <span class="font-bold text-[#0079b5]">A</span>
                    </div>
                    <div>
                        <div class="text-sm font-medium">{{ Auth::user()->name ?? 'Administrator' }}</div>
                        <div class="text-xs text-blue-200">Admin ITH</div>
                    </div>
                </div>

                <!-- Logout Button -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="flex items-center w-full px-4 py-2 text-blue-200 hover:bg-[#005f8d] hover:text-white rounded-lg transition-colors">
                        <i class="fas fa-sign-out-alt w-6"></i>
                        <span class="ml-2">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- KONTEN UTAMA -->
        <div class="flex-1 flex flex-col overflow-hidden">
            
            <!-- Navbar Atas -->
            <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6 shadow-sm">
                
                <div class="flex items-center">
                    <!-- Hamburger Button -->
                    <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 hover:text-gray-700 focus:outline-none md:hidden mr-4">
                        <i class="fas fa-bars fa-lg"></i>
                    </button>

                    <!-- Page Title & Breadcrumb -->
                    <div>
                        <h2 class="text-xl font-semibold text-gray-800">@yield('title', 'Dashboard')</h2>
                        <div class="text-sm text-gray-500">
                            <span>Sistem Pengaduan</span>
                            <span class="mx-2">›</span>
                            <span>@yield('title', 'Dashboard')</span>
                        </div>
                    </div>
                </div>

                <!-- User & Notification -->
                <div class="flex items-center gap-4">
                    <!-- Notification Bell -->
                    <button class="relative p-2 text-gray-500 hover:text-gray-700">
                        <i class="fas fa-bell fa-lg"></i>
                        <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                    </button>
                    
                    <!-- User Profile -->
                    <div class="flex items-center gap-3">
                        <div class="text-right hidden sm:block">
                            <div class="text-sm font-bold text-gray-700">{{ Auth::user()->name ?? 'Administrator' }}</div>
                            <div class="text-xs text-gray-500">Admin Unit</div>
                        </div>
                        <div class="h-10 w-10 rounded-full bg-gradient-to-r from-[#0079b5] to-[#005f8d] flex items-center justify-center text-white font-bold shadow">
                            A
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-4 md:p-6">
                <!-- Breadcrumb untuk desktop -->
                <div class="hidden md:flex items-center text-sm text-gray-500 mb-4">
                    <a href="/dashboard" class="hover:text-[#0079b5]">Dashboard</a>
                    @hasSection('breadcrumb')
                        <span class="mx-2">›</span>
                        @yield('breadcrumb')
                    @endif
                </div>
                
                <!-- Page Content -->
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="py-4 px-6 bg-white border-t border-gray-200 text-center md:text-left">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="text-sm text-gray-500">
                        &copy; {{ date('Y') }} Sistem Pengaduan ITH - Institut Teknologi Bacharuddin Jusuf Habibie
                    </div>
                    <div class="text-xs text-gray-400 mt-2 md:mt-0">
                        <span class="inline-flex items-center">
                            <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                            Sistem Online
                        </span>
                        <span class="mx-2">•</span>
                        <span>v1.0.0</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>
</body>
</html>