@extends('layouts.app')
@section('title', 'Classes')
@section('content')
    <x-page-heading title="Classes" description="Groupes pédagogiques et capacité d’accueil." :action-url="route('admin.classes.create')" action-label="Ajouter une classe" />
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
        <x-grid.toolbar placeholder="Nom, niveau ou section…" :filters="$filtres ?? []" :total="$classes->total()" />
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/80 text-left text-[0.7rem] font-semibold uppercase tracking-wider text-slate-500"><tr><x-grid.th sort="nom">Classe</x-grid.th><x-grid.th sort="niveau">Niveau</x-grid.th><x-grid.th sort="section">Section</x-grid.th><x-grid.th sort="annee">Année scolaire</x-grid.th><x-grid.th sort="capacite">Capacité</x-grid.th><th class="px-5 py-3 text-right">Actions</th></tr></thead>
                <tbody class="divide-y divide-slate-100 [&>tr]:transition-colors [&>tr:hover]:bg-slate-50/70">
                    @forelse($classes as $classe)
                        <tr>
                            <td class="px-5 py-3.5 font-medium text-slate-900">{{ $classe->nom }}</td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $classe->niveau }}</td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $classe->section ?: '—' }}</td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $classe->anneeScolaire?->libelle ?? '—' }}</td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $classe->capacite ?? '—' }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right space-x-1.5">
                                <x-icon-button :href="route('admin.classes.edit', $classe)" icon="edit" label="Modifier" modal />
                                <x-delete-button :action="route('admin.classes.destroy', $classe)" confirm="Supprimer cette classe ?" />
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-empty-state message="Aucune classe enregistrée." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$classes" />
    </div>
@endsection
