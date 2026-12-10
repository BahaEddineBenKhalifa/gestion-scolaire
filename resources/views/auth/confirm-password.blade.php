<x-guest-layout>
    <div class="mb-7">
        <span class="mb-4 grid size-12 place-items-center rounded-2xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100">
            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        </span>
        <h1 class="text-2xl font-bold tracking-tight text-slate-950">Confirmer votre identité</h1>
        <p class="mt-1.5 text-sm leading-6 text-slate-500">Cette zone est protégée. Confirmez votre mot de passe avant de continuer.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf
        <div class="space-y-1.5">
            <x-input-label for="password" value="Mot de passe" />
            <x-icon-input icon="lock" :password="true" id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>
        <x-primary-button class="w-full justify-center py-3">Confirmer</x-primary-button>
    </form>
</x-guest-layout>
