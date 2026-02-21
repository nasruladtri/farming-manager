<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Input Rekam Medis') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('health-records.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="batch_id"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Batch Aktif</label>
                            <select name="batch_id" id="batch_id" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
                                <option value="">-- Pilih Batch --</option>
                                @foreach ($batches as $batch)
                                <option value="{{ $batch->id }}" {{ old('batch_id')==$batch->id ? 'selected' : '' }}>
                                    {{ $batch->farm->nama_peternakan }} - {{ $batch->nama_batch }}
                                </option>
                                @endforeach
                            </select>
                            @error('batch_id')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="tanggal"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal
                                Observasi</label>
                            <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
                            @error('tanggal')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="gejala"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Gejala / Nama
                                Penyakit</label>
                            <input type="text" name="gejala" id="gejala" value="{{ old('gejala') }}" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
                            @error('gejala')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="penanganan"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Penanganan
                                (Obat/Vitamin)</label>
                            <textarea name="penanganan" id="penanganan" rows="2"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">{{ old('penanganan') }}</textarea>
                            @error('penanganan')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="catatan"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Catatan Lainnya
                                (Opsional)</label>
                            <textarea name="catatan" id="catatan" rows="2"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">{{ old('catatan') }}</textarea>
                            @error('catatan')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end gap-3 mt-6">
                            <a href="{{ route('health-records.index') }}"
                                class="px-4 py-2 bg-gray-200 text-gray-800 hover:bg-gray-300 rounded-md text-sm font-medium transition">Batal</a>
                            <button type="submit"
                                class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md text-sm font-medium transition">Simpan
                                Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>