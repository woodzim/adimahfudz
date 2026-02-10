{{-- detail-hero.blade.php --}}
@props(['news'])

<div class="relative w-full h-[75vh] md:h-[85vh] lg:h-[90vh] bg-gray-900 overflow-hidden group" 
     x-data="{ showCaption: false, loaded: false }" 
     x-init="setTimeout(() => loaded = true, 100)">

    {{-- 1. Background Image with Parallax Effect & Zoom --}}
    <div class="absolute inset-0 w-full h-full overflow-hidden">
        <img 
            src="{{ $news['img'] }}" 
            alt="{{ $news['title'] }}"
            class="absolute inset-0 w-full h-full object-cover object-center transition-transform duration-[2000ms] ease-out scale-105 group-hover:scale-110"
            :class="loaded ? 'opacity-100' : 'opacity-0'"
        >
        {{-- Overlay Gradient --}}
        <div class="absolute inset-0 bg-gradient-to-b from-black/30 via-black/20 to-black/90 z-10"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent z-10"></div>
    </div>

    {{-- 2. Main Content (Bottom Aligned) --}}
    <div class="absolute bottom-0 left-0 w-full z-20 pb-16 md:pb-24 px-6 md:px-12 lg:px-20 max-w-7xl mx-auto">
        <div class="flex flex-col items-start gap-4 md:gap-6">
            
            {{-- Category Badge & Date --}}
            <div class="flex items-center gap-3 overflow-hidden" 
                 x-show="loaded"
                 x-transition:enter="transition ease-out duration-700 delay-300"
                 x-transition:enter-start="opacity-0 translate-y-8"
                 x-transition:enter-end="opacity-100 translate-y-0">
                
                <span class="px-3 py-1 bg-p500 text-white text-[10px] md:text-xs font-bold uppercase tracking-widest rounded-sm shadow-lg shadow-p500/30">
                    {{ $news['cat'] }}
                </span>
                
                @if(isset($news['date']))
                    <span class="flex items-center gap-2 text-gray-300 text-xs md:text-sm font-medium border-l border-white/30 pl-3">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        {{ $news['date'] }}
                    </span>
                @endif
            </div>

            {{-- Title --}}
            <h1 class="text-3xl md:text-5xl lg:text-6xl font-bold text-white leading-tight md:leading-[1.1] tracking-tight drop-shadow-2xl max-w-5xl"
                x-show="loaded"
                x-transition:enter="transition ease-out duration-700 delay-500"
                x-transition:enter-start="opacity-0 translate-y-8"
                x-transition:enter-end="opacity-100 translate-y-0">
                {{ $news['title'] }}
            </h1>

            {{-- Author (Optional) --}}
            @if(isset($news['author']))
                <div class="mt-2 flex items-center gap-3"
                     x-show="loaded"
                     x-transition:enter="transition ease-out duration-700 delay-700"
                     x-transition:enter-start="opacity-0 translate-y-8"
                     x-transition:enter-end="opacity-100 translate-y-0">
                    <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-white border border-white/30">
                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <span class="text-white/90 text-sm md:text-base font-medium">Oleh <span class="text-white font-bold">{{ $news['author'] }}</span></span>
                </div>
            @endif

        </div>
    </div>

    {{-- 3. Caption Toggle Button (Floating) --}}
    @if(isset($news['caption']) && !empty($news['caption']))
        <div class="absolute bottom-6 right-6 md:bottom-10 md:right-12 z-30">
            <button @click="showCaption = !showCaption"
                    class="group relative flex items-center gap-3 pl-4 pr-2 py-2 bg-black/40 hover:bg-black/60 backdrop-blur-md border border-white/20 rounded-full text-white transition-all duration-300 overflow-hidden hover:pr-4">
                
                <span class="text-xs font-bold uppercase tracking-wider opacity-0 w-0 group-hover:w-auto group-hover:opacity-100 transition-all duration-300 whitespace-nowrap overflow-hidden">
                    Info Foto
                </span>
                
                <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center group-hover:bg-p500 transition-colors">
                    <svg x-show="!showCaption" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <svg x-show="showCaption" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
            </button>
        </div>

        {{-- 4. Caption Overlay --}}
        <div x-show="showCaption" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-10 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-10 scale-95"
             @click.outside="showCaption = false"
             class="absolute bottom-20 right-6 md:bottom-24 md:right-12 z-30 max-w-xs md:max-w-sm bg-white/10 backdrop-blur-xl border border-white/20 p-5 rounded-2xl shadow-2xl text-white">
            
            <div class="flex items-start gap-3">
                <div class="w-1 h-full min-h-[40px] bg-p500 rounded-full"></div>
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-widest text-white/50 mb-1">Caption</h4>
                    <p class="text-sm leading-relaxed text-gray-100">{{ $news['caption'] }}</p>
                </div>
            </div>
        </div>
    @endif

</div>