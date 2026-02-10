// resources/js/news-form.js

import { initializeTiptapEditor } from './tiptap.js';

document.addEventListener('DOMContentLoaded', function() {
    
    const thumbnailInput = document.getElementById('thumbnailInput');
    const uploadArea = document.getElementById('uploadArea');
    const uploadPrompt = document.getElementById('uploadPrompt');
    const previewContainer = document.getElementById('previewContainer');
    const thumbnailPreview = document.getElementById('thumbnailPreview');
    const imageControls = document.getElementById('imageControls');
    const clearThumbnailBtn = document.getElementById('clearThumbnailBtn');
    const changeImageBtn = document.getElementById('changeImageBtn');
    const fileError = document.getElementById('fileError');

    const MAX_FILE_SIZE = 10 * 1024 * 1024; // 10MB
    const ALLOWED_TYPES = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];

    function showError(message) {
        fileError.textContent = message;
        fileError.classList.remove('hidden');
        setTimeout(() => fileError.classList.add('hidden'), 5000);
    }

    function displayPreview(file) {
        if (!ALLOWED_TYPES.includes(file.type)) {
            showError('Format file tidak didukung. Gunakan JPG, PNG, atau WEBP');
            return;
        }

        if (file.size > MAX_FILE_SIZE) {
            showError('File terlalu besar. Maksimal 10MB');
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            thumbnailPreview.src = e.target.result;
            uploadPrompt.classList.add('hidden');
            previewContainer.classList.remove('hidden');
            imageControls.classList.remove('hidden');
            uploadArea.classList.remove('border-dashed');
            uploadArea.classList.add('border-solid', 'border-p300');
        };
        reader.readAsDataURL(file);
    }

    if (uploadArea && thumbnailInput) {
        uploadArea.addEventListener('click', function(e) {
            if (e.target.id !== 'changeImageBtn' && e.target.id !== 'clearThumbnailBtn') {
                thumbnailInput.click();
            }
        });

        thumbnailInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                displayPreview(this.files[0]);
            }
        });

        uploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            e.stopPropagation();
            this.classList.add('border-p300', 'bg-blue-50');
        });

        uploadArea.addEventListener('dragleave', function(e) {
            e.preventDefault();
            e.stopPropagation();
            this.classList.remove('border-p300', 'bg-blue-50');
        });

        uploadArea.addEventListener('drop', function(e) {
            e.preventDefault();
            e.stopPropagation();
            this.classList.remove('border-p300', 'bg-blue-50');
            
            const files = e.dataTransfer.files;
            if (files && files[0]) {
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(files[0]);
                thumbnailInput.files = dataTransfer.files;
                displayPreview(files[0]);
            }
        });

        if (changeImageBtn) {
            changeImageBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                thumbnailInput.click();
            });
        }

        if (clearThumbnailBtn) {
            clearThumbnailBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                thumbnailInput.value = '';
                thumbnailPreview.src = '';
                uploadPrompt.classList.remove('hidden');
                previewContainer.classList.add('hidden');
                imageControls.classList.add('hidden');
                uploadArea.classList.add('border-dashed');
                uploadArea.classList.remove('border-solid', 'border-p300');
            });
        }
    }

    // ========================================
    // TAGS FUNCTIONALITY
    // ========================================
    const tagInput = document.getElementById('tagInput');
    const tagsContainer = document.getElementById('tagsContainer');
    const tagsInput = document.getElementById('tagsInput');
    let tags = [];

    if (tagsInput && tagsInput.value) {
        tags = tagsInput.value.split(',').map(tag => tag.trim()).filter(tag => tag);
    }

    function addTag(tagText) {
        const trimmedTag = tagText.trim();
        if (trimmedTag && !tags.includes(trimmedTag)) {
            tags.push(trimmedTag);
            renderTags();
        }
    }

    function removeTag(tagToRemove) {
        tags = tags.filter(tag => tag !== tagToRemove);
        renderTags();
    }

    function renderTags() {
        const existingTags = tagsContainer.querySelectorAll('.tag-item');
        existingTags.forEach(tag => tag.remove());

        tags.forEach(tag => {
            const tagElement = document.createElement('span');
            tagElement.className = 'tag-item inline-flex items-center gap-1.5 px-2.5 py-1.5 bg-p300 text-white text-sm font-medium rounded-md';
            tagElement.innerHTML = `
                <span>${tag}</span>
                <button type="button" class="remove-tag hover:bg-white/20 rounded w-4 h-4 flex items-center justify-center transition" data-tag="${tag}">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            `;
            tagsContainer.insertBefore(tagElement, tagInput);
        });

        tagsInput.value = tags.join(',');
        
        if (tags.length > 0) {
            tagInput.placeholder = '';
        } else {
            tagInput.placeholder = 'Ketik tag dan tekan Enter atau koma...';
        }
    }

    renderTags();

    if (tagInput) {
        tagInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                if (this.value.trim()) {
                    addTag(this.value);
                    this.value = '';
                }
            } else if (e.key === ',') {
                e.preventDefault();
                if (this.value.trim()) {
                    addTag(this.value);
                    this.value = '';
                }
            } else if (e.key === 'Backspace' && this.value === '' && tags.length > 0) {
                removeTag(tags[tags.length - 1]);
            }
        });

        tagInput.addEventListener('blur', function() {
            if (this.value.trim()) {
                addTag(this.value);
                this.value = '';
            }
        });
        
        tagsContainer.addEventListener('mousedown', function(e) {
            if (e.target !== tagInput && !e.target.closest('.remove-tag')) {
                e.preventDefault();
                tagInput.focus();
            }
        });
    }

    tagsContainer.addEventListener('click', function(e) {
        const removeBtn = e.target.closest('.remove-tag');
        if (removeBtn) {
            e.preventDefault();
            const tagToRemove = removeBtn.dataset.tag;
            removeTag(tagToRemove);
            tagInput.focus();
        }
    });

    // ========================================
    // TIPTAP EDITOR INITIALIZATION
    // ========================================
    
    const editor = initializeTiptapEditor();

    // ========================================
    // DOCUMENTATION UPLOAD
    // ========================================
    
    function initializeDocumentsUpload() {
        const dropArea = document.getElementById('documentsDropArea');
        const fileInput = document.getElementById('documentsInput');
        const fileList = document.getElementById('documentsList');
        const fileCount = document.getElementById('fileCount');
        const maxFiles = 5;
        const maxSize = 10 * 1024 * 1024; // 10MB in bytes
        let files = [];

        // Prevent default drag behaviors
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        // Highlight drop area when item is dragged over it
        ['dragenter', 'dragover'].forEach(eventName => {
            dropArea.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, unhighlight, false);
        });

        function highlight() {
            dropArea.classList.add('border-blue-500', 'bg-blue-50');
        }

        function unhighlight() {
            dropArea.classList.remove('border-blue-500', 'bg-blue-50');
        }

        // Handle dropped files
        dropArea.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const newFiles = dt.files;
            handleFiles(newFiles);
        }

        // Handle file input change
        fileInput.addEventListener('change', function() {
            handleFiles(this.files);
        });

        function handleFiles(newFiles) {
            const errorDiv = document.getElementById('documentsError');
            
            // Convert FileList to Array
            const fileArray = Array.from(newFiles);
            
            // Check total files
            if (files.length + fileArray.length > maxFiles) {
                showError(`Maksimal ${maxFiles} file yang diizinkan`);
                return;
            }

            // Check each file
            for (const file of fileArray) {
                // Check file size
                if (file.size > maxSize) {
                    showError(`File ${file.name} melebihi 10MB`);
                    continue;
                }

                // Check file type
                if (!file.type.match('image.*')) {
                    showError(`File ${file.name} bukan gambar yang valid`);
                    continue;
                }

                // Add to files array
                files.push(file);
            }

            // Update UI
            updateFileList();
            updateFileCount();
            errorDiv.classList.add('hidden');
        }

        function showError(message) {
            const errorDiv = document.getElementById('documentsError');
            errorDiv.textContent = message;
            errorDiv.classList.remove('hidden');
        }

        function updateFileList() {
            fileList.innerHTML = '';
            
            files.forEach((file, index) => {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    const fileItem = document.createElement('div');
                    fileItem.className = 'flex items-center gap-3 p-3 bg-white rounded-xl border border-gray-200';
                    fileItem.innerHTML = `
                        <div class="w-12 h-12 rounded-lg overflow-hidden flex-shrink-0">
                            <img src="${e.target.result}" class="w-full h-full object-cover" alt="Preview">
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 truncate">${file.name}</p>
                            <p class="text-xs text-gray-500">${formatBytes(file.size)}</p>
                        </div>
                        <button type="button" class="remove-file-btn text-red-500 hover:text-red-700 p-1" data-index="${index}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    `;
                    
                    fileList.appendChild(fileItem);
                    
                    // Tambahkan event listener langsung ke tombol hapus
                    const removeBtn = fileItem.querySelector('.remove-file-btn');
                    removeBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        const index = parseInt(this.getAttribute('data-index'));
                        removeFile(index);
                    });
                };
                
                reader.readAsDataURL(file);
            });
        }

        // Fungsi removeFile juga perlu diperbaiki
        function removeFile(index) {
            files.splice(index, 1);
            updateFileList();
            updateFileCount();
            
            // Update the file input
            const dataTransfer = new DataTransfer();
            files.forEach(file => dataTransfer.items.add(file));
            fileInput.files = dataTransfer.files;
        }

        function updateFileCount() {
            fileCount.textContent = files.length;
            
            // Update drop area text if files exist
            if (files.length > 0) {
                const dropText = dropArea.querySelector('p:nth-child(2)');
                dropText.textContent = `${files.length} file dipilih. Tarik atau klik untuk menambah`;
            }
        }

        function formatBytes(bytes, decimals = 2) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const dm = decimals < 0 ? 0 : decimals;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
        }

        // Initialize with any existing files (for edit mode)
        if (fileInput.files.length > 0) {
            handleFiles(fileInput.files);
        }
    }

    // ========================================
    // TAUTAN SUMBER BERITA DYNAMIC FORM
    // ========================================
    function initializeSourcesForm() {
        console.log('Initializing sources form...'); // Debug log
        
        const addSourceBtn = document.getElementById('addSourceBtn');
        const sourcesContainer = document.getElementById('sourcesContainer');
        
        if (!addSourceBtn || !sourcesContainer) {
            console.error('Elements not found: addSourceBtn or sourcesContainer');
            return;
        }
        
        console.log('Elements found:', { addSourceBtn, sourcesContainer });
        
        let sourceCount = 1; // Start from 1 karena sudah ada 1 default
        
        // Fungsi untuk meng-index ulang semua sumber
        function reindexSources() {
            const sourceItems = sourcesContainer.querySelectorAll('.source-item');
            sourceItems.forEach((item, index) => {
                const titleInput = item.querySelector('input[type="text"]');
                const linkInput = item.querySelector('input[type="url"]');
                
                if (titleInput) {
                    titleInput.name = `sources[${index}][title]`;
                }
                if (linkInput) {
                    linkInput.name = `sources[${index}][link]`;
                }
            });
            
            sourceCount = sourceItems.length;
            
            // Update tombol hapus: sembunyikan jika hanya ada 1 sumber
            const allRemoveBtns = sourcesContainer.querySelectorAll('.remove-source-btn');
            if (sourceCount === 1) {
                allRemoveBtns[0]?.classList.add('hidden');
            } else {
                allRemoveBtns.forEach(btn => btn.classList.remove('hidden'));
            }
        }
        
        // Fungsi untuk menambah sumber baru
        function addSource() {
            console.log('Adding source... current count:', sourceCount);
            
            if (sourceCount >= 5) {
                alert('Maksimal 5 sumber yang dapat ditambahkan');
                return;
            }
            
            const sourceItem = document.createElement('div');
            sourceItem.className = 'source-item flex items-start gap-4 p-4 bg-gray-50 rounded-xl border border-gray-200 mt-4';
            sourceItem.innerHTML = `
                <div class="flex-1 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-2">
                            Nama Media
                        </label>
                        <input 
                            type="text" 
                            name="sources[${sourceCount}][title]" 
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
                            name="sources[${sourceCount}][link]" 
                            class="w-full px-3 py-2.5 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 transition-all outline-none text-sm text-gray-700 bg-white" 
                            placeholder="https://example.com/berita"
                        >
                    </div>
                </div>
                <button type="button" class="remove-source-btn text-red-500 hover:text-red-700 p-2 mt-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            `;
            
            sourcesContainer.appendChild(sourceItem);
            sourceCount++;
            
            // Tambahkan event listener untuk tombol hapus yang baru
            const newRemoveBtn = sourceItem.querySelector('.remove-source-btn');
            newRemoveBtn.addEventListener('click', function() {
                console.log('Removing source...');
                sourceItem.remove();
                sourceCount--;
                reindexSources();
            });
            
            // Re-index
            reindexSources();
            
            console.log('Source added successfully. New count:', sourceCount);
        }
        
        // Tambahkan event listener ke tombol "Tambah Sumber"
        addSourceBtn.addEventListener('click', addSource);
        console.log('Event listener added to add source button');
        
        // Inisialisasi tombol hapus pertama
        const firstRemoveBtn = sourcesContainer.querySelector('.remove-source-btn');
        if (firstRemoveBtn) {
            firstRemoveBtn.addEventListener('click', function() {
                const parent = this.closest('.source-item');
                if (sourcesContainer.querySelectorAll('.source-item').length > 1) {
                    parent.remove();
                    sourceCount--;
                    reindexSources();
                }
            });
        }
        
        // Re-index awal
        reindexSources();
    }

    // ========================================
    // INITIALIZE ALL COMPONENTS
    // ========================================
    
    // Initialize Documents Upload
    initializeDocumentsUpload();
    
    // Initialize Sources Form
    
    initializeSourcesForm();
    function initializeEditMode() {
    console.log('Initializing edit mode...');
    
    // Initialize tags from existing data
    const tagsInput = document.getElementById('tagsInput');
    if (tagsInput && tagsInput.value) {
        tags = tagsInput.value.split(',').map(tag => tag.trim()).filter(tag => tag);
        renderTags();
    }
    
    // Initialize editor with existing content
    const contentInput = document.getElementById('content-input');
    if (contentInput && contentInput.value && window.tiptapEditor) {
        setTimeout(() => {
            window.tiptapEditor.commands.setContent(contentInput.value);
        }, 500);
    }
    
    // Initialize file count for existing documents
    const existingDocs = document.querySelectorAll('#existingDocuments .flex.items-center');
    const fileCountEl = document.getElementById('fileCount');
    if (fileCountEl && existingDocs.length > 0) {
        fileCountEl.textContent = existingDocs.length;
    }
    
    console.log('Edit mode initialized');
}
    // ========================================
    // FORM RESET
    // ========================================
    const newsForm = document.getElementById('newsForm');
    if (newsForm) {
        newsForm.addEventListener('reset', function() {
            setTimeout(() => {
                // Reset thumbnail
                if (thumbnailInput) {
                    thumbnailInput.value = '';
                    if (thumbnailPreview) thumbnailPreview.src = '';
                    if (uploadPrompt) uploadPrompt.classList.remove('hidden');
                    if (previewContainer) previewContainer.classList.add('hidden');
                    if (imageControls) imageControls.classList.add('hidden');
                    if (uploadArea) {
                        uploadArea.classList.add('border-dashed');
                        uploadArea.classList.remove('border-solid', 'border-p300');
                    }
                }

                // Reset documents
                const documentsInput = document.getElementById('documentsInput');
                const documentsList = document.getElementById('documentsList');
                const fileCount = document.getElementById('fileCount');
                
                if (documentsInput) {
                    documentsInput.value = '';
                }
                if (documentsList) {
                    documentsList.innerHTML = '';
                }
                if (fileCount) {
                    fileCount.textContent = '0';
                }

                // Reset tags
                tags = [];
                renderTags();
                if (tagInput) tagInput.value = '';

                // Reset editor
                if (window.tiptapEditor) {
                    window.tiptapEditor.commands.setContent('');
                }

                // Reset sources (keep only first one)
                const sourcesContainer = document.getElementById('sourcesContainer');
                if (sourcesContainer) {
                    const sourceItems = sourcesContainer.querySelectorAll('.source-item');
                    sourceItems.forEach((item, index) => {
                        if (index > 0) {
                            item.remove();
                        } else {
                            // Clear first source inputs
                            const inputs = item.querySelectorAll('input');
                            inputs.forEach(input => input.value = '');
                        }
                    });
                    
                    // Re-initialize sources form
                    if (typeof initializeSourcesForm === 'function') {
                        setTimeout(initializeSourcesForm, 100);
                    }
                }
            }, 0);
        });
    }
    
    console.log('news-form.js initialization complete');
});