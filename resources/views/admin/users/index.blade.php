@extends('layouts.admin')

@section('title', 'Kelola Pengguna')

@section('content')
    {{-- ================= HEADER ================= --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Kelola Pengguna</h1>
        <p class="text-gray-600 mt-2">Kelola semua pengguna dalam sistem</p>
    </div>

    {{-- ================= STATS CARDS ================= --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 md:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm mb-1">Total Pengguna</p>
                    <p class="text-2xl font-bold text-gray-900" id="total-users">{{ $users->count() + 1 }}</p>
                </div>
                <div class="p-3 rounded-xl bg-blue-50">
                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9.201a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0z"/>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 md:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm mb-1">Total Admin</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $users->where('role', 'admin')->count() }}</p>
                </div>
                <div class="p-3 rounded-xl bg-purple-50">
                    <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 md:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm mb-1">Total Writer</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $users->where('role', 'writer')->count() }}</p>
                </div>
                <div class="p-3 rounded-xl bg-green-50">
                    <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= FILTERS & SEARCH ================= --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 md:p-6 mb-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">Daftar Pengguna</h2>
                <p class="text-sm text-gray-500 mt-1">Terdiri dari admin dan writer</p>
            </div>
            
            {{-- Tombol Tambah Pengguna --}}
            @if(Auth::user()->isSuperAdmin() || Auth::user()->role === 'admin')
            <a href="{{ route('admin.users.create') }}" 
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 md:py-3 bg-[#100C2A] hover:bg-gray-900 rounded-lg text-white text-sm font-semibold transition-all shadow-md hover:shadow-lg w-full sm:w-auto">
                <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Pengguna
            </a>
            @endif
        </div>

        {{-- Search Bar --}}
        <div class="relative">
            <input 
                type="text" 
                id="searchInput"
                placeholder="Cari berdasarkan nama atau email..." 
                class="w-full pl-10 pr-4 py-2.5 md:py-3 rounded-lg border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all outline-none text-sm"
            >
            <svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>
    </div>

    {{-- ================= DESKTOP TABLE VIEW (XL+) ================= --}}
    <div class="hidden xl:block bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
        
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100 border-b-2 border-gray-200">
                    <tr>
                        <th class="px-6 py-5 font-bold text-gray-700 uppercase tracking-wider text-xs">Pengguna</th>
                        <th class="px-6 py-5 font-bold text-gray-700 uppercase tracking-wider text-xs">Email</th>
                        <th class="px-6 py-5 font-bold text-gray-700 uppercase tracking-wider text-xs text-center">Role</th>
                        <th class="px-6 py-5 font-bold text-gray-700 uppercase tracking-wider text-xs text-center">Status</th>
                        <th class="px-6 py-5 font-bold text-gray-700 uppercase tracking-wider text-xs text-center w-24">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100" id="userTableBody">
                    
                    @forelse($users as $user)
                        <tr class="hover:bg-gradient-to-r hover:from-blue-50/30 hover:to-purple-50/30 transition-all duration-200 user-row" 
                            data-name="{{ strtolower($user->name) }}" 
                            data-email="{{ strtolower($user->email) }}"
                            data-role="{{ strtolower($user->is_superadmin ? 'super admin' : $user->role) }}">
                            
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-blue-100 to-purple-100 flex items-center justify-center flex-shrink-0">
                                        <span class="font-bold text-gray-800">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-medium text-gray-900">{{ $user->name }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <span class="text-gray-700">{{ $user->email }}</span>
                            </td>

                            <td class="px-6 py-4 text-center">
                                @if($user->is_superadmin)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-lg text-xs font-semibold shadow-sm">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                                        </svg>
                                        Super Admin
                                    </span>
                                @elseif($user->role === 'admin')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg text-xs font-semibold shadow-sm">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                        </svg>
                                        Admin
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-lg text-xs font-semibold shadow-sm">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Writer
                                    </span>
                                @endif
                            </td>

                            {{-- Status --}}
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-lg text-xs font-semibold shadow-sm">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Aktif
                                </span>
                            </td>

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
                                            {{-- Aksi Edit & Delete --}}
                                            @if(Auth::user()->isSuperAdmin() || (Auth::user()->role === 'admin' && $user->role === 'writer'))
                                                <!-- Edit Button -->
                                                <a href="{{ route('admin.users.edit', $user) }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 transition-colors">
                                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                    </svg>
                                                    <span class="font-medium">Edit Pengguna</span>
                                                </a>
                                                
                                                {{-- DELETE ACTION --}}
                                                <div class="border-t border-gray-100 my-1"></div>
                                                
                                                <button onclick="openDeleteModal('{{ $user->id }}', '{{ addslashes($user->name) }}')" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                    <span class="font-medium">Hapus Pengguna</span>
                                                </button>
                                            @else
                                                <div class="px-4 py-2.5 text-sm text-gray-500 text-center">
                                                    Tidak tersedia
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-20 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-20 h-20 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mb-4 shadow-inner">
                                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9.201a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0z"/>
                                        </svg>
                                    </div>
                                    <p class="font-bold text-gray-600 text-lg mb-1">Belum ada pengguna</p>
                                    <p class="text-sm text-gray-500">Tambahkan pengguna untuk mulai mengelola</p>
                                    @if(Auth::user()->is_superadmin || Auth::user()->role === 'admin')
                                    <a href="{{ route('admin.users.create') }}" class="mt-4 inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 rounded-lg text-white text-sm font-semibold transition-all shadow-md hover:shadow-lg">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                        Tambah Pengguna
                                    </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($users->count() > 0)
            <div class="px-6 py-4 border-t border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100 flex flex-col sm:flex-row justify-between items-center gap-4">
                <p class="text-sm text-gray-600 font-medium">
                    Menampilkan <span class="font-bold text-gray-900">{{ $users->firstItem() ?? 0 }}</span> - <span class="font-bold text-gray-900">{{ $users->lastItem() ?? 0 }}</span> dari <span class="font-bold text-gray-900">{{ $users->total() }}</span> entri
                </p>
                <div class="flex gap-1">
                    {{ $users->appends(request()->query())->links() }}
                </div>
            </div>
            @endif

            {{-- Dengan ini (untuk Collection tanpa pagination): --}}
            {{-- PAGINATION INFO --}}
            @if($users->count() > 0)
            <div class="px-6 py-4 border-t border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
                <p class="text-sm text-gray-600 font-medium text-center">
                    Menampilkan <span class="font-bold text-gray-900">{{ $users->count() }}</span> pengguna
                </p>
            </div>
        @endif

    </div>

    {{-- ================= MOBILE/TABLET/LAPTOP CARD VIEW ================= --}}
    <div class="xl:hidden bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden divide-y divide-gray-200">
        @forelse($users as $user)
            <div class="hover:bg-gray-50 transition-colors">
                
                {{-- Card Header --}}
                <div class="p-4 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-blue-100 to-purple-100 flex items-center justify-center flex-shrink-0">
                            <span class="font-bold text-gray-800 text-lg">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-bold text-gray-900 text-base mb-1">{{ $user->name }}</h3>
                            <p class="text-xs text-gray-500 truncate">{{ $user->email }}</p>
                        </div>
                    </div>
                </div>

                {{-- Card Body --}}
                <div class="p-4 space-y-3">
                    
                    {{-- Info Grid --}}
                    <div class="grid grid-cols-2 gap-3 text-sm">
                        <div>
                            <span class="text-xs text-gray-500 block mb-1">Role</span>
                            @if($user->is_superadmin)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-lg text-xs font-semibold">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                                    </svg>
                                    Super Admin
                                </span>
                            @elseif($user->role === 'admin')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg text-xs font-semibold">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                    </svg>
                                    Admin
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-lg text-xs font-semibold">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    Writer
                                </span>
                            @endif
                        </div>
                        <div>
                            <span class="text-xs text-gray-500 block mb-1">Status</span>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-lg text-xs font-semibold">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                Aktif
                            </span>
                        </div>
                    </div>

                </div>

                {{-- Action Buttons --}}
                <div class="grid grid-cols-2 gap-0 border-t border-gray-100">
                    {{-- Edit --}}
                    @if(Auth::user()->isSuperAdmin() || (Auth::user()->role === 'admin' && $user->role === 'writer'))
                        <a href="{{ route('admin.users.edit', $user) }}" class="flex flex-col items-center justify-center gap-1 px-4 py-3 text-green-600 hover:bg-green-50 transition-colors border-r border-gray-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            <span class="text-xs font-medium">Edit</span>
                        </a>
                    @else
                        <div class="flex flex-col items-center justify-center gap-1 px-4 py-3 text-gray-400 border-r border-gray-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            <span class="text-xs font-medium">Edit</span>
                        </div>
                    @endif
                    
                    {{-- Hapus --}}
                    @if(Auth::user()->isSuperAdmin() || (Auth::user()->role === 'admin' && $user->role === 'writer'))
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')"
                                    class="w-full flex flex-col items-center justify-center gap-1 px-4 py-3 text-red-600 hover:bg-red-50 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                <span class="text-xs font-medium">Hapus</span>
                            </button>
                        </form>
                    @else
                        <div class="flex flex-col items-center justify-center gap-1 px-4 py-3 text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            <span class="text-xs font-medium">Hapus</span>
                        </div>
                    @endif
                </div>

            </div>
        @empty
            <div class="p-8">
                <div class="flex flex-col items-center justify-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mb-3">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9.201a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0z"/>
                        </svg>
                    </div>
                    <p class="font-bold text-gray-600 mb-1">Belum ada pengguna</p>
                    <p class="text-sm text-gray-500 text-center">Tambahkan pengguna untuk mulai mengelola</p>
                    @if(Auth::user()->is_superadmin || Auth::user()->role === 'admin')
                    <a href="{{ route('admin.users.create') }}" class="mt-4 inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 rounded-lg text-white text-sm font-semibold transition-all shadow-md hover:shadow-lg">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Pengguna
                    </a>
                    @endif
                </div>
            </div>
        @endforelse
    </div>

    {{-- PAGINATION Mobile/Tablet/Laptop --}}
    @if($users->count() > 0)
        <div class="xl:hidden mt-4">
            <p class="text-xs text-gray-600 text-center mb-3">
                Menampilkan <span class="font-bold">{{ $users->count() }}</span> pengguna
            </p>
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
                    <p class="text-gray-700 text-sm mb-3">Anda yakin ingin menghapus pengguna ini?</p>
                    <div class="bg-white rounded-lg p-3 border border-red-200">
                        <p class="text-xs text-gray-500 mb-1">Nama Pengguna:</p>
                        <p id="deleteUserName" class="font-bold text-gray-900 text-sm"></p>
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
                        Ya, Hapus Pengguna
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- ================= PASSWORD RESET REQUESTS SECTION ================= --}}
    <div class="mt-12 pt-8 border-t border-gray-200">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-2">Permintaan Reset Password</h2>
        <p class="text-sm text-gray-500 mb-6">Kelola permintaan reset password dari pengguna</p>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div id="passwordResetSection" class="p-6">
                <div class="text-center py-8">
                    <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <p class="text-gray-500">Memuat permintaan reset password...</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal: Handle Password Reset Request --}}
    <div id="resetRequestModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full overflow-hidden max-h-96 overflow-y-auto">
            
            {{-- Header --}}
            <div class="sticky top-0 bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-5 flex items-center justify-between">
                <h3 class="text-xl font-bold text-white">Kelola Permintaan Reset Password</h3>
                <button onclick="closeResetRequestModal()" class="text-white hover:bg-white/20 p-2 rounded-lg transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Content --}}
            <div class="p-6 space-y-4">
                <div id="resetRequestInfo"></div>

                {{-- Action Buttons --}}
                <div class="flex gap-3 mt-6">
                    <button 
                        type="button"
                        onclick="sendResetPasswordForm(event)" 
                        class="flex-1 px-4 py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg transition"
                    >
                        Kirim Form Reset
                    </button>
                    <button 
                        type="button"
                        onclick="rejectRequest(event)" 
                        class="flex-1 px-4 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg transition"
                    >
                        Tolak
                    </button>
                </div>

                {{-- Inline Reset Password Form --}}
                <div id="inlineResetForm" class="hidden border-t pt-4">
                    <h4 class="font-semibold text-gray-900 mb-4">Reset Password Secara Langsung</h4>
                    <form onsubmit="submitDirectReset(event)" class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input 
                                type="email" 
                                id="resetEmail"
                                readonly
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50"
                            >
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                            <input 
                                type="password" 
                                id="newPassword"
                                required
                                placeholder="Masukkan password baru"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                            >
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                            <input 
                                type="password" 
                                id="confirmPassword"
                                required
                                placeholder="Konfirmasi password baru"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                            >
                        </div>
                        <button 
                            type="submit"
                            class="w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition"
                        >
                            Reset Password
                        </button>
                    </form>
                </div>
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
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const userRows = document.querySelectorAll('.user-row');
        const noResults = document.getElementById('noResults');
        
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            
            userRows.forEach(row => {
                const name = row.dataset.name;
                const email = row.dataset.email;
                const role = row.dataset.role;
                
                // Check if search term matches name, email, or role
                const matches = name.includes(searchTerm) || 
                            email.includes(searchTerm) || 
                            role.includes(searchTerm);
                
                if (matches) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
        
        // Add clear button functionality (optional enhancement)
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                this.value = '';
                this.dispatchEvent(new Event('input'));
                this.blur();
            }
        });
    });

    // Delete Modal Functions
    function openDeleteModal(userId, userName) {
        document.getElementById('deleteModal').classList.remove('hidden');
        document.getElementById('deleteUserName').textContent = userName;
        document.getElementById('deleteForm').action = `/admin/users/${userId}`;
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

    // ================= PASSWORD RESET REQUEST FUNCTIONS =================
    let currentResetRequest = null;

    // Load password reset requests on page load
    document.addEventListener('DOMContentLoaded', function() {
        loadPasswordResetRequests();
    });

    function loadPasswordResetRequests() {
        fetch('{{ route("admin.password-resets.pending") }}')
            .then(response => response.json())
            .then(data => {
                const section = document.getElementById('passwordResetSection');
                
                if (!data.data || data.data.length === 0) {
                    section.innerHTML = `
                        <div class="text-center py-8">
                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <p class="text-gray-500 font-medium">Tidak ada permintaan reset password</p>
                            <p class="text-sm text-gray-400 mt-1">Semua permintaan telah diselesaikan</p>
                        </div>
                    `;
                    return;
                }

                let html = '<div class="space-y-3">';
                
                data.data.forEach(request => {
                    const createdDate = new Date(request.created_at).toLocaleDateString('id-ID', {
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    });

                    const typeLabel = request.type === 'forgot_email' ? 'Lupa Email' : 'Lupa Password';
                    const typeColor = request.type === 'forgot_email' ? 'blue' : 'orange';

                    html += `
                        <div class="p-4 border border-gray-200 rounded-lg hover:border-blue-300 hover:bg-blue-50 transition-all cursor-pointer" onclick="openResetRequestModal(${request.id}, '${request.email}', '${request.type}', '${request.phone_whatsapp}')">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="inline-block px-2.5 py-1 bg-${typeColor}-100 text-${typeColor}-700 text-xs font-semibold rounded-full">${typeLabel}</span>
                                        <span class="text-xs text-gray-500">${createdDate}</span>
                                    </div>
                                    <p class="font-medium text-gray-900">${request.email}</p>
                                    <p class="text-sm text-gray-600 mt-1">WhatsApp: ${request.phone_whatsapp || '-'}</p>
                                    ${request.user ? `<p class="text-sm text-gray-500 mt-1">Pengguna: <strong>${request.user.name}</strong></p>` : ''}
                                </div>
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </div>
                        </div>
                    `;
                });

                html += '</div>';
                section.innerHTML = html;
            })
            .catch(error => {
                console.error('Error loading requests:', error);
                document.getElementById('passwordResetSection').innerHTML = `
                    <div class="text-center py-8 text-red-600">
                        <p>Gagal memuat permintaan reset password</p>
                    </div>
                `;
            });
    }

    function openResetRequestModal(requestId, email, type, phone) {
        currentResetRequest = { id: requestId, email: email, type: type, phone: phone };
        
        const infoHtml = `
            <div class="space-y-3">
                <div>
                    <p class="text-xs text-gray-500 mb-1">Tipe Permintaan</p>
                    <p class="font-semibold text-gray-900">${type === 'forgot_email' ? 'Lupa Email' : 'Lupa Password'}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-1">Email</p>
                    <p class="font-semibold text-gray-900">${email}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-1">Nomor WhatsApp</p>
                    <p class="font-semibold text-gray-900">${phone || '-'}</p>
                </div>
            </div>
        `;
        
        document.getElementById('resetRequestInfo').innerHTML = infoHtml;
        document.getElementById('resetEmail').value = email;
        document.getElementById('resetRequestModal').classList.remove('hidden');
    }

    function closeResetRequestModal() {
        document.getElementById('resetRequestModal').classList.add('hidden');
        document.getElementById('inlineResetForm').classList.add('hidden');
        currentResetRequest = null;
    }

    function sendResetPasswordForm(event) {
        if (event && event.preventDefault) {
            event.preventDefault();
            event.stopPropagation();
        }

        if (!currentResetRequest) return;

        fetch(`/admin/password-resets/${currentResetRequest.id}/send-form`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ action: 'send_reset' })
        })
        .then(response => response.json())
        .then(data => {
            if (data && data.success) {
                // Open preview tab for the reset URL
                if (data.reset_url) {
                    window.open(`/admin/password-resets/${currentResetRequest.id}/preview-email`, '_blank');
                }

                // If wa_url provided, open WhatsApp in a new tab
                if (data.wa_url) {
                    window.open(data.wa_url, '_blank');
                }

                closeResetRequestModal();
                loadPasswordResetRequests();
            } else {
                alert(data.message || 'Gagal mengirim form reset password');
            }
        })
        .catch(error => {
            console.error('sendResetPasswordForm error:', error);
            alert('Gagal mengirim form reset password');
        });
    }

    function rejectRequest(event) {
        if (event && event.preventDefault) {
            event.preventDefault();
            event.stopPropagation();
        }

        if (!currentResetRequest) return;

        if (!confirm('Apakah Anda yakin ingin menolak permintaan ini?')) return;

        fetch(`/admin/password-resets/${currentResetRequest.id}/send-form`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ action: 'reject' })
        })
        .then(response => response.json())
        .then(data => {
            if (data && data.success) {
                alert(data.message || 'Permintaan ditolak');
                closeResetRequestModal();
                loadPasswordResetRequests();
            } else {
                alert(data.message || 'Gagal menolak permintaan');
            }
        })
        .catch(error => {
            console.error('rejectRequest error:', error);
            alert('Gagal menolak permintaan');
        });
    }

    function submitDirectReset(event) {
        event.preventDefault();
        
        if (!currentResetRequest) return;
        
        const email = document.getElementById('resetEmail').value;
        const password = document.getElementById('newPassword').value;
        const confirmPassword = document.getElementById('confirmPassword').value;

        if (password !== confirmPassword) {
            alert('Password tidak cocok!');
            return;
        }

        fetch(`/admin/password-resets/${currentResetRequest.id}/reset-password`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({
                email: email,
                password: password,
                password_confirmation: confirmPassword
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                closeResetRequestModal();
                loadPasswordResetRequests();
            } else {
                alert(data.message || 'Gagal mereset password');
            }
        })
        .catch(error => alert('Gagal mereset password'));
    }
</script>

@endsection