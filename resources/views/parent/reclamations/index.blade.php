@extends('layouts.app')
@section('title', 'Mes réclamations')
@section('content')
    <x-page-heading title="Mes réclamations" description="Consultez les demandes et réponses de la scolarité." :action-url="route('parent.reclamations.create')" action-label="Nouvelle réclamation" />
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
        <x-grid.toolbar placeholder="Sujet ou enfant…" :filters="$filtres ?? []" :total="$reclamations->total()" />
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50/80 text-left text-[0.7rem] font-semibold uppercase tracking-wider text-slate-500"><tr><x-grid.th sort="sujet">Sujet</x-grid.th><th class="px-5 py-3">Enfant concerné</th><x-grid.th sort="date">Date</x-grid.th><x-grid.th sort="statut">Statut</x-grid.th><th class="px-5 py-3 text-right">Détail</th></tr></thead>
            <tbody class="divide-y divide-slate-100 [&>tr]:transition-colors [&>tr:hover]:bg-slate-50/70">
                @forelse($reclamations as $reclamation)
                    <tr><td class="px-5 py-3.5 font-medium">{{ $reclamation->sujet }}</td><td class="px-5 py-3.5 text-slate-600">{{ $reclamation->eleve ? $reclamation->eleve->prenom.' '.$reclamation->eleve->nom : 'Demande générale' }}</td><td class="px-5 py-3.5 text-slate-600">{{ $reclamation->created_at->format('d/m/Y') }}</td><td class="px-5 py-3.5"><x-status-badge :value="$reclamation->statut" /></td><td class="whitespace-nowrap px-5 py-3 text-right space-x-1.5"><x-icon-button :href="route('parent.reclamations.show', $reclamation)" icon="eye" label="Consulter" tone="slate" /></td></tr>
                @empty
                    <tr><td colspan="5"><x-empty-state message="Aucune réclamation envoyée." /></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <x-pagination :paginator="$reclamations" />
    </div>
@endsection
