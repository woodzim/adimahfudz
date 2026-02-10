@php
    // --- Configuration ---
    $navLinkBase = "relative px-4 py-2 text-sm font-medium transition-all duration-300 rounded-full group overflow-hidden";
    $navLinkDefault = "text-gray-600 hover:text-p500 hover:bg-p50/50";
    $navLinkActive = "text-p500 bg-p50 font-bold";
    
    // Mobile Configuration
    $mobileLinkBase = "flex items-center w-full px-4 py-3.5 text-base font-medium transition-all duration-200 rounded-xl group";
    $mobileLinkDefault = "text-gray-600 hover:bg-gray-50 hover:text-p500";
    $mobileLinkActive = "bg-[#FFF0E6] text-[#A65E2E] font-bold shadow-sm ring-1 ring-[#A65E2E]/20";
@endphp

<nav 
    x-data="{ 
        mobileMenuOpen: false,
        isScrolled: false,
        init() {
            window.addEventListener('scroll', () => {
                this.isScrolled = window.scrollY > 10;
            });
            this.$watch('mobileMenuOpen', value => {
                document.body.style.overflow = value ? 'hidden' : '';
            });
        }
    }"
    class="fixed top-0 left-0 w-full z-[99] transition-all duration-300 font-sans border-b"
    :class="isScrolled ? 'bg-white/95 backdrop-blur-md border-gray-200/60 py-3 shadow-sm' : 'bg-white border-transparent py-4 lg:py-5'"
>
    <div class="w-full px-4 sm:px-6 lg:px-8 mx-auto max-w-7xl">
        <div class="flex justify-between items-center">

            {{-- 1. Logo Section (Flex-1 untuk mengambil ruang tersisa, tapi bisa mengecil jika perlu) --}}
            <a href="/" class="flex items-center gap-3 group relative z-50 min-w-0 mr-4">
                <div class="relative shrink-0">
                    <div class="absolute inset-0 bg-[#FFF0E6] rounded-full blur-lg opacity-0 group-hover:opacity-40 transition-opacity duration-500"></div>
                    <img src="{{ asset('images/logoadimahfudz.png') }}" alt="Logo" class="h-9 sm:h-11 w-auto object-contain relative z-10 transition-transform duration-300 group-hover:scale-105">
                </div>
                
                {{-- Text disembunyikan di layar SANGAT kecil (iPhone SE) jika perlu, atau truncate --}}
                <div class="flex flex-col leading-none truncate">
                    <span class="text-gray-900 font-bold text-sm tracking-tight group-hover:text-[#A65E2E] transition-colors duration-300 truncate">
                        ADI MAHFUDZ WUHADJI
                    </span>
                    <span class="text-gray-400 text-[9px] sm:text-[10px] font-medium tracking-wide uppercase mt-0.5 truncate">
                        Arsitek Vokasi & Sertifikasi
                    </span>
                </div>
            </a>

            {{-- 2. Desktop Navigation (Centered & Hidden on Mobile) --}}
            <div class="hidden lg:flex items-center gap-1 bg-white/50 p-1.5 rounded-full border border-gray-100/50 backdrop-blur-sm shadow-sm absolute left-1/2 transform -translate-x-1/2">
                <a href="/" class="{{ $navLinkBase }} {{ request()->is('/') ? $navLinkActive : $navLinkDefault }}">
                    <span class="relative z-10">Beranda</span>
                </a>
                
                <a href="/tentang" class="{{ $navLinkBase }} {{ request()->is('tentang*') ? $navLinkActive : $navLinkDefault }}">
                    <span class="relative z-10">Tentang</span>
                </a>

                <a href="/berita" class="{{ $navLinkBase }} {{ request()->is('berita*') ? $navLinkActive : $navLinkDefault }}">
                    <span class="relative z-10">Berita</span>
                </a>

                <a href="/galeri" class="{{ $navLinkBase }} {{ request()->is('galeri*') ? $navLinkActive : $navLinkDefault }}">
                    <span class="relative z-10">Galeri</span>
                </a>

                <a href="/kontak" class="{{ $navLinkBase }} {{ request()->is('kontak*') ? $navLinkActive : $navLinkDefault }}">
                    <span class="relative z-10">Kontak</span>
                </a>
            </div>

            {{-- 3. Right Actions (Search & Mobile Toggle) --}}
            {{-- PENTING: shrink-0 agar tidak terdorong logo --}}
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                
                {{-- Search Button --}}
                <button 
                    @click="$dispatch('open-search')"
                    class="group relative p-2 rounded-full text-gray-500 hover:text-[#A65E2E] hover:bg-[#FFF0E6] transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-[#A65E2E]/30"
                    aria-label="Cari"
                >
                    <svg class="w-5 h-5 transition-transform group-hover:scale-110" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>

                {{-- Mobile Menu Toggle (Explicitly Visible on Mobile) --}}
                <div class="lg:hidden">
                    <button 
                        @click="mobileMenuOpen = !mobileMenuOpen" 
                        type="button"
                        class="p-2 text-gray-600 hover:text-[#A65E2E] hover:bg-[#FFF0E6] rounded-xl transition-all focus:outline-none focus:ring-2 focus:ring-[#A65E2E]/30 flex items-center justify-center"
                        aria-controls="mobile-menu"
                        :aria-expanded="mobileMenuOpen"
                    >
                        <span class="sr-only">Buka menu</span>
                        {{-- Icon Hamburger --}}
                        <svg x-show="!mobileMenuOpen" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        {{-- Icon Close (X) --}}
                        <svg x-show="mobileMenuOpen" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-cloak>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

        </div>
    </div>

    {{-- 4. Mobile Menu Overlay --}}
    <div x-show="mobileMenuOpen" class="relative z-[100] lg:hidden" x-cloak role="dialog" aria-modal="true">
        
        {{-- Backdrop --}}
        <div 
            class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity duration-300"
            x-show="mobileMenuOpen"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="mobileMenuOpen = false"
        ></div>

        {{-- Drawer --}}
        <div 
            class="fixed inset-y-0 right-0 w-full max-w-xs bg-white shadow-2xl flex flex-col h-full transform transition-transform duration-300 ease-out border-l border-gray-100 overflow-y-auto"
            x-show="mobileMenuOpen"
            x-transition:enter="translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="translate-x-0"
            x-transition:leave-end="translate-x-full"
        >
            {{-- Drawer Header --}}
            <div class="flex justify-between items-center px-6 py-5 border-b border-gray-100/80 bg-gray-50/50">
                <span class="text-gray-900 font-bold text-lg tracking-tight">Navigasi</span>
                <button 
                    @click="mobileMenuOpen = false" 
                    class="p-2 -mr-2 rounded-full text-gray-400 hover:text-red-500 hover:bg-red-50 transition-all duration-200"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Drawer Links --}}
            <div class="flex-1 px-4 py-6 space-y-2">
                <a href="/" class="{{ $mobileLinkBase }} {{ request()->is('/') ? $mobileLinkActive : $mobileLinkDefault }}">
                    <span class="{{ request()->is('/') ? 'text-[#A65E2E]' : 'text-gray-400 group-hover:text-[#A65E2E]' }} mr-3 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    </span>
                    Beranda
                </a>
                
                <a href="/tentang" class="{{ $mobileLinkBase }} {{ request()->is('tentang*') ? $mobileLinkActive : $mobileLinkDefault }}">
                    <span class="{{ request()->is('tentang*') ? 'text-[#A65E2E]' : 'text-gray-400 group-hover:text-[#A65E2E]' }} mr-3 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    Tentang
                </a>

                <a href="/berita" class="{{ $mobileLinkBase }} {{ request()->is('berita*') ? $mobileLinkActive : $mobileLinkDefault }}">
                    <span class="{{ request()->is('berita*') ? 'text-[#A65E2E]' : 'text-gray-400 group-hover:text-[#A65E2E]' }} mr-3 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    </span>
                    Berita
                </a>

                <a href="/galeri" class="{{ $mobileLinkBase }} {{ request()->is('galeri*') ? $mobileLinkActive : $mobileLinkDefault }}">
                    <span class="{{ request()->is('galeri*') ? 'text-[#A65E2E]' : 'text-gray-400 group-hover:text-[#A65E2E]' }} mr-3 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </span>
                    Galeri
                </a>

                <a href="/kontak" class="{{ $mobileLinkBase }} {{ request()->is('kontak*') ? $mobileLinkActive : $mobileLinkDefault }}">
                    <span class="{{ request()->is('kontak*') ? 'text-[#A65E2E]' : 'text-gray-400 group-hover:text-[#A65E2E]' }} mr-3 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </span>
                    Kontak
                </a>
            </div>

            {{-- Drawer Footer --}}
            <div class="p-6 border-t border-gray-100 bg-gray-50/50 mt-auto">
                <p class="text-[10px] text-gray-400 font-medium text-center tracking-wide uppercase">
                    &copy; {{ date('Y') }} ADI MAHFUDZ WUHADJI
                </p>
            </div>
        </div>
    </div>
</nav>