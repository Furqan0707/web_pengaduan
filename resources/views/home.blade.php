@extends('layouts.app')

@section('content')

    {{-- SECTION 1: HERO (FOTO GEDUNG) --}}
    <div class="relative w-full h-screen bg-cover bg-center flex items-center justify-center" 
        style="background-image: url('{{ asset('img/foto-section.jpeg') }}');">
        
        {{-- Overlay gelap --}}
        <div class="absolute inset-0 bg-[#0079b5] opacity-20"></div> 

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center z-10"> 
            <h1 class="text-4xl font-bold text-white md:text-4xl drop-shadow-md">
                Selamat Datang di Layanan Pengaduan Mahasiswa ITH
            </h1>
            <p class="mt-4 text-xl text-white font-light drop-shadow-md max-w-2xl mx-auto">
                Sampaikan aspirasi dan laporan Anda demi kemajuan kampus kita tercinta.
            </p>
        </div>
    </div>

    {{-- SECTION 2: TENTANG (3 KARTU) --}}
    <section id="tentang" class="py-20 bg-gray-50"> 
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center mb-12">
                <h2 class="text-3xl font-extrabold text-[#0079b5] sm:text-4xl">
                    Tentang Sistem Pengaduan ITH
                </h2>
                <p class="mt-4 text-xl text-gray-600 max-w-3xl mx-auto">
                    Komitmen kami untuk menciptakan lingkungan akademik yang transparan, adil, dan suportif.
                </p>
            </div>
            
            <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                {{-- Kartu 1 --}}
                <div class="p-8 bg-white rounded-xl shadow-lg transition duration-300 hover:shadow-2xl border-t-4 border-[#0079b5]">
                    <div class="text-[#0079b5] text-5xl mb-6">
                        <i class="fas fa-eye"></i> 
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">Transparansi</h3>
                    <p class="mt-4 text-gray-500 leading-relaxed">Kami menjamin proses laporan yang terbuka dan dapat dilacak statusnya oleh mahasiswa.</p>
                </div>

                {{-- Kartu 2 --}}
                <div class="p-8 bg-white rounded-xl shadow-lg transition duration-300 hover:shadow-2xl border-t-4 border-[#0079b5]">
                    <div class="text-[#0079b5] text-5xl mb-6">
                        <i class="fas fa-lock"></i> 
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">Kerahasiaan</h3>
                    <p class="mt-4 text-gray-500 leading-relaxed">Identitas pelapor dan isi laporan sensitif dijaga kerahasiaannya sesuai prosedur.</p>
                </div>

                {{-- Kartu 3 --}}
                <div class="p-8 bg-white rounded-xl shadow-lg transition duration-300 hover:shadow-2xl border-t-4 border-[#0079b5]">
                    <div class="text-[#0079b5] text-5xl mb-6">
                        <i class="fas fa-clock"></i> 
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">Respons Cepat</h3>
                    <p class="mt-4 text-gray-500 leading-relaxed">Setiap laporan akan ditindaklanjuti dan direspons secepat mungkin oleh admin.</p>
                </div>
            </div>

        </div>
    </section>

    {{-- SECTION 3: PANDUAN / ALUR PENGADUAN (YANG BARU) --}}
    <section id="panduan" class="py-20 bg-white"> 
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            {{-- Header Panduan --}}
            <div class="text-center mb-16">
                <h2 class="text-base text-[#0079b5] font-semibold tracking-wide uppercase">Alur Proses</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    Cara Melakukan Pengaduan
                </p>
                <p class="mt-4 max-w-2xl text-xl text-gray-500 mx-auto">
                    Ikuti 4 langkah mudah berikut agar laporan Anda dapat segera kami tindak lanjuti.
                </p>
            </div>

            {{-- Grid Langkah-Langkah --}}
            <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-4 relative">
                
                {{-- Garis penghubung (Hanya tampil di Desktop) --}}
                <div class="hidden lg:block absolute top-12 left-0 w-full h-1 bg-gray-100 -z-10 transform translate-y-1/2"></div>

                {{-- Langkah 1 --}}
                <div class="bg-gray-50 rounded-xl p-6 text-center hover:-translate-y-2 transition duration-300 border border-gray-100">
                    <div class="w-14 h-14 bg-[#0079b5] text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-6 shadow-lg relative z-10">1</div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Login</h3>
                    <p class="text-gray-600 text-sm">Masuk ke sistem menggunakan akun mahasiswa Anda untuk mulai melapor.</p>
                </div>

                {{-- Langkah 2 --}}
                <div class="bg-gray-50 rounded-xl p-6 text-center hover:-translate-y-2 transition duration-300 border border-gray-100">
                    <div class="w-14 h-14 bg-[#0079b5] text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-6 shadow-lg relative z-10">2</div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Tulis Laporan</h3>
                    <p class="text-gray-600 text-sm">Isi judul, deskripsi masalah, dan lampirkan foto bukti jika diperlukan.</p>
                </div>

                {{-- Langkah 3 --}}
                <div class="bg-gray-50 rounded-xl p-6 text-center hover:-translate-y-2 transition duration-300 border border-gray-100">
                    <div class="w-14 h-14 bg-[#0079b5] text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-6 shadow-lg relative z-10">3</div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Verifikasi</h3>
                    <p class="text-gray-600 text-sm">Admin akan memverifikasi laporan. Status berubah menjadi "Diproses" jika valid.</p>
                </div>

                {{-- Langkah 4 --}}
                <div class="bg-gray-50 rounded-xl p-6 text-center hover:-translate-y-2 transition duration-300 border border-gray-100">
                    <div class="w-14 h-14 bg-green-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-6 shadow-lg relative z-10">
                        <i class="fas fa-check"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Selesai</h3>
                    <p class="text-gray-600 text-sm">Anda akan menerima notifikasi balasan setelah masalah diselesaikan.</p>
                </div>
            </div>
        </div>
    </section>

@endsection