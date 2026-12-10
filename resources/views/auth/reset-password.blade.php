<x-guest-layout>
    <div class="mb-7">
        <span class="mb-4 grid size-12 place-items-center rounded-2xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100">
            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>
        </span>
        <h1 class="text-2xl font-bold tracking-tight text-slate-950">Choisir un nouveau mot de passe</h1>
        <p class="mt-1.5 text-sm text-slate-500">Choisissez un mot de passe robuste que vous n’utilisez nulle part ailleurs.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <div class="space-y-1.5">
            <x-input-label for="email" value="Adresse courriel" />
            <x-icon-input icon="mail" id="email" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>
        <div class="space-y-1.5">
            <x-input-label for="password" value="Nouveau mot de passe" />
            <x-icon-input icon="lock" :password="true" id="password" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>
        <div class="space-y-1.5">
            <x-input-label for="password_confirmation" value="Confirmer le mot de passe" />
            <x-icon-input icon="lock" :password="true" id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>
        <x-primary-button class="w-full justify-center py-3">Mettre à jour le mot de passe</x-primary-button>
    </form>
</x-guest-layout>
