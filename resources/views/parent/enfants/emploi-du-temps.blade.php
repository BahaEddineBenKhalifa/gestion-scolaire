@extends('layouts.app')
@section('title', 'Planning de '.$eleve->prenom.' '.$eleve->nom)
@section('content')
    <x-page-heading :title="'Planning de '.$eleve->prenom.' '.$eleve->nom" description="Séances de sa classe et enseignants associés." />
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50/80 text-left text-[0.7rem] font-semibold uppercase tracking-wider text-slate-500"><tr><th class="px-5 py-3">Jour</th><th class="px-5 py-3">Horaire</th><th class="px-5 py-3">Matière</th><th class="px-5 py-3">Enseignant</th><th class="px-5 py-3">Salle</th></tr></thead>
            <tbody class="divide-y divide-slate-100 [&>tr]:transition-colors [&>tr:hover]:bg-slate-50/70">
                @forelse($emploisDuTemps as $emploi)
                    <tr><td class="px-5 py-3.5 font-medium capitalize">{{ $emploi->jour_semaine }}</td><td class="px-5 py-3.5 text-slate-600">{{ substr($emploi->heure_debut, 0, 5) }} – {{ substr($emploi->heure_fin, 0, 5) }}</td><td class="px-5 py-3.5 text-slate-600">{{ $emploi->enseignement?->matiere?->nom }}</td><td class="px-5 py-3.5 text-slate-600">{{ $emploi->enseignement?->maitre?->name }}</td><td class="px-5 py-3.5 text-slate-600">{{ $emploi->salle ?: '—' }}</td></tr>
                @empty
                    <tr><td colspan="5"><x-empty-state message="Aucune séance planifiée pour cette classe." /></td></tr>
                @endforelse
            </tbody>
        </table></div>
    </div>
    <a href="{{ route('parent.enfants.index') }}" class="mt-5 inline-flex font-semibold text-indigo-700">← Retour aux enfants</a>
@endsection
