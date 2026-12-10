@extends('layouts.app')
@section('title', 'Matières')
@section('content')
    <x-page-heading title="Matières" description="Référentiel des matières enseignées." :action-url="route('admin.matieres.create')" action-label="Ajouter une matière" />
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
        <x-grid.toolbar placeholder="Code, nom ou description…" :filters="$filtres ?? []" :total="$matieres->total()" />
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50/80 text-left text-[0.7rem] font-semibold uppercase tracking-wider text-slate-500"><tr><x-grid.th sort="code">Code</x-grid.th><x-grid.th sort="nom">Matière</x-grid.th><th class="px-5 py-3">Description</th><th class="px-5 py-3 text-right">Actions</th></tr></thead>
            <tbody class="divide-y divide-slate-100 [&>tr]:transition-colors [&>tr:hover]:bg-slate-50/70">
                @forelse($matieres as $matiere)
                    <tr><td class="px-5 py-3.5 font-mono text-slate-600">{{ $matiere->code }}</td><td class="px-5 py-3.5 font-medium text-slate-900">{{ $matiere->nom }}</td><td class="max-w-lg truncate px-5 py-3.5 text-slate-600">{{ $matiere->description ?: '—' }}</td><td class="whitespace-nowrap px-5 py-3 text-right space-x-1.5"><x-icon-button :href="route('admin.matieres.edit', $matiere)" icon="edit" label="Modifier" modal /><x-delete-button :action="route('admin.matieres.destroy', $matiere)" confirm="Supprimer cette matière ?" /></td></tr>
                @empty
                    <tr><td colspan="4"><x-empty-state message="Aucune matière enregistrée." /></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <x-pagination :paginator="$matieres" />
    </div>
@endsection
