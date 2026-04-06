<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Molina Estate') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-300 bg-slate-950 selection:bg-indigo-500 selection:text-white">
        <div class="min-h-screen relative overflow-hidden">
            <div class="absolute top-0 right-0 w-[50%] h-[50%] bg-indigo-900/10 rounded-full blur-[150px] pointer-events-none"></div>

            <div class="relative z-10">
                @include('layouts.navigation')

                @if (isset($header))
                    <header class="bg-slate-900/80 backdrop-blur-md border-b border-white/5 shadow-sm sticky top-0 z-40">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 text-white">
                            {{ $header }}
                        </div>
                    </header>
                @endif

                <main>
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>