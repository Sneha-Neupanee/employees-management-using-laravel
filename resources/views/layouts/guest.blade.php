<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'HR Desk') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-brand-950 bg-surface-50">
        <div class="min-h-screen flex flex-col justify-center items-center px-4 py-10">
            <div class="w-full sm:max-w-md">
                <a href="/">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-brand-900 text-white text-sm font-semibold">HR</span>
                        <div class="leading-tight">
                            <div class="text-sm font-semibold tracking-tight text-brand-950">HR Desk</div>
                            <div class="text-xs text-brand-900/70">Internal HR</div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="w-full sm:max-w-md card-surface px-6 py-6">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
