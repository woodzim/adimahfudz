<x-app-layout :seo="$seo">

    <x-landing.navbar />
    <x-landing.news.detail-hero :news="$news" />
    <x-landing.news.detail-content :news="$news" :related="$relatedNews" />

</x-app-layout>