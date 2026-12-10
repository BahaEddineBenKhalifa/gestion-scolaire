@extends('layouts.app')
@section('title', 'Mon planning')
@section('content')
    <x-page-heading title="Mon planning" description="Séances rattachées à vos enseignements." />
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
        <x-grid.toolbar placeholder="Classe, matière ou salle…" :filters="$filtres ?? []" :total="$emploisDuTemps->total()" />
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50/80 text-left text-[0.7rem] font-semibold uppercase tracking-wider text-slate-500"><tr><x-grid.th sort="jour">Jour</x-grid.th><x-grid.th sort="horaire">Horaire</x-grid.th><th class="px-5 py-3">Classe</th><th class="px-5 py-3">Matière</th><x-grid.th sort="salle">Salle</x-grid.th><th class="px-5 py-3 text-right">Appel</th></tr></thead>
            <tbody class="divide-y divide-slate-100 [&>tr]:transition-colors [&>tr:hover]:bg-slate-50/70">
                @forelse($emploisDuTemps as $emploi)
                    <tr><td class="px-5 py-3.5 font-medium capitalize">{{ $emploi->jour_semaine }}</td><td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ substr($emploi->heure_debut, 0, 5) }} – {{ substr($emploi->heure_fin, 0, 5) }}</td><td class="px-5 py-3.5 text-slate-600">{{ $emploi->enseignement?->classe?->nom }}</td><td class="px-5 py-3.5 text-slate-600">{{ $emploi->enseignement?->matiere?->nom }}</td><td class="px-5 py-3.5 text-slate-600">{{ $emploi->salle ?: '—' }}</td><td class="px-5 py-3.5 text-right"><a href="{{ route('maitre.presences.create', $emploi) }}" data-modal data-modal-size="3xl" class="inline-flex items-center gap-1.5 rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100"><x-icon name="calendar-check" class="size-3.5" />Faire l’appel</a></td></tr>
                @empty
                    <tr><td colspan="6"><x-empty-state message="Aucune séance planifiée pour vos enseignements." /></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <x-pagination :paginator="$emploisDuTemps" />
    </div>
@endsection
