<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'Authentification') · {{ config('app.name', 'École privée') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
        <main class="flex min-h-screen items-center justify-center px-4 py-10 sm:px-6">
            <div class="w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-6 flex items-center justify-center gap-3 text-lg font-bold text-slate-900">
                    <span class="grid size-11 place-items-center rounded-xl bg-indigo-600 text-xl text-white">É</span>
                    <span>École privée<span class="block text-center text-xs font-normal text-slate-500">Gestion scolaire</span></span>
                </a>
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    {{ $slot }}
                </section>
            </div>
        </main>
    </body>
</html>
