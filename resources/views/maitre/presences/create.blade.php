@extends('layouts.app')
@section('title', 'Faire l’appel')
@section('content')
    <x-page-heading title="Faire l’appel" description="{{ $emploiDuTemps->enseignement?->classe?->nom }} · {{ $emploiDuTemps->enseignement?->matiere?->nom }} · {{ ucfirst($emploiDuTemps->jour_semaine) }} {{ substr($emploiDuTemps->heure_debut, 0, 5) }}" />
    <div class="max-w-5xl rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card sm:p-8">
        <form data-modal-size="3xl" method="POST" action="{{ route('maitre.presences.store', $emploiDuTemps) }}" class="space-y-5">
            @csrf
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="w-full sm:w-56">
                    <x-input-label for="date_seance" value="Date de la séance" />
                    <x-text-input id="date_seance" name="date_seance" type="date" class="mt-1.5 block w-full" :value="old('date_seance', today()->format('Y-m-d'))" required />
                    <x-input-error :messages="$errors->get('date_seance')" class="mt-1.5" />
                </div>
                <p class="text-sm text-slate-500"><span class="font-semibold text-slate-700">{{ $eleves->count() }}</span> {{ $eleves->count() > 1 ? 'élèves' : 'élève' }} dans la classe</p>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200">
                <div class="hidden grid-cols-[1fr_auto_16rem] gap-4 bg-slate-50/80 px-4 py-2.5 text-[0.7rem] font-semibold uppercase tracking-wider text-slate-500 md:grid">
                    <span>Élève</span><span>Statut</span><span>Remarque</span>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($eleves as $index => $eleve)
                        <div class="grid gap-3 px-4 py-3.5 md:grid-cols-[1fr_auto_16rem] md:items-center" data-field>
                            <div class="flex min-w-0 items-center gap-3">
                                <x-avatar :user="(object) ['name' => $eleve->prenom.' '.$eleve->nom]" size="sm" />
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-slate-900">{{ $eleve->prenom }} {{ $eleve->nom }}</p>
                                    <p class="text-xs text-slate-500">Matricule : <span class="font-mono">{{ $eleve->matricule }}</span></p>
                                </div>
                            </div>
                            <input type="hidden" name="presences[{{ $index }}][eleve_id]" value="{{ $eleve->id }}">
                            <fieldset class="flex gap-1 rounded-xl bg-slate-100 p-1" aria-label="Statut de {{ $eleve->prenom }} {{ $eleve->nom }}">
                                @foreach(['present' => ['Présent', 'peer-checked:bg-emerald-500'], 'absent' => ['Absent', 'peer-checked:bg-rose-500'], 'retard' => ['En retard', 'peer-checked:bg-amber-500']] as $value => [$label, $tone])
                                    <label class="relative cursor-pointer">
                                        <input type="radio" class="peer sr-only" name="presences[{{ $index }}][statut]" value="{{ $value }}" required @checked(old("presences.$index.statut", 'present') === $value)>
                                        <span class="block rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:text-slate-900 peer-checked:text-white peer-checked:shadow-sm peer-focus-visible:ring-2 peer-focus-visible:ring-indigo-500/40 {{ $tone }}">{{ $label }}</span>
                                    </label>
                                @endforeach
                            </fieldset>
                            <input name="presences[{{ $index }}][remarque]" value="{{ old("presences.$index.remarque") }}" placeholder="Remarque (facultative)" aria-label="Remarque pour {{ $eleve->prenom }} {{ $eleve->nom }}"
                                   class="block w-full rounded-xl border-slate-200 px-3 py-2 text-sm shadow-sm transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15">
                        </div>
                    @empty
                        <x-empty-state message="Aucun élève n’est rattaché à cette classe." icon="student" />
                    @endforelse
                </div>
            </div>
            <x-input-error :messages="$errors->get('presences')" />

            <div class="form-actions flex justify-end gap-3 border-t border-slate-100 pt-5">
                <a href="{{ route('maitre.emplois-du-temps.index') }}" data-modal-cancel class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50">Annuler</a>
                <x-primary-button :disabled="$eleves->isEmpty()">Enregistrer l’appel</x-primary-button>
            </div>
        </form>
    </div>
@endsection
