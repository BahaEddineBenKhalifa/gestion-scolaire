@extends('layouts.app')
@section('title', 'Présences')
@section('content')
    <x-page-heading title="Présences" description="Historique des appels de vos séances." />
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">Date</th><th class="px-5 py-3">Élève</th><th class="px-5 py-3">Classe</th><th class="px-5 py-3">Statut</th><th class="px-5 py-3">Remarque</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($presences as $presence)
                    <tr><td class="px-5 py-4 text-slate-600">{{ $presence->date_seance->format('d/m/Y') }}</td><td class="px-5 py-4 font-medium">{{ $presence->eleve?->prenom }} {{ $presence->eleve?->nom }}</td><td class="px-5 py-4 text-slate-600">{{ $presence->emploiDuTemps?->enseignement?->classe?->nom }}</td><td class="px-5 py-4"><x-status-badge :value="$presence->statut" /></td><td class="max-w-xs truncate px-5 py-4 text-slate-500">{{ $presence->remarque ?: '—' }}</td></tr>
                @empty
                    <tr><td colspan="5"><x-empty-state message="Aucune présence enregistrée." /></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <x-pagination :paginator="$presences" />
    </div>
@endsection
