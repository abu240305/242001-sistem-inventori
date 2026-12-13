<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Sistem Manajemen Inventori') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=public-sans:400,500,600,700,800|jetbrains-mono:500,700&display=swap" rel="stylesheet" />

        <!-- Theme Init (Anti-FOUC) -->
        <x-theme-script />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-[#F4F1EA] dark:bg-[#0F1115] text-[#111111] dark:text-[#F5F3EC]">
        <div class="min-h-screen flex flex-col justify-between p-4 sm:p-6">
            <div class="flex items-center justify-between max-w-md w-full mx-auto">
                <a href="/" class="flex items-center gap-2.5 text-[#111111] dark:text-[#F5F3EC]">
                    <x-application-logo class="w-9 h-9" />
                    <span class="font-extrabold tracking-tight uppercase text-base">Sistem Inventori</span>
                </a>
                <x-theme-toggle :compact="true" />
            </div>

            <div class="w-full sm:max-w-md mx-auto my-8 nb-card p-6 sm:p-8">
                {{ $slot }}
            </div>

            <div class="text-center text-xs font-mono text-[#4B4B45] dark:text-[#A3A8B8]">
                Sistem Manajemen Inventori &bull; Laravel
            </div>
        </div>
    </body>
</html>
