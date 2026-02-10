{{-- resources/views/components/landing/home-news.blade.php --}}
@php
    $controller = new \App\Http\Controllers\UserNewsController();
    $popularNews = collect($controller->getPopular())->take(3);
@endphp

<section class="w-full bg-white py-16 md:py-32 px-4 md:px-20 font-sans overflow-hidden" 
         x-data="newsSlider({{ count($popularNews) }})" 
         x-init="init()">
    
    <div class="max-w-7xl mx-auto">
        
        {{-- HEADER SECTION --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-10 md:mb-16 gap-4 md:gap-6">
            <div class="max-w-2xl">
                <span class="text-[10px] md:text-sm font-bold tracking-[0.3em] uppercase text-p300 block mb-3 md:mb-4">News & Updates</span>
                <h2 class="font-druk text-3xl md:text-6xl text-p500 uppercase leading-none">
                    Arsip <br> Berita
                </h2>
            </div>
            <p class="text-gray-400 text-xs md:text-sm w-full md:max-w-xs text-left md:text-right leading-relaxed">
                Update Aktivitas, Pencapaian, dan Kabar Terbaru seputar Vokasi dan Ketenagakerjaan.
            </p>
        </div>

        {{-- MOBILE VIEW: CAROUSEL (Visible < md) --}}
        <div class="md:hidden relative w-full touch-pan-y">
            
            {{-- Carousel Track --}}
            <div class="overflow-hidden rounded-[2rem] shadow-xl">
                <div class="flex transition-transform duration-300 ease-out"
                     :style="`transform: translateX(-${currentIndex * 100}%)`"
                     @touchstart="touchStart"
                     @touchend="touchEnd">
                    
                    @forelse($popularNews as $news)
                        <div class="w-full flex-shrink-0 px-1 box-border">
                            <article class="relative bg-[#F9F9F9] rounded-[2rem] overflow-hidden group border border-gray-100 h-full flex flex-col">
                                <a href="{{ route('news.show', $news['slug']) }}" class="flex flex-col h-full">
                                    {{-- Image --}}
                                    <div class="h-56 overflow-hidden relative">
                                        <img src="{{ $news['img'] }}" alt="{{ $news['title'] }}" class="w-full h-full object-cover">
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-60"></div>
                                        
                                        {{-- Badge on Image (Mobile) --}}
                                        <span class="absolute top-4 left-4 px-3 py-1 rounded-full bg-white/90 backdrop-blur text-p500 text-[9px] font-bold uppercase tracking-widest shadow-sm">
                                            {{ $news['cat'] }}
                                        </span>
                                    </div>

                                    {{-- Content --}}
                                    <div class="p-6 flex flex-col flex-grow bg-white">
                                        <div class="mb-3 text-xs text-gray-400 font-medium">
                                            {{ \Carbon\Carbon::parse($news['date'])->format('d M Y') }}
                                        </div>
                                        
                                        <h3 class="font-druk text-lg text-p500 leading-tight mb-3 line-clamp-2 uppercase">
                                            {{ $news['title'] }}
                                        </h3>
                                        
                                        <p class="text-gray-500 text-xs leading-relaxed line-clamp-3 mb-4 flex-grow">
                                            {{ $news['desc'] }}
                                        </p>

                                        <div class="flex items-center gap-2 mt-auto pt-4 border-t border-gray-100">
                                            <span class="text-[10px] font-bold uppercase tracking-widest text-p500">Baca Selengkapnya</span>
                                            <svg class="w-3 h-3 text-p500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                        </div>
                                    </div>
                                </a>
                            </article>
                        </div>
                    @empty
                        <div class="w-full text-center py-10 text-gray-400 font-druk uppercase tracking-widest">Belum ada berita</div>
                    @endforelse
                </div>
            </div>

            {{-- Carousel Indicators --}}
            @if(count($popularNews) > 1)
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

        {{-- DESKTOP VIEW: GRID (Visible >= md) --}}
        <div class="hidden md:grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($popularNews as $news)
                <article class="group relative bg-[#F9F9F9] rounded-[40px] overflow-hidden transition-all duration-500 hover:shadow-2xl hover:-translate-y-2 border border-gray-100/50 h-full flex flex-col">
                    <a href="{{ route('news.show', $news['slug']) }}" class="flex flex-col h-full">
                        {{-- Image Area --}}
                        <div class="relative h-72 overflow-hidden">
                            <img src="{{ $news['img'] }}" 
                                 alt="{{ $news['title'] }}" 
                                 class="w-full h-full object-cover transform group-hover:scale-110 transition-all duration-700">
                            
                            {{-- Overlay --}}
                            <div class="absolute inset-0 bg-gradient-to-t from-p500/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        </div>

                        {{-- Content Area --}}
                        <div class="p-10 flex flex-col flex-grow bg-white group-hover:bg-[#fafafa] transition-colors">
                            <div class="flex justify-between items-center mb-6">
                                <span class="px-4 py-1 rounded-full bg-p50 text-p500 text-[10px] font-bold uppercase tracking-widest border border-p100/50">
                                    {{ $news['cat'] }}
                                </span>
                                <span class="text-gray-400 font-druk text-[10px] tracking-wider">
                                    {{ \Carbon\Carbon::parse($news['date'])->format('d.m.y') }}
                                </span>
                            </div>

                            <h3 class="font-druk text-2xl text-p500 leading-[1.1] mb-4 group-hover:text-p300 transition-colors line-clamp-2 uppercase">
                                {{ $news['title'] }}
                            </h3>
                            
                            <p class="text-gray-500 text-sm leading-relaxed line-clamp-3 mb-8 flex-grow">
                                {{ $news['desc'] }}
                            </p>

                            <div class="flex items-center gap-3 mt-auto pt-6 border-t border-gray-100 group-hover:border-p200/30 transition-colors">
                                <div class="w-10 h-10 rounded-full bg-white border border-gray-100 flex items-center justify-center text-p500 group-hover:bg-p500 group-hover:text-white transition-all duration-300 shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                </div>
                                <span class="text-xs font-bold uppercase tracking-widest text-p500 group-hover:text-p300 transition-colors">Baca Artikel</span>
                            </div>
                        </div>
                    </a>
                </article>
            @empty
                <div class="col-span-full text-center py-20">
                    <p class="text-gray-400 font-druk uppercase tracking-widest text-xl">Belum ada berita yang dipublikasi.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- Alpine.js Logic for Slider --}}
<script>
    function newsSlider(totalSlides) {
        return {
            currentIndex: 0,
            totalSlides: totalSlides,
            touchStartX: 0,
            touchEndX: 0,
            
            init() {
                // Optional: Auto-play for mobile only
                if (window.innerWidth < 768 && this.totalSlides > 1) {
                    setInterval(() => {
                        this.nextSlide();
                    }, 5000);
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
                this.handleSwipe();
            },

            handleSwipe() {
                if (this.touchEndX < this.touchStartX - 50) {
                    this.nextSlide(); // Swipe Left -> Next
                }
                if (this.touchEndX > this.touchStartX + 50) {
                    this.prevSlide(); // Swipe Right -> Prev
                }
            }
        }
    }
</script>