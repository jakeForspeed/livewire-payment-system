<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Mini Shop' }}</title>
    @vite('resources/js/app.js')
    @livewireStyles
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900 min-h-screen flex flex-col items-center">

    <!-- Header -->
    <header class="w-full max-w-4xl flex justify-between items-center p-6">
        <a href="{{ route('home') }}" class="font-bold text-xl">My Shop</a>
        <div>
            @auth
                <a href="{{ route('dashboard') }}" class="text-blue-600 font-semibold">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="text-blue-600 font-semibold">Login</a>
            @endauth
            <a href="{{ route('carts.index') }}" class="ml-4 text-blue-600 font-semibold">
                <livewire:cart-count />
            </a>
        </div>
    </header>

    <main class="w-full flex-1 max-w-4xl p-6">
        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>
