<x-guest-layout>
    <div class="mb-7">
        <span class="mb-4 grid size-12 place-items-center rounded-2xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100">
            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"/></svg>
        </span>
        <h1 class="text-2xl font-bold tracking-tight text-slate-950">Connexion à votre espace</h1>
        <p class="mt-1.5 text-sm text-slate-500">Bon retour parmi nous. Saisissez vos identifiants pour continuer.</p>
    </div>

    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5" x-data="{ loading: false }" x-on:submit="loading = true">
        @csrf

        <div class="space-y-1.5">
            <x-input-label for="email" value="Adresse courriel" />
            <x-icon-input icon="mail" id="email" type="email" name="email" :value="old('email')" placeholder="nom@exemple.com" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="space-y-1.5">
            <div class="flex items-center justify-between">
                <x-input-label for="password" value="Mot de passe" />
                @if(Route::has('password.request'))
                    <a class="text-[0.8rem] font-semibold text-indigo-600 transition hover:text-indigo-800" href="{{ route('password.request') }}">Mot de passe oublié ?</a>
                @endif
            </div>
            <x-icon-input icon="lock" :password="true" id="password" type="password" name="password" placeholder="••••••••" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <label for="remember_me" class="flex w-fit cursor-pointer items-center gap-2.5 text-sm text-slate-600">
            <input id="remember_me" type="checkbox" class="size-4 rounded-md border-slate-300 text-indigo-600 shadow-sm transition focus:ring-indigo-500/30" name="remember">
            Se souvenir de moi
        </label>

        <x-primary-button class="w-full justify-center py-3" x-bind:disabled="loading">
            <svg x-show="loading" x-cloak class="size-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity="0.3" stroke-width="3"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
            Se connecter
        </x-primary-button>
    </form>

    @if(Route::has('register'))
        <div class="relative my-7">
            <div class="absolute inset-0 flex items-center" aria-hidden="true"><div class="w-full border-t border-slate-200"></div></div>
            <p class="relative mx-auto w-fit bg-white px-3 text-xs font-medium text-slate-400">Nouveau parent ?</p>
        </div>
        <a href="{{ route('register') }}" class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-indigo-200 hover:bg-indigo-50/50 hover:text-indigo-700">
            Créer un compte parent
        </a>
    @endif

    @env('local')
        <details class="group mt-6 rounded-2xl border border-dashed border-slate-200 bg-slate-50/60 px-4 py-3 text-xs text-slate-500">
            <summary class="flex cursor-pointer list-none items-center justify-between font-semibold text-slate-600">
                Comptes de démonstration (local)
                <svg class="size-4 transition group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </summary>
            <ul class="mt-3 space-y-1.5">
                @foreach(['Administrateur' => 'admin@ecole.test', 'Scolarité' => 'scolarite@ecole.test', 'Maître' => 'maitre@ecole.test', 'Parent' => 'parent@ecole.test'] as $role => $mail)
                    <li>
                        <button type="button" class="flex w-full items-center justify-between rounded-lg px-2 py-1.5 text-left transition hover:bg-white hover:shadow-card"
                                x-data x-on:click="document.getElementById('email').value = '{{ $mail }}'; document.getElementById('password').focus()">
                            <span class="font-medium text-slate-700">{{ $role }}</span>
                            <span class="font-mono text-[0.7rem]">{{ $mail }}</span>
                        </button>
                    </li>
                @endforeach
            </ul>
            <p class="mt-2 px-2 text-[0.7rem] text-slate-400">Mot de passe initial : <span class="font-mono">password</span></p>
        </details>
    @endenv
</x-guest-layout>
