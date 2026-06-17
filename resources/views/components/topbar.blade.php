<header class="sticky top-0 z-20 flex items-center justify-between h-16 px-6 bg-white border-b border-gray-200 shrink-0">
    {{-- Left: Collapse Toggle + Topbar Navigation Tabs --}}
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
            <span x-show="sidebarOpen" x-transition class="text-sm text-gray-500">Collapse</span>
        </button>

        {{-- Navigation Tabs --}}
        <div class="flex items-center gap-1">
            @foreach ($topbarGroups as $group)
                <button @click="activeGroup = '{{ $group->slug }}'"
                    :class="activeGroup === '{{ $group->slug }}'
                        ? 'text-indigo-600 border-b-2 border-indigo-600 font-medium'
                        : 'text-gray-500 hover:text-gray-700'"
                    class="px-4 py-4 text-sm transition-colors -mb-px">
                    {{ $group->name }}
                </button>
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
            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()?->name ?? 'Admin') }}&background=6366f1&color=fff&size=32&font-size=0.4"
                class="w-8 h-8 rounded-full" alt="">
            <div class="hidden md:block">
                <p class="text-sm font-medium text-gray-700">{{ auth()->user()?->name ?? 'Admin' }}</p>
                <p class="text-xs text-gray-400">{{ auth()->user()?->getRoleNames()?->first() ?? 'Admin' }}</p>
            </div>
        </div>
    </div>
</header>
