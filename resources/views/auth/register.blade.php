<x-guest-layout>
    <div class="mb-8 text-center lg:text-left">
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Daftar Akun Baru</h2>
        <p class="text-gray-500 dark:text-gray-400 text-sm">Lengkapi data Anda di bawah ini untuk memulai Rendy Farm.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')"
                class="font-medium text-gray-700 dark:text-gray-300" />
            <x-text-input id="name"
                class="block mt-2 w-full px-4 py-3 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow"
                type="text" name="name" :value="old('name')" required autofocus autocomplete="name"
                placeholder="John Doe" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="font-medium text-gray-700 dark:text-gray-300" />
            <x-text-input id="email"
                class="block mt-2 w-full px-4 py-3 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow"
                type="email" name="email" :value="old('email')" required autocomplete="username"
                placeholder="alamat@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Kata Sandi')"
                class="font-medium text-gray-700 dark:text-gray-300" />

            <x-text-input id="password"
                class="block mt-2 w-full px-4 py-3 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow"
                type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Kata Sandi')"
                class="font-medium text-gray-700 dark:text-gray-300" />

            <x-text-input id="password_confirmation"
                class="block mt-2 w-full px-4 py-3 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow"
                type="password" name="password_confirmation" required autocomplete="new-password"
                placeholder="Ketik ulang kata sandi" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="pt-4">
            <button type="submit"
                class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all hover:shadow-lg dark:focus:ring-offset-gray-900">
                {{ __('Daftar Sekarang') }}
            </button>
        </div>

        <div class="mt-6 text-center text-sm text-gray-600 dark:text-gray-400">
            Sudah memiliki akun? <a href="{{ route('login') }}"
                class="font-semibold text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 transition-colors">Masuk
                di sini</a>
        </div>
    </form>
</x-guest-layout>