{{-- resources\views\components\landing\regulations\list.blade.php --}}

@props(['regulations'])

<section 
    class="w-full bg-gradient-to-b from-slate-50 to-white pt-12 sm:pt-28 lg:pt-32 xl:pt-24 pb-12 sm:pb-16 lg:pb-20 px-4 sm:px-6 md:px-8 lg:px-12 xl:px-20 2xl:px-16" 
    x-data="{ search: '', animateList: false }"
    x-init="setTimeout(() => animateList = true, 200)"
>
    <div class="max-w-[1920px] mx-auto">
        
        {{-- Header Section with Animation --}}
        <div 
            class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 sm:mb-10 lg:mb-12 gap-6"
            x-show="animateList"
            x-transition:enter="transition ease-out duration-700 delay-300"
            x-transition:enter-start="opacity-0 -translate-y-8"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-cloak
        >
            <div class="w-full md:w-auto">
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 mb-2">Daftar Regulasi</h2>
                <p class="text-gray-600 text-sm sm:text-base">Jelajahi koleksi peraturan dan regulasi di DEPALINDO</p>
            </div>
            
            {{-- Search Bar --}}
            <div class="relative w-full md:w-96 group">
                <input 
                    type="text" 
                    x-model="search"
                    placeholder="Cari judul, nomor, tahun, atau tentang..." 
                    class="w-full pl-12 pr-10 py-3.5 rounded-xl border-2 border-gray-200 focus:border-p300 focus:ring-4 focus:ring-p300/10 outline-none transition-all shadow-sm bg-white text-base sm:text-base hover:border-gray-300"
                >
                
                <svg class="w-5 h-5 text-gray-400 absolute left-4 top-1/2 -translate-y-1/2 group-focus-within:text-p300 transition-colors pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>

                <button 
                    x-show="search.length > 0" 
                    @click="search = ''"
                    class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-red-500 transition-colors"
                    x-cloak
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Regulations List with Animation --}}
        <div 
            class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden"
            x-show="animateList"
            x-transition:enter="transition ease-out duration-700 delay-500"
            x-transition:enter-start="opacity-0 translate-y-8"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-cloak
        >
            @forelse($regulations as $index => $reg)
                <div 
                    data-regulation-card
                    class="group p-5 sm:p-6 hover:bg-slate-50 transition-all duration-300 relative {{ $index !== count($regulations) - 1 ? 'border-b border-gray-100' : '' }}"
                    x-show="search === '' || '{{ strtolower($reg['title'] . ' ' . $reg['type'] . ' ' . $reg['number'] . ' ' . $reg['year'] . ' ' . $reg['date'] . ' ' . ($reg['tentang'] ?? '')) }}'.includes(search.toLowerCase())"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                >
                    {{-- Left Border Accent --}}
                    <div class="absolute left-0 top-0 bottom-0 w-1 bg-p300 opacity-0 group-hover:opacity-100 transition-opacity"></div>

                    {{-- Card Container: Flex Column di Mobile, Row di Desktop --}}
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 sm:gap-6">
                        
                        {{-- Content Section --}}
                        <div class="flex-grow min-w-0">
                            {{-- Meta Info --}}
                            <div class="flex flex-wrap items-center gap-2 mb-2 sm:mb-3">
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-500 bg-gray-100 px-2 py-1 rounded-md">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    {{ $reg['date'] }}
                                </span>
                            </div>

                            {{-- Title --}}
                            <a href="{{ route('regulations.detail', $reg['slug']) }}" class="block group/title">
                                <h3 class="text-base sm:text-lg font-bold text-gray-900 leading-snug group-hover/title:text-p300 transition-colors line-clamp-2 mb-2">
                                    {{ $reg['title'] }}
                                </h3>
                            </a>

                            {{-- TENTANG --}}
                            @if(isset($reg['tentang']))
                                <div class="mb-1 sm:mb-3">
                                    <div class="flex items-start gap-2">
                                        <svg class="w-4 h-4 text-p300 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        <p class="text-sm text-gray-700 leading-relaxed line-clamp-2 sm:line-clamp-2">
                                            {{ $reg['tentang'] }}
                                        </p>
                                    </div>
                                </div>
                            @endif
                        </div>

                        {{-- Action Icons: Self-end di mobile agar di kanan bawah --}}
                        <div class="flex items-center gap-2 flex-shrink-0 self-end sm:self-auto pt-2 sm:pt-0 border-t sm:border-t-0 border-gray-100 w-full sm:w-auto justify-end sm:justify-start">
                            <a 
                                href="{{ route('regulations.detail', $reg['slug']) }}" 
                                class="w-10 h-10 flex items-center justify-center bg-p300 text-white rounded-xl hover:bg-p400 transition-all shadow-md shadow-p300/20 hover:shadow-lg hover:-translate-y-0.5"
                                title="Lihat Detail"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </a>
                            
                            <a 
                                href="{{ asset('files/' . $reg['file']) }}" 
                                download 
                                class="w-10 h-10 flex items-center justify-center bg-white text-gray-700 border-2 border-gray-200 rounded-xl hover:bg-gray-50 hover:border-gray-300 transition-all hover:-translate-y-0.5"
                                title="Unduh PDF"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-20">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gray-100 mb-4">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Belum Ada Regulasi</h3>
                    <p class="text-gray-500">Regulasi akan ditampilkan di sini setelah tersedia.</p>
                </div>
            @endforelse
        </div>

        {{-- No Results Message (Alpine Logic) --}}
        <div 
            class="text-center py-20 bg-white rounded-2xl shadow-md border border-gray-100 hidden" 
            x-show="search.length > 0 && document.querySelectorAll('[data-regulation-card][style*=\'display: none\']').length === {{ count($regulations) }}"
            x-transition
        >
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gray-100 mb-4">
                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Tidak Ditemukan</h3>
            <p class="text-gray-500 mb-4">Tidak ada regulasi yang sesuai dengan pencarian "<span x-text="search" class="font-semibold text-gray-700"></span>"</p>
            <button 
                @click="search = ''"
                class="inline-flex items-center gap-2 px-6 py-3 bg-p300 text-white font-bold rounded-xl hover:bg-p400 transition-all shadow-md"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                Hapus Pencarian
            </button>
        </div>
    </div>
</section>