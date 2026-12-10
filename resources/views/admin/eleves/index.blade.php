@extends('layouts.app')
@section('title', 'Élèves')
@section('content')
    <x-page-heading title="Élèves" description="Dossiers, classes et état d’inscription." :action-url="route('admin.eleves.create')" action-label="Ajouter un élève" />
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
        <x-grid.toolbar placeholder="Nom, prénom ou matricule…" :filters="$filtres ?? []" :total="$eleves->total()" />
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50/80 text-left text-[0.7rem] font-semibold uppercase tracking-wider text-slate-500"><tr><x-grid.th sort="matricule">Matricule</x-grid.th><x-grid.th sort="nom">Élève</x-grid.th><x-grid.th sort="classe">Classe</x-grid.th><x-grid.th sort="statut">Statut</x-grid.th><th class="px-5 py-3 text-right">Actions</th></tr></thead>
            <tbody class="divide-y divide-slate-100 [&>tr]:transition-colors [&>tr:hover]:bg-slate-50/70">
                @forelse($eleves as $eleve)
                    <tr><td class="px-5 py-3.5 font-mono text-slate-600">{{ $eleve->matricule }}</td><td class="px-5 py-3.5 font-medium text-slate-900">{{ $eleve->prenom }} {{ $eleve->nom }}</td><td class="px-5 py-3.5 text-slate-600">{{ $eleve->classe?->nom ?? '—' }}</td><td class="px-5 py-3.5"><x-status-badge :value="$eleve->is_active ? 'active' : 'inactive'" /></td><td class="whitespace-nowrap px-5 py-3 text-right space-x-1.5"><x-icon-button :href="route('admin.eleves.edit', $eleve)" icon="edit" label="Modifier" modal /><x-delete-button :action="route('admin.eleves.destroy', $eleve)" confirm="Supprimer ce dossier élève ?" /></td></tr>
                @empty
                    <tr><td colspan="5"><x-empty-state message="Aucun élève enregistré." /></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <x-pagination :paginator="$eleves" />
    </div>
@endsection
