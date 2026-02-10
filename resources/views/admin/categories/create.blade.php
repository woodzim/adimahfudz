@extends('layouts.admin')

@section('content')
    
    <div class="w-full">

        {{-- HEADER: Judul & Breadcrumb --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
            
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Tambah Kategori</h1>
                <p class="text-gray-600 mt-2">Buat kategori baru untuk mengorganisir konten</p>
            </div>
         
            {{-- Breadcrumb --}}
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <a href="{{ route('admin.categories.index') }}" class="hover:text-p300 transition">Kategori</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-gray-900 font-medium">Tambah Baru</span>
            </div>

        </div>

        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-6">
            @csrf

            {{-- SECTION: INFORMASI KATEGORI --}}
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                
                {{-- Header Section --}}
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-900">Informasi Kategori</h2>
                    <p class="text-sm text-gray-500">Detail kategori yang akan dibuat</p>
                </div>

                {{-- Form Content --}}
                <div class="p-6 space-y-5">
                    
                    {{-- Nama Kategori --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-900 mb-2">
                            Nama Kategori <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            name="name" 
                            id="name"
                            value="{{ old('name') }}"
                            required
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-p300 focus:ring focus:ring-p300/20 transition outline-none text-sm placeholder-gray-400"
                            placeholder="Contoh: Berita Terkini, Kegiatan, Pengumuman"
                        >
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-2 text-xs text-gray-500">Slug akan dibuat otomatis berdasarkan nama kategori</p>
                    </div>

                    {{-- Tips Box --}}
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-blue-600 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                            </svg>
                            <div class="text-sm text-blue-800">
                                <p class="font-medium mb-1">Tips penamaan kategori:</p>
                                <ul class="list-disc list-inside space-y-1 text-blue-700">
                                    <li>Gunakan nama yang jelas dan mudah dipahami</li>
                                    <li>Hindari nama yang terlalu panjang</li>
                                    <li>Pastikan nama unik dan tidak duplikat</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- FOOTER ACTION BUTTONS --}}
            <div class="flex justify-end gap-3 pt-4">
                <a 
                    href="{{ route('admin.categories.index') }}" 
                    class="px-6 py-2.5 rounded-lg border border-gray-200 bg-white text-gray-700 text-sm font-medium hover:bg-gray-50 transition"
                >
                    Batal
                </a>
                <button 
                    type="submit" 
                    class="px-6 py-2.5 rounded-lg bg-p300 text-white text-sm font-medium hover:bg-p400 transition flex items-center gap-2 shadow-sm"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Kategori
                </button>
            </div>

        </form>

    </div>

@endsection