@extends('layouts.app')

@section('title', 'Utilisateurs')

@section('content')
    <x-page-heading title="Utilisateurs" description="Comptes et rôles de l’établissement." :action-url="route('admin.utilisateurs.create')" action-label="Créer un compte" />
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr><th class="px-5 py-3">Nom</th><th class="px-5 py-3">Courriel</th><th class="px-5 py-3">Rôle</th><th class="px-5 py-3">Statut</th><th class="px-5 py-3 text-right">Actions</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($utilisateurs as $utilisateur)
                        <tr>
                            <td class="whitespace-nowrap px-5 py-4 font-medium text-slate-900">{{ $utilisateur->name }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $utilisateur->email }}</td>
                            <td class="px-5 py-4 capitalize text-slate-600">{{ str_replace('_', ' ', $utilisateur->role) }}</td>
                            <td class="px-5 py-4"><x-status-badge :value="$utilisateur->is_active ? 'active' : 'inactive'" /></td>
                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <a class="font-semibold text-indigo-700 hover:text-indigo-900" href="{{ route('admin.utilisateurs.edit', $utilisateur) }}">Modifier</a>
                                <form class="ml-3 inline" method="POST" action="{{ route('admin.utilisateurs.destroy', $utilisateur) }}" onsubmit="return confirm('Supprimer ce compte ?')">
                                    @csrf @method('DELETE')
                                    <button class="font-semibold text-rose-700 hover:text-rose-900">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><x-empty-state message="Aucun compte utilisateur." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$utilisateurs" />
    </div>
@endsection
