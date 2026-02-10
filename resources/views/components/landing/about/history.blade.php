{{-- resources\views\components\landing\history.blade.php --}}

<section class="w-full bg-white py-16 md:py-24 overflow-hidden">
    
    <div class="w-full px-4 md:px-10 lg:px-[60px]">
        
        <div class="max-w-[1440px] mx-auto">

            {{-- HEADER (CENTERED) --}}
            <div class="flex flex-col items-center text-center mb-10 md:mb-24">
                <span class="inline-block px-5 py-2 rounded-full bg-s300 text-white text-[10px] md:text-xs font-bold uppercase tracking-widest mb-6 shadow-md shadow-s300/30">
                    SEJARAH DEPALINDO
                </span>
                
                <h2 class="text-3xl md:text-5xl lg:text-6xl font-regular text-gray-900 leading-tight tracking-tight">
                    Kronologi Sejarah <span class="font-medium text-p500 uppercase">DEPALINDO</span>
                </h2>
            </div>

            @php
                $histories = [
                    [
                        'year' => '1975',
                        'title' => 'Pendirian Organisasi',
                        'desc' => 'DEPALINDO resmi didirikan pada 28 November 1975 sebagai wadah resmi bagi para eksportir dan pemilik kargo di Indonesia.'
                    ],
                    [
                        'year' => '1976',
                        'title' => 'Pengakuan Pemerintah',
                        'desc' => 'Mendapat pengakuan resmi melalui Surat Departemen Perdagangan (Agustus 1976) dan Surat Daglu (Januari 1976).'
                    ],
                    [
                        'year' => '1976',
                        'title' => 'Pendirian FASC',
                        'desc' => 'Menjadi salah satu pendiri Federation of ASEAN Shippers’ Council (FASC) yang dideklarasikan di Filipina, disaksikan Presiden Ferdinand Marcos.'
                    ],
                    [
                        'year' => '2015',
                        'title' => 'Aliansi Asia (ASA)',
                        'desc' => 'Mendirikan Asian Shippers’ Alliance (ASA) di Surabaya bersama dewan shipper dari Korea, Thailand, Hong Kong, Macau, dan Bangladesh.'
                    ],
                ];
            @endphp

            <div x-data="historySlider({{ json_encode($histories) }})" x-init="init()">

                {{-- ========================================================= --}}
                {{-- 1. MOBILE VIEW: CAROUSEL (Hidden di Desktop) --}}
                {{-- ========================================================= --}}
                <div class="md:hidden relative group">
                    
                    {{-- Slider Container --}}
                    <div class="overflow-hidden -mx-4 px-4 pb-8">
                        <div class="flex transition-transform duration-500 ease-out will-change-transform"
                             :style="`transform: translateX(-${currentIndex * 100}%)`"
                             @touchstart="touchStart"
                             @touchend="touchEnd">
                            
                            <template x-for="(item, index) in items" :key="index">
                                <div class="w-full flex-shrink-0 px-2">
                                    <div class="bg-gray-50 border border-gray-100 rounded-[2rem] p-8 h-full flex flex-col justify-center items-start shadow-sm">
                                        {{-- Year & Line --}}
                                        <div class="flex items-center gap-4 mb-4">
                                            <div class="w-1.5 h-12 bg-p500 rounded-full"></div>
                                            <h3 class="text-5xl font-bold text-p500 tracking-tight leading-none" x-text="item.year"></h3>
                                        </div>

                                        {{-- Subtitle --}}
                                        <h4 class="text-lg font-bold text-gray-800 mb-3" x-text="item.title"></h4>

                                        {{-- Description --}}
                                        <p class="text-gray-500 text-sm leading-relaxed text-left" x-text="item.desc"></p>
                                    </div>
                                </div>
                            </template>

                        </div>
                    </div>

                    {{-- Dots Indicator --}}
                    <div class="flex justify-center gap-2 mb-4">
                        <template x-for="(item, index) in items" :key="index">
                            <button @click="goTo(index)" 
                                    class="h-1.5 rounded-full transition-all duration-300"
                                    :class="currentIndex === index ? 'w-6 bg-p400' : 'w-1.5 bg-gray-300'">
                            </button>
                        </template>
                    </div>
                </div>

                {{-- ========================================================= --}}
                {{-- 2. DESKTOP VIEW: GRID (Hidden di Mobile) --}}
                {{-- ========================================================= --}}
                <div class="hidden md:grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-12">
                    @foreach($histories as $item)
                        <div class="flex flex-col items-start group">
                            
                            {{-- YEAR & LINE --}}
                            <div class="flex items-center gap-4 mb-6">
                                <div class="w-1.5 h-12 md:h-14 bg-p500 rounded-full group-hover:h-16 group-hover:bg-s300 transition-all duration-300"></div>
                                
                                <h3 class="text-5xl md:text-6xl font-bold text-p500 tracking-tight leading-none group-hover:text-p300 transition-transform origin-left">
                                    {{ $item['year'] }}
                                </h3>
                            </div>

                            {{-- SUBTITLE (Bold Title) --}}
                            <h4 class="text-lg font-bold text-gray-800 mb-2 pl-4 -ml-4 group-hover:pl-6 transition-all duration-300">
                                {{ $item['title'] }}
                            </h4>

                            {{-- DESCRIPTION --}}
                            <p class="text-gray-500 text-sm md:text-base leading-relaxed text-justify pr-4 border-l border-transparent group-hover:border-gray-200 pl-4 -ml-4 transition-all duration-300">
                                {{ $item['desc'] }}
                            </p>

                        </div>
                    @endforeach
                </div>

            </div>

        </div>
    </div>
</section>

@push('scripts')
<script>
    function historySlider(data) {
        return {
            items: data,
            currentIndex: 0,
            touchStartX: 0,
            autoplayInterval: null,

            init() {
                this.startAutoplay();
            },

            goTo(index) {
                this.stopAutoplay();
                this.currentIndex = index;
                this.startAutoplay();
            },

            next() {
                this.stopAutoplay();
                this.currentIndex = (this.currentIndex + 1) % this.items.length;
                this.startAutoplay();
            },

            prev() {
                this.stopAutoplay();
                this.currentIndex = (this.currentIndex - 1 + this.items.length) % this.items.length;
                this.startAutoplay();
            },

            startAutoplay() {
                if(this.autoplayInterval) clearInterval(this.autoplayInterval);
                this.autoplayInterval = setInterval(() => {
                    this.currentIndex = (this.currentIndex + 1) % this.items.length;
                }, 5000); 
            },

            stopAutoplay() {
                if(this.autoplayInterval) clearInterval(this.autoplayInterval);
            },

            touchStart(e) {
                this.stopAutoplay();
                this.touchStartX = e.changedTouches[0].screenX;
            },

            touchEnd(e) {
                const touchEndX = e.changedTouches[0].screenX;
                if (this.touchStartX - touchEndX > 50) this.next(); 
                if (touchEndX - this.touchStartX > 50) this.prev(); 
                this.startAutoplay();
            }
        }
    }
</script>
@endpush