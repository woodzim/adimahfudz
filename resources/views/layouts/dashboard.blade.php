<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - ADI MAHFUDZ WUHADJI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900 bg-white">
    <x-admin.navbar />
    <div class="flex">
        <x-admin.sidebar />
        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>
</body>
</html>
