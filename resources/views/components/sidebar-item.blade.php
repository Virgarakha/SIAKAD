@props(['menu'])

@php
    $isActive = $menu->url && request()->is(ltrim($menu->url, '/') . '*');
@endphp

<a href="{{ $menu->url ?? '#' }}"
    class="flex items-center gap-3 px-3 py-2 rounded-lg transition-colors text-sm
        {{ $isActive
            ? 'bg-[#26353b] text-white'
            : 'hover:bg-[#223137] text-slate-400 hover:text-slate-200' }}">
    @if ($menu->icon)
        <span class="mdi {{ $menu->icon }} text-lg shrink-0 w-5 text-center"></span>
    @else
        <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $isActive ? 'bg-indigo-400' : 'bg-slate-600' }}"></span>
    @endif
    <span x-show="sidebarOpen" x-transition class="truncate">{{ $menu->name }}</span>
</a>
