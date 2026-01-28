@props(['size' => 'default', 'centered' => false])

@php
    $sizes = [
        'small' => 'w-6 h-6',
        'default' => 'w-8 h-8',
        'large' => 'w-12 h-12',
    ];
    $iconSize = $sizes[$size] ?? $sizes['default'];
    
    $textSizes = [
        'small' => 'text-lg',
        'default' => 'text-2xl',
        'large' => 'text-3xl',
    ];
    $textSize = $textSizes[$size] ?? $textSizes['default'];
    
    $subtextSizes = [
        'small' => 'text-xs',
        'default' => 'text-sm',
        'large' => 'text-base',
    ];
    $subtextSize = $subtextSizes[$size] ?? $subtextSizes['default'];
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center space-x-3' . ($centered ? ' justify-center' : '')]) }}>
    <div class="bg-blue-600 rounded-lg p-2">
        <svg class="{{ $iconSize }} text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
        </svg>
    </div>
    <div>
        <h1 class="{{ $textSize }} font-bold text-gray-900">ShopSide</h1>
        <p class="{{ $subtextSize }} text-gray-500">Credit Management System</p>
    </div>
</div>
