<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'École privée') }} · Accueil</title>
        <meta name="description" content="Plateforme de gestion scolaire : élèves, notes, présences, paiements et réclamations.">
        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white font-sans text-slate-900 antialiased">
        @php
            $features = [
                ['Import OCR des relevés', 'Téléversez une feuille de notes scannée : les notes sont extraites, rapprochées des élèves, puis vérifiées avant validation.', 'M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2M7 12h10', 'indigo'],
                ['Notes & validation', 'Les maîtres saisissent, la scolarité vérifie : les parents ne voient que les notes validées.', 'M9 11l3 3L22 4M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11', 'emerald'],
                ['Présences & planning', 'Emplois du temps par classe et appel en quelques clics, consultables par les familles.', 'M8 2v4M16 2v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z', 'sky'],
                ['Paiements & échéanciers', 'Suivi des échéances, déclaration des paiements par les parents et validation par la scolarité.', 'M2 7h20v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V7ZM2 7l2-4h16l2 4M16 14h.01', 'amber'],
                ['Réclamations', 'Un canal clair entre familles, enseignants et administration, avec un suivi de statut.', 'M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z', 'rose'],
                ['Accès par rôle', 'Chaque profil ne voit que ce qui le concerne : données des enfants isolées par famille.', 'M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z', 'violet'],
            ];
            $tones = [
                'indigo' => 'bg-indigo-50 text-indigo-600 ring-indigo-100',
                'emerald' => 'bg-emerald-50 text-emerald-600 ring-emerald-100',
                'sky' => 'bg-sky-50 text-sky-600 ring-sky-100',
                'amber' => 'bg-amber-50 text-amber-600 ring-amber-100',
                'rose' => 'bg-rose-50 text-rose-600 ring-rose-100',
                'violet' => 'bg-violet-50 text-violet-600 ring-violet-100',
            ];
        @endphp

        {{-- En-tête --}}
        <header class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/80 backdrop-blur-md">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-5 sm:px-8">
                <a href="{{ route('home') }}" class="rounded-xl focus:outline-none focus-visible:ring-4 focus-visible:ring-indigo-500/20"><x-brand /></a>
                <nav class="flex items-center gap-2" aria-label="Accès">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-indigo-600/20 transition hover:bg-indigo-700">
                            Mon espace
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">Se connecter</a>
                        @if(Route::has('register'))
                            <a href="{{ route('register') }}" class="hidden rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-indigo-600/20 transition hover:bg-indigo-700 sm:inline-flex">Créer un compte</a>
                        @endif
                    @endauth
                </nav>
            </div>
        </header>

        <main>
            {{-- Héros --}}
            <section class="relative overflow-hidden">
                <div class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_80%_60%_at_50%_-10%,rgb(99_102_241/0.16),transparent)]"></div>
                <div class="absolute left-1/2 top-24 -z-10 h-72 w-[48rem] -translate-x-1/2 rounded-full bg-violet-200/30 blur-3xl"></div>

                <div class="mx-auto grid max-w-7xl items-center gap-14 px-5 pb-20 pt-16 sm:px-8 lg:grid-cols-[1.05fr_1fr] lg:pb-28 lg:pt-24">
                    <div class="animate-fade-up">
                        <span class="inline-flex items-center gap-2 rounded-full border border-indigo-100 bg-indigo-50/80 px-3 py-1 text-xs font-semibold text-indigo-700">
                            <span class="size-1.5 rounded-full bg-indigo-500"></span>
                            Plateforme de gestion scolaire
                        </span>
                        <h1 class="mt-6 text-4xl font-extrabold leading-[1.1] tracking-tight text-slate-950 sm:text-5xl lg:text-[3.4rem]">
                            La vie de votre école,
                            <span class="bg-brand-gradient bg-clip-text text-transparent">simple et sereine.</span>
                        </h1>
                        <p class="mt-6 max-w-xl text-lg leading-relaxed text-slate-600">
                            Élèves, classes, notes, présences, paiements et réclamations réunis dans un seul espace, pensé pour l’administration, la scolarité, les enseignants et les familles.
                        </p>
                        <div class="mt-9 flex flex-wrap items-center gap-3">
                            @auth
                                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 transition hover:-translate-y-0.5 hover:bg-indigo-700">
                                    Accéder à mon espace
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 transition hover:-translate-y-0.5 hover:bg-indigo-700">
                                    Se connecter
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                </a>
                                @if(Route::has('register'))
                                    <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-6 py-3.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:border-slate-300">
                                        Créer un compte parent
                                    </a>
                                @endif
                            @endauth
                        </div>
                        <dl class="mt-12 grid max-w-lg grid-cols-3 gap-6 border-t border-slate-200 pt-8">
                            <div><dt class="text-xs font-medium text-slate-500">Espaces dédiés</dt><dd class="mt-1 text-2xl font-bold text-slate-900">4 rôles</dd></div>
                            <div><dt class="text-xs font-medium text-slate-500">Relevés de notes</dt><dd class="mt-1 text-2xl font-bold text-slate-900">OCR</dd></div>
                            <div><dt class="text-xs font-medium text-slate-500">Données familles</dt><dd class="mt-1 text-2xl font-bold text-slate-900">Isolées</dd></div>
                        </dl>
                    </div>

                    {{-- Aperçu illustratif --}}
                    <div class="relative animate-fade-up [animation-delay:120ms]" aria-hidden="true">
                        <div class="absolute -inset-6 -z-10 rounded-[2.5rem] bg-brand-gradient opacity-10 blur-2xl"></div>
                        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-pop">
                            <div class="flex items-center gap-1.5 border-b border-slate-100 bg-slate-50/80 px-4 py-3">
                                <span class="size-2.5 rounded-full bg-rose-300"></span><span class="size-2.5 rounded-full bg-amber-300"></span><span class="size-2.5 rounded-full bg-emerald-300"></span>
                                <span class="ml-3 h-5 flex-1 rounded-md bg-white ring-1 ring-slate-200"></span>
                            </div>
                            <div class="flex">
                                <div class="hidden w-40 shrink-0 space-y-2 bg-navy-900 p-4 sm:block">
                                    <div class="mb-4 flex items-center gap-2"><x-application-logo class="size-7" /><span class="h-2 w-14 rounded bg-white/30"></span></div>
                                    <div class="bg-brand-gradient h-7 rounded-lg"></div>
                                    @foreach([16, 20, 14, 18, 12] as $w)
                                        <div class="flex h-7 items-center gap-2 px-2"><span class="size-3 rounded bg-white/20"></span><span class="h-1.5 rounded bg-white/20" style="width: {{ $w * 4 }}px"></span></div>
                                    @endforeach
                                </div>
                                <div class="flex-1 space-y-4 p-5">
                                    <div class="grid grid-cols-3 gap-3">
                                        @foreach([['Élèves', 'bg-indigo-500'], ['Présences', 'bg-emerald-500'], ['Paiements', 'bg-amber-500']] as [$label, $bar])
                                            <div class="rounded-2xl border border-slate-100 p-3 shadow-card">
                                                <p class="text-[0.65rem] font-medium text-slate-500">{{ $label }}</p>
                                                <div class="mt-2 h-2 w-10 rounded bg-slate-800"></div>
                                                <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-slate-100"><div class="{{ $bar }} h-full w-2/3 rounded-full"></div></div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="rounded-2xl border border-slate-100 p-4 shadow-card">
                                        <div class="mb-3 flex items-center justify-between"><span class="h-2 w-24 rounded bg-slate-800"></span><span class="h-5 w-16 rounded-lg bg-indigo-50"></span></div>
                                        <div class="flex h-28 items-end gap-2">
                                            @foreach([45, 70, 55, 85, 62, 92, 74, 58, 80] as $h)
                                                <div class="flex-1 rounded-t-md bg-gradient-to-t from-indigo-500 to-violet-400" style="height: {{ $h }}%"></div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="space-y-2">
                                        @foreach(['bg-emerald-50 text-emerald-600', 'bg-amber-50 text-amber-600', 'bg-emerald-50 text-emerald-600'] as $badge)
                                            <div class="flex items-center gap-3 rounded-xl border border-slate-100 px-3 py-2">
                                                <span class="bg-brand-gradient size-6 rounded-full"></span>
                                                <span class="h-1.5 flex-1 rounded bg-slate-200"></span>
                                                <span class="{{ $badge }} h-4 w-12 rounded-full"></span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Fonctionnalités --}}
            <section class="border-t border-slate-100 bg-slate-50/70 py-20 lg:py-24">
                <div class="mx-auto max-w-7xl px-5 sm:px-8">
                    <div class="mx-auto max-w-2xl text-center">
                        <p class="text-sm font-semibold text-indigo-600">Fonctionnalités</p>
                        <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Tout ce dont l’établissement a besoin</h2>
                        <p class="mt-4 text-slate-600">Des outils clairs pour chaque étape de l’année scolaire, de l’inscription à la validation des notes.</p>
                    </div>
                    <div class="mt-14 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($features as [$title, $text, $icon, $tone])
                            <article class="group rounded-3xl border border-slate-200/80 bg-white p-6 shadow-card transition hover:-translate-y-1 hover:shadow-pop">
                                <span class="{{ $tones[$tone] }} grid size-12 place-items-center rounded-2xl ring-1">
                                    <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icon }}"/></svg>
                                </span>
                                <h3 class="mt-5 text-base font-semibold text-slate-900">{{ $title }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $text }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Appel à l'action --}}
            <section class="py-20 lg:py-24">
                <div class="mx-auto max-w-7xl px-5 sm:px-8">
                    <div class="relative overflow-hidden rounded-[2rem] bg-navy-900 px-6 py-14 text-center sm:px-16">
                        <div class="bg-grid-faint absolute inset-0 [mask-image:radial-gradient(ellipse_at_center,black_20%,transparent_70%)]"></div>
                        <div class="absolute -left-20 -top-20 size-72 rounded-full bg-indigo-500/30 blur-3xl"></div>
                        <div class="absolute -bottom-24 -right-10 size-80 rounded-full bg-violet-600/30 blur-3xl"></div>
                        <div class="relative">
                            <x-application-logo class="mx-auto size-14" />
                            <h2 class="mt-6 text-3xl font-bold tracking-tight text-white sm:text-4xl">Prêt à commencer ?</h2>
                            <p class="mx-auto mt-4 max-w-xl text-indigo-100/80">Connectez-vous à votre espace ou créez un compte parent pour suivre la scolarité de vos enfants.</p>
                            <div class="mt-8 flex flex-wrap justify-center gap-3">
                                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="rounded-xl bg-white px-6 py-3.5 text-sm font-semibold text-navy-900 shadow-lg transition hover:-translate-y-0.5">
                                    {{ auth()->check() ? 'Accéder à mon espace' : 'Se connecter' }}
                                </a>
                                @guest
                                    @if(Route::has('register'))
                                        <a href="{{ route('register') }}" class="rounded-xl border border-white/20 bg-white/5 px-6 py-3.5 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-white/10">Créer un compte parent</a>
                                    @endif
                                @endguest
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-slate-100">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-5 py-8 text-sm text-slate-500 sm:flex-row sm:px-8">
                <x-brand />
                <p>© {{ date('Y') }} École privée · Gestion scolaire</p>
            </div>
        </footer>
    </body>
</html>
