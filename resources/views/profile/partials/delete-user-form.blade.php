<div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
    <header class="flex items-start gap-4">
        <span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-rose-50 text-rose-600 ring-1 ring-rose-100">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M10 11v6M14 11v6"/></svg>
        </span>
        <div>
            <h2 class="text-base font-semibold text-slate-900">Supprimer le compte</h2>
            <p class="mt-0.5 max-w-md text-sm text-slate-500">La suppression de votre compte est définitive. Les données liées au compte seront supprimées.</p>
        </div>
    </header>

    <x-danger-button
        class="shrink-0"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >Supprimer le compte</x-danger-button>
</div>

<x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable maxWidth="lg">
    <form method="post" action="{{ route('profile.destroy') }}" class="p-6 sm:p-7">
        @csrf
        @method('delete')

        <div class="flex items-start gap-4">
            <span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-rose-50 text-rose-600 ring-1 ring-rose-100">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3M12 9v4M12 17h.01"/></svg>
            </span>
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Confirmez-vous la suppression de votre compte ?</h2>
                <p class="mt-1 text-sm text-slate-500">Cette action est définitive. Saisissez votre mot de passe pour confirmer.</p>
            </div>
        </div>

        <div class="mt-6 space-y-1.5">
            <x-input-label for="password" value="Mot de passe" class="sr-only" />
            <x-icon-input icon="lock" :password="true" id="password" name="password" type="password" placeholder="Mot de passe" />
            <x-input-error :messages="$errors->userDeletion->get('password')" />
        </div>

        <div class="mt-7 flex justify-end gap-3">
            <x-secondary-button x-on:click="$dispatch('close')">
                Annuler
            </x-secondary-button>

            <x-danger-button>
                Supprimer le compte
            </x-danger-button>
        </div>
    </form>
</x-modal>
