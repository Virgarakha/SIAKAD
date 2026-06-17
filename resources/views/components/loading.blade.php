@props([
    'type' => 'spinner', // spinner, dots, pulse
    'size' => 'md', // sm, md, lg
    'text' => null,
    'overlay' => false,
])

@php
    $sizeClasses = [
        'sm' => 'w-5 h-5',
        'md' => 'w-8 h-8',
        'lg' => 'w-12 h-12',
    ];

    $sizeClass = $sizeClasses[$size] ?? $sizeClasses['md'];
@endphp

<div {{ $attributes->merge(['class' => $overlay ? 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50' : 'flex flex-col items-center justify-center p-4']) }}>
    <div class="flex items-center justify-center">
        @if($type === 'spinner')
            <div class="{{ $sizeClass }} border-4 border-gray-300 border-t-blue-600 rounded-full animate-spin"></div>
        @elseif($type === 'dots')
            <div class="flex space-x-2">
                <div class="{{ $sizeClass }} bg-blue-600 rounded-full animate-bounce" style="animation-delay: 0s"></div>
                <div class="{{ $sizeClass }} bg-blue-600 rounded-full animate-bounce" style="animation-delay: 0.1s"></div>
                <div class="{{ $sizeClass }} bg-blue-600 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
            </div>
        @elseif($type === 'pulse')
            <div class="{{ $sizeClass }} bg-blue-600 rounded-full animate-pulse"></div>
        @endif
    </div>

    @if($text)
        <p class="mt-4 text-gray-600 text-sm">{{ $text }}</p>
    @endif
</div>
