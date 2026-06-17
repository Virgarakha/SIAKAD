@props([
    'items' => [],
    'separator' => '/',
    'homeUrl' => route('dashboard'),
    'homeLabel' => 'Dashboard',
])

<nav {{ $attributes->merge(['class' => 'flex mb-4']) }} aria-label="Breadcrumb">
    <ol class="inline-flex items-center space-x-1 md:space-x-3 text-sm">
        <li class="inline-flex items-center">
            <a href="{{ $homeUrl }}" class="inline-flex items-center text-gray-700 hover:text-blue-600">
                <span class="mdi mdi-home text-lg mr-1"></span>
                {{ $homeLabel }}
            </a>
        </li>

        @foreach($items as $item)
            <li>
                <div class="flex items-center">
                    <span class="text-gray-400 mx-2">{{ $separator }}</span>
                    @if(isset($item['url']) && !$loop->last)
                        <a href="{{ $item['url'] }}" class="text-gray-700 hover:text-blue-600">
                            @if(isset($item['icon']))
                                <span class="mdi {{ $item['icon'] }} text-lg mr-1"></span>
                            @endif
                            {{ $item['label'] }}
                        </a>
                    @else
                        <span class="text-gray-500 font-medium">
                            @if(isset($item['icon']))
                                <span class="mdi {{ $item['icon'] }} text-lg mr-1"></span>
                            @endif
                            {{ $item['label'] }}
                        </span>
                    @endif
                </div>
            </li>
        @endforeach
    </ol>
</nav>
