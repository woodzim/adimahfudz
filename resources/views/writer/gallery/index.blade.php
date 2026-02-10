@extends('layouts.writer')

@section('content')
    
    <div class="w-full">

        {{-- ================= HEADER ================= --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Daftar Dokumentasi</h1>
            <p class="text-gray-600 mt-2">Kelola semua kegiatan ADI MAHFUDZ WUHADJI</p>
        </div>

        {{-- ================= FILTERS & SEARCH ================= --}}
        <form method="GET" action="{{ route('writer.gallery.index') }}" id="filterForm" class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 md:p-6 mb-6">
            <div class="flex flex-col gap-3">
                
                {{-- Row 1: Search Bar --}}
                <div class="w-full">
                    <div class="relative">
                        <input 
                            type="text" 
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari berdasarkan judul atau kategori..." 
                            class="w-full pl-10 pr-4 py-2.5 md:py-3 rounded-lg border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all outline-none text-sm"
                            onchange="document.getElementById('filterForm').submit()"
                        >
                        <svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                </div>

                {{-- Row 2: Filters & Actions --}}
                <div class="grid grid-cols-2 md:grid-cols-5 gap-2 md:gap-3">
                    
                    {{-- Filter Kategori --}}
                    <select 
                        name="category_id"
                        class="px-3 py-2.5 md:py-3 rounded-lg border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all outline-none text-xs md:text-sm bg-white"
                        onchange="document.getElementById('filterForm').submit()"
                    >
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category) 
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    {{-- Sort Button --}}
                    <input type="hidden" name="sort" id="sortInput" value="{{ request('sort', 'desc') }}">
                    <button 
                        type="button"
                        onclick="toggleSort()"
                        class="flex items-center justify-center gap-2 px-3 py-2.5 md:py-3 rounded-lg border border-gray-200 hover:bg-gray-50 transition-colors text-xs md:text-sm font-medium"
                        title="Urutkan berdasarkan tanggal"
                    >
                        <svg class="w-4 h-4 md:w-5 md:h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            @if(request('sort') == 'asc')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h9m5-4v12m0 0l-4-4m4 4l4-4"/>
                            @else
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"/>
                            @endif
                        </svg>
                        <span class="hidden md:inline">{{ request('sort') == 'asc' ? 'Terlama' : 'Terbaru' }}</span>
                    </button>

                    {{-- Spacer --}}
                    <div class="md:col-span-2"></div>

                    {{-- Tombol Tambah Dokumentasi --}}
                    <a href="{{ route('writer.gallery.create') }}" class="col-span-2 md:col-span-1 flex items-center justify-center gap-2 px-4 py-2.5 md:py-3 bg-[#100C2A] hover:bg-gray-900 rounded-lg text-white text-xs md:text-sm font-semibold transition-all shadow-md hover:shadow-lg">
                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Dokumentasi
                    </a>

                </div>

            </div>

            {{-- Active Filters Display --}}
            @if(request()->hasAny(['search', 'category_id']))
                <div class="flex flex-wrap items-center gap-2 mt-4 pt-4 border-t border-gray-100">
                    <span class="text-xs font-semibold text-gray-500 uppercase">Filter:</span>
                    
                    @if(request('search'))
                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-blue-50 text-blue-700 rounded-full text-xs font-medium">
                            Search: "{{ Str::limit(request('search'), 20) }}"
                        </span>
                    @endif

                    @if(request('category_id'))
                        @php
                            $selectedCategory = $categories->firstWhere('id', request('category_id'));
                        @endphp
                        @if($selectedCategory)
                            <span class="inline-flex items-center gap-1 px-2 py-1 bg-purple-50 text-purple-700 rounded-full text-xs font-medium">
                                {{ $selectedCategory->name }}
                            </span>
                        @endif
                    @endif

                    <a 
                        href="{{ route('writer.gallery.index') }}"
                        class="inline-flex items-center gap-1 px-2 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-full text-xs font-medium transition-colors"
                    >
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Reset
                    </a>
                </div>
            @endif
        </form>


        {{-- ================= DESKTOP TABLE VIEW (XL+) ================= --}}
        <div class="hidden xl:block bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
            
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    
                    {{-- HEADER TABEL --}}
                    <thead class="bg-gradient-to-r from-gray-50 to-gray-100 border-b-2 border-gray-200">
                        <tr>
                            <th class="px-6 py-5 font-bold text-gray-700 uppercase tracking-wider text-xs text-center w-20">Aksi</th>
                            <th class="px-6 py-5 font-bold text-gray-700 uppercase tracking-wider text-xs">Judul</th>
                            <th class="px-6 py-5 font-bold text-gray-700 uppercase tracking-wider text-xs text-center">Kategori</th>
                            <th class="px-6 py-5 font-bold text-gray-700 uppercase tracking-wider text-xs text-center">Tanggal</th>
                        </tr>
                    </thead>

                    {{-- BODY TABEL --}}
                    <tbody class="divide-y divide-gray-100">
                        
                        @forelse($galleries as $gallery)
                            <tr class="hover:bg-gradient-to-r hover:from-blue-50/30 hover:to-purple-50/30 transition-all duration-200">
                                
                                {{-- Aksi dengan 3 Dots Dropdown --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center">
                                        <div class="dropdown-container" x-data="{ 
                                            open: false,
                                            init() {
                                                this.$watch('open', value => {
                                                    if (value) {
                                                        this.$nextTick(() => {
                                                            const button = this.$refs.button;
                                                            const dropdown = this.$refs.dropdown;
                                                            const buttonRect = button.getBoundingClientRect();
                                                            
                                                            // Calculate position to ensure dropdown is visible
                                                            let left = buttonRect.left;
                                                            let top = buttonRect.bottom + 8;
                                                            
                                                            // Adjust if dropdown would go off screen
                                                            if (left + 192 > window.innerWidth) {
                                                                left = window.innerWidth - 192 - 10;
                                                            }
                                                            if (top + 150 > window.innerHeight) {
                                                                top = buttonRect.top - 150 - 8;
                                                            }
                                                            
                                                            dropdown.style.left = left + 'px';
                                                            dropdown.style.top = top + 'px';
                                                        });
                                                    }
                                                });
                                            }
                                        }">
                                            <button 
                                                x-ref="button"
                                                @click="open = !open" 
                                                @click.away="open = false" 
                                                class="p-2 hover:bg-gray-100 rounded-lg transition-colors"
                                            >
                                                <svg class="w-5 h-5 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/>
                                                </svg>
                                            </button>
                                            
                                            <div 
                                                x-show="open" 
                                                x-ref="dropdown"
                                                x-transition
                                                @click.away="open = false"
                                                class="dropdown-menu dropdown-menu-fixed w-48 bg-white rounded-xl shadow-2xl border border-gray-200 py-2"
                                                style="display: none;"
                                            >
                                                <a href="{{ route('writer.gallery.edit', $gallery) }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-green-50 transition-colors">
                                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                    </svg>
                                                    <span class="font-medium">Edit Dokumentasi</span>
                                                </a>
                                                
                                                <button onclick="openDeleteModal('{{ $gallery->id }}', '{{ addslashes($gallery->title) }}')" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                    <span class="font-medium">Hapus Dokumentasi</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                {{-- Judul --}}
                                <td class="px-6 py-4">
                                    <div>
                                        <p class="font-bold text-gray-900 text-base mb-1">{{ $gallery->title }}</p>
                                        @if($gallery->description)
                                            <p class="text-gray-500 text-xs line-clamp-2">{{ $gallery->description }}</p>
                                        @endif
                                    </div>
                                </td>

                                {{-- Kategori --}}
                                <td class="px-6 py-4 text-center">
                                    @if($gallery->category)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg text-xs font-semibold shadow-sm">
                                            {{ $gallery->category->name }}
                                        </span>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>

                                {{-- Tanggal --}}
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <span class="text-gray-600 text-sm">{{ \Carbon\Carbon::parse($gallery->date)->format('d M Y') }}</span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-20 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="w-20 h-20 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mb-4 shadow-inner">
                                            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        <p class="font-bold text-gray-600 text-lg mb-1">Belum ada dokumentasi</p>
                                        <p class="text-sm text-gray-500">Silakan klik tombol "Tambah Dokumentasi" untuk mulai menambahkan.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if($galleries->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100 flex flex-col sm:flex-row justify-between items-center gap-4">
                    <p class="text-sm text-gray-600 font-medium">
                        Menampilkan <span class="font-bold text-gray-900">{{ $galleries->firstItem() ?? 0 }}</span> - <span class="font-bold text-gray-900">{{ $galleries->lastItem() ?? 0 }}</span> dari <span class="font-bold text-gray-900">{{ $galleries->total() }}</span> entri
                    </p>
                    <div class="flex gap-1">
                        {{ $galleries->appends(request()->query())->links() }}
                    </div>
                </div>
            @endif

        </div>

        {{-- ================= MOBILE/TABLET/LAPTOP CARD VIEW ================= --}}
        <div class="xl:hidden bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden divide-y divide-gray-200">
            @forelse($galleries as $gallery)
                <div class="hover:bg-gray-50 transition-colors">
                    
                    {{-- Card Header --}}
                    <div class="p-4 border-b border-gray-100">
                        <h3 class="font-bold text-gray-900 text-base mb-1 line-clamp-2">{{ $gallery->title }}</h3>
                        @if($gallery->description)
                            <p class="text-xs text-gray-500 line-clamp-2">{{ $gallery->description }}</p>
                        @endif
                    </div>

                    {{-- Card Body --}}
                    <div class="p-4 space-y-3">
                        
                        {{-- Info Grid --}}
                        <div class="grid grid-cols-2 gap-3 text-sm">
                            <div>
                                <span class="text-xs text-gray-500 block mb-1">Kategori</span>
                                @if($gallery->category)
                                    <span class="font-medium text-gray-900">{{ $gallery->category->name }}</span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </div>
                            <div>
                                <span class="text-xs text-gray-500 block mb-1">Tanggal</span>
                                <span class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($gallery->date)->format('d M Y') }}</span>
                            </div>
                        </div>

                        {{-- File Info --}}
                        <div class="bg-gray-50 rounded-lg p-3">
                            <div class="flex items-center gap-2 mb-2">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-xs text-gray-600 font-medium">File Gambar</span>
                            </div>
                            @if($gallery->image)
                                <div class="space-y-2">
                                    <div class="flex items-start gap-2">
                                        <svg class="w-3 h-3 text-gray-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <div class="flex-1">
                                            <span class="text-xs text-gray-600 truncate block">
                                                {{ basename($gallery->image) }}
                                            </span>
                                            <div class="mt-1">
                                                <img 
                                                    src="{{ Storage::url($gallery->image) }}" 
                                                    alt="Thumbnail" 
                                                    class="w-20 h-16 rounded object-cover border border-gray-200"
                                                    onerror="this.style.display='none'"
                                                >
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <span class="text-xs text-gray-400">Tidak ada gambar</span>
                            @endif
                        </div>

                    </div>

                    {{-- Action Buttons --}}
                    <div class="grid grid-cols-2 gap-0 border-t border-gray-100">
                        {{-- Edit --}}
                        <a href="{{ route('writer.gallery.edit', $gallery) }}" class="flex flex-col items-center justify-center gap-1 px-4 py-3 text-green-600 hover:bg-green-50 transition-colors border-r border-gray-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            <span class="text-xs font-medium">Edit</span>
                        </a>
                        
                        {{-- Hapus --}}
                        <button onclick="openDeleteModal('{{ $gallery->id }}', '{{ addslashes($gallery->title) }}')" class="flex flex-col items-center justify-center gap-1 px-4 py-3 text-red-600 hover:bg-red-50 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            <span class="text-xs font-medium">Hapus</span>
                        </button>
                    </div>

                </div>
            @empty
                <div class="p-8">
                    <div class="flex flex-col items-center justify-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mb-3">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <p class="font-bold text-gray-600 mb-1">Belum ada dokumentasi</p>
                        <p class="text-sm text-gray-500 text-center">Silakan klik tombol "Tambah Dokumentasi"</p>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- PAGINATION Mobile/Tablet/Laptop --}}
        @if($galleries->total() > 0)
            <div class="xl:hidden mt-4">
                <p class="text-xs text-gray-600 text-center mb-3">
                    Menampilkan <span class="font-bold">{{ $galleries->firstItem() ?? 0 }}</span> - <span class="font-bold">{{ $galleries->lastItem() ?? 0 }}</span> dari <span class="font-bold">{{ $galleries->total() }}</span>
                </p>
                <div class="flex justify-center">
                    {{ $galleries->appends(request()->query())->links() }}
                </div>
            </div>
        @endif

    </div>

    {{-- Delete Modal --}}
    <div id="deleteModal" class="modal-overlay hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="modal-content bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden">
            <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-5">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-white/20 backdrop-blur rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white">Konfirmasi Hapus</h3>
                        <p class="text-red-100 text-sm mt-0.5">Tindakan ini tidak dapat dibatalkan</p>
                    </div>
                </div>
            </div>

            <div class="px-6 py-6">
                <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-4">
                    <p class="text-gray-700 text-sm mb-3">Anda yakin ingin menghapus dokumentasi ini?</p>
                    <div class="bg-white rounded-lg p-3 border border-red-200">
                        <p class="text-xs text-gray-500 mb-1">Judul Dokumentasi:</p>
                        <p id="deleteGalleryTitle" class="font-bold text-gray-900 text-sm"></p>
                    </div>
                </div>
                <p class="text-sm text-gray-600 flex items-start gap-2">
                    <svg class="w-5 h-5 text-yellow-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span>Data yang dihapus tidak dapat dikembalikan lagi.</span>
                </p>
            </div>

            <div class="px-6 py-4 bg-gray-50 flex gap-3 justify-end">
                <button onclick="closeDeleteModal()" class="px-5 py-2.5 bg-white border-2 border-gray-300 rounded-xl text-gray-700 font-semibold hover:bg-gray-50 transition-all">
                    Batal
                </button>
                <form id="deleteForm" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-red-500 to-red-600 rounded-xl text-white font-semibold hover:from-red-600 hover:to-red-700 transition-all shadow-lg hover:shadow-xl">
                        Ya, Hapus Dokumentasi
                    </button>
                </form>
            </div>
        </div>
    </div>

<style>
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .dropdown-menu {
        animation: slideDown 0.2s ease-out;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .modal-overlay {
        animation: fadeIn 0.2s ease-out;
    }

    .modal-content {
        animation: slideDown 0.3s ease-out;
    }

    /* Tambahkan untuk mencegah pergeseran layout */
    body {
        overflow-x: hidden;
    }

    /* Perbaikan untuk dropdown */
    .dropdown-container {
        position: relative;
    }

    .dropdown-menu-fixed {
        position: fixed;
        z-index: 9999;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<script>
    // Sort Toggle Function
    function toggleSort() {
        const sortInput = document.getElementById('sortInput');
        const currentSort = sortInput.value;
        sortInput.value = currentSort === 'asc' ? 'desc' : 'asc';
        document.getElementById('filterForm').submit();
    }

    // Delete Modal Functions
    function openDeleteModal(galleryId, galleryTitle) {
        document.getElementById('deleteModal').classList.remove('hidden');
        document.getElementById('deleteGalleryTitle').textContent = galleryTitle;
        document.getElementById('deleteForm').action = `/writer/gallery/${galleryId}`;
        document.body.style.overflow = 'hidden';
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeDeleteModal();
    });

    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) closeDeleteModal();
    });
</script>

@endsection