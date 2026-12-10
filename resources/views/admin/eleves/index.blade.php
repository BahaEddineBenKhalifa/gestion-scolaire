@extends('layouts.app')
@section('title', 'Élèves')
@section('content')
    <x-page-heading title="Élèves" description="Dossiers, classes et état d’inscription." :action-url="route('admin.eleves.create')" action-label="Ajouter un élève" />
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">Matricule</th><th class="px-5 py-3">Élève</th><th class="px-5 py-3">Classe</th><th class="px-5 py-3">Statut</th><th class="px-5 py-3 text-right">Actions</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($eleves as $eleve)
                    <tr><td class="px-5 py-4 font-mono text-slate-600">{{ $eleve->matricule }}</td><td class="px-5 py-4 font-medium text-slate-900">{{ $eleve->prenom }} {{ $eleve->nom }}</td><td class="px-5 py-4 text-slate-600">{{ $eleve->classe?->nom ?? '—' }}</td><td class="px-5 py-4"><x-status-badge :value="$eleve->is_active ? 'active' : 'inactive'" /></td><td class="whitespace-nowrap px-5 py-4 text-right"><a class="font-semibold text-indigo-700" href="{{ route('admin.eleves.edit', $eleve) }}">Modifier</a><form class="ml-3 inline" method="POST" action="{{ route('admin.eleves.destroy', $eleve) }}" onsubmit="return confirm('Supprimer ce dossier élève ?')">@csrf @method('DELETE')<button class="font-semibold text-rose-700">Supprimer</button></form></td></tr>
                @empty
                    <tr><td colspan="5"><x-empty-state message="Aucun élève enregistré." /></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <x-pagination :paginator="$eleves" />
    </div>
@endsection
