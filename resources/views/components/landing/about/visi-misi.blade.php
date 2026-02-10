{{-- resources\views\components\landing\visi-misi.blade.php --}}

<section class="w-full bg-white py-12 md:py-24 relative overflow-hidden">
    
    <div class="w-full px-4 md:px-10 lg:px-[60px]">
        <div class="max-w-[1440px] mx-auto">

            {{-- HEADER BADGE --}}
            <div class="flex justify-center mb-10 md:mb-16 lg:mb-20">
                <span class="inline-block px-5 py-1.5 md:px-6 md:py-2 rounded-full bg-s300 text-white text-[10px] md:text-xs font-bold uppercase tracking-widest shadow-md shadow-s300/30">
                    VISI & MISI DEPALINDO
                </span>
            </div>

            {{-- CONTENT GRID --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10 lg:gap-8 items-start">

                {{-- KOLOM 1: VISI --}}
                {{-- Mobile: Order 1 --}}
                <div class="order-1 flex flex-col items-center lg:items-end text-center lg:text-right">
                    <h2 class="text-3xl md:text-5xl lg:text-6xl font-medium text-p500 uppercase tracking-tighter mb-4 md:mb-6">
                        Visi
                    </h2>
                    <p class="text-gray-600 text-sm md:text-base leading-relaxed lg:leading-loose">
                        Menjadi organisasi pemakai jasa angkutan yang <strong class="text-p500">kuat, mandiri, dan berdaya saing global</strong> dalam memperjuangkan kepentingan eksportir dan pemilik muatan Indonesia guna mendukung perdagangan nasional dan internasional yang berkeadilan dan berkelanjutan.
                    </p>
                </div>

                {{-- KOLOM 2: ICON TENGAH --}}
                {{-- Mobile: Order 3 (Pindah ke paling bawah agar tidak memutus teks) --}}
                {{-- Desktop: Order 2 (Di tengah) --}}
                <div class="order-3 lg:order-2 flex justify-center mt-6 lg:mt-4">
                    <div class="relative w-40 h-40 md:w-64 md:h-64 lg:w-72 lg:h-72">
                        <img src="{{ asset('images/logoh.png') }}" 
                             alt="Icon Visi Misi" 
                             class="w-full h-full object-contain hover:scale-105 transition-transform duration-500"
                             onerror="this.src='https://placehold.co/400x400/transparent/273a7c?text=ICON+KUBUS';">
                    </div>
                </div>

                {{-- KOLOM 3: MISI --}}
                {{-- Mobile: Order 2 --}}
                <div class="order-2 lg:order-3 flex flex-col items-center lg:items-start text-center lg:text-left">
                    <h2 class="text-3xl md:text-5xl lg:text-6xl font-medium text-p500 uppercase tracking-tighter mb-4 md:mb-6">
                        Misi
                    </h2>
                    
                    <ul class="text-gray-600 text-sm md:text-base leading-relaxed space-y-3 md:space-y-4 text-left w-full px-2 md:px-0">
                        <li class="flex gap-3">
                            <span class="font-bold text-s300 flex-shrink-0">1.</span>
                            <span>Memperkuat peran advokasi DEPALINDO sebagai representasi resmi pemakai jasa angkutan dalam proses perumusan kebijakan publik.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="font-bold text-s300 flex-shrink-0">2.</span>
                            <span>Menyediakan platform dialog dan koordinasi antara anggota, pemerintah, dan pemangku kepentingan untuk menyelesaikan isu strategis.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="font-bold text-s300 flex-shrink-0">3.</span>
                            <span>Mendorong efisiensi dan transparansi layanan logistik nasional melalui pengawasan kebijakan dan kajian strategis.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="font-bold text-s300 flex-shrink-0">4.</span>
                            <span>Meningkatkan kapasitas kelembagaan dan kualitas sumber daya anggota agar mampu beradaptasi terhadap standar internasional.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="font-bold text-s300 flex-shrink-0">5.</span>
                            <span>Memperluas jejaring internasional DEPALINDO untuk memperjuangkan kepentingan di forum regional dan global.</span>
                        </li>
                    </ul>
                </div>

            </div>

        </div>
    </div>
</section>