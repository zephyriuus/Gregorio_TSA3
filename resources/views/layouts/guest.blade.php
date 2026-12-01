<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel POS') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="font-sans antialiased text-gray-900">
        <div
            class="flex min-h-screen items-center justify-center px-4 py-10"
            style="background: repeating-linear-gradient(
                90deg,
                #f4c2d0 0px,
                #f4c2d0 22px,
                #f9dfe6 22px,
                #f9dfe6 44px
            );"
        >
            <div class="w-full max-w-md">

                <div class="mb-6 text-center">
                    <a href="/" class="inline-flex flex-col items-center">
                        <div class="rounded-full border-8 border-gray-800 bg-white px-8 py-4 shadow-lg">
                            <span class="font-serif text-3xl italic text-gray-800">
                                Astrelyx
                            </span>
                        </div>

                        <h1 class="mt-4 text-2xl font-bold uppercase tracking-widest text-gray-900">
                            Laravel POS
                        </h1>

                        <p class="mt-1 text-sm text-gray-700">
                            Point of Sale Management System
                        </p>
                    </a>
                </div>

                <div class="border-4 border-gray-800 bg-white p-6 shadow-2xl sm:rounded-lg sm:p-8">
                    {{ $slot }}
                </div>

                <p class="mt-5 text-center text-sm font-medium text-gray-800">
                    Secure account access
                </p>

            </div>
        </div>
    </body>
</html>