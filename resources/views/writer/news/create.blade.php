@extends('layouts.writer')

@section('content')

    <div class="w-full">

        {{-- HEADER --}}
        <div class="mb-6">
            <div class="flex items-center gap-4">
                <a href="{{ route('writer.news.index') }}" class="p-3 rounded-xl bg-white border border-gray-200 hover:bg-gray-50 text-gray-600 transition-all shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Tambah Berita Baru</h1>
                    <p class="text-gray-600 mt-2">Unggah berita terbaru APBMI</p>
                </div>
            </div>
        </div>

        
        {{-- FORM --}}
        <form id="newsForm" action="{{ route('writer.news.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf   

            {{-- SECTION 1: INFORMASI UTAMA --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                
                <div class="bg-gray-50 border-b border-gray-200 px-4 md:px-6 py-5">
                    <h2 class="text-lg font-bold text-gray-900">Informasi Utama</h2>
                    <p class="text-sm text-gray-500 mt-1">Isi detail informasi berita</p>
                </div>

                <div class="p-4 md:p-6 space-y-6">
                    {{-- Judul --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-900 mb-2">
                            Judul Berita <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            name="title" 
                            required 
                            class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none text-gray-900" 
                            placeholder="Masukkan judul berita..." 
                            value="{{ old('title') }}"
                        >
                        @error('title')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Deskripsi Singkat --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-900 mb-2">
                            Deskripsi Singkat (Opsional)
                        </label>
                        <textarea 
                            name="desc" 
                            rows="3" 
                            class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none resize-none text-gray-900" 
                            placeholder="Ringkasan singkat berita ini..."
                        >{{ old('desc') }}</textarea>
                        <p class="text-xs text-gray-400 mt-2 text-right">Maks. 200 karakter</p>
                        @error('desc')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Grid: Tanggal & Kategori --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-900 mb-2">
                                Tanggal & Waktu Publikasi
                            </label>
                            <input 
                                type="datetime-local" 
                                name="publish_date" 
                                class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none text-gray-600" 
                                value="{{ old('publish_date', date('Y-m-d\TH:i')) }}"
                            >
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-900 mb-2">
                                Kategori <span class="text-red-500">*</span>
                            </label>
                            <select 
                                name="category_id" 
                                required 
                                class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none bg-white text-gray-900"
                            >
                                <option value="" disabled selected>Pilih Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Tags --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-900 mb-2">Tags</label>
                        <div class="relative">
                            <div id="tagsContainer" class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus-within:border-blue-500 focus-within:ring-4 focus-within:ring-blue-500/10 transition-all bg-white flex flex-wrap gap-2 items-center min-h-[52px] cursor-text">
                                <input 
                                    type="text" 
                                    id="tagInput" 
                                    class="flex-1 min-w-[120px] outline-none border-none focus:outline-none focus:ring-0 text-sm text-gray-900 bg-transparent" 
                                    placeholder="Ketik tag dan tekan Enter atau koma..."
                                    style="box-shadow: none !important; padding: 0;"
                                >
                            </div>
                            <input type="hidden" name="tags_input" id="tagsInput" value="{{ old('tags_input', old('tags') ? implode(',', old('tags')) : '') }}">
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Tekan Enter atau koma untuk menambah tag</p>
                    </div>
                </div>

            </div>

            {{-- SECTION 2: KONTEN & GAMBAR --}}
            <div class="space-y-6">
                <div class="border-b border-gray-200 pb-4">
                    <h2 class="text-xl font-bold text-gray-900">Konten & Media</h2>
                    <p class="text-sm text-gray-500 mt-1">Upload gambar dan tulis konten berita</p>
                </div>

                {{-- Upload Gambar --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 md:p-6">
                    <label class="block text-sm font-bold text-gray-900 mb-4">
                        Gambar Utama (Thumbnail)
                    </label>
                    
                    <input id="thumbnailInput" type="file" name="thumbnail" accept="image/*" class="hidden">
                    
                    <div id="uploadArea" class="relative w-full border-2 border-dashed border-gray-300 rounded-2xl bg-gray-50 hover:bg-gray-100 hover:border-blue-400 transition-all cursor-pointer overflow-hidden">
                        
                        <div id="uploadPrompt" class="flex flex-col items-center justify-center text-center p-8 sm:p-12">
                            <div class="w-16 h-16 bg-blue-500 rounded-2xl shadow-lg flex items-center justify-center mb-4">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                </svg>
                            </div>
                            <p class="text-gray-900 font-bold text-base mb-1">Klik atau drag & drop untuk upload</p>
                            <p class="text-gray-500 text-sm">JPG, PNG, WEBP (Maks. 10MB)</p>
                        </div>

                        <div id="previewContainer" class="hidden relative">
                            <img id="thumbnailPreview" src="" alt="Preview" class="w-full h-auto max-h-64 sm:max-h-96 object-contain">
                            <div class="absolute inset-0 bg-black bg-opacity-0 hover:bg-opacity-10 transition flex items-center justify-center">
                                <button type="button" id="changeImageBtn" class="opacity-0 hover:opacity-100 px-6 py-3 bg-white rounded-xl shadow-lg text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-all">
                                    Ganti Gambar
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="imageControls" class="hidden mt-4 space-y-3">
                        <button type="button" id="clearThumbnailBtn" class="w-full px-4 py-3 bg-red-50 text-red-600 rounded-xl text-sm font-semibold hover:bg-red-100 transition-all flex items-center justify-center gap-2 border border-red-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Hapus Gambar
                        </button>
                        <input 
                            type="text" 
                            name="caption" 
                            class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none" 
                            placeholder="Caption gambar (opsional)..." 
                            value="{{ old('caption') }}"
                        >
                    </div>

                    <div id="fileError" class="text-sm text-red-600 mt-3 hidden"></div>
                    @error('thumbnail')
                        <p class="text-sm text-red-600 mt-3">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Konten Berita (Tiptap) --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 md:p-6">
                    <label class="block text-sm font-bold text-gray-900 mb-4">
                        Konten Berita <span class="text-red-500">*</span>
                    </label>

                    <div id="tiptap-toolbar" class="bg-gray-50 border-2 border-gray-200 rounded-t-xl p-2 sm:p-3 flex flex-wrap gap-1 sm:gap-2 items-center">
                        {{-- Toolbar will be populated by JavaScript --}}
                    </div>
                    
                    <div id="editor" class="w-full border-2 border-t-0 border-gray-200 rounded-b-xl bg-white min-h-[250px] sm:min-h-[350px] p-4 sm:p-5 focus-within:border-blue-500 transition-all prose prose-sm max-w-none" style="outline: none;">
                        {{-- Editor content --}}
                    </div>
                    
                    <input type="hidden" name="content" id="content-input" value="{{ old('content') }}" required />
                    @error('content')
                        <p class="text-sm text-red-600 mt-3">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Tautan Sumber Berita --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 md:p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-sm font-bold text-gray-900 mb-1 px-1">Tautan Sumber Berita (Opsional)</h3>
                        <p class="text-xs text-gray-500 px-1">Tambahkan referensi dari media lain</p>
                    </div>
                    <button type="button" id="addSourceBtn" class="flex items-center gap-2 px-4 py-2 bg-blue-50 text-blue-600 rounded-xl text-sm font-semibold hover:bg-blue-100 transition-all border border-blue-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Sumber
                    </button>
                </div>

                <div id="sourcesContainer" class="space-y-4">
                    <div class="source-item flex flex-col sm:flex-row sm:items-start gap-4 p-4 rounded-xl border border-gray-200">
                        <div class="flex-1 space-y-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-2">
                                    Nama Media
                                </label>
                                <input 
                                    type="text" 
                                    name="sources[0][title]" 
                                    class="w-full px-3 py-2.5 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 transition-all outline-none text-sm text-gray-700 bg-white" 
                                    placeholder="Contoh: Kompas, CNN Indonesia, Detik.com"
                                >
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-2">
                                    Link Sumber
                                </label>
                                <input 
                                    type="url" 
                                    name="sources[0][link]" 
                                    class="w-full px-3 py-2.5 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 transition-all outline-none text-sm text-gray-700 bg-white" 
                                    placeholder="https://example.com/berita"
                                >
                            </div>
                        </div>
                        {{-- Tombol hapus --}}
                        <button type="button" class="remove-source-btn text-red-500 hover:text-red-700 p-2 mt-2 sm:mt-0 sm:ml-auto">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </div>
                </div>
                
                {{-- Informasi maksimal sumber --}}
                <p class="text-xs text-gray-500 mt-4">Maksimal 5 sumber yang dapat ditambahkan</p>
            </div>

            {{-- Dokumentasi Pendukung (Drag & Drop) --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 md:p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-sm font-bold text-gray-900 mb-1">Dokumentasi Pendukung (Opsional)</h3>
                        <p class="text-xs text-gray-500">Upload maksimal 5 gambar pendukung (JPG, PNG, WEBP)</p>
                    </div>
                    <div class="text-xs text-gray-500">
                        <span id="fileCount">0</span>/5 file
                    </div>
                </div>

                {{-- Drag & Drop Area --}}
                <div id="documentsDropArea" class="relative w-full border-2 border-dashed border-gray-300 rounded-2xl bg-gray-50 hover:bg-gray-100 hover:border-blue-400 transition-all cursor-pointer overflow-hidden mb-4">
                    <input id="documentsInput" type="file" name="documents[]" multiple accept="image/*,.jpg,.jpeg,.png,.webp" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    
                    <div class="flex flex-col items-center justify-center text-center p-10">
                        <div class="w-16 h-16 bg-blue-500 rounded-2xl shadow-lg flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                            </svg>
                        </div>
                        <p class="text-gray-900 font-bold text-base mb-1">Drag & drop file di sini</p>
                        <p class="text-gray-500 text-sm">atau klik untuk memilih file</p>
                        <p class="text-gray-400 text-xs mt-2">Maks. 5 file, 10MB per file</p>
                    </div>
                </div>

                {{-- File List Preview --}}
                <div id="documentsList" class="space-y-3">
                    {{-- File previews will appear here --}}
                </div>

                {{-- Error Message --}}
                <div id="documentsError" class="text-sm text-red-600 mt-3 hidden"></div>
                @error('documents.*')
                    <p class="text-sm text-red-600 mt-3">{{ $message }}</p>
                @enderror
            </div>

            {{-- SECTION 3: ACTIONS --}}
            <div class="flex flex-col-reverse md:flex-row justify-end gap-4 pt-6 pb-20">
                <button type="reset" class="px-8 py-3 rounded-xl border-2 border-gray-300 text-gray-700 font-semibold hover:bg-gray-50 transition-all w-full md:w-auto">
                    Reset Form
                </button>
                <button type="submit" name="status" value="draft" class="px-8 py-3 rounded-xl border-2 border-gray-300 text-yellow-500 font-semibold hover:bg-gray-50 transition-all w-full md:w-auto">
                    Simpan Draft
                </button>
                <button type="submit" name="status" value="published" class="px-8 py-3 rounded-xl bg-blue-500 text-white font-semibold hover:bg-blue-600 shadow-lg transition-all w-full md:w-auto">
                    Publikasikan Sekarang
                </button>
            </div>

        </form>

    </div>

    {{-- Tiptap Editor Styles --}}
    <style>
        /* Basic Editor Styles */
    .ProseMirror {
        outline: none !important;
        min-height: 320px;
        line-height: 1.75;
        color: #1f2937;
    }

    .ProseMirror p.is-editor-empty:first-child::before {
        color: #9ca3af;
        content: attr(data-placeholder);
        float: left;
        height: 0;
        pointer-events: none;
    }

    /* Typography - Editor Headings with proper sizes */
    .ProseMirror h1, 
    .ProseMirror .editor-heading[data-level="1"] { 
        font-size: 2em !important; 
        font-weight: 700 !important;
        margin: 1em 0 0.5em 0; 
        line-height: 1.2;
        color: #111827;
    }

    .ProseMirror h2,
    .ProseMirror .editor-heading[data-level="2"] { 
        font-size: 1.5em !important; 
        font-weight: 700 !important;
        margin: 0.9em 0 0.5em 0; 
        line-height: 1.3;
        color: #111827;
    }

    .ProseMirror h3,
    .ProseMirror .editor-heading[data-level="3"] { 
        font-size: 1.25em !important; 
        font-weight: 700 !important;
        margin: 0.8em 0 0.5em 0; 
        line-height: 1.4;
        color: #111827;
    }

    .ProseMirror p { 
        margin: 0.75em 0; 
        line-height: 1.75;
    }

    /* Lists with proper bullet/number display */
    .ProseMirror ul { 
        list-style-type: disc;
        list-style-position: outside;
        padding-left: 1.5em;
        margin: 1em 0;
    }

    .ProseMirror ol { 
        list-style-type: decimal;
        list-style-position: outside;
        padding-left: 1.5em;
        margin: 1em 0;
    }

    .ProseMirror li { 
        margin: 0.5em 0;
        padding-left: 0.25em;
    }

    .ProseMirror li p {
        margin: 0.25em 0;
    }

    /* Nested lists */
    .ProseMirror ul ul,
    .ProseMirror ol ol,
    .ProseMirror ul ol,
    .ProseMirror ol ul {
        margin: 0.5em 0;
    }

    .ProseMirror blockquote {
        border-left: 4px solid #e5e7eb;
        padding-left: 1em;
        margin: 1.5em 0;
        color: #6b7280;
        font-style: italic;
    }

    /* Resizable Image Container */
    .ProseMirror .image-resizer-container {
        position: relative;
        display: inline-block;
        max-width: 100%;
        margin: 1.5em auto;
        text-align: center;
    }

    /* Images in Editor */
    .ProseMirror img,
    .ProseMirror .editor-image {
        max-width: 100%;
        height: auto;
        border-radius: 0.5rem;
        display: block;
        cursor: pointer;
        transition: box-shadow 0.2s ease, transform 0.2s ease;
    }

    .ProseMirror img:hover,
    .ProseMirror .editor-image:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .ProseMirror img.ProseMirror-selectednode,
    .ProseMirror .image-resizer-container.ProseMirror-selectednode img {
        outline: 3px solid #3b82f6;
        outline-offset: 2px;
        box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3);
    }

    /* Resize Handle Styles */
    .image-resizer-container .resize-handle {
        position: absolute;
        bottom: -5px;
        right: -5px;
        width: 20px;
        height: 20px;
        background: #3b82f6;
        border: 2px solid white;
        border-radius: 50%;
        cursor: nwse-resize;
        opacity: 0;
        transition: all 0.2s ease;
        z-index: 10;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }

    .image-resizer-container:hover .resize-handle {
        opacity: 1;
        transform: scale(1.1);
    }

    .image-resizer-container.is-resizing .resize-handle {
        opacity: 1;
        background: #2563eb;
        transform: scale(1.2);
    }

    .image-resizer-container.is-resizing img {
        opacity: 0.8;
        box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3);
    }

    .image-resizer-container::before,
    .image-resizer-container::after {
        content: '';
        position: absolute;
        background: #3b82f6;
        opacity: 0;
        transition: opacity 0.2s ease;
        pointer-events: none;
    }

    .image-resizer-container.is-resizing::before {
        left: 0;
        right: 0;
        bottom: -1px;
        height: 2px;
        opacity: 0.5;
    }

    .image-resizer-container.is-resizing::after {
        top: 0;
        bottom: 0;
        right: -1px;
        width: 2px;
        opacity: 0.5;
    }

    /* Link Styles */
    .ProseMirror a {
        color: #3b82f6;
        text-decoration: underline;
    }

    .ProseMirror strong { 
        font-weight: 700; 
    }

    .ProseMirror em { 
        font-style: italic; 
    }

    .ProseMirror u { 
        text-decoration: underline; 
    }

    .ProseMirror code {
        background-color: #f3f4f6;
        padding: 0.2em 0.4em;
        border-radius: 0.25rem;
        font-family: monospace;
        font-size: 0.9em;
        color: #dc2626;
    }

    /* Toolbar Button Styles */
    .toolbar-btn {
        padding: 0.5rem 0.75rem;
        border-radius: 0.75rem;
        font-size: 0.875rem;
        font-weight: 600;
        color: #374151;
        background-color: white;
        border: 1px solid #e5e7eb;
        cursor: pointer;
        transition: all 0.15s;
    }

    .toolbar-btn:hover {
        background-color: #f9fafb;
        border-color: #d1d5db;
    }

    .toolbar-btn.is-active {
        background-color: #dbeafe;
        color: #3b82f6;
        border-color: #93c5fd;
    }

    .toolbar-separator {
        width: 1px;
        height: 1.5rem;
        background-color: #e5e7eb;
        margin: 0 0.25rem;
    }

    /* Notification Animations */
    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideOutDown {
        from {
            opacity: 1;
            transform: translateY(0);
        }
        to {
            opacity: 0;
            transform: translateY(20px);
        }
    }

    /* Other Styles */
    #documentsDropArea.dragover {
        border-color: #3b82f6 !important;
        background-color: #eff6ff !important;
        transform: scale(1.02);
        transition: all 0.2s ease;
    }

    .source-item {
        animation: slideIn 0.3s ease-out;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    #documentsList .remove-file-btn {
        transition: all 0.2s ease;
    }

    #documentsList .remove-file-btn:hover {
        transform: scale(1.1);
    }

    /* Responsive */
    @media (max-width: 640px) {
        .source-item {
            flex-direction: column;
            gap: 12px;
        }
        
        .source-item .remove-source-btn {
            align-self: flex-end;
        }
        
        .image-resizer-container .resize-handle {
            width: 24px;
            height: 24px;
            bottom: -8px;
            right: -8px;
        }
    }
    </style>

    {{-- Load Vite bundled script --}}
    @vite('resources/js/news-form.js')

@endsection