<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ auth()->user()->name ?? 'User' }} - {{ auth()->user()->role === 'writer' ? 'Writer' : 'Admin' }} Panel - ADI MAHFUDZ WUHADJI</title>

<meta name="csrf-token" content="{{ csrf_token() }}">
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])

@stack('styles') 
</head>
<body class="bg-gray-50 font-sans text-gray-800" x-data="{ sidebarOpen: false }">

{{-- Dynamic Sidebar based on role --}}
@if(auth()->user()->role === 'writer')
    <x-writer.sidebar />
@else
    <x-admin.sidebar />
@endif

<div class="lg:ml-64 min-h-screen flex flex-col transition-all duration-300">
    
    @if(auth()->user()->role === 'writer')
        <x-writer.navbar />
    @else
        <x-admin.topbar />
    @endif

    <main class="flex-1 p-6 lg:p-10 ">
        @yield('content')
    </main>

    <footer class="p-6 text-center text-xs text-gray-400">
        &copy; {{ date('Y') }} ADI MAHFUDZ WUHADJI {{ auth()->user()->role === 'writer' ? 'Writer' : 'Admin' }} Panel.
    </footer>

</div>

<div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition.opacity class="fixed inset-0 bg-black/50 z-40 lg:hidden"></div>

@stack('scripts') 

</body>
</html>