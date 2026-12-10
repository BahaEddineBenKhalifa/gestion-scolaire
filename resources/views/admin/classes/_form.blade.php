@php($isEdit = isset($classe))
<form method="POST" action="{{ $isEdit ? route('admin.classes.update', $classe) : route('admin.classes.store') }}" class="space-y-5">
    @csrf
    @if($isEdit) @method('PUT') @endif
    <div class="grid gap-5 md:grid-cols-2">
        <div><x-input-label for="nom" value="Nom de la classe" /><x-text-input id="nom" name="nom" class="mt-1 block w-full" :value="old('nom', $classe->nom ?? '')" required /><x-input-error :messages="$errors->get('nom')" class="mt-2" /></div>
        <div><x-input-label for="niveau" value="Niveau" /><x-text-input id="niveau" name="niveau" class="mt-1 block w-full" :value="old('niveau', $classe->niveau ?? '')" required /><x-input-error :messages="$errors->get('niveau')" class="mt-2" /></div>
        <div><x-input-label for="section" value="Section (facultatif)" /><x-text-input id="section" name="section" class="mt-1 block w-full" :value="old('section', $classe->section ?? '')" /><x-input-error :messages="$errors->get('section')" class="mt-2" /></div>
        <div><x-input-label for="capacite" value="Capacité d’accueil" /><x-text-input id="capacite" name="capacite" type="number" min="1" class="mt-1 block w-full" :value="old('capacite', $classe->capacite ?? '')" /><x-input-error :messages="$errors->get('capacite')" class="mt-2" /></div>
        <div class="md:col-span-2"><x-input-label for="annee_scolaire_id" value="Année scolaire" /><select id="annee_scolaire_id" name="annee_scolaire_id" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required><option value="">Choisir une année</option>@foreach($anneesScolaires as $annee)<option value="{{ $annee->id }}" @selected((string) old('annee_scolaire_id', $classe->annee_scolaire_id ?? '') === (string) $annee->id)>{{ $annee->libelle }}</option>@endforeach</select><x-input-error :messages="$errors->get('annee_scolaire_id')" class="mt-2" /></div>
    </div>
    <div class="flex justify-end gap-3 border-t border-slate-100 pt-4"><a href="{{ route('admin.classes.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700">Annuler</a><x-primary-button>{{ $isEdit ? 'Enregistrer' : 'Créer la classe' }}</x-primary-button></div>
</form>
