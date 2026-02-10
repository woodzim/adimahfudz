<x-guest-layout>
    
    {{-- Main Content Area --}}
    <div class="flex flex-col min-h-screen">
        
        {{-- Navbar --}}
        <x-landing.navbar />

        {{-- Forgot Password Section --}}
        <div class="flex-grow flex items-center justify-center px-4 py-12 sm:py-16 bg-gradient-to-br from-slate-50 to-slate-100 pt-32 lg:pt-40">
            
            <div class="w-full max-w-2xl">
                
                {{-- Forgot Password Card --}}
                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-8 md:p-10">
                    
                    {{-- Header --}}
                    <div class="text-center mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 mb-2">Lupa Password?</h2>
                        <p class="text-gray-500">Pilih salah satu cara untuk mereset password Anda</p>
                    </div>

                    {{-- Session Status --}}
                    <x-auth-session-status class="mb-4" :status="session('status')" />

                    {{-- Two Column Layout --}}
                    <div class="grid md:grid-cols-2 gap-6 mb-12">
                        {{-- Option 1: Email Reset --}}
                        <div id="option-email" onclick="showForm('email')" class="cursor-pointer border-2 border-blue-200 hover:border-blue-400 hover:shadow-lg rounded-2xl p-8 transition-all">
                            <div class="flex flex-col items-center text-center">
                                <div class="w-16 h-16 rounded-2xl bg-blue-100 flex items-center justify-center mb-4">
                                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-gray-900 mb-2">Kirim Link via Email</h3>
                                <p class="text-sm text-gray-600">Kami akan mengirim link reset password ke email Anda yang terdaftar.</p>
                            </div>
                        </div>

                        {{-- Option 2: Contact Admin --}}
                        <div id="option-admin" onclick="showForm('admin')" class="cursor-pointer border-2 border-purple-200 hover:border-purple-400 hover:shadow-lg rounded-2xl p-8 transition-all">
                            <div class="flex flex-col items-center text-center">
                                <div class="w-16 h-16 rounded-2xl bg-purple-100 flex items-center justify-center mb-4">
                                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 00.948.684l1.498 4.493a1 1 0 00.502.756l2.73 1.365a1 1 0 001.27-1.27l-1.365-2.73a1 1 0 00.756-.502l4.493-1.498a1 1 0 00.684-.948V5a2 2 0 00-2-2h-7.753a2 2 0 00-2 2v13a2 2 0 002 2H19a2 2 0 002-2v-5" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-gray-900 mb-2">Hubungi Admin</h3>
                                <p class="text-sm text-gray-600">Admin dapat membantu Anda melalui WhatsApp.</p>
                            </div>
                        </div>

                    </div>

                    {{-- Email Reset Form --}}
                    <div id="emailResetForm" class="hidden border-t-2 border-gray-200 pt-12">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Kirim Link Reset Password</h3>
                        
                        <form method="POST" action="{{ route('password.send-link') }}" class="space-y-6">
                            @csrf

                            <div>
                                <x-input-label for="email" :value="__('Email Terdaftar')" class="text-gray-700 font-medium mb-2" />
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <x-text-input 
                                        id="email" 
                                        class="block w-full pl-12 pr-4 py-3 border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-p300 focus:border-p300 transition duration-200 hover:border-gray-400" 
                                        type="email" 
                                        name="email" 
                                        :value="old('email')" 
                                        required 
                                        placeholder="nama@email.com"
                                    />
                                </div>
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            <div class="p-4 bg-blue-50 border border-blue-200 rounded-xl">
                                <p class="text-sm text-blue-800">
                                    <span class="font-semibold">💡 Catatan:</span> Pastikan email yang Anda masukkan adalah email yang sama dengan yang digunakan saat login.
                                </p>
                            </div>

                            <x-primary-button class="w-full justify-center py-3.5 bg-blue-600 hover:bg-blue-700 focus:bg-blue-700 focus:ring-2 focus:ring-blue-300 focus:ring-offset-2 rounded-xl font-semibold text-base shadow-lg hover:shadow-xl transition-all duration-200 transform hover:-translate-y-0.5">
                                {{ __('Kirim Link Reset Password') }}
                            </x-primary-button>
                        </form>
                    </div>

                    {{-- Contact Admin Form --}}
                    <div id="contactAdminForm" class="hidden mt-12 border-t-2 border-gray-200 pt-12">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Hubungi Admin untuk Bantuan</h3>
                        
                        <form action="{{ route('password.submit-contact-admin') }}" method="POST" class="space-y-6">
                            @csrf

                            {{-- Request Type --}}
                            <div>
                                <x-input-label :value="__('Pilih Masalah Anda')" class="text-gray-700 font-medium mb-3" />
                                <div class="space-y-3">
                                    <label class="flex items-center p-4 border-2 border-gray-200 hover:border-purple-400 hover:bg-purple-50 rounded-xl cursor-pointer transition">
                                        <input 
                                            type="radio" 
                                            name="request_type"
                                            value="forgot_email"
                                            class="w-4 h-4 text-purple-600"
                                            checked
                                        >
                                        <div class="ml-3">
                                            <p class="font-semibold text-gray-900">Saya Lupa Email Saya</p>
                                            <p class="text-xs text-gray-500 mt-1">Email yang saya gunakan sudah lupa</p>
                                        </div>
                                    </label>

                                    <label class="flex items-center p-4 border-2 border-gray-200 hover:border-purple-400 hover:bg-purple-50 rounded-xl cursor-pointer transition">
                                        <input 
                                            type="radio" 
                                            name="request_type"
                                            value="forgot_password"
                                            class="w-4 h-4 text-purple-600"
                                        >
                                        <div class="ml-3">
                                            <p class="font-semibold text-gray-900">Saya Lupa Password</p>
                                            <p class="text-xs text-gray-500 mt-1">Saya tidak bisa login dengan password saya</p>
                                        </div>
                                    </label>
                                </div>
                                <x-input-error :messages="$errors->get('request_type')" class="mt-2" />
                            </div>

                            {{-- Email Input --}}
                            <div>
                                <x-input-label for="contact_email" :value="__('Email Yang Anda Ingat')" class="text-gray-700 font-medium mb-2" />
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <x-text-input 
                                        id="contact_email" 
                                        class="block w-full pl-12 pr-4 py-3 border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-p300 focus:border-p300 transition duration-200 hover:border-gray-400" 
                                        type="email" 
                                        name="email" 
                                        required 
                                        placeholder="email@example.com"
                                    />
                                </div>
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            {{-- WhatsApp Input --}}
                            <div>
                                <x-input-label for="whatsapp" :value="__('Nomor WhatsApp')" class="text-gray-700 font-medium mb-2" />
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 00.948.684l1.498 4.493a1 1 0 00.502.756l2.73 1.365a1 1 0 001.27-1.27l-1.365-2.73a1 1 0 00.756-.502l4.493-1.498a1 1 0 00.684-.948V5a2 2 0 00-2-2h-7.753a2 2 0 00-2 2v13a2 2 0 002 2H19a2 2 0 002-2v-5" />
                                        </svg>
                                    </div>
                                    <x-text-input 
                                        id="whatsapp" 
                                        class="block w-full pl-12 pr-4 py-3 border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-p300 focus:border-p300 transition duration-200 hover:border-gray-400" 
                                        type="tel" 
                                        name="whatsapp" 
                                        required 
                                        placeholder="+62812345678 atau 08123456789"
                                    />
                                </div>
                                <p class="text-xs text-gray-500 mt-2">Format: +62xxx atau 0xxx (contoh: +628123456789 atau 08123456789)</p>
                                <x-input-error :messages="$errors->get('whatsapp')" class="mt-2" />
                            </div>

                            <div class="p-4 bg-purple-50 border border-purple-200 rounded-xl">
                                <p class="text-sm text-purple-900">
                                    <span class="font-semibold">📞 Cara Kerja:</span> Admin akan menghubungi Anda melalui WhatsApp untuk memverifikasi identitas dan membantu mereset password Anda.
                                </p>
                            </div>

                            <x-primary-button class="w-full justify-center py-3.5 bg-purple-600 hover:bg-purple-700 focus:bg-purple-700 focus:ring-2 focus:ring-purple-300 focus:ring-offset-2 rounded-xl font-semibold text-base shadow-lg hover:shadow-xl transition-all duration-200 transform hover:-translate-y-0.5">
                                {{ __('Kirim Permintaan ke Admin') }}
                            </x-primary-button>
                        </form>
                    </div>

                </div>

                {{-- Back to Login --}}
                <div class="mt-6 text-center">
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900 font-medium transition inline-flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Kembali ke login
                    </a>
                </div>

                {{-- Copyright Text --}}
                <p class="text-center text-sm text-gray-500 mt-6">
                    © {{ date('Y') }} ADI MAHFUDZ WUHADJI. All rights reserved.
                </p>

            </div>

        </div>

    </div>

    {{-- Footer - Full Width, Outside Everything --}}
    <x-landing.footer />

</x-guest-layout>

<script>
    function showForm(type) {
        const emailForm = document.getElementById('emailResetForm');
        const contactForm = document.getElementById('contactAdminForm');
        const optEmail = document.getElementById('option-email');
        const optAdmin = document.getElementById('option-admin');

        if (type === 'email') {
            emailForm.classList.remove('hidden');
            contactForm.classList.add('hidden');
            optEmail.classList.add('ring-4', 'ring-blue-200');
            optAdmin.classList.remove('ring-4', 'ring-purple-200');
            emailForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
        } else if (type === 'admin') {
            contactForm.classList.remove('hidden');
            emailForm.classList.add('hidden');
            optAdmin.classList.add('ring-4', 'ring-purple-200');
            optEmail.classList.remove('ring-4', 'ring-blue-200');
            contactForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }
</script>
