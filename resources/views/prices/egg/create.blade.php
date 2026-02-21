<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Input Harga Telur') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('egg-prices.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="farm_id"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Pilih
                                Peternakan</label>
                            <select name="farm_id" id="farm_id" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
                                <option value="">-- Pilih Peternakan --</option>
                                @foreach ($farms as $farm)
                                <option value="{{ $farm->id }}" {{ old('farm_id')==$farm->id ? 'selected' : '' }}>
                                    {{ $farm->nama_peternakan }}
                                </option>
                                @endforeach
                            </select>
                            @error('farm_id')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="tanggal_berlaku"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Mulai
                                Berlaku</label>
                            <input type="date" name="tanggal_berlaku" id="tanggal_berlaku"
                                value="{{ old('tanggal_berlaku', date('Y-m-d')) }}" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
                            @error('tanggal_berlaku')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="harga_per_butir"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Harga Jual per Butir
                                (Rp)</label>
                            <input type="number" step="0.01" name="harga_per_butir" id="harga_per_butir"
                                value="{{ old('harga_per_butir') }}" required min="0"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Harga ini akan digunakan untuk
                                mengestimasi pendapatan mulai tanggal yang dipilih.</p>
                            @error('harga_per_butir')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end gap-3 mt-6">
                            <a href="{{ route('egg-prices.index') }}"
                                class="px-4 py-2 bg-gray-200 text-gray-800 hover:bg-gray-300 rounded-md text-sm font-medium transition">Batal</a>
                            <button type="submit"
                                class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md text-sm font-medium transition">Simpan
                                Harga</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>