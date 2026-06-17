<aside :class="sidebarOpen ? 'w-[260px]' : 'w-[72px]'"
    class="fixed inset-y-0 left-0 z-30 flex flex-col bg-[#1f2b30] text-slate-300 transition-all duration-300 overflow-hidden">

    {{-- Logo --}}
    <div class="flex items-center h-16 px-4 shrink-0 border-b border-slate-700/50">
        <a href="/" class="flex items-center gap-3 overflow-hidden">
           <img class="w-40" src="{{ asset('assets/logo/logo.png') }}" alt="Logo">
        </a>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-0.5 sidebar-scroll">
        @foreach ($sidebarData as $group)
            <div x-show="activeGroup === '{{ $group->slug }}'" x-cloak>
                @foreach ($group->sidebarItems as $menu)
                    @if ($menu->type === 'divider')
                        <div x-show="sidebarOpen" class="pt-5 pb-2">
                            <span class="text-[11px] font-semibold uppercase tracking-widest text-slate-500">
                                {{ $menu->name }}
                            </span>
                        </div>
                    @elseif ($menu->children->count() > 0)
                        <div>
                            <button @click="toggleMenu({{ $menu->id }})"
                                class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#223137] transition-colors group">
                                <span class="mdi {{ $menu->icon }} text-lg text-slate-400 shrink-0 w-5 text-center"></span>
                                <span x-show="sidebarOpen" x-transition class="text-sm flex-1 text-left truncate">
                                    {{ $menu->name }}
                                </span>
                                <svg x-show="sidebarOpen" x-transition
                                    :class="openMenus.includes({{ $menu->id }}) ? 'rotate-90' : ''"
                                    class="w-4 h-4 text-slate-500 shrink-0 transition-transform duration-200"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>

                            <div x-show="openMenus.includes({{ $menu->id }}) && sidebarOpen"
                                x-collapse x-cloak
                                class="ml-[18px] pl-3 border-l border-slate-700/60 mt-0.5 space-y-0.5">
                                @foreach ($menu->children as $child)
                                    @if ($child->type === 'divider')
                                        <div class="pt-4 pb-1">
                                            <span class="text-[10px] font-semibold uppercase tracking-widest text-slate-600">
                                                {{ $child->name }}
                                            </span>
                                        </div>
                                    @else
                                        <x-sidebar-item :menu="$child" />
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @else
                        <x-sidebar-item :menu="$menu" />
                    @endif
                @endforeach
            </div>
        @endforeach
    </nav>

    {{-- User Profile --}}
    <div class="shrink-0 px-3 py-3 border-t border-slate-700/50">
        <div class="flex items-center gap-3">
            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()?->name ?? 'Admin') }}&background=6366f1&color=fff&size=36&font-size=0.4"
                class="w-9 h-9 rounded-full shrink-0" alt="">
            <div x-show="sidebarOpen" x-transition class="min-w-0">
                <p class="text-sm font-medium text-white truncate">{{ auth()->user()?->name ?? 'Admin' }}</p>
                <p class="text-xs text-slate-400 truncate">{{ auth()->user()?->email ?? 'admin@siakad.test' }}</p>
            </div>
        </div>
    </div>
</aside>
