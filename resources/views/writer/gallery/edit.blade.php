@extends('layouts.writer')

@section('content')
    <div class="w-full">

        {{-- HEADER: Judul & Breadcrumb --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
            
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
                        Edit Dokumentasi
                    </h1>
                </div>
                <p class="text-gray-500 text-sm mt-1">Perbarui dokumentasi kegiatan</p>
            </div>

            {{-- Breadcrumb --}}
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <a href="{{ route('writer.gallery.index') }}" class="hover:text-[#100C2A] transition">Dokumentasi</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-gray-900 font-medium">Edit</span>
            </div>

        </div>

        <form action="{{ route('writer.gallery.update', $gallery) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- SECTION 1: INFORMASI DOKUMENTASI --}}
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                
                {{-- Header Section --}}
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-900">Informasi Dokumentasi</h2>
                    <p class="text-sm text-gray-500">Detail kegiatan yang didokumentasikan</p>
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
                            value="{{ old('title', $gallery->title) }}"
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
                        >{{ old('description', $gallery->description) }}</textarea>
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
                                <option value="{{ $category->id }}" {{ old('category_id', $gallery->category_id) == $category->id ? 'selected' : '' }}>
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
                                value="{{ old('date', $gallery->date->format('Y-m-d')) }}"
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

            {{-- SECTION 2: MEDIA DOKUMENTASI --}}
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                {{-- Header Section --}}
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-900">Media Dokumentasi</h2>
                    <p class="text-sm text-gray-500">Kelola foto dan video kegiatan (format .jpg, .jpeg, .png, .gif, .webp, .mp4, .mov, .avi, .mkv)</p>
                </div>

                <div class="p-6">
                    {{-- Existing Media Display --}}
                    @php
                        $existingMedia = $gallery->media ?? [];
                        $hasExistingMedia = !empty($existingMedia);
                    @endphp
                    
                    @if($hasExistingMedia)
                        <div class="mb-6">
                            <h3 class="text-sm font-bold text-gray-900 mb-3 flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                Media Saat Ini
                                <span class="text-xs font-normal text-gray-500">(klik ikon X untuk menghapus)</span>
                            </h3>
                            
                            <div id="existingMediaContainer" class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-4">
                                @foreach($existingMedia as $index => $media)
                                    @php
                                        $mediaPath = $media['path'] ?? '';
                                        $mediaType = $media['type'] ?? 'image';
                                        $mediaName = $media['name'] ?? basename($mediaPath);
                                        $mediaSize = $media['size'] ?? 0;
                                        $fileUrl = Storage::url($mediaPath);
                                        $fileExists = Storage::disk('public')->exists($mediaPath);
                                        
                                        // Simple file size formatting without helper
                                        $formattedSize = 'Unknown';
                                        if ($mediaSize > 0) {
                                            if ($mediaSize >= 1048576) {
                                                $formattedSize = round($mediaSize / 1048576, 2) . ' MB';
                                            } elseif ($mediaSize >= 1024) {
                                                $formattedSize = round($mediaSize / 1024, 2) . ' KB';
                                            } else {
                                                $formattedSize = $mediaSize . ' Bytes';
                                            }
                                        }
                                    @endphp
                                    
                                    @if($fileExists)
                                        <div class="relative group">
                                            <div class="relative rounded-lg overflow-hidden border-2 border-gray-200 bg-gray-100 aspect-video">
                                                @if($mediaType === 'video')
                                                    <video src="{{ $fileUrl }}" class="w-full h-full object-cover" controls></video>
                                                @else
                                                    <img src="{{ $fileUrl }}" class="w-full h-full object-cover" alt="{{ $mediaName }}">
                                                @endif
                                                
                                                <!-- Tombol hapus -->
                                                <div class="absolute top-2 right-2">
                                                    <button type="button" 
                                                            onclick="toggleRemoveMedia({{ $index }})" 
                                                            id="removeBtn-{{ $index }}"
                                                            class="p-1.5 bg-white/90 border-2 border-gray-300 rounded-full hover:bg-red-500 hover:border-red-500 hover:text-white transition-all duration-200 shadow-sm hover:shadow-md">
                                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                        </svg>
                                                    </button>
                                                </div>
                                                
                                                <!-- Overlay saat di-check -->
                                                <div id="removeOverlay-{{ $index }}" class="absolute inset-0 bg-red-500/70 opacity-0 transition-opacity duration-200 flex items-center justify-center pointer-events-none">
                                                    <div class="text-center text-white">
                                                        <svg class="w-8 h-8 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                        </svg>
                                                        <p class="text-xs font-bold">Akan Dihapus</p>
                                                    </div>
                                                </div>
                                                
                                                <!-- Hidden checkbox untuk tracking -->
                                                <input type="checkbox" 
                                                       name="remove_media[]" 
                                                       value="{{ $index }}"
                                                       id="removeCheckbox-{{ $index }}"
                                                       class="hidden">
                                                
                                                <!-- File info -->
                                                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-2">
                                                    <p class="text-white text-xs truncate">{{ $mediaName }}</p>
                                                    <div class="flex items-center justify-between">
                                                        <span class="text-white/80 text-xs">
                                                            {{ $mediaType === 'video' ? 'Video' : 'Gambar' }}
                                                        </span>
                                                        <span class="text-white/80 text-xs">
                                                            {{ $formattedSize }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Dropzone untuk upload media baru --}}
                    <div>
                        <h3 class="text-sm font-bold text-gray-900 mb-3">
                            @if($hasExistingMedia)
                                Tambah Media Baru (Opsional)
                            @else
                                Upload Media
                            @endif
                        </h3>
                        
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
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                            >
                            
                            <div class="flex flex-col items-center text-center p-4 pointer-events-none">
                                <div class="mb-3 text-gray-400 group-hover:text-gray-600 transition">
                                    <svg class="w-10 h-10 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                    </svg>
                                </div>
                                <p id="dropzoneText" class="text-sm font-bold text-gray-600 mb-1">
                                    @if($hasExistingMedia)
                                        Klik untuk menambah media (opsional)
                                    @else
                                        Klik untuk upload <span class="font-normal text-gray-500">atau drag and drop</span>
                                    @endif
                                </p>
                                <p class="text-xs text-gray-400 uppercase">Gambar dan Video (max. 10MB per file)</p>
                            </div>
                        </div>

                        {{-- Media Preview Container --}}
                        <div id="mediaPreview" class="mt-4">
                            <div id="mediaList" class="grid grid-cols-2 md:grid-cols-3 gap-4"></div>
                        </div>

                        {{-- Status info --}}
                        <div class="text-xs text-gray-600 space-y-1 mt-4">
                            @if($hasExistingMedia)
                                <p>• Klik ikon X pada media yang ingin dihapus</p>
                                <p>• Upload media baru untuk ditambahkan ke dokumen</p>
                                <p>• Kosongkan jika tidak ingin menambah media baru</p>
                            @else
                                <p>• Upload minimal 1 media untuk dokumentasi ini</p>
                                <p>• Dapat upload gambar dan video sekaligus</p>
                            @endif
                        </div>

                        @error('media')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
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
                    Perbarui Dokumentasi
                </button>
            </div>

        </form>

    </div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🎨 Gallery Edit Script Loaded');
    
    // Elements
    const dropzone = document.getElementById('dropzone');
    const mediaInput = document.getElementById('mediaInput');
    const mediaList = document.getElementById('mediaList');
    const dropzoneText = document.getElementById('dropzoneText');
    const existingMediaContainer = document.getElementById('existingMediaContainer');
    
    // State
    let selectedFiles = [];
    const hasExistingMedia = @json($hasExistingMedia ?? false);
    const existingMediaCount = @json(count($existingMedia ?? []));
    
    // Format file size helper
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
    
    // Toggle remove checkbox for existing media
    window.toggleRemoveMedia = function(index) {
        const checkbox = document.getElementById(`removeCheckbox-${index}`);
        const overlay = document.getElementById(`removeOverlay-${index}`);
        const button = document.getElementById(`removeBtn-${index}`);
        
        if (checkbox) {
            checkbox.checked = !checkbox.checked;
            
            if (overlay) {
                if (checkbox.checked) {
                    overlay.classList.remove('opacity-0');
                    overlay.classList.add('opacity-100');
                    button.classList.remove('bg-white/90', 'border-gray-300');
                    button.classList.add('bg-red-500', 'border-red-500', 'text-white');
                    button.querySelector('svg').classList.remove('text-gray-500');
                    button.querySelector('svg').classList.add('text-white');
                } else {
                    overlay.classList.remove('opacity-100');
                    overlay.classList.add('opacity-0');
                    button.classList.remove('bg-red-500', 'border-red-500', 'text-white');
                    button.classList.add('bg-white/90', 'border-gray-300');
                    button.querySelector('svg').classList.remove('text-white');
                    button.querySelector('svg').classList.add('text-gray-500');
                }
            }
            
            console.log('📝 Media remove toggled:', index, checkbox.checked);
        }
    };

    // Remove media function for new files
    window.removeMedia = function(index) {
        console.log('🗑️ Removing new media at index:', index);
        selectedFiles.splice(index, 1);
        updateMediaList();
        updateInputFiles();
        updateDropzoneText();
    };

    // Update input files to match selectedFiles array
    function updateInputFiles() {
        const dataTransfer = new DataTransfer();
        selectedFiles.forEach(file => {
            dataTransfer.items.add(file);
        });
        mediaInput.files = dataTransfer.files;
        console.log('📤 Input files updated:', dataTransfer.files.length, 'files');
    }

    // Handle click on dropzone
    if (dropzone) {
        dropzone.addEventListener('click', function(e) {
            if (e.target !== mediaInput && !mediaInput.contains(e.target)) {
                console.log('🖱️ Dropzone clicked');
                mediaInput.click();
            }
        });
    }

    // Drag and Drop handlers
    if (dropzone) {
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
                console.log('📥 Files dropped:', files.length);
                handleFiles(files);
            }
        });
    }

    // Handle file input change
    if (mediaInput) {
        mediaInput.addEventListener('change', function(e) {
            console.log('📤 Media input changed, files:', this.files?.length);
            if (this.files && this.files.length > 0) {
                handleFiles(this.files);
            }
        });
    }

    // Handle multiple files
    function handleFiles(files) {
        console.log('🔄 Handling files:', files.length);
        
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
        updateInputFiles();
        updateDropzoneText();
    }

    // Update media preview for new files
    function updateMediaList() {
        console.log('🖼️ Updating media list with', selectedFiles.length, 'files');
        
        // Kosongkan preview
        if (mediaList) {
            mediaList.innerHTML = '';
        }
        
        // Tampilkan setiap file
        selectedFiles.forEach((file, index) => {
            if (!mediaList) return;
            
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
                            <div class="flex items-center justify-between">
                                <span class="text-white/80 text-xs">${isVideo ? 'Video' : 'Gambar'}</span>
                                <span class="text-white/80 text-xs">${formatFileSize(file.size)}</span>
                            </div>
                        </div>
                    </div>
                `;
            };
            
            reader.readAsDataURL(file);
            mediaList.appendChild(mediaDiv);
        });
    }
    
    // Update dropzone text
    function updateDropzoneText() {
        if (!dropzoneText) return;
        
        if (selectedFiles.length > 0) {
            dropzoneText.innerHTML = `
                <span class="font-bold text-gray-600">${selectedFiles.length} file baru dipilih</span>
                <span class="font-normal text-gray-500"> - Klik atau drag untuk menambah</span>
            `;
        } else {
            if (hasExistingMedia) {
                dropzoneText.innerHTML = `
                    Klik untuk menambah media <span class="font-normal text-gray-500">atau drag and drop (opsional)</span>
                `;
            } else {
                dropzoneText.innerHTML = `
                    Klik untuk upload <span class="font-normal text-gray-500">atau drag and drop</span>
                `;
            }
        }
    }
    
    // Form validation before submit
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            // Check if there are any media items (existing or new)
            const existingMediaCheckboxes = document.querySelectorAll('input[name="remove_media[]"]');
            let existingMediaCount = 0;
            let existingMediaRemovedCount = 0;
            
            // Count existing media and how many will be removed
            existingMediaCheckboxes.forEach(checkbox => {
                existingMediaCount++;
                if (checkbox.checked) {
                    existingMediaRemovedCount++;
                }
            });
            
            const remainingExistingMedia = existingMediaCount - existingMediaRemovedCount;
            const newMediaCount = selectedFiles.length;
            const totalMediaAfterUpdate = remainingExistingMedia + newMediaCount;
            
            // If no media will remain after update, prevent submission
            if (totalMediaAfterUpdate === 0) {
                e.preventDefault();
                alert('Dokumentasi harus memiliki minimal 1 media. Silakan tambahkan media baru atau batalkan penghapusan media yang ada.');
                return false;
            }
            
            console.log('Form validation passed:', {
                existingMediaCount,
                existingMediaRemovedCount,
                remainingExistingMedia,
                newMediaCount,
                totalMediaAfterUpdate
            });
            
            return true;
        });
    }
    
    // Initialize
    updateDropzoneText();
    
    // Debug info
    console.log('📊 Gallery Edit State:', {
        hasExistingMedia,
        existingMediaCount,
        newFilesCount: selectedFiles.length
    });
});
</script>
@endpush