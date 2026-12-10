@extends('layouts.app')

@section('title', 'Utilisateurs')

@section('content')
    <x-page-heading title="Utilisateurs" description="Comptes et rôles de l’établissement." :action-url="route('admin.utilisateurs.create')" action-label="Créer un compte" />
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
        <x-grid.toolbar placeholder="Nom ou courriel…" :filters="$filtres ?? []" :total="$utilisateurs->total()" />
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/80 text-left text-[0.7rem] font-semibold uppercase tracking-wider text-slate-500">
                    <tr><x-grid.th sort="nom">Nom</x-grid.th><x-grid.th sort="email">Courriel</x-grid.th><x-grid.th sort="role">Rôle</x-grid.th><x-grid.th sort="statut">Statut</x-grid.th><th class="px-5 py-3 text-right">Actions</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100 [&>tr]:transition-colors [&>tr:hover]:bg-slate-50/70">
                    @forelse($utilisateurs as $utilisateur)
                        <tr>
                            <td class="whitespace-nowrap px-5 py-3.5 font-medium text-slate-900">{{ $utilisateur->name }}</td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $utilisateur->email }}</td>
                            <td class="px-5 py-3.5 capitalize text-slate-600">{{ str_replace('_', ' ', $utilisateur->role) }}</td>
                            <td class="px-5 py-3.5"><x-status-badge :value="$utilisateur->is_active ? 'active' : 'inactive'" /></td>
                            <td class="whitespace-nowrap px-5 py-3 text-right space-x-1.5">
                                <x-icon-button :href="route('admin.utilisateurs.edit', $utilisateur)" icon="edit" label="Modifier" modal />
                                <x-delete-button :action="route('admin.utilisateurs.destroy', $utilisateur)" confirm="Supprimer ce compte ?" />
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
