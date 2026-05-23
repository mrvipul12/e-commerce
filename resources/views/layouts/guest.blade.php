<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'E-Commerce Shop') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased bg-gradient-to-br from-blue-50 via-white to-blue-50">
        <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
            <div class="w-full max-w-md">
                <!-- Logo & Branding -->
                <div class="text-center mb-8">
                    <a href="/" class="inline-flex items-center space-x-2">
                        <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold text-xl">E</span>
                        </div>
                        <span class="text-2xl font-bold text-gray-900">Shop</span>
                    </a>
                    <p class="mt-4 text-gray-600">Welcome to our store</p>
                </div>

                <!-- Auth Card -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
                    <!-- Card Content -->
                    <div class="px-6 sm:px-8 py-8">
                        {{ $slot }}
                    </div>

                    <!-- Divider -->
                    <div class="px-6 sm:px-8 py-4 bg-gray-50 border-t border-gray-100">
                        <div class="flex items-center space-x-2 text-sm text-gray-600">
                            <span>🛒 Secure & Fast Shopping</span>
                            <span>•</span>
                            <span>Free Shipping</span>
                        </div>
                    </div>
                </div>

                <!-- Footer Links -->
                <div class="mt-8 text-center space-y-2 text-sm text-gray-600">
                    <p><a href="/" class="text-blue-600 hover:text-blue-700 font-semibold">← Back to Home</a></p>
                </div>
            </div>
        </div>
    </body>
</html>
