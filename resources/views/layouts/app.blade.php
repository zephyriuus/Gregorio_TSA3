<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Astrelux POS') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="font-sans antialiased text-gray-900">
        <div
            class="min-h-screen"
            style="background: repeating-linear-gradient(
                90deg,
                #f4c2d0 0px,
                #f4c2d0 22px,
                #f9dfe6 22px,
                #f9dfe6 44px
            );"
        >
            @include('layouts.navigation')

            <main class="px-4 py-10">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>