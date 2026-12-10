<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-bold text-slate-950">Connexion à votre espace</h1>
        <p class="mt-1 text-sm text-slate-500">Saisissez vos identifiants pour continuer.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf
        <div>
            <x-input-label for="email" value="Adresse courriel" />
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div>
            <div class="flex items-center justify-between">
                <x-input-label for="password" value="Mot de passe" />
                @if(Route::has('password.request'))
                    <a class="text-sm font-medium text-indigo-700 hover:text-indigo-900" href="{{ route('password.request') }}">Mot de passe oublié ?</a>
                @endif
            </div>
            <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <label for="remember_me" class="flex items-center gap-2 text-sm text-slate-600">
            <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
            Se souvenir de moi
        </label>
        <x-primary-button class="w-full justify-center">Se connecter</x-primary-button>
    </form>

    @if(Route::has('register'))
        <p class="mt-5 text-center text-sm text-slate-500">Pas encore de compte ? <a class="font-semibold text-indigo-700 hover:text-indigo-900" href="{{ route('register') }}">Créer un compte parent</a></p>
    @endif
</x-guest-layout>
