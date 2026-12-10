<!DOCTYPE html>
<html lang="fr" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'Authentification') · {{ config('app.name', 'École privée') }}</title>
        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="h-full bg-slate-50 font-sans text-slate-900 antialiased">
        <div class="flex min-h-full">
            {{-- Panneau de marque (écrans larges) --}}
            <aside class="relative hidden w-[46%] max-w-2xl overflow-hidden bg-navy-900 lg:flex lg:flex-col">
                <div class="bg-grid-faint absolute inset-0 [mask-image:radial-gradient(ellipse_at_top_left,black_30%,transparent_75%)]"></div>
                <div class="absolute -left-24 -top-24 size-96 rounded-full bg-indigo-500/30 blur-3xl"></div>
                <div class="absolute -bottom-32 -right-20 size-[28rem] rounded-full bg-violet-600/30 blur-3xl"></div>

                <div class="relative flex flex-1 flex-col justify-between p-10 xl:p-14">
                    <a href="{{ route('home') }}" class="w-fit rounded-xl focus:outline-none focus-visible:ring-4 focus-visible:ring-white/20">
                        <x-brand tone="light" />
                    </a>

                    <div class="max-w-md animate-fade-up">
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs font-semibold text-indigo-200">
                            <span class="size-1.5 rounded-full bg-emerald-400"></span>
                            Espace sécurisé de l’établissement
                        </span>
                        <h2 class="mt-5 text-3xl font-bold leading-tight tracking-tight text-white xl:text-4xl">
                            Toute la vie scolaire, <span class="bg-gradient-to-r from-indigo-300 to-violet-300 bg-clip-text text-transparent">au même endroit.</span>
                        </h2>
                        <p class="mt-4 text-[0.95rem] leading-relaxed text-indigo-100/75">
                            Élèves, notes, présences, paiements et réclamations : chacun retrouve son espace selon son rôle.
                        </p>

                        <ul class="mt-8 grid grid-cols-2 gap-3">
                            @foreach([
                                ['Administration', 'Classes, matières, comptes', 'M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6'],
                                ['Scolarité', 'Paiements, notes, OCR', 'M9 12h6M9 16h6M7 3h10a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z'],
                                ['Enseignants', 'Planning, présences, notes', 'M4 19.5V5a2 2 0 0 1 2-2h14v16H6.5a2.5 2.5 0 0 0 0 5H20'],
                                ['Parents', 'Suivi de vos enfants', 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75'],
                            ] as [$label, $hint, $icon])
                                <li class="rounded-2xl border border-white/10 bg-white/[0.04] p-4 backdrop-blur-sm transition hover:bg-white/[0.07]">
                                    <span class="grid size-9 place-items-center rounded-xl bg-white/10 text-indigo-200">
                                        <svg class="size-[1.1rem]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icon }}"/></svg>
                                    </span>
                                    <p class="mt-3 text-sm font-semibold text-white">{{ $label }}</p>
                                    <p class="text-xs text-indigo-200/70">{{ $hint }}</p>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <p class="text-xs text-indigo-200/60">© {{ date('Y') }} École privée · Gestion scolaire</p>
                </div>
            </aside>

            {{-- Formulaire --}}
            <main class="relative flex flex-1 flex-col">
                <div class="absolute inset-x-0 top-0 h-64 bg-gradient-to-b from-indigo-50/80 to-transparent lg:hidden"></div>

                <div class="relative flex flex-1 items-center justify-center px-4 py-10 sm:px-8">
                    <div class="w-full max-w-[26rem] animate-fade-up">
                        <a href="{{ route('home') }}" class="mb-8 flex justify-center lg:hidden">
                            <x-brand />
                        </a>

                        <section class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-pop sm:p-9">
                            {{ $slot }}
                        </section>

                        <p class="mt-6 text-center text-xs text-slate-400">
                            <a href="{{ route('home') }}" class="inline-flex items-center gap-1 font-medium transition hover:text-slate-600">
                                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                                Retour à l’accueil
                            </a>
                        </p>
                    </div>
                </div>
            </main>
        </div>
    </body>
</html>
