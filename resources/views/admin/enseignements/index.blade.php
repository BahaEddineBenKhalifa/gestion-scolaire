@extends('layouts.app')
@section('title', 'Affectations')
@section('content')
    <x-page-heading title="Affectations pédagogiques" description="Associez un maître, une classe et une matière." :action-url="route('admin.enseignements.create')" action-label="Créer une affectation" />
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
        <x-grid.toolbar placeholder="Enseignant, classe ou matière…" :filters="$filtres ?? []" :total="$enseignements->total()" />
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50/80 text-left text-[0.7rem] font-semibold uppercase tracking-wider text-slate-500"><tr><x-grid.th sort="maitre">Enseignant</x-grid.th><x-grid.th sort="classe">Classe</x-grid.th><x-grid.th sort="matiere">Matière</x-grid.th><th class="px-5 py-3 text-right">Actions</th></tr></thead>
            <tbody class="divide-y divide-slate-100 [&>tr]:transition-colors [&>tr:hover]:bg-slate-50/70">
                @forelse($enseignements as $enseignement)
                    <tr><td class="px-5 py-3.5 font-medium text-slate-900">{{ $enseignement->maitre?->name ?? '—' }}</td><td class="px-5 py-3.5 text-slate-600">{{ $enseignement->classe?->nom ?? '—' }}</td><td class="px-5 py-3.5 text-slate-600">{{ $enseignement->matiere?->nom ?? '—' }}</td><td class="whitespace-nowrap px-5 py-3 text-right space-x-1.5"><x-icon-button :href="route('admin.enseignements.edit', $enseignement)" icon="edit" label="Modifier" modal /><x-delete-button :action="route('admin.enseignements.destroy', $enseignement)" confirm="Supprimer cette affectation ?" /></td></tr>
                @empty
                    <tr><td colspan="4"><x-empty-state message="Aucune affectation créée." /></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <x-pagination :paginator="$enseignements" />
    </div>
@endsection
