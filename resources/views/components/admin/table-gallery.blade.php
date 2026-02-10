<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            
            {{-- HEADER TABEL --}}
            <thead class="bg-white border-b border-gray-100 text-gray-600">
                <tr>
                    <th class="px-6 py-4 font-bold w-16 text-center">Aksi</th>
                    <th class="px-6 py-4 font-bold">Thumbnail</th>
                    <th class="px-6 py-4 font-bold">Judul & Detail</th>
                    <th class="px-6 py-4 font-bold text-center">Kategori</th>
                    <th class="px-6 py-4 font-bold">Tags</th>
                    <th class="px-6 py-4 font-bold text-center">Jumlah Foto</th>
                    <th class="px-6 py-4 font-bold text-right">Tanggal Unggah</th>
                </tr>
            </thead>

            {{-- BODY TABEL (KOSONG) --}}
            <tbody class="divide-y divide-gray-50">
                
                {{-- EMPTY STATE --}}
                <tr>
                    {{-- colspan="7" karena ada 7 kolom di header --}}
                    <td colspan="7" class="px-6 py-20 text-center text-gray-400">
                        <div class="flex flex-col items-center justify-center">
                            {{-- Icon Gambar --}}
                            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-3">
                                <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <p class="font-medium">Belum ada dokumentasi yang ditambahkan.</p>
                            <p class="text-xs mt-1">Silakan klik tombol "Tambah Baru" untuk mengupload foto kegiatan.</p>
                        </div>
                    </td>
                </tr>

            </tbody>
        </table>
    </div>

    {{-- PAGINATION (DISABLED / STATIS) --}}
    <div class="px-6 py-4 border-t border-gray-100 bg-white flex justify-between items-center opacity-50 pointer-events-none">
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <span>Tampilkan</span>
            <select class="border border-gray-300 rounded px-2 py-1 focus:outline-none bg-gray-100" disabled>
                <option>5</option>
            </select>
            <span>per halaman</span>
        </div>
        
        <div class="flex gap-1">
            <button class="w-8 h-8 flex items-center justify-center rounded bg-gray-200 text-gray-400 text-sm font-bold" disabled>1</button>
        </div>
    </div>

</div>