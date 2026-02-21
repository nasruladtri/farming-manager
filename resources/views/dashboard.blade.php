<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h2 class="font-bold text-2xl text-gray-900 dark:text-gray-100 leading-tight tracking-tight">
                {{ __('Dashboard Utama') }}
            </h2>
            <div
                class="px-4 py-1.5 bg-indigo-50 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 font-semibold rounded-full text-sm inline-flex w-max shadow-sm border border-indigo-100 dark:border-indigo-800 items-center justify-center">
                {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto space-y-8">

            <!-- Welcome Banner -->
            <div class="relative overflow-hidden bg-indigo-600 rounded-3xl shadow-lg shadow-indigo-600/20">
                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-32 h-32 bg-white opacity-10 rounded-full blur-2xl">
                </div>
                <div
                    class="absolute bottom-0 left-0 -mb-4 -ml-4 w-24 h-24 bg-indigo-400 opacity-20 rounded-full blur-xl">
                </div>
                <div
                    class="absolute top-1/2 left-1/3 w-40 h-40 bg-purple-500 opacity-10 rounded-full blur-3xl mix-blend-screen">
                </div>

                <div class="relative z-10 p-8 sm:p-10 flex flex-col lg:flex-row items-center justify-between gap-8">
                    <div class="text-center lg:text-left">
                        <h3 class="text-3xl font-extrabold mb-3 text-white tracking-tight">Selamat Datang di Rendy Farm!
                            👋</h3>
                        <p class="text-indigo-100 text-lg max-w-2xl leading-relaxed">
                            Pantau keseluruhan operasional peternakan Anda dari satu layar. Kelola data pakan, populasi
                            ternak, dan lihat wawasan secara cepat dan presisi.
                        </p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-4 shrink-0 w-full lg:w-auto">
                        <a href="{{ route('farms.index') }}"
                            class="px-6 py-3.5 bg-white text-indigo-600 hover:bg-indigo-50 rounded-xl text-sm font-bold shadow-sm transition-all hover:shadow-md hover:-translate-y-0.5 text-center flex-1 lg:flex-none">
                            Kelola Peternakan
                        </a>
                        <a href="{{ route('reports.index') }}"
                            class="px-6 py-3.5 bg-indigo-700 hover:bg-indigo-800 text-white border border-indigo-500 rounded-xl text-sm font-bold shadow-sm transition-all hover:shadow-md hover:-translate-y-0.5 text-center flex-1 lg:flex-none">
                            Lihat Laporan
                        </a>
                    </div>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Card Total Peternakan -->
                <div
                    class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-300 rounded-3xl p-6 border border-gray-100 dark:border-gray-700/50 relative group">
                    <div
                        class="absolute -right-6 -top-6 w-24 h-24 bg-blue-50 dark:bg-blue-900/20 rounded-full group-hover:scale-150 transition-transform duration-500 ease-in-out opacity-50 pointer-events-none">
                    </div>
                    <div class="flex items-start justify-between relative z-10">
                        <div>
                            <div
                                class="text-sm font-bold uppercase tracking-widest text-gray-400 dark:text-gray-500 mb-2">
                                Total Peternakan</div>
                            <div class="text-4xl font-extrabold text-gray-900 dark:text-white">{{ $totalFarms }}</div>
                        </div>
                        <div
                            class="p-4 bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-2xl shadow-inner">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                </path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Card Batch Aktif -->
                <div
                    class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-300 rounded-3xl p-6 border border-gray-100 dark:border-gray-700/50 relative group">
                    <div
                        class="absolute -right-6 -top-6 w-24 h-24 bg-indigo-50 dark:bg-indigo-900/20 rounded-full group-hover:scale-150 transition-transform duration-500 ease-in-out opacity-50 pointer-events-none">
                    </div>
                    <div class="flex items-start justify-between relative z-10">
                        <div>
                            <div
                                class="text-sm font-bold uppercase tracking-widest text-gray-400 dark:text-gray-500 mb-2">
                                Batch Aktif</div>
                            <div class="text-4xl font-extrabold text-indigo-600 dark:text-indigo-400">{{ $activeBatches
                                }}</div>
                        </div>
                        <div
                            class="p-4 bg-indigo-100 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400 rounded-2xl shadow-inner">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Card Populasi Aktif -->
                <div
                    class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-300 rounded-3xl p-6 border border-gray-100 dark:border-gray-700/50 relative group">
                    <div
                        class="absolute -right-6 -top-6 w-24 h-24 bg-emerald-50 dark:bg-emerald-900/20 rounded-full group-hover:scale-150 transition-transform duration-500 ease-in-out opacity-50 pointer-events-none">
                    </div>
                    <div class="flex items-start justify-between relative z-10">
                        <div>
                            <div
                                class="text-sm font-bold uppercase tracking-widest text-gray-400 dark:text-gray-500 mb-2">
                                Populasi Aktif</div>
                            <div class="text-4xl font-extrabold text-emerald-600 dark:text-emerald-400">
                                {{ number_format($totalPopulation, 0, ',', '.') }}
                                <span class="text-base font-medium text-emerald-600/70 ml-1 tracking-normal">ekor</span>
                            </div>
                        </div>
                        <div
                            class="p-4 bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-400 rounded-2xl shadow-inner">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5">
                                </path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>