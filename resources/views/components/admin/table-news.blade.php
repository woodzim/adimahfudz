<div class="bg-white rounded-[2rem] shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
    
    <div class="overflow-x-auto custom-scrollbar">
        <table class="w-full text-left border-collapse">
            
            {{-- HEADER TABEL --}}
            <thead class="bg-gray-50/50 border-b border-gray-100">
                <tr>
                    <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-wider w-16 text-center">#</th>
                    <th class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-wider">Artikel</th>
                    <th class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-wider">Penulis</th>
                    <th class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-wider">Kategori</th>
                    <th class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-wider text-center">Status</th>
                    <th class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-wider text-center">Aksi</th>
                </tr>
            </thead>

            {{-- BODY TABEL --}}
            <tbody class="divide-y divide-gray-50">
                @php
                    $news = [
                        ['id' => 1, 'title' => 'Sosialisasi Perjanjian Dagang Internasional', 'sub' => 'Pertemuan GPEI-Mendag membahas strategi baru...', 'author' => 'Dumeg Media', 'date' => '06 Des 2025', 'cat' => 'Nasional', 'tags' => ['Kemendag', 'Ekspor'], 'status' => 'draft', 'color' => 'bg-gray-100 text-gray-600'],
                        ['id' => 2, 'title' => 'Rakernas GPEI Siap Matangkan Strategi Ekspor', 'sub' => 'Kolaborasi strategis untuk pasar global...', 'author' => 'Dumeg Media', 'date' => '06 Des 2025', 'cat' => 'Nasional', 'tags' => ['GPEI', 'Bisnis'], 'status' => 'published', 'color' => 'bg-green-100 text-green-700'],
                        ['id' => 3, 'title' => 'Potensi Hilirisasi Kelapa dan Gambir', 'sub' => 'Fokus pengembangan komoditas unggulan Sumbar...', 'author' => 'Adi Mahfudz', 'date' => '06 Des 2025', 'cat' => 'Siap Ekspor', 'tags' => ['Hilirisasi'], 'status' => 'published', 'color' => 'bg-green-100 text-green-700'],
                        ['id' => 4, 'title' => 'Permintaan Melonjak, Ekspor Ikan Hias Naik', 'sub' => 'Tren positif ekspor perikanan tahun ini...', 'author' => 'Admin 2', 'date' => '03 Des 2025', 'cat' => 'Siap Ekspor', 'tags' => ['Ikan Hias'], 'status' => 'archived', 'color' => 'bg-red-100 text-red-700'],
                    ];
                @endphp

                @foreach($news as $item)
                    <tr class="group hover:bg-[#FAFAFA] transition-colors duration-200">
                        
                        {{-- Nomor --}}
                        <td class="px-8 py-6 text-center text-sm font-medium text-gray-300">
                            {{ $loop->iteration }}
                        </td>

                        {{-- Judul & Info --}}
                        <td class="px-6 py-6 max-w-md">
                            <div class="flex flex-col gap-1">
                                <h3 class="font-bold text-gray-900 text-base group-hover:text-[#A65E2E] transition-colors line-clamp-1">
                                    {{ $item['title'] }}
                                </h3>
                                <p class="text-xs text-gray-500 line-clamp-1">{{ $item['sub'] }}</p>
                                <div class="flex items-center gap-2 mt-2">
                                    <span class="text-[10px] font-medium text-gray-400 bg-gray-100 px-2 py-0.5 rounded flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        {{ $item['date'] }}
                                    </span>
                                    @foreach($item['tags'] as $tag)
                                        <span class="text-[10px] font-medium text-gray-400 border border-gray-200 px-2 py-0.5 rounded">#{{ $tag }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </td>

                        {{-- Penulis --}}
                        <td class="px-6 py-6">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-gray-200 to-gray-100 flex items-center justify-center text-xs font-bold text-gray-600 border border-white shadow-sm">
                                    {{ substr($item['author'], 0, 1) }}
                                </div>
                                <span class="text-sm font-medium text-gray-700">{{ $item['author'] }}</span>
                            </div>
                        </td>

                        {{-- Kategori --}}
                        <td class="px-6 py-6">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-600 border border-blue-100">
                                {{ $item['cat'] }}
                            </span>
                        </td>

                        {{-- Status --}}
                        <td class="px-6 py-6 text-center">
                            @if($item['status'] == 'published')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-green-50 text-green-600 border border-green-100">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Terbit
                                </span>
                            @elseif($item['status'] == 'draft')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-500 border border-gray-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span> Draft
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-red-50 text-red-600 border border-red-100">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Arsip
                                </span>
                            @endif
                        </td>

                        {{-- Aksi --}}
                        <td class="px-6 py-6 text-center">
                            <div class="flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                <button class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <button class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>

                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="px-8 py-5 border-t border-gray-100 bg-gray-50/50 flex flex-col md:flex-row justify-between items-center gap-4">
        <p class="text-xs text-gray-500 font-medium">Menampilkan <span class="font-bold text-gray-700">1-4</span> dari <span class="font-bold text-gray-700">120</span> artikel</p>
        
        <div class="flex items-center gap-2">
            <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-500 hover:bg-gray-50 hover:text-gray-700 transition-colors disabled:opacity-50">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>
            
            <button class="w-8 h-8 flex items-center justify-center rounded-lg bg-[#A65E2E] text-white font-bold shadow-md shadow-[#A65E2E]/20 text-xs">1</button>
            <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-600 hover:bg-gray-50 font-medium text-xs transition-colors">2</button>
            <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-600 hover:bg-gray-50 font-medium text-xs transition-colors">3</button>
            <span class="text-gray-400 text-xs">...</span>
            <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-600 hover:bg-gray-50 font-medium text-xs transition-colors">12</button>

            <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-500 hover:bg-gray-50 hover:text-gray-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>
    </div>

</div>