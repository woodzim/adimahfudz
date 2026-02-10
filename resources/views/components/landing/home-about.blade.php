<section class="w-full py-12 md:py-24 px-6 md:px-12 lg:px-20 bg-[#F9F9F9] font-sans overflow-hidden">
    <div class="max-w-7xl mx-auto">
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-20 items-center">
            
            {{-- KOLOM KIRI: TEKS & STATISTIK --}}
            {{-- Order 2 di mobile (di bawah gambar), Order 1 di Desktop --}}
            <div class="flex flex-col gap-6 md:gap-8 order-2 lg:order-1">
                
                {{-- Heading --}}
                <div class="space-y-4 text-center lg:text-left">
                    <h2 class="font-druk text-3xl md:text-5xl lg:text-6xl text-p500 uppercase leading-tight tracking-tight">
                        About Me
                    </h2>
                    <p class="text-gray-600 text-sm md:text-lg leading-relaxed text-justify">
                        Saya berdedikasi untuk mentransformasi paradigma pengembangan SDM Indonesia dari sekadar pencapaian akademis menjadi kompetensi praktis yang terukur. Dengan latar belakang manajerial modern, saya berfokus pada sinkronisasi antara dunia pendidikan dan dunia usaha untuk mewujudkan visi Indonesia Emas 2045.
                    </p>
                </div>

                {{-- Decoration Line (Desktop Only) --}}
                <div class="hidden lg:block w-24 h-1 bg-gray-200 rounded-full my-2"></div>

                {{-- Key Points --}}
                <div class="space-y-5 md:space-y-6">
                    {{-- Point 1 --}}
                    <div class="flex gap-4 items-start">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-p500 text-white flex items-center justify-center shadow-lg shadow-p500/30">
                            <i class="fa-solid fa-graduation-cap text-sm"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 mb-1 text-sm md:text-base">Revitalisasi Vokasi</h4>
                            <p class="text-xs md:text-sm text-gray-500 leading-relaxed">
                                Menggeser paradigma pendidikan dari <strong class="text-gray-900">supply-driven</strong> menjadi <strong class="text-gray-900">demand-driven</strong> sesuai kebutuhan nyata pasar kerja.
                            </p>
                        </div>
                    </div>

                    {{-- Point 2 --}}
                    <div class="flex gap-4 items-start">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-p500 text-white flex items-center justify-center shadow-lg shadow-p500/30">
                            <i class="fa-solid fa-certificate text-sm"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 mb-1 text-sm md:text-base">Kredibilitas Global</h4>
                            <p class="text-xs md:text-sm text-gray-500 leading-relaxed">
                                Menjamin kredibilitas sertifikasi profesi Indonesia di kancah global melalui penjaminan mutu LSP dan kerjasama internasional.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Statistic Card --}}
                {{-- Mobile: Margin top lebih kecil & centered --}}
                <div class="mt-2 md:mt-4 bg-white rounded-2xl p-5 md:p-6 shadow-md border border-gray-100 flex items-center gap-5 md:gap-6 max-w-full md:max-w-md mx-auto lg:mx-0">
                    <div class="w-12 h-12 md:w-14 md:h-14 bg-gray-50 rounded-full flex items-center justify-center border border-gray-100 shrink-0">
                        <i class="fa-solid fa-chart-line text-p500 text-lg md:text-xl"></i> 
                    </div>
                    <div>
                        <span class="font-druk text-2xl md:text-4xl text-p500 block leading-none mb-1">120%</span>
                        <p class="text-[10px] md:text-xs font-medium uppercase tracking-wide text-gray-400 leading-snug">
                            Peningkatan standar efisiensi & efektivitas kompetensi tenaga kerja
                        </p>
                    </div>
                </div>

            </div>

            {{-- KOLOM KANAN: GAMBAR --}}
            {{-- Order 1 di mobile (di atas teks) --}}
            <div class="relative order-1 lg:order-2 flex justify-center lg:justify-end px-2 md:px-0">
                
                {{-- Main Image --}}
                {{-- Mobile: max-w-sm agar tidak terlalu besar di layar HP --}}
                <div class="relative w-full max-w-sm lg:max-w-full aspect-[4/5] rounded-[2rem] md:rounded-[2.5rem] overflow-hidden shadow-2xl border-4 border-white">
                    <img src="{{ asset('images/profile-full.jpg') }}" 
                         alt="Adi Mahfudz" 
                         class="w-full h-full object-cover transform hover:scale-105 transition-transform duration-700 ease-out">
                    
                    {{-- Overlay Gradient --}}
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent pointer-events-none"></div>
                </div>

                {{-- Floating Small Image (Hidden on Mobile) --}}
                <div class="absolute -bottom-10 -left-6 md:-left-12 w-32 h-32 md:w-48 md:h-48 rounded-2xl border-4 border-white shadow-xl overflow-hidden hidden md:block">
                    <img src="{{ asset('images/profile-square.png') }}" class="w-full h-full object-cover">
                </div>

                {{-- Decorative Element --}}
                <div class="absolute -top-6 -right-6 md:-top-10 md:-right-10 w-32 h-32 md:w-40 md:h-40 bg-p500/5 rounded-full blur-3xl -z-10"></div>
                
                {{-- CTA Button (Absolute) --}}
                {{-- Mobile: Ukuran sedikit lebih kecil & posisi disesuaikan --}}
                <a href="/kontak" class="absolute bottom-4 right-4 md:bottom-8 md:right-8 w-12 h-12 md:w-14 md:h-14 bg-white text-p500 rounded-full flex items-center justify-center shadow-lg hover:bg-p500 hover:text-white transition-all duration-300 hover:scale-110 z-10">
                    <svg class="w-5 h-5 md:w-6 md:h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
                </a>

            </div>

        </div>
    </div>
</section>