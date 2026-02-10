<aside class="w-64 h-screen bg-[#100C2A] text-white flex flex-col fixed left-0 top-0 z-50 transition-transform duration-300"
       :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
    
    {{-- 1. LOGO AREA --}}
    <div class="h-20 flex items-center justify-center px-6 border-b border-white/10">
        <a href="{{ route('writer.dashboard') }}" class="cursor-pointer hover:opacity-80 transition-opacity">
            <img src="{{ asset('images/logoadimahfudz.png') }}" alt="Logo" class="h-10 w-auto">
        </a>
    </div>

    {{-- 2. MENU ITEMS --}}
    <nav class="flex-1 px-4 py-6 space-y-6 overflow-y-auto">
        
        {{-- Dashboard --}}
        <a href="{{ route('writer.dashboard') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 group {{ request()->routeIs('writer.dashboard') ? 'bg-p300 text-white shadow-lg shadow-p300/50' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
            <span class="font-medium">Dashboard</span>
        </a>

        {{-- PUBLIKASI SECTION --}}
        <div>
            <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Publikasi</h3>
            <div class="space-y-2">
                {{-- Berita --}}
                <a href="{{ route('writer.news.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 group {{ request()->routeIs('writer.news.*') ? 'bg-p300 text-white shadow-lg shadow-p300/50' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    <span class="font-medium">Berita</span>
                </a>

                {{-- Galeri --}}
                <a href="{{ route('writer.gallery.index') }}" 
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 group {{ request()->routeIs('writer.gallery.*') ? 'bg-p300 text-white shadow-lg shadow-p300/50' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span class="font-medium">Galeri</span>
                </a>
            </div>
        </div>

        {{-- KELOLA SECTION --}}
        <div>
            <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Kelola</h3>
            <div class="space-y-2">
                {{-- Kelola Kategori --}}
                <a href="{{ route('writer.categories.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 group {{ request()->routeIs('writer.categories.*') ? 'bg-p300 text-white shadow-lg shadow-p300/50' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                    <span class="font-medium">Kelola Kategori</span>
                </a>
            </div>
        </div>

        {{-- PENGATURAN SECTION --}}
        <div>
            <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Pengaturan</h3>
            <div class="space-y-2">
                {{-- Profil --}}
                <a href="{{ route('writer.profile.edit') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 group {{ request()->routeIs('writer.profile.*') ? 'bg-p300 text-white shadow-lg shadow-p300/50' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span class="font-medium">Profil</span>
                </a>
            </div>
        </div>

    </nav>

    {{-- 3. LOGOUT SECTION --}}
    <div class="p-4 border-t border-white/10">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex items-center gap-3 px-4 py-3 w-full rounded-xl text-red-400 hover:bg-red-500/10 hover:text-red-500 transition-all duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                <span class="font-medium">Keluar</span>
            </button>
        </form>
    </div>
</aside>