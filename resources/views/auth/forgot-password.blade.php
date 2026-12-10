<x-guest-layout>
    <div class="mb-5">
        <h1 class="text-xl font-bold text-slate-950">Réinitialiser le mot de passe</h1>
        <p class="mt-2 text-sm leading-6 text-slate-600">Indiquez l’adresse courriel de votre compte. Si la réinitialisation par courriel est configurée, un lien vous sera envoyé.</p>
    </div>
    <x-auth-session-status class="mb-4" :status="session('status')" />
    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf
        <div><x-input-label for="email" value="Adresse courriel" /><x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autofocus /><x-input-error :messages="$errors->get('email')" class="mt-2" /></div>
        <div class="flex items-center justify-between"><a class="text-sm font-medium text-indigo-700" href="{{ route('login') }}">Retour à la connexion</a><x-primary-button>Envoyer le lien</x-primary-button></div>
    </form>
</x-guest-layout>
