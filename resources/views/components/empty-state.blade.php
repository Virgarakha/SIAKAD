@props([
    'icon' => 'mdi-inbox-outline',
    'title' => 'Tidak ada data',
    'description' => null,
    'action' => null,
    'actionText' => 'Tambah Data',
    'actionUrl' => null,
])

<div {{ $attributes->merge(['class' => 'text-center py-12']) }}>
    <div class="flex justify-center mb-4">
        <span class="mdi {{ $icon }} text-6xl text-gray-300"></span>
    </div>

    <h3 class="text-lg font-medium text-gray-900 mb-2">{{ $title }}</h3>

    @if($description)
        <p class="text-sm text-gray-500 mb-6 max-w-md mx-auto">{{ $description }}</p>
    @endif

    @if($action)
        @if($actionUrl)
            <a href="{{ $actionUrl }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                <span class="mdi mdi-plus mr-2"></span>
                {{ $actionText }}
            </a>
        @else
            <button {{ $action->attributes->merge(['class' => 'inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors']) }}>
                <span class="mdi mdi-plus mr-2"></span>
                {{ $actionText }}
            </button>
        @endif
    @endif
</div>
