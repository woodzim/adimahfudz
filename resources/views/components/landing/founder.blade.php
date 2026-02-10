{{-- resources/views/components/landing/partners.blade.php --}}

<section class="w-full bg-white overflow-hidden py-16 md:py-24">
    <div class="w-full px-6 lg:px-20">
        <div class="max-w-7xl mx-auto">
            
            @php
                $partners = [
                    ['file' => 'api',       'url' => 'https://indonesiantextile.org'],
                    ['file' => 'gapkindo',  'url' => 'https://gapkindo.org'],
                    ['file' => 'gpei',      'url' => 'https://gpei.id'],
                    ['file' => 'asephi',    'url' => 'https://asephi.com'], 
                    ['file' => 'bulog',     'url' => 'https://www.bulog.co.id'],
                    ['file' => 'aprisindo', 'url' => 'https://aprisindo.or.id'],
                    ['file' => 'aeki',      'url' => 'https://www.aeki-aice.org'],
                ];
            @endphp

            {{-- Header --}}
            <div class="text-center mb-12 md:mb-16">
                <span class="inline-block px-4 py-1.5 rounded-full bg-gray-50 text-gray-500 text-[10px] md:text-xs font-bold uppercase tracking-widest mb-4 border border-gray-100">
                    Kemitraan Strategis
                </span>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-light text-gray-900 tracking-tight">
                    Pendiri & Anggota <strong class="font-bold text-p500">ADI MAHFUDZ WUHADJI</strong>
                </h2>
            </div>
            
            {{-- Marquee Slider (Tanpa Border/Box) --}}
            <div class="relative w-full overflow-hidden group">
                
                {{-- Fade Gradient (Agar logo terlihat muncul/hilang perlahan di sisi layar) --}}
                <div class="absolute inset-y-0 left-0 w-20 md:w-40 bg-gradient-to-r from-white via-white/90 to-transparent z-20 pointer-events-none"></div>
                <div class="absolute inset-y-0 right-0 w-20 md:w-40 bg-gradient-to-l from-white via-white/90 to-transparent z-20 pointer-events-none"></div>
                
                {{-- Scrolling Track --}}
                <div class="flex w-max gap-12 md:gap-24 animate-infinite-scroll group-hover:[animation-play-state:paused] py-4">
                    
                    {{-- Loop 3x untuk efek infinite seamless --}}
                    @foreach(range(1, 3) as $i)
                        @foreach($partners as $partner)
                            
                            <a href="{{ $partner['url'] }}" 
                               target="_blank" 
                               rel="noopener noreferrer"
                               class="relative flex items-center justify-center min-w-[100px] md:min-w-[140px] group/logo transition-transform duration-300 hover:scale-110"
                               title="Kunjungi website {{ strtoupper($partner['file']) }}"
                            >
                                <img src="{{ asset('images/partners/' . $partner['file'] . '.png') }}" 
                                     alt="{{ $partner['file'] }}" 
                                     class="h-10 md:h-16 w-auto object-contain filter grayscale opacity-50 group-hover/logo:grayscale-0 group-hover/logo:opacity-100 transition-all duration-500 ease-out"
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
        to { transform: translateX(-33.33%); }
    }
    .animate-infinite-scroll {
        animation: infinite-scroll 40s linear infinite;
    }
</style>
@endpush