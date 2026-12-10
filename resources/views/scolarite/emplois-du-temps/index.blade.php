@extends('layouts.app')
@section('title', 'Emplois du temps')
@section('content')
    <x-page-heading title="Emplois du temps" description="Séances planifiées par classe, matière et enseignant." :action-url="route('scolarite.emplois-du-temps.create')" action-label="Ajouter une séance" />
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
        <x-grid.toolbar placeholder="Classe, matière, maître ou salle…" :filters="$filtres ?? []" :total="$emploisDuTemps->total()" />
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50/80 text-left text-[0.7rem] font-semibold uppercase tracking-wider text-slate-500"><tr><x-grid.th sort="jour">Jour</x-grid.th><x-grid.th sort="horaire">Horaire</x-grid.th><th class="px-5 py-3">Classe</th><th class="px-5 py-3">Matière / maître</th><x-grid.th sort="salle">Salle</x-grid.th><th class="px-5 py-3 text-right">Actions</th></tr></thead>
            <tbody class="divide-y divide-slate-100 [&>tr]:transition-colors [&>tr:hover]:bg-slate-50/70">
                @forelse($emploisDuTemps as $emploi)
                    <tr><td class="px-5 py-3.5 font-medium capitalize text-slate-900">{{ $emploi->jour_semaine }}</td><td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ substr($emploi->heure_debut, 0, 5) }} – {{ substr($emploi->heure_fin, 0, 5) }}</td><td class="px-5 py-3.5 text-slate-600">{{ $emploi->enseignement?->classe?->nom }}</td><td class="px-5 py-3.5 text-slate-600">{{ $emploi->enseignement?->matiere?->nom }}<span class="block text-xs text-slate-400">{{ $emploi->enseignement?->maitre?->name }}</span></td><td class="px-5 py-3.5 text-slate-600">{{ $emploi->salle ?: '—' }}</td><td class="whitespace-nowrap px-5 py-3 text-right space-x-1.5"><x-icon-button :href="route('scolarite.emplois-du-temps.edit', $emploi)" icon="edit" label="Modifier" modal /><x-delete-button :action="route('scolarite.emplois-du-temps.destroy', $emploi)" confirm="Supprimer cette séance ?" /></td></tr>
                @empty
                    <tr><td colspan="6"><x-empty-state message="Aucune séance planifiée." /></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <x-pagination :paginator="$emploisDuTemps" />
    </div>
@endsection
