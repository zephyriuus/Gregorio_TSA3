<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Tasks for Today' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div class="container">
        <header>
            <div class="logo">
                Tasks for Today
            </div>

            <nav>
                <a href="{{ url('/') }}">Home</a>
                <a href="{{ url('/tasks') }}">Tasks</a>
                <a href="{{ url('/profile') }}">Profile</a>
                <a href="{{ url('/about') }}">About</a>
            </nav>
        </header>

        <main>