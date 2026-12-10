@php($isEdit = isset($note))
<form data-modal-size="xl" method="POST"
    @unless($isEdit)
        x-data="{
            filtrerEleves() {
                const enseignement = this.$refs.enseignement, eleve = this.$refs.eleve;
                Array.from(eleve.options).forEach((option) => {
                    if (! option.value) return;
                    option.hidden = option.dataset.enseignement !== enseignement.value;
                    option.disabled = option.hidden;
                });
                if (eleve.selectedOptions[0]?.disabled) eleve.value = '';
            },
        }"
        x-init="filtrerEleves()"
    @endunless action="{{ $isEdit ? route('maitre.notes.update', $note) : route('maitre.notes.store') }}" class="space-y-5">
    @csrf
    @if($isEdit) @method('PUT') @endif
    @if($isEdit)
        <input type="hidden" name="enseignement_id" value="{{ old('enseignement_id', $note->enseignement_id) }}">
        <div class="rounded-lg bg-slate-50 p-4 text-sm text-slate-600"><span class="font-semibold text-slate-900">Enseignement :</span> {{ $note->enseignement?->matiere?->nom }} · {{ $note->enseignement?->classe?->nom }}</div>
        <div>
            <x-input-label for="eleve_id" value="Élève" />
            <select id="eleve_id" name="eleve_id" class="mt-1.5 block w-full rounded-xl border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15" required>
                @foreach($note->enseignement->classe->eleves as $eleve)
                    <option value="{{ $eleve->id }}" @selected((string) old('eleve_id', $note->eleve_id) === (string) $eleve->id)>{{ $eleve->prenom }} {{ $eleve->nom }} · {{ $eleve->matricule }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('eleve_id')" class="mt-1.5" />
        </div>
    @else
        <div><x-input-label for="enseignement_id" value="Enseignement" /><select id="enseignement_id" name="enseignement_id" x-ref="enseignement" x-on:change="filtrerEleves()" class="mt-1.5 block w-full rounded-xl border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15" required><option value="">Choisir un enseignement</option>@foreach($enseignements as $enseignement)<option value="{{ $enseignement->id }}" @selected((string) old('enseignement_id') === (string) $enseignement->id)>{{ $enseignement->matiere?->nom }} · {{ $enseignement->classe?->nom }}</option>@endforeach</select><x-input-error :messages="$errors->get('enseignement_id')" class="mt-1.5" /></div>
        <div>
            <x-input-label for="eleve_id" value="Élève" />
            <select id="eleve_id" name="eleve_id" x-ref="eleve" class="mt-1.5 block w-full rounded-xl border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15" required>
                <option value="">Choisir d’abord un enseignement</option>
                @foreach($enseignements as $enseignement)
                    @foreach($enseignement->classe->eleves as $eleve)
                        <option value="{{ $eleve->id }}" data-enseignement="{{ $enseignement->id }}" @selected((string) old('eleve_id') === (string) $eleve->id)>{{ $eleve->prenom }} {{ $eleve->nom }} · {{ $eleve->matricule }}</option>
                    @endforeach
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('eleve_id')" class="mt-1.5" />
            <p class="mt-1 text-xs text-slate-500">La liste est limitée aux élèves des classes où vous enseignez.</p>
        </div>
    @endif
    <div><x-input-label for="libelle" value="Intitulé de l’évaluation" /><x-text-input id="libelle" name="libelle" class="mt-1.5 block w-full" :value="old('libelle', $note->libelle ?? '')" required /><x-input-error :messages="$errors->get('libelle')" class="mt-1.5" /></div>
    <div class="grid gap-5 sm:grid-cols-3">
        <div><x-input-label for="valeur" value="Note obtenue" /><x-text-input id="valeur" name="valeur" type="number" step="0.01" min="0" class="mt-1.5 block w-full" :value="old('valeur', $note->valeur ?? '')" required /><x-input-error :messages="$errors->get('valeur')" class="mt-1.5" /></div>
        <div><x-input-label for="bareme" value="Barème" /><x-text-input id="bareme" name="bareme" type="number" step="0.01" min="0.01" class="mt-1.5 block w-full" :value="old('bareme', $note->bareme ?? '')" required /><x-input-error :messages="$errors->get('bareme')" class="mt-1.5" /></div>
        <div><x-input-label for="date_evaluation" value="Date de l’évaluation" /><x-text-input id="date_evaluation" name="date_evaluation" type="date" class="mt-1.5 block w-full" :value="old('date_evaluation', isset($note) ? $note->date_evaluation->format('Y-m-d') : '')" required /><x-input-error :messages="$errors->get('date_evaluation')" class="mt-1.5" /></div>
    </div>
    <div class="form-actions flex justify-end gap-3 border-t border-slate-100 pt-5"><a href="{{ route('maitre.notes.index') }}" data-modal-cancel class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50">Annuler</a><x-primary-button>{{ $isEdit ? 'Enregistrer la note' : 'Transmettre pour validation' }}</x-primary-button></div>
</form>
