<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-papoypEkDwKkIvPqVfZ3hY0cE+vToYdRuGk6tuD9BlOfKYZRkXxl6CwNKroIpSkpO4C8I4d4EYU7kuXYEIb62g==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100">

    <div class="flex h-screen overflow-hidden">

        {{-- Sidebar (tetap penuh sampai bawah) --}}
        <aside class="w-64 bg-white hidden md:flex flex-col flex-shrink-0 border-r">
            @include('layouts.sidebar')
        </aside>

        {{-- Main content --}}
        <div class="flex-1 flex flex-col overflow-y-auto">
            {{-- Header --}}
            @if (isset($header))
                <header class="bg-white shadow pl-1 sticky top-0 z-30">
                    <div class="py-6 px-5 sm:px-8 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif


            {{-- Page Content --}}
            <main class="flex-1 px-4 py-6">
                <div class="max-w-7xl mx-auto">
                    {{ $slot }}
                </div>
            </main>

        </div>
    </div>
   {{-- STACK JS PER PAGE --}}
    @stack('scripts')
</body>
</html>
