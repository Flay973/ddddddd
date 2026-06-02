<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Rêve de Foot') }}</title>

        <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=montserrat:300,400,500,600,700|playfair-display:600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased min-h-screen flex items-center justify-center p-6">
        <div class="w-full max-w-md">
            <a href="{{ route('home') }}" class="flex flex-col items-center gap-3 mb-8 group">
                <img src="{{ asset('images/logo.png') }}" alt="Rêve de Foot"
                     class="h-24 w-24 object-contain drop-shadow-[0_6px_30px_rgba(207,170,88,0.35)] group-hover:scale-105 transition-transform">
                <div class="text-center">
                    <div class="font-display text-2xl text-white tracking-wide">Rêve de Foot</div>
                    <div class="uppercase tracking-[0.3em] text-[10px] text-gold-300">Champions League Social</div>
                </div>
            </a>

            <div class="card-gold p-8">
                {{ $slot }}
            </div>

            <p class="text-center mt-6 text-xs text-navy-300">
                <a href="{{ route('home') }}" class="hover:text-gold-300">← Retour à l'accueil</a>
            </p>
        </div>
    </body>
</html>
