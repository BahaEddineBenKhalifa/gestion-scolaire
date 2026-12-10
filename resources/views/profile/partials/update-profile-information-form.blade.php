<header class="flex items-start gap-4">
    <span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100">
        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
    </span>
    <div>
        <h2 class="text-base font-semibold text-slate-900">Informations du profil</h2>
        <p class="mt-0.5 text-sm text-slate-500">Modifiez votre nom et votre adresse courriel.</p>
    </div>
</header>

<form id="send-verification" method="post" action="{{ route('verification.send') }}">
    @csrf
</form>

<form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
    @csrf
    @method('patch')

    <div class="grid gap-5 sm:grid-cols-2">
        <div class="space-y-1.5">
            <x-input-label for="name" value="Nom complet" />
            <x-icon-input icon="user" id="name" name="name" type="text" :value="old('name', $user->name)" required autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div class="space-y-1.5">
            <x-input-label for="email" value="Adresse courriel" />
            <x-icon-input icon="mail" id="email" name="email" type="email" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>
    </div>

    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
        <div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
            Votre adresse courriel n’est pas vérifiée.
            <button form="send-verification" class="font-semibold underline underline-offset-2 hover:text-amber-950">
                Cliquez ici pour renvoyer le courriel de vérification.
            </button>

            @if (session('status') === 'verification-link-sent')
                <p class="mt-1 font-medium text-emerald-700">Un nouveau lien de vérification vient d’être envoyé.</p>
            @endif
        </div>
    @endif

    <div class="flex justify-end border-t border-slate-100 pt-5">
        <x-primary-button>Enregistrer les modifications</x-primary-button>
    </div>
</form>
