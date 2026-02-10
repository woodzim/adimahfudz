@extends('layouts.writer')

@section('content')
    <div class="mb-6">
        {{-- Header Section --}}
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Kelola Kategori</h1>
                <p class="text-gray-600 mt-2">Kelola kategori untuk Berita dan Galeri</p>
            </div>
            <a href="{{ route('writer.categories.create') }}" 
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 md:py-3 bg-[#100C2A] hover:bg-gray-900 rounded-lg text-white text-sm font-semibold transition-all shadow-md hover:shadow-lg w-full sm:w-auto">
                <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Kategori
            </a>
        </div>
    </div>

    {{-- Success Notification --}}
    @if(session('success'))
        <x-notification type="success" :message="session('success')" :duration="4000" />
    @endif

    {{-- Error Notification --}}
    @if(session('error'))
        <x-notification type="error" :message="session('error')" :duration="5000" />
    @endif

    {{-- Main Content Card --}}
    <div class="bg-white rounded-xl shadow p-6 mb-8">
        {{-- Mobile Card View --}}
        <div class="block sm:hidden divide-y divide-gray-200">
            @forelse($categories as $category)
                <div class="py-4">
                    <div class="flex justify-between items-start mb-3">
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900 mb-1">{{ $category->name }}</h3>
                            <p class="text-sm text-gray-500">{{ $category->slug }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ $category->created_at->format('d M Y') }}</p>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('writer.categories.edit', $category) }}" 
                           class="flex-1 text-center bg-blue-50 text-blue-600 px-4 py-2 rounded-lg hover:bg-blue-100 transition-colors text-sm font-medium">
                            Edit
                        </a>
                        <button type="button"
                                onclick="openDeleteModal({{ $category->id }}, '{{ $category->name }}')"
                                class="flex-1 bg-red-50 text-red-600 px-4 py-2 rounded-lg hover:bg-red-100 transition-colors text-sm font-medium">
                            Hapus
                        </button>
                    </div>
                </div>
            @empty
                <div class="py-8 text-center">
                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                    <p class="text-gray-500">Belum ada kategori yang ditambahkan.</p>
                </div>
            @endforelse
        </div>

        {{-- Desktop Table View --}}
        <div class="hidden sm:block">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left py-4 px-6 text-gray-600 font-semibold text-sm">Nama Kategori</th>
                        <th class="text-left py-4 px-6 text-gray-600 font-semibold text-sm">Slug</th>
                        <th class="text-left py-4 px-6 text-gray-600 font-semibold text-sm">Tanggal Dibuat</th>
                        <th class="text-left py-4 px-6 text-gray-600 font-semibold text-sm">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($categories as $category)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-6">
                                <span class="font-medium text-gray-900">{{ $category->name }}</span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="text-gray-600 text-sm font-mono bg-gray-100 px-2 py-1 rounded">{{ $category->slug }}</span>
                            </td>
                            <td class="py-4 px-6 text-gray-600 text-sm">
                                {{ $category->created_at->format('d M Y') }}
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex gap-3">
                                    <a href="{{ route('writer.categories.edit', $category) }}" 
                                       class="inline-flex items-center text-blue-600 hover:text-blue-700 transition-colors font-medium text-sm">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Edit
                                    </a>
                                    <button type="button"
                                            onclick="openDeleteModal({{ $category->id }}, '{{ $category->name }}')"
                                            class="inline-flex items-center text-red-600 hover:text-red-700 transition-colors font-medium text-sm">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center">
                                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                </svg>
                                <p class="text-gray-500 text-sm">Belum ada kategori yang ditambahkan.</p>
                                <a href="{{ route('writer.categories.create') }}" 
                                   class="inline-block mt-4 text-p300 hover:text-p400 font-medium text-sm">
                                    Tambah kategori pertama →
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Pagination --}}
        @if($categories->hasPages())
            <div class="pt-6 border-t border-gray-200 mt-6">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
@endsection

@push('modals')
    {{-- Delete Confirmation Modal --}}
    <div id="deleteModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4" onclick="closeDeleteModal(event)">
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full transform transition-all" onclick="event.stopPropagation()">
            {{-- Modal Header --}}
            <div class="flex items-start justify-between p-6 border-b border-gray-200">
                <div class="flex items-center gap-3">
                    <div class="flex-shrink-0 w-12 h-12 rounded-full bg-red-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Konfirmasi Hapus</h3>
                        <p class="text-sm text-gray-500 mt-0.5">Tindakan ini tidak dapat dibatalkan</p>
                    </div>
                </div>
                <button type="button" onclick="closeDeleteModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Modal Body --}}
            <div class="p-6">
                <p class="text-gray-700 mb-2">Apakah Anda yakin ingin menghapus kategori:</p>
                <p class="font-bold text-gray-900 text-lg" id="categoryNameToDelete"></p>
                <div class="mt-4 bg-amber-50 border border-amber-200 rounded-lg p-3">
                    <p class="text-sm text-amber-800">
                        <span class="font-semibold">Perhatian:</span> Semua berita dan galeri yang menggunakan kategori ini akan terpengaruh.
                    </p>
                </div>
            </div>

            {{-- Modal Footer --}}
            <div class="flex gap-3 p-6 border-t border-gray-200 bg-gray-50 rounded-b-xl">
                <button type="button" 
                        onclick="closeDeleteModal()"
                        class="flex-1 bg-white border border-gray-300 text-gray-700 px-4 py-2.5 rounded-lg hover:bg-gray-50 transition-colors font-medium">
                    Batal
                </button>
                <form id="deleteForm" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full bg-red-600 text-white px-4 py-2.5 rounded-lg hover:bg-red-700 transition-colors font-medium">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
@endpush

@push('styles')
    <style>
        @keyframes modalFadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        
        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: scale(0.95) translateY(-20px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }
        
        #deleteModal:not(.hidden) {
            animation: modalFadeIn 0.2s ease-out;
        }
        
        #deleteModal:not(.hidden) > div {
            animation: modalSlideIn 0.3s ease-out;
        }
    </style>
@endpush

@push('scripts')
    <script>
        function openDeleteModal(categoryId, categoryName) {
            const modal = document.getElementById('deleteModal');
            const form = document.getElementById('deleteForm');
            const nameElement = document.getElementById('categoryNameToDelete');
            
            // Set form action
            form.action = `/writer/categories/${categoryId}`;
            
            // Set category name
            nameElement.textContent = categoryName;
            
            // Show modal
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        
        function closeDeleteModal(event) {
            if (event && event.target !== event.currentTarget) {
                return;
            }
            
            const modal = document.getElementById('deleteModal');
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
        
        // Close modal with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeDeleteModal();
            }
        });
    </script>
@endpush