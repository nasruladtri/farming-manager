<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Rendy Farm') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="font-sans antialiased text-gray-900 bg-gray-50 dark:bg-gray-900 dark:text-gray-100 flex h-screen overflow-hidden selection:bg-indigo-500 selection:text-white">

    <!-- Sidebar -->
    <aside
        class="w-72 flex-shrink-0 bg-white dark:bg-gray-900 border-r border-gray-200/60 dark:border-gray-800 hidden md:flex flex-col relative z-20 shadow-[4px_0_24px_rgba(0,0,0,0.02)]">
        <div class="h-20 flex items-center px-4 border-b border-gray-100 dark:border-gray-800/60">
            <img src="{{ asset('images/logo.png') }}" alt="Rendy Farm Logo" class="h-12 w-12 object-contain mr-2">
            <span class="text-xl font-extrabold text-gray-900 dark:text-white tracking-tight">Rendy Farm</span>
        </div>

        <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-8 custom-scrollbar">

            <!-- Dashboard Link -->
            <div>
                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-300 {{ request()->routeIs('dashboard') ? 'bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 shadow-sm shadow-indigo-100/50 dark:shadow-none' : 'hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('dashboard') ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-400' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                        </path>
                    </svg>
                    Dashboard Utama
                </a>
            </div>

            <!-- Pengaturan & Referensi -->
            <div class="space-y-1">
                <p
                    class="px-4 text-[0.65rem] font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-3">
                    Pengaturan & Referensi</p>
                <a href="{{ route('feed-standards.index') }}"
                    class="block px-4 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('feed-standards.*') ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400' : 'hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200' }}">Standar
                    Pakan</a>
                <a href="{{ route('vaccine-schedules.index') }}"
                    class="block px-4 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('vaccine-schedules.*') ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400' : 'hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200' }}">Jadwal
                    Vaksin</a>
            </div>

            <!-- Manajemen -->
            <div class="space-y-1">
                <p
                    class="px-4 text-[0.65rem] font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-3">
                    Manajemen</p>
                <a href="{{ route('farms.index') }}"
                    class="block px-4 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('farms.*') ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400' : 'hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200' }}">Data
                    Peternakan</a>
                <a href="{{ route('batches.index') }}"
                    class="block px-4 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('batches.*') ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400' : 'hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200' }}">Data
                    Batch</a>
            </div>

            <!-- Operasional -->
            <div class="space-y-1">
                <p
                    class="px-4 text-[0.65rem] font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-3">
                    Operasional</p>
                <a href="{{ route('egg-productions.index') }}"
                    class="block px-4 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('egg-productions.*') ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400' : 'hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200' }}">Produksi
                    Telur</a>
                <a href="{{ route('feed-usages.index') }}"
                    class="block px-4 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('feed-usages.*') ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400' : 'hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200' }}">Pemakaian
                    Pakan</a>
            </div>

            <!-- Kesehatan -->
            <div class="space-y-1">
                <p
                    class="px-4 text-[0.65rem] font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-3">
                    Kesehatan</p>
                <a href="{{ route('health-records.index') }}"
                    class="block px-4 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('health-records.*') ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400' : 'hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200' }}">Ayam
                    Sakit</a>
                <a href="{{ route('mortalities.index') }}"
                    class="block px-4 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('mortalities.*') ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400' : 'hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200' }}">Ayam
                    Mati</a>
            </div>

            <!-- Master Data & Laporan -->
            <div class="space-y-1 pb-6">
                <p
                    class="px-4 text-[0.65rem] font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-3">
                    Data & Laporan</p>
                <a href="{{ route('feed-prices.index') }}"
                    class="block px-4 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('feed-prices.*') ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400' : 'hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200' }}">Harga
                    Pakan</a>
                <a href="{{ route('egg-prices.index') }}"
                    class="block px-4 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('egg-prices.*') ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400' : 'hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200' }}">Harga
                    Telur</a>
                <a href="{{ route('reports.index') }}"
                    class="block px-4 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('reports.*') ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400' : 'hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200' }}">Laporan
                    Kinerja</a>
            </div>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 w-full h-full overflow-hidden flex flex-col bg-gray-50/50 dark:bg-gray-900">
        <!-- Top Navigation -->
        @include('layouts.navigation')

        <!-- Page Heading -->
        @isset($header)
        <header
            class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-md sticky top-0 z-10 border-b border-gray-200/50 dark:border-gray-800/50">
            <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        </header>
        @endisset

        <!-- Page Content -->
        <main class="flex-1 overflow-y-auto px-4 sm:px-6 lg:px-8 py-8 w-full max-w-7xl mx-auto">
            {{ $slot }}
        </main>
    </div>
</body>

</html>