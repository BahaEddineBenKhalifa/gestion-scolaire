@extends('layouts.app')
@section('title', 'Notes')
@section('content')
    <x-page-heading title="Notes" description="Résultats liés à vos enseignements." :action-url="route('maitre.notes.create')" action-label="Saisir une note" />
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
        <x-grid.toolbar placeholder="Élève ou évaluation…" :filters="$filtres ?? []" :total="$notes->total()" />
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50/80 text-left text-[0.7rem] font-semibold uppercase tracking-wider text-slate-500"><tr><x-grid.th sort="eleve">Élève</x-grid.th><x-grid.th sort="evaluation">Évaluation</x-grid.th><th class="px-5 py-3">Classe / matière</th><x-grid.th sort="note">Résultat</x-grid.th><x-grid.th sort="statut">Statut</x-grid.th><th class="px-5 py-3 text-right">Action</th></tr></thead>
            <tbody class="divide-y divide-slate-100 [&>tr]:transition-colors [&>tr:hover]:bg-slate-50/70">
                @forelse($notes as $note)
                    <tr><td class="px-5 py-3.5 font-medium">{{ $note->eleve?->prenom }} {{ $note->eleve?->nom }}</td><td class="px-5 py-3.5 text-slate-600">{{ $note->libelle }}<span class="block text-xs text-slate-400">{{ $note->date_evaluation->format('d/m/Y') }}</span></td><td class="px-5 py-3.5 text-slate-600">{{ $note->enseignement?->classe?->nom }} · {{ $note->enseignement?->matiere?->nom }}</td><td class="px-5 py-3.5 font-semibold">{{ $note->valeur }} / {{ $note->bareme }}</td><td class="px-5 py-3.5"><x-status-badge :value="$note->statut" /></td><td class="px-5 py-3.5 text-right">@if($note->statut === \App\Models\Note::STATUT_EN_ATTENTE)<x-icon-button :href="route('maitre.notes.edit', $note)" icon="edit" label="Modifier" modal />@else<span class="text-slate-400">Verrouillée</span>@endif</td></tr>
                @empty
                    <tr><td colspan="6"><x-empty-state message="Aucune note saisie." /></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <x-pagination :paginator="$notes" />
    </div>
@endsection
