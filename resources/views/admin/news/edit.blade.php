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
                    <span class="text-gray-800">Edit</span>
                </nav>
                <div class="flex items-center gap-3">
                    <h1 class="text-3xl font-bold text-gray-900">Edit Artikel</h1>
                    {{-- Status Badge --}}
                    @php
                        $statusColors = [
                            'draft' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                            'published' => 'bg-green-100 text-green-800 border-green-200',
                            'pending' => 'bg-orange-100 text-orange-800 border-orange-200',
                        ];
                    @endphp
                    <span class="px-3 py-1 text-xs font-bold uppercase tracking-wider rounded-full border {{ $statusColors[$news->publish_status] ?? 'bg-gray-100 text-gray-800 border-gray-200' }}">
                        {{ ucfirst($news->publish_status) }}
                    </span>
                </div>
            </div>
            
            <a href="{{ route('admin.news.index') }}" class="flex items-center justify-center gap-2 px-5 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-medium hover:bg-gray-50 hover:text-gray-900 transition-all shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
        </div>

        {{-- WARNING FOR PUBLISHED NEWS --}}
        @if($news->publish_status === 'published')
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-8 rounded-r-xl flex items-start gap-3 shadow-sm">
                <svg class="w-5 h-5 text-yellow-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <div>
                    <h3 class="text-sm font-bold text-yellow-800">Perhatian: Artikel Sedang Tayang</h3>
                    <p class="text-sm text-yellow-700 mt-1">Perubahan yang Anda simpan akan langsung terlihat oleh publik. Pastikan konten sudah benar sebelum menyimpan.</p>
                </div>
            </div>
        @endif

        {{-- FORM --}}
        <form id="newsForm" action="{{ route('admin.news.update', $news) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

            {{-- 2. MAIN CONTENT CARD --}}
            <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 md:p-8 space-y-6">
                    
                    {{-- Judul --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Judul Artikel <span class="text-red-500">*</span></label>
                        <input type="text" name="title" required 
                               class="w-full px-5 py-4 text-lg font-medium rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-[#A65E2E] focus:ring-4 focus:ring-[#A65E2E]/10 transition-all placeholder-gray-400" 
                               placeholder="Tulis judul yang menarik..." value="{{ old('title', $news->title) }}">
                        @error('title') <p class="text-sm text-red-500 mt-2 flex items-center gap-1"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>{{ $message }}</p> @enderror
                    </div>

                    {{-- Deskripsi Singkat --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Ringkasan (Opsional)</label>
                        <textarea name="desc" rows="3" 
                                  class="w-full px-5 py-4 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-[#A65E2E] focus:ring-4 focus:ring-[#A65E2E]/10 transition-all placeholder-gray-400 resize-none" 
                                  placeholder="Tulis ringkasan singkat...">{{ old('desc', $news->desc) }}</textarea>
                        <div class="flex justify-between mt-2">
                            @error('desc') <p class="text-sm text-red-500">{{ $message }}</p> @else <span></span> @enderror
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
                                    <option value="" disabled>Pilih Kategori</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id', $news->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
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
                                   value="{{ old('publish_date', $news->publish_date ? $news->publish_date->format('Y-m-d\TH:i') : date('Y-m-d\TH:i')) }}">
                        </div>
                    </div>

                    {{-- Tags --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Tags / Topik</label>
                        <div id="tagsContainer" class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus-within:bg-white focus-within:border-[#A65E2E] focus-within:ring-4 focus-within:ring-[#A65E2E]/10 transition-all flex flex-wrap gap-2 items-center min-h-[56px] cursor-text">
                            {{-- Tags populated via JS --}}
                            <input type="text" id="tagInput" 
                                   class="flex-1 min-w-[120px] outline-none border-none bg-transparent text-sm text-gray-700 placeholder-gray-400 focus:ring-0 p-0" 
                                   placeholder="Ketik tag lalu tekan Enter...">
                        </div>
                        <input type="hidden" name="tags_input" id="tagsInput" value="{{ old('tags_input', $news->tags && is_array($news->tags) ? implode(',', $news->tags) : '') }}">
                        <p class="text-xs text-gray-400 mt-2">Pisahkan dengan koma atau tekan Enter.</p>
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
                            
                            {{-- Upload Prompt (Hidden if has image) --}}
                            <div id="uploadPrompt" class="p-6 transition-opacity duration-300 {{ $news->thumbnail ? 'hidden' : '' }}">
                                <div class="w-14 h-14 bg-white rounded-full shadow-sm flex items-center justify-center mx-auto mb-3 text-gray-400 group-hover:text-[#A65E2E] group-hover:scale-110 transition-all">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                                <p class="text-sm font-bold text-gray-700">Upload Gambar</p>
                                <p class="text-xs text-gray-400 mt-1">JPG, PNG (Max 2MB)</p>
                            </div>

                            {{-- Preview State (Visible if has image) --}}
                            <div id="previewContainer" class="absolute inset-0 {{ $news->thumbnail ? '' : 'hidden' }} bg-black">
                                <img id="thumbnailPreview" src="{{ $news->thumbnail ? Storage::url($news->thumbnail) : '' }}" class="w-full h-full object-cover opacity-80">
                                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity bg-black/40">
                                    <span class="px-4 py-2 bg-white/20 backdrop-blur-md rounded-lg text-white text-xs font-bold border border-white/30">Ganti Gambar</span>
                                </div>
                            </div>
                        </div>

                        <div id="imageControls" class="mt-4 {{ $news->thumbnail ? '' : 'hidden' }}">
                            <input type="text" name="caption" placeholder="Caption gambar..." value="{{ old('caption', $news->caption) }}" 
                                   class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:border-[#A65E2E] focus:ring-2 focus:ring-[#A65E2E]/10 outline-none mb-3">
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
                            {{-- Logic PHP untuk Sumber --}}
                            @php
                                $sources = old('sources', $news->sources ?? []);
                                if (is_string($sources) && !empty($sources)) $sources = json_decode($sources, true) ?? [];
                                $sources = is_array($sources) ? $sources : [];
                                if (empty($sources)) $sources = [['title' => '', 'link' => '']];
                            @endphp

                            @foreach($sources as $index => $source)
                                <div class="source-item relative group">
                                    <input type="text" name="sources[{{ $index }}][title]" value="{{ $source['title'] ?? '' }}" placeholder="Nama Media" class="w-full px-4 py-2.5 rounded-t-xl border border-gray-200 text-sm focus:border-[#A65E2E] focus:ring-0 focus:z-10 outline-none bg-gray-50 focus:bg-white mb-[-1px]">
                                    <input type="url" name="sources[{{ $index }}][link]" value="{{ $source['link'] ?? '' }}" placeholder="https://..." class="w-full px-4 py-2.5 rounded-b-xl border border-gray-200 text-sm focus:border-[#A65E2E] focus:ring-0 focus:z-10 outline-none bg-gray-50 focus:bg-white">
                                    <button type="button" class="remove-source-btn absolute top-2 right-2 text-gray-300 hover:text-red-500 hidden group-hover:block transition-colors"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    
                    {{-- Dokumentasi Pendukung --}}
                    <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <label class="block text-sm font-bold text-gray-700 uppercase tracking-wider">Dokumen</label>
                            <span class="text-xs text-gray-400"><span id="fileCount">0</span>/5 file</span>
                        </div>

                        {{-- Existing Documents --}}
                        @if($news->documents && is_array($news->documents) && count($news->documents) > 0)
                            <div class="mb-4 space-y-2" id="existingDocuments">
                                @foreach($news->documents as $index => $document)
                                    @if(is_string($document))
                                        <div class="flex items-center gap-3 p-2 bg-gray-50 rounded-lg border border-gray-100 group">
                                            <div class="w-10 h-10 rounded overflow-hidden flex-shrink-0 bg-gray-200">
                                                <img src="{{ Storage::url($document) }}" class="w-full h-full object-cover">
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-xs font-medium text-gray-700 truncate">{{ basename($document) }}</p>
                                            </div>
                                            <div class="flex gap-1">
                                                <a href="{{ Storage::url($document) }}" target="_blank" class="p-1.5 text-blue-500 hover:bg-blue-50 rounded"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></a>
                                                <button type="button" class="remove-existing-document p-1.5 text-red-500 hover:bg-red-50 rounded" data-path="{{ $document }}"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        @endif

                        <div id="documentsDropArea" class="relative w-full border-2 border-dashed border-gray-300 rounded-xl bg-gray-50 hover:bg-gray-100 hover:border-[#A65E2E] transition-all cursor-pointer p-6 text-center">
                            <input id="documentsInput" type="file" name="documents[]" multiple accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                            <div class="pointer-events-none">
                                <svg class="w-8 h-8 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                <p class="text-xs font-bold text-gray-600">Upload File</p>
                            </div>
                        </div>
                        <div id="documentsList" class="space-y-2 mt-3"></div>
                        <input type="hidden" name="removed_documents" id="removedDocuments" value="">
                    </div>
                </div>

                {{-- Kanan: Editor (Tiptap) --}}
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden h-full flex flex-col">
                        <div class="bg-gray-50/50 border-b border-gray-100 p-3 flex flex-wrap gap-1" id="tiptap-toolbar">
                            {{-- Toolbar items injected by JS --}}
                        </div>
                        
                        <div id="editor" class="flex-grow p-6 md:p-8 prose prose-lg max-w-none focus:outline-none min-h-[500px]"></div>
                        
                        <input type="hidden" name="content" id="content-input" value="{{ old('content', $news->content) }}" required />
                        @error('content') <div class="px-6 pb-4"><p class="text-sm text-red-500">{{ $message }}</p></div> @enderror
                    </div>
                </div>

            </div>

            {{-- 4. FOOTER ACTIONS --}}
            <div class="fixed bottom-0 left-0 right-0 md:static p-4 bg-white md:bg-transparent border-t border-gray-100 md:border-none shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)] md:shadow-none z-30">
                <div class="max-w-5xl mx-auto flex items-center justify-between md:justify-end gap-3">
                    
                    <a href="{{ route('admin.news.index') }}" class="hidden md:inline-block px-6 py-3 rounded-xl border border-gray-300 text-gray-700 font-bold hover:bg-gray-50 transition-all text-sm">
                        Batal
                    </a>
                    
                    <button type="submit" name="status" value="draft" class="flex-1 md:flex-none px-6 py-3 rounded-xl bg-gray-100 text-gray-700 font-bold hover:bg-gray-200 transition-all text-sm">
                        Simpan Draft
                    </button>
                    
                    <button type="submit" name="status" value="published" class="flex-[2] md:flex-none px-8 py-3 rounded-xl bg-[#111] hover:bg-[#A65E2E] text-white font-bold shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all text-sm flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Update & Publikasi
                    </button>

                </div>
            </div>

        </form>
    </div>

    {{-- Script & Styles --}}
    @vite('resources/js/news-form.js')
    
    <style>
        .ProseMirror { outline: none; min-height: 400px; }
        .ProseMirror p.is-editor-empty:first-child::before {
            color: #9ca3af; content: attr(data-placeholder); float: left; height: 0; pointer-events: none;
        }
        #tagsContainer::-webkit-scrollbar { height: 4px; }
        #tagsContainer::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 4px; }
    </style>

    {{-- JS Helper for Edit Mode --}}
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Editor Content
        setTimeout(() => {
            const content = document.getElementById('content-input').value;
            if(content && window.tiptapEditor) window.tiptapEditor.commands.setContent(content);
        }, 100);

        // Handle Existing Docs Removal
        const removedDocs = [];
        document.querySelectorAll('.remove-existing-document').forEach(btn => {
            btn.addEventListener('click', function() {
                if(confirm('Hapus dokumen ini?')) {
                    removedDocs.push(this.dataset.path);
                    document.getElementById('removedDocuments').value = removedDocs.join(',');
                    this.closest('.flex').remove();
                    updateFileCount();
                }
            });
        });

        function updateFileCount() {
            const count = document.querySelectorAll('#existingDocuments > div, #documentsList > div').length;
            document.getElementById('fileCount').textContent = count;
        }
        updateFileCount();
    });
    </script>

@endsection