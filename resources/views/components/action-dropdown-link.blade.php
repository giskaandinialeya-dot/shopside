@props(['color' => 'gray'])

@php
$colorClasses = [
    'gray' => 'text-gray-700 hover:bg-gray-100',
    'blue' => 'text-blue-600 hover:bg-blue-50',
    'yellow' => 'text-yellow-600 hover:bg-yellow-50',
    'red' => 'text-red-600 hover:bg-red-50',
];
@endphp

<a {{ $attributes->merge(['class' => 'block px-4 py-2 text-sm ' . ($colorClasses[$color] ?? $colorClasses['gray'])]) }} role="menuitem">
    {{ $slot }}
</a>
