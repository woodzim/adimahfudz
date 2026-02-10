@extends('layouts.writer')

@section('content')

        {{-- ================= HEADER ================= --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Daftar Berita</h1>
            <p class="text-gray-600 mt-2">Kelola semua konten berita ADI MAHFUDZ WUHADJI</p>
        </div>

        {{-- ================= FILTERS & SEARCH ================= --}}
        <form method="GET" action="{{ route('writer.news.index') }}" id="filterForm" class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 md:p-6 mb-6">
            <div class="flex flex-col gap-3">
                
                {{-- Row 1: Search Bar --}}
                <div class="w-full">
                    <div class="relative">
                        <input 
                            type="text" 
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari berdasarkan judul..." 
                            class="w-full pl-10 pr-4 py-2.5 md:py-3 rounded-lg border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all outline-none text-sm"
                            onchange="document.getElementById('filterForm').submit()"
                        >
                        <svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                </div>

                {{-- Row 2: Filters & Actions --}}
                <div class="grid grid-cols-2 md:grid-cols-5 gap-2 md:gap-3">
                    
                   {{-- Filter Kategori --}}
                    <select 
                        name="category_id"
                        class="px-3 py-2.5 md:py-3 rounded-lg border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all outline-none text-xs md:text-sm bg-white"
                        onchange="document.getElementById('filterForm').submit()"
                    >
                        <option value="">Kategori</option>
                        @foreach($categories as $category) 
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    {{-- Filter Status --}}
                    <select 
                        name="status" 
                        class="px-3 py-2.5 md:py-3 rounded-lg border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all outline-none text-xs md:text-sm bg-white"
                        onchange="document.getElementById('filterForm').submit()"
                    >
                        <option value="">Semua Status</option>
                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                    </select>

                    {{-- Sort Button --}}
                    <input type="hidden" name="sort" id="sortInput" value="{{ request('sort', 'desc') }}">
                    <button 
                        type="button"
                        onclick="toggleSort()"
                        class="flex items-center justify-center gap-2 px-3 py-2.5 md:py-3 rounded-lg border border-gray-200 hover:bg-gray-50 transition-colors text-xs md:text-sm font-medium"
                        title="Urutkan berdasarkan tanggal"
                    >
                        <svg class="w-4 h-4 md:w-5 md:h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            @if(request('sort') == 'asc')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h9m5-4v12m0 0l-4-4m4 4l4-4"/>
                            @else
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"/>
                            @endif
                        </svg>
                        <span class="hidden md:inline">{{ request('sort') == 'asc' ? 'Terlama' : 'Terbaru' }}</span>
                    </button>

                    {{-- Tombol Tambah Berita --}}
                    <a href="{{ route('writer.news.create') }}" class="col-span-2 md:col-span-2 flex items-center justify-center gap-2 px-4 py-2.5 md:py-3 bg-[#100C2A] hover:bg-gray-900 rounded-lg text-white text-xs md:text-sm font-semibold transition-all shadow-md hover:shadow-lg">
                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Berita
                    </a>

                </div>

            </div>

            {{-- Active Filters Display --}}
            @if(request()->hasAny(['search', 'category', 'status']))
                <div class="flex flex-wrap items-center gap-2 mt-4 pt-4 border-t border-gray-100">
                    <span class="text-xs font-semibold text-gray-500 uppercase">Filter:</span>
                    
                    @if(request('search'))
                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-blue-50 text-blue-700 rounded-full text-xs font-medium">
                            Search: "{{ Str::limit(request('search'), 20) }}"
                        </span>
                    @endif

                    @if(request('category'))
                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-purple-50 text-purple-700 rounded-full text-xs font-medium">
                            {{ request('category') }}
                        </span>
                    @endif

                    @if(request('status'))
                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-green-50 text-green-700 rounded-full text-xs font-medium">
                            {{ ucfirst(request('status')) }}
                        </span>
                    @endif

                    <a 
                        href="{{ route('writer.news.index') }}"
                        class="inline-flex items-center gap-1 px-2 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-full text-xs font-medium transition-colors"
                    >
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Reset
                    </a>
                </div>
            @endif
        </form>


        {{-- ================= DESKTOP TABLE VIEW (XL+) ================= --}}
        <div class="hidden xl:block bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
            
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    
                    {{-- HEADER TABEL --}}
                    <thead class="bg-gradient-to-r from-gray-50 to-gray-100 border-b-2 border-gray-200">
                        <tr>
                            <th class="px-6 py-5 font-bold text-gray-700 uppercase tracking-wider text-xs text-center w-20">Aksi</th>
                            <th class="px-6 py-5 font-bold text-gray-700 uppercase tracking-wider text-xs">Judul</th>
                            <th class="px-6 py-5 font-bold text-gray-700 uppercase tracking-wider text-xs">Penulis</th>
                            <th class="px-6 py-5 font-bold text-gray-700 uppercase tracking-wider text-xs">Publikasi</th>
                            <th class="px-6 py-5 font-bold text-gray-700 uppercase tracking-wider text-xs text-center">Kategori</th>
                            <th class="px-6 py-5 font-bold text-gray-700 uppercase tracking-wider text-xs text-center">Tags</th> 
                            <th class="px-6 py-5 font-bold text-gray-700 uppercase tracking-wider text-xs text-center">Status</th>
                        </tr>
                    </thead>

                    {{-- BODY TABEL --}}
                    <tbody class="divide-y divide-gray-100">
                        
                        @forelse($news as $item)
                            <tr class="hover:bg-gradient-to-r hover:from-blue-50/30 hover:to-purple-50/30 transition-all duration-200">
                                
                                {{-- Aksi dengan 3 Dots Dropdown --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center">
                                        <div class="dropdown-container" x-data="{ 
                                            open: false,
                                            init() {
                                                this.$watch('open', value => {
                                                    if (value) {
                                                        this.$nextTick(() => {
                                                            const button = this.$refs.button;
                                                            const dropdown = this.$refs.dropdown;
                                                            const buttonRect = button.getBoundingClientRect();
                                                            
                                                            dropdown.style.left = buttonRect.left + 'px';
                                                            dropdown.style.top = (buttonRect.bottom + 8) + 'px';
                                                        });
                                                    }
                                                });
                                            }
                                        }">
                                            <button 
                                                x-ref="button"
                                                @click="open = !open" 
                                                @click.away="open = false" 
                                                class="p-2 hover:bg-gray-100 rounded-lg transition-colors"
                                            >
                                                <svg class="w-5 h-5 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/>
                                                </svg>
                                            </button>
                                            
                                            <div 
                                                x-show="open" 
                                                x-ref="dropdown"
                                                x-transition
                                                @click.away="open = false"
                                                class="dropdown-menu dropdown-menu-fixed w-48 bg-white rounded-xl shadow-2xl border border-gray-200 py-2"
                                                style="display: none;"
                                            >
                                                <a href="{{ route('news.show', $item['slug'] ?? $item['id']) }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 transition-colors">
                                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                    </svg>
                                                    <span class="font-medium">Lihat Detail</span>
                                                </a>
                                                
                                                <a href="{{ route('writer.news.edit', $item) }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-green-50 transition-colors">
                                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                    </svg>
                                                    <span class="font-medium">Edit Berita</span>
                                                </a>

                                                <button onclick="openDeleteModal('{{ $item->id }}', '{{ addslashes($item->title) }}')" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                    <span class="font-medium">Hapus Berita</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                
                                {{-- Judul --}}
                                <td class="px-6 py-4">
                                    <div>
                                        <p class="font-bold text-gray-900 text-base mb-1">{{ Str::limit($item->title, 60) }}</p>
                                    </div>
                                </td>

                                {{-- Penulis --}}
                                <td class="px-6 py-4">
                                    <span class="text-gray-700 font-medium">{{ $item->author->name ?? 'Unknown' }}</span>
                                </td>

                                {{-- Tanggal Publikasi --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <span class="text-gray-600 text-sm">{{ $item->publish_date ? \Carbon\Carbon::parse($item->publish_date)->format('d M Y') : '-' }}</span>
                                    </div>
                                </td>

                                {{-- Kategori --}}
                                <td class="px-6 py-4 text-center">
                                    @if($item->category)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg text-xs font-semibold shadow-sm">
                                            {{ $item->category->name }}
                                        </span>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>

                                {{-- Tags --}}
                                <td class="px-6 py-4">
                                    @if($item->tags && is_array($item->tags) && count($item->tags) > 0)
                                        <div class="flex flex-wrap gap-1.5 justify-center">
                                            @foreach(array_slice($item->tags, 0, 2) as $tag)
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-gray-100 text-gray-700 rounded-md text-xs font-medium">
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M17.707 9.293a1 1 0 010 1.414l-7 7a1 1 0 01-1.414 0l-7-7A.997.997 0 012 10V5a3 3 0 013-3h5c.256 0 .512.098.707.293l7 7zM5 6a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                                                    </svg>
                                                    {{ $tag }}
                                                </span>
                                            @endforeach
                                            @if(count($item->tags) > 2)
                                                <span class="inline-block px-2.5 py-1 bg-gray-200 text-gray-700 rounded-md text-xs font-semibold">+{{ count($item->tags) - 2 }}</span>
                                            @endif
                                        </div>
                                    @else
                                        <div class="text-center text-gray-400">-</div>
                                    @endif
                                </td>

                                {{-- Status --}}
                                <td class="px-6 py-4 text-center">
                                    @php
                                        $statusColors = [
                                            'draft' => 'bg-gradient-to-r from-yellow-400 to-orange-500',
                                            'published' => 'bg-gradient-to-r from-green-500 to-emerald-600',
                                        ];
                                        $statusIcons = [
                                            'draft' => '<svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>',
                                            'published' => '<svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 {{ $statusColors[$item->publish_status] ?? 'bg-gradient-to-r from-gray-400 to-gray-500' }} text-white rounded-lg text-xs font-semibold shadow-sm">
                                        {!! $statusIcons[$item->publish_status] ?? '' !!}
                                        {{ ucfirst($item->publish_status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-20 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="w-20 h-20 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mb-4 shadow-inner">
                                            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                                            </svg>
                                        </div>
                                        <p class="font-bold text-gray-600 text-lg mb-1">Belum ada berita</p>
                                        <p class="text-sm text-gray-500">Silakan klik tombol "Tambah Berita" untuk mulai menulis.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="px-6 py-4 border-t border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100 flex flex-col sm:flex-row justify-between items-center gap-4">
                <p class="text-sm text-gray-600 font-medium">
                    Menampilkan <span class="font-bold text-gray-900">{{ $news->firstItem() ?? 0 }}</span> - <span class="font-bold text-gray-900">{{ $news->lastItem() ?? 0 }}</span> dari <span class="font-bold text-gray-900">{{ $news->total() }}</span> entri
                </p>
                <div class="flex gap-1">
                    {{ $news->appends(request()->query())->links() }}
                </div>
            </div>

        </div>

        {{-- ================= MOBILE/TABLET/LAPTOP CARD VIEW ================= --}}
        <div class="xl:hidden bg-white rounded-xl shadow-xl border border-gray-100 overflow-hidden divide-y divide-gray-200">
            @forelse($news as $item)
                <div class="hover:bg-gray-50 transition-colors">
                    
                    {{-- Card Header --}}
                    <div class="p-4 border-b border-gray-100">
                        <h3 class="font-bold text-gray-900 text-base mb-1 line-clamp-2">{{ $item->title }}</h3>
                        @if($item->desc)
                            <p class="text-xs text-gray-500 line-clamp-2">{{ $item->desc }}</p>
                        @endif
                    </div>

                    {{-- Card Body --}}
                    <div class="p-4 space-y-3">
                        
                        {{-- Info Grid --}}
                        <div class="grid grid-cols-2 gap-3 text-sm">
                            <div>
                                <span class="text-xs text-gray-500 block mb-1">Penulis</span>
                                <span class="font-medium text-gray-900">{{ $item->author->name ?? 'Unknown' }}</span>
                            </div>
                            <div>
                                <span class="text-xs text-gray-500 block mb-1">Publikasi</span>
                                <span class="font-medium text-gray-900">{{ $item->publish_date ? \Carbon\Carbon::parse($item->publish_date)->format('d M Y') : '-' }}</span>
                            </div>
                        </div>

                        {{-- Badges --}}
                        <div class="flex flex-wrap gap-2">
                            @if($item->category)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg text-xs font-semibold">
                                    {{ $item->category->name }}
                                </span>
                            @endif

                            @php
                                $statusColors = [
                                    'draft' => 'bg-gradient-to-r from-yellow-400 to-orange-500',
                                    'pending' => 'bg-gradient-to-r from-orange-400 to-amber-500',
                                    'published' => 'bg-gradient-to-r from-green-500 to-emerald-600',
                                    'rejected' => 'bg-gradient-to-r from-red-500 to-rose-600',
                                ];
                            @endphp
                            
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 {{ $statusColors[$item->publish_status] ?? 'bg-gradient-to-r from-gray-400 to-gray-500' }} text-white rounded-lg text-xs font-semibold">
                                @if($item->publish_status === 'published')
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                @elseif($item->publish_status === 'draft')
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                    </svg>
                                @elseif($item->publish_status === 'pending')
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                    </svg>
                                @endif
                                {{ ucfirst($item->publish_status) }}
                            </span>
                        </div>

                    </div>

                    {{-- Action Buttons --}}
                    <div class="grid grid-cols-3 gap-0 border-t border-gray-100">
                        {{-- Lihat --}}
                        <a href="{{ route('writer.news.show', $item) }}" class="flex flex-col items-center justify-center gap-1 px-4 py-3 text-blue-600 hover:bg-blue-50 transition-colors border-r border-gray-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <span class="text-xs font-medium">Lihat</span>
                        </a>
                        
                        {{-- Edit --}}
                        <a href="{{ route('writer.news.edit', $item) }}" class="flex flex-col items-center justify-center gap-1 px-4 py-3 text-green-600 hover:bg-green-50 transition-colors border-r border-gray-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            <span class="text-xs font-medium">Edit</span>
                        </a>
                        
                        {{-- Publish/Unpublish Actions (Mobile) --}}
                        @if(auth()->user()->role === 'admin' || auth()->user()->isSuperAdmin())
                            @if($item->publish_status === 'draft')
                                <form action="{{ route('admin.news.publish', $item) }}" method="POST" class="flex flex-col items-center justify-center gap-1 px-4 py-3 text-green-600 hover:bg-green-50 transition-colors border-r border-gray-100">
                                    @csrf
                                    @method('POST')
                                    <button type="submit" 
                                            onclick="return confirm('Publikasikan berita ini?')"
                                            class="flex flex-col items-center justify-center gap-1">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        <span class="text-xs font-medium">Publikasi</span>
                                    </button>
                                </form>
                            @elseif($item->publish_status === 'published')
                                    <form action="{{ route('admin.news.unpublish', $item) }}" method="POST" class="flex flex-col items-center justify-center gap-1 px-4 py-3 text-yellow-600 hover:bg-yellow-50 transition-colors border-r border-gray-100">
                                    @csrf
                                    @method('POST')
                                    <button type="submit" 
                                            onclick="return confirm('Batalkan publikasi berita ini?')"
                                            class="flex flex-col items-center justify-center gap-1">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                        </svg>
                                        <span class="text-xs font-medium">Batalkan</span>
                                    </button>
                                </form>
                            @else
                                {{-- Untuk status selain draft dan published, tampilkan tombol hapus --}}
                                <button onclick="openDeleteModal('{{ $item->id }}', '{{ addslashes($item->title) }}')" class="flex flex-col items-center justify-center gap-1 px-4 py-3 text-red-600 hover:bg-red-50 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    <span class="text-xs font-medium">Hapus</span>
                                </button>
                            @endif
                        @else
                            {{-- Untuk non-writer (jika ada writer) --}}
                            <button onclick="openDeleteModal('{{ $item->id }}', '{{ addslashes($item->title) }}')" class="flex flex-col items-center justify-center gap-1 px-4 py-3 text-red-600 hover:bg-red-50 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                <span class="text-xs font-medium">Hapus</span>
                            </button>
                        @endif
                    </div>

                </div>
            @empty
                <div class="p-8">
                    <div class="flex flex-col items-center justify-center">
                        <div class="w-20 h-20 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mb-3">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                            </svg>
                        </div>
                        <p class="font-bold text-gray-600 mb-1">Belum ada berita</p>
                        <p class="text-sm text-gray-500 text-center">Silakan klik tombol "Tambah Berita"</p>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- PAGINATION Mobile/Tablet/Laptop --}}
        @if($news->total() > 0)
            <div class="xl:hidden mt-4">
                <p class="text-sm text-gray-600 text-center mb-3">
                    Menampilkan <span class="font-bold">{{ $news->firstItem() ?? 0 }}</span> - <span class="font-bold">{{ $news->lastItem() ?? 0 }}</span> dari <span class="font-bold">{{ $news->total() }}</span>
                </p>
                <div class="flex justify-center">
                    {{ $news->appends(request()->query())->links() }}
                </div>
            </div>
        @endif


    {{-- Delete Modal --}}
    <div id="deleteModal" class="modal-overlay hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="modal-content bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden">
            <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-5">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-white/20 backdrop-blur rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white">Konfirmasi Hapus</h3>
                        <p class="text-red-100 text-sm mt-0.5">Tindakan ini tidak dapat dibatalkan</p>
                    </div>
                </div>
            </div>

            <div class="px-6 py-6">
                <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-4">
                    <p class="text-gray-700 text-sm mb-3">Anda yakin ingin menghapus berita ini?</p>
                    <div class="bg-white rounded-lg p-3 border border-red-200">
                        <p class="text-xs text-gray-500 mb-1">Judul Berita:</p>
                        <p id="deleteNewsTitle" class="font-bold text-gray-900 text-sm"></p>
                    </div>
                </div>
                <p class="text-sm text-gray-600 flex items-start gap-2">
                    <svg class="w-5 h-5 text-yellow-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span>Data yang dihapus tidak dapat dikembalikan lagi.</span>
                </p>
            </div>

            <div class="px-6 py-4 bg-gray-50 flex gap-3 justify-end">
                <button onclick="closeDeleteModal()" class="px-5 py-2.5 bg-white border-2 border-gray-300 rounded-xl text-gray-700 font-semibold hover:bg-gray-50 transition-all">
                    Batal
                </button>
                <form id="deleteForm" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-red-500 to-red-600 rounded-xl text-white font-semibold hover:from-red-600 hover:to-red-700 transition-all shadow-lg hover:shadow-xl">
                        Ya, Hapus Berita
                    </button>
                </form>
            </div>
        </div>
    </div>

<style>
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .dropdown-menu {
        animation: slideDown 0.2s ease-out;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .modal-overlay {
        animation: fadeIn 0.2s ease-out;
    }

    .modal-content {
        animation: slideDown 0.3s ease-out;
    }

    /* Tambahkan untuk mencegah pergeseran layout */
    body {
        overflow-x: hidden;
    }

    /* Perbaikan untuk dropdown */
    .dropdown-container {
        position: relative;
    }

    .dropdown-menu-fixed {
        position: fixed;
        z-index: 9999;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<script>
    // Sort Toggle Function
    function toggleSort() {
        const sortInput = document.getElementById('sortInput');
        const currentSort = sortInput.value;
        sortInput.value = currentSort === 'asc' ? 'desc' : 'asc';
        document.getElementById('filterForm').submit();
    }

    // Delete Modal Functions
    function openDeleteModal(newsId, newsTitle) {
        document.getElementById('deleteModal').classList.remove('hidden');
        document.getElementById('deleteNewsTitle').textContent = newsTitle;
        document.getElementById('deleteForm').action = `/writer/news/${newsId}`;
        document.body.style.overflow = 'hidden';
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeDeleteModal();
    });

    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) closeDeleteModal();
    });
</script>

@endsection