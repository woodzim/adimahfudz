{{-- resources\views\components\landing\hero-regulasi.blade.php --}}

<section class="w-full bg-white pt-24 pb-12 md:pt-40 md:pb-12 relative overflow-hidden">
    
    <div class="w-full px-4 md:px-10 lg:px-16 relative z-10">
        <div class="max-w-[1440px] mx-auto flex flex-col items-center text-center">

            {{-- 1. BADGE (Pill Shape) --}}
            <span class="inline-block px-5 py-1.5 md:px-6 md:py-2 rounded-full bg-s300 text-white text-[10px] md:text-xs font-bold uppercase tracking-[0.15em] mb-4 md:mb-8 shadow-lg shadow-s300/30 transition-transform hover:-translate-y-1 duration-300 cursor-default">
                REGULASI DEPALINDO
            </span>

            {{-- 2. MAIN HEADING --}}
            {{-- 
               Mobile: text-3xl (lebih kecil agar muat)
               Tablet: text-5xl
               Desktop: text-[4.5rem]
            --}}
            <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-[4.5rem] font-regular text-gray-900 leading-[1.2] md:leading-tight tracking-tight">
                Referensi Utama Tata Kelola <br class="hidden md:block"> 
                Hukum Usaha <span class="font-medium text-p500">DEPALINDO</span>
            </h1>

        </div>
    </div>

    {{-- BACKGROUND DECORATION --}}
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full max-w-7xl pointer-events-none z-0">
        {{-- Blob Kiri --}}
        <div class="absolute top-[15%] left-[10%] w-40 h-40 md:w-64 md:h-64 bg-s300/10 rounded-full blur-3xl mix-blend-multiply filter opacity-50 animate-blob"></div>
        
        {{-- Blob Kanan --}}
        <div class="absolute top-[15%] right-[10%] w-40 h-40 md:w-64 md:h-64 bg-p300/10 rounded-full blur-3xl mix-blend-multiply filter opacity-50 animate-blob animation-delay-2000"></div>
    </div>

</section>

{{-- CSS Animasi Blob --}}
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