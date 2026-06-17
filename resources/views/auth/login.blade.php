<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login - {{ config('app.name', 'SIAKAD') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="font-sans antialiased">
    <div x-data="{ showPassword: false, loading: false }" class="flex min-h-screen">

        {{-- Left: Background Image --}}
        <div class="hidden lg:flex lg:w-1/2 relative bg-cover bg-center"
            style="background-image: url('{{ asset('assets/background/login.png') }}')">
        </div>

        {{-- Right: Login Form --}}
        <div class="w-full lg:w-1/2 flex items-center justify-center bg-white px-6 py-12">
            <div class="w-full max-w-md">
                {{-- Logo & Title --}}
                <div class="text-center mb-10">
                    <div class="flex justify-center mb-5">
                        <img src="{{ asset('assets/logo/logo.png') }}" alt="Logo" class="h-16">
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">SIAKAD</h2>
                    <p class="text-sm text-gray-500 mt-1">Sistem Informasi Akademik</p>
                </div>

                {{-- Form Heading --}}
                <h3 class="text-xl font-semibold text-gray-800 mb-6">Login ke Akun Anda</h3>

                {{-- Error Messages --}}
                @if ($errors->any())
                    <div class="mb-5 p-4 rounded-lg bg-red-50 border border-red-200">
                        <div class="flex items-start gap-3">
                            <span class="mdi mdi-alert-circle-outline text-red-500 text-xl mt-0.5"></span>
                            <div class="text-sm text-red-700">
                                @foreach ($errors->all() as $error)
                                    <p>{{ $error }}</p>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                @if (session('status'))
                    <div class="mb-5 p-4 rounded-lg bg-green-50 border border-green-200">
                        <p class="text-sm text-green-700">{{ session('status') }}</p>
                    </div>
                @endif

                {{-- Login Form --}}
                <form method="POST" action="{{ route('login') }}" @submit="loading = true">
                    @csrf

                    {{-- Email / Username --}}
                    <div class="mb-5">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Email
                        </label>
                        <input id="email" type="text" name="email" value="{{ old('email') }}"
                            required autofocus autocomplete="username"
                            placeholder="Masukkan email Anda"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#447e8c] focus:border-transparent transition">
                    </div>

                    {{-- Password --}}
                    <div class="mb-5">
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Password
                        </label>
                        <div class="relative">
                            <input id="password" :type="showPassword ? 'text' : 'password'" name="password"
                                required autocomplete="current-password"
                                placeholder="Masukkan password Anda"
                                class="w-full px-4 py-3 pr-12 rounded-lg border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#447e8c] focus:border-transparent transition">
                            <button type="button" @click="showPassword = !showPassword"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition">
                                <span :class="showPassword ? 'mdi mdi-eye-off-outline' : 'mdi mdi-eye-outline'" class="text-xl"></span>
                            </button>
                        </div>
                    </div>

                    {{-- Submit --}}
                    <button type="submit" :disabled="loading"
                        class="w-full py-3 px-4 rounded-lg bg-[#447e8c] hover:bg-[#375f69] text-white font-semibold text-sm tracking-wide transition-colors disabled:opacity-70 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                        <svg x-show="loading" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        <span>MASUK</span>
                    </button>
                </form>

                {{-- Footer Links --}}
                <div class="mt-6 text-center">
                    <a href="#" class="text-sm text-[#447e8c] hover:text-[#447e8c] hover:underline transition">
                        Lupa Password? Klik Disini
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
