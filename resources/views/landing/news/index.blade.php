<x-app-layout :seo="$seo">

    <x-landing.navbar />
    <x-landing.news.hero />
    <x-landing.news.list :news="$news" :categories="$categories" />

</x-app-layout>