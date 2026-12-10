@extends('layouts.app')
@section('title', 'Emplois du temps')
@section('content')
    <x-page-heading title="Emplois du temps" description="Séances planifiées par classe, matière et enseignant." :action-url="route('scolarite.emplois-du-temps.create')" action-label="Ajouter une séance" />
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">Jour</th><th class="px-5 py-3">Horaire</th><th class="px-5 py-3">Classe</th><th class="px-5 py-3">Matière / maître</th><th class="px-5 py-3">Salle</th><th class="px-5 py-3 text-right">Actions</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($emploisDuTemps as $emploi)
                    <tr><td class="px-5 py-4 font-medium capitalize text-slate-900">{{ $emploi->jour_semaine }}</td><td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ substr($emploi->heure_debut, 0, 5) }} – {{ substr($emploi->heure_fin, 0, 5) }}</td><td class="px-5 py-4 text-slate-600">{{ $emploi->enseignement?->classe?->nom }}</td><td class="px-5 py-4 text-slate-600">{{ $emploi->enseignement?->matiere?->nom }}<span class="block text-xs text-slate-400">{{ $emploi->enseignement?->maitre?->name }}</span></td><td class="px-5 py-4 text-slate-600">{{ $emploi->salle ?: '—' }}</td><td class="whitespace-nowrap px-5 py-4 text-right"><a class="font-semibold text-indigo-700" href="{{ route('scolarite.emplois-du-temps.edit', $emploi) }}">Modifier</a><form class="ml-3 inline" method="POST" action="{{ route('scolarite.emplois-du-temps.destroy', $emploi) }}" onsubmit="return confirm('Supprimer cette séance ?')">@csrf @method('DELETE')<button class="font-semibold text-rose-700">Supprimer</button></form></td></tr>
                @empty
                    <tr><td colspan="6"><x-empty-state message="Aucune séance planifiée." /></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <x-pagination :paginator="$emploisDuTemps" />
    </div>
@endsection
