{{-- resources\views\components\landing\hero-berita.blade.php --}}

<section class="w-full bg-white pt-28 pb-16 md:pt-48 md:pb-32 relative overflow-hidden">
    
    {{-- 1. BACKGROUND PATTERN (Grid Halus) --}}
    <div class="absolute inset-0 z-0 opacity-40">
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px]"></div>
    </div>

    {{-- 2. CENTRAL GLOW (Sorotan Tengah) --}}
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-3xl h-[500px] bg-s300/5 rounded-full blur-[100px] pointer-events-none z-0"></div>

    <div class="w-full px-4 md:px-10 lg:px-[60px] relative z-10">
        <div class="max-w-[1440px] mx-auto flex flex-col items-center text-center">

            {{-- 3. BADGE (Modern Style dengan Pulse) --}}
            <div class="group relative mb-6 md:mb-10 inline-flex items-center">
                <div class="absolute -inset-1 rounded-full bg-gradient-to-r from-s300 to-p500 opacity-20 blur transition duration-200 group-hover:opacity-40"></div>
                <div class="relative rounded-full bg-white px-5 py-2 md:px-6 md:py-2.5 ring-1 ring-gray-900/5 shadow-sm flex items-center gap-2.5">
                    <span class="flex h-2 w-2 rounded-full bg-p500 animate-pulse"></span>
                    <span class="text-[10px] md:text-xs font-bold uppercase tracking-[0.2em] text-gray-900">
                        Jurnal Aktivitas & Media
                    </span>
                </div>
            </div>

            {{-- 4. MAIN HEADING --}}
            <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-[5rem] font-bold text-gray-900 leading-[1.1] tracking-tight mb-6 md:mb-8">
                Update Terkini, Gagasan Strategis, <br class="hidden lg:block"> 
                Dan Langkah Nyata 
                <span class="relative whitespace-nowrap inline-block text-transparent bg-clip-text bg-gradient-to-r from-s300 to-p500 pb-2">
                    Adi Mahfudz
                    {{-- Decorative Underline SVG --}}
                    <svg class="absolute bottom-0 left-0 w-full h-3 text-s300 opacity-40" viewBox="0 0 100 10" preserveAspectRatio="none">
                        <path d="M0 5 Q 50 10 100 5" stroke="currentColor" stroke-width="4" fill="none" />
                    </svg>
                </span>
            </h1>

            {{-- 5. SUBTITLE (Penjelas) --}}
            <p class="text-gray-500 text-sm md:text-lg max-w-2xl leading-relaxed mb-8 md:mb-10 font-medium">
                Mengikuti jejak perjalanan profesional, pandangan ahli, serta kontribusi aktif dalam transformasi pendidikan vokasi dan pengembangan SDM Indonesia.
            </p>

        </div>
    </div>

    {{-- 6. BACKGROUND BLOBS (Dekorasi Abstrak) --}}
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full max-w-7xl pointer-events-none z-0">
        <div class="absolute top-[10%] left-[5%] w-64 h-64 md:w-96 md:h-96 bg-s300/10 rounded-full blur-3xl mix-blend-multiply animate-blob"></div>
        <div class="absolute bottom-[10%] right-[5%] w-64 h-64 md:w-96 md:h-96 bg-p300/10 rounded-full blur-3xl mix-blend-multiply animate-blob animation-delay-2000"></div>
    </div>

</section>

@push('styles')
<style>
    @keyframes blob {
        0% { transform: translate(0px, 0px) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
        100% { transform: translate(0px, 0px) scale(1); }
    }
    .animate-blob {
        animation: blob 7s infinite;
    }
    .animation-delay-2000 {
        animation-delay: 2s;
    }
</style>
@endpush