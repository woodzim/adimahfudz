{{-- Pass SEO to the app layout --}}
<x-app-layout :seo="$seo">

{{-- UTAMA: Bungkus komponen dengan ID agar bisa di-scroll --}}
<div class="relative w-full">
    <x-landing.navbar />

    <section id="home" class="scroll-mt-20">
        <x-landing.hero />
    </section>

    <section id="about" class="scroll-mt-20">
        <x-landing.home-about />
    </section>

    <section id="structure" class="scroll-mt-20">
        <x-landing.home-structure />
    </section>

    <section id="news" class="scroll-mt-20">
        <x-landing.home-news />
    </section>

    <section id="gallery" class="scroll-mt-20">
        <x-landing.home-gallery />
    </section>

    <section id="faq" class="scroll-mt-20">
        <x-landing.faq />
    </section>

    <section id="founder" class="scroll-mt-20">
        <x-landing.founder />
    </section>

</div>

</x-app-layout>