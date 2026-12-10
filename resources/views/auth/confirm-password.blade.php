<x-guest-layout>
    <div class="mb-5">
        <h1 class="text-xl font-bold text-slate-950">Confirmer votre identité</h1>
        <p class="mt-2 text-sm leading-6 text-slate-600">Cette zone est protégée. Confirmez votre mot de passe avant de continuer.</p>
    </div>
    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf
        <div><x-input-label for="password" value="Mot de passe" /><x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="current-password" /><x-input-error :messages="$errors->get('password')" class="mt-2" /></div>
        <div class="flex justify-end"><x-primary-button>Confirmer</x-primary-button></div>
    </form>
</x-guest-layout>
