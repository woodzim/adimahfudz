{{-- resources\views\components\landing\about.blade.php --}}

<section 
    class="w-full relative bg-white overflow-hidden pt-16 md:pt-24 lg:pt-32 pb-0"
    x-data="{ show: false }"
    x-init="setTimeout(() => show = true, 300)"
>
    <div class="w-full px-4 sm:px-6 md:px-10 lg:px-[60px] relative z-20">
        
        <div class="max-w-[1440px] mx-auto grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-20 items-start">
            
            {{-- KOLOM KIRI: Judul & Badge --}}
            <div 
                class="flex flex-col items-center lg:items-start text-center lg:text-left pt-2 lg:pt-10"
                x-show="show"
                x-transition:enter="transition ease-out duration-1000"
                x-transition:enter-start="opacity-0 -translate-x-10"
                x-transition:enter-end="opacity-100 translate-x-0"
                style="display: none;"
            >
                <span class="inline-block px-3 py-1.5 md:px-5 md:py-2 rounded-full bg-s300 text-white text-[9px] md:text-xs font-bold uppercase tracking-widest mb-3 md:mb-6 shadow-md shadow-s300/30">
                    KENALI ADI MAHFUDZ WUHADJI LEBIH LANJUT
                </span>
                
                <h2 class="flex flex-col text-p500 leading-none">
                    <span class="text-3xl sm:text-4xl md:text-5xl lg:text-[4rem] font-regular tracking-wide mb-1 md:mb-2">Tentang</span>
                    {{-- Typography yang aman untuk mobile --}}
                    <span class="text-4xl sm:text-5xl md:text-6xl lg:text-[5.5rem] font-medium tracking-tighter uppercase drop-shadow-sm leading-tight">
                        ADI MAHFUDZ WUHADJI
                    </span>
                </h2>
            </div>

            {{-- KOLOM KANAN: Kartu Konten --}}
            <div 
                class="relative z-30 mt-4 lg:mt-0"
                x-show="show"
                x-transition:enter="transition ease-out duration-1000 delay-300"
                x-transition:enter-start="opacity-0 translate-x-10"
                x-transition:enter-end="opacity-100 translate-x-0"
                style="display: none;"
            >
                <div class="bg-white rounded-2xl md:rounded-[2rem] p-6 sm:p-8 md:p-10 shadow-xl md:shadow-2xl border border-gray-50 relative overflow-hidden">
                    {{-- Aksen Sudut Kanan Atas --}}
                    <div class="absolute top-0 right-0 w-12 h-12 md:w-20 md:h-20 bg-gradient-to-bl from-s50 to-transparent rounded-tr-2xl md:rounded-tr-[2rem]"></div>

                    <div x-data="{ expanded: false }" class="text-gray-600 text-sm md:text-base leading-relaxed text-justify relative z-10">
                        
                        {{-- Paragraf Utama --}}
                        <p class="mb-2">
                            <span class="font-bold text-p500">Dewan Pemakai Jasa Angkutan Indonesia (DEPALINDO)</span>, atau dikenal internasional sebagai <em class="text-gray-800 not-italic font-medium">Indonesia National Shippers’ Council (INSC)</em>, adalah dewan eksportir/pemilik kargo yang berdiri pada <span class="font-bold text-gray-900">28 November 1975</span>.
                        </p>

                        {{-- Konten Tambahan (Collapse) --}}
                        <div x-show="expanded" 
                             x-collapse 
                             class="space-y-3 md:space-y-4 mt-3 md:mt-4 overflow-hidden text-sm md:text-base">
                            
                            <p>
                                Resmi diakui pemerintah melalui SK Dept. Perdagangan No. <strong>1728/M/DPSP/VIII/76</strong> (4 Agst 1976) dan No. <strong>325/Daglu/I/75</strong> (23 Jan 1976).
                            </p>

                            <p>
                                DEPALINDO adalah pendiri <strong class="text-gray-800">Federation of ASEAN Shippers’ Council (FASC)</strong> pada <strong>3 April 1976</strong> di Filipina, bersama dewan shipper Malaysia, Filipina, Singapura, dan Thailand, disaksikan Presiden Ferdinand Marcos.
                            </p>

                            <p>
                                Juga pendiri <strong class="text-gray-800">Asian Shippers’ Alliance (ASA)</strong> pada <strong>18 Maret 2015</strong> di Surabaya, bersama perwakilan Korea, Macau, Thailand, Bangladesh, dan Hongkong.
                            </p>
                        </div>

                        {{-- Tombol Toggle --}}
                        <button @click="expanded = !expanded" 
                                class="mt-3 md:mt-4 inline-flex items-center gap-2 font-bold text-s300 hover:text-s400 transition-colors focus:outline-none text-xs md:text-sm uppercase tracking-wide">
                            <span x-text="expanded ? 'Tutup Penjelasan' : 'Baca Selengkapnya'"></span>
                            <svg class="w-3 h-3 md:w-4 md:h-4 transition-transform duration-300" 
                                 :class="expanded ? 'rotate-180' : ''"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- ILUSTRASI KAPAL --}}
    <div 
        class="relative w-full z-10 pointer-events-none flex justify-center mt-[-40px] sm:mt-[-60px] md:mt-[-80px] lg:mt-[-160px]"
        x-show="show"
        x-transition:enter="transition ease-out duration-1000 delay-500"
        x-transition:enter-start="opacity-0 translate-y-20"
        x-transition:enter-end="opacity-100 translate-y-0"
        style="display: none;"
    >
        <img src="{{ asset('images/ship-illustration-blue.png') }}" 
             alt="Ilustrasi Kapal Depalindo" 
             class="w-full max-w-[600px] lg:max-w-[1000px] h-auto object-contain object-bottom opacity-100"
             onerror="this.style.display='none'">
    </div>
</section>