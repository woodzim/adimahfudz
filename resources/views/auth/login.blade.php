{{-- resources/views/auth/login.blade.php --}}


<x-guest-layout>
    
    {{-- Main Container (Full Screen Split Layout) --}}
            {{-- Navbar --}}
        <x-landing.navbar />

    <div class="flex h-screen w-full bg-white overflow-hidden">
        
        {{-- LEFT SIDE: VISUAL BRANDING (Desktop Only) --}}
        {{-- Ini memberikan kesan premium dan personal branding yang kuat --}}
        <div class="hidden lg:flex w-1/2 relative bg-[#111] items-center justify-center overflow-hidden">
            
            {{-- Background Image --}}
            {{-- Ganti src dengan foto Adi Mahfudz yang high quality/profesional --}}
            <img src="{{ asset('images/profile-full.jpg') }}" 
                 alt="Adi Mahfudz Wuhadji" 
                 class="absolute inset-0 w-full h-full object-cover opacity-60 mix-blend-overlay">
            
            {{-- Overlay Gradient --}}
            <div class="absolute inset-0 bg-gradient-to-t from-black via-black/40 to-transparent"></div>
            
            {{-- Content Overlay --}}
            <div class="relative z-10 p-16 flex flex-col justify-end h-full w-full">
                <div class="mb-8">
                    <img src="{{ asset('images/logoadimahfudz.png') }}" alt="Logo" class="h-12 w-auto mb-8 opacity-90"> {{-- Pastikan ada logo versi putih --}}
                    
                    <h2 class="text-4xl font-bold text-white leading-tight mb-4">
                        Membangun Kompetensi, <br> <span class="text-[#A65E2E]">Mewujudkan Visi.</span>
                    </h2>
                    <p class="text-white/70 text-lg max-w-md leading-relaxed">
                        "Transformasi pendidikan vokasi dimulai dari langkah kecil yang konsisten dan kolaborasi tanpa batas."
                    </p>
                </div>
                
                {{-- Footer Info --}}
                <div class="flex items-center gap-4 text-xs text-white/40 uppercase tracking-widest font-medium border-t border-white/10 pt-6">
                    <span>© {{ date('Y') }} Adi Mahfudz Wuhadji</span>
                    <span class="w-1 h-1 bg-white/40 rounded-full"></span>
                    <span>Admin Portal</span>
                </div>
            </div>

            {{-- Decorative Pattern --}}
            <div class="absolute top-0 right-0 p-12 opacity-10 pointer-events-none">
                <svg width="200" height="200" viewBox="0 0 100 100" fill="none" stroke="white" stroke-width="0.5">
                    <circle cx="50" cy="50" r="40" />
                    <circle cx="50" cy="50" r="30" />
                    <circle cx="50" cy="50" r="20" />
                </svg>
            </div>
        </div>

        {{-- RIGHT SIDE: LOGIN FORM --}}
        <div class="w-full lg:w-1/2 flex flex-col justify-center items-center p-8 sm:p-12 lg:p-24 relative bg-white">
            
            {{-- Navbar/Back Button (Mobile Only) --}}
            <div class="absolute top-6 left-6 lg:hidden">
                <a href="/" class="flex items-center gap-2 text-gray-500 hover:text-gray-900 transition font-medium text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    Kembali
                </a>
            </div>

            <div class="w-full max-w-md space-y-8">
                
                {{-- Mobile Logo Header --}}
                <div class="lg:hidden text-center mb-8">
                    <img src="{{ asset('images/logoadimahfudz.png') }}" alt="Logo" class="h-10 mx-auto">
                </div>

                {{-- Form Header --}}
                <div class="text-center lg:text-left">
                    <h3 class="text-3xl font-bold text-gray-900 mb-2">Selamat Datang</h3>
                    <p class="text-gray-500">Masuk untuk mengelola konten website.</p>
                </div>

                {{-- Session Status --}}
                <x-auth-session-status class="mb-4" :status="session('status')" />

                {{-- Login Form --}}
                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    {{-- Email Field --}}
                    <div class="space-y-2 group">
                        <label for="email" class="block text-xs font-bold text-gray-400 uppercase tracking-wider group-focus-within:text-[#A65E2E] transition-colors">
                            Alamat Email
                        </label>
                        <div class="relative">
                            <input id="email" 
                                   class="block w-full px-0 py-3 border-0 border-b-2 border-gray-200 focus:border-[#A65E2E] focus:ring-0 bg-transparent text-gray-900 font-medium placeholder-transparent transition-all" 
                                   type="email" 
                                   name="email" 
                                   :value="old('email')" 
                                   required 
                                   autofocus 
                                   placeholder="Email" />
                            <div class="absolute right-0 top-3 text-gray-300 pointer-events-none group-focus-within:text-[#A65E2E] transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/></svg>
                            </div>
                        </div>
                        <x-input-error :messages="$errors->get('email')" />
                    </div>

                    {{-- Password Field --}}
                    <div class="space-y-2 group">
                        <label for="password" class="block text-xs font-bold text-gray-400 uppercase tracking-wider group-focus-within:text-[#A65E2E] transition-colors">
                            Kata Sandi
                        </label>
                        <div class="relative">
                            <input id="password" 
                                   class="block w-full px-0 py-3 border-0 border-b-2 border-gray-200 focus:border-[#A65E2E] focus:ring-0 bg-transparent text-gray-900 font-medium placeholder-transparent transition-all" 
                                   type="password" 
                                   name="password" 
                                   required 
                                   autocomplete="current-password" 
                                   placeholder="Password" />
                            <div class="absolute right-0 top-3 text-gray-300 pointer-events-none group-focus-within:text-[#A65E2E] transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </div>
                        </div>
                        <x-input-error :messages="$errors->get('password')" />
                    </div>

                    {{-- Actions (Remember & Forgot) --}}
                    <div class="flex items-center justify-between pt-2">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                            <div class="relative">
                                <input id="remember_me" type="checkbox" class="sr-only peer" name="remember">
                                <div class="w-4 h-4 border-2 border-gray-300 rounded peer-checked:bg-[#A65E2E] peer-checked:border-[#A65E2E] transition-all"></div>
                                <svg class="w-3 h-3 text-white absolute top-0.5 left-0.5 opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span class="ml-2 text-sm text-gray-500 group-hover:text-gray-700 transition">Ingat saya</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a class="text-sm font-bold text-[#A65E2E] hover:text-[#8B4D24] transition underline decoration-transparent hover:decoration-current underline-offset-4" 
                               href="{{ route('password.request') }}">
                                Lupa Password?
                            </a>
                        @endif
                    </div>

                    {{-- Submit Button --}}
                    <div class="pt-4">
                        <button type="submit" class="w-full flex items-center justify-center gap-2 px-8 py-4 bg-[#111] hover:bg-[#A65E2E] text-white font-bold rounded-xl shadow-lg hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                            <span>Masuk Sekarang</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </div>

                </form>

                {{-- Back to Home (Desktop) --}}
                <div class="text-center pt-8 border-t border-gray-100 mt-8 hidden lg:block">
                    <a href="/" class="text-sm text-gray-400 hover:text-gray-600 transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Kembali ke Beranda
                    </a>
                </div>

            </div>
        </div>
    </div>

</x-guest-layout>