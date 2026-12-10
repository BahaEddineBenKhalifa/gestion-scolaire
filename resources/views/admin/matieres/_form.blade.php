@php($isEdit = isset($matiere))
<form method="POST" action="{{ $isEdit ? route('admin.matieres.update', $matiere) : route('admin.matieres.store') }}" class="space-y-5">
    @csrf
    @if($isEdit) @method('PUT') @endif
    <div class="space-y-5">
        <div><x-input-label for="code" value="Code" /><x-text-input id="code" name="code" class="mt-1 block w-full" :value="old('code', $matiere->code ?? '')" required /><x-input-error :messages="$errors->get('code')" class="mt-2" /></div>
        <div><x-input-label for="nom" value="Nom de la matière" /><x-text-input id="nom" name="nom" class="mt-1 block w-full" :value="old('nom', $matiere->nom ?? '')" required /><x-input-error :messages="$errors->get('nom')" class="mt-2" /></div>
        <div><x-input-label for="description" value="Description (facultative)" /><textarea id="description" name="description" rows="4" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $matiere->description ?? '') }}</textarea><x-input-error :messages="$errors->get('description')" class="mt-2" /></div>
    </div>
    <div class="flex justify-end gap-3 border-t border-slate-100 pt-4"><a href="{{ route('admin.matieres.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700">Annuler</a><x-primary-button>{{ $isEdit ? 'Enregistrer' : 'Créer la matière' }}</x-primary-button></div>
</form>
