<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-900 dark:text-gray-100 leading-tight tracking-tight">{{ __('Laporan
            Kinerja Harian') }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto space-y-6">

            <div
                class="bg-white dark:bg-gray-800 shadow-sm border border-gray-100 dark:border-gray-700/50 rounded-3xl overflow-hidden print:hidden">
                <div class="p-6">
                    <form action="{{ route('reports.index') }}" method="GET"
                        class="flex flex-col md:flex-row gap-4 items-end">
                        <div class="w-full md:w-1/3">
                            <label for="batch_id"
                                class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-2">Pilih
                                Batch</label>
                            <select name="batch_id" id="batch_id" required
                                class="w-full rounded-xl border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/50 text-sm focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                                <option value="">-- Pilih Batch --</option>
                                @foreach ($batches as $batch)
                                <option value="{{ $batch->id }}" {{ request('batch_id')==$batch->id ? 'selected' : ''
                                    }}>
                                    {{ $batch->farm->nama_peternakan }} - {{ $batch->nama_batch }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="w-full md:w-1/4">
                            <label for="start_date"
                                class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-2">Dari
                                Tanggal</label>
                            <input type="date" name="start_date" id="start_date" value="{{ $startDate }}" required
                                class="w-full rounded-xl border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/50 text-sm focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                        </div>
                        <div class="w-full md:w-1/4">
                            <label for="end_date"
                                class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-2">Sampai
                                Tanggal</label>
                            <input type="date" name="end_date" id="end_date" value="{{ $endDate }}" required
                                class="w-full rounded-xl border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/50 text-sm focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                        </div>
                        <div class="w-full md:w-auto flex gap-2">
                            <button type="submit"
                                class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-bold transition-all shadow-sm">
                                Tampilkan
                            </button>

                            @if(count($reports) > 0)
                            <button type="submit" formaction="{{ route('reports.export') }}"
                                class="px-4 py-2 bg-emerald-100 hover:bg-emerald-200 text-emerald-800 rounded-xl text-xs font-bold transition-all border border-emerald-200">
                                CSV
                            </button>
                            <button type="button" onclick="window.print()"
                                class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-xl text-xs font-bold transition-all border border-gray-200">
                                PDF
                            </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            @if(count($reports) > 0)
            <div
                class="bg-white dark:bg-gray-800 shadow-sm border border-gray-100 dark:border-gray-700/50 rounded-3xl overflow-hidden">
                <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-700/50">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Produktivitas: {{
                        $selectedBatch->nama_batch }}</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">
                        Periode {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} — {{
                        \Carbon\Carbon::parse($endDate)->format('d M Y') }}
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50/70 dark:bg-gray-700/30">
                                <th
                                    class="px-4 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-widest">
                                    Tgl</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-widest">
                                    Umur</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-widest text-center">
                                    Ayam</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-bold text-red-500 uppercase tracking-widest text-center">
                                    Mati</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-widest text-center">
                                    Telur</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-widest">
                                    Konsumsi</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-widest">
                                    Std Pakan</th>
                                <th
                                    class="px-4 py-3 text-right text-xs font-bold text-indigo-600 dark:text-indigo-400 uppercase tracking-widest">
                                    Laba/Rugi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50">
                            @foreach ($reports as $r)
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/20 transition-colors">
                                <td class="px-4 py-4 whitespace-nowrap font-medium">{{
                                    \Carbon\Carbon::parse($r['tanggal'])->format('d M') }}</td>
                                <td class="px-4 py-4 whitespace-nowrap text-gray-500">{{ $r['umur_minggu'] }}m {{
                                    $r['umur_hari'] }}h</td>
                                <td
                                    class="px-4 py-4 whitespace-nowrap text-center font-bold text-gray-900 dark:text-white">
                                    {{ number_format($r['populasi_aktif']) }}</td>
                                <td class="px-4 py-4 whitespace-nowrap text-center">
                                    @if($r['mortalitas_hari_ini'] > 0)
                                    <span class="text-red-600 font-bold">{{ $r['mortalitas_hari_ini'] }}</span>
                                    @else
                                    <span class="text-gray-300">—</span>
                                    @endif
                                </td>
                                <td
                                    class="px-4 py-4 whitespace-nowrap text-center font-bold text-emerald-600 dark:text-emerald-400">
                                    {{ number_format($r['produksi_telur_butir']) }}</td>
                                <td class="px-4 py-4 whitespace-nowrap font-medium text-gray-700 dark:text-gray-300">{{
                                    number_format($r['konsumsi_pakan_kg'], 1) }} <span
                                        class="text-xs text-gray-400">kg</span></td>
                                <td class="px-4 py-4 whitespace-nowrap text-gray-400 italic">{{
                                    number_format($r['standar_pakan_kg'], 1) }} <span
                                        class="text-xs text-gray-400">kg</span></td>
                                <td class="px-4 py-4 text-right whitespace-nowrap">
                                    <span
                                        class="font-extrabold {{ $r['laba_rugi'] >= 0 ? 'text-emerald-700 dark:text-emerald-400' : 'text-red-600 dark:text-red-400' }}">
                                        Rp {{ number_format($r['laba_rugi'], 0, ',', '.') }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @elseif($selectedBatchId)
            <div
                class="bg-white dark:bg-gray-800 shadow-sm border border-gray-100 dark:border-gray-700/50 rounded-3xl p-12 text-center">
                <div class="flex flex-col items-center gap-3">
                    <div
                        class="w-16 h-16 bg-gray-50 dark:bg-gray-700 rounded-full flex items-center justify-center text-2xl">
                        📊</div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Pilih rentang tanggal yang sesuai
                        atau periksa apakah data operasional batch tersebut sudah di-input.</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>