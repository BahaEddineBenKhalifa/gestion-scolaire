<header class="flex items-start gap-4">
    <span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-violet-50 text-violet-600 ring-1 ring-violet-100">
        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/></svg>
    </span>
    <div>
        <h2 class="text-base font-semibold text-slate-900">Mettre à jour le mot de passe</h2>
        <p class="mt-0.5 text-sm text-slate-500">Choisissez un mot de passe robuste pour sécuriser votre compte.</p>
    </div>
</header>

<form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-5">
    @csrf
    @method('put')

    <div class="space-y-1.5">
        <x-input-label for="update_password_current_password" value="Mot de passe actuel" />
        <x-icon-input icon="lock" :password="true" id="update_password_current_password" name="current_password" type="password" autocomplete="current-password" />
        <x-input-error :messages="$errors->updatePassword->get('current_password')" />
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div class="space-y-1.5">
            <x-input-label for="update_password_password" value="Nouveau mot de passe" />
            <x-icon-input icon="lock" :password="true" id="update_password_password" name="password" type="password" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" />
        </div>

        <div class="space-y-1.5">
            <x-input-label for="update_password_password_confirmation" value="Confirmer le mot de passe" />
            <x-icon-input icon="lock" :password="true" id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" />
        </div>
    </div>

    <div class="flex justify-end border-t border-slate-100 pt-5">
        <x-primary-button>Mettre à jour</x-primary-button>
    </div>
</form>
