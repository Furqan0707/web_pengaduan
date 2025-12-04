@extends('layouts.admin')

@section('title', 'Dashboard Monitoring')

@section('content')
    {{-- TITLE HEADER --}}
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800">Dashboard Monitoring</h1>
        <p class="text-gray-600">Selamat datang di sistem pengaduan ITH. Pantau aduan mahasiswa secara real-time.</p>
    </div>

    {{-- STATISTICS CARDS --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <!-- Total Aduan -->
        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-gray-500 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Total Aduan</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-1">181</h3>
                    <p class="text-xs text-gray-400 mt-1">Semua Waktu</p>
                </div>
                <div class="p-3 bg-gray-100 rounded-full text-gray-600">
                    <i class="fas fa-chart-bar fa-lg"></i>
                </div>
            </div>
        </div>

        <!-- Aduan Masuk -->
        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-[#0079b5] hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Aduan Masuk</p>
                    <h3 class="text-3xl font-bold text-[#0079b5] mt-1">24</h3>
                    <p class="text-xs text-gray-400 mt-1">Menunggu Verifikasi</p>
                </div>
                <div class="p-3 bg-sky-50 rounded-full text-[#0079b5]">
                    <i class="fas fa-inbox fa-lg"></i>
                </div>
            </div>
        </div>

        <!-- Sedang Diproses -->
        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-amber-500 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Sedang Diproses</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-1">12</h3>
                    <p class="text-xs text-amber-600 mt-1">Tahap Tindak Lanjut</p>
                </div>
                <div class="p-3 bg-amber-50 rounded-full text-amber-600">
                    <i class="fas fa-sync-alt fa-lg"></i>
                </div>
            </div>
        </div>

        <!-- Selesai -->
        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-emerald-500 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Selesai</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-1">145</h3>
                    <p class="text-xs text-emerald-600 mt-1">Kasus Ditutup</p>
                </div>
                <div class="p-3 bg-emerald-50 rounded-full text-emerald-600">
                    <i class="fas fa-check-circle fa-lg"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- CHARTS SECTION --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Chart Kategori Aduan -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-center mb-4">
                <h4 class="font-bold text-gray-700">Distribusi Kategori Aduan</h4>
                <select class="text-sm border border-gray-300 rounded-lg px-3 py-1">
                    <option>Bulan Ini</option>
                    <option>Minggu Ini</option>
                    <option>Semua Waktu</option>
                </select>
            </div>
            <div class="h-64 flex items-center justify-center bg-gray-50 rounded-lg">
                <div class="text-center text-gray-400">
                    <i class="fas fa-chart-pie text-4xl mb-2"></i>
                    <p>Chart distribusi kategori</p>
                    <p class="text-xs mt-1">(Data akan ditampilkan di sini)</p>
                </div>
            </div>
            <div class="mt-4 grid grid-cols-2 gap-2 text-xs">
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-blue-500 rounded-full mr-2"></div>
                    <span>Fasilitas: 45%</span>
                </div>
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                    <span>Akademik: 30%</span>
                </div>
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-yellow-500 rounded-full mr-2"></div>
                    <span>Keuangan: 15%</span>
                </div>
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-purple-500 rounded-full mr-2"></div>
                    <span>Lainnya: 10%</span>
                </div>
            </div>
        </div>
        
        <!-- Chart Tren Bulanan -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-center mb-4">
                <h4 class="font-bold text-gray-700">Tren Aduan Bulan Ini</h4>
                <select class="text-sm border border-gray-300 rounded-lg px-3 py-1">
                    <option>Desember 2025</option>
                    <option>November 2025</option>
                    <option>Oktober 2025</option>
                </select>
            </div>
            <div class="h-64 flex items-center justify-center bg-gray-50 rounded-lg">
                <div class="text-center text-gray-400">
                    <i class="fas fa-chart-line text-4xl mb-2"></i>
                    <p>Chart tren bulanan</p>
                    <p class="text-xs mt-1">(Data akan ditampilkan di sini)</p>
                </div>
            </div>
            <div class="mt-4 text-center text-sm text-gray-500">
                <i class="fas fa-info-circle mr-1"></i>
                Puncak aduan terjadi pada minggu ke-2 (12 laporan)
            </div>
        </div>
    </div>

    {{-- FILTER & SEARCH SECTION --}}
    <div class="mb-6 bg-white p-4 rounded-xl shadow-sm border border-gray-100">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <!-- Search Bar -->
            <div class="flex-1">
                <div class="relative">
                    <input type="text" 
                           placeholder="Cari berdasarkan nama, NIM, atau judul pengaduan..."
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 pl-10 text-sm focus:outline-none focus:ring-1 focus:ring-[#0079b5] focus:border-transparent">
                    <i class="fas fa-search absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                </div>
            </div>
            
            <!-- Filter Options -->
            <div class="flex flex-wrap gap-3">
                <div>
                    <select class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-40 focus:outline-none focus:ring-1 focus:ring-[#0079b5]">
                        <option value="">Semua Kategori</option>
                        <option value="akademik">Akademik</option>
                        <option value="fasilitas">Fasilitas</option>
                        <option value="keuangan">Keuangan</option>
                        <option value="administrasi">Administrasi</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                
                <div>
                    <select class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-40 focus:outline-none focus:ring-1 focus:ring-[#0079b5]">
                        <option value="">Semua Status</option>
                        <option value="terkirim">Terkirim</option>
                        <option value="diproses">Sedang Diproses</option>
                        <option value="selesai">Selesai</option>
                        <option value="ditolak">Ditolak</option>
                    </select>
                </div>
                
                <div>
                    <input type="date" 
                           class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-40 focus:outline-none focus:ring-1 focus:ring-[#0079b5]">
                </div>
                
                <button class="bg-[#0079b5] text-white px-4 py-2 rounded-lg text-sm hover:bg-[#005f8d] transition flex items-center">
                    <i class="fas fa-filter mr-2"></i> Terapkan Filter
                </button>
            </div>
        </div>
    </div>

    {{-- TABLE SECTION --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Table Header -->
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h3 class="font-bold text-gray-700 text-lg">Daftar Pengaduan Terbaru</h3>
                <p class="text-sm text-gray-500 mt-1">Daftar laporan terbaru dari mahasiswa</p>
            </div>
            <div class="flex gap-2">
                <button class="text-sm bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded-lg transition flex items-center">
                    <i class="fas fa-redo-alt mr-2"></i> Refresh
                </button>
                <button class="text-sm bg-[#0079b5] hover:bg-[#005f8d] text-white px-4 py-2 rounded-lg transition flex items-center">
                    <i class="fas fa-file-export mr-2"></i> Export Data
                </button>
            </div>
        </div>
        
        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-100 text-gray-600 uppercase text-xs font-bold">
                    <tr>
                        <th class="px-6 py-3 border-b">ID Tiket & Tanggal</th>
                        <th class="px-6 py-3 border-b">Pelapor (Mahasiswa)</th>
                        <th class="px-6 py-3 border-b">Kategori & Judul</th>
                        <th class="px-6 py-3 border-b">Status</th>
                        <th class="px-6 py-3 border-b text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-700">
                    <!-- Row 1 -->
                    <tr class="hover:bg-gray-50 border-b transition">
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-800">TKT-2025-001</div>
                            <div class="text-xs text-gray-500">04 Des 2025 • 14:30</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-800">M. Furqan</div>
                            <div class="text-xs text-gray-500">231031076 • Teknik Informatika</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs font-medium mb-1 inline-block">
                                Fasilitas
                            </span>
                            <div class="text-gray-800 font-medium mt-1">AC Rusak di Lab Komputer 3</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-sky-100 text-[#0079b5] rounded-full text-xs font-bold">
                                <i class="fas fa-clock mr-1"></i> Terkirim
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center space-x-2">
                                <a href="#" class="text-[#0079b5] hover:text-[#005f8d] font-medium text-xs border border-[#0079b5] px-3 py-1 rounded hover:bg-sky-50 transition">
                                    <i class="fas fa-check mr-1"></i> Verifikasi
                                </a>
                                <a href="#" class="text-gray-500 hover:text-gray-700" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- Row 2 -->
                    <tr class="hover:bg-gray-50 border-b transition">
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-800">TKT-2025-002</div>
                            <div class="text-xs text-gray-500">03 Des 2025 • 10:15</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-800">Redo</div>
                            <div class="text-xs text-gray-500">231031099 • Sistem Informasi</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs font-medium mb-1 inline-block">
                                Akademik
                            </span>
                            <div class="text-gray-800 font-medium mt-1">Penundaan Pengumuman Nilai UTS</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-amber-100 text-amber-700 rounded-full text-xs font-bold">
                                <i class="fas fa-sync-alt mr-1"></i> Sedang Diproses
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center space-x-2">
                                <a href="#" class="text-gray-600 hover:text-gray-800 font-medium text-xs border border-gray-300 px-3 py-1 rounded hover:bg-gray-50 transition">
                                    <i class="fas fa-edit mr-1"></i> Update
                                </a>
                                <a href="#" class="text-gray-500 hover:text-gray-700" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>

                    <!-- Row 3 -->
                    <tr class="hover:bg-gray-50 border-b transition">
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-800">TKT-2025-003</div>
                            <div class="text-xs text-gray-500">02 Des 2025 • 09:45</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-800">Adit</div>
                            <div class="text-xs text-gray-500">231031011 • Teknik Elektro</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs font-medium mb-1 inline-block">
                                Keuangan
                            </span>
                            <div class="text-gray-800 font-medium mt-1">Pengembalian Dana SPP Berlebih</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-bold">
                                <i class="fas fa-check-circle mr-1"></i> Selesai
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center space-x-2">
                                <a href="#" class="text-gray-600 hover:text-gray-800 font-medium text-xs border border-gray-300 px-3 py-1 rounded hover:bg-gray-50 transition">
                                    <i class="fas fa-file-alt mr-1"></i> Detail
                                </a>
                                <a href="#" class="text-gray-500 hover:text-gray-700" title="Arsipkan">
                                    <i class="fas fa-archive"></i>
                                </a>
                            </div>
                        </td>
                    </tr>

                    <!-- Row 4 (Contoh Lain) -->
                    <tr class="hover:bg-gray-50 border-b transition">
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-800">TKT-2025-004</div>
                            <div class="text-xs text-gray-500">01 Des 2025 • 16:20</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-800">Siti Aisyah</div>
                            <div class="text-xs text-gray-500">231031045 • Teknik Industri</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-purple-100 text-purple-700 rounded text-xs font-medium mb-1 inline-block">
                                Administrasi
                            </span>
                            <div class="text-gray-800 font-medium mt-1">Perpanjangan Masa Studi</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-amber-100 text-amber-700 rounded-full text-xs font-bold">
                                <i class="fas fa-sync-alt mr-1"></i> Sedang Diproses
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center space-x-2">
                                <a href="#" class="text-gray-600 hover:text-gray-800 font-medium text-xs border border-gray-300 px-3 py-1 rounded hover:bg-gray-50 transition">
                                    <i class="fas fa-edit mr-1"></i> Update
                                </a>
                                <a href="#" class="text-gray-500 hover:text-gray-700" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination & Info -->
        <div class="px-6 py-4 border-t border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div class="text-sm text-gray-500">
                Menampilkan 1-4 dari 181 aduan
                <span class="mx-2">•</span>
                <select class="border border-gray-300 rounded px-2 py-1 text-sm">
                    <option>4 per halaman</option>
                    <option>10 per halaman</option>
                    <option>25 per halaman</option>
                    <option>50 per halaman</option>
                </select>
            </div>
            <div class="flex gap-1">
                <button class="px-3 py-1.5 rounded-lg border border-gray-300 text-sm text-gray-600 hover:bg-gray-50 transition disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="px-3 py-1.5 rounded-lg bg-[#0079b5] text-white text-sm font-medium">1</button>
                <button class="px-3 py-1.5 rounded-lg border border-gray-300 text-sm text-gray-600 hover:bg-gray-50 transition">2</button>
                <button class="px-3 py-1.5 rounded-lg border border-gray-300 text-sm text-gray-600 hover:bg-gray-50 transition">3</button>
                <button class="px-3 py-1.5 rounded-lg border border-gray-300 text-sm text-gray-600 hover:bg-gray-50 transition">4</button>
                <span class="px-2 py-1.5 text-gray-400">...</span>
                <button class="px-3 py-1.5 rounded-lg border border-gray-300 text-sm text-gray-600 hover:bg-gray-50 transition">61</button>
                <button class="px-3 py-1.5 rounded-lg border border-gray-300 text-sm text-gray-600 hover:bg-gray-50 transition">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>

    {{-- QUICK STATS FOOTER --}}
    <div class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-lg border border-gray-200 text-center">
            <div class="text-2xl font-bold text-[#0079b5]">45</div>
            <div class="text-xs text-gray-500 mt-1">Fasilitas</div>
        </div>
        <div class="bg-white p-4 rounded-lg border border-gray-200 text-center">
            <div class="text-2xl font-bold text-green-600">30</div>
            <div class="text-xs text-gray-500 mt-1">Akademik</div>
        </div>
        <div class="bg-white p-4 rounded-lg border border-gray-200 text-center">
            <div class="text-2xl font-bold text-yellow-600">15</div>
            <div class="text-xs text-gray-500 mt-1">Keuangan</div>
        </div>
        <div class="bg-white p-4 rounded-lg border border-gray-200 text-center">
            <div class="text-2xl font-bold text-purple-600">10</div>
            <div class="text-xs text-gray-500 mt-1">Lainnya</div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    /* Custom scrollbar untuk tabel */
    .overflow-x-auto::-webkit-scrollbar {
        height: 6px;
    }
    .overflow-x-auto::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    .overflow-x-auto::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 10px;
    }
    .overflow-x-auto::-webkit-scrollbar-thumb:hover {
        background: #a1a1a1;
    }
</style>
@endpush