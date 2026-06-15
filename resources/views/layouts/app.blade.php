<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Elden Ring') }}</title>

        <!-- Готические шрифты -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=cinzel:400,600,700|eb-garamond:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        <div class="min-h-screen flex flex-col">
            @include('layouts.navigation')

            @isset($header)
                <header style="background: linear-gradient(180deg,#15110a,#0d0b07); border-bottom:1px solid #4a3f29;">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            @if (session('success'))
                <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
                    <div class="er-flash">{{ session('success') }}</div>
                </div>
            @endif

            <main class="flex-1">
                {{ $slot }}
            </main>

            <footer class="er-footer">
                <div style="margin-bottom:0.5rem;">
                    <a href="{{ route('about') }}" class="er-link">О нас</a>
                    ·
                    <a href="{{ route('contacts') }}" class="er-link">Контакты</a>
                    ·
                    <a href="{{ route('articles.index') }}" class="er-link">Блог</a>
                </div>
                Бестиарий Междуземья · Elden Ring · {{ date('Y') }}
            </footer>
        </div>
    </body>
</html>
