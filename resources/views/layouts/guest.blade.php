<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Rendy Farm') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="font-sans antialiased text-gray-900 bg-gray-50 dark:bg-gray-900 selection:bg-indigo-500 selection:text-white">
    <div class="min-h-screen flex w-full">

        <!-- Left Side: Image Image Showcase -->
        <div class="hidden lg:flex w-1/2 bg-indigo-900 relative items-center justify-center overflow-hidden">
            <!-- Background Image (Farming related) -->
            <img src="https://images.unsplash.com/photo-1548450847-8a9a5cc3968f?q=80&w=1920&auto=format&fit=crop"
                alt="Farming"
                class="absolute inset-0 w-full h-full object-cover mix-blend-overlay opacity-40 scale-105 hover:scale-100 transition-transform duration-10000 ease-out">

            <div class="relative z-10 text-center px-12 xl:px-24">
                <div
                    class="bg-white/10 p-4 rounded-2xl inline-block mb-6 backdrop-blur-md shadow-[0_0_40px_rgba(255,255,255,0.1)] border border-white/20">
                    <img src="{{ asset('images/logo.png') }}" alt="Rendy Farm Logo"
                        class="w-20 h-20 object-contain drop-shadow-lg">
                </div>
                <h1
                    class="text-4xl xl:text-5xl font-extrabold text-white tracking-tight mb-6 drop-shadow-md leading-tight">
                    Rendy Farm
                </h1>
                <p
                    class="text-lg xl:text-xl text-indigo-100/90 font-medium drop-shadow leading-relaxed max-w-lg mx-auto">
                    Platform cerdas untuk mengelola peternakan ayam petelur. Pantau populasi, kontrol pakan, dan
                    analisis performa harian secara instan.
                </p>
            </div>

            <!-- Decorative gradient -->
            <div class="absolute inset-0 bg-gradient-to-t from-indigo-900/90 via-transparent to-transparent z-0"></div>
        </div>

        <!-- Right Side: Auth Form Container -->
        <div
            class="w-full lg:w-1/2 flex flex-col justify-center px-6 sm:px-16 md:px-24 xl:px-32 py-12 relative bg-white dark:bg-gray-900 shadow-2xl z-20 overflow-y-auto">

            <!-- Mobile Logo -->
            <div class="lg:hidden flex justify-center mb-10">
                <a href="/" class="flex flex-col items-center gap-3">
                    <img src="{{ asset('images/logo.png') }}" alt="Rendy Farm Logo" class="w-16 h-16 object-contain">
                    <span class="text-2xl font-bold text-gray-900 dark:text-white tracking-tight">Rendy Farm</span>
                </a>
            </div>

            <div class="w-full max-w-md mx-auto">
                {{ $slot }}
            </div>
        </div>

    </div>
</body>

</html>