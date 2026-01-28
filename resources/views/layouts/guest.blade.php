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
    <body class="font-sans text-gray-900 antialiased bg-gradient-to-br from-blue-50 via-white to-green-50">
        <div class="min-h-screen flex flex-col">
            <!-- Header -->
            <header class="bg-white shadow-sm">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                    <div class="flex justify-center">
                        <a href="/">
                            <x-app-logo />
                        </a>
                    </div>
                </div>
            </header>

            <!-- Main Content -->
            <div class="flex-grow flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
                <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white shadow-lg overflow-hidden sm:rounded-xl">
                    {{ $slot }}
                </div>
                
                <!-- Back to Home Link -->
                <div class="mt-6 text-center">
                    <a href="/" class="text-sm text-gray-600 hover:text-blue-600 transition">
                        ← Kembali ke Beranda
                    </a>
                </div>
            </div>

            <!-- Footer -->
            <footer class="bg-white border-t border-gray-200 py-6 mt-12">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center text-sm text-gray-500">
                        &copy; {{ date('Y') }} ShopSide. Aplikasi Pengelolaan Pembelian Kredit.
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
