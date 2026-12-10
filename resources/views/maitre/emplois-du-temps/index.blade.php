@extends('layouts.app')
@section('title', 'Mon planning')
@section('content')
    <x-page-heading title="Mon planning" description="Séances rattachées à vos enseignements." />
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">Jour</th><th class="px-5 py-3">Horaire</th><th class="px-5 py-3">Classe</th><th class="px-5 py-3">Matière</th><th class="px-5 py-3">Salle</th><th class="px-5 py-3 text-right">Appel</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($emploisDuTemps as $emploi)
                    <tr><td class="px-5 py-4 font-medium capitalize">{{ $emploi->jour_semaine }}</td><td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ substr($emploi->heure_debut, 0, 5) }} – {{ substr($emploi->heure_fin, 0, 5) }}</td><td class="px-5 py-4 text-slate-600">{{ $emploi->enseignement?->classe?->nom }}</td><td class="px-5 py-4 text-slate-600">{{ $emploi->enseignement?->matiere?->nom }}</td><td class="px-5 py-4 text-slate-600">{{ $emploi->salle ?: '—' }}</td><td class="px-5 py-4 text-right"><a class="font-semibold text-indigo-700" href="{{ route('maitre.presences.create', $emploi) }}">Faire l’appel →</a></td></tr>
                @empty
                    <tr><td colspan="6"><x-empty-state message="Aucune séance planifiée pour vos enseignements." /></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <x-pagination :paginator="$emploisDuTemps" />
    </div>
@endsection
