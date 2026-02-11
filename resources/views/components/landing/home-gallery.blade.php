{{-- resources/views/components/landing/home-gallery.blade.php --}}
@php
    use App\Models\Gallery;
    use Illuminate\Support\Facades\Storage;
    
    // Ambil galeri terbaru
    $rawGalleries = Gallery::with('category')->orderBy('date', 'desc')->take(3)->get();

    // Pre-process URL gambar agar view lebih bersih
    $galleries = $rawGalleries->map(function($item) {
        $url = 'https://images.unsplash.com/photo-1542744095-fcf48d80b0fd'; // Default fallback
        if (!empty($item->cover_image)) {
            $url = str_starts_with($item->cover_image, 'http') 
                   ? $item->cover_image 
                   : asset('storage/' . $item->cover_image);
        }
        $item->processed_url = $url;
        $item->media_items = $item->media_items; // Access the accessor
        return $item;
    });
@endphp

<section class="w-full bg-white py-16 md:py-32 px-4 md:px-20 font-sans overflow-hidden"
         x-data="gallerySlider({ totalSlides: {{ count($galleries) }}, galleries: {{ json_encode($galleries) }} })"
         x-init="init()">
    
    <div class="max-w-7xl mx-auto">
        
        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-10 md:mb-16 gap-4 md:gap-6">
            <div class="max-w-2xl">
                <span class="text-[10px] md:text-sm font-bold tracking-[0.3em] uppercase text-p300 block mb-3 md:mb-4">Visual Documentation</span>
                <h2 class="font-druk text-4xl md:text-6xl text-p500 uppercase leading-none">
                    Galeri <br> Kegiatan
                </h2>
            </div>
            <p class="text-gray-400 text-xs md:text-sm w-full md:max-w-xs text-left md:text-right leading-relaxed">
                Dokumentasi aktivitas vokasi nasional dan sertifikasi profesional Pak Adi Mahfudz.
            </p>
        </div>

        {{-- MOBILE VIEW: CAROUSEL (< md) --}}
        <div class="md:hidden relative w-full touch-pan-y">
            <div class="overflow-hidden rounded-[2.5rem] shadow-xl">
                <div class="flex transition-transform duration-500 ease-out h-[500px]"
                     :style="`transform: translateX(-${currentIndex * 100}%)`"
                     @touchstart="touchStart"
                     @touchend="touchEnd">
                    
                    @foreach($galleries as $gallery)
                        <div class="w-full flex-shrink-0 relative" @click="openModal(gallery)">
                            {{-- Gambar --}}
                            <img src="{{ $gallery->processed_url }}" 
                                 class="absolute inset-0 w-full h-full object-cover"
                                 alt="{{ $gallery->title }}">
                            
                            {{-- Overlay & Content (Mobile Always Visible) --}}
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent"></div>
                            
                            <div class="absolute inset-0 p-8 flex flex-col justify-end">
                                <div class="flex justify-between items-center mb-4">
                                    <span class="bg-p300 text-white px-3 py-1 text-[9px] font-bold uppercase tracking-widest rounded-full">
                                        {{ $gallery->category->name ?? 'Kegiatan' }}
                                    </span>
                                    <span class="text-white/70 font-druk text-[10px]">
                                        {{ \Carbon\Carbon::parse($gallery->date)->format('d/m/y') }}
                                    </span>
                                </div>
                                <h3 class="text-white font-druk text-2xl leading-tight uppercase mb-2">
                                    {{ $gallery->title }}
                                </h3>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Indicators --}}
            @if(count($galleries) > 1)
                <div class="flex justify-center gap-2 mt-6">
                    <template x-for="i in totalSlides">
                        <button @click="currentIndex = i - 1" 
                                class="h-1.5 rounded-full transition-all duration-300"
                                :class="currentIndex === i - 1 ? 'w-8 bg-p500' : 'w-2 bg-gray-200'">
                        </button>
                    </template>
                </div>
            @endif
        </div>

        {{-- DESKTOP VIEW: GRID (>= md) --}}
        <div class="hidden md:grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($galleries as $gallery)
                <div class="relative aspect-[3/4] rounded-[50px] overflow-hidden group shadow-sm hover:shadow-2xl transition-all duration-700 hover:-translate-y-4 bg-gray-100 cursor-pointer" @click="openModal(gallery)">
                    
                    {{-- Gambar --}}
                    <img src="{{ $gallery->processed_url }}" 
                         class="absolute inset-0 w-full h-full object-cover grayscale group-hover:grayscale-0 group-hover:scale-110 transition-all duration-1000"
                         alt="{{ $gallery->title }}">
                    
                    {{-- Overlay --}}
                    <div class="absolute inset-0 bg-gradient-to-t from-p500/90 via-p500/20 to-transparent opacity-60 group-hover:opacity-90 transition-opacity duration-500"></div>

                    {{-- Konten Teks --}}
                    <div class="absolute inset-0 p-10 flex flex-col justify-end transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                        <div class="flex justify-between items-center mb-4">
                            <span class="bg-p300 text-white px-4 py-1 text-[10px] font-bold uppercase tracking-widest rounded-full">
                                {{ $gallery->category->name ?? 'Kegiatan' }} 
                            </span>
                            <span class="text-white/50 font-druk text-[10px]">
                                {{ \Carbon\Carbon::parse($gallery->date)->format('d/m/y') }} 
                            </span>
                        </div>
                        
                        <h3 class="text-white font-druk text-2xl leading-none uppercase mb-4 opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100">
                            {{ $gallery->title }} 
                        </h3>
                        
                        <div class="flex items-center gap-3 opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-200">
                            <div class="w-8 h-8 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-white text-[10px]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            </div>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-white">Lihat Detail</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($galleries->isEmpty())
            <div class="text-center py-20 bg-gray-50 rounded-[40px]">
                <p class="text-gray-400 font-druk tracking-widest uppercase">Belum ada dokumentasi kegiatan</p>
            </div>
        @endif
    </div>
</section>

{{-- Alpine Logic --}}
<script>
    function gallerySlider(initialData) { // Changed parameter to initialData object
        return {
            currentIndex: 0,
            totalSlides: initialData.totalSlides, // Use initialData
            galleries: initialData.galleries, // Added galleries
            touchStartX: 0,
            touchEndX: 0,
            
            // Modal properties
            isOpen: false,
            selectedGallery: null,
            currentMediaIndex: 0,

            init() {
                // Auto play di mobile (opsional)
                if (window.innerWidth < 768 && this.totalSlides > 1) {
                    setInterval(() => {
                        this.nextSlide();
                    }, 4000);
                }
            },

            nextSlide() {
                this.currentIndex = (this.currentIndex + 1) % this.totalSlides;
            },

            prevSlide() {
                this.currentIndex = (this.currentIndex - 1 + this.totalSlides) % this.totalSlides;
            },

            touchStart(e) {
                this.touchStartX = e.changedTouches[0].screenX;
            },

            touchEnd(e) {
                this.touchEndX = e.changedTouches[0].screenX;
                if (this.touchEndX < this.touchStartX - 50) this.nextSlide();
                if (this.touchEndX > this.touchStartX + 50) this.prevSlide();
            },

            // Modal Methods (copied from galleryGrid)
            openModal(gallery, e) {
                if(e) e.preventDefault();
                this.selectedGallery = {
                    ...gallery,
                    category: gallery.category ? gallery.category.name : null,
                    date: this.formatDateSimple(gallery.date), // Assuming gallery.date is raw date string
                    media_items: gallery.media_items && gallery.media_items.length > 0 
                        ? gallery.media_items 
                        : [{ type: 'image', url: gallery.processed_url }] // Use processed_url as fallback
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
            formatDateSimple(dateString) { // Added from galleryGrid
                if (!dateString) return '';
                const date = new Date(dateString);
                const day = String(date.getDate()).padStart(2, '0');
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const year = String(date.getFullYear()).slice(-2);
                return `${day}/${month}/${year}`;
            },
        }
    }
</script>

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