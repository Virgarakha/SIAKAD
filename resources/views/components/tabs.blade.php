@props([
    'tabs' => [],
    'active' => null,
])

<div x-data="{ activeTab: '{{ $active ?? array_key_first($tabs) }}' }" {{ $attributes }}>
    <div class="border-b border-gray-200">
        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            @foreach($tabs as $key => $tab)
                <button
                    @click="activeTab = '{{ $key }}'"
                    :class="activeTab === '{{ $key }}'
                        ? 'border-blue-500 text-blue-600'
                        : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                    class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm"
                >
                    @if(isset($tab['icon']))
                        <span class="mdi {{ $tab['icon'] }} mr-2"></span>
                    @endif
                    {{ $tab['label'] }}
                </button>
            @endforeach
        </nav>
    </div>

    <div class="mt-4">
        @foreach($tabs as $key => $tab)
            <div x-show="activeTab === '{{ $key }}'" x-transition>
                {{ ${$key} ?? '' }}
            </div>
        @endforeach
    </div>
</div>
