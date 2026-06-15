<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Elden Ring') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=cinzel:400,600,700|eb-garamond:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        <div class="min-h-screen flex flex-col justify-center items-center px-4">

            <a href="{{ route('bosses.index') }}" class="er-title" style="font-size:1.75rem;margin-bottom:1.5rem;">
                ELDEN RING
            </a>

            <div class="w-full sm:max-w-md er-card p-8">
                {{ $slot }}
            </div>

            <a href="{{ route('bosses.index') }}" class="er-link" style="margin-top:1.5rem;font-size:0.85rem;">
                ← На главную
            </a>
        </div>
    </body>
</html>