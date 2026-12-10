@extends('layouts.app')
@section('title', 'Faire l’appel')
@section('content')
    <x-page-heading title="Faire l’appel" description="{{ $emploiDuTemps->enseignement?->classe?->nom }} · {{ $emploiDuTemps->enseignement?->matiere?->nom }} · {{ ucfirst($emploiDuTemps->jour_semaine) }} {{ substr($emploiDuTemps->heure_debut, 0, 5) }}" />
    <form method="POST" action="{{ route('maitre.presences.store', $emploiDuTemps) }}" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        @csrf
        <div class="border-b border-slate-100 px-5 py-4"><label for="date_seance" class="text-sm font-semibold text-slate-700">Date de la séance</label><input id="date_seance" name="date_seance" type="date" value="{{ old('date_seance', today()->format('Y-m-d')) }}" required class="ml-3 rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"><x-input-error :messages="$errors->get('date_seance')" class="mt-2" /></div>
        <div class="divide-y divide-slate-100">
            @forelse($eleves as $index => $eleve)
                <div class="grid gap-3 px-5 py-4 sm:grid-cols-[1fr_12rem_1fr] sm:items-center">
                    <div><p class="font-medium">{{ $eleve->prenom }} {{ $eleve->nom }}</p><p class="text-xs text-slate-500">Matricule : {{ $eleve->matricule }}</p></div>
                    <input type="hidden" name="presences[{{ $index }}][eleve_id]" value="{{ $eleve->id }}">
                    <select name="presences[{{ $index }}][statut]" aria-label="Statut de {{ $eleve->prenom }} {{ $eleve->nom }}" class="rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                        @foreach(['present' => 'Présent', 'absent' => 'Absent', 'retard' => 'En retard'] as $value => $label)
                            <option value="{{ $value }}" @selected(old("presences.$index.statut", 'present') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <input name="presences[{{ $index }}][remarque]" value="{{ old("presences.$index.remarque") }}" placeholder="Remarque (facultative)" class="rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            @empty
                <x-empty-state message="Aucun élève n’est rattaché à cette classe." />
            @endforelse
        </div>
        <div class="flex justify-end gap-3 border-t border-slate-100 px-5 py-4"><a href="{{ route('maitre.emplois-du-temps.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700">Annuler</a><x-primary-button :disabled="$eleves->isEmpty()">Enregistrer l’appel</x-primary-button></div>
        <div class="px-5 pb-4"><x-input-error :messages="$errors->get('presences')" /></div>
    </form>
@endsection
