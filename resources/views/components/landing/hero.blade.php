<div class="min-h-screen bg-white font-sans overflow-x-hidden flex flex-col relative">
    
    {{-- Background Typography Decor --}}
    <div class="absolute top-10 left-10 opacity-[0.03] pointer-events-none hidden md:block">
        <span class="font-druk text-9xl">ADI MAHFUDZ WUHADJI</span>
    </div>

    {{-- Stats Floating --}}
    {{-- Mobile: top-28 (agar tidak tertutup navbar), Desktop: top-24 --}}
    <div class="absolute top-28 md:top-24 left-6 md:left-28 z-40 flex gap-6 md:gap-16">
        <div class="flex flex-col">
            <span class="font-druk text-xl md:text-3xl text-p300">+28 Tahun</span>
            <span class="text-[9px] md:text-[10px] uppercase tracking-widest text-gray-400">Dedikasi Profesional</span>
        </div>
        <div class="flex flex-col">
            <span class="font-druk text-xl md:text-3xl text-p300">+1000</span>
            <span class="text-[9px] md:text-[10px] uppercase tracking-widest text-gray-400">LSP Diawasi</span>
        </div>
    </div>

    {{-- MAIN CONTENT WRAPPER --}}
    {{-- Mobile: pt-44 (memberi ruang untuk stats), Desktop: pt-20 --}}
    <div class="relative flex-grow flex flex-col justify-center items-center px-6 pt-44 md:pt-20 pb-10 md:pb-0">
        
        <div class="w-full max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between">
            
            {{-- Text Side --}}
            <div class="w-full md:w-1/2 z-30 text-left relative">
                <div class="inline-block mb-4 md:mb-8 border-l-2 border-p300 pl-4">
                    <span class="text-xs md:text-sm font-bold tracking-[0.2em] uppercase text-gray-400 block">Arsitek Vokasi & Sertifikasi Nasional</span>
                </div>
                
                {{-- Mobile: Leading diperbaiki agar tidak terlalu renggang --}}
                <h1 class="font-druk text-[17vw] md:text-[10rem] leading-[0.9] md:leading-none text-p500 mb-6 transition-all duration-700">
                    Adi Mahfudz
                </h1>
                
                <div class="flex items-center gap-4 group">
                    <div class="h-[1px] w-8 md:w-12 bg-p300 transition-all group-hover:w-20"></div>
                    <p class="text-sm md:text-xl font-medium text-gray-600 max-w-[80%] md:max-w-full">
                        Bridging the Gap Between <span class="text-p500 font-bold">Industry Needs</span> and <span class="text-p500 font-bold">Human Capital Competence</span>
                    </p>
                </div>
            </div>

            {{-- Image Side --}}
            <div class="w-full md:w-1/2 mt-8 md:mt-3 flex justify-center md:justify-end relative z-10">
                {{-- Decorative Circle --}}
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[80%] h-[80%] bg-p50 rounded-full blur-3xl opacity-50 -z-10"></div>
                
                <img src="{{ asset('images/pakadihero.png') }}" 
                     alt="Adi Mahfudz Profile" 
                     class="w-[85%] sm:w-[70%] md:w-full max-w-xl object-contain transition-all duration-500">
            </div>
        </div>

        {{-- SCROLL DOWN (Hidden on Mobile agar tidak menutupi konten/foto) --}}
        <div class="absolute bottom-10 left-6 md:left-20 hidden md:flex flex-col items-center gap-4">
            <span class="text-[10px] uppercase tracking-[0.3em] [writing-mode:vertical-lr] text-gray-400">Scroll down</span>
            <div class="w-[1px] h-12 bg-gray-200 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-full bg-p300 animate-bounce"></div>
            </div>
        </div>

        {{-- YEAR STAMP --}}
        {{-- Mobile: Relative position (ikut scroll), Desktop: Absolute bottom --}}
        <div class="hidden md:block absolute bottom-10 right-6 md:right-20">
            <span class="font-druk text-lg text-gray-200">2026</span>
        </div>
    </div>

    {{-- FLOATING NAVIGATION (Tetap sama, hidden di mobile) --}}
    <nav id="floating-nav" class="fixed top-1/2 right-6 -translate-y-1/2 z-[100] hidden lg:flex flex-col gap-4">
        @php
            $navItems = [
                'home'      => 'Beranda',
                'about'     => 'Tentang',
                'structure' => 'Struktur',
                'news'      => 'Berita',
                'gallery'   => 'Galeri',
                'faq'       => 'FAQ',
                'founder'   => 'Founder',
            ];
        @endphp

        @foreach($navItems as $id => $label)
            <a href="#{{ $id }}" 
               class="nav-dot group relative flex items-center justify-end w-6 h-6"
               aria-label="{{ $label }}"
               data-target="{{ $id }}">
                <span class="absolute right-8 px-2 py-1 bg-gray-900 text-white text-[10px] font-bold rounded opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none whitespace-nowrap">
                    {{ $label }}
                </span>
                <div class="w-2.5 h-2.5 rounded-full transition-all duration-300 bg-gray-300 group-hover:bg-p300 border border-transparent"></div>
            </a>
        @endforeach
    </nav>

    {{-- SCRIPT SCROLL SPY (Tetap sama) --}}
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sections = document.querySelectorAll('section[id]');
            const navDots = document.querySelectorAll('.nav-dot');

            function activeLink(scrollY) {
                let sectionId = '';
                sections.forEach(section => {
                    const sectionTop = section.offsetTop;
                    if (scrollY >= (sectionTop - 300)) {
                        sectionId = section.getAttribute('id');
                    }
                });

                navDots.forEach(dot => {
                    const dotInner = dot.querySelector('div');
                    dotInner.classList.remove('bg-p300', 'scale-125', 'ring-4', 'ring-p50');
                    dotInner.classList.add('bg-gray-300');

                    if (dot.getAttribute('data-target') === sectionId) {
                        dotInner.classList.remove('bg-gray-300');
                        dotInner.classList.add('bg-p300', 'scale-125', 'ring-4', 'ring-p50');
                    }
                });
            }

            window.addEventListener('scroll', () => activeLink(window.scrollY));
            activeLink(window.scrollY);
        });
    </script>
    @endpush
</div>