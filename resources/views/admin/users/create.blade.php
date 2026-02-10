@extends('layouts.admin')

@section('title', 'Tambah Pengguna Baru')

@section('content')

<div class="p-4 md:p-6 lg:p-8">
    <!-- Page Header -->
    <div class="mb-6 md:mb-8">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.users.index') }}" class="p-3 rounded-xl bg-white border border-gray-200 hover:bg-gray-50 text-gray-600 transition-all shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div class="flex-1">
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-2">Tambah Pengguna Baru</h1>
                <p class="text-gray-600">Tambahkan pengguna baru ke dalam sistem</p>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="p-5 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <div class="p-3 rounded-xl bg-blue-100">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-gray-800">Form Pendaftaran Pengguna</h2>
                    <p class="text-sm text-gray-600">Isi data dengan lengkap dan benar</p>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.users.store') }}" method="POST" class="p-5">
            @csrf

             <!-- TAMBAHKAN ERROR DISPLAY DI SINI -->
            @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-red-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <div>
                        <p class="text-red-800 font-medium">Ada kesalahan dalam pengisian form:</p>
                        <ul class="text-red-700 text-sm mt-1 list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            @endif
            
            <!-- Form Grid -->
            <div class="space-y-5">
                <!-- Nama Lengkap -->
                <div>
                    <label class="block text-sm font-medium mb-2 text-gray-700">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <input type="text" name="name" required
                               class="w-full bg-gray-50 border border-gray-300 rounded-xl pl-10 pr-4 py-3.5 text-gray-800 placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 transition-all"
                               placeholder="Masukkan nama lengkap">
                    </div>
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium mb-2 text-gray-700">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <input type="email" name="email" required
                               class="w-full bg-gray-50 border border-gray-300 rounded-xl pl-10 pr-4 py-3.5 text-gray-800 placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 transition-all"
                               placeholder="contoh@email.com">
                    </div>
                </div>

                <!-- Password -->
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">
                    Password <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <input type="password" name="password" required
                        class="w-full bg-gray-50 border border-gray-300 rounded-xl pl-10 pr-4 py-3.5 text-gray-800 placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 transition-all"
                        placeholder="Minimal 8 karakter"
                        value="{{ old('password') }}">
                </div>
                @error('password')
                    <div class="mt-2 p-3 bg-red-50 border border-red-200 rounded-lg">
                        <p class="text-red-600 text-sm font-medium">{{ $message }}</p>
                        <p class="text-red-500 text-xs mt-1">
                            <strong>Tips:</strong> Password harus minimal 8 karakter dan mengandung huruf dan angka.
                        </p>
                    </div>
                @enderror
            </div>

            <!-- Konfirmasi Password -->
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">
                    Konfirmasi Password <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <input type="password" name="password_confirmation" required
                        class="w-full bg-gray-50 border border-gray-300 rounded-xl pl-10 pr-4 py-3.5 text-gray-800 placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 transition-all"
                        placeholder="Ulangi password"
                        value="{{ old('password_confirmation') }}">
                </div>
                @error('password_confirmation')
                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

               {{-- Role Selection --}}
                @if(Auth::user()->is_superadmin === true)
                <div>
                    <label class="block text-sm font-medium mb-2 text-gray-700">
                        Role Pengguna <span class="text-red-500">*</span>
                    </label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <label class="relative">
                            <input type="radio" name="role" value="admin" class="sr-only peer" required checked>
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
                            <input type="radio" name="role" value="writer" class="sr-only peer" required>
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
                @else
                <div>
                    <input type="hidden" name="role" value="writer">
                    <div class="p-4 bg-blue-50 border border-blue-200 rounded-xl">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <p class="text-blue-800 font-medium">Informasi Hak Akses</p>
                                <p class="text-blue-700 text-sm mt-1">Admin hanya dapat menambahkan pengguna dengan role <span class="font-semibold">Writer</span>. Untuk menambahkan Admin, hubungi Super Admin.</p>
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Simpan Pengguna
                </button>
            </div>
        </form>
    </div>
</div>
@endsection