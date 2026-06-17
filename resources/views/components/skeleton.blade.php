@props([
    'type' => 'card', // card, table, text, image, circle
    'lines' => 3,
    'count' => 1,
])

@php
    $animateClass = 'animate-pulse bg-gray-200 rounded';
@endphp

<div {{ $attributes->merge(['class' => 'space-y-4']) }}>
    @for($i = 0; $i < $count; $i++)
        @if($type === 'card')
            <div class="bg-white rounded-lg shadow p-6 space-y-4">
                <div class="{{ $animateClass }} h-6 w-3/4"></div>
                <div class="{{ $animateClass }} h-4 w-full"></div>
                <div class="{{ $animateClass }} h-4 w-5/6"></div>
                <div class="{{ $animateClass }} h-4 w-4/6"></div>
            </div>
        @elseif($type === 'table')
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="p-4 space-y-3">
                    <div class="{{ $animateClass }} h-6 w-1/4"></div>
                    <div class="space-y-2">
                        @for($j = 0; $j < 5; $j++)
                            <div class="flex space-x-4">
                                <div class="{{ $animateClass }} h-4 w-1/6"></div>
                                <div class="{{ $animateClass }} h-4 w-2/6"></div>
                                <div class="{{ $animateClass }} h-4 w-2/6"></div>
                                <div class="{{ $animateClass }} h-4 w-1/6"></div>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
        @elseif($type === 'text')
            <div class="space-y-2">
                @for($j = 0; $j < $lines; $j++)
                    <div class="{{ $animateClass }} h-4 w-full"></div>
                @endfor
            </div>
        @elseif($type === 'image')
            <div class="{{ $animateClass }} h-48 w-full"></div>
        @elseif($type === 'circle')
            <div class="{{ $animateClass }} h-16 w-16 rounded-full"></div>
        @endif
    @endfor
</div>
