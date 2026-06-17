@props([
    'title' => null,
    'value' => null,
    'icon' => null,
    'color' => 'blue', // blue, green, red, yellow, purple, gray
    'subtitle' => null,
    'link' => null,
    'linkText' => 'Lihat Detail',
])

@php
    $colorClasses = [
        'blue' => 'bg-blue-500',
        'green' => 'bg-green-500',
        'red' => 'bg-red-500',
        'yellow' => 'bg-yellow-500',
        'purple' => 'bg-purple-500',
        'gray' => 'bg-gray-500',
    ];

    $iconBgClass = $colorClasses[$color] ?? $colorClasses['blue'];
@endphp

<div {{ $attributes->merge(['class' => 'bg-white rounded-lg shadow-md overflow-hidden']) }}>
    <div class="p-6">
        <div class="flex items-center">
            @if($icon)
                <div class="flex-shrink-0">
                    <div class="{{ $iconBgClass }} rounded-lg p-3">
                        <span class="mdi {{ $icon }} text-white text-2xl"></span>
                    </div>
                </div>
            @endif

            <div class="ml-4 flex-1">
                @if($title)
                    <p class="text-sm font-medium text-gray-500">{{ $title }}</p>
                @endif
                @if($value)
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $value }}</p>
                @endif
                @if($subtitle)
                    <p class="text-sm text-gray-500 mt-1">{{ $subtitle }}</p>
                @endif
            </div>
        </div>

        @if($link)
            <div class="mt-4">
                <a href="{{ $link }}" class="text-sm font-medium text-blue-600 hover:text-blue-500">
                    {{ $linkText }}
                    <span class="mdi mdi-arrow-right ml-1"></span>
                </a>
            </div>
        @endif
    </div>
</div>
