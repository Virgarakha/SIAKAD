<header class="sticky top-0 z-20 flex items-center justify-between h-16 px-6 bg-white border-b border-gray-200 shrink-0">
    {{-- Left: Collapse Toggle + Topbar Navigation --}}
    <div class="flex items-center gap-4">
        {{-- Collapse Toggle --}}
        <button @click="sidebarOpen = !sidebarOpen"
            class="flex items-center gap-2 px-3 py-1.5 rounded-lg border border-gray-200 hover:bg-gray-50 transition-colors">
            <svg :class="sidebarOpen ? '' : 'rotate-180'"
                class="w-4 h-4 text-gray-500 transition-transform duration-300"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
            </svg>
        </button>

        {{-- Navigation Tabs + Dropdowns --}}
        <div class="flex items-center gap-1">
            {{-- Standalone Tabs --}}
            @foreach ($standaloneTabs as $group)
                <button @click="activeGroup = '{{ $group->slug }}'; window.location.href = '{{ $groupDashUrls[$group->slug] ?? '#' }}'"
                    :class="activeGroup === '{{ $group->slug }}'
                        ? 'text-[#447e8c] border-b-2 border-[#447e8c] font-medium'
                        : 'text-gray-500 hover:text-gray-700'"
                    class="px-4 py-4 text-sm transition-colors -mb-px whitespace-nowrap">
                    {{ $group->name }}
                </button>
            @endforeach

            {{-- Dropdown Groups --}}
            @foreach ($dropdownGroups as $dropdown)
                <div x-data="{ open: false }" class="relative"
                    @mouseenter="open = true" @mouseleave="open = false">
                    <button :class="{{ collect($dropdown->items)->pluck('slug')->map(fn($s) => "activeGroup === '$s'")->implode(' || ') }}
                            ? 'text-[#447e8c] font-medium' : 'text-gray-500 hover:text-gray-700'"
                        class="flex items-center gap-1 px-4 py-4 text-sm transition-colors whitespace-nowrap">
                        {{ $dropdown->label }}
                        <svg class="w-3.5 h-3.5 transition-transform" :class="open ? 'rotate-180' : ''"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="open" x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-1"
                        x-cloak
                        class="absolute top-full left-0 mt-0 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50">
                        @foreach ($dropdown->items as $item)
                            <button @click="activeGroup = '{{ $item->slug }}'; open = false; window.location.href = '{{ $groupDashUrls[$item->slug] ?? '#' }}'"
                                :class="activeGroup === '{{ $item->slug }}'
                                    ? 'bg-[#447e8c]/10 text-[#447e8c] font-medium'
                                    : 'text-gray-600 hover:bg-gray-50'"
                                class="w-full text-left px-4 py-2.5 text-sm transition-colors">
                                {{ $item->name }}
                            </button>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Right: Actions --}}
    <div class="flex items-center gap-3">
        {{-- Notifications --}}
        <button class="relative p-2 rounded-lg hover:bg-gray-100 transition-colors">
            <svg class="w-5 h-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
            <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full"></span>
        </button>

        {{-- User Avatar --}}
        <div class="flex items-center gap-2 pl-3 border-l border-gray-200">
            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()?->name ?? 'Admin') }}&background=447e8c&color=fff&size=32&font-size=0.4"
                class="w-8 h-8 rounded-full" alt="">
            <div class="hidden md:block">
                <p class="text-sm font-medium text-gray-700">{{ auth()->user()?->name ?? 'Admin' }}</p>
                <p class="text-xs text-gray-400">{{ auth()->user()?->getRoleNames()?->first() ?? 'Admin' }}</p>
            </div>
        </div>
    </div>
</header>
