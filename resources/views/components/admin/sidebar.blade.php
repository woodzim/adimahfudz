<aside class="fixed inset-y-0 left-0 z-50 w-72 transition-transform duration-300 transform lg:translate-x-0 p-4"
       :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
    
    {{-- MAIN CONTAINER (FLOATING CARD STYLE) --}}
    <div class="h-full w-full bg-white rounded-[2rem] shadow-2xl shadow-gray-200/50 flex flex-col overflow-hidden border border-gray-100">
        
        {{-- 1. LOGO AREA --}}
        <div class="h-24 flex items-center justify-center border-b border-dashed border-gray-100 relative">
            {{-- Decorative Dot --}}
            <div class="absolute top-4 right-4 w-2 h-2 rounded-full bg-green-400 animate-pulse"></div>
            
            <a href="{{ route('admin.dashboard') }}" class="group block hover:scale-105 transition-transform duration-300">
                <img src="{{ asset('images/logoadimahfudz.png') }}" alt="Logo" class="h-10 w-auto object-contain">
            </a>
        </div>

        {{-- 2. MENU ITEMS --}}
        <nav class="flex-1 px-4 py-6 space-y-8 overflow-y-auto custom-scrollbar">
            
            {{-- DASHBOARD --}}
            <div>
                <div class="px-4 mb-3 flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-gray-300"></span>
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Workspace</span>
                </div>
                
                <a href="{{ auth()->user()->isSuperAdmin() || auth()->user()->role === 'admin' ? route('admin.dashboard') : route('writer.dashboard') }}" 
                   class="relative flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all duration-300 group overflow-hidden {{ request()->routeIs('admin.dashboard', 'writer.dashboard') ? 'bg-[#1A1A1A] text-white shadow-lg' : 'text-gray-500 hover:bg-gray-50' }}">
                    
                    {{-- Active Indicator --}}
                    @if(request()->routeIs('admin.dashboard', 'writer.dashboard'))
                        <div class="absolute inset-y-0 left-0 w-1 bg-[#A65E2E]"></div>
                    @endif

                    <svg class="w-5 h-5 {{ request()->routeIs('admin.dashboard', 'writer.dashboard') ? 'text-[#A65E2E]' : 'text-gray-400 group-hover:text-gray-900' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    <span class="font-bold text-sm tracking-wide">Dashboard</span>
                </a>
            </div>

            {{-- KONTEN --}}
            <div>
                <div class="px-4 mb-3 flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-gray-300"></span>
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Editorial</span>
                </div>
                
                <div class="space-y-1">
                    {{-- Berita --}}
                    @if(auth()->user()->isSuperAdmin() || auth()->user()->role === 'admin')
                        <a href="{{ route('admin.news.index') }}" 
                           class="relative flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.news.*') ? 'bg-[#FFF0E6] text-[#A65E2E] font-bold' : 'text-gray-500 hover:bg-gray-50' }}">
                            <svg class="w-5 h-5 {{ request()->routeIs('admin.news.*') ? 'text-[#A65E2E]' : 'text-gray-400 group-hover:text-gray-900' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                            <span class="text-sm">Berita</span>
                        </a>
                    @elseif(auth()->user()->role === 'writer')
                        <a href="{{ route('writer.news.index') }}" 
                           class="relative flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('writer.news.*') ? 'bg-[#FFF0E6] text-[#A65E2E] font-bold' : 'text-gray-500 hover:bg-gray-50' }}">
                            <svg class="w-5 h-5 {{ request()->routeIs('writer.news.*') ? 'text-[#A65E2E]' : 'text-gray-400 group-hover:text-gray-900' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            <span class="text-sm">Artikel Saya</span>
                        </a>
                    @endif

                    {{-- Galeri --}}
                    @if(auth()->user()->isSuperAdmin() || auth()->user()->role === 'admin')
                        <a href="{{ route('admin.gallery.index') }}" 
                           class="relative flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.gallery.*') ? 'bg-[#FFF0E6] text-[#A65E2E] font-bold' : 'text-gray-500 hover:bg-gray-50' }}">
                            <svg class="w-5 h-5 {{ request()->routeIs('admin.gallery.*') ? 'text-[#A65E2E]' : 'text-gray-400 group-hover:text-gray-900' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span class="text-sm">Galeri Media</span>
                        </a>
                    @endif
                </div>
            </div>

            {{-- MANAJEMEN --}}
            @if(auth()->user()->isSuperAdmin() || auth()->user()->role === 'admin')
                <div>
                    <div class="px-4 mb-3 flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-gray-300"></span>
                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">System</span>
                    </div>
                    
                    <div class="space-y-1">
                        <a href="{{ route('admin.categories.index') }}" 
                           class="relative flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.categories.*') ? 'bg-[#FFF0E6] text-[#A65E2E] font-bold' : 'text-gray-500 hover:bg-gray-50' }}">
                            <svg class="w-5 h-5 {{ request()->routeIs('admin.categories.*') ? 'text-[#A65E2E]' : 'text-gray-400 group-hover:text-gray-900' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            <span class="text-sm">Kategori</span>
                        </a>

                        <a href="{{ route('admin.users.index') }}" 
                           class="relative flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.users.*') ? 'bg-[#FFF0E6] text-[#A65E2E] font-bold' : 'text-gray-500 hover:bg-gray-50' }}">
                            <svg class="w-5 h-5 {{ request()->routeIs('admin.users.*') ? 'text-[#A65E2E]' : 'text-gray-400 group-hover:text-gray-900' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            <span class="text-sm">Pengguna</span>
                        </a>
                    </div>
                </div>
            @endif

            {{-- AKUN --}}
            <div>
                <div class="px-4 mb-3 flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-gray-300"></span>
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Account</span>
                </div>
                <a href="{{ route('admin.profile.edit') }}" 
                   class="relative flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.profile.*') ? 'bg-[#FFF0E6] text-[#A65E2E] font-bold' : 'text-gray-500 hover:bg-gray-50' }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('admin.profile.*') ? 'text-[#A65E2E]' : 'text-gray-400 group-hover:text-gray-900' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span class="text-sm">Pengaturan</span>
                </a>
            </div>

        </nav>

        {{-- 3. LOGOUT AREA --}}
        <div class="p-4 border-t border-dashed border-gray-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center justify-between px-4 py-3 rounded-2xl text-red-500 bg-red-50 hover:bg-red-500 hover:text-white transition-all duration-300 group">
                    <span class="text-sm font-bold">Keluar</span>
                    <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center text-red-500 group-hover:text-red-500 shadow-sm">
                        <svg class="w-4 h-4 transform group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </div>
                </button>
            </form>
        </div>

    </div>
</aside>