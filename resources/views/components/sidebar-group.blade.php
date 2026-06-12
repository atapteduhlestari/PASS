@props(['title', 'icon' => null, 'routes' => [], 'marginLeft' => '0rem'])

@php
    $isActive = false;
    foreach((array)$routes as $route) {
        if(request()->routeIs($route)) {
            $isActive = true;
            break;
        }
    }
@endphp

<div x-data="{ open: {{ $isActive ? 'true' : 'false' }} }" class="mb-1" style="margin-left: {{ $marginLeft }}">
    <button @click="open = !open" 
            class="w-full flex items-center justify-between px-4 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 hover:bg-gray-50 {{ $isActive ? 'text-indigo-700 bg-indigo-50' : 'text-gray-700' }}">
        <div class="flex items-center gap-3">
            @if($icon)
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"></path>
            </svg>
            @endif
            <span>{{ $title }}</span>
        </div>
        <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
        </svg>
    </button>
    <div x-show="open" x-collapse class="pl-4 mt-1 space-y-1" style="margin-left: 0.5rem;">
        {{ $slot }}
    </div>
</div>