<x-app-layout :seo="$seo">

    <x-landing.navbar />
    <x-landing.gallery.hero />
    <x-landing.gallery.grid :galleries="$galleries" :categories="$categories" />

</x-app-layout>