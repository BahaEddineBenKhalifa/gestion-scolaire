<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-bold text-slate-950">Créer un compte parent</h1>
        <p class="mt-1 text-sm text-slate-500">Un compte parent vous permet de suivre la scolarité de vos enfants.</p>
    </div>
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <div><x-input-label for="name" value="Nom complet" /><x-text-input id="name" class="mt-1 block w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" /><x-input-error :messages="$errors->get('name')" class="mt-2" /></div>
        <div><x-input-label for="email" value="Adresse courriel" /><x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autocomplete="username" /><x-input-error :messages="$errors->get('email')" class="mt-2" /></div>
        <div><x-input-label for="password" value="Mot de passe" /><x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="new-password" /><x-input-error :messages="$errors->get('password')" class="mt-2" /></div>
        <div><x-input-label for="password_confirmation" value="Confirmer le mot de passe" /><x-text-input id="password_confirmation" class="mt-1 block w-full" type="password" name="password_confirmation" required autocomplete="new-password" /><x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" /></div>
        <div class="pt-2"><x-primary-button class="w-full justify-center">Créer mon compte</x-primary-button></div>
    </form>
    <p class="mt-5 text-center text-sm text-slate-500">Déjà inscrit ? <a class="font-semibold text-indigo-700 hover:text-indigo-900" href="{{ route('login') }}">Se connecter</a></p>
</x-guest-layout>
