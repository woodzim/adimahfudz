{{-- 
    PERUBAHAN RESPONSIVE:
    - min-h-[50vh] lg:min-h-[70vh] : Tinggi section disesuaikan.
    - pt-24 pb-12 (HP) vs pt-32 pb-20 (Desktop) : Padding dikurangi.
    - px-4 (HP) vs px-40 (Desktop) : Margin samping disesuaikan.
--}}
<section class="relative w-full min-h-[50vh] lg:min-h-[70vh] flex items-center justify-center px-4 lg:px-40 overflow-hidden pt-24 pb-12 lg:pt-32 lg:pb-20">
    
    <div class="absolute inset-0 z-0">
        <img 
            src="https://plus.unsplash.com/premium_photo-1750151502734-84733a215693?q=80&w=1332&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" 
            alt="Regulasi APBMI" 
            class="w-full h-full object-cover object-center grayscale brightness-50"
        >
    </div>

    <div class="relative z-10 w-full max-w-7xl mx-auto">

        {{-- 
            KARTU KACA:
            - rounded-2xl (HP) vs rounded-[3rem] (Desktop).
            - p-6 (HP) vs md:p-16 (Desktop).
        --}}
        <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl lg:rounded-[3rem] p-6 md:p-10 lg:p-16 text-center shadow-2xl">

            {{-- Badge --}}
            <div class="mb-6 lg:mb-8 flex justify-center">
                {{-- px-4 py-1.5 (HP) vs px-6 py-2 (Desktop), text-xs (HP) --}}
                <span class="inline-block px-4 py-1.5 lg:px-6 lg:py-2 rounded-full bg-p50/90 text-p300 text-xs lg:text-sm font-bold tracking-wide shadow-lg backdrop-blur-sm">
                    Pengurus APBMI
                </span>
            </div>

            {{-- Judul Besar --}}
            <h1 class="text-white font-bold leading-tight mb-6 lg:mb-8 drop-shadow-xl">
                {{-- STRUKTUR: text-xl (HP) vs text-4xl (Desktop) --}}
                <span class="block text-xl md:text-3xl lg:text-4xl mb-1 lg:mb-2 tracking-widest opacity-90">STRUKTUR ORGANISASI</span>
                
                {{-- APBMI: text-5xl (HP) vs text-8xl (Desktop) --}}
                <span class="block text-5xl md:text-7xl lg:text-8xl font-black tracking-tight">APBMI</span>
            </h1>

            {{-- Deskripsi --}}
            <div class="max-w-4xl mx-auto">
                {{-- text-sm (HP) vs text-xl (Desktop) --}}
                <p class="text-gray-100 text-sm md:text-lg lg:text-xl leading-relaxed drop-shadow-md">
                    Mengenal jajaran pengurus yang berdedikasi menggerakkan roda organisasi demi kemajuan industri bongkar muat nasional.
                </p>
            </div>

        </div>

    </div>

</section>