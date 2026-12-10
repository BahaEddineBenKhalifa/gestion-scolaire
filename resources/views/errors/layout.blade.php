{{-- Gabarit commun des pages d'erreur : sans session ni utilisateur, pour s'afficher en toutes circonstances. --}}
<!DOCTYPE html>
<html lang="fr" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title') · {{ config('app.name', 'École privée') }}</title>
        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css'])
    </head>
    <body class="h-full bg-slate-50 font-sans text-slate-900 antialiased">
        <div class="relative flex min-h-full flex-col overflow-hidden">
            <div class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_70%_50%_at_50%_0%,rgb(99_102_241/0.14),transparent)]"></div>

            <header class="mx-auto w-full max-w-7xl px-5 py-6 sm:px-8">
                <a href="{{ url('/') }}" class="inline-flex rounded-xl"><x-brand /></a>
            </header>

            <main class="flex flex-1 items-center justify-center px-5 pb-20">
                <div class="w-full max-w-lg animate-fade-up text-center">
                    <p class="bg-brand-gradient bg-clip-text text-[6.5rem] font-extrabold leading-none tracking-tighter text-transparent sm:text-[8rem]">@yield('code')</p>
                    <div class="mx-auto mb-6 mt-4 h-1.5 w-16 rounded-full bg-brand-gradient"></div>
                    <h1 class="text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">@yield('heading')</h1>
                    <p class="mx-auto mt-3 max-w-md text-[0.95rem] leading-relaxed text-slate-600">@yield('message')</p>

                    <div class="mt-9 flex flex-wrap justify-center gap-3">
                        <a href="{{ url('/') }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm shadow-indigo-600/20 transition hover:bg-indigo-700">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 22V12h6v10"/></svg>
                            Retour à l’accueil
                        </a>
                        @include('errors.partials.dashboard-link')
                    </div>
                </div>
            </main>
        </div>
    </body>
</html>
