@php($isEdit = isset($anneesScolaire))
<form method="POST" action="{{ $isEdit ? route('admin.annees-scolaires.update', $anneesScolaire) : route('admin.annees-scolaires.store') }}" class="space-y-5">
    @csrf
    @if($isEdit) @method('PUT') @endif
    <div class="grid gap-5 md:grid-cols-2">
        <div class="md:col-span-2"><x-input-label for="libelle" value="Libellé" /><x-text-input id="libelle" name="libelle" class="mt-1 block w-full" :value="old('libelle', $anneesScolaire->libelle ?? '')" placeholder="2026–2027" required /><x-input-error :messages="$errors->get('libelle')" class="mt-2" /></div>
        <div><x-input-label for="date_debut" value="Date de début" /><x-text-input id="date_debut" name="date_debut" type="date" class="mt-1 block w-full" :value="old('date_debut', isset($anneesScolaire) ? $anneesScolaire->date_debut->format('Y-m-d') : '')" required /><x-input-error :messages="$errors->get('date_debut')" class="mt-2" /></div>
        <div><x-input-label for="date_fin" value="Date de fin" /><x-text-input id="date_fin" name="date_fin" type="date" class="mt-1 block w-full" :value="old('date_fin', isset($anneesScolaire) ? $anneesScolaire->date_fin->format('Y-m-d') : '')" required /><x-input-error :messages="$errors->get('date_fin')" class="mt-2" /></div>
        <div class="md:col-span-2"><input type="hidden" name="est_active" value="0"><label class="flex items-center gap-2 text-sm text-slate-700"><input type="checkbox" name="est_active" value="1" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" @checked((bool) old('est_active', $anneesScolaire->est_active ?? false))>Année scolaire active</label><x-input-error :messages="$errors->get('est_active')" class="mt-2" /></div>
    </div>
    <div class="flex justify-end gap-3 border-t border-slate-100 pt-4"><a href="{{ route('admin.annees-scolaires.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700">Annuler</a><x-primary-button>{{ $isEdit ? 'Enregistrer' : 'Créer l’année' }}</x-primary-button></div>
</form>
