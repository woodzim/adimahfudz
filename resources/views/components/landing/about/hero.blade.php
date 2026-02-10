{{-- resources\views\components\landing\about.blade.php --}}

<section 
    class="w-full relative bg-white overflow-hidden pt-24 md:pt-32 pb-0"
    x-data="{ show: false }"
    x-init="setTimeout(() => show = true, 300)"
>
    <div class="w-full px-4 md:px-10 lg:px-[60px] relative z-20">
        
        <div class="max-w-[1440px] mx-auto grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-20 items-start">
            
            {{-- KOLOM KIRI: Judul & Badge --}}
            <div 
                class="flex flex-col items-center lg:items-start pt-0 lg:pt-10 text-center lg:text-left"
                x-show="show"
                x-transition:enter="transition ease-out duration-1000"
                x-transition:enter-start="opacity-0 -translate-x-10"
                x-transition:enter-end="opacity-100 translate-x-0"
                style="display: none;"
            >
                <span class="inline-block px-4 py-1.5 md:px-5 md:py-2 rounded-full bg-s300 text-white text-[10px] md:text-xs font-bold uppercase tracking-widest mb-4 md:mb-6 shadow-md shadow-s300/30">
                    KENALI DEPALINDO LEBIH LANJUT
                </span>
                
                <h2 class="flex flex-col text-p500 leading-[0.9]">
                    <span class="text-3xl md:text-5xl lg:text-[4rem] font-regular tracking-wide mb-1 md:mb-2">Tentang</span>
                    {{-- Menggunakan clamp() untuk font size agar responsif fluid --}}
                    <span class="text-[13vw] md:text-6xl lg:text-[5.5rem] font-medium tracking-tighter uppercase drop-shadow-sm">DEPALINDO</span>
                </h2>
            </div>

            {{-- KOLOM KANAN: Kartu Konten --}}
            <div 
                class="relative z-30 mt-2 lg:mt-0"
                x-show="show"
                x-transition:enter="transition ease-out duration-1000 delay-300"
                x-transition:enter-start="opacity-0 translate-x-10"
                x-transition:enter-end="opacity-100 translate-x-0"
                style="display: none;"
            >
                <div class="bg-white rounded-[1.5rem] md:rounded-[2rem] p-6 md:p-10 shadow-2xl border border-gray-50 relative">
                    <div class="absolute top-0 right-0 w-16 h-16 md:w-20 md:h-20 bg-gradient-to-bl from-s50 to-transparent rounded-tr-[1.5rem] md:rounded-tr-[2rem]"></div>

                    <div x-data="{ expanded: false }" class="text-gray-600 text-sm md:text-base leading-relaxed text-justify">
                        
                        {{-- Paragraf Utama --}}
                        <p>
                            <span class="font-bold text-p500">Dewan Pemakai Jasa Angkutan Indonesia (DEPALINDO)</span>, yang dalam forum internasional lebih dikenal dengan nama <em class="text-gray-800 not-italic font-medium">Indonesia National Shippers’ Council (INSC)</em>, merupakan dewan eksportir/pemilik kargo yang berdiri pada <span class="font-bold text-gray-900">28 November 1975</span>.
                        </p>

                        {{-- Konten Tambahan --}}
                        <div x-show="expanded" 
                             x-collapse 
                             class="space-y-4 mt-4 overflow-hidden">
                            
                            <p>
                                Secara resmi, <span class="font-bold text-p500">DEPALINDO</span> diakui pemerintah melalui: (1) Surat Departemen Perdagangan No. <strong>1728/M/DPSP/VIII/76</strong> tertanggal <strong>4 Agustus 1976</strong>, dan (2) Surat No. <strong>325/Daglu/I/75</strong> tertanggal <strong>23 Januari 1976</strong>.
                            </p>

                            <p>
                                DEPALINDO juga tercatat sebagai salah satu pendiri dan anggota <strong class="text-gray-800">Federation of ASEAN Shippers’ Council (FASC)</strong> yang dideklarasikan pada <strong>3 April 1976</strong> di Filipina. Deklarasi ini ditandatangani oleh <em>Indonesia National Shippers’ Council, Malaysian National Shippers’ Council, Philippine Shippers’ Council, Singapore National Shippers’ Council,</em> dan <em>Board of Trade of Thailand</em>, serta disaksikan oleh Presiden Filipina, <strong>Mr. Ferdinand Marcos</strong>.
                            </p>

                            <p>
                                Selain itu, DEPALINDO juga merupakan anggota sekaligus pendiri <strong class="text-gray-800">Asian Shippers’ Alliance (ASA)</strong> yang dideklarasikan pada <strong>18 Maret 2015</strong> di Surabaya. Deklarasi tersebut ditandatangani oleh <em>Indonesia National Shippers’ Council, Korean Shippers’ Council, Macau Shippers’ Association, Thai National Shippers’ Council, Shippers’ Council of Bangladesh,</em> dan <em>Hongkong Shippers’ Council</em>, serta disaksikan oleh Ketua Ombudsman Republik Indonesia, <strong>Bapak Danang Girindrawardana</strong>.
                            </p>
                        </div>

                        {{-- Tombol Toggle --}}
                        <button @click="expanded = !expanded" 
                                class="mt-4 inline-flex items-center gap-2 font-bold text-s300 hover:text-s400 transition-colors focus:outline-none text-sm md:text-base">
                            <span x-text="expanded ? 'Tutup Penjelasan' : 'Lihat Selengkapnya'"></span>
                            <svg class="w-4 h-4 transition-transform duration-300" 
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

    {{-- ILUSTRASI KAPAL SILUET BIRU (BACKGROUND) --}}
    {{-- 
       Mobile: Margin top -40px agar sedikit overlap dengan kartu tapi tidak terlalu banyak.
       Desktop: Margin top -160px untuk efek depth yang lebih dramatis.
    --}}
    <div 
        class="relative w-full mt-[-30px] md:mt-[-80px] lg:mt-[-160px] z-10 pointer-events-none flex justify-center"
        x-show="show"
        x-transition:enter="transition ease-out duration-1000 delay-500"
        x-transition:enter-start="opacity-0 translate-y-20"
        x-transition:enter-end="opacity-100 translate-y-0"
        style="display: none;"
    >
        <img src="{{ asset('images/ship-illustration-blue.png') }}" 
             alt="Ilustrasi Kapal Depalindo" 
             class="w-[95%] md:w-[90%] lg:w-[90%] h-auto object-contain object-bottom opacity-100 min-h-[100px] md:min-h-[150px]"
             onerror="this.style.display='none'">
    </div>
</section>