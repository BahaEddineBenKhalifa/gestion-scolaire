@extends('layouts.app')
@section('title', 'Affectations')
@section('content')
    <x-page-heading title="Affectations pédagogiques" description="Associez un maître, une classe et une matière." :action-url="route('admin.enseignements.create')" action-label="Créer une affectation" />
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">Enseignant</th><th class="px-5 py-3">Classe</th><th class="px-5 py-3">Matière</th><th class="px-5 py-3 text-right">Actions</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($enseignements as $enseignement)
                    <tr><td class="px-5 py-4 font-medium text-slate-900">{{ $enseignement->maitre?->name ?? '—' }}</td><td class="px-5 py-4 text-slate-600">{{ $enseignement->classe?->nom ?? '—' }}</td><td class="px-5 py-4 text-slate-600">{{ $enseignement->matiere?->nom ?? '—' }}</td><td class="whitespace-nowrap px-5 py-4 text-right"><a class="font-semibold text-indigo-700" href="{{ route('admin.enseignements.edit', $enseignement) }}">Modifier</a><form class="ml-3 inline" method="POST" action="{{ route('admin.enseignements.destroy', $enseignement) }}" onsubmit="return confirm('Supprimer cette affectation ?')">@csrf @method('DELETE')<button class="font-semibold text-rose-700">Supprimer</button></form></td></tr>
                @empty
                    <tr><td colspan="4"><x-empty-state message="Aucune affectation créée." /></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <x-pagination :paginator="$enseignements" />
    </div>
@endsection
