<nav class="fixed top-0 right-0 left-0 lg:left-72 z-40 px-4 py-3 md:px-8 md:py-4 transition-all duration-300">
    
    {{-- Main Navbar Container (Floating Glass Effect) --}}
    <div class="bg-white/90 backdrop-blur-xl rounded-2xl shadow-sm border border-gray-100 px-6 py-3 flex items-center justify-between h-20">
        
        {{-- LEFT SIDE: TOGGLE & GREETING --}}
        <div class="flex items-center gap-4">
            {{-- Mobile Toggle --}}
            <button @click="sidebarOpen = !sidebarOpen" class="p-2 -ml-2 rounded-xl text-gray-500 hover:bg-gray-100 hover:text-gray-900 lg:hidden transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
            </button>

            {{-- Page Context / Greeting --}}
            <div class="hidden md:block">
                <h1 class="text-xl font-bold text-gray-800 leading-none">
                    Halo, {{ explode(' ', Auth::user()->name)[0] }} 👋
                </h1>
                <p class="text-xs text-gray-400 mt-1 font-medium">Selamat datang kembali di workspace Anda.</p>
            </div>
        </div>

        {{-- RIGHT SIDE: ACTIONS & PROFILE --}}
        <div class="flex items-center gap-3 sm:gap-5">
            
            {{-- 1. NOTIFICATION BELL (WRITER ONLY) --}}
            @if(Auth::user()->role === 'writer')
            <div x-data="{ open: false, count: 0, items: [], loading: false,
                    fetchCount() { fetch('{{ route('writer.notifications.count') }}').then(r=>r.json()).then(j=>{ this.count = j.count || 0 }).catch(()=>{}); },
                    async fetchSummary(){ this.loading = true; try{ const res = await fetch('{{ route('writer.notifications.summary') }}'); const json = await res.json(); this.items = json.data || []; }catch(e){} finally{ this.loading = false } }
                }"
                x-init="fetchCount(); setInterval(fetchCount, 30000)"
                class="relative">
                
                <button @click="open = !open; if(open) fetchSummary()" 
                        class="relative p-2.5 rounded-xl text-gray-400 hover:text-[#A65E2E] hover:bg-[#FFF0E6] transition-all duration-200 group">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h11z"/></svg>
                    
                    {{-- Red Dot Indicator --}}
                    <span x-show="count > 0" x-transition class="absolute top-2 right-2.5 w-2 h-2 bg-red-500 rounded-full ring-2 ring-white"></span>
                </button>

                {{-- Dropdown Panel --}}
                <div x-show="open" 
                     @click.away="open = false"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="absolute right-0 mt-3 w-80 sm:w-96 bg-white rounded-2xl shadow-2xl border border-gray-100 z-50 overflow-hidden">
                    
                    <div class="px-5 py-4 border-b border-gray-50 flex justify-between items-center bg-gray-50/50">
                        <h3 class="text-sm font-bold text-gray-800">Notifikasi</h3>
                        <button @click="fetchSummary()" class="p-1 rounded-md hover:bg-gray-200 text-gray-400 hover:text-gray-600 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        </button>
                    </div>

                    <div class="max-h-[320px] overflow-y-auto custom-scrollbar">
                        <template x-if="loading">
                            <div class="py-8 flex justify-center"><div class="w-6 h-6 border-2 border-gray-200 border-t-[#A65E2E] rounded-full animate-spin"></div></div>
                        </template>
                        
                        <template x-if="!loading && items.length === 0">
                            <div class="py-12 text-center">
                                <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3 text-gray-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                                </div>
                                <p class="text-xs text-gray-400 font-medium">Tidak ada notifikasi baru</p>
                            </div>
                        </template>

                        <template x-for="item in items" :key="item.id">
                            <a :href="item.link || '#'" 
                               @click.prevent="fetch('/writer/notifications/' + (item.type || 'notification_log') + '/' + item.id + '/read', {method:'POST', headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'}}).then(()=>{ item.read = true; fetchCount(); })"
                               class="block px-5 py-3.5 hover:bg-gray-50 border-b border-gray-50 transition-colors group">
                                <div class="flex gap-3">
                                    <div class="mt-1 w-2 h-2 rounded-full flex-shrink-0" :class="item.read ? 'bg-transparent' : 'bg-[#A65E2E]'"></div>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-800 group-hover:text-[#A65E2E] transition-colors" x-text="item.title"></p>
                                        <p class="text-xs text-gray-500 mt-1 line-clamp-1" x-text="item.action ? (item.action + (item.meta && item.meta.publish_status ? ' • ' + item.meta.publish_status : '')) : ''"></p>
                                        <p class="text-[10px] text-gray-400 mt-1.5 font-medium" x-text="(new Date(item.created_at)).toLocaleString()"></p>
                                    </div>
                                </div>
                            </a>
                        </template>
                    </div>
                    
                    <a href="{{ route('writer.notifications.index') }}" class="block p-3 text-center text-xs font-bold text-gray-500 hover:text-[#A65E2E] hover:bg-gray-50 transition-colors border-t border-gray-50 uppercase tracking-wider">
                        Lihat Semua
                    </a>
                </div>
            </div>
            @endif

            {{-- 2. PROFILE AREA --}}
            <div class="flex items-center gap-3 pl-3 md:pl-5 border-l border-gray-100">
                <div class="text-right hidden sm:block">
                    <div class="text-sm font-bold text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                        @if(Auth::user()->isSuperAdmin()) SUPER ADMIN
                        @elseif(Auth::user()->role === 'admin') ADMINISTRATOR
                        @else WRITER @endif
                    </div>
                </div>

                {{-- Avatar with Ring --}}
                <div class="h-10 w-10 md:h-11 md:w-11 rounded-full p-0.5 bg-gradient-to-tr from-gray-200 to-white shadow-sm">
                    <div class="h-full w-full rounded-full overflow-hidden bg-white">
                        @if(Auth::user()->avatar)
                            @php
                                $avatarPath = Auth::user()->avatar;
                                $storagePath = storage_path('app/public/' . $avatarPath);
                                $cacheBuster = file_exists($storagePath) ? '?v=' . filemtime($storagePath) : '?v=' . time();
                                $userInitial = strtoupper(substr(Auth::user()->name ?? 'A', 0, 1));
                            @endphp
                            <img src="{{ asset('storage/' . Auth::user()->avatar) }}{{ $cacheBuster }}"
                                 alt="avatar"
                                 class="w-full h-full object-cover"
                                 onerror="handleAvatarError(this, '{{ $userInitial }}')" />
                        @else
                            <div class="w-full h-full bg-[#1A1A1A] flex items-center justify-center text-white font-bold text-sm">
                                {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
</nav>

{{-- Avatar Fallback Script --}}
<script>
function handleAvatarError(imgElement, userInitial) {
    imgElement.onerror = null;
    imgElement.style.display = 'none';
    const fallbackDiv = document.createElement('div');
    fallbackDiv.className = 'w-full h-full bg-[#1A1A1A] flex items-center justify-center text-white font-bold text-sm';
    fallbackDiv.textContent = userInitial;
    if (imgElement.parentElement) {
        imgElement.parentElement.appendChild(fallbackDiv);
    }
}
</script>