<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-900 dark:text-gray-100 leading-tight tracking-tight">{{ __('Standar
            Kebutuhan Pakan') }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto space-y-6">

            <div
                class="bg-white dark:bg-gray-800 shadow-sm border border-gray-100 dark:border-gray-700/50 rounded-3xl overflow-hidden">
                <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-700/50">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Referensi Standar Pakan</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        Standar kebutuhan pakan per ekor (gram) berdasarkan umur minggu. Data ini digunakan sebagai
                        benchmark performa harian.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="bg-gray-50/70 dark:bg-gray-700/30">
                                <th
                                    class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-widest">
                                    Umur (Minggu)</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-widest">
                                    Standar Pakan (Gram/Ekor/Hari)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50">
                            @forelse ($standards as $standard)
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/20 transition-colors">
                                <td class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">
                                    <span
                                        class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 text-xs font-bold mr-2">
                                        {{ $standard->umur_minggu }}
                                    </span>
                                    Minggu ke-{{ $standard->umur_minggu }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-full bg-gray-100 dark:bg-gray-700 rounded-full h-2 max-w-[100px]">
                                            <div class="bg-indigo-500 h-2 rounded-full"
                                                style="width: {{ min(100, ($standard->gram_per_ekor_per_hari / 120) * 100) }}%">
                                            </div>
                                        </div>
                                        <span class="text-sm font-bold text-gray-900 dark:text-white">{{
                                            number_format($standard->gram_per_ekor_per_hari, 1, ',', '.') }}</span>
                                        <span class="text-xs text-gray-400">gram</span>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center gap-3">
                                        <div
                                            class="w-16 h-16 bg-gray-100 dark:bg-gray-700 rounded-2xl flex items-center justify-center">
                                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                        </div>
                                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Data standar
                                            pakan belum tersedia</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>