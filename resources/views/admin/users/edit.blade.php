@extends('layouts.admin')

@section('content')
    {{-- HEADER --}}
    <div class="mb-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.users.index') }}" class="p-3 rounded-xl bg-white border border-gray-200 hover:bg-gray-50 text-gray-600 transition-all shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Edit Pengguna</h1>
                <p class="text-gray-600 mt-2">Perbarui informasi pengguna</p>
            </div>
        </div>
    </div>

    <!-- User Info Card -->
    <div class="bg-white rounded-2xl border border-gray-200 p-5 mb-6 shadow-sm">
        <div class="flex items-center gap-4">
            <div class="h-16 w-16 rounded-2xl bg-gradient-to-br from-blue-100 to-purple-100 flex items-center justify-center flex-shrink-0">
                <span class="text-2xl font-bold text-gray-800">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
            </div>
            <div class="min-w-0 flex-1">
                <h2 class="text-xl font-semibold text-gray-800 truncate">{{ $user->name }}</h2>
                <div class="flex flex-wrap items-center gap-3 mt-1">
                    <span class="text-gray-600 text-sm truncate">{{ $user->email }}</span>
                    @if($user->is_superadmin)
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800 border border-purple-200 flex-shrink-0">
                        Super Admin
                    </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Form Card -->
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="p-5 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <div class="p-3 rounded-xl bg-blue-100">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-gray-800">Form Edit Pengguna</h2>
                    <p class="text-sm text-gray-600">Perbarui data pengguna dengan benar</p>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="p-5">
            @csrf
            @method('PUT')
            
            <!-- Form Grid -->
            <div class="space-y-5">
                <!-- Nama Lengkap -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full bg-gray-50 border border-gray-300 rounded-xl pl-10 pr-4 py-3.5 text-gray-800 placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 transition-all">
                    </div>
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                               class="w-full bg-gray-50 border border-gray-300 rounded-xl pl-10 pr-4 py-3.5 text-gray-800 placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 transition-all">
                    </div>
                </div>

                {{-- Role Selection --}}
                @if(Auth::user()->isSuperAdmin() && !$user->isSuperAdmin())
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Role Pengguna <span class="text-red-500">*</span>
                    </label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <label class="relative">
                            <input type="radio" name="role" value="admin" class="sr-only peer" 
                                {{ $user->role == 'admin' ? 'checked' : '' }} required>
                            <div class="cursor-pointer p-4 rounded-xl border-2 border-gray-300 bg-gray-50 peer-checked:border-blue-500 peer-checked:bg-blue-50 transition-all hover:border-gray-400">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 rounded-lg bg-blue-100">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-800">Admin</div>
                                        <div class="text-sm text-gray-600">Akses penuh sistem</div>
                                    </div>
                                </div>
                            </div>
                        </label>
                        <label class="relative">
                            <input type="radio" name="role" value="writer" class="sr-only peer"
                                {{ $user->role == 'writer' ? 'checked' : '' }} required>
                            <div class="cursor-pointer p-4 rounded-xl border-2 border-gray-300 bg-gray-50 peer-checked:border-blue-500 peer-checked:bg-blue-50 transition-all hover:border-gray-400">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 rounded-lg bg-green-100">
                                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-800">Writer</div>
                                        <div class="text-sm text-gray-600">Penulis Berita</div>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>
                @elseif(!Auth::user()->isSuperAdmin())
                <div>
                    <input type="hidden" name="role" value="{{ $user->role }}">
                    <div class="p-4 bg-blue-50 border border-blue-200 rounded-xl">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <p class="text-blue-800 font-medium">Pembatasan Akses</p>
                                <p class="text-blue-700 text-sm mt-1">Admin hanya dapat mengubah role pengguna menjadi <span class="font-semibold">Writer</span>. Untuk mengubah ke Admin, hubungi Super Admin.</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Super Admin Warning -->
                @if($user->is_superadmin)
                <div>
                    <div class="p-4 bg-purple-50 border border-purple-200 rounded-xl">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-purple-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                            </svg>
                            <div>
                                <p class="text-purple-800 font-medium">Super Admin</p>
                                <p class="text-purple-700 text-sm mt-1">Pengguna ini memiliki hak akses tertinggi dalam sistem. Perubahan role tidak dapat dilakukan.</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row justify-end gap-3 pt-5 mt-5 border-t border-gray-200">
                <a href="{{ route('admin.users.index') }}" 
                   class="order-2 sm:order-1 px-6 py-3 border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 transition-colors text-center font-medium">
                    Batal
                </a>
                <button type="submit" 
                        class="order-1 sm:order-2 px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-all font-medium shadow-md flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Update Pengguna
                </button>
            </div>
        </form>
    </div>
</div>
@endsection