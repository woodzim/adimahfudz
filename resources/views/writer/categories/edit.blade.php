@extends('layouts.writer')

@section('content')
    
    <div class="w-full">

        {{-- HEADER: Judul & Breadcrumb --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">

            <div>
                <h1 class="text-2xl font-bold text-gray-900">Edit Kategori</h1>
                <p class="text-gray-600 mt-2">Perbarui informasi kategori untuk Berita dan Galeri</p>
            </div>

            {{-- Breadcrumb --}}
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <a href="{{ route('writer.categories.index') }}" class="hover:text-p300 transition">Kategori</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-gray-900 font-medium">{{ $category->name }}</span>
            </div>

        </div>

        <form action="{{ route('writer.categories.update', $category) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- SECTION: INFORMASI KATEGORI --}}
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                
                {{-- Header Section --}}
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-900">Informasi Kategori</h2>
                    <p class="text-sm text-gray-500">Detail kategori yang akan diperbarui</p>
                </div>

                {{-- Form Content --}}
                <div class="p-6 space-y-5">
                    
                    {{-- Info Slug --}}
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-gray-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                            </svg>
                            <div class="text-sm">
                                <p class="text-gray-700 mb-1">
                                    <span class="font-medium">Slug saat ini:</span> 
                                    <code class="ml-2 bg-white px-2 py-1 rounded border border-gray-300 text-gray-800 font-mono text-xs">{{ $category->slug }}</code>
                                </p>
                                <p class="text-gray-500 text-xs mt-1">Slug akan diperbarui otomatis jika nama kategori diubah</p>
                            </div>
                        </div>
                    </div>

                    {{-- Nama Kategori --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-900 mb-2">
                            Nama Kategori <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            name="name" 
                            id="name"
                            value="{{ old('name', $category->name) }}"
                            required
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-p300 focus:ring focus:ring-p300/20 transition outline-none text-sm placeholder-gray-400"
                            placeholder="Contoh: Berita Terkini, Kegiatan, Pengumuman"
                        >
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Warning Box --}}
                    <div class="bg-amber-50 border border-amber-200 rounded-lg p-4">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-amber-600 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            <div class="text-sm text-amber-800">
                                <p class="font-medium mb-1">Perhatian!</p>
                                <p class="text-amber-700">Mengubah nama kategori akan mempengaruhi semua berita dan galeri yang menggunakan kategori ini.</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- SECTION: INFORMASI META --}}
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                
                {{-- Header Section --}}
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-900">Informasi Sistem</h2>
                    <p class="text-sm text-gray-500">Detail metadata kategori</p>
                </div>

                {{-- Meta Content --}}
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div class="space-y-1">
                            <span class="text-gray-500">Dibuat pada:</span>
                            <p class="text-gray-900 font-medium">{{ $category->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <div class="space-y-1">
                            <span class="text-gray-500">Terakhir diubah:</span>
                            <p class="text-gray-900 font-medium">{{ $category->updated_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- FOOTER ACTION BUTTONS --}}
            <div class="flex justify-end gap-3 pt-4">
                <a 
                    href="{{ route('writer.categories.index') }}" 
                    class="px-6 py-2.5 rounded-lg border border-gray-200 bg-white text-gray-700 text-sm font-medium hover:bg-gray-50 transition"
                >
                    Batal
                </a>
                <button
                    type="submit"
                    class="px-6 py-2.5 rounded-lg bg-[#100C2A] hover:bg-gray-900 text-white text-sm font-medium transition flex items-center gap-2 shadow-sm"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Perbarui Kategori
                </button>
            </div>

        </form>

    </div>

@endsection