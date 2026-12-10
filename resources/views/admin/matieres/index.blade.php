@extends('layouts.app')
@section('title', 'Matières')
@section('content')
    <x-page-heading title="Matières" description="Référentiel des matières enseignées." :action-url="route('admin.matieres.create')" action-label="Ajouter une matière" />
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">Code</th><th class="px-5 py-3">Matière</th><th class="px-5 py-3">Description</th><th class="px-5 py-3 text-right">Actions</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($matieres as $matiere)
                    <tr><td class="px-5 py-4 font-mono text-slate-600">{{ $matiere->code }}</td><td class="px-5 py-4 font-medium text-slate-900">{{ $matiere->nom }}</td><td class="max-w-lg truncate px-5 py-4 text-slate-600">{{ $matiere->description ?: '—' }}</td><td class="whitespace-nowrap px-5 py-4 text-right"><a class="font-semibold text-indigo-700" href="{{ route('admin.matieres.edit', $matiere) }}">Modifier</a><form class="ml-3 inline" method="POST" action="{{ route('admin.matieres.destroy', $matiere) }}" onsubmit="return confirm('Supprimer cette matière ?')">@csrf @method('DELETE')<button class="font-semibold text-rose-700">Supprimer</button></form></td></tr>
                @empty
                    <tr><td colspan="4"><x-empty-state message="Aucune matière enregistrée." /></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <x-pagination :paginator="$matieres" />
    </div>
@endsection
