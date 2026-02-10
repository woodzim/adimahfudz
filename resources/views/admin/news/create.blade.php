@extends('layouts.admin')

@section('content')
    
    <div class="w-full max-w-5xl mx-auto pb-20">

        {{-- 1. HEADER & BREADCRUMB --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <nav class="flex text-xs font-medium text-gray-400 mb-1">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-600 transition-colors">Dashboard</a>
                    <span class="mx-2">/</span>
                    <a href="{{ route('admin.news.index') }}" class="hover:text-gray-600 transition-colors">Berita</a>
                    <span class="mx-2">/</span>
                    <span class="text-gray-800">Tulis Baru</span>
                </nav>
                <h1 class="text-3xl font-bold text-gray-900">Buat Artikel Baru</h1>
            </div>
            
            <a href="{{ route('admin.news.index') }}" class="flex items-center justify-center gap-2 px-5 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-medium hover:bg-gray-50 hover:text-gray-900 transition-all shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
        </div>

        {{-- FORM --}}
        <form id="newsForm" action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf

            {{-- 2. MAIN CONTENT CARD --}}
            <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 md:p-8 space-y-6">
                    
                    {{-- Judul --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Judul Artikel <span class="text-red-500">*</span></label>
                        <input type="text" name="title" required 
                               class="w-full px-5 py-4 text-lg font-medium rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-[#A65E2E] focus:ring-4 focus:ring-[#A65E2E]/10 transition-all placeholder-gray-400" 
                               placeholder="Tulis judul yang menarik..." value="{{ old('title') }}">
                        @error('title') <p class="text-sm text-red-500 mt-2 flex items-center gap-1"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>{{ $message }}</p> @enderror
                    </div>

                    {{-- Deskripsi Singkat --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Ringkasan (Opsional)</label>
                        <textarea name="desc" rows="3" 
                                  class="w-full px-5 py-4 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-[#A65E2E] focus:ring-4 focus:ring-[#A65E2E]/10 transition-all placeholder-gray-400 resize-none" 
                                  placeholder="Tulis ringkasan singkat untuk ditampilkan di daftar berita...">{{ old('desc') }}</textarea>
                        <div class="flex justify-between mt-2">
                            @error('desc') <p class="text-sm text-red-500 flex items-center gap-1"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>{{ $message }}</p> 
                            @else <span></span> @enderror
                            <p class="text-xs text-gray-400">Maksimal 200 karakter</p>
                        </div>
                    </div>

                    {{-- Grid: Kategori & Tanggal --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Kategori <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <select name="category_id" required 
                                        class="w-full px-5 py-3.5 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-[#A65E2E] focus:ring-4 focus:ring-[#A65E2E]/10 transition-all appearance-none cursor-pointer">
                                    <option value="" disabled selected>Pilih Kategori</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-500">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </div>
                            </div>
                            @error('category_id') <p class="text-sm text-red-500 mt-2">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Waktu Publikasi</label>
                            <input type="datetime-local" name="publish_date" 
                                   class="w-full px-5 py-3.5 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-[#A65E2E] focus:ring-4 focus:ring-[#A65E2E]/10 transition-all text-gray-600" 
                                   value="{{ old('publish_date', date('Y-m-d\TH:i')) }}">
                        </div>
                    </div>

                    {{-- Tags --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Tags / Topik</label>
                        <div id="tagsContainer" class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus-within:bg-white focus-within:border-[#A65E2E] focus-within:ring-4 focus-within:ring-[#A65E2E]/10 transition-all flex flex-wrap gap-2 items-center min-h-[56px] cursor-text">
                            {{-- Tags will be inserted here via JS --}}
                            <input type="text" id="tagInput" 
                                   class="flex-1 min-w-[120px] outline-none border-none bg-transparent text-sm text-gray-700 placeholder-gray-400 focus:ring-0 p-0" 
                                   placeholder="Ketik tag lalu tekan Enter...">
                        </div>
                        <input type="hidden" name="tags_input" id="tagsInput" value="{{ old('tags_input') }}">
                        <p class="text-xs text-gray-400 mt-2">Pisahkan dengan koma atau tekan Enter untuk membuat tag baru.</p>
                    </div>

                </div>
            </div>

            {{-- 3. MEDIA & EDITOR SECTION --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                {{-- Kiri: Thumbnail Upload --}}
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 p-6">
                        <label class="block text-sm font-bold text-gray-700 mb-4 uppercase tracking-wider">Gambar Utama</label>
                        
                        <input id="thumbnailInput" type="file" name="thumbnail" accept="image/*" class="hidden">
                        
                        <div id="uploadArea" class="relative w-full aspect-video lg:aspect-square border-2 border-dashed border-gray-300 rounded-2xl bg-gray-50 hover:bg-gray-100 hover:border-[#A65E2E] transition-all cursor-pointer overflow-hidden flex flex-col items-center justify-center text-center group">
                            
                            {{-- Default State --}}
                            <div id="uploadPrompt" class="p-6 transition-opacity duration-300">
                                <div class="w-14 h-14 bg-white rounded-full shadow-sm flex items-center justify-center mx-auto mb-3 text-gray-400 group-hover:text-[#A65E2E] group-hover:scale-110 transition-all">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                                <p class="text-sm font-bold text-gray-700">Upload Gambar</p>
                                <p class="text-xs text-gray-400 mt-1">JPG, PNG (Max 2MB)</p>
                            </div>

                            {{-- Preview State --}}
                            <div id="previewContainer" class="absolute inset-0 hidden bg-black">
                                <img id="thumbnailPreview" src="" class="w-full h-full object-cover opacity-80">
                                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity bg-black/40">
                                    <span class="px-4 py-2 bg-white/20 backdrop-blur-md rounded-lg text-white text-xs font-bold border border-white/30">Ganti Gambar</span>
                                </div>
                            </div>
                        </div>

                        <div id="imageControls" class="hidden mt-4">
                            <input type="text" name="caption" placeholder="Caption gambar..." class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:border-[#A65E2E] focus:ring-2 focus:ring-[#A65E2E]/10 outline-none mb-3">
                            <button type="button" id="clearThumbnailBtn" class="w-full py-2 text-xs font-bold text-red-500 hover:bg-red-50 rounded-lg transition-colors border border-transparent hover:border-red-100">
                                Hapus Gambar
                            </button>
                        </div>
                        @error('thumbnail') <p class="text-xs text-red-500 mt-2">{{ $message }}</p> @enderror
                    </div>

                    {{-- Sumber Berita --}}
                    <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <label class="block text-sm font-bold text-gray-700 uppercase tracking-wider">Sumber</label>
                            <button type="button" id="addSourceBtn" class="text-xs font-bold text-[#A65E2E] hover:underline flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Tambah
                            </button>
                        </div>
                        <div id="sourcesContainer" class="space-y-3">
                            {{-- Source Item Template --}}
                            <div class="source-item relative group">
                                <input type="text" name="sources[0][title]" placeholder="Nama Media (cth: Kompas)" class="w-full px-4 py-2.5 rounded-t-xl border border-gray-200 text-sm focus:border-[#A65E2E] focus:ring-0 focus:z-10 outline-none bg-gray-50 focus:bg-white mb-[-1px]">
                                <input type="url" name="sources[0][link]" placeholder="https://..." class="w-full px-4 py-2.5 rounded-b-xl border border-gray-200 text-sm focus:border-[#A65E2E] focus:ring-0 focus:z-10 outline-none bg-gray-50 focus:bg-white">
                                <button type="button" class="remove-source-btn absolute top-2 right-2 text-gray-300 hover:text-red-500 hidden group-hover:block transition-colors"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Kanan: Editor (Tiptap) --}}
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden h-full flex flex-col">
                        <div class="bg-gray-50/50 border-b border-gray-100 p-3 flex flex-wrap gap-1" id="tiptap-toolbar">
                            {{-- Toolbar items injected by JS --}}
                        </div>
                        
                        <div id="editor" class="flex-grow p-6 md:p-8 prose prose-lg max-w-none focus:outline-none min-h-[500px]"></div>
                        
                        <input type="hidden" name="content" id="content-input" value="{{ old('content') }}" required />
                        @error('content') <div class="px-6 pb-4"><p class="text-sm text-red-500">{{ $message }}</p></div> @enderror
                    </div>
                </div>

            </div>

            {{-- 4. FOOTER ACTIONS (Sticky Bottom Mobile) --}}
            <div class="fixed bottom-0 left-0 right-0 md:static p-4 bg-white md:bg-transparent border-t border-gray-100 md:border-none shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)] md:shadow-none z-30">
                <div class="max-w-5xl mx-auto flex items-center justify-between md:justify-end gap-3">
                    
                    <button type="submit" name="status" value="draft" class="flex-1 md:flex-none px-6 py-3 rounded-xl border border-gray-300 text-gray-700 font-bold hover:bg-gray-50 transition-all text-sm">
                        Simpan Draft
                    </button>
                    
                    <button type="submit" name="status" value="published" class="flex-[2] md:flex-none px-8 py-3 rounded-xl bg-[#111] hover:bg-[#A65E2E] text-white font-bold shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all text-sm flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Publikasi
                    </button>

                </div>
            </div>

        </form>
    </div>

    {{-- Script & Styles --}}
    @vite('resources/js/news-form.js')
    
    <style>
        /* Tiptap Custom Styles for this page */
        .ProseMirror { outline: none; min-height: 400px; }
        .ProseMirror p.is-editor-empty:first-child::before {
            color: #9ca3af;
            content: attr(data-placeholder);
            float: left;
            height: 0;
            pointer-events: none;
        }
        /* Custom Scrollbar for Tags */
        #tagsContainer::-webkit-scrollbar { height: 4px; }
        #tagsContainer::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 4px; }
    </style>

@endsection