<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? config('app.name', 'Rêve de Foot') }}</title>

        <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=montserrat:300,400,500,600,700|playfair-display:600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased min-h-screen flex flex-col">
        @include('layouts.navigation')

        @if (! empty($breadcrumbs ?? []) || ! request()->routeIs('home'))
            <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-6">
                <x-breadcrumbs :items="$breadcrumbs ?? []" />
            </div>
        @endif

        @isset($header)
            <header class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-6">
                {{ $header }}
            </header>
        @endisset

        <main class="flex-1 max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8">
            @if (session('status'))
                <div class="mb-6 rounded-xl border border-gold-500/40 bg-gold-500/10 text-gold-100 px-4 py-3 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            {{ $slot }}
        </main>

        @include('layouts.footer')
    </body>
</html>
