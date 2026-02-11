<x-app-layout :seo="$seo">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-6">Gallery Detail</h1>
        <h2 class="text-2xl font-semibold mb-4">{{ $gallery->title }}</h2>
        <p class="text-gray-700">{{ $gallery->description }}</p>

        @if($gallery->media_items)
            <div class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($gallery->media_items as $media)
                    @if($media['type'] === 'image')
                        <img src="{{ $media['url'] }}" alt="{{ $media['name'] }}" class="w-full h-48 object-cover rounded-lg shadow-md">
                    @elseif($media['type'] === 'video')
                        <video controls src="{{ $media['url'] }}" class="w-full h-48 object-cover rounded-lg shadow-md"></video>
                    @endif
                @endforeach
            </div>
        @endif
        
        <a href="{{ route('gallery.index') }}" class="mt-8 inline-block px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Back to Gallery</a>
    </div>
</x-app-layout>
