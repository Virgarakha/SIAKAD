@props([
    'type' => 'info', // success, error, warning, info
    'title' => null,
    'message' => null,
    'duration' => 5000, // milliseconds
    'position' => 'top-right', // top-right, top-left, bottom-right, bottom-left
])

@php
    $typeClasses = [
        'success' => 'bg-green-500',
        'error' => 'bg-red-500',
        'warning' => 'bg-yellow-500',
        'info' => 'bg-blue-500',
    ];

    $typeIcons = [
        'success' => 'mdi-check-circle',
        'error' => 'mdi-alert-circle',
        'warning' => 'mdi-alert',
        'info' => 'mdi-information',
    ];

    $positionClasses = [
        'top-right' => 'top-4 right-4',
        'top-left' => 'top-4 left-4',
        'bottom-right' => 'bottom-4 right-4',
        'bottom-left' => 'bottom-4 left-4',
    ];

    $bgClass = $typeClasses[$type] ?? $typeClasses['info'];
    $iconClass = $typeIcons[$type] ?? $typeIcons['info'];
    $posClass = $positionClasses[$position] ?? $positionClasses['top-right'];
@endphp

<div x-data="{ show: true }"
     x-show="show"
     x-init="setTimeout(() => show = false, {{ $duration }})"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 transform translate-x-full"
     x-transition:enter-end="opacity-100 transform translate-x-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100 transform translate-x-0"
     x-transition:leave-end="opacity-0 transform translate-x-full"
     {{ $attributes->merge(['class' => "fixed $posClass z-50 max-w-sm w-full"]) }}
>
    <div class="bg-white rounded-lg shadow-lg overflow-hidden border">
        <div class="flex items-start">
            <div class="{{ $bgClass }} px-3 py-4 flex items-center justify-center">
                <span class="mdi {{ $iconClass }} text-white text-2xl"></span>
            </div>
            <div class="flex-1 p-4">
                @if($title)
                    <p class="font-semibold text-gray-900">{{ $title }}</p>
                @endif
                @if($message)
                    <p class="text-sm text-gray-600 mt-1">{{ $message }}</p>
                @endif
                @if(isset($slot) && $slot->isNotEmpty())
                    <div class="text-sm text-gray-600 mt-1">{{ $slot }}</div>
                @endif
            </div>
            <button @click="show = false" class="p-4 text-gray-400 hover:text-gray-600">
                <span class="mdi mdi-close text-xl"></span>
            </button>
        </div>
        <div class="h-1 {{ $bgClass }}"
             x-data="{ progress: 100 }"
             x-init="
                 const interval = setInterval(() => {
                     progress -= (100 / ({{ $duration }} / 100));
                     if (progress <= 0) {
                         clearInterval(interval);
                     }
                 }, 100);
             "
             :style="`width: ${progress}%`"
        ></div>
    </div>
</div>
