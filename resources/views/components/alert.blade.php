@props([
    'type' => 'info', // success, error, warning, info
    'title' => null,
    'message' => null,
    'dismissible' => true,
    'icon' => null,
])

@php
    $typeClasses = [
        'success' => 'bg-green-50 border-green-400 text-green-800',
        'error' => 'bg-red-50 border-red-400 text-red-800',
        'warning' => 'bg-yellow-50 border-yellow-400 text-yellow-800',
        'info' => 'bg-blue-50 border-blue-400 text-blue-800',
    ];

    $typeIcons = [
        'success' => 'mdi-check-circle',
        'error' => 'mdi-alert-circle',
        'warning' => 'mdi-alert',
        'info' => 'mdi-information',
    ];

    $classes = $typeClasses[$type] ?? $typeClasses['info'];
    $defaultIcon = $icon ?? ($typeIcons[$type] ?? 'mdi-information');
@endphp

<div {{ $attributes->merge(['class' => "border-l-4 p-4 mb-4 rounded $classes"]) }}
     @if($dismissible)
         x-data="{ show: true }"
         x-show="show"
         x-transition
     @endif
>
    <div class="flex items-start">
        <div class="flex-shrink-0">
            <span class="mdi {{ $defaultIcon }} text-xl"></span>
        </div>
        <div class="ml-3 flex-1">
            @if($title)
                <p class="font-semibold">{{ $title }}</p>
            @endif
            @if($message)
                <p class="text-sm mt-1">{{ $message }}</p>
            @endif
            @if(isset($slot) && $slot->isNotEmpty())
                <div class="text-sm mt-1">{{ $slot }}</div>
            @endif
        </div>
        @if($dismissible)
            <button @click="show = false" class="ml-3 flex-shrink-0 text-current opacity-70 hover:opacity-100">
                <span class="mdi mdi-close text-xl"></span>
            </button>
        @endif
    </div>
</div>
