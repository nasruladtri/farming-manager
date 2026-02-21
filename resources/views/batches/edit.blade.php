<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Batch') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('batches.update', $batch) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="farm_id"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Peternakan</label>
                            <select name="farm_id" id="farm_id" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
                                @foreach ($farms as $farm)
                                <option value="{{ $farm->id }}" {{ old('farm_id', $batch->farm_id) == $farm->id ?
                                    'selected' : '' }}>{{ $farm->nama_peternakan }}</option>
                                @endforeach
                            </select>
                            @error('farm_id')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="nama_batch"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Batch</label>
                            <input type="text" name="nama_batch" id="nama_batch"
                                value="{{ old('nama_batch', $batch->nama_batch) }}" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
                            @error('nama_batch')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="tanggal_mulai"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Mulai (Chick
                                In)</label>
                            <input type="date" name="tanggal_mulai" id="tanggal_mulai"
                                value="{{ old('tanggal_mulai', $batch->tanggal_mulai) }}" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
                            @error('tanggal_mulai')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="jumlah_awal"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Jumlah Awal
                                (Ekor)</label>
                            <input type="number" name="jumlah_awal" id="jumlah_awal"
                                value="{{ old('jumlah_awal', $batch->jumlah_awal) }}" required min="1"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
                            @error('jumlah_awal')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="harga_beli_per_ekor"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Harga Beli Per Ekor
                                (Rp)</label>
                            <input type="number" step="0.01" name="harga_beli_per_ekor" id="harga_beli_per_ekor"
                                value="{{ old('harga_beli_per_ekor', $batch->harga_beli_per_ekor) }}" required min="0"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
                            @error('harga_beli_per_ekor')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="status"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                            <select name="status" id="status" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
                                <option value="aktif" {{ old('status', $batch->status) == 'aktif' ? 'selected' : ''
                                    }}>Aktif</option>
                                <option value="panen" {{ old('status', $batch->status) == 'panen' ? 'selected' : ''
                                    }}>Panen / Selesai</option>
                                <option value="afkir" {{ old('status', $batch->status) == 'afkir' ? 'selected' : ''
                                    }}>Afkir</option>
                            </select>
                            @error('status')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end gap-3 mt-6">
                            <a href="{{ route('batches.index') }}"
                                class="px-4 py-2 bg-gray-200 text-gray-800 hover:bg-gray-300 rounded-md text-sm font-medium transition">Batal</a>
                            <button type="submit"
                                class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md text-sm font-medium transition">Simpan
                                Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>