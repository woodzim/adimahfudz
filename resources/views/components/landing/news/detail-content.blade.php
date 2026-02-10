{{-- detail-content.blade.php --}}
@props(['news', 'related'])

<section class="w-full bg-white min-h-screen py-12 md:py-20 px-4 md:px-10 lg:px-16 relative">
    
    <div class="max-w-7xl mx-auto">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
            
            {{-- KOLOM KIRI (KONTEN UTAMA) --}}
            <div class="lg:col-span-8 order-2 lg:order-1">

                {{-- ISI ARTIKEL --}}
                <div class="prose prose-lg prose-slate max-w-none text-gray-700 leading-loose text-justify mb-12">
                    {{-- Drop Cap Style untuk paragraf pertama --}}
                    <style>
                        .prose p:first-of-type::first-letter {
                            float: left;
                            font-size: 3.5rem;
                            line-height: 3rem;
                            font-weight: 800;
                            padding-right: 0.5rem;
                            padding-top: 0.25rem;
                            color: #A65E2E; /* Warna Emas/Brown */
                        }
                    </style>
                    {!! $news['content'] !!}
                </div>

                {{-- CAROUSEL SLIDER (Modern) --}}
                @if(isset($news['gallery']) && count($news['gallery']) > 0)
                    <div class="my-10 rounded-2xl overflow-hidden shadow-2xl ring-1 ring-gray-900/5 bg-black" x-data="galleryCarousel()">
                        <div class="relative w-full aspect-video group">
                            {{-- Slides --}}
                            <template x-for="(slide, index) in slides" :key="index">
                                <div x-show="activeSlide === index" 
                                     x-transition:enter="transition ease-out duration-700"
                                     x-transition:enter-start="opacity-0 scale-105"
                                     x-transition:enter-end="opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-500"
                                     x-transition:leave-start="opacity-100 scale-100"
                                     x-transition:leave-end="opacity-0 scale-95"
                                     class="absolute inset-0">
                                    <img :src="slide" 
                                         class="w-full h-full object-cover"
                                         :alt="'Gallery image ' + (index + 1)">
                                    {{-- Gradient Overlay for Controls --}}
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-60"></div>
                                </div>
                            </template>
                            
                            {{-- Controls --}}
                            @if(count($news['gallery']) > 1)
                                <div class="absolute inset-0 flex items-center justify-between px-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <button @click="prevSlide" class="w-12 h-12 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white flex items-center justify-center hover:bg-white hover:text-p300 transition-all duration-300 transform hover:scale-110">
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                                    </button>
                                    <button @click="nextSlide" class="w-12 h-12 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white flex items-center justify-center hover:bg-white hover:text-p300 transition-all duration-300 transform hover:scale-110">
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                    </button>
                                </div>
                                
                                {{-- Indicators --}}
                                <div class="absolute bottom-6 left-0 right-0 flex justify-center gap-2">
                                    <template x-for="(slide, index) in slides" :key="'dot-' + index">
                                        <button @click="goToSlide(index)" 
                                                class="h-1.5 rounded-full transition-all duration-300"
                                                :class="activeSlide === index ? 'bg-p300 w-8' : 'bg-white/50 w-2 hover:bg-white'">
                                        </button>
                                    </template>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                {{-- PRANALA (Sumber Berita - Clean Style) --}}
                @if(isset($news['sources']) && count($news['sources']) > 0)
                    <div class="mt-12 p-6 bg-gray-50 rounded-2xl border border-gray-100">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="p-2 bg-p300/10 rounded-lg">
                                <svg class="w-5 h-5 text-p300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900">Referensi & Pranala Luar</h3>
                        </div>
                        
                        <ul class="space-y-3">
                            @foreach($news['sources'] as $source)
                                @if(!empty($source['link']))
                                    <li class="flex items-start gap-3 group">
                                        <div class="w-1.5 h-1.5 bg-gray-300 rounded-full mt-2.5 group-hover:bg-p300 transition-colors"></div>
                                        <a href="{{ $source['link'] }}" target="_blank" rel="noopener noreferrer" 
                                           class="text-sm text-gray-600 hover:text-p300 hover:underline transition-colors break-words flex-1">
                                            {{ $source['title'] ?: Str::limit($source['link'], 60) }}
                                            <span class="inline-block ml-1 opacity-0 group-hover:opacity-100 transition-opacity">↗</span>
                                        </a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Navigasi Kembali --}}
                <div class="mt-12 pt-8 border-t border-gray-100">
                    <a href="{{ route('news.index') }}" class="inline-flex items-center gap-2 text-gray-500 hover:text-p300 font-bold transition-colors group">
                        <svg class="w-5 h-5 transform group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Kembali ke Berita
                    </a>
                </div>

            </div>

            {{-- KOLOM KANAN (SIDEBAR) --}}
            <div class="lg:col-span-4 order-1 lg:order-2 space-y-10 lg:sticky lg:top-24">
                
                {{-- PROFIL PENULIS (Card Style) --}}
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
                    <div class="relative">
                        <img src="{{ $news['author_img'] }}" class="w-16 h-16 rounded-full object-cover border-2 border-white shadow-md">
                        <div class="absolute bottom-0 right-0 w-4 h-4 bg-green-500 border-2 border-white rounded-full"></div>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-bold uppercase tracking-wider mb-1">Ditulis Oleh</p>
                        <h4 class="font-bold text-gray-900 text-lg leading-none">{{ $news['author'] }}</h4>
                        <p class="text-xs text-gray-500 mt-1">{{ $news['date'] }}</p>
                    </div>
                </div>

                {{-- BAGIKAN POST --}}
                <div>
                    <h3 class="text-sm font-bold text-gray-900 mb-4 uppercase tracking-wider border-l-4 border-p300 pl-3">Bagikan</h3>
                    <div class="flex gap-3" x-data="shareButtons()">
                        <button @click="copyLink" class="flex-1 py-3 bg-gray-50 hover:bg-gray-100 rounded-xl flex items-center justify-center gap-2 text-gray-600 transition-colors group" title="Salin Link">
                            <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        </button>
                        <a href="https://wa.me/?text={{ urlencode($news['title'] . ' ' . url()->current()) }}" target="_blank" class="flex-1 py-3 bg-[#25D366]/10 hover:bg-[#25D366] text-[#25D366] hover:text-white rounded-xl flex items-center justify-center gap-2 transition-all group">
                            <svg class="w-5 h-5 fill-current group-hover:scale-110 transition-transform" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="flex-1 py-3 bg-[#1877F2]/10 hover:bg-[#1877F2] text-[#1877F2] hover:text-white rounded-xl flex items-center justify-center gap-2 transition-all group">
                            <svg class="w-5 h-5 fill-current group-hover:scale-110 transition-transform" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                    </div>
                </div>

                {{-- TAGS (Modern Pills) --}}
                @if(isset($news['tags']) && count($news['tags']) > 0)
                    <div>
                        <h3 class="text-sm font-bold text-gray-900 mb-4 uppercase tracking-wider border-l-4 border-p300 pl-3">Topik Terkait</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach($news['tags'] as $tag)
                                <a href="{{ route('news.index') }}?search={{ urlencode($tag) }}"
                                   class="bg-white border border-gray-200 text-gray-600 text-xs font-semibold px-4 py-2 rounded-full hover:bg-p300 hover:text-white hover:border-p300 transition-all shadow-sm hover:shadow-md">
                                    #{{ $tag }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- BERITA TERKAIT (Modern List) --}}
                @if(count($related) > 0)
                    <div>
                        <h3 class="text-sm font-bold text-gray-900 mb-4 uppercase tracking-wider border-l-4 border-p300 pl-3">Berita Lainnya</h3>
                        <div class="flex flex-col gap-4">
                            @foreach($related as $item)
                                <a href="{{ route('news.show', $item['slug'] ?? $item['id']) }}" class="group flex gap-4 items-start">
                                    <div class="w-20 h-20 rounded-lg overflow-hidden flex-shrink-0 relative">
                                        <img src="{{ $item['img'] }}" alt="{{ $item['title'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <span class="text-[10px] font-bold text-p300 uppercase mb-1 block">{{ $item['cat'] }}</span>
                                        <h4 class="text-sm font-bold text-gray-900 leading-snug group-hover:text-p300 transition-colors line-clamp-2">
                                            {{ $item['title'] }}
                                        </h4>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>

        </div>
    </div>
</section>

{{-- Alpine.js Components --}}
<script>
    function galleryCarousel() {
        return {
            activeSlide: 0,
            slides: @json($news['gallery'] ?? []),
            nextSlide() { this.activeSlide = this.activeSlide === this.slides.length - 1 ? 0 : this.activeSlide + 1; },
            prevSlide() { this.activeSlide = this.activeSlide === 0 ? this.slides.length - 1 : this.activeSlide - 1; },
            goToSlide(index) { this.activeSlide = index; }
        }
    }

    function shareButtons() {
        return {
            async copyLink() {
                try {
                    await navigator.clipboard.writeText(window.location.href);
                    alert('Link berhasil disalin!');
                } catch (err) {
                    console.error('Failed to copy:', err);
                }
            }
        }
    }
</script>