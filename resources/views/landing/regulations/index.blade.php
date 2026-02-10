<x-app-layout :seo="$seo">

    <x-landing.navbar />
    
    @if(isset($regulation))
        <x-landing.regulations.detail :regulation="$regulation" />
    @else
        <x-landing.regulations.hero />
        <x-landing.regulations.list :regulations="$regulations" />
    @endif

</x-app-layout>