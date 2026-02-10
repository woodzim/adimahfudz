@extends('layouts.writer')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">
            Selamat Datang, <span class="text-p300">{{ auth()->user()->name }}</span>!
        </h1>
        <p class="text-gray-600 mt-2">
            Anda login sebagai <span class="font-semibold">{{ ucfirst(auth()->user()->role) }}</span>
        </p>
    </div>

    @php
        // Writer can only see their own news stats
        $userNewsCount = auth()->user()->news()->count();
        $userDraftCount = auth()->user()->news()->where('publish_status', 'draft')->count();
        $userPublishedCount = auth()->user()->news()->where('publish_status', 'published')->count();
        
        // Total counts for reference (if you want to show them)
        $totalNewsCount = \App\Models\News::count();
        $totalDraftCount = \App\Models\News::where('publish_status', 'draft')->count();
        $totalPublishedCount = \App\Models\News::where('publish_status', 'published')->count();
        
        $totalGalleryCount = \App\Models\Gallery::count();
    @endphp

    <!-- News Statistics -->
    <div class="mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Statistik Berita Anda</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Berita Anda</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1">{{ $userNewsCount }}</p>
                        <p class="text-xs text-gray-400 mt-1">Dari total {{ $totalNewsCount }} berita</p>
                    </div>
                    <div class="p-3 bg-blue-50 rounded-lg">
                        <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Draft Anda</p>
                        <p class="text-2xl font-bold text-yellow-600 mt-1">{{ $userDraftCount }}</p>
                        <p class="text-xs text-gray-400 mt-1">Dari total {{ $totalDraftCount }} draft</p>
                    </div>
                    <div class="p-3 bg-yellow-50 rounded-lg">
                        <svg class="w-6 h-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Dipublikasi</p>
                        <p class="text-2xl font-bold text-green-600 mt-1">{{ $userPublishedCount }}</p>
                        <p class="text-xs text-gray-400 mt-1">Dari total {{ $totalPublishedCount }} dipublikasi</p>
                    </div>
                    <div class="p-3 bg-green-50 rounded-lg">
                        <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gallery Statistics (Optional for writer) -->
    <div class="mb-8">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Statistik Galeri</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Galeri</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalGalleryCount }}</p>
                    </div>
                    <div class="p-3 bg-pink-50 rounded-lg">
                        <svg class="w-6 h-6 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Aksi Cepat</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('writer.news.create') }}" class="flex items-center gap-3 p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </div>
                <div>
                    <p class="font-medium text-gray-900">Buat Berita Baru</p>
                    <p class="text-sm text-gray-500">Tulis artikel baru</p>
                </div>
            </a>
            
            <a href="{{ route('writer.news.index') }}" class="flex items-center gap-3 p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                <div class="p-2 bg-green-100 rounded-lg">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div>
                    <p class="font-medium text-gray-900">Kelola Berita</p>
                    <p class="text-sm text-gray-500">Lihat semua artikel</p>
                </div>
            </a>
            
            <a href="{{ route('writer.news.index', ['status' => 'draft']) }}" class="flex items-center gap-3 p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                <div class="p-2 bg-yellow-100 rounded-lg">
                    <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-medium text-gray-900">Edit Draft</p>
                    <p class="text-sm text-gray-500">Lanjutkan penulisan</p>
                </div>
            </a>

            <a href="{{ route('writer.gallery.create') }}" class="flex items-center gap-3 p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                <div class="p-2 bg-pink-100 rounded-lg">
                    <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </div>
                <div>
                    <p class="font-medium text-gray-900">Tambah Galeri</p>
                    <p class="text-sm text-gray-500">Upload foto baru</p>
                </div>
            </a>
            
            <a href="{{ route('writer.gallery.index') }}" class="flex items-center gap-3 p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                <div class="p-2 bg-indigo-100 rounded-lg">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-medium text-gray-900">Kelola Galeri</p>
                    <p class="text-sm text-gray-500">Lihat semua foto</p>
                </div>
            </a>
            
            <a href="{{ route('writer.categories.index') }}" class="flex items-center gap-3 p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                <div class="p-2 bg-orange-100 rounded-lg">
                    <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-medium text-gray-900">Kelola Kategori</p>
                    <p class="text-sm text-gray-500">Atur kategori berita</p>
                </div>
            </a>
        </div>
    </div>
@endsection