<div class="flex flex-col items-center justify-center py-12 sm:py-16">
    <svg class="w-16 h-16 sm:w-24 sm:h-24 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
    </svg>
    
    @if(request()->has('search') || request()->has('category'))
        <h3 class="text-lg sm:text-xl font-semibold text-gray-700 mb-2">Pencarian tidak ditemukan</h3>
        <p class="text-sm sm:text-base text-gray-500 text-center max-w-md">
            Tidak ada berita yang cocok dengan kriteria pencarian Anda. 
            Coba gunakan kata kunci lain atau hapus filter.
        </p>
        <button type="button" 
                onclick="window.location.href='{{ route('news.index') }}'"
                class="mt-4 px-4 py-2 sm:px-6 sm:py-2.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-sm sm:text-base">
            Lihat Semua Berita
        </button>
    @else
        <h3 class="text-lg sm:text-xl font-semibold text-gray-700 mb-2">Tidak ada berita tersedia</h3>
        <p class="text-sm sm:text-base text-gray-500 text-center max-w-md">
            Belum ada berita yang tersedia saat ini. 
            Silakan kembali lagi nanti untuk melihat berita terbaru.
        </p>
    @endif
</div>  