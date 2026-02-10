<header class="h-20 bg-white shadow-sm flex items-center justify-between px-6 lg:px-10 fixed top-0 right-0 left-0 lg:left-64 z-40 transition-all duration-300" x-data="{ notificationPanel: false, pendingCount: 0 }" @keydown.escape="notificationPanel = false">

    {{-- Toggle Button (Mobile) --}}
    <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg text-gray-600 hover:bg-gray-100 lg:hidden">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>

    <div class="hidden lg:block"></div> {{-- Spacer --}}

    {{-- Notification & User Profile --}}
    <div class="flex items-center gap-6">

        {{-- Notification Icon --}}
        <div class="relative" x-data="{ open: false }" @click.away="open = false">
            <button
                @click="open = !open"
                class="relative p-2 text-gray-600 hover:bg-gray-100 rounded-lg transition-all"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                <span id="notifBadge" x-show="pendingCount > 0" class="absolute top-0 right-0 inline-flex items-center justify-center px-2.5 py-0.5 rounded-full text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-red-600" x-text="pendingCount" style="display: none;"></span>
            </button>

            {{-- Notification Dropdown --}}
            <div x-show="open"
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="opacity-0 transform scale-95"
                 x-transition:enter-end="opacity-100 transform scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="opacity-100 transform scale-100"
                 x-transition:leave-end="opacity-0 transform scale-95"
                 class="absolute right-0 mt-2 w-96 bg-white rounded-2xl shadow-2xl border border-gray-100 z-50">

                <div class="p-4 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900">Notifikasi</h3>
                </div>

                <div class="max-h-96 overflow-y-auto" id="notificationList">
                    <div class="p-4 text-center text-gray-500">
                        <p>Memuat...</p>
                    </div>
                </div>

                <div class="p-4 border-t border-gray-100">
                    <a href="{{ route('writer.notifications.index') }}" class="block text-center text-sm text-p300 hover:text-p400 font-semibold py-2">
                        Lihat Semua →
                    </a>
                </div>
                </div>
        </div>

        {{-- User Profile --}}
        <div class="flex items-center gap-4">
            <div class="text-right hidden md:block">
                <h4 class="text-sm font-bold text-gray-800">{{ Auth::user()->name ?? 'Writer' }}</h4>
                <p class="text-xs text-gray-500">Writer</p>
            </div>
                <div class="w-10 h-10 rounded-full overflow-hidden border-2 border-gray-100 shadow-sm flex items-center justify-center text-white font-bold">
                    @if(Auth::user()->avatar)
                        @php
                            // Use Storage facade to get the URL
                            $avatarUrl = Storage::url(Auth::user()->avatar);
                        @endphp
                        <img src="{{ $avatarUrl }}?v={{ time() }}"
                            alt="avatar"
                            class="w-10 h-10 object-cover" />
                    @else
                        <div class="w-10 h-10 bg-p300 flex items-center justify-center text-white font-bold">
                            {{ substr(Auth::user()->name ?? 'W', 0, 1) }}
                        </div>
                    @endif
            </div>
        </div>
    </div>

    {{-- Initialize notification count --}}
    <script>
        function initializeNotifications() {
            // Update badge and list on load
            updateNotificationBadge();
            updateNotificationList();

            // Poll for new requests every 30 seconds
            setInterval(() => {
                updateNotificationBadge();
                updateNotificationList();
            }, 30000);
        }

        document.addEventListener('DOMContentLoaded', initializeNotifications);

        function updateNotificationBadge() {
                fetch('{{ route("writer.notifications.count") }}')
                .then(response => response.json())
                .then(data => {
                    const badge = document.getElementById('notifBadge');
                    const count = (data && data.count) ? Number(data.count) : 0;
                    if (badge) {
                        if (count > 0) {
                            badge.textContent = count;
                            badge.style.display = 'inline-flex';
                        } else {
                            badge.textContent = '';
                            badge.style.display = 'none';
                        }
                    }
                })
                .catch(err => {
                    // ignore errors silently
                });
        }

        function updateNotificationList() {
            fetch('{{ route("writer.notifications.summary") }}')
                .then(response => response.json())
                .then(res => {
                    const list = document.getElementById('notificationList');
                    if (!list) return;

                    const data = (res && res.data) ? res.data : [];
                    if (!data || data.length === 0) {
                        list.innerHTML = '<div class="p-4 text-center text-gray-500"><p>Tidak ada notifikasi</p></div>';
                        return;
                    }

                    let html = '';
                    data.slice(0, 12).forEach(item => {
                        const when = new Date(item.updated_at || item.created_at).toLocaleString('id-ID');
                        let title = item.title || item.subtitle || 'Notification';
                        let subtitle = '';
                        let action = item.action || '';
                        let url = item.link || '#';

                        if (item.type === 'notification_log') {
                            subtitle = (item.subtitle || '') + (action ? ' • ' + action : '');
                        }

                            html += `
                                <a href="${url}" onclick="handleNotificationClick('${item.type}', ${item.id}, '${url}')" class="block px-4 py-3 hover:bg-gray-50 border-b border-gray-100">
                                <div class="flex items-start justify-between">
                                    <div class="min-w-0">
                                        <div class="text-sm font-medium text-gray-900">${escapeHtml(title)}</div>
                                        <div class="text-xs text-gray-500 mt-1">${escapeHtml(subtitle)} • ${when}</div>
                                    </div>
                                </div>
                            </a>
                        `;
                    });

                    list.innerHTML = html;
                })
                .catch(err => {
                    // ignore
                });
        }

        // Small helper to avoid basic injection from backend values
        function escapeHtml(unsafe) {
            if (!unsafe) return '';
            return String(unsafe)
                .replace(/&/g, '&amp;')
                .replace(/</g, '<')
                .replace(/>/g, '>')
                .replace(/\"/g, '"')
                .replace(/'/g, '&#039;');
        }

        function handleNotificationClick(type, id, url) {
            // mark as read, then navigate. ignore failures.
            fetch(`/writer/notifications/${type}/${id}/read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({})
            }).finally(() => {
                // optimistic UI: reduce badge count immediately
                const badge = document.getElementById('notifBadge');
                if (badge && badge.textContent) {
                    const n = Number(badge.textContent) || 0;
                    if (n > 1) {
                        badge.textContent = n - 1;
                    } else {
                        badge.style.display = 'none';
                    }
                }
                window.location.href = url;
            });
        }
</header>
