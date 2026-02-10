@extends('layouts.admin')

@section('content')
    
    <div class="w-full">

        {{-- ================= 1. HEADER & ACTIONS ================= --}}
        <div class="bg-white rounded-[2rem] p-6 md:p-8 shadow-sm border border-gray-100 mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 leading-tight">Kelola Berita</h1>
                <p class="text-gray-500 mt-1">Total <span class="font-bold text-[#A65E2E]">{{ $news->total() }}</span> artikel ditemukan</p>
            </div>
            
            <a href="{{ route('admin.news.create') }}" class="group flex items-center gap-2 px-6 py-3 bg-[#111] hover:bg-[#A65E2E] text-white font-bold rounded-xl transition-all shadow-lg hover:shadow-[#A65E2E]/30 transform hover:-translate-y-1">
                <svg class="w-5 h-5 transition-transform group-hover:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Tulis Berita Baru</span>
            </a>
        </div>

        {{-- ================= 2. SEARCH & FILTER BAR ================= --}}
        <form method="GET" action="{{ route('admin.news.index') }}" id="filterForm" class="mb-8">
            <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex flex-col lg:flex-row gap-4">
                
                {{-- Search --}}
                <div class="relative flex-grow group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400 group-focus-within:text-[#A65E2E] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul artikel..." 
                           class="w-full pl-11 pr-4 py-3 bg-gray-50 border-transparent focus:bg-white focus:border-[#A65E2E]/30 focus:ring-4 focus:ring-[#A65E2E]/10 rounded-xl transition-all text-sm font-medium"
                           onchange="document.getElementById('filterForm').submit()">
                </div>

                <div class="flex flex-wrap gap-2 md:gap-4">
                    {{-- Kategori Select --}}
                    <div class="relative min-w-[140px]">
                        <select name="category_id" onchange="document.getElementById('filterForm').submit()" 
                                class="w-full pl-4 pr-10 py-3 bg-gray-50 border-transparent focus:bg-white focus:border-[#A65E2E] rounded-xl text-sm font-medium appearance-none cursor-pointer hover:bg-gray-100 transition-colors">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category) 
                                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </div>

                    {{-- Status Select --}}
                    <div class="relative min-w-[130px]">
                        <select name="status" onchange="document.getElementById('filterForm').submit()" 
                                class="w-full pl-4 pr-10 py-3 bg-gray-50 border-transparent focus:bg-white focus:border-[#A65E2E] rounded-xl text-sm font-medium appearance-none cursor-pointer hover:bg-gray-100 transition-colors">
                            <option value="">Semua Status</option>
                            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Terbit</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </div>

                    {{-- Sort Toggle --}}
                    <input type="hidden" name="sort" id="sortInput" value="{{ request('sort', 'desc') }}">
                    <button type="button" onclick="toggleSort()" class="px-4 py-3 bg-gray-50 hover:bg-gray-100 rounded-xl text-gray-600 font-medium text-sm flex items-center gap-2 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            @if(request('sort') == 'asc') <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h9m5-4v12m0 0l-4-4m4 4l4-4"/>
                            @else <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"/> @endif
                        </svg>
                        <span class="hidden md:inline">{{ request('sort') == 'asc' ? 'Terlama' : 'Terbaru' }}</span>
                    </button>
                </div>
            </div>
        </form>

        {{-- Active Filter Tags --}}
        @if(request()->hasAny(['search', 'category_id', 'status']))
            <div class="flex flex-wrap gap-2 mb-6 animate-fade-in-up">
                @if(request('search'))
                    <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-xs font-bold flex items-center gap-2">
                        Pencarian: "{{ Str::limit(request('search'), 20) }}"
                        <a href="{{ request()->fullUrlWithQuery(['search' => null]) }}" class="hover:text-blue-800"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></a>
                    </span>
                @endif
                <a href="{{ route('admin.news.index') }}" class="px-3 py-1 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-full text-xs font-bold transition-colors">Reset Filter</a>
            </div>
        @endif

        {{-- ================= 3. TABLE VIEW (Desktop) ================= --}}
        <div class="hidden xl:block bg-white rounded-[2.5rem] shadow-xl shadow-gray-200/40 border border-gray-100 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/50 border-b border-gray-100">
                    <tr>
                        <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-wider w-16 text-center">#</th>
                        <th class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-wider w-1/3">Artikel</th>
                        <th class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-wider">Penulis</th>
                        <th class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-wider text-center">Status</th>
                        <th class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-wider text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($news as $index => $item)
                        <tr class="group hover:bg-[#FAFAFA] transition-colors duration-200">
                            <td class="px-8 py-6 text-center text-sm font-medium text-gray-300">
                                {{ $news->firstItem() + $index }}
                            </td>
                            <td class="px-6 py-6">
                                <div class="flex flex-col gap-1">
                                    <h3 class="font-bold text-gray-900 text-base group-hover:text-[#A65E2E] transition-colors line-clamp-2 leading-snug">
                                        {{ $item->title }}
                                    </h3>
                                    <div class="flex items-center gap-3 mt-1.5">
                                        @if($item->category)
                                            <span class="text-[10px] font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded uppercase tracking-wider">{{ $item->category->name }}</span>
                                        @endif
                                        <span class="text-xs text-gray-400 flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            {{ $item->publish_date ? \Carbon\Carbon::parse($item->publish_date)->format('d M Y') : '-' }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-gray-100 to-gray-300 flex items-center justify-center text-xs font-bold text-gray-600 border border-white shadow-sm">
                                        {{ substr($item->author->name ?? 'A', 0, 1) }}
                                    </div>
                                    <span class="text-sm font-medium text-gray-700 truncate max-w-[120px]">{{ $item->author->name ?? 'Unknown' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-6 text-center">
                                @php
                                    $statusClass = match($item->publish_status) {
                                        'published' => 'bg-green-100 text-green-700 border-green-200',
                                        'draft' => 'bg-gray-100 text-gray-600 border-gray-200',
                                        default => 'bg-orange-100 text-orange-700 border-orange-200',
                                    };
                                    $statusLabel = match($item->publish_status) {
                                        'published' => 'Terbit',
                                        'draft' => 'Draft',
                                        default => 'Pending',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="px-6 py-6 text-center">
                                <div class="flex items-center justify-center gap-2 opacity-40 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('admin.news.edit', $item) }}" class="p-2 bg-white border border-gray-200 rounded-lg hover:border-blue-300 hover:text-blue-600 transition-colors shadow-sm" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    
                                    @if(auth()->user()->role === 'admin' || auth()->user()->isSuperAdmin())
                                        @if($item->publish_status !== 'published')
                                            <form action="{{ route('admin.news.publish', $item) }}" method="POST"> @csrf <button type="submit" class="p-2 bg-white border border-gray-200 rounded-lg hover:border-green-300 hover:text-green-600 transition-colors shadow-sm" title="Publish"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></button></form>
                                        @else
                                            <form action="{{ route('admin.news.unpublish', $item) }}" method="POST"> @csrf <button type="submit" class="p-2 bg-white border border-gray-200 rounded-lg hover:border-yellow-300 hover:text-yellow-600 transition-colors shadow-sm" title="Unpublish"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></button></form>
                                        @endif
                                    @endif

                                    <button onclick="openDeleteModal('{{ $item->id }}', '{{ addslashes($item->title) }}')" class="p-2 bg-white border border-gray-200 rounded-lg hover:border-red-300 hover:text-red-600 transition-colors shadow-sm" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-24 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mb-6">
                                        <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                    </div>
                                    <h3 class="text-lg font-bold text-gray-900 mb-2">Belum ada berita</h3>
                                    <p class="text-gray-500 mb-6 max-w-sm mx-auto">Mulai dengan membuat artikel pertama Anda untuk mengisi halaman ini.</p>
                                    <a href="{{ route('admin.news.create') }}" class="px-6 py-3 bg-[#111] text-white rounded-xl font-bold text-sm hover:bg-[#A65E2E] transition-colors">Buat Berita Sekarang</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- ================= 4. CARD VIEW (Mobile/Tablet) ================= --}}
        <div class="xl:hidden grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($news as $item)
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex flex-col justify-between h-full">
                    <div>
                        <div class="flex justify-between items-start mb-3">
                            <span class="text-[10px] font-bold uppercase tracking-wider {{ $item->publish_status === 'published' ? 'text-green-600 bg-green-50' : 'text-gray-500 bg-gray-100' }} px-2 py-1 rounded">
                                {{ $item->publish_status === 'published' ? 'Terbit' : 'Draft' }}
                            </span>
                            @if($item->category)
                                <span class="text-[10px] font-bold text-blue-600 uppercase tracking-wider">{{ $item->category->name }}</span>
                            @endif
                        </div>
                        <h3 class="font-bold text-gray-900 text-lg mb-2 line-clamp-2">{{ $item->title }}</h3>
                        <p class="text-xs text-gray-400 mb-4 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ $item->publish_date ? \Carbon\Carbon::parse($item->publish_date)->diffForHumans() : 'Belum terbit' }}
                        </p>
                    </div>
                    
                    <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center text-[10px] font-bold text-gray-600">
                                {{ substr($item->author->name ?? 'A', 0, 1) }}
                            </div>
                            <span class="text-xs font-medium text-gray-600">{{ Str::limit($item->author->name ?? 'Unknown', 10) }}</span>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.news.edit', $item) }}" class="p-2 bg-gray-50 text-gray-600 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></a>
                            <button onclick="openDeleteModal('{{ $item->id }}', '{{ addslashes($item->title) }}')" class="p-2 bg-gray-50 text-gray-600 rounded-lg hover:bg-red-50 hover:text-red-600 transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- ================= 5. PAGINATION ================= --}}
        @if($news->hasPages())
            <div class="mt-8 px-4">
                {{ $news->appends(request()->query())->links() }}
            </div>
        @endif

    </div>

    {{-- DELETE MODAL (Sama seperti sebelumnya, disembunyikan scr default) --}}
    <div id="deleteModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[999] hidden flex items-center justify-center p-4 animate-fade-in">
        <div class="bg-white rounded-3xl shadow-2xl max-w-sm w-full p-6 text-center transform transition-all scale-100">
            <div class="w-16 h-16 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-4 text-red-500">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Hapus Berita Ini?</h3>
            <p class="text-gray-500 text-sm mb-6">Tindakan ini tidak dapat dibatalkan. Berita "<span id="deleteNewsTitle" class="font-bold text-gray-700"></span>" akan hilang selamanya.</p>
            <div class="grid grid-cols-2 gap-3">
                <button onclick="closeDeleteModal()" class="px-4 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl transition-colors">Batal</button>
                <form id="deleteForm" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full px-4 py-3 bg-red-600 hover:bg-red-700 text-white font-bold rounded-xl transition-colors">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleSort() {
            const input = document.getElementById('sortInput');
            input.value = input.value === 'asc' ? 'desc' : 'asc';
            document.getElementById('filterForm').submit();
        }
        function openDeleteModal(id, title) {
            document.getElementById('deleteNewsTitle').innerText = title;
            document.getElementById('deleteForm').action = `/admin/news/${id}`;
            document.getElementById('deleteModal').classList.remove('hidden');
        }
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }
    </script>

@endsection