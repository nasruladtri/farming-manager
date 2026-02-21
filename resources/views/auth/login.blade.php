<x-guest-layout>
    <div class="mb-8 text-center lg:text-left">
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Selamat Datang Kembali</h2>
        <p class="text-gray-500 dark:text-gray-400 text-sm">Silakan masukkan email dan kata sandi Anda untuk masuk ke
            sistem.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="font-medium text-gray-700 dark:text-gray-300" />
            <x-text-input id="email"
                class="block mt-2 w-full px-4 py-3 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow"
                type="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                placeholder="Masukkan alamat email" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Kata Sandi')"
                class="font-medium text-gray-700 dark:text-gray-300" />

            <x-text-input id="password"
                class="block mt-2 w-full px-4 py-3 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow"
                type="password" name="password" required autocomplete="current-password"
                placeholder="Masukkan kata sandi" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox"
                    class="rounded dark:bg-gray-800 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800 w-4 h-4"
                    name="remember">
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Ingat Saya') }}</span>
            </label>

            @if (Route::has('password.request'))
            <a class="text-sm font-semibold text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 dark:hover:text-indigo-300 transition-colors"
                href="{{ route('password.request') }}">
                {{ __('Lupa Kata Sandi?') }}
            </a>
            @endif
        </div>

        <div class="pt-2">
            <button type="submit"
                class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all hover:shadow-lg dark:focus:ring-offset-gray-900">
                {{ __('Masuk Sekarang') }}
            </button>
        </div>

        <div class="mt-6 text-center text-sm text-gray-600 dark:text-gray-400">
            Belum punya akun? <a href="{{ route('register') }}"
                class="font-semibold text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 transition-colors">Daftar
                di sini</a>
        </div>
    </form>
</x-guest-layout>