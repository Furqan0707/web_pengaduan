<nav x-data="{ open: false }" class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between h-16">

            <div class="flex-shrink-0 flex items-center">
                <a href="{{ url('/') }}" class="flex items-center space-x-2">
                    <img src="{{ asset('img/LOGO-ITH.webp') }}" alt="Logo" class="h-8 ml-0.5">
                    <span class="font-bold text-xl text-[#0079b5]">Pengaduan ITH</span>
                </a>
            </div>

            <div class="hidden md:flex md:items-center md:space-x-8 p-4">
                <a href="{{ url('/') }}" 
                   class="{{ request()->is('/') ? 'text-[#0079b5] font-medium' : 'text-gray-700' }} hover:text-[#026b9f]">
                   Home
                </a>

                <a href="{{ url('/#tentang') }}" class="text-gray-700 hover:text-[#026b9f] font-medium">
                    Tentang
                </a>

                <a href="{{ url('/#panduan') }}" class="text-gray-700 hover:text-[#026b9f] font-medium">
                    Panduan
                </a>

                <a href="#" class="text-gray-700 hover:text-[#026b9f] font-medium">
                    Kontak
                </a>
            </div>

            <div class="hidden md:flex md:items-center">
                {{-- Menggunakan route('login') agar sesuai dengan web.php --}}
                <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-[#0079b5] hover:bg-[#026b9f] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600">
                    Login
                </a>
            </div>

            <div class="-mr-2 flex items-center md:hidden">
                <button @click="open = !open" type="button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500" aria-controls="mobile-menu" aria-expanded="false">
                    <span class="sr-only">Buka menu</span>
                    <svg x-show="!open" class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="open" class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <div x-show="open" class="md:hidden" id="mobile-menu">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
            <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'text-[#0079b5]' : 'text-gray-700' }} hover:bg-gray-50 block px-3 py-2 rounded-md text-base font-medium">
                Home
            </a>
            
            <a href="{{ url('/#tentang') }}" class="text-gray-700 hover:bg-gray-50 block px-3 py-2 rounded-md text-base font-medium">
                Tentang
            </a>

            <a href="{{ url('/#panduan') }}" class="text-gray-700 hover:bg-gray-50 block px-3 py-2 rounded-md text-base font-medium">
                Panduan
            </a>

            <a href="#" class="text-gray-700 hover:bg-gray-50 block px-3 py-2 rounded-md text-base font-medium">
                Kontak
            </a>
        </div>
        
        <div class="px-5 pb-3">
            {{-- PERBAIKAN: Mengubah url('/admin') menjadi route('login') --}}
            <a href="{{ route('login') }}" class="block w-full text-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-[#0079b5] hover:bg-[#026b9f]">
                Login Pengaduan
            </a>
        </div>
    </div>
</nav>