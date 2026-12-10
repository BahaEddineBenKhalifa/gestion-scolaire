<x-guest-layout>
    <div class="mb-7">
        <span class="mb-4 grid size-12 place-items-center rounded-2xl bg-amber-50 text-amber-600 ring-1 ring-amber-100">
            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.586 17.414A2 2 0 0 0 2 18.828V21a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-1a1 1 0 0 1 1-1h1a1 1 0 0 0 1-1v-1a1 1 0 0 1 1-1h.172a2 2 0 0 0 1.414-.586l.814-.814a6.5 6.5 0 1 0-4-4z"/><circle cx="16.5" cy="7.5" r=".5" fill="currentColor"/></svg>
        </span>
        <h1 class="text-2xl font-bold tracking-tight text-slate-950">Réinitialiser le mot de passe</h1>
        <p class="mt-1.5 text-sm leading-6 text-slate-500">Indiquez l’adresse courriel de votre compte. Si la réinitialisation par courriel est configurée, un lien vous sera envoyé.</p>
    </div>

    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf
        <div class="space-y-1.5">
            <x-input-label for="email" value="Adresse courriel" />
            <x-icon-input icon="mail" id="email" type="email" name="email" :value="old('email')" placeholder="nom@exemple.com" required autofocus />
            <x-input-error :messages="$errors->get('email')" />
        </div>
        <x-primary-button class="w-full justify-center py-3">Envoyer le lien</x-primary-button>
    </form>

    <p class="mt-7 text-center text-sm">
        <a class="font-semibold text-indigo-600 transition hover:text-indigo-800" href="{{ route('login') }}">Retour à la connexion</a>
    </p>
</x-guest-layout>
