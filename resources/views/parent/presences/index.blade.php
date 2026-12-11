@extends('layouts.app')
@section('title', 'Présences')
@section('content')
    <x-page-heading title="Présences" description="Présences, absences et retards relevés par les enseignants à chaque séance." />
    <div class="mb-6 grid gap-4 sm:grid-cols-3">
        @foreach([['present', 'Présent', 'bg-emerald-500'], ['absent', 'Absences', 'bg-rose-500'], ['retard', 'Retards', 'bg-amber-500']] as [$statut, $libelle, $point])
            <div class="flex items-center gap-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-card">
                <span class="size-3 rounded-full {{ $point }}"></span>
                <div><p class="text-2xl font-bold text-slate-900">{{ (int) ($bilan[$statut] ?? 0) }}</p><p class="text-sm text-slate-500">{{ $statut === 'present' ? 'Séances présentes' : $libelle }}</p></div>
            </div>
        @endforeach
    </div>
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
        <x-grid.toolbar :filters="$filtres ?? []" :total="$presences->total()" />
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50/80 text-left text-[0.7rem] font-semibold uppercase tracking-wider text-slate-500"><tr><x-grid.th sort="date">Date</x-grid.th>@unless($unSeulEnfant)<th class="px-5 py-3">Enfant</th>@endunless<th class="px-5 py-3">Séance</th><x-grid.th sort="statut">Statut</x-grid.th><th class="px-5 py-3">Remarque</th></tr></thead>
            <tbody class="divide-y divide-slate-100 [&>tr]:transition-colors [&>tr:hover]:bg-slate-50/70">
                @forelse($presences as $presence)
                    @php($seance = $presence->emploiDuTemps)
                    <tr>
                        <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $presence->date_seance->translatedFormat('D j M Y') }}</td>
                        @unless($unSeulEnfant)<td class="px-5 py-3.5 font-medium text-slate-900">{{ $presence->eleve?->prenom }} {{ $presence->eleve?->nom }}</td>@endunless
                        <td class="px-5 py-3.5 text-slate-600"><span class="font-medium text-slate-800">{{ $seance?->enseignement?->matiere?->nom }}</span>@if($seance)<span class="block text-xs text-slate-400">{{ substr($seance->heure_debut, 0, 5) }} – {{ substr($seance->heure_fin, 0, 5) }}</span>@endif</td>
                        <td class="px-5 py-3.5"><x-status-badge :value="$presence->statut" /></td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $presence->remarque ?: '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5"><x-empty-state message="Aucune présence relevée pour le moment." /></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <x-pagination :paginator="$presences" />
    </div>
@endsection
