@extends('layouts.app')
@section('title', 'Mes réclamations')
@section('content')
    <x-page-heading title="Mes réclamations" description="Consultez les demandes et réponses de la scolarité." :action-url="route('parent.reclamations.create')" action-label="Nouvelle réclamation" />
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">Sujet</th><th class="px-5 py-3">Enfant concerné</th><th class="px-5 py-3">Date</th><th class="px-5 py-3">Statut</th><th class="px-5 py-3 text-right">Détail</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($reclamations as $reclamation)
                    <tr><td class="px-5 py-4 font-medium">{{ $reclamation->sujet }}</td><td class="px-5 py-4 text-slate-600">{{ $reclamation->eleve ? $reclamation->eleve->prenom.' '.$reclamation->eleve->nom : 'Demande générale' }}</td><td class="px-5 py-4 text-slate-600">{{ $reclamation->created_at->format('d/m/Y') }}</td><td class="px-5 py-4"><x-status-badge :value="$reclamation->statut" /></td><td class="px-5 py-4 text-right"><a class="font-semibold text-indigo-700" href="{{ route('parent.reclamations.show', $reclamation) }}">Consulter →</a></td></tr>
                @empty
                    <tr><td colspan="5"><x-empty-state message="Aucune réclamation envoyée." /></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <x-pagination :paginator="$reclamations" />
    </div>
@endsection
