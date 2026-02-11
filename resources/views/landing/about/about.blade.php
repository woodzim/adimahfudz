<x-app-layout :seo="$seo">

    <x-landing.navbar />

    {{-- 1. HERO SECTION: INTRO STRATEGIS --}}
    {{-- Mobile: py-16 (lebih ringkas), Desktop: py-32 (tetap mewah) --}}
    <section class="relative w-full py-16 md:py-32 overflow-hidden bg-white">
        <div class="absolute top-0 right-0 w-1/3 h-full bg-gray-50 -z-10 skew-x-12 translate-x-20"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-12 lg:px-20">
            <div class="max-w-4xl">
                <span class="text-p500 font-bold tracking-widest uppercase text-xs md:text-sm mb-3 md:mb-4 block">Profil Profesional</span>
                
                {{-- Mobile: text-4xl, Desktop: text-6xl/7xl --}}
                <h1 class="font-druk text-4xl sm:text-5xl md:text-6xl lg:text-7xl text-gray-900 leading-[1.1] md:leading-tight mb-6 md:mb-8">
                    Arsitektur Kompetensi <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-p500 to-p300">Vokasi Nasional</span>
                </h1>
                
                <p class="text-base md:text-xl text-gray-600 leading-relaxed max-w-2xl border-l-4 border-p300 pl-4 md:pl-6">
                    "Membangun jembatan kokoh antara kebijakan makro pemerintah dan kebutuhan mikro industri untuk mewujudkan visi Indonesia Emas 2045."
                </p>
            </div>
        </div>
    </section>

    {{-- 2. THE JOURNEY: KEWIRAUSAHAAN & FUNDAMENTAL --}}
    <section class="w-full py-12 md:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-12 lg:px-20">
            {{-- Mobile: gap-10, Desktop: gap-16 --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">
                
                {{-- Image / Visual --}}
                <div class="relative">
                    <div class="aspect-[4/5] rounded-3xl md:rounded-[2rem] overflow-hidden shadow-xl md:shadow-2xl">
                        <img src="{{ asset('images/hero3.jpg') }}" alt="Adi Mahfudz Journey" class="w-full h-full object-cover">
                    </div>
                    {{-- Floating Card (Hidden on mobile as requested previously, kept same logic) --}}
                    <div class="absolute -bottom-8 -right-8 bg-white p-6 rounded-2xl shadow-xl max-w-xs hidden md:block">
                        <p class="text-p500 font-bold text-lg mb-1">ISO 9001:2000</p>
                        <p class="text-sm text-gray-500">Pencapaian standar mutu internasional pertama dalam transformasi industri keamanan.</p>
                    </div>
                </div>

                {{-- Content --}}
                <div class="space-y-6 md:space-y-8">
                    <div>
                        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-3 md:mb-4">Fondasi & Transformasi</h2>
                        <p class="text-sm md:text-base text-gray-600 leading-relaxed text-justify">
                            Perjalanan profesional saya berakar pada nilai kedisiplinan keluarga militer, namun saya memilih jalur kewirausahaan dengan keyakinan bahwa sektor swasta adalah kunci penyelesaian masalah sosial.
                        </p>
                    </div>

                    <div class="space-y-5 md:space-y-6">
                        <div class="flex gap-4">
                            <div class="w-10 h-10 md:w-12 md:h-12 rounded-full bg-gray-100 flex items-center justify-center shrink-0 text-p500">
                                <i class="fa-solid fa-shield-halved text-lg md:text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-sm md:text-base">Transformasi PT Esa Gada Pratama</h4>
                                <p class="text-xs md:text-sm text-gray-500 mt-1">Mengubah persepsi industri keamanan dari kekerasan menjadi profesionalisme berbasis kompetensi dan standarisasi mutu.</p>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <div class="w-10 h-10 md:w-12 md:h-12 rounded-full bg-gray-100 flex items-center justify-center shrink-0 text-p500">
                                <i class="fa-solid fa-users-viewfinder text-lg md:text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-sm md:text-base">Filosofi Manajerial</h4>
                                <p class="text-xs md:text-sm text-gray-500 mt-1">Membangun tenaga kerja yang tidak hanya memiliki otot, tetapi juga <em>intelegensia</em>, komunikasi, dan watak <em>entrepreneur</em>.</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- 3. STRATEGIC PILLARS: KADIN & BNSP --}}
    <section class="w-full py-12 md:py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-12 lg:px-20">
            
            <div class="text-center mb-10 md:mb-16">
                <h2 class="text-2xl md:text-3xl md:text-4xl font-bold text-gray-900 mb-2 md:mb-4">Peran Strategis Nasional</h2>
                <p class="text-sm md:text-base text-gray-500 max-w-2xl mx-auto">Menjabat posisi kunci dalam ekosistem ketenagakerjaan untuk mengharmonisasi pendidikan dan industri.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
                
                {{-- Card KADIN --}}
                <div class="bg-white p-6 md:p-10 rounded-3xl shadow-sm border border-gray-100 hover:shadow-md transition-all group">
                    <div class="w-12 h-12 md:w-16 md:h-16 bg-yellow-50 rounded-2xl flex items-center justify-center mb-4 md:mb-6 group-hover:bg-yellow-400 transition-colors">
                        <i class="fa-solid fa-briefcase text-xl md:text-2xl text-yellow-600 group-hover:text-white"></i>
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold text-gray-900 mb-1 md:mb-2">KADIN Indonesia</h3>
                    <p class="text-xs md:text-sm font-bold text-p500 uppercase tracking-wide mb-4 md:mb-6">Wakil Ketua Umum Bidang Vokasi</p>
                    <ul class="space-y-2 md:space-y-3 text-gray-600 text-xs md:text-sm">
                        <li class="flex gap-3 items-start">
                            <i class="fa-solid fa-check text-green-500 mt-1"></i>
                            <span>Implementasi Perpres No. 68 Tahun 2022 tentang Revitalisasi Vokasi.</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <i class="fa-solid fa-check text-green-500 mt-1"></i>
                            <span>Harmonisasi kurikulum SMK/Politeknik dengan teknologi industri terbaru.</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <i class="fa-solid fa-check text-green-500 mt-1"></i>
                            <span>Pengembangan sistem pemagangan terstruktur (Work-based Learning).</span>
                        </li>
                    </ul>
                </div>

                {{-- Card BNSP --}}
                <div class="bg-white p-6 md:p-10 rounded-3xl shadow-sm border border-gray-100 hover:shadow-md transition-all group">
                    <div class="w-12 h-12 md:w-16 md:h-16 bg-red-50 rounded-2xl flex items-center justify-center mb-4 md:mb-6 group-hover:bg-red-500 transition-colors">
                        <i class="fa-solid fa-certificate text-xl md:text-2xl text-red-600 group-hover:text-white"></i>
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold text-gray-900 mb-1 md:mb-2">BNSP</h3>
                    <p class="text-xs md:text-sm font-bold text-p500 uppercase tracking-wide mb-4 md:mb-6">Anggota Komisioner (2023-2028)</p>
                    <ul class="space-y-2 md:space-y-3 text-gray-600 text-xs md:text-sm">
                        <li class="flex gap-3 items-start">
                            <i class="fa-solid fa-check text-green-500 mt-1"></i>
                            <span>Pengawasan & Lisensi Lembaga Sertifikasi Profesi (LSP) Nasional.</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <i class="fa-solid fa-check text-green-500 mt-1"></i>
                            <span>Modernisasi Materi Uji Kompetensi (MUK) Versi 2023.</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <i class="fa-solid fa-check text-green-500 mt-1"></i>
                            <span>Integrasi data "Gerbang Kompetensi Indonesia Emas 2045".</span>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </section>

    {{-- 4. VISION SHIFT: DARK SECTION --}}
    <section class="w-full py-16 md:py-24 bg-[#0B1221] text-white relative overflow-hidden">
        {{-- Background Accents --}}
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-blue-600/10 rounded-full blur-[100px]"></div>
        <div class="absolute bottom-0 left-0 w-[300px] h-[300px] bg-yellow-500/5 rounded-full blur-[80px]"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-12 lg:px-20 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                
                <div class="lg:col-span-5 text-center lg:text-left">
                    <h2 class="font-druk text-3xl md:text-4xl md:text-5xl uppercase leading-none mb-4 md:mb-6">
                        Paradigma Baru <br>
                        <span class="text-p300">Pendidikan</span>
                    </h2>
                    <p class="text-gray-400 text-sm md:text-lg leading-relaxed mb-8">
                        Menggeser fokus dari sekadar mengejar ijazah administratif menjadi pembentukan kompetensi nyata yang dibutuhkan pasar.
                    </p>
                    
                    <div class="flex flex-row items-center justify-center lg:justify-start gap-4 sm:gap-8">
                        <div class="text-center">
                            <span class="block text-xl md:text-2xl sm:text-3xl font-bold text-gray-600 line-through decoration-red-500">Supply</span>
                            <span class="text-[10px] md:text-xs text-gray-500 uppercase tracking-wider">Driven</span>
                        </div>
                        <i class="fa-solid fa-arrow-right text-lg md:text-xl sm:text-2xl text-white"></i>
                        <div class="text-center">
                            <span class="block text-2xl md:text-3xl sm:text-4xl font-bold text-white">Demand</span>
                            <span class="text-[10px] md:text-xs text-p300 uppercase tracking-wider">Driven</span>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        {{-- Box 1 --}}
                        <div class="bg-white/5 backdrop-blur-sm border border-white/10 p-5 md:p-6 rounded-2xl">
                            <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center mb-3 md:mb-4">
                                <i class="fa-solid fa-book-open text-white"></i>
                            </div>
                            <h4 class="font-bold text-base md:text-lg mb-1 md:mb-2">Kurikulum</h4>
                            <p class="text-xs md:text-sm text-gray-400">Berbasis kebutuhan industri nyata, bukan sekadar teori akademis.</p>
                        </div>
                        
                        {{-- Box 2 --}}
                        <div class="bg-white/5 backdrop-blur-sm border border-white/10 p-5 md:p-6 rounded-2xl">
                            <div class="w-10 h-10 bg-yellow-500 rounded-lg flex items-center justify-center mb-3 md:mb-4">
                                <i class="fa-solid fa-handshake text-white"></i>
                            </div>
                            <h4 class="font-bold text-base md:text-lg mb-1 md:mb-2">Pemagangan</h4>
                            <p class="text-xs md:text-sm text-gray-400">Sistem terstruktur bersama ILO untuk pengalaman kerja bermakna.</p>
                        </div>

                        {{-- Box 3 --}}
                        <div class="bg-white/5 backdrop-blur-sm border border-white/10 p-5 md:p-6 rounded-2xl">
                            <div class="w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center mb-3 md:mb-4">
                                <i class="fa-solid fa-chalkboard-user text-white"></i>
                            </div>
                            <h4 class="font-bold text-base md:text-lg mb-1 md:mb-2">Instruktur</h4>
                            <p class="text-xs md:text-sm text-gray-400">Pelatihan <em>In-Company Trainer</em> agar praktisi industri bisa mengajar.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- 5. GLOBAL REACH & IMPACT --}}
    <section class="w-full py-12 md:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-12 lg:px-20">
            
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 md:mb-12 gap-4 md:gap-6">
                <div>
                    <h2 class="text-2xl md:text-3xl md:text-4xl font-bold text-gray-900 mb-2">Jejaring Internasional</h2>
                    <p class="text-sm md:text-base text-gray-500">Membawa kompetensi tenaga kerja Indonesia ke panggung global.</p>
                </div>
                <a href="/galeri" class="text-sm md:text-base text-p500 font-bold hover:underline flex items-center gap-2">
                    Lihat Dokumentasi <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
                {{-- ILO --}}
                <div class="border border-gray-100 rounded-2xl p-5 md:p-6 hover:border-p300 transition-colors">
                    <div class="h-10 md:h-12 mb-3 md:mb-4 flex items-center">
                        <span class="font-black text-xl md:text-2xl text-blue-400">ILO</span>
                    </div>
                    <h4 class="font-bold text-gray-900 mb-1 md:mb-2">Standar Pemagangan Global</h4>
                    <p class="text-xs md:text-sm text-gray-500">Penyusunan pedoman praktik kerja lapangan berkualitas bersama International Labour Organization.</p>
                </div>

                {{-- Korea Selatan --}}
                <div class="border border-gray-100 rounded-2xl p-5 md:p-6 hover:border-p300 transition-colors">
                    <div class="h-10 md:h-12 mb-3 md:mb-4 flex items-center gap-2">
                        <span class="font-black text-xl md:text-2xl text-gray-800">🇰🇷 Korea Selatan</span>
                    </div>
                    <h4 class="font-bold text-gray-900 mb-1 md:mb-2">Mutual Recognition</h4>
                    <p class="text-xs md:text-sm text-gray-500">Kerjasama dengan KBRI Seoul untuk pengakuan sertifikat kompetensi TKI di sektor industri Korea.</p>
                </div>

                {{-- Jepang --}}
                <div class="border border-gray-100 rounded-2xl p-5 md:p-6 hover:border-p300 transition-colors">
                    <div class="h-10 md:h-12 mb-3 md:mb-4 flex items-center gap-2">
                        <span class="font-black text-xl md:text-2xl text-gray-800">🇯🇵 Jepang</span>
                    </div>
                    <h4 class="font-bold text-gray-900 mb-1 md:mb-2">Transfer Etos Kerja</h4>
                    <p class="text-xs md:text-sm text-gray-500">Program magang mahasiswa politeknik untuk menyerap disiplin dan teknologi industri Jepang.</p>
                </div>
            </div>

        </div>
    </section>

    {{-- 6. PHILOSOPHY / CLOSING --}}
    <section class="w-full py-16 md:py-24 bg-gray-50 relative">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center">
            <i class="fa-solid fa-quote-left text-3xl md:text-4xl text-gray-300 mb-4 md:mb-6"></i>
            <h2 class="text-xl md:text-2xl lg:text-4xl font-serif italic text-gray-800 leading-relaxed mb-6 md:mb-8">
                "Hidup harus bermanfaat bagi banyak orang. Kompetensi tanpa karakter adalah kerugian. Integritas adalah harga mati dalam menjaga kepercayaan publik."
            </h2>
            <div class="flex flex-col items-center">
                <div class="w-12 md:w-16 h-1 bg-p500 rounded-full mb-3 md:mb-4"></div>
                <h4 class="font-bold text-lg md:text-xl text-gray-900">Adi Mahfudz Wuhadji, M.B.A.</h4>
                <p class="text-xs md:text-sm text-gray-500 mt-1">Profesional, Birokrat, & Ayah</p>
            </div>
        </div>
    </section>    

</x-app-layout>