@extends('layouts.app')
@section('title', 'Classes')
@section('content')
    <x-page-heading title="Classes" description="Groupes pédagogiques et capacité d’accueil." :action-url="route('admin.classes.create')" action-label="Ajouter une classe" />
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">Classe</th><th class="px-5 py-3">Niveau</th><th class="px-5 py-3">Section</th><th class="px-5 py-3">Année scolaire</th><th class="px-5 py-3">Capacité</th><th class="px-5 py-3 text-right">Actions</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($classes as $classe)
                        <tr>
                            <td class="px-5 py-4 font-medium text-slate-900">{{ $classe->nom }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $classe->niveau }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $classe->section ?: '—' }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $classe->anneeScolaire?->libelle ?? '—' }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $classe->capacite ?? '—' }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <a class="font-semibold text-indigo-700" href="{{ route('admin.classes.edit', $classe) }}">Modifier</a>
                                <form class="ml-3 inline" method="POST" action="{{ route('admin.classes.destroy', $classe) }}" onsubmit="return confirm('Supprimer cette classe ?')">@csrf @method('DELETE')<button class="font-semibold text-rose-700">Supprimer</button></form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-empty-state message="Aucune classe enregistrée." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$classes" />
    </div>
@endsection
