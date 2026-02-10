<header class="fixed top-0 right-0 left-0 lg:left-72 z-40 px-4 py-3 md:px-8 md:py-4 transition-all duration-300"
        x-data="{ notificationPanel: false, pendingCount: 0 }" 
        @keydown.escape="notificationPanel = false">
    
    {{-- Main Container (Floating Glass) --}}
    <div class="h-20 bg-white/90 backdrop-blur-xl rounded-2xl shadow-sm border border-gray-100 px-6 flex items-center justify-between">
        
        {{-- LEFT SIDE: TOGGLE & BREADCRUMB --}}
        <div class="flex items-center gap-4">
            {{-- Mobile Toggle --}}
            <button @click="sidebarOpen = !sidebarOpen" class="p-2 -ml-2 rounded-xl text-gray-500 hover:bg-gray-100 hover:text-gray-900 lg:hidden transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
            </button>

            {{-- Breadcrumb / Page Title --}}
            <div class="hidden md:block">
                <nav class="flex text-xs font-medium text-gray-400 mb-1">
                    <span class="hover:text-gray-600 transition-colors cursor-default">Admin Panel</span>
                    <span class="mx-2">/</span>
                    <span class="text-gray-800">{{ $title ?? 'Dashboard' }}</span>
                </nav>
                <h1 class="text-xl font-bold text-gray-800 leading-none">
                    {{ $title ?? 'Overview' }}
                </h1>
            </div>
        </div>

        {{-- RIGHT SIDE: ACTIONS --}}
        <div class="flex items-center gap-3 sm:gap-6">
            
            {{-- 1. NOTIFICATION CENTER (Admin Only) --}}
            @if(Auth::user()->isSuperAdmin() || Auth::user()->role === 'admin')
            <div class="relative" x-data="{ open: false }" @click.away="open = false">
                <button @click="open = !open" 
                        class="relative p-2.5 rounded-xl text-gray-400 hover:text-[#A65E2E] hover:bg-[#FFF0E6] transition-all duration-200 group">
                    
                    <svg class="w-6 h-6 transform group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    
                    {{-- Pulse Badge --}}
                    <span id="notifBadge" x-show="pendingCount > 0" class="absolute top-2 right-2.5 flex h-2.5 w-2.5" style="display: none;">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-red-500 ring-2 ring-white"></span>
                    </span>
                </button>

                {{-- Dropdown Panel --}}
                <div x-show="open" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="absolute right-0 mt-3 w-80 sm:w-96 bg-white rounded-2xl shadow-2xl border border-gray-100 z-50 overflow-hidden">
                    
                    <div class="px-5 py-4 border-b border-gray-50 flex justify-between items-center bg-gray-50/50">
                        <h3 class="text-sm font-bold text-gray-800">Notifikasi</h3>
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Terbaru</span>
                    </div>

                    <div class="max-h-[320px] overflow-y-auto custom-scrollbar" id="notificationList">
                        <div class="py-12 text-center">
                            <div class="w-8 h-8 border-2 border-gray-100 border-t-[#A65E2E] rounded-full animate-spin mx-auto"></div>
                        </div>
                    </div>

                    <a href="{{ route('admin.notifications.index') }}" class="block p-3 text-center text-xs font-bold text-gray-500 hover:text-[#A65E2E] hover:bg-gray-50 transition-colors border-t border-gray-50 uppercase tracking-wider">
                        Lihat Semua Aktivitas
                    </a>
                </div>
            </div>
            @endif

            {{-- Separator --}}
            <div class="h-8 w-px bg-gray-200"></div>

            {{-- 2. USER PROFILE --}}
            <div class="flex items-center gap-3 group cursor-pointer">
                <div class="text-right hidden md:block">
                    <h4 class="text-sm font-bold text-gray-800 group-hover:text-[#A65E2E] transition-colors">{{ Auth::user()->name }}</h4>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                        @if(Auth::user()->isSuperAdmin()) SUPER ADMIN
                        @elseif(Auth::user()->role === 'admin') ADMINISTRATOR
                        @else WRITER @endif
                    </p>
                </div>
                
                <div class="relative">
                    <div class="w-10 h-10 md:w-11 md:h-11 rounded-full p-0.5 bg-gradient-to-tr from-gray-200 to-white shadow-sm group-hover:shadow-md transition-all duration-300">
                        <div class="h-full w-full rounded-full overflow-hidden bg-white">
                            @if(Auth::user()->avatar)
                                @php $avatarUrl = Storage::url(Auth::user()->avatar); @endphp
                                <img src="{{ $avatarUrl }}?v={{ time() }}" alt="avatar" class="w-full h-full object-cover" />
                            @else
                                <div class="w-full h-full bg-[#1A1A1A] flex items-center justify-center text-white font-bold text-sm">
                                    {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                                </div>
                            @endif
                        </div>
                    </div>
                    {{-- Online Status Dot --}}
                    <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-white rounded-full"></div>
                </div>
            </div>

        </div>
    </div>

    {{-- Notification Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            @if(Auth::user()->isSuperAdmin() || Auth::user()->role === 'admin')
                updateNotificationBadge();
                updateNotificationList();
                setInterval(() => {
                    updateNotificationBadge();
                    updateNotificationList();
                }, 30000);
            @endif
        });

        function updateNotificationBadge() {
            fetch('{{ route("admin.notifications.count") }}')
                .then(r => r.json())
                .then(data => {
                    const badge = document.getElementById('notifBadge');
                    const count = Number(data.count || 0);
                    if (badge) badge.style.display = count > 0 ? 'flex' : 'none';
                }).catch(() => {});
        }

        function updateNotificationList() {
            fetch('{{ route("admin.notifications.summary") }}')
                .then(r => r.json())
                .then(res => {
                    const list = document.getElementById('notificationList');
                    if (!list) return;
                    
                    const data = res.data || [];
                    if (data.length === 0) {
                        list.innerHTML = `
                            <div class="py-12 text-center">
                                <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3 text-gray-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                                </div>
                                <p class="text-xs text-gray-400 font-medium">Tidak ada notifikasi baru</p>
                            </div>`;
                        return;
                    }

                    let html = '';
                    data.slice(0, 8).forEach(item => {
                        const when = new Date(item.created_at).toLocaleString('id-ID', { hour: '2-digit', minute:'2-digit', day: 'numeric', month: 'short' });
                        let title = item.title || 'Notification';
                        let subtitle = item.subtitle ? `<span class="text-gray-500 text-xs">${item.subtitle}</span>` : '';
                        let url = item.link || '#';

                        html += `
                            <a href="${url}" onclick="handleNotificationClick('${item.type}', ${item.id}, '${url}')" 
                               class="block px-5 py-3.5 hover:bg-gray-50 border-b border-gray-50 transition-colors group">
                                <div class="flex gap-3">
                                    <div class="mt-1.5 w-2 h-2 rounded-full flex-shrink-0 bg-[#A65E2E]"></div>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-800 group-hover:text-[#A65E2E] transition-colors">${title}</p>
                                        <div class="mt-0.5 flex flex-col">
                                            ${subtitle}
                                            <span class="text-[10px] text-gray-400 font-medium mt-1">${when}</span>
                                        </div>
                                    </div>
                                </div>
                            </a>`;
                    });
                    list.innerHTML = html;
                }).catch(() => {});
        }

        function handleNotificationClick(type, id, url) {
            fetch(`/admin/notifications/${type}/${id}/read`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({})
            }).finally(() => window.location.href = url);
        }
    </script>
</header>