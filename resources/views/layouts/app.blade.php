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
    <body class="font-sans antialiased bg-[#F4F1EA] dark:bg-[#0F1115] text-[#111111] dark:text-[#F5F3EC] min-h-screen" x-data="{ sidebarOpen: false }">
        <div class="min-h-screen flex">
            {{-- Mobile Backdrop --}}
            <div x-show="sidebarOpen"
                 x-transition.opacity
                 @click="sidebarOpen = false"
                 class="fixed inset-0 z-30 bg-[#111111]/60 lg:hidden"
                 style="display: none;"></div>

            {{-- Left Sidebar --}}
            @include('layouts.sidebar')

            {{-- Main Content Column --}}
            <div class="flex-1 min-w-0 flex flex-col">
                {{-- Top Utility Header --}}
                <header class="sticky top-0 z-20 h-16 bg-white dark:bg-[#181C24] border-b-2 border-[#111111] dark:border-[#E6E2D8] px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3 min-w-0 flex-1">
                        <button type="button"
                                @click="sidebarOpen = true"
                                class="lg:hidden p-2 border-2 border-[#111111] dark:border-[#E6E2D8] bg-[#FACC15] text-[#111111] shadow-[2px_2px_0px_0px_#111111]"
                                aria-label="Buka menu navigasi">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <path d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>

                        @isset($header)
                            <div class="min-w-0 flex-1">
                                {{ $header }}
                            </div>
                        @endisset
                    </div>

                    <div class="shrink-0 flex items-center gap-2.5">
                        <x-notification-bell :notifications="$headerNotifications ?? collect()" />
                        <x-theme-toggle />
                    </div>
                </header>

                {{-- Page Content --}}
                <main class="flex-1 px-4 sm:px-6 lg:px-8 py-6 max-w-7xl w-full mx-auto">
                    <x-flash-message />
                    {{ $slot }}
                </main>
            </div>
        </div>

        <x-confirm-modal />
        @include('permintaans._detail-modal')
        @include('profile._modal')
    </body>
</html>
