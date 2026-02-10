{{-- resources/views/components/landing/news/list.blade.php --}}
@props(['news', 'categories', 'hasParams' => false])

@php
$newsArray = $news->items();
@endphp

<section class="w-full py-10 md:py-16 px-4 md:px-10 lg:px-16 bg-[#FAFAFA]" 
         x-data="newsGrid({{ json_encode([
             'news' => [
                 'data' => $newsArray,
                 'current_page' => $news->currentPage(),
                 'last_page' => $news->lastPage(),
                 'total' => $news->total(),
                 'from' => $news->firstItem(),
                 'to' => $news->lastItem(),
                 'per_page' => $news->perPage()
             ],
             'categories' => $categories->toArray(),
             'search' => request('search', ''),
             'category' => request('category', ''),
             'sort' => request('sort', 'desc'),
             'date_from' => request('date_from', ''),
             'date_to' => request('date_to', ''),
             'hasDateFilter' => request()->hasAny(['date_from', 'date_to']),
             'hasParams' => $hasParams 
         ]) }})" 
         x-cloak>
    
    <div class="max-w-[1440px] mx-auto">
        
        {{-- ================================================================= --}}
        {{-- BAGIAN TOOLBAR / FILTER (MODERN PILL DESIGN)                     --}}
        {{-- ================================================================= --}}
        <div class="mb-10 lg:mb-14 sticky top-24 z-30">
            <div id="newsFilterForm" @submit.prevent="fetchNews()">
                
                {{-- Container Putih Melayang --}}
                <div class="bg-white rounded-[2rem] p-2 md:p-3 shadow-xl shadow-gray-200/50 border border-gray-100/80 backdrop-blur-xl">
                    <div class="flex flex-col md:flex-row gap-2 md:gap-4 items-center">
                        
                        {{-- 1. SEARCH INPUT --}}
                        <div class="relative flex-grow w-full md:w-auto group">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-5 pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400 group-focus-within:text-[#A65E2E] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            <input type="text" 
                                   x-model="filters.search" 
                                   @input.debounce.500ms="fetchNews()" 
                                   class="w-full pl-12 pr-10 py-3.5 rounded-[1.5rem] border-none bg-gray-50 focus:bg-white focus:ring-2 focus:ring-[#A65E2E]/20 text-gray-700 placeholder-gray-400 transition-all duration-300" 
                                   placeholder="Cari topik atau kata kunci...">
                            
                            {{-- Clear Button --}}
                            <button x-show="filters.search" 
                                    @click="filters.search = ''; fetchNews()" 
                                    type="button" 
                                    class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-300 hover:text-red-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        {{-- Divider (Desktop) --}}
                        <div class="hidden md:block w-px h-8 bg-gray-200 mx-1"></div>

                        {{-- 2. FILTER CONTROLS --}}
                        <div class="flex flex-row w-full md:w-auto gap-2 overflow-x-auto pb-1 md:pb-0 no-scrollbar">
                            
                            {{-- Category Dropdown --}}
                            <div class="relative flex-1 md:flex-none min-w-[140px]" x-data="{ open: false }" @click.away="open = false">
                                <button type="button" @click="open = !open" 
                                        class="flex items-center justify-between w-full gap-3 px-5 py-3.5 rounded-[1.5rem] transition-all duration-300 font-medium text-sm whitespace-nowrap"
                                        :class="filters.category || open ? 'bg-[#FFF0E6] text-[#A65E2E]' : 'bg-gray-50 text-gray-600 hover:bg-gray-100'">
                                    
                                    <span class="truncate max-w-[100px]" x-text="filters.category || 'Semua Kategori'"></span>
                                    <svg class="w-4 h-4 transition-transform duration-300" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>

                                {{-- Dropdown Menu --}}
                                <div x-show="open" 
                                     x-transition:enter="transition ease-out duration-200"
                                     x-transition:enter-start="opacity-0 translate-y-2"
                                     x-transition:enter-end="opacity-100 translate-y-0"
                                     class="absolute right-0 md:left-0 z-50 mt-2 w-64 rounded-2xl bg-white shadow-2xl shadow-gray-200/50 border border-gray-100 py-2 max-h-80 overflow-y-auto" 
                                     style="display: none;">
                                    
                                    <button type="button" @click="filters.category = ''; fetchNews(); open = false" class="w-full px-5 py-3 text-left text-sm hover:bg-[#FFF0E6] hover:text-[#A65E2E] transition-colors flex items-center gap-3">
                                        <div class="w-2 h-2 rounded-full" :class="filters.category == '' ? 'bg-[#A65E2E]' : 'bg-gray-200'"></div>
                                        <span>Semua Kategori</span>
                                    </button>
                                    
                                    <div class="h-px bg-gray-100 mx-4 my-1"></div>
                                    
                                    <template x-for="cat in categories" :key="cat.id">
                                        <button type="button" @click="filters.category = cat.name; fetchNews(); open = false" 
                                                class="w-full px-5 py-3 text-left text-sm hover:bg-[#FFF0E6] hover:text-[#A65E2E] transition-colors flex items-center gap-3 group"
                                                :class="filters.category == cat.name ? 'text-[#A65E2E] font-bold bg-[#FFF0E6]/50' : 'text-gray-600'">
                                            <div class="w-2 h-2 rounded-full transition-colors" :class="filters.category == cat.name ? 'bg-[#A65E2E]' : 'bg-gray-200 group-hover:bg-[#A65E2E]'"></div>
                                            <span x-text="cat.name"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>

                            {{-- Sort Button --}}
                            <button type="button" @click="toggleSort()" 
                                    class="flex items-center justify-center gap-2 px-5 py-3.5 rounded-[1.5rem] transition-all duration-300 text-sm font-medium whitespace-nowrap min-w-[120px]"
                                    :class="filters.sort === 'asc' ? 'bg-[#FFF0E6] text-[#A65E2E]' : 'bg-gray-50 text-gray-600 hover:bg-gray-100'">
                                
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="filters.sort === 'asc' ? 'M3 4h13M3 8h9m-9 4h9m5-4v12m0 0l-4-4m4 4l4-4' : 'M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12'"/>
                                </svg>
                                <span x-text="filters.sort === 'asc' ? 'Terlama' : 'Terbaru'"></span>
                            </button>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================================================================= --}}
        {{-- BAGIAN GRID & CARD (DESAIN BARU)                                 --}}
        {{-- ================================================================= --}}
        <div id="news-grid-content">
            <div x-show="!loading">
                
                {{-- Grid Container --}}
                <div x-html="gridHTML" class="transition-opacity duration-300"></div>

                {{-- Pagination --}}
                <div x-show="news.last_page > 1" class="mt-16 flex flex-col items-center gap-4">
                    <div class="flex gap-2 flex-wrap justify-center p-2 bg-white rounded-full shadow-lg border border-gray-100">
                        <button type="button" @click="changePage(news.current_page - 1)" :disabled="news.current_page === 1" class="inline-flex items-center justify-center w-10 h-10 rounded-full transition-colors disabled:opacity-30 disabled:cursor-not-allowed hover:bg-[#FFF0E6] hover:text-[#A65E2E] text-gray-500"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></button>
                        <template x-for="page in getPaginationPages()" :key="page">
                            <button type="button" @click="changePage(page)" class="inline-flex items-center justify-center w-10 h-10 rounded-full transition-all text-sm font-medium" :class="page === news.current_page ? 'bg-[#A65E2E] text-white shadow-md' : 'text-gray-600 hover:bg-gray-100'" x-text="page"></button>
                        </template>
                        <button type="button" @click="changePage(news.current_page + 1)" :disabled="news.current_page === news.last_page" class="inline-flex items-center justify-center w-10 h-10 rounded-full transition-colors disabled:opacity-30 disabled:cursor-not-allowed hover:bg-[#FFF0E6] hover:text-[#A65E2E] text-gray-500"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></button>
                    </div>
                </div>
            </div>
            
            {{-- Loading State --}}
            <div x-show="loading" class="py-32 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-[#FFF0E6] mb-6 animate-pulse">
                    <svg class="w-8 h-8 text-[#A65E2E] animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                </div>
                <p class="text-gray-500 font-medium">Memuat artikel terbaru...</p>
            </div>
        </div>

    </div>
</section>

@push('scripts')
<script>
function newsGrid(initialData) {
    return {
        // State
        news: initialData.news,
        categories: initialData.categories,
        filters: {
            search: initialData.search,
            category: initialData.category,
            sort: initialData.sort,
            date_from: initialData.date_from,
            date_to: initialData.date_to,
            page: initialData.news.current_page
        },
        loading: false,
        gridHTML: '',
        newsRouteBase: '/berita',

        init() {
            this.renderGrid();
        },

        renderGrid() {
            if (this.news.data.length === 0) {
                this.gridHTML = this.getEmptyStateHTML();
                return;
            }
            this.gridHTML = this.generateGridHTML(this.news.data);
        },

        // --- GRID CONFIGURATION (2 Kolom di Mobile) ---
        generateGridHTML(newsData) {
            let html = '<div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6 lg:gap-8">';
            newsData.forEach(item => {
                html += this.generateCardHTML(item);
            });
            html += '</div>';
            return html;
        },
        
        // --- CARD STYLE (Sama seperti sebelumnya) ---
        generateCardHTML(item) {
            const d = new Date(item.date);
            const formattedDate = `${String(d.getDate()).padStart(2,'0')}/${String(d.getMonth()+1).padStart(2,'0')}/${String(d.getFullYear()).slice(-2)}`;
            const categoryName = item.category?.name || 'UMUM';

            return `
                <a href="${this.newsRouteBase}/${item.slug}" class="group h-full block">
                    <div class="flex flex-col h-full bg-white rounded-2xl md:rounded-[2rem] overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-gray-100">
                        
                        {{-- 1. IMAGE --}}
                        <div class="relative h-32 sm:h-40 md:h-64 overflow-hidden">
                            <img src="${item.img}" 
                                 alt="${item.title}" 
                                 class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/10 to-transparent"></div>
                        </div>

                        {{-- 2. CONTENT WRAPPER --}}
                        <div class="p-4 md:p-8 flex flex-col flex-grow">
                            
                            {{-- Meta Row --}}
                            <div class="flex justify-between items-center mb-3 md:mb-4">
                                <span class="inline-block px-2 py-1 md:px-3 md:py-1 rounded-full bg-[#FFF0E6] text-[#A65E2E] text-[9px] md:text-xs font-bold uppercase tracking-wider">
                                    ${categoryName}
                                </span>
                                <span class="text-[10px] md:text-xs text-gray-400 font-medium">
                                    ${formattedDate}
                                </span>
                            </div>

                            {{-- Title --}}
                            <h3 class="text-sm md:text-xl font-bold text-gray-900 mb-2 md:mb-3 uppercase leading-tight line-clamp-3 group-hover:text-[#A65E2E] transition-colors">
                                ${item.title}
                            </h3>
                            
                            {{-- Description --}}
                            <p class="hidden md:block text-gray-500 text-sm leading-relaxed line-clamp-2 mb-6">
                                ${item.description || item.excerpt || ''}
                            </p>

                            {{-- Footer Button --}}
                            <div class="mt-auto flex items-center gap-2 md:gap-3 pt-2">
                                <div class="w-6 h-6 md:w-10 md:h-10 rounded-full bg-[#A65E2E] flex items-center justify-center text-white transition-transform group-hover:scale-110 flex-shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 md:h-4 md:w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </div>
                                <span class="text-[9px] md:text-xs font-bold text-[#A65E2E] uppercase tracking-widest">
                                    Read Article
                                </span>
                            </div>

                        </div>
                    </div>
                </a>
            `;
        },
        
        getEmptyStateHTML() {
             return `
                <div class="py-20 text-center col-span-2 md:col-span-2 lg:col-span-3">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gray-100 mb-6">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Tidak ada berita ditemukan</h3>
                    <p class="text-gray-500 mb-6">Coba ubah kata kunci pencarian atau filter kategori.</p>
                    <button @click="resetFilters()" class="inline-flex items-center px-6 py-3 bg-[#A65E2E] text-white rounded-full text-sm font-bold shadow-lg hover:bg-[#8B4D24] transition-all">Reset Filter</button>
                </div>
            `;
        },

        async fetchNews() {
             this.loading = true;
             try {
                const params = new URLSearchParams();
                if (this.filters.search) params.set('search', this.filters.search);
                if (this.filters.category) params.set('category', this.filters.category);
                if (this.filters.sort && this.filters.sort !== 'desc') params.set('sort', this.filters.sort);
                if (this.filters.page > 1) params.set('page', this.filters.page);
                params.set('ajax', '1');

                const response = await fetch(`${this.newsRouteBase}?${params.toString()}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                });
                const data = await response.json();
                if (data.success) {
                    this.news = data.news;
                    this.renderGrid();
                    this.updateURL();
                }
             } catch (e) {
                 console.error(e);
             } finally {
                 this.loading = false;
             }
        },

        updateURL() {
            const params = new URLSearchParams();
            if (this.filters.search) params.set('search', this.filters.search);
            if (this.filters.category) params.set('category', this.filters.category);
            if (this.filters.sort !== 'desc') params.set('sort', this.filters.sort);
            if (this.filters.page > 1) params.set('page', this.filters.page);
            
            const newUrl = params.toString() ? `?${params.toString()}` : window.location.pathname;
            window.history.replaceState({}, '', newUrl);
        },

        toggleSort() {
            this.filters.sort = this.filters.sort === 'asc' ? 'desc' : 'asc';
            this.filters.page = 1;
            this.fetchNews();
        },
        
        changePage(page) {
            if (page < 1 || page > this.news.last_page) return;
            this.filters.page = page;
            this.fetchNews();
        },

        resetFilters() {
            this.filters.search = '';
            this.filters.category = '';
            this.filters.sort = 'desc';
            this.filters.page = 1;
            this.fetchNews();
        },
        
        getPaginationPages() {
            const current = this.news.current_page;
            const last = this.news.last_page;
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
        }
    }
}
</script>
@endpush