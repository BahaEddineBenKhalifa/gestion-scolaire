<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@hasSection('title')@yield('title') · @endif{{ config('app.name', 'École privée') }}</title>
        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet">
        {{-- Avant l'affichage : la barre latérale s'ouvre directement dans l'état choisi la dernière fois. --}}
        <script>try { if (localStorage.getItem('ecole.sidebar.collapsed') === '1') document.documentElement.classList.add('sidebar-collapsed'); } catch (e) {}</script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    @php
        $navigation = \App\Support\Navigation::for(auth()->user());
        $paletteItems = collect($navigation)->flatMap(fn ($group) => collect($group['items'])->map(fn ($item) => [
            'label' => $item['label'],
            'group' => $group['label'],
            'href' => route($item['route']),
            'icon' => $item['icon'],
        ]))->push(['label' => 'Mon profil', 'group' => 'Compte', 'href' => route('profile.edit'), 'icon' => 'user'])->values();
        $paletteSearches = \App\Support\Navigation::searchesFor(auth()->user());
        $modalRestore = $errors->any() && is_string(old('_modal'))
            ? ['url' => old('_modal'), 'old' => \Illuminate\Support\Arr::except(session()->getOldInput(), ['_token', '_method', '_modal']), 'errors' => $errors->getMessages()]
            : null;
    @endphp
    <body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased" x-data="shell" x-on:keydown.escape.window="mobileOpen = false">
        <div class="flex min-h-screen">
            @include('layouts.partials.sidebar')

            <div class="flex min-w-0 flex-1 flex-col">
                @include('layouts.partials.topbar')

                <main class="flex-1">
                    @isset($header)
                        <div class="border-b border-slate-200/80 bg-white px-4 py-5 sm:px-6 lg:px-8">
                            <div class="mx-auto max-w-7xl">{{ $header }}</div>
                        </div>
                    @endisset
                    <div id="page-content" class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                        @yield('content')
                        @isset($slot)
                            {{ $slot }}
                        @endisset
                    </div>
                </main>
            </div>
        </div>

        @include('components.flash', ['hideErrors' => $modalRestore !== null])
        @include('layouts.partials.overlays')
    </body>
</html>
