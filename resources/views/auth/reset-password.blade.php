<x-guest-layout>
    {{-- Navbar --}}
    <x-landing.navbar />

    <div class="flex flex-col min-h-screen">
        <div class="flex-grow flex items-center justify-center px-4 py-12 sm:py-16 bg-gradient-to-br from-slate-50 to-slate-100 pt-32 lg:pt-40">
            <div class="w-full max-w-md">
                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-8 md:p-10">
                    <div class="text-center mb-6">
                        <h2 class="text-3xl font-bold text-gray-900 mb-2">Reset Password</h2>
                        <p class="text-gray-500">Masukkan password baru untuk akun Anda</p>
                    </div>

                    <x-auth-session-status class="mb-4" :status="session('status')" />

                    @if(session('error'))
                        <x-notification type="error" :message="session('error')" />
                    @endif

                    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
                        @csrf

                        <!-- Password Reset Token -->
                        <input type="hidden" name="token" value="{{ $request->route('token') }}">

                        <!-- Email Address -->
                        <div>
                            <x-input-label for="email" :value="__('Email')" class="text-gray-700 font-medium mb-2"/>
                            <x-text-input id="email" class="block w-full pl-4 pr-4 py-3 border-gray-300 rounded-xl shadow-sm" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <!-- Password -->
                        <div>
                            <x-input-label for="password" :value="__('Password')" class="text-gray-700 font-medium mb-2" />
                            <x-text-input id="password" class="block w-full pl-4 pr-4 py-3 border-gray-300 rounded-xl shadow-sm" type="password" name="password" required autocomplete="new-password" />
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-gray-700 font-medium mb-2" />
                            <x-text-input id="password_confirmation" class="block w-full pl-4 pr-4 py-3 border-gray-300 rounded-xl shadow-sm" type="password" name="password_confirmation" required autocomplete="new-password" />
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                        </div>

                        <div class="pt-2">
                            <x-primary-button class="w-full justify-center py-3.5 bg-p300 hover:bg-p400 focus:bg-p400 rounded-xl font-semibold text-base">
                                {{ __('Reset Password') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>

                <p class="text-center text-sm text-gray-500 mt-6">
                    © {{ date('Y') }} ADI MAHFUDZ WUHADJI. All rights reserved.
                </p>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <x-landing.footer />
</x-guest-layout>
