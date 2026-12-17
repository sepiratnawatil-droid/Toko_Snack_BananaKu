<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'BananaKu') }}</title>
        <link rel="icon" type="image/jpeg" href="{{ asset('assetsUser/img/logo-bananaku.jpg') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-[#4A2511] antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4" style="background: linear-gradient(135deg, #FFFDF7 0%, #FAF3E0 100%);">
            <div class="text-center">
                <a href="{{ route('user.beranda') }}" class="inline-flex flex-col items-center gap-2">
                    <img src="{{ asset('assetsUser/img/logo-bananaku.jpg') }}" alt="Logo BananaKu" class="h-16 w-16 rounded-2xl object-cover border border-[#EFE0BE] shadow-sm bg-white">
                    <span class="text-xl font-bold tracking-tight text-[#4A2511]">BananaKu</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-5 px-6 py-6 bg-white border border-[#EFE0BE] shadow-lg overflow-hidden rounded-2xl">
                {{ $slot }}
            </div>

            <div class="mt-4">
                <a href="{{ route('user.beranda') }}" class="text-sm font-medium text-[#7D685A] hover:text-[#4A2511] transition">
                    &larr; Kembali ke Beranda
                </a>
            </div>
        </div>
    </body>
</html>
