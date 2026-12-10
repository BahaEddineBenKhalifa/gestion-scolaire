@extends('layouts.app')
@section('title', 'Années scolaires')
@section('content')
    <x-page-heading title="Années scolaires" description="Définissez les périodes de référence de l’établissement." :action-url="route('admin.annees-scolaires.create')" action-label="Ajouter une année" />
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">Libellé</th><th class="px-5 py-3">Début</th><th class="px-5 py-3">Fin</th><th class="px-5 py-3">État</th><th class="px-5 py-3 text-right">Actions</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($anneesScolaires as $annee)
                    <tr><td class="px-5 py-4 font-medium text-slate-900">{{ $annee->libelle }}</td><td class="px-5 py-4 text-slate-600">{{ $annee->date_debut->format('d/m/Y') }}</td><td class="px-5 py-4 text-slate-600">{{ $annee->date_fin->format('d/m/Y') }}</td><td class="px-5 py-4"><x-status-badge :value="$annee->est_active ? 'active' : 'inactive'" /></td><td class="whitespace-nowrap px-5 py-4 text-right"><a class="font-semibold text-indigo-700" href="{{ route('admin.annees-scolaires.edit', $annee) }}">Modifier</a><form class="ml-3 inline" method="POST" action="{{ route('admin.annees-scolaires.destroy', $annee) }}" onsubmit="return confirm('Supprimer cette année scolaire ?')">@csrf @method('DELETE')<button class="font-semibold text-rose-700">Supprimer</button></form></td></tr>
                @empty
                    <tr><td colspan="5"><x-empty-state message="Aucune année scolaire enregistrée." /></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <x-pagination :paginator="$anneesScolaires" />
    </div>
@endsection
