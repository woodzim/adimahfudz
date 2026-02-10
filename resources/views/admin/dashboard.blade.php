@extends('layouts.admin')

@section('content')
    
    {{-- 1. WELCOME BANNER --}}
    <div class="relative bg-gradient-to-r from-[#1A1A1A] to-[#2D2D2D] rounded-[2rem] p-8 md:p-10 mb-10 overflow-hidden shadow-2xl shadow-gray-200/50 text-white">
        <div class="relative z-10">
            <h1 class="text-3xl md:text-4xl font-bold mb-2">
                Selamat Datang, <span class="text-[#A65E2E]">{{ explode(' ', auth()->user()->name)[0] }}</span>! 👋
            </h1>
            <p class="text-gray-400 text-lg max-w-2xl">
                Anda login sebagai <span class="font-bold text-white uppercase tracking-wider bg-white/10 px-2 py-0.5 rounded text-sm ml-1">{{ ucfirst(auth()->user()->role) }}</span>. 
                Siap untuk mengelola konten dan memantau performa hari ini?
            </p>
        </div>
        
        {{-- Decorative Pattern --}}
        <div class="absolute right-0 top-0 h-full w-1/3 bg-gradient-to-l from-[#A65E2E]/20 to-transparent pointer-events-none"></div>
        <div class="absolute -right-10 -bottom-20 w-64 h-64 bg-[#A65E2E]/10 rounded-full blur-3xl"></div>
    </div>

    @php
        $totalNewsCount = \App\Models\News::count();
        $draftCount = \App\Models\News::where('publish_status', 'draft')->count();
        $publishedCount = \App\Models\News::where('publish_status', 'published')->count();
        
        $totalUserCount = \App\Models\User::count();
        $adminCount = \App\Models\User::where('role', 'admin')->count();
        $writerCount = \App\Models\User::where('role', 'writer')->count();
        
        $totalGalleryCount = \App\Models\Gallery::count();
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10">
        
        {{-- 2. STATISTIK BERITA (Main Card) --}}
        <div class="lg:col-span-2 bg-white rounded-[2rem] p-8 shadow-sm border border-gray-100 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Overview Berita</h3>
                    <p class="text-sm text-gray-500">Statistik publikasi artikel</p>
                </div>
                <div class="p-2 bg-[#FFF0E6] rounded-xl text-[#A65E2E]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100">
                    <p class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-1">Total</p>
                    <p class="text-3xl font-black text-gray-900">{{ $totalNewsCount }}</p>
                </div>
                <div class="p-4 bg-green-50 rounded-2xl border border-green-100">
                    <p class="text-xs text-green-600 font-bold uppercase tracking-wider mb-1">Terbit</p>
                    <p class="text-3xl font-black text-green-700">{{ $publishedCount }}</p>
                </div>
                <div class="p-4 bg-yellow-50 rounded-2xl border border-yellow-100">
                    <p class="text-xs text-yellow-600 font-bold uppercase tracking-wider mb-1">Draft</p>
                    <p class="text-3xl font-black text-yellow-700">{{ $draftCount }}</p>
                </div>
            </div>
        </div>

        {{-- 3. STATISTIK GALERI (Compact Card) --}}
        <div class="bg-[#A65E2E] rounded-[2rem] p-8 shadow-xl shadow-[#A65E2E]/20 text-white flex flex-col justify-between relative overflow-hidden group">
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold">Galeri Foto</h3>
                    <svg class="w-6 h-6 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <p class="text-5xl font-black mb-2">{{ $totalGalleryCount }}</p>
                <p class="text-white/70 text-sm">Dokumentasi kegiatan tersimpan</p>
            </div>
            
            {{-- Decoration --}}
            <div class="absolute -right-6 -bottom-6 w-32 h-32 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
        </div>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10">
        
        {{-- 4. STATISTIK PENGGUNA --}}
        <div class="bg-white rounded-[2rem] p-8 shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-900 mb-6">Pengguna Sistem</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-3 rounded-xl bg-gray-50">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-2 rounded-full bg-indigo-500"></div>
                        <span class="text-sm font-medium text-gray-600">Administrator</span>
                    </div>
                    <span class="font-bold text-gray-900">{{ $adminCount }}</span>
                </div>
                <div class="flex items-center justify-between p-3 rounded-xl bg-gray-50">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-2 rounded-full bg-teal-500"></div>
                        <span class="text-sm font-medium text-gray-600">Writers</span>
                    </div>
                    <span class="font-bold text-gray-900">{{ $writerCount }}</span>
                </div>
                <div class="pt-4 mt-2 border-t border-gray-100 flex justify-between items-center">
                    <span class="text-sm text-gray-400">Total Akun</span>
                    <span class="text-xl font-bold text-gray-900">{{ $totalUserCount }}</span>
                </div>
            </div>
        </div>

        {{-- 5. AKSI CEPAT (Grid 2 Kolom) --}}
        <div class="lg:col-span-2">
            <h3 class="text-lg font-bold text-gray-900 mb-6 px-2">Aksi Cepat</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                
                <a href="{{ route('admin.news.create') }}" class="group flex flex-col items-center justify-center p-6 bg-white rounded-2xl border border-gray-100 hover:border-[#A65E2E]/30 hover:shadow-lg hover:shadow-[#A65E2E]/5 transition-all duration-300 text-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </div>
                    <span class="text-sm font-bold text-gray-700 group-hover:text-blue-600">Tulis Berita</span>
                </a>

                <a href="{{ route('admin.gallery.create') }}" class="group flex flex-col items-center justify-center p-6 bg-white rounded-2xl border border-gray-100 hover:border-[#A65E2E]/30 hover:shadow-lg hover:shadow-[#A65E2E]/5 transition-all duration-300 text-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-pink-50 text-pink-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <span class="text-sm font-bold text-gray-700 group-hover:text-pink-600">Upload Foto</span>
                </a>

                <a href="{{ route('admin.users.index') }}" class="group flex flex-col items-center justify-center p-6 bg-white rounded-2xl border border-gray-100 hover:border-[#A65E2E]/30 hover:shadow-lg hover:shadow-[#A65E2E]/5 transition-all duration-300 text-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <span class="text-sm font-bold text-gray-700 group-hover:text-purple-600">User Baru</span>
                </a>

                <a href="{{ route('admin.categories.index') }}" class="group flex flex-col items-center justify-center p-6 bg-white rounded-2xl border border-gray-100 hover:border-[#A65E2E]/30 hover:shadow-lg hover:shadow-[#A65E2E]/5 transition-all duration-300 text-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-orange-50 text-orange-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    </div>
                    <span class="text-sm font-bold text-gray-700 group-hover:text-orange-600">Kategori</span>
                </a>

            </div>
        </div>

    </div>

@endsection