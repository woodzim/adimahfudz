@extends('layouts.writer')

@section('content')
    
    <div class="w-full">

        {{-- HEADER: Judul & Breadcrumb --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
            
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
                        Upload Dokumentasi
                    </h1>
                </div>
                <p class="text-gray-500 text-sm mt-1">Tambah dokumentasi kegiatan baru</p>
            </div>

            {{-- Breadcrumb --}}
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <a href="{{ route('writer.gallery.index') }}" class="hover:text-[#100C2A] transition">Dokumentasi</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-gray-900 font-medium">Tambah Baru</span>
            </div>

        </div>

        <form action="{{ route('writer.gallery.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            {{-- SECTION 1: INFORMASI DOKUMENTASI --}}
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                
                {{-- Header Section --}}
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-900">Informasi Dokumentasi</h2>
                    <p class="text-sm text-gray-500">Detail kegiatan yang akan didokumentasikan</p>
                </div>

                {{-- Form Content --}}
                <div class="p-6 space-y-5">
                    
                    {{-- Judul --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-900 mb-2">
                            Judul Dokumentasi <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            name="title" 
                            value="{{ old('title') }}"
                            required
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-[#100C2A] focus:ring focus:ring-gray-200 transition outline-none text-sm placeholder-gray-400"
                            placeholder="Contoh: Kegiatan Bakti Sosial Ramadan 2025"
                        >
                        @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Deskripsi --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-900 mb-2">
                            Deskripsi
                        </label>
                        <textarea 
                            name="description" 
                            rows="4"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-[#100C2A] focus:ring focus:ring-gray-200 transition outline-none text-sm placeholder-gray-400 resize-none"
                            placeholder="Deskripsi singkat tentang kegiatan..."
                        >{{ old('description') }}</textarea>
                        <p class="mt-1 text-xs text-gray-500">Opsional. Maksimal 1000 karakter.</p>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Kategori --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-900 mb-2">
                            Kategori <span class="text-red-500">*</span>
                        </label>
                        <select 
                            name="category_id" 
                            required
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-[#100C2A] focus:ring focus:ring-gray-200 transition outline-none text-sm bg-white text-gray-600"
                        >
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tanggal --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-900 mb-2">
                            Tanggal Kegiatan <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input 
                                type="date" 
                                name="date" 
                                value="{{ old('date', date('Y-m-d')) }}"
                                required
                                class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-[#100C2A] focus:ring focus:ring-gray-200 transition outline-none text-sm text-gray-600"
                            >
                        </div>
                        @error('date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>


            {{-- SECTION 2: UPLOAD MEDIA (Multiple Images & Videos) --}}
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                {{-- Header Section --}}
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-900">Media Dokumentasi</h2>
                    <p class="text-sm text-gray-500">Upload foto dan video kegiatan (format .jpg, .jpeg, .png, .gif, .webp, .mp4, .mov, .avi, .mkv)</p>
                </div>

                {{-- Upload Area --}}
                <div class="p-6">
                    {{-- Dropzone Area --}}
                    <div 
                        id="dropzone" 
                        class="relative w-full h-48 border-2 border-dashed border-gray-300 rounded-lg bg-gray-50 hover:bg-gray-100 hover:border-gray-400 transition flex flex-col items-center justify-center cursor-pointer group"
                    >
                        <input 
                            type="file" 
                            name="media[]" 
                            id="mediaInput"
                            accept="image/*,video/*"
                            multiple
                            required
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                        >
                        
                        <div class="flex flex-col items-center text-center p-4 pointer-events-none">
                            <div class="mb-3 text-gray-400 group-hover:text-gray-600 transition">
                                <svg class="w-10 h-10 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                </svg>
                            </div>
                            <p class="text-sm font-bold text-gray-600 mb-1">Klik untuk upload <span class="font-normal text-gray-500">atau drag and drop</span></p>
                            <p class="text-xs text-gray-400 uppercase">Gambar dan Video (max. 10MB per file)</p>
                        </div>
                    </div>

                    {{-- Media Preview Container --}}
                    <div id="mediaPreview" class="mt-4">
                        <div id="mediaList" class="grid grid-cols-2 md:grid-cols-3 gap-4"></div>
                    </div>

                    @error('media')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>


            {{-- FOOTER ACTION BUTTONS --}}
            <div class="flex justify-end gap-3 pt-4">
                <a 
                    href="{{ route('writer.gallery.index') }}" 
                    class="px-6 py-2.5 rounded-lg border border-gray-200 bg-white text-gray-700 text-sm font-bold hover:bg-gray-50 transition"
                >
                    Batal
                </a>
                <button 
                    type="submit" 
                    class="px-6 py-2.5 rounded-lg bg-[#100C2A] text-white text-sm font-bold hover:bg-gray-900 transition flex items-center gap-2 shadow-lg shadow-gray-500/20"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Dokumentasi
                </button>
            </div>

        </form>

    </div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('dropzone');
    const mediaInput = document.getElementById('mediaInput');
    const mediaList = document.getElementById('mediaList');
    const dropzoneParagraph = dropzone.querySelector('.text-sm.font-bold');
    
    // Array to store selected files
    let selectedFiles = [];
    
    // Format file size
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    // Remove media function
    window.removeMedia = function(index) {
        console.log('Removing media at index:', index);
        selectedFiles.splice(index, 1);
        updateMediaList();
        
        // Update input files
        updateInputFiles();
    };

    // Update input files to match selectedFiles array
    function updateInputFiles() {
        // Create a new DataTransfer object to hold our files
        const dataTransfer = new DataTransfer();
        
        // Add each file from our array
        selectedFiles.forEach(file => {
            dataTransfer.items.add(file);
        });
        
        // Set the files property of the input
        mediaInput.files = dataTransfer.files;
    }

    // Handle click on dropzone
    dropzone.addEventListener('click', function(e) {
        if (e.target !== mediaInput) {
            mediaInput.click();
        }
    });

    // Handle drag and drop
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropzone.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        dropzone.addEventListener(eventName, highlight, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropzone.addEventListener(eventName, unhighlight, false);
    });

    function highlight() {
        dropzone.classList.add('border-[#100C2A]', 'bg-gray-100');
        dropzone.style.borderStyle = 'solid';
    }

    function unhighlight() {
        dropzone.classList.remove('border-[#100C2A]', 'bg-gray-100');
        dropzone.style.borderStyle = 'dashed';
    }

    // Handle file drop
    dropzone.addEventListener('drop', function(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        if (files.length > 0) {
            handleFiles(files);
        }
    });

    // Handle file input change
    mediaInput.addEventListener('change', function(e) {
        console.log('Media input changed, files:', this.files);
        if (this.files && this.files.length > 0) {
            handleFiles(this.files);
        }
    });

    // Handle multiple files
    function handleFiles(files) {
        console.log('Handling files:', files.length);
        
        // Validasi setiap file
        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            
            // Validasi tipe file
            if (!file.type.startsWith('image/') && !file.type.startsWith('video/')) {
                alert('Hanya file gambar dan video yang diizinkan');
                continue;
            }
            
            // Validasi ukuran (max 10MB)
            if (file.size > 10 * 1024 * 1024) {
                alert(`Ukuran file ${file.name} melebihi 10MB`);
                continue;
            }
            
            // Tambahkan ke array selectedFiles
            selectedFiles.push(file);
        }
        
        // Update preview
        updateMediaList();
        
        // Update input files
        updateInputFiles();
    }

    // Update media preview
    function updateMediaList() {
        console.log('Updating media list with', selectedFiles.length, 'files');
        
        // Kosongkan preview
        mediaList.innerHTML = '';
        
        // Tampilkan setiap file
        selectedFiles.forEach((file, index) => {
            const mediaDiv = document.createElement('div');
            mediaDiv.className = 'relative group';
            
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const isVideo = file.type.startsWith('video/');
                
                mediaDiv.innerHTML = `
                    <div class="relative rounded-lg overflow-hidden border border-gray-200 bg-gray-100 aspect-video">
                        ${isVideo ? 
                            `<video src="${e.target.result}" class="w-full h-full object-cover" controls></video>` :
                            `<img src="${e.target.result}" class="w-full h-full object-cover" alt="Preview">`
                        }
                        <div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <button type="button" 
                                    onclick="removeMedia(${index})" 
                                    class="p-1.5 bg-red-500 text-white rounded-full hover:bg-red-600 transition shadow-lg">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-2">
                            <p class="text-white text-xs truncate">${file.name}</p>
                            <p class="text-white/80 text-xs">${formatFileSize(file.size)}</p>
                        </div>
                    </div>
                `;
            };
            
            reader.readAsDataURL(file);
            mediaList.appendChild(mediaDiv);
        });
        
        // Update dropzone text
        if (selectedFiles.length > 0) {
            if (dropzoneParagraph) {
                dropzoneParagraph.innerHTML = `<span class="font-bold text-gray-600">${selectedFiles.length} file dipilih</span><span class="font-normal text-gray-500"> - Klik atau drag untuk menambah</span>`;
            }
        } else {
            if (dropzoneParagraph) {
                dropzoneParagraph.innerHTML = 'Klik untuk upload <span class="font-normal text-gray-500">atau drag and drop</span>';
            }
        }
    }
    
    console.log('Gallery create script initialized');
});
</script>
@endpush