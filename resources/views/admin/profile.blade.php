@extends('layouts.admin')

@section('content')
    <div class="max-w-6xl mx-auto pb-12">
        
        <div class="mb-10">
            <h1 class="text-3xl font-bold text-gray-900">Pengaturan Akun</h1>
            <p class="text-gray-500 mt-2">Kelola informasi pribadi, keamanan, dan preferensi akun Anda.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <div class="lg:col-span-4 space-y-6">
                
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center relative overflow-hidden group">
                    <div class="absolute inset-0 bg-gradient-to-b from-gray-50 to-transparent h-32 opacity-50"></div>
                    
                    <form id="profile-form" action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="relative z-10">
                        @csrf
                        
                        <div class="relative w-32 h-32 mx-auto mb-6 group-hover:scale-105 transition-transform duration-300">
                            <label for="avatar" class="cursor-pointer block w-full h-full relative">
                                <div class="w-full h-full rounded-full overflow-hidden border-4 border-white shadow-xl">
                                    @if($user->avatar)
                                        <img id="avatar-preview-img" src="{{ asset('storage/' . $user->avatar) }}" class="w-full h-full object-cover" alt="Avatar">
                                    @else
                                        <div class="w-full h-full bg-[#A65E2E] flex items-center justify-center text-white text-4xl font-bold">
                                            {{ substr($user->name, 0, 1) }}
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="absolute inset-0 rounded-full bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0118.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                            </label>
                            <input type="file" id="avatar" name="avatar" class="hidden" accept="image/*" onchange="previewAvatar(this)">
                        </div>

                        <h2 class="text-xl font-bold text-gray-900">{{ $user->name }}</h2>
                        <p class="text-sm text-gray-500 uppercase tracking-wide font-medium mt-1">{{ ucfirst($user->role) }}</p>

                        <div class="mt-8 space-y-4 text-left">
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Nama Lengkap</label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full bg-gray-50 border-gray-200 rounded-lg text-sm focus:ring-[#A65E2E] focus:border-[#A65E2E] transition-colors">
                            </div>
                            
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Nomor Telepon</label>
                                <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full bg-gray-50 border-gray-200 rounded-lg text-sm focus:ring-[#A65E2E] focus:border-[#A65E2E] transition-colors">
                            </div>
                        </div>

                        <button type="submit" id="profile-submit-btn" class="w-full mt-6 bg-[#A65E2E] text-white font-bold py-3 rounded-xl hover:bg-[#8B4D24] shadow-lg shadow-[#A65E2E]/20 transition-all flex justify-center items-center gap-2">
                            <span>Simpan Profil</span>
                        </button>
                    </form>
                </div>

            </div>

            <div class="lg:col-span-8 space-y-8">
                
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                    <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-100">
                        <div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center text-blue-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Alamat Email</h3>
                            <p class="text-sm text-gray-500">Email digunakan untuk login dan notifikasi sistem.</p>
                        </div>
                    </div>

                    <form id="email-form" action="{{ route('admin.profile.sendVerification') }}" method="POST" class="space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Email Saat Ini</label>
                                <input type="text" value="{{ $user->email }}" readonly class="w-full bg-gray-50 border-gray-200 rounded-lg text-gray-500 cursor-not-allowed">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Email Baru</label>
                                <input type="email" name="new_email" placeholder="nama@email.com" class="w-full border-gray-200 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition-colors">
                            </div>
                        </div>
                        
                        <div class="flex justify-end">
                            <button type="submit" id="email-submit-btn" class="px-6 py-2.5 bg-blue-600 text-white text-sm font-bold rounded-lg hover:bg-blue-700 shadow-md shadow-blue-600/20 transition-all flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                Verifikasi Email Baru
                            </button>
                        </div>
                    </form>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                    <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-100">
                        <div class="w-12 h-12 rounded-full bg-red-50 flex items-center justify-center text-red-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Keamanan</h3>
                            <p class="text-sm text-gray-500">Perbarui kata sandi Anda secara berkala untuk keamanan.</p>
                        </div>
                    </div>

                    <form id="password-form" action="{{ route('admin.profile.password') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Password Saat Ini</label>
                            <input type="password" name="current_password" class="w-full border-gray-200 rounded-lg focus:ring-red-500 focus:border-red-500 transition-colors">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Password Baru</label>
                                <input type="password" name="new_password" class="w-full border-gray-200 rounded-lg focus:ring-red-500 focus:border-red-500 transition-colors">
                                <p class="text-xs text-gray-400 mt-1">Min. 8 karakter</p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Konfirmasi Password</label>
                                <input type="password" name="new_password_confirmation" class="w-full border-gray-200 rounded-lg focus:ring-red-500 focus:border-red-500 transition-colors">
                            </div>
                        </div>

                        <div class="flex justify-end pt-4 border-t border-gray-50">
                            <button type="submit" id="password-submit-btn" class="px-6 py-2.5 bg-red-600 text-white text-sm font-bold rounded-lg hover:bg-red-700 shadow-md shadow-red-600/20 transition-all flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                Update Password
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
    // Preview Avatar Image
    function previewAvatar(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                // Check if img element exists, if not create placeholder logic
                const img = document.getElementById('avatar-preview-img');
                if(img) {
                    img.src = e.target.result;
                } else {
                    // Simple reload for non-image placeholder or complex logic
                    location.reload(); 
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Helper: Show Notification (Toast)
    function showNotification(type, message) {
        // Remove existing notification
        const existing = document.querySelector('.custom-toast');
        if(existing) existing.remove();

        const toast = document.createElement('div');
        toast.className = `custom-toast fixed top-6 right-6 z-[100] px-6 py-4 rounded-xl shadow-2xl flex items-center gap-4 transform transition-all duration-500 translate-y-[-100%] opacity-0 ${type === 'success' ? 'bg-[#111] text-white' : 'bg-red-600 text-white'}`;
        
        toast.innerHTML = `
            <div class="flex-1 font-medium text-sm">${message}</div>
            <button onclick="this.parentElement.remove()" class="text-white/50 hover:text-white"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
        `;

        document.body.appendChild(toast);

        // Animate in
        requestAnimationFrame(() => {
            toast.classList.remove('translate-y-[-100%]', 'opacity-0');
        });

        // Auto remove
        setTimeout(() => {
            toast.classList.add('translate-y-[-100%]', 'opacity-0');
            setTimeout(() => toast.remove(), 500);
        }, 3000);
    }

    // Generic Form Handler
    function handleFormSubmit(formId, btnId, loadingText = 'Menyimpan...') {
        const form = document.getElementById(formId);
        if(!form) return;

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById(btnId);
            const originalContent = btn.innerHTML;
            
            // Set loading state
            btn.disabled = true;
            btn.innerHTML = `<svg class="animate-spin -ml-1 mr-3 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> ${loadingText}`;

            const formData = new FormData(form);

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showNotification('success', data.message);
                    if(formId === 'profile-form') {
                        setTimeout(() => window.location.reload(), 1000);
                    } else {
                        form.reset();
                    }
                } else {
                    let msg = data.message || 'Terjadi kesalahan.';
                    if(data.errors) msg = Object.values(data.errors)[0][0];
                    showNotification('error', msg);
                }
            })
            .catch(err => {
                showNotification('error', 'Gagal memproses permintaan.');
                console.error(err);
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = originalContent;
            });
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        handleFormSubmit('profile-form', 'profile-submit-btn');
        handleFormSubmit('email-form', 'email-submit-btn', 'Memproses...');
        handleFormSubmit('password-form', 'password-submit-btn', 'Mengubah...');
    });
</script>
@endpush