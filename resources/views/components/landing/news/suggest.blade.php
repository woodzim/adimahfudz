@props(['popular' => []])

<section class="w-full py-8 lg:px-40">
    <div class="max-w-7xl mx-auto">
        <h2 class="text-3xl font-bold text-gray-900 mb-10 text-center">Berita Populer</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @if(!empty($popular) && count($popular) > 0)
                @foreach($popular as $index => $item)
                    @if($index < 2) {{-- Only show first 2 items --}}
                        <a href="{{ route('news.show', $item['slug'] ?? $item['id']) }}" 
                           class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition group flex flex-col sm:flex-row items-center gap-6 h-full">
                            
                            {{-- Image --}}
                            <div class="relative overflow-hidden rounded-lg w-full sm:w-2/5 aspect-[4/3] sm:aspect-square flex-shrink-0">
                                <img src="{{ $item['img'] }}" alt="{{ $item['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            </div>
                            
                            {{-- Content --}}
                            <div class="w-full sm:w-3/5">
                                <div class="flex flex-wrap items-center gap-2 mb-2">
                                    <span class="bg-amber-400 text-white text-[10px] font-bold px-2 py-1 rounded-sm uppercase">{{ $item['cat'] ?? 'Umum' }}</span>
                                    <span class="text-[10px] text-gray-400">{{ $item['date'] ?? '' }}</span>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2 leading-tight group-hover:text-p300 transition">{{ $item['title'] ?? '' }}</h3>
                                <p class="text-sm text-gray-500 line-clamp-2">{{ $item['desc'] ?? '' }}</p>
                            </div>
                        </a>
                    @endif
                @endforeach
                
                {{-- Show message if less than 2 items --}}
                @if(count($popular) < 2)
                    @for($i = count($popular); $i < 2; $i++)
                        <div class="bg-gray-50 p-6 rounded-xl border border-gray-200 flex items-center justify-center h-full">
                            <p class="text-gray-500 text-center">Berita populer lainnya akan segera tersedia</p>
                        </div>
                    @endfor
                @endif
            @else
                {{-- No popular news available --}}
                <div class="col-span-2 text-center py-12">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 mb-4">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Belum ada berita populer</h3>
                    <p class="text-gray-500">Kunjungi halaman berita untuk melihat semua artikel</p>
                </div>
            @endif
        </div>
        
        {{-- View All Button --}}
        @if(!empty($popular) && count($popular) > 0)
            <div class="text-center mt-10">
                <a href="{{ route('news.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-p300 text-white font-bold rounded-lg hover:bg-p400 transition-all">
                    Lihat Semua Berita
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
            </div>
        @endif
    </div>
</section>