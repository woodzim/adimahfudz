{{-- resources\views\components\landing\news\sidebar-related.blade.php --}}

@props(['related'])

<div class="bg-white rounded-2xl border border-gray-100 shadow-lg p-6">
    
    <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2 pb-4 border-b border-gray-100">
        <span class="w-1 h-6 bg-p300 rounded-full"></span>
        Berita Terkait
    </h3>

    <div class="space-y-4">
        @foreach($related as $item)
            <a href="{{ route('news.show', $item['slug'] ?? $item['id']) }}" 
               class="group block relative rounded-xl overflow-hidden h-48 shadow-md hover:shadow-xl transition-all duration-300">
                
                {{-- Background Image --}}
                <img src="{{ $item['img'] }}" 
                     alt="{{ $item['title'] }}" 
                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                
                {{-- Gradient Overlay --}}
                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/50 to-transparent"></div>
                
                {{-- Content Container --}}
                <div class="absolute inset-0 flex flex-col justify-end p-4">
                    
                    {{-- Category Badge --}}
                    <span class="text-[10px] font-bold text-p300 uppercase tracking-wide mb-2 inline-block">
                        {{ $item['cat'] }}
                    </span>
                    
                    {{-- Title --}}
                    <h4 class="text-sm font-bold text-white leading-snug group-hover:text-p300 transition-colors duration-300 line-clamp-2">
                        {{ $item['title'] }}
                    </h4>
                    
                </div>

            </a>
        @endforeach
    </div>

    {{-- Tombol Lihat Semua --}}
    <a href="{{ route('news.index') }}" 
       class="block w-full text-center text-xs font-bold text-gray-400 hover:text-p300 mt-6 pt-4 border-t border-gray-100 transition">
        Lihat Berita Lainnya →
    </a>

</div>