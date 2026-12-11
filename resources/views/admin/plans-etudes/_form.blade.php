@php($isEdit = isset($plan))
@php($champ = 'block w-full rounded-xl border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15')
<form data-modal-size="2xl" method="POST" action="{{ $isEdit ? route('admin.plans-etudes.update', $plan) : route('admin.plans-etudes.store') }}" class="space-y-5">
    @csrf
    @if($isEdit) @method('PUT') @endif
    <div class="grid gap-5 md:grid-cols-3">
        <div>
            <x-input-label for="annee_scolaire_id" value="Année scolaire" />
            <select id="annee_scolaire_id" name="annee_scolaire_id" class="mt-1.5 {{ $champ }}" required>
                @foreach($annees as $annee)
                    <option value="{{ $annee->id }}" @selected((string) old('annee_scolaire_id', $plan->annee_scolaire_id ?? $annees->firstWhere('est_active')?->id) === (string) $annee->id)>{{ $annee->libelle }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('annee_scolaire_id')" class="mt-1.5" />
        </div>
        <div>
            <x-input-label for="niveau" value="Niveau" />
            <x-text-input id="niveau" name="niveau" list="niveaux-classes" class="mt-1.5 block w-full" :value="old('niveau', $plan->niveau ?? '')" placeholder="5ème année" required />
            <datalist id="niveaux-classes">@foreach($niveaux as $niveau)<option value="{{ $niveau }}"></option>@endforeach</datalist>
            <x-input-error :messages="$errors->get('niveau')" class="mt-1.5" />
        </div>
        <div>
            <x-input-label for="libelle" value="Libellé" />
            <x-text-input id="libelle" name="libelle" class="mt-1.5 block w-full" :value="old('libelle', $plan->libelle ?? '')" placeholder="Frais de scolarité 5ème année" required />
            <x-input-error :messages="$errors->get('libelle')" class="mt-1.5" />
        </div>
    </div>

    <fieldset>
        <legend class="text-sm font-semibold text-slate-800">Tranches</legend>
        <p class="mt-0.5 text-xs text-slate-500">Le parent paie à son rythme ; ses paiements soldent les tranches dans l’ordre des échéances.</p>
        <x-input-error :messages="$errors->get('tranches')" class="mt-1.5" />
        <div class="mt-3 space-y-2">
            <div class="grid grid-cols-[1fr_8rem_10rem] gap-2 px-1 text-[0.7rem] font-semibold uppercase tracking-wider text-slate-400"><span>Libellé</span><span>Montant (DT)</span><span>Échéance</span></div>
            @for($i = 0; $i < $lignes; $i++)
                @php($tranche = isset($plan) ? $plan->tranches->get($i) : null)
                <div class="grid grid-cols-[1fr_8rem_10rem] gap-2">
                    <input type="text" name="tranches[{{ $i }}][libelle]" value="{{ old("tranches.$i.libelle", $tranche?->libelle) }}" maxlength="80" placeholder="{{ $i === 0 ? '1ère tranche' : ($i + 1).'ème tranche' }}" class="{{ $champ }}">
                    <input type="number" step="0.01" min="0.01" name="tranches[{{ $i }}][montant]" value="{{ old("tranches.$i.montant", $tranche?->montant) }}" class="{{ $champ }} text-right">
                    <input type="date" name="tranches[{{ $i }}][date_echeance]" value="{{ old("tranches.$i.date_echeance", $tranche?->date_echeance?->format('Y-m-d')) }}" class="{{ $champ }}">
                </div>
                @foreach(['libelle', 'montant', 'date_echeance'] as $cle)
                    <x-input-error :messages="$errors->get('tranches.'.$i.'.'.$cle)" />
                @endforeach
            @endfor
        </div>
    </fieldset>

    <div class="form-actions flex justify-end gap-3 border-t border-slate-100 pt-5"><a href="{{ route('admin.plans-etudes.index') }}" data-modal-cancel class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50">Annuler</a><x-primary-button>{{ $isEdit ? 'Enregistrer' : 'Créer le plan' }}</x-primary-button></div>
</form>
