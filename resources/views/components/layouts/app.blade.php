<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'SIAKAD') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="bg-gray-100 font-sans antialiased">
    <div x-data="{
        sidebarOpen: true,
        activeGroup: '{{ $activeGroupSlug ?? 'main-menu' }}',
        openMenus: {{ json_encode($defaultOpenMenus ?? []) }},
        toggleMenu(id) {
            if (this.openMenus.includes(id)) {
                this.openMenus = this.openMenus.filter(m => m !== id);
            } else {
                this.openMenus.push(id);
            }
        }
    }" class="min-h-screen">

        <x-sidebar />

        <div :class="sidebarOpen ? 'ml-[260px]' : 'ml-[72px]'" class="transition-all duration-300 min-h-screen flex flex-col">
            <x-topbar />

            <main class="flex-1 p-6">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
