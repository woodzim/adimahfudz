@props(['type' => 'success', 'message', 'duration' => 3000])

@php
    $colors = [
        'success' => 'bg-green-500',
        'error' => 'bg-red-500',
        'warning' => 'bg-yellow-500',
        'info' => 'bg-blue-500',
    ];
    
    $icons = [
        'success' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        'error' => 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z',
        'warning' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z',
        'info' => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
    ];
    
    $titles = [
        'success' => 'Berhasil',
        'error' => 'Gagal',
        'warning' => 'Peringatan',
        'info' => 'Informasi',
    ];
    
    $randomId = 'notification-' . uniqid();
@endphp

<div id="{{ $randomId }}" class="fixed top-4 right-4 z-50 transform transition-all duration-300 ease-in-out opacity-0 translate-x-full" style="animation: slideIn 0.3s ease-out forwards;">
    <div class="{{ $colors[$type] }} text-white px-6 py-4 rounded-lg shadow-xl flex items-start gap-3 min-w-[320px] max-w-md">
        <svg class="w-6 h-6 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icons[$type] }}"/>
        </svg>
        <div class="flex-1 min-w-0">
            <p class="font-bold text-base mb-0.5">{{ $titles[$type] }}!</p>
            <p class="text-sm opacity-95 break-words">{{ $message }}</p>
        </div>
        <button 
            onclick="closeNotification('{{ $randomId }}')" 
            class="text-white hover:bg-white/20 rounded-lg p-1 transition flex-shrink-0"
            aria-label="Close notification"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
    {{-- Progress Bar --}}
    <div class="h-1 {{ $colors[$type] }} rounded-b-lg overflow-hidden opacity-50">
        <div id="{{ $randomId }}-progress" class="h-full bg-white w-full transition-all ease-linear" style="transition-duration: {{ $duration }}ms;"></div>
    </div>
</div>

<style>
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
</style>

<script>
    // Fungsi untuk menutup notifikasi dan menghapus pesan dari sesi
    function closeNotification(id) {
        const notification = document.getElementById(id);
        if (notification) {
            notification.style.animation = 'slideOut 0.3s ease-in forwards';
            setTimeout(() => {
                notification.remove();
                // Hapus pesan dari sesi setelah notifikasi ditutup
                fetch('/clear-notification', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ type: '{{ $type }}' })
                });
            }, 300);
        }
    }

    setTimeout(() => {
        const notification = document.getElementById('{{ $randomId }}');
        const progressBar = document.getElementById('{{ $randomId }}-progress');
        
        if (progressBar) {
            setTimeout(() => {
                progressBar.style.width = '0%';
            }, 10);
        }
        
        // Close after duration
        setTimeout(() => {
            closeNotification('{{ $randomId }}');
        }, {{ $duration }});
    }, 100);
</script>