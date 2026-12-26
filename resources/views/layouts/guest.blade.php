<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'LogMonitor') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-soc-bg text-soc-text">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
            <a href="/" class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-soc-primary flex items-center justify-center">
                    <x-icon name="shield" class="w-6 h-6 text-white" />
                </div>
                <span class="text-2xl font-bold">LogMonitor</span>
            </a>

            <div class="guest-card card w-full sm:max-w-md mt-6 px-6 py-6 animate-fade-in">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>