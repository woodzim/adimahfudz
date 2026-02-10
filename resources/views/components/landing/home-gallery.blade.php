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
        return $item;
    });
@endphp

<section class="w-full bg-white py-16 md:py-32 px-4 md:px-20 font-sans overflow-hidden"
         x-data="gallerySlider({{ count($galleries) }})"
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
                        <div class="w-full flex-shrink-0 relative">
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
                <div class="relative aspect-[3/4] rounded-[50px] overflow-hidden group shadow-sm hover:shadow-2xl transition-all duration-700 hover:-translate-y-4 bg-gray-100 cursor-pointer">
                    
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
    function gallerySlider(totalSlides) {
        return {
            currentIndex: 0,
            totalSlides: totalSlides,
            touchStartX: 0,
            touchEndX: 0,
            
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
            }
        }
    }
</script>