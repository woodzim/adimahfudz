@extends('layouts.writer')

@section('content')
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Profil Saya</h1>
            <p class="text-gray-600 mt-2">Kelola informasi profil dan keamanan akun Anda</p>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Left Column - Profile Photo & Basic Info -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-6 flex items-center gap-2">
                        <svg class="w-5 h-5 text-p300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Informasi Profil
                    </h2>

                    <form id="profile-form" action="{{ route('writer.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <!-- Avatar Display -->
                        <div class="flex flex-col items-center mb-6">
                            <div id="avatar-preview" class="relative group cursor-pointer" title="Klik untuk mengganti foto">
                                @if($user->avatar)
                                    <img id="avatar-img" src="{{ asset('storage/' . $user->avatar) }}" 
                                         alt="Foto profil {{ $user->name }}" 
                                         class="w-32 h-32 object-cover rounded-full border-4 border-gray-100 shadow-md transition-all group-hover:shadow-lg" />
                                @else
                                    <div id="avatar-fallback" class="w-32 h-32 rounded-full bg-gradient-to-br from-p300 to-purple-600 flex items-center justify-center text-white text-4xl font-bold shadow-md border-4 border-gray-100 transition-all group-hover:shadow-lg">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                @endif
                                <div class="absolute inset-0 rounded-full bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all flex items-center justify-center">
                                    <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0118.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-sm text-gray-500 mt-3">Klik untuk mengganti foto</p>
                        </div>

                        <!-- File Upload -->
                        <div class="mb-5">
                            <label for="avatar" class="block text-sm font-medium text-gray-700 mb-2">
                                Foto Profil
                            </label>
                            <input 
                                type="file" 
                                id="avatar"
                                name="avatar" 
                                accept="image/jpeg,image/png,image/jpg"
                                class="block w-full text-sm text-gray-600
                                    file:mr-4 file:py-2.5 file:px-4
                                    file:rounded-lg file:border-0
                                    file:text-sm file:font-medium
                                    file:bg-p300 file:text-white
                                    hover:file:bg-p300/90
                                    file:cursor-pointer file:transition-all
                                    border border-gray-300 rounded-lg
                                    focus:outline-none focus:ring-2 focus:ring-p300 focus:border-transparent
                                    cursor-pointer" 
                                aria-describedby="avatar-description" />
                            <p id="avatar-description" class="mt-2 text-xs text-gray-500">
                                Format yang didukung: JPG, PNG. Maksimal 2MB
                            </p>
                        </div>

                        <!-- Name Input -->
                        <div class="mb-5">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="name"
                                name="name" 
                                value="{{ old('name', $user->name) }}" 
                                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 
                                    focus:ring-2 focus:ring-p300 focus:border-transparent 
                                    transition-all placeholder-gray-400"
                                placeholder="Masukkan nama lengkap"
                                required 
                                aria-required="true" />
                        </div>

                        <!-- Phone Input -->
                        <div class="mb-6">
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                                Nomor Telepon
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                </div>
                                <input 
                                    type="tel" 
                                    id="phone"
                                    name="phone" 
                                    value="{{ old('phone', $user->phone) }}" 
                                    placeholder="08123456789" 
                                    class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-2.5 
                                        focus:ring-2 focus:ring-p300 focus:border-transparent 
                                        transition-all placeholder-gray-400"
                                    pattern="[0-9]*"
                                    inputmode="numeric"
                                    aria-describedby="phone-description" />
                            </div>
                            <p id="phone-description" class="mt-1 text-xs text-gray-500">Format: 08xxxxxxxxxx</p>
                        </div>

                        <!-- Submit Button -->
                        <button
                            type="submit"
                            id="profile-submit-btn"
                            class="w-full px-4 py-3 bg-[#100C2A] hover:bg-gray-900 text-white font-medium rounded-lg
                                active:scale-98 transition-all
                                flex items-center justify-center gap-2
                                focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#100C2A]
                                shadow-sm hover:shadow">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>

            <!-- Right Column - Email & Password -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Email Section -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-start gap-4 mb-6">
                        <div class="p-3 bg-blue-50 rounded-xl flex-shrink-0">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h2 class="text-xl font-semibold text-gray-900 mb-1">Alamat Email</h2>
                            <p class="text-sm text-gray-600">Kelola alamat email yang terhubung dengan akun Anda</p>
                        </div>
                    </div>

                    <!-- Info Alert -->
                    <div class="bg-blue-50 border-l-4 border-blue-400 rounded-lg p-4 mb-6">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <p class="text-sm font-medium text-blue-900 mb-1">Cara Mengubah Email</p>
                                <p class="text-sm text-blue-800">Masukkan email baru di bawah ini, lalu klik tombol untuk menerima link verifikasi. Klik link tersebut untuk menyelesaikan perubahan.</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-5">
                        <!-- Current Email (Read-only) -->
                        <div>
                            <label for="current_email" class="block text-sm font-medium text-gray-700 mb-2">
                                Email Saat Ini
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                                    </svg>
                                </div>
                                <input 
                                    type="text" 
                                    id="current_email"
                                    value="{{ $user->email }}" 
                                    readonly 
                                    class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-2.5 
                                        bg-gray-50 text-gray-600 cursor-not-allowed" 
                                    aria-readonly="true" />
                            </div>
                        </div>

                        <!-- New Email Form -->
                        <form id="email-form" action="{{ route('writer.profile.sendVerification') }}" method="POST" class="space-y-5">
                            @csrf
                            <div>
                                <label for="new_email" class="block text-sm font-medium text-gray-700 mb-2">
                                    Email Baru <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                                        </svg>
                                    </div>
                                    <input 
                                        type="email" 
                                        id="new_email"
                                        name="new_email" 
                                        placeholder="nama@contoh.com" 
                                        class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-2.5 
                                            focus:ring-2 focus:ring-blue-500 focus:border-transparent 
                                            transition-all placeholder-gray-400"
                                        required 
                                        aria-required="true" />
                                </div>
                            </div>
                            
                            <button 
                                type="submit" 
                                id="email-submit-btn"
                                class="w-full sm:w-auto px-6 py-3 bg-blue-600 text-white font-medium rounded-lg 
                                    hover:bg-blue-700 active:scale-98 transition-all 
                                    flex items-center justify-center gap-2 
                                    focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500
                                    shadow-sm hover:shadow">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                Kirim Link Verifikasi
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Password Section -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-start gap-4 mb-6">
                        <div class="p-3 bg-red-50 rounded-xl flex-shrink-0">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h2 class="text-xl font-semibold text-gray-900 mb-1">Ubah Password</h2>
                            <p class="text-sm text-gray-600">Pastikan password Anda kuat dan aman</p>
                        </div>
                    </div>
                    <!-- Password Requirements Info -->
                    <div class="bg-amber-50 border-l-4 border-amber-400 rounded-lg p-4 mb-6">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <p class="text-sm font-medium text-amber-900 mb-1">Persyaratan Password</p>
                                <ul class="text-sm text-amber-800 space-y-1">
                                    <li>• Minimal 8 karakter</li>
                                    <li>• Disarankan menggunakan kombinasi huruf, angka, dan simbol</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <form id="password-form" action="{{ route('writer.profile.password') }}" method="POST" class="space-y-5">
                        @csrf
                        <!-- Current Password -->
                        <div>
                            <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">
                                Password Saat Ini <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </div>
                                <input 
                                    type="password" 
                                    id="current_password"
                                    name="current_password" 
                                    placeholder="••••••••" 
                                    class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-2.5 
                                        focus:ring-2 focus:ring-red-500 focus:border-transparent 
                                        transition-all placeholder-gray-400"
                                    required 
                                    aria-required="true"
                                    autocomplete="current-password" />
                            </div>
                        </div>

                        <div class="border-t border-gray-200 pt-5"></div>

                        <!-- New Password -->
                        <div>
                            <label for="new_password" class="block text-sm font-medium text-gray-700 mb-2">
                                Password Baru <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                    </svg>
                                </div>
                                <input 
                                    type="password" 
                                    id="new_password"
                                    name="new_password" 
                                    placeholder="••••••••" 
                                    class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-2.5 
                                        focus:ring-2 focus:ring-red-500 focus:border-transparent 
                                        transition-all placeholder-gray-400"
                                    required 
                                    minlength="8"
                                    aria-required="true"
                                    aria-describedby="password-requirements"
                                    autocomplete="new-password" />
                            </div>
                            <p id="password-requirements" class="mt-2 text-xs text-gray-500">Minimal 8 karakter</p>
                        </div>

                        <!-- Confirm New Password -->
                        <div>
                            <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                                Konfirmasi Password Baru <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <input 
                                    type="password" 
                                    id="new_password_confirmation"
                                    name="new_password_confirmation" 
                                    placeholder="••••••••" 
                                    class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-2.5 
                                        focus:ring-2 focus:ring-red-500 focus:border-transparent 
                                        transition-all placeholder-gray-400"
                                    required 
                                    aria-required="true"
                                    autocomplete="new-password" />
                            </div>
                            <p class="mt-2 text-xs text-gray-500">Masukkan kembali password baru Anda</p>
                        </div>

                        <!-- Submit Button -->
                        <div class="pt-4">
                            <button 
                                type="submit" 
                                id="password-submit-btn"
                                class="w-full sm:w-auto px-6 py-3 bg-red-600 text-white font-medium rounded-lg 
                                    hover:bg-red-700 active:scale-98 transition-all 
                                    flex items-center justify-center gap-2 
                                    focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500
                                    shadow-sm hover:shadow">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                </svg>
                                Ubah Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
console.log('Profile page loaded');
console.log('Email form:', document.getElementById('email-form'));
console.log('CSRF token:', document.querySelector('meta[name="csrf-token"]')?.content);
// Helper function to show notification
function showNotification(type, message) {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 transform transition-all duration-300 ease-in-out opacity-0 translate-x-full`;
    notification.style.animation = 'slideIn 0.3s ease-out forwards';
    
    const colors = {
        'success': 'bg-green-500',
        'error': 'bg-red-500',
        'warning': 'bg-yellow-500',
        'info': 'bg-blue-500',
    };
    
    const icons = {
        'success': 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        'error': 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z',
        'warning': 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z',
        'info': 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
    };
    
    const titles = {
        'success': 'Berhasil',
        'error': 'Gagal',
        'warning': 'Peringatan',
        'info': 'Informasi',
    };
    
    const randomId = 'notification-' + Date.now();
    
    notification.innerHTML = `
        <div id="${randomId}" class="${colors[type]} text-white px-6 py-4 rounded-lg shadow-xl flex items-start gap-3 min-w-[320px] max-w-md">
            <svg class="w-6 h-6 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${icons[type]}"/>
            </svg>
            <div class="flex-1 min-w-0">
                <p class="font-bold text-base mb-0.5">${titles[type]}!</p>
                <p class="text-sm opacity-95 break-words">${message}</p>
            </div>
            <button 
                onclick="closeNotification('${randomId}')" 
                class="text-white hover:bg-white/20 rounded-lg p-1 transition flex-shrink-0"
                aria-label="Close notification"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div class="h-1 ${colors[type]} rounded-b-lg overflow-hidden opacity-50">
            <div id="${randomId}-progress" class="h-full bg-white w-full transition-all ease-linear" style="transition-duration: 3000ms;"></div>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Auto close after 3 seconds
    setTimeout(() => {
        closeNotification(randomId);
    }, 3000);
    
    // Start progress bar animation
    setTimeout(() => {
        const progressBar = document.getElementById(`${randomId}-progress`);
        if (progressBar) {
            progressBar.style.width = '0%';
        }
    }, 10);
}

// Function to close notification
function closeNotification(id) {
    const notification = document.getElementById(id);
    if (notification) {
        notification.parentElement.style.animation = 'slideOut 0.3s ease-in forwards';
        setTimeout(() => {
            notification.parentElement.remove();
        }, 300);
    }
}

// Add CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(100%);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    @keyframes slideOut {
        from {
            opacity: 1;
            transform: translateX(0);
        }
        to {
            opacity: 0;
            transform: translateX(100%);
        }
    }
`;
document.head.appendChild(style);

// Handle profile form submission
document.addEventListener('DOMContentLoaded', function() {
    const profileForm = document.getElementById('profile-form');
    const emailForm = document.getElementById('email-form');
    const passwordForm = document.getElementById('password-form');
    
    // Profile form
    if (profileForm) {
        profileForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = document.getElementById('profile-submit-btn');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = `
                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Memproses...
            `;
            submitBtn.disabled = true;
            
            const formData = new FormData(profileForm);
            
            fetch(profileForm.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: formData,
                cache: 'no-cache'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('success', data.message);
                    
                    // Update avatar in header if it exists
                    if (data.avatar_url) {
                        const headerAvatar = document.querySelector('header img[alt="avatar"]');
                        if (headerAvatar) {
                            headerAvatar.src = data.avatar_url + '?t=' + Date.now();
                        }
                    }
                    
                    // Reload page after 1.5 seconds to show updated data
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    showNotification('error', 'Terjadi kesalahan. Silakan coba lagi.');
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('error', 'Terjadi kesalahan. Silakan coba lagi.');
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        });
    }

    // Email form
    if (emailForm) {
        emailForm.addEventListener('submit', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const submitBtn = document.getElementById('email-submit-btn');
            const originalText = submitBtn.innerHTML;
            
            // Disable button and show loading
            submitBtn.disabled = true;
            submitBtn.innerHTML = `
                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Memproses...
            `;
            
            // Get form data
            const formData = new FormData(emailForm);
            
            // SIMPLE FETCH - no URL modification
            fetch(emailForm.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: formData,
                // Add cache busting in headers instead of URL
                cache: 'no-cache'
            })
            .then(response => {
                if (!response.ok) {
                    if (response.status === 405) {
                        throw new Error('Metode tidak diizinkan. Harus menggunakan POST.');
                    }
                    return response.json().then(err => { throw err; });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    showNotification('success', data.message);
                    emailForm.reset();
                } else if (data.errors) {
                    Object.values(data.errors).forEach(errorArray => {
                        errorArray.forEach(error => {
                            showNotification('error', error);
                        });
                    });
                } else {
                    showNotification('error', 'Terjadi kesalahan yang tidak diketahui.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('error', error.message || 'Terjadi kesalahan. Silakan coba lagi.');
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            });
        });
    }
    
    // Password form
    if (passwordForm) {
        passwordForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = document.getElementById('password-submit-btn');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = `
                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Memproses...
            `;
            submitBtn.disabled = true;
            
            const formData = new FormData(passwordForm);
            
            fetch(passwordForm.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: formData,
                cache: 'no-cache'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('success', data.message);
                    passwordForm.reset();
                } else if (data.errors) {
                    const firstError = Object.values(data.errors)[0][0];
                    showNotification('error', firstError);
                } else {
                    showNotification('error', 'Terjadi kesalahan. Silakan coba lagi.');
                }
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('error', 'Terjadi kesalahan. Silakan coba lagi.');
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        });
    }
});
</script>
@endpush