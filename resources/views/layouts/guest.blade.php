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
    <body class="font-sans text-slate-300 antialiased bg-slate-950 selection:bg-indigo-500 selection:text-white">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative overflow-hidden">
            <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-indigo-600/20 rounded-full blur-[120px] pointer-events-none"></div>

            <div class="relative z-10">
                <a href="/" class="text-3xl font-extrabold tracking-widest text-white uppercase drop-shadow-md">
                    Molina <span class="text-indigo-500">Estate</span>
                </a>
            </div>

            <div class="relative z-10 w-full sm:max-w-md mt-8 px-8 py-10 bg-slate-900 border border-white/10 shadow-[0_8px_30px_rgb(0,0,0,0.5)] overflow-hidden sm:rounded-2xl transition-all duration-300 hover:border-indigo-500/30 hover:shadow-indigo-500/10">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>