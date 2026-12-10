<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', config('app.name', 'École privée')) · {{ config('app.name', 'Scolarité') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
        <div class="min-h-screen md:flex">
            @include('layouts.partials.sidebar')
            <main class="min-w-0 flex-1">
                @isset($header)
                    <header class="border-b border-slate-200 bg-white px-5 py-5 sm:px-8">
                        <div class="mx-auto max-w-7xl">{{ $header }}</div>
                    </header>
                @endisset
                <div class="mx-auto max-w-7xl px-5 py-6 sm:px-8 sm:py-8">
                    @include('components.flash')
                    @yield('content')
                    @isset($slot)
                        {{ $slot }}
                    @endisset
                </div>
            </main>
        </div>
    </body>
</html>
