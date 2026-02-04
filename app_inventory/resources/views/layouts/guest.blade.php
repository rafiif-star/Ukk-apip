<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-50">
            <div>
                <a href="/" class="inline-flex items-center gap-3">
                    <svg class="w-10 h-10 text-gray-900" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M6 2a1 1 0 00-1 1v2h14V3a1 1 0 00-1-1H6z"/>
                        <path d="M4 6a1 1 0 011-1h14a1 1 0 011 1v2H4V6z"/>
                        <path d="M4 9h16v9a2 2 0 01-2 2H6a2 2 0 01-2-2V9z"/>
                        <path d="M9 12a1 1 0 100 2 1 1 0 000-2zm6 0a1 1 0 100 2 1 1 0 000-2z"/>
                    </svg>
                    <span class="text-3xl font-bold text-gray-900">Inventory</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
