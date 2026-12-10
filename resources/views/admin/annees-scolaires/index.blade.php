@extends('layouts.app')
@section('title', 'Années scolaires')
@section('content')
    <x-page-heading title="Années scolaires" description="Définissez les périodes de référence de l’établissement." :action-url="route('admin.annees-scolaires.create')" action-label="Ajouter une année" />
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
        <x-grid.toolbar placeholder="Rechercher un libellé…" :filters="$filtres ?? []" :total="$anneesScolaires->total()" />
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50/80 text-left text-[0.7rem] font-semibold uppercase tracking-wider text-slate-500"><tr><x-grid.th sort="libelle">Libellé</x-grid.th><x-grid.th sort="debut">Début</x-grid.th><x-grid.th sort="fin">Fin</x-grid.th><x-grid.th sort="etat">État</x-grid.th><th class="px-5 py-3 text-right">Actions</th></tr></thead>
            <tbody class="divide-y divide-slate-100 [&>tr]:transition-colors [&>tr:hover]:bg-slate-50/70">
                @forelse($anneesScolaires as $annee)
                    <tr><td class="px-5 py-3.5 font-medium text-slate-900">{{ $annee->libelle }}</td><td class="px-5 py-3.5 text-slate-600">{{ $annee->date_debut->format('d/m/Y') }}</td><td class="px-5 py-3.5 text-slate-600">{{ $annee->date_fin->format('d/m/Y') }}</td><td class="px-5 py-3.5"><x-status-badge :value="$annee->est_active ? 'active' : 'inactive'" /></td><td class="whitespace-nowrap px-5 py-3 text-right space-x-1.5"><x-icon-button :href="route('admin.annees-scolaires.edit', $annee)" icon="edit" label="Modifier" modal /><x-delete-button :action="route('admin.annees-scolaires.destroy', $annee)" confirm="Supprimer cette année scolaire ?" /></td></tr>
                @empty
                    <tr><td colspan="5"><x-empty-state message="Aucune année scolaire enregistrée." /></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <x-pagination :paginator="$anneesScolaires" />
    </div>
@endsection
