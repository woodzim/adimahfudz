@extends('layouts.writer')

@section('content')
<div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Semua Notifikasi</h1>
        <p class="text-gray-600">Lihat riwayat lengkap notifikasi sistem Anda</p>
    </div>

    {{-- Notifications List --}}
    <div class="bg-white rounded-lg shadow overflow-hidden">
        @if ($notifications->isEmpty())
            <div class="p-12 text-center">
                <p class="text-gray-500 text-lg">Tidak ada notifikasi</p>
            </div>
        @else
            <div class="divide-y divide-gray-200">
                @foreach ($notifications as $notification)
                    <div class="p-4 hover:bg-gray-50 transition-colors">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                {{-- Title and Type Badge --}}
                                <div class="flex items-center gap-3 mb-2">
                                    @if($notification['link'])
                                        <a href="{{ $notification['link'] }}"
                                           onclick="markNotificationRead('{{ $notification['type'] }}', {{ $notification['id'] }}); return true;"
                                           class="text-sm font-semibold {{ $notification['read'] ? 'text-gray-500' : 'text-gray-900' }} hover:text-p300">
                                            {{ $notification['title'] }}
                                        </a>
                                    @else
                                        <span onclick="markNotificationRead('{{ $notification['type'] }}', {{ $notification['id'] }});"
                                              class="text-sm font-semibold {{ $notification['read'] ? 'text-gray-500' : 'text-gray-900' }} cursor-pointer">
                                            {{ $notification['title'] }}
                                        </span>
                                    @endif
                                    {{-- Type Badge --}}
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if ($notification['type'] === 'notification_log')
                                            bg-yellow-100 text-yellow-800
                                        @else
                                            bg-gray-100 text-gray-800
                                        @endif
                                    ">
                                        @if ($notification['type'] === 'notification_log')
                                            Notifikasi
                                        @else
                                            Lainnya
                                        @endif
                                    </span>

                                    {{-- Read/Unread Indicator --}}
                                    @if (!$notification['read'])
                                        <span class="inline-block w-2 h-2 rounded-full bg-p300"></span>
                                    @endif
                                </div>

                                {{-- Subtitle and Metadata --}}
                                <div class="text-sm text-gray-600 mb-1">
                                    {{ $notification['subtitle'] }}
                                    @if ($notification['action'])
                                        <span class="text-gray-500">• {{ $notification['action'] }}</span>
                                    @endif
                                </div>

                                {{-- Timestamp --}}
                                <div class="text-xs text-gray-500">
                                    {{ \Carbon\Carbon::parse($notification['updated_at'] ?? $notification['created_at'])->format('d M Y, H:i') }}
                                </div>
                            </div>

                            {{-- Action Link --}}
                            @if($notification['link'])
                                <a href="{{ $notification['link'] }}"
                                   onclick="markNotificationRead('{{ $notification['type'] }}', {{ $notification['id'] }}); return true;"
                                   class="ml-4 text-p300 hover:text-p400 text-sm font-semibold flex-shrink-0">
                                    Lihat →
                                </a>
                            @else
                                <span onclick="markNotificationRead('{{ $notification['type'] }}', {{ $notification['id'] }});"
                                      class="ml-4 text-gray-400 text-sm font-semibold flex-shrink-0 cursor-pointer">
                                    Dibaca
                                </span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Pagination --}}
    @if ($lastPage > 1)
        <div class="mt-8 flex justify-center items-center gap-2">
            {{-- Previous --}}
            @if ($page > 1)
                <a href="?page={{ $page - 1 }}" class="px-4 py-2 rounded-lg bg-gray-100 text-gray-900 hover:bg-gray-200 font-semibold">
                    ← Sebelumnya
                </a>
            @else
                <span class="px-4 py-2 rounded-lg bg-gray-100 text-gray-400 font-semibold">← Sebelumnya</span>
            @endif

            {{-- Page Numbers --}}
            <div class="flex gap-1">
                @for ($i = 1; $i <= $lastPage; $i++)
                    @if ($i == $page)
                        <span class="px-3 py-2 rounded-lg bg-p300 text-white font-semibold">{{ $i }}</span>
                    @else
                        <a href="?page={{ $i }}" class="px-3 py-2 rounded-lg bg-gray-100 text-gray-900 hover:bg-gray-200">{{ $i }}</a>
                    @endif
                @endfor
            </div>

            {{-- Next --}}
            @if ($page < $lastPage)
                <a href="?page={{ $page + 1 }}" class="px-4 py-2 rounded-lg bg-gray-100 text-gray-900 hover:bg-gray-200 font-semibold">
                    Berikutnya →
                </a>
            @else
                <span class="px-4 py-2 rounded-lg bg-gray-100 text-gray-400 font-semibold">Berikutnya →</span>
            @endif
        </div>
    @endif

    {{-- Back Button --}}
    <div class="mt-8 text-center">
        <a href="{{ route('writer.dashboard') }}" class="inline-flex items-center gap-2 text-p300 hover:text-p400 font-semibold">
            ← Kembali ke Dashboard
        </a>
    </div>
</div>

<script>
    function markNotificationRead(type, id) {
        // Silently mark as read in background
        fetch(`/writer/notifications/${type}/${id}/read`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({})
        }).catch(err => {
            // ignore
        });
    }
</script>
@endsection
