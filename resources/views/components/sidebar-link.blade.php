@props(['active' => false])

<a {{ $attributes->merge([
    'class' => 'block px-3 py-2 rounded text-sm hover:bg-gray-200 ' .
    ($active ? 'bg-gray-200 font-semibold' : '')
]) }}>
    {{ $slot }}
</a>
