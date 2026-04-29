<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-black text-zinc-100">
        <div class="netflix-shell flex min-h-screen flex-col items-center justify-center px-4 py-8 sm:px-6">
            <div class="mb-8">
                <a href="/">
                    <span class="display-font text-4xl tracking-[0.35em] text-red-600 sm:text-5xl">
                        CATALOGO
                    </span>
                </a>
            </div>

            <div class="w-full max-w-md overflow-hidden rounded-3xl border border-white/10 bg-black/65 px-6 py-6 shadow-2xl shadow-black/50 backdrop-blur-md sm:px-8">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
