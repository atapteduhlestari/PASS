@props(['active' => false, 'href' => '#', 'icon' => null, 'marginLeft' => '0rem'])

@php
    $marginValue = $marginLeft;
    if ($marginLeft === '0rem' && isset($attributes['style'])) {
        preg_match('/margin-left:\s*([^;]+)/', $attributes['style'], $matches);
        if (isset($matches[1])) $marginValue = $matches[1];
    }
@endphp

<a {{ $attributes->merge(['href' => $href, 'class' => 'flex items-center gap-3 px-4 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 ' . ($active ? 'bg-indigo-50 text-indigo-700 shadow-sm' : 'text-gray-700 hover:text-indigo-600 hover:bg-gray-50')]) }} 
   style="margin-left: {{ $marginValue }}">
    @if($icon)
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"></path>
    </svg>
    @endif
    <span>{{ $slot }}</span>
</a>