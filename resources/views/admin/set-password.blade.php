<x-guest-layout>

    {{-- Main Content Area --}}
    <div class="flex flex-col min-h-screen">

        {{-- Navbar --}}
        <x-landing.navbar />

        {{-- Set Password Section with Background Image --}}
        <div class="flex-grow flex items-center justify-center px-4 py-12 sm:py-16 relative pt-32 lg:pt-40">

            {{-- Background Gradient with Decorative Shapes --}}
            <div class="absolute inset-0 bg-gradient-to-br from-slate-700 via-slate-800 to-slate-900 overflow-hidden">
                <div class="absolute inset-0 opacity-10">
                    <div class="absolute top-0 left-0 w-96 h-96 bg-white rounded-full -ml-48 -mt-48"></div>
                    <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full -mr-48 -mb-48"></div>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-white/20 to-transparent"></div>
            </div>

            {{-- Content --}}
            <div class="relative z-10 w-full max-w-md">

                {{-- Set Password Card --}}
                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-8 md:p-10">

                    {{-- Header --}}
                    <div class="text-center mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 mb-2">Atur Password Baru</h2>
                        <p class="text-gray-500">Email Anda telah diverifikasi. Silakan atur password baru untuk menyelesaikan perubahan email.</p>
                    </div>

                    {{-- Success Message --}}
                    <div class="mb-6">
                        <div class="flex items-center gap-3 p-4 bg-green-50 border border-green-200 rounded-lg">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <p class="text-sm font-medium text-green-800">Email Terverifikasi</p>
                                <p class="text-sm text-green-700">{{ $newEmail }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Set Password Form --}}
                    <form id="set-password-form" action="{{ route('admin.profile.setPassword') }}" method="POST" class="space-y-6">
                        @csrf

                        {{-- Password --}}
                        <div>
                            <x-input-label for="password" :value="__('Password Baru')" class="text-gray-700 font-medium mb-2" />
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </div>
                                <x-text-input
                                    id="password"
                                    class="block w-full pl-12 pr-4 py-3 border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-p300 focus:border-p300 transition duration-200 hover:border-gray-400"
                                    type="password"
                                    name="password"
                                    required
                                    minlength="8"
                                    placeholder="Masukkan password baru"
                                />
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        {{-- Confirm Password --}}
                        <div>
                            <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" class="text-gray-700 font-medium mb-2" />
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </div>
                                <x-text-input
                                    id="password_confirmation"
                                    class="block w-full pl-12 pr-4 py-3 border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-p300 focus:border-p300 transition duration-200 hover:border-gray-400"
                                    type="password"
                                    name="password_confirmation"
                                    required
                                    placeholder="Konfirmasi password baru"
                                />
                            </div>
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                        </div>

                        {{-- Submit Button --}}
                        <div class="space-y-4">
                            <x-primary-button id="submit-btn" class="w-full justify-center py-3.5 bg-p300 hover:bg-p400 focus:bg-p400 active:bg-p500 focus:ring-2 focus:ring-p300 focus:ring-offset-2 rounded-xl font-semibold text-base shadow-lg hover:shadow-xl transition-all duration-200 transform hover:-translate-y-0.5">
                                Atur Password & Masuk
                            </x-primary-button>
                        </div>

                    </form>

                    <div class="mt-6 text-center">
                        <p class="text-sm text-gray-600">
                            Password harus minimal 8 karakter untuk keamanan akun.
                        </p>
                    </div>
                </div>

                {{-- Copyright Text Below Card --}}
                <p class="text-center text-sm text-white mt-6">
                    © {{ date('Y') }} ADI MAHFUDZ WUHADJI. All rights reserved.
                </p>

            </div>
            {{-- End Content --}}

        </div>

    </div>

    {{-- Footer - Full Width, Outside Everything --}}
    <x-landing.footer />

    <script>
        document.getElementById('set-password-form').addEventListener('submit', function(e) {
            e.preventDefault();

            const submitBtn = document.getElementById('submit-btn');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = `
                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Memproses...
            `;
            submitBtn.disabled = true;

            const formData = new FormData(this);

            fetch(this.action, {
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
                    // Show success message and redirect
                    showNotification('success', data.message || 'Password berhasil diatur! Anda akan diarahkan ke dashboard.');
                    setTimeout(() => {
                        window.location.href = '{{ route("admin.dashboard") }}';
                    }, 2000);
                } else if (data.errors) {
                    const firstError = Object.values(data.errors)[0][0];
                    showNotification('error', firstError);
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                } else {
                    showNotification('error', data.message || 'Terjadi kesalahan. Silakan coba lagi.');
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

        // Notification function (assuming it's available globally)
        function showNotification(type, message) {
            // If notification system exists, use it
            if (window.showNotification && typeof window.showNotification === 'function' && window.showNotification !== showNotification) {
                window.showNotification(type, message);
            } else {
                // Fallback alert
                alert(message);
            }
        }
    </script>
</x-guest-layout>

    <script>
        document.getElementById('set-password-form').addEventListener('submit', function(e) {
            e.preventDefault();

            const submitBtn = document.getElementById('submit-btn');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = `
                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Memproses...
            `;
            submitBtn.disabled = true;

            const formData = new FormData(this);

            fetch(this.action, {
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
                    // Show success message and redirect
                    showNotification('success', data.message || 'Password berhasil diatur! Anda akan diarahkan ke dashboard.');
                    setTimeout(() => {
                        window.location.href = '{{ route("admin.dashboard") }}';
                    }, 2000);
                } else if (data.errors) {
                    const firstError = Object.values(data.errors)[0][0];
                    showNotification('error', firstError);
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                } else {
                    showNotification('error', data.message || 'Terjadi kesalahan. Silakan coba lagi.');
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

        // Notification function (assuming it's available globally)
        function showNotification(type, message) {
            // If notification system exists, use it
            if (window.showNotification && typeof window.showNotification === 'function' && window.showNotification !== showNotification) {
                window.showNotification(type, message);
            } else {
                // Fallback alert
                alert(message);
            }
        }
    </script>
</x-guest-layout>
