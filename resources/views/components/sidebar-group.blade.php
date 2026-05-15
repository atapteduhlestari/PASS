@props(['title', 'routes' => []])

@php
    // Cek apakah salah satu route dalam group ini sedang aktif
    $isActive = false;
    foreach ((array) $routes as $route) {
        if (request()->routeIs($route)) {
            $isActive = true;
            break;
        }
    }
@endphp

<div x-data="{ open: {{ $isActive ? 'true' : 'false' }} }" class="mt-4">
    <button @click="open = !open"
        class="w-full flex justify-between items-center px-3 py-2 text-xs font-semibold uppercase text-gray-500">
        {{ $title }}
        <svg class="w-4 h-4 transform" :class="open && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <div x-show="open" x-transition class="mt-1 space-y-1">
        {{ $slot }}
    </div>
</div>