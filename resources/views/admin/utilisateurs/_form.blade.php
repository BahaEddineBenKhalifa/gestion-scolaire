@php($isEdit = isset($utilisateur))
<form method="POST" action="{{ $isEdit ? route('admin.utilisateurs.update', $utilisateur) : route('admin.utilisateurs.store') }}" class="space-y-5">
    @csrf
    @if($isEdit) @method('PUT') @endif
    <div class="grid gap-5 md:grid-cols-2">
        <div>
            <x-input-label for="name" value="Nom complet" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $utilisateur->name ?? '')" required autofocus />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="email" value="Adresse courriel" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $utilisateur->email ?? '')" required />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="role" value="Rôle" />
            <select id="role" name="role" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                @foreach(['admin' => 'Administrateur', 'scolarite' => 'Scolarité', 'maitre' => 'Maître', 'parent' => 'Parent'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('role', $utilisateur->role ?? 'parent') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="is_active" value="État du compte" />
            <input type="hidden" name="is_active" value="0">
            <label class="mt-3 flex items-center gap-2 text-sm text-slate-700">
                <input id="is_active" type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500" @checked((bool) old('is_active', $utilisateur->is_active ?? true))>
                Compte actif
            </label>
            <x-input-error :messages="$errors->get('is_active')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="password" :value="$isEdit ? 'Nouveau mot de passe (facultatif)' : 'Mot de passe'" />
            <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" :required="!$isEdit" autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="password_confirmation" value="Confirmer le mot de passe" />
            <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" :required="!$isEdit" autocomplete="new-password" />
        </div>
    </div>
    <div class="flex justify-end gap-3 border-t border-slate-100 pt-4">
        <a href="{{ route('admin.utilisateurs.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Annuler</a>
        <x-primary-button>{{ $isEdit ? 'Enregistrer les modifications' : 'Créer le compte' }}</x-primary-button>
    </div>
</form>
