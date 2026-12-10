@extends('layouts.app')
@section('title', 'Notes')
@section('content')
    <x-page-heading title="Notes" description="Résultats liés à vos enseignements." :action-url="route('maitre.notes.create')" action-label="Saisir une note" />
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">Élève</th><th class="px-5 py-3">Évaluation</th><th class="px-5 py-3">Classe / matière</th><th class="px-5 py-3">Résultat</th><th class="px-5 py-3">Statut</th><th class="px-5 py-3 text-right">Action</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($notes as $note)
                    <tr><td class="px-5 py-4 font-medium">{{ $note->eleve?->prenom }} {{ $note->eleve?->nom }}</td><td class="px-5 py-4 text-slate-600">{{ $note->libelle }}<span class="block text-xs text-slate-400">{{ $note->date_evaluation->format('d/m/Y') }}</span></td><td class="px-5 py-4 text-slate-600">{{ $note->enseignement?->classe?->nom }} · {{ $note->enseignement?->matiere?->nom }}</td><td class="px-5 py-4 font-semibold">{{ $note->valeur }} / {{ $note->bareme }}</td><td class="px-5 py-4"><x-status-badge :value="$note->statut" /></td><td class="px-5 py-4 text-right">@if($note->statut === \App\Models\Note::STATUT_EN_ATTENTE)<a class="font-semibold text-indigo-700" href="{{ route('maitre.notes.edit', $note) }}">Modifier</a>@else<span class="text-slate-400">Verrouillée</span>@endif</td></tr>
                @empty
                    <tr><td colspan="6"><x-empty-state message="Aucune note saisie." /></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <x-pagination :paginator="$notes" />
    </div>
@endsection
