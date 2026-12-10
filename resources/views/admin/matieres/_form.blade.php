@php($isEdit = isset($matiere))
<form data-modal-size="lg" method="POST" action="{{ $isEdit ? route('admin.matieres.update', $matiere) : route('admin.matieres.store') }}" class="space-y-5">
    @csrf
    @if($isEdit) @method('PUT') @endif
    <div class="space-y-5">
        <div><x-input-label for="code" value="Code" /><x-text-input id="code" name="code" class="mt-1.5 block w-full" :value="old('code', $matiere->code ?? '')" required /><x-input-error :messages="$errors->get('code')" class="mt-1.5" /></div>
        <div><x-input-label for="nom" value="Nom de la matière" /><x-text-input id="nom" name="nom" class="mt-1.5 block w-full" :value="old('nom', $matiere->nom ?? '')" required /><x-input-error :messages="$errors->get('nom')" class="mt-1.5" /></div>
        <div><x-input-label for="description" value="Description (facultative)" /><textarea id="description" name="description" rows="4" class="mt-1.5 block w-full rounded-xl border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15">{{ old('description', $matiere->description ?? '') }}</textarea><x-input-error :messages="$errors->get('description')" class="mt-1.5" /></div>
    </div>
    <div class="form-actions flex justify-end gap-3 border-t border-slate-100 pt-5"><a href="{{ route('admin.matieres.index') }}" data-modal-cancel class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50">Annuler</a><x-primary-button>{{ $isEdit ? 'Enregistrer' : 'Créer la matière' }}</x-primary-button></div>
</form>
