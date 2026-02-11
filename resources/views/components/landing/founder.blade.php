{{-- resources/views/components/landing/partners.blade.php --}}

<section class="w-full bg-white overflow-hidden py-16 md:py-24">
    <div class="w-full px-6 lg:px-20">
        <div class="max-w-7xl mx-auto">
            
            @php
                $partners = [
                    ['file' => 'bnsp',    'url' => 'https://bnsp.go.id'],
                    ['file' => 'kadin',   'url' => 'https://kadin.id'],
                    ['file' => 'tknv',    'url' => '#'], // Ganti dengan URL TKNV jika ada
                    ['file' => 'tripnas', 'url' => '#'], // Ganti dengan URL Tripnas jika ada
                    ['file' => 'hipmi',   'url' => 'https://www.hipmi.org'],
                ];
            @endphp

            {{-- Header --}}
            <div class="text-center mb-12 md:mb-16">
                <span class="inline-block px-4 py-1.5 rounded-full bg-gray-50 text-gray-500 text-[10px] md:text-xs font-bold uppercase tracking-widest mb-4 border border-gray-100">
                    Kemitraan Strategis
                </span>
            </div>
            
            {{-- Marquee Slider (Tanpa Border/Box) --}}
            <div class="relative w-full overflow-hidden group">
                
                {{-- Fade Gradient (Agar logo terlihat muncul/hilang perlahan di sisi layar) --}}
                <div class="absolute inset-y-0 left-0 w-20 md:w-40 bg-gradient-to-r from-white via-white/90 to-transparent z-20 pointer-events-none"></div>
                <div class="absolute inset-y-0 right-0 w-20 md:w-40 bg-gradient-to-l from-white via-white/90 to-transparent z-20 pointer-events-none"></div>
                
                {{-- Scrolling Track --}}
                <div class="flex w-max gap-12 md:gap-24 animate-infinite-scroll group-hover:[animation-play-state:paused] py-4">
                    
                    {{-- Loop 6x untuk efek infinite seamless (karena item sedikit, perlu duplikasi lebih banyak agar tidak putus) --}}
                    @foreach(range(1, 6) as $i)
                        @foreach($partners as $partner)
                            
                            <a href="{{ $partner['url'] }}" 
                               target="_blank" 
                               rel="noopener noreferrer"
                               class="relative flex items-center justify-center min-w-[100px] md:min-w-[140px] group/logo transition-transform duration-300 hover:scale-110"
                               title="Kunjungi website {{ strtoupper($partner['file']) }}"
                            >
                                <img src="{{ asset('images/partners/' . $partner['file'] . '.png') }}" 
                                     alt="{{ $partner['file'] }}" 
                                     class="h-12 md:h-20 w-auto object-contain filter grayscale opacity-50 group-hover/logo:grayscale-0 group-hover/logo:opacity-100 transition-all duration-500 ease-out"
                                     loading="lazy"
                                >
                            </a>

                        @endforeach
                    @endforeach

                </div>
            </div>

        </div>
    </div>
</section>

{{-- CSS Animasi (Jika belum ada) --}}
@push('styles')
<style>
    @keyframes infinite-scroll {
        from { transform: translateX(0); }
        to { transform: translateX(-16.66%); } /* Disesuaikan karena loop 6x (100/6) */
    }
    .animate-infinite-scroll {
        animation: infinite-scroll 30s linear infinite; /* Kecepatan disesuaikan */
    }
</style>
@endpush