{{-- resources/views/components/landing/gallery/grid.blade.php --}}
@props(['galleries', 'categories'])

<section class="w-full bg-[#FAFAFA] py-12 md:py-20 px-4 md:px-10 lg:px-16" 
         x-data="galleryGrid({{ json_encode([
             'galleries' => $galleries->toArray(),
             'categories' => $categories,
             'currentPage' => $galleries->currentPage(),
             'lastPage' => $galleries->lastPage(),
             'total' => $galleries->total(),
             'from' => $galleries->firstItem(),
             'to' => $galleries->lastItem(),
             'search' => request('search', ''),
             'category_id' => request('category_id', ''),
             'sort' => request('sort', 'desc'),
             'date_from' => request('date_from', ''),
             'date_to' => request('date_to', ''),
             'hasDateFilter' => request()->hasAny(['date_from', 'date_to'])
         ]) }})" 
         x-cloak>
    
    <div class="max-w-[1440px] mx-auto">
        
        {{-- ================= 1. TOOLBAR (MODERN PILL DESIGN) ================= --}}
        <div class="mb-12 lg:mb-16 sticky top-24 z-30">
            <div id="galleryFilterForm" @submit.prevent="fetchGalleries()">
                
                {{-- Container Putih Melayang --}}
                <div class="bg-white rounded-[2rem] p-2 md:p-3 shadow-xl shadow-gray-200/50 border border-gray-100/80 backdrop-blur-xl">
                    <div class="flex flex-col md:flex-row gap-2 md:gap-4 items-center">
                        
                        {{-- Search Input --}}
                        <div class="relative flex-grow w-full md:w-auto group">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-5 pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400 group-focus-within:text-[#A65E2E] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            <input type="text" 
                                   x-model="filters.search" 
                                   @input.debounce.500ms="fetchGalleries()" 
                                   class="w-full pl-12 pr-10 py-3.5 rounded-[1.5rem] border-none bg-gray-50 focus:bg-white focus:ring-2 focus:ring-[#A65E2E]/20 text-gray-700 placeholder-gray-400 transition-all duration-300" 
                                   placeholder="Cari dokumentasi...">
                            
                            {{-- Clear Button --}}
                            <button x-show="filters.search" 
                                    @click="filters.search = ''; fetchGalleries()" 
                                    type="button" 
                                    class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-300 hover:text-red-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        {{-- Divider --}}
                        <div class="hidden md:block w-px h-8 bg-gray-200 mx-1"></div>

                        {{-- Filter Controls --}}
                        <div class="flex flex-row w-full md:w-auto gap-2 overflow-x-auto pb-1 md:pb-0 no-scrollbar">
                            
                            {{-- Category Dropdown --}}
                            <div class="relative flex-1 md:flex-none min-w-[140px]" x-data="{ open: false }" @click.away="open = false">
                                <button type="button" @click="open = !open" 
                                        class="flex items-center justify-between w-full gap-3 px-5 py-3.5 rounded-[1.5rem] transition-all duration-300 font-medium text-sm whitespace-nowrap"
                                        :class="filters.category_id || open ? 'bg-[#FFF0E6] text-[#A65E2E]' : 'bg-gray-50 text-gray-600 hover:bg-gray-100'">
                                    
                                    <span class="truncate max-w-[100px]" x-text="filters.category_id ? getCategoryName(filters.category_id) : 'Kategori'"></span>
                                    <svg class="w-4 h-4 transition-transform duration-300" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>

                                <div x-show="open" 
                                     class="absolute right-0 md:left-0 z-50 mt-2 w-64 rounded-2xl bg-white shadow-2xl shadow-gray-200/50 border border-gray-100 py-2 max-h-80 overflow-y-auto" 
                                     style="display: none;">
                                    <button type="button" @click="filters.category_id = ''; fetchGalleries(); open = false" class="w-full px-5 py-3 text-left text-sm hover:bg-[#FFF0E6] hover:text-[#A65E2E] transition-colors flex items-center gap-3">
                                        <div class="w-2 h-2 rounded-full" :class="!filters.category_id ? 'bg-[#A65E2E]' : 'bg-gray-200'"></div>
                                        <span>Semua Kategori</span>
                                    </button>
                                    <div class="h-px bg-gray-100 mx-4 my-1"></div>
                                    <template x-for="cat in categories" :key="cat.id">
                                        <button type="button" @click="filters.category_id = cat.id; fetchGalleries(); open = false" 
                                                class="w-full px-5 py-3 text-left text-sm hover:bg-[#FFF0E6] hover:text-[#A65E2E] transition-colors flex items-center gap-3 group"
                                                :class="filters.category_id == cat.id ? 'text-[#A65E2E] font-bold bg-[#FFF0E6]/50' : 'text-gray-600'">
                                            <div class="w-2 h-2 rounded-full transition-colors" :class="filters.category_id == cat.id ? 'bg-[#A65E2E]' : 'bg-gray-200 group-hover:bg-[#A65E2E]'"></div>
                                            <span x-text="cat.name"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>

                            {{-- Sort Button --}}
                            <button type="button" @click="toggleSort()" 
                                    class="flex items-center justify-center gap-2 px-5 py-3.5 rounded-[1.5rem] transition-all duration-300 text-sm font-medium whitespace-nowrap min-w-[120px]"
                                    :class="filters.sort === 'asc' ? 'bg-[#FFF0E6] text-[#A65E2E]' : 'bg-gray-50 text-gray-600 hover:bg-gray-100'">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="filters.sort === 'asc' ? 'M3 4h13M3 8h9m-9 4h9m5-4v12m0 0l-4-4m4 4l4-4' : 'M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12'"/></svg>
                                <span x-text="filters.sort === 'asc' ? 'Terlama' : 'Terbaru'"></span>
                            </button>

                            {{-- Date Filter Button --}}
                            <button type="button" @click="toggleDateFilter()" 
                                    class="flex items-center justify-center gap-2 px-5 py-3.5 rounded-[1.5rem] transition-all duration-300 text-sm font-medium whitespace-nowrap relative"
                                    :class="hasDateFilter ? 'bg-[#E6FFFA] text-[#059669] ring-1 ring-[#059669]/30' : 'bg-gray-50 text-gray-600 hover:bg-gray-100'">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span class="hidden sm:inline">Tanggal</span>
                                <span x-show="hasDateFilter" class="absolute top-2 right-2 w-2 h-2 bg-[#059669] rounded-full"></span>
                            </button>

                        </div>
                    </div>
                </div>

                {{-- Date Range Panel --}}
                <div x-show="showDateFilter" 
                     x-transition 
                     class="mt-4 p-5 bg-white rounded-2xl border border-gray-100 shadow-xl max-w-3xl mx-auto relative z-20">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Dari Tanggal</label>
                            <input type="date" x-model="filters.date_from" class="w-full px-4 py-2.5 rounded-xl border-gray-200 focus:border-[#A65E2E] focus:ring-[#A65E2E] text-sm bg-gray-50">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Sampai Tanggal</label>
                            <input type="date" x-model="filters.date_to" class="w-full px-4 py-2.5 rounded-xl border-gray-200 focus:border-[#A65E2E] focus:ring-[#A65E2E] text-sm bg-gray-50">
                        </div>
                        <div class="flex gap-2">
                            <button @click="applyDateFilter()" class="flex-1 px-4 py-2.5 bg-[#A65E2E] text-white rounded-xl text-sm font-bold hover:bg-[#8B4D24] transition">Terapkan</button>
                            <button @click="clearDateFilter()" class="flex-1 px-4 py-2.5 bg-gray-100 text-gray-600 rounded-xl text-sm font-bold hover:bg-gray-200 transition">Reset</button>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- ================= 2. GALLERY GRID (DESIGN BARU) ================= --}}
        <div id="gallery-grid-content">
            <div x-show="!loading && galleries.data.length > 0">
                
                {{-- Grid Layout (2 Kolom Mobile, 3 Desktop) --}}
                <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6 lg:gap-8">
                    
                    <template x-for="gallery in galleries.data" :key="gallery.id">
                        <button @click="openModal(gallery, $event)" 
                                class="group relative flex flex-col h-full bg-white rounded-2xl md:rounded-[2rem] overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-gray-100 text-left">
                            
                            {{-- 1. IMAGE AREA --}}
                            <div class="relative h-40 sm:h-48 md:h-64 overflow-hidden w-full">
                                <template x-if="gallery.image_url">
                                    <img :src="gallery.image_url" 
                                         :alt="gallery.title" 
                                         class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700"
                                         loading="lazy">
                                </template>
                                <template x-if="!gallery.image_url">
                                    <div class="w-full h-full bg-gray-100 flex items-center justify-center">
                                        <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                </template>
                                {{-- Gradient Overlay --}}
                                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                            </div>

                            {{-- 2. CONTENT WRAPPER --}}
                            <div class="p-4 md:p-6 flex flex-col flex-grow w-full">
                                
                                {{-- Meta Row --}}
                                <div class="flex justify-between items-center mb-3 md:mb-4 w-full">
                                    <template x-if="gallery.category">
                                        <span class="inline-block px-2 py-1 md:px-3 md:py-1 rounded-full bg-[#FFF0E6] text-[#A65E2E] text-[9px] md:text-xs font-bold uppercase tracking-wider" 
                                              x-text="gallery.category.name || gallery.category">
                                        </span>
                                    </template>
                                    <span class="text-[10px] md:text-xs text-gray-400 font-medium whitespace-nowrap" x-text="formatDateSimple(gallery.date)"></span>
                                </div>

                                {{-- Title --}}
                                <h3 class="text-sm md:text-lg font-bold text-gray-900 mb-2 uppercase leading-tight line-clamp-2 group-hover:text-[#A65E2E] transition-colors" x-text="gallery.title"></h3>
                                
                                {{-- Description (Desktop Only) --}}
                                <p class="hidden md:block text-gray-500 text-xs md:text-sm leading-relaxed line-clamp-2 mb-4" x-text="gallery.description || ''"></p>

                                {{-- Footer Button --}}
                                <div class="mt-auto flex items-center gap-2 pt-2">
                                    <div class="w-6 h-6 md:w-8 md:h-8 rounded-full bg-[#A65E2E] flex items-center justify-center text-white transition-transform group-hover:scale-110 flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 md:h-4 md:w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <span class="text-[9px] md:text-xs font-bold text-[#A65E2E] uppercase tracking-widest">
                                        View Gallery
                                    </span>
                                </div>

                            </div>
                        </button>
                    </template>

                </div>

                {{-- ================= 3. PAGINATION ================= --}}
                <div x-show="galleries.last_page > 1" class="mt-16 flex flex-col items-center gap-4">
                    <div class="flex gap-2 flex-wrap justify-center p-2 bg-white rounded-full shadow-lg border border-gray-100">
                        <button @click="changePage(galleries.current_page - 1)" :disabled="galleries.current_page === 1" class="inline-flex items-center justify-center w-10 h-10 rounded-full transition-colors disabled:opacity-30 disabled:cursor-not-allowed hover:bg-[#FFF0E6] hover:text-[#A65E2E] text-gray-500"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></button>
                        <template x-for="page in getPaginationPages()" :key="page">
                            <button @click="changePage(page)" class="inline-flex items-center justify-center w-10 h-10 rounded-full transition-all text-sm font-medium" :class="page === galleries.current_page ? 'bg-[#A65E2E] text-white shadow-md' : 'text-gray-600 hover:bg-gray-100'" x-text="page"></button>
                        </template>
                        <button @click="changePage(galleries.current_page + 1)" :disabled="galleries.current_page === galleries.last_page" class="inline-flex items-center justify-center w-10 h-10 rounded-full transition-colors disabled:opacity-30 disabled:cursor-not-allowed hover:bg-[#FFF0E6] hover:text-[#A65E2E] text-gray-500"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></button>
                    </div>
                </div>
            </div>

            {{-- Empty & Loading States --}}
            <div x-show="!loading && galleries.data.length === 0" class="py-32 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 mb-4 text-gray-400">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900">Tidak ada dokumentasi ditemukan</h3>
                <button @click="resetFilters()" class="mt-4 px-6 py-2 bg-[#A65E2E] text-white rounded-full text-sm font-medium hover:bg-[#8B4D24] transition">Reset Filter</button>
            </div>

            <div x-show="loading" class="py-32 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-[#FFF0E6] mb-6 animate-pulse">
                    <svg class="w-8 h-8 text-[#A65E2E] animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                </div>
                <p class="text-gray-500 font-medium">Memuat galeri...</p>
            </div>
        </div>

    </div>

    {{-- ================= 4. MODAL DETAIL (MODERN IMMERSIVE) ================= --}}
    <div x-show="isOpen" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[9999] flex items-center justify-center p-0 md:p-6"
         style="display: none;"
         @keydown.escape.window="closeModal()">
        
        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-neutral-900/95 backdrop-blur-md transition-opacity" @click="closeModal()"></div>

        {{-- Modal Container --}}
        <div class="relative w-full max-w-7xl h-full md:h-[90vh] bg-neutral-900 md:rounded-3xl overflow-hidden shadow-2xl flex flex-col lg:flex-row border border-white/10" 
             @click.stop
             x-show="isOpen"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-4">
            
            {{-- Close Button (Absolute) --}}
            <button @click="closeModal()" class="absolute top-4 right-4 z-50 p-2.5 bg-black/40 hover:bg-white/20 text-white rounded-full transition-all duration-300 border border-white/10 backdrop-blur-sm group">
                <svg class="w-5 h-5 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            {{-- 1. MEDIA VIEWER (LEFT/TOP) --}}
            <div class="flex-1 relative bg-black flex items-center justify-center group/nav overflow-hidden">
                
                {{-- Media Content --}}
                <template x-for="(media, index) in (selectedGallery?.media_items || [])" :key="index">
                    <div x-show="currentMediaIndex === index" 
                         x-transition:enter="transition ease-out duration-500"
                         x-transition:enter-start="opacity-0 scale-105"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="absolute inset-0 w-full h-full flex items-center justify-center p-0 md:p-8">
                        
                        <template x-if="media.type === 'image'">
                            <img :src="media.url" class="max-w-full max-h-full object-contain md:rounded-lg shadow-2xl">
                        </template>
                        <template x-if="media.type === 'video'">
                            <video :src="media.url" controls class="max-w-full max-h-full md:rounded-lg shadow-2xl bg-black"></video>
                        </template>
                    </div>
                </template>
                
                {{-- Navigation Arrows (Floating) --}}
                <div class="absolute inset-x-4 flex justify-between pointer-events-none" x-show="selectedGallery?.media_items?.length > 1">
                    <button @click="prevMedia()" class="pointer-events-auto p-3 bg-black/20 hover:bg-white text-white hover:text-black rounded-full backdrop-blur-md transition-all border border-white/10 hover:border-transparent transform hover:scale-110 active:scale-95">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button @click="nextMedia()" class="pointer-events-auto p-3 bg-black/20 hover:bg-white text-white hover:text-black rounded-full backdrop-blur-md transition-all border border-white/10 hover:border-transparent transform hover:scale-110 active:scale-95">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>

                {{-- Pagination Dots (Bottom) --}}
                <div class="absolute bottom-4 left-0 right-0 flex justify-center gap-2 pointer-events-none" x-show="selectedGallery?.media_items?.length > 1">
                    <template x-for="(media, index) in (selectedGallery?.media_items || [])" :key="'dot-'+index">
                        <div class="w-1.5 h-1.5 rounded-full transition-all duration-300" 
                             :class="currentMediaIndex === index ? 'bg-white w-4' : 'bg-white/40'"></div>
                    </template>
                </div>
            </div>

            {{-- 2. INFO PANEL (RIGHT/BOTTOM) --}}
            <div class="w-full lg:w-[400px] bg-neutral-900 border-t lg:border-t-0 lg:border-l border-white/10 flex flex-col">
                <div class="flex-1 overflow-y-auto p-6 md:p-8 custom-scrollbar">
                    
                    {{-- Header Meta --}}
                    <div class="flex flex-wrap items-center gap-3 mb-6">
                        <span class="px-3 py-1 bg-[#A65E2E] text-white text-[10px] font-bold uppercase tracking-widest rounded-full shadow-lg shadow-[#A65E2E]/20" x-text="selectedGallery?.category"></span>
                        <div class="flex items-center gap-1.5 text-neutral-400 text-xs font-medium">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span x-text="selectedGallery?.date"></span>
                        </div>
                    </div>

                    {{-- Title --}}
                    <h3 class="text-2xl md:text-3xl font-bold text-white mb-6 leading-tight tracking-tight" x-text="selectedGallery?.title"></h3>
                    
                    {{-- Divider --}}
                    <div class="w-12 h-1 bg-neutral-700 rounded-full mb-6"></div>

                    {{-- Description --}}
                    <div class="prose prose-invert prose-sm text-neutral-300 leading-relaxed">
                        <p x-text="selectedGallery?.description"></p>
                    </div>

                </div>

                {{-- Footer Actions (Optional) --}}
                <div class="p-6 border-t border-white/5 bg-neutral-900">
                    <button class="w-full py-3 px-4 bg-white/5 hover:bg-white/10 text-white text-sm font-medium rounded-xl transition-colors border border-white/5 flex items-center justify-center gap-2 group" @click="closeModal()">
                        <span>Tutup Detail</span>
                        <kbd class="hidden md:inline-block px-2 py-0.5 bg-neutral-800 rounded text-[10px] text-neutral-500 border border-neutral-700 group-hover:border-neutral-600 transition-colors">ESC</kbd>
                    </button>
                </div>
            </div>

        </div>
    </div>
@push('styles')
    <style>
            /* Custom Scrollbar for Dark Modal */
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.02);
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.2);
    }
    [x-cloak] { display: none !important; }
    /* Hide scrollbar for clean horizontal scroll */
    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }
    .no-scrollbar {
        -ms-overflow-style: none;  /* IE and Edge */
        scrollbar-width: none;  /* Firefox */
    }
    </style>
@endpush

@push('scripts')
    <script>
        function galleryGrid(initialData) {
            return {
                galleries: initialData.galleries,
                categories: initialData.categories,
                filters: {
                    search: initialData.search,
                    category_id: initialData.category_id,
                    sort: initialData.sort,
                    date_from: initialData.date_from,
                    date_to: initialData.date_to,
                    page: initialData.currentPage
                },
                showDateFilter: initialData.hasDateFilter,
                hasDateFilter: initialData.hasDateFilter,
                loading: false,
                isOpen: false,
                selectedGallery: null,
                currentMediaIndex: 0,
                
                init() { this.updateURL(); },

                formatDateSimple(dateString) {
                    if (!dateString) return '';
                    const date = new Date(dateString);
                    const day = String(date.getDate()).padStart(2, '0');
                    const month = String(date.getMonth() + 1).padStart(2, '0');
                    const year = String(date.getFullYear()).slice(-2);
                    return `${day}/${month}/${year}`;
                },
                
                getCategoryName(categoryId) {
                    const category = this.categories.find(cat => cat.id == categoryId);
                    return category ? category.name : '';
                },

                // --- Fetch Logic ---
                async fetchGalleries() {
                    this.loading = true;
                    try {
                        const params = new URLSearchParams();
                        if (this.filters.search) params.set('search', this.filters.search);
                        if (this.filters.category_id) params.set('category_id', this.filters.category_id);
                        if (this.filters.sort) params.set('sort', this.filters.sort);
                        if (this.filters.date_from) params.set('date_from', this.filters.date_from);
                        if (this.filters.date_to) params.set('date_to', this.filters.date_to);
                        if (this.filters.page > 1) params.set('page', this.filters.page);
                        params.set('ajax', '1');
                        
                        const response = await fetch(`{{ route('gallery.index') }}?${params.toString()}`, {
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                        });
                        const data = await response.json();
                        this.galleries = data.galleries;
                        this.updateURL();
                    } catch (error) {
                        console.error(error);
                    } finally {
                        this.loading = false;
                    }
                },

                updateURL() {
                    const params = new URLSearchParams();
                    if (this.filters.search) params.set('search', this.filters.search);
                    if (this.filters.category_id) params.set('category_id', this.filters.category_id);
                    if (this.filters.sort !== 'desc') params.set('sort', this.filters.sort);
                    if (this.filters.page > 1) params.set('page', this.filters.page);
                    const newUrl = `${window.location.pathname}?${params.toString()}`;
                    window.history.replaceState({}, '', newUrl);
                },

                // --- Modal Logic ---
                openModal(gallery, e) {
                    if(e) e.preventDefault();
                    this.selectedGallery = {
                        ...gallery,
                        category: gallery.category ? gallery.category.name : null,
                        date: this.formatDateSimple(gallery.date),
                        media_items: gallery.media_items && gallery.media_items.length > 0 
                            ? gallery.media_items 
                            : [{ type: 'image', url: gallery.image_url }]
                    };
                    this.currentMediaIndex = 0;
                    this.isOpen = true;
                    document.body.style.overflow = 'hidden';
                },
                closeModal() {
                    this.isOpen = false;
                    document.body.style.overflow = '';
                },
                nextMedia() {
                    if (this.selectedGallery?.media_items) {
                        this.currentMediaIndex = (this.currentMediaIndex + 1) % this.selectedGallery.media_items.length;
                    }
                },
                prevMedia() {
                    if (this.selectedGallery?.media_items) {
                        this.currentMediaIndex = (this.currentMediaIndex - 1 + this.selectedGallery.media_items.length) % this.selectedGallery.media_items.length;
                    }
                },

                // --- Pagination & Filter Helpers ---
                changePage(page) {
                    if (page < 1 || page > this.galleries.last_page) return;
                    this.filters.page = page;
                    this.fetchGalleries();
                },
                
                getPaginationPages() {
                    const current = this.galleries.current_page;
                    const last = this.galleries.last_page;
                    const pages = [];
                    if (last <= 7) {
                        for (let i = 1; i <= last; i++) pages.push(i);
                    } else {
                        pages.push(1);
                        if (current > 3) pages.push('...');
                        if (current > 2) pages.push(current - 1);
                        if (current !== 1 && current !== last) pages.push(current);
                        if (current < last - 1) pages.push(current + 1);
                        if (current < last - 2) pages.push('...');
                        pages.push(last);
                    }
                    return pages;
                },

                resetFilters() {
                    this.filters.search = '';
                    this.filters.category_id = '';
                    this.filters.page = 1;
                    this.fetchGalleries();
                },
                
                toggleSort() {
                    this.filters.sort = this.filters.sort === 'asc' ? 'desc' : 'asc';
                    this.fetchGalleries();
                },

                toggleDateFilter() { this.showDateFilter = !this.showDateFilter; },
                handleDateChange() { /* Logic handled in fetch */ },
                applyDateFilter() { this.hasDateFilter = true; this.fetchGalleries(); },
                clearDateFilter() { this.filters.date_from = ''; this.filters.date_to = ''; this.hasDateFilter = false; this.fetchGalleries(); }
            };
        }
    </script>
@endpush