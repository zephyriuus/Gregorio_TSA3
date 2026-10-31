<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Tasks for Today' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <header>
        <div class="header-inner">
            <div class="logo">
                Astrelyx
            </div>

            <nav>
                <a href="{{ url('/') }}" class="{{ ($active ?? '') === 'home' ? 'active' : '' }}">Home</a>
                <a href="{{ url('/tasks') }}" class="{{ ($active ?? '') === 'tasks' ? 'active' : '' }}">Tasks</a>
                <a href="{{ url('/profile') }}" class="{{ ($active ?? '') === 'profile' ? 'active' : '' }}">Profile</a>
                <a href="{{ url('/about') }}" class="{{ ($active ?? '') === 'about' ? 'active' : '' }}">About</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <main>