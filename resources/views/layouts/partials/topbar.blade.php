@php
    $user = auth()->user();
    $pageTitle = trim($__env->yieldContent('title')) ?: (request()->routeIs('profile.*') ? 'Mon profil' : 'Tableau de bord');
@endphp

<header class="sticky top-0 z-30 flex h-16 shrink-0 items-center gap-3 border-b border-slate-200/80 bg-white/85 px-4 backdrop-blur-md sm:px-6 lg:px-8">
    {{-- Le repli du menu se fait depuis la barre latérale. Sur petit écran, où elle est masquée,
         le logo sert de point d'entrée pour l'ouvrir. --}}
    <button type="button" class="-ml-1 shrink-0 rounded-xl p-1 transition hover:bg-slate-100 lg:hidden"
            x-on:click="mobileOpen = true" aria-label="Ouvrir le menu">
        <x-application-logo class="size-9" />
    </button>

    {{-- Fil d'Ariane --}}
    <div class="min-w-0">
        <p class="hidden text-[0.7rem] font-medium leading-tight text-slate-400 sm:block">Espace {{ \App\Support\Navigation::roleLabel($user->role) }}</p>
        <p class="truncate text-[0.95rem] font-semibold leading-tight text-slate-900">{{ $pageTitle }}</p>
    </div>

    <div class="ml-auto flex items-center gap-2 sm:gap-3">
        {{-- Recherche (Ctrl + K) --}}
        <button type="button" x-on:click="$dispatch('open-palette')"
                class="hidden h-10 w-64 items-center gap-2.5 rounded-xl border border-slate-200 bg-slate-50/80 px-3 text-left text-sm text-slate-400 transition hover:border-slate-300 hover:bg-white md:flex xl:w-80">
            <x-icon name="search" class="size-4" />
            <span class="flex-1 truncate">{{ $user->role === \App\Models\User::ROLE_ADMIN ? 'Rechercher un élève, un utilisateur…' : 'Rechercher une page…' }}</span>
            <kbd class="rounded-md border border-slate-200 bg-white px-1.5 py-0.5 font-sans text-[0.65rem] font-semibold text-slate-500">Ctrl K</kbd>
        </button>
        <button type="button" x-on:click="$dispatch('open-palette')" class="grid size-10 place-items-center rounded-xl border border-slate-200 text-slate-500 transition hover:bg-slate-50 md:hidden" aria-label="Rechercher">
            <x-icon name="search" class="size-5" />
        </button>

        {{-- Date du jour --}}
        <div class="hidden items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-[0.8rem] font-medium text-slate-600 xl:flex">
            <x-icon name="calendar" class="size-4 text-indigo-500" />
            <span class="first-letter:uppercase">{{ now()->translatedFormat('l j F Y') }}</span>
        </div>

        <div class="hidden h-8 w-px bg-slate-200 sm:block"></div>

        {{-- Menu du compte --}}
        <div class="relative" x-data="{ open: false }" x-on:click.outside="open = false" x-on:keydown.escape="open = false">
            <button type="button" x-on:click="open = ! open" x-bind:aria-expanded="open" aria-haspopup="menu"
                    class="flex items-center gap-2.5 rounded-xl p-1 pr-1.5 transition hover:bg-slate-100 sm:pr-2.5">
                <x-avatar :user="$user" size="sm" />
                <span class="hidden min-w-0 text-left leading-tight sm:block">
                    <span class="block max-w-[10rem] truncate text-[0.84rem] font-semibold text-slate-800">{{ $user->name }}</span>
                    <span class="block text-[0.72rem] text-slate-500">{{ \App\Support\Navigation::roleLabel($user->role) }}</span>
                </span>
                <x-icon name="chevron-down" class="hidden size-4 text-slate-400 transition sm:block" x-bind:class="open && 'rotate-180'" />
            </button>

            <div x-show="open" x-cloak x-transition.origin.top.right
                 class="absolute right-0 mt-2 w-64 overflow-hidden rounded-2xl border border-slate-200 bg-white py-1.5 shadow-pop" role="menu">
                <div class="flex items-center gap-3 border-b border-slate-100 px-4 pb-3 pt-2">
                    <x-avatar :user="$user" size="md" />
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-slate-900">{{ $user->name }}</p>
                        <p class="truncate text-xs text-slate-500">{{ $user->email }}</p>
                    </div>
                </div>
                <div class="p-1.5">
                    <a href="{{ route('profile.edit') }}" role="menuitem" class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm text-slate-700 transition hover:bg-slate-50">
                        <x-icon name="user" class="size-4 text-slate-400" /> Mon profil
                    </a>
                    <a href="{{ route('dashboard') }}" role="menuitem" class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm text-slate-700 transition hover:bg-slate-50">
                        <x-icon name="dashboard" class="size-4 text-slate-400" /> Vue d’ensemble
                    </a>
                    <a href="{{ route('home') }}" role="menuitem" class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm text-slate-700 transition hover:bg-slate-50">
                        <x-icon name="home" class="size-4 text-slate-400" /> Page d’accueil
                    </a>
                </div>
                <div class="border-t border-slate-100 p-1.5">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" role="menuitem" class="flex w-full items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium text-rose-600 transition hover:bg-rose-50">
                            <x-icon name="logout" class="size-4" /> Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
