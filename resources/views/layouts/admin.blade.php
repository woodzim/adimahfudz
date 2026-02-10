<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard - ADI MAHFUDZ WUHADJI')</title>
    
    {{-- Font & Scripts --}}
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')
</head>
<body class="bg-gray-50 font-sans text-gray-800" x-data="{ sidebarOpen: false }">

{{-- Sidebar Admin --}}
<x-admin.sidebar />

<div class="lg:ml-64 min-h-screen flex flex-col transition-all duration-300">
    
    {{-- Topbar Admin --}}
    <x-admin.topbar />

    {{-- Main Content --}}
    <main class="flex-1 p-6 lg:p-10 mt-10">
        
        @if(session('success'))
            <x-notification type="success" :message="session('success')" />
        @endif
        
        @if(session('error'))
            <x-notification type="error" :message="session('error')" />
        @endif
        
        @if(session('warning'))
            <x-notification type="warning" :message="session('warning')" />
        @endif
        
        @if(session('info'))
            <x-notification type="info" :message="session('info')" />
        @endif

        {{-- Page Header --}}
        @hasSection('header')
            <div class="mb-8">
                @yield('header')
            </div>
        @else
            <div class="mb-8">
                <h1 class="text-2xl md:text-3xl font-bold text-gray-900">@yield('page_title')</h1>
                @hasSection('page_description')
                    <p class="text-gray-600 mt-2">@yield('page_description')</p>
                @endif
            </div>
        @endif

        {{-- Content --}}
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="p-6 text-center text-xs text-gray-400 border-t border-gray-200">
        &copy; {{ date('Y') }} ADI MAHFUDZ WUHADJI Admin System. Hak Cipta Dilindungi.
    </footer>
</div>

{{-- Mobile Overlay --}}
<div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition.opacity class="fixed inset-0 bg-black/50 z-40 lg:hidden"></div>

{{-- Scripts --}}
@stack('scripts')
</body>
</html>