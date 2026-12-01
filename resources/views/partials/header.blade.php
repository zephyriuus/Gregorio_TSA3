<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Tasks for Today' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/tfa7.css') }}">
</head>

<body>
    <header>
        <div class="header-inner">
            <div class="logo">
                Astrelyx
            </div>

            <nav class="flex flex-wrap justify-center gap-3">
                <a
                    href="/"
                    class="{{ request()->is('/') ? 'bg-pink-700 text-white' : 'bg-white text-pink-600' }} rounded-full px-5 py-3 font-semibold hover:bg-pink-200"
                >
                    Home
                </a>

                <a
                    href="/tasks"
                    class="{{ request()->is('tasks*') ? 'bg-pink-700 text-white' : 'bg-white text-pink-600' }} rounded-full px-5 py-3 font-semibold hover:bg-pink-200"
                >
                    Tasks
                </a>

                <a
                    href="/profile"
                    class="{{ request()->is('profile*') ? 'bg-pink-700 text-white' : 'bg-white text-pink-600' }} rounded-full px-5 py-3 font-semibold hover:bg-pink-200"
                >
                    Profile
                </a>

                <a
                    href="/about"
                    class="{{ request()->is('about*') ? 'bg-pink-700 text-white' : 'bg-white text-pink-600' }} rounded-full px-5 py-3 font-semibold hover:bg-pink-200"
                >
                    About
                </a>

                <a
                    href="{{ route('customers.index') }}"
                    class="{{ request()->is('customers*') ? 'bg-pink-700 text-white' : 'bg-white text-pink-600' }} rounded-full px-5 py-3 font-semibold hover:bg-pink-200"
                >
                    Customers
                </a>

                <a
                    href="{{ route('users.index') }}"
                    class="{{ request()->is('users*') ? 'bg-pink-700 text-white' : 'bg-white text-pink-600' }} rounded-full px-5 py-3 font-semibold hover:bg-pink-200"
                >
                    Users
                </a>
            </nav>
        </div>
    </header>

    <div class="container">
        <main>