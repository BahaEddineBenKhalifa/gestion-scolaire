@extends('layouts.app')
@section('title', 'Paiements')
@section('content')
    <x-page-heading title="Paiements" description="Tous les paiements reçus : déclarations des parents à valider (avec leur justificatif) et encaissements au guichet." />
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
        <x-grid.toolbar placeholder="Élève, matricule ou mode…" :filters="$filtres ?? []" :total="$paiements->total()" />
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50/80 text-left text-[0.7rem] font-semibold uppercase tracking-wider text-slate-500"><tr><x-grid.th sort="eleve">Élève</x-grid.th><x-grid.th sort="date">Date</x-grid.th><x-grid.th sort="montant">Montant</x-grid.th><x-grid.th sort="mode">Mode</x-grid.th><x-grid.th sort="statut">Statut</x-grid.th><th class="px-5 py-3 text-right">Détail</th></tr></thead>
            <tbody class="divide-y divide-slate-100 [&>tr]:transition-colors [&>tr:hover]:bg-slate-50/70">
                @forelse($paiements as $paiement)
                    <tr><td class="px-5 py-3.5 font-medium text-slate-900">{{ $paiement->eleve?->prenom }} {{ $paiement->eleve?->nom }}</td><td class="px-5 py-3.5 text-slate-600">{{ $paiement->date_paiement->format('d/m/Y') }}</td><td class="px-5 py-3.5 font-medium text-slate-900">{{ number_format((float) $paiement->montant, 2, ',', ' ') }} DT</td><td class="px-5 py-3.5 text-slate-600">{{ $paiement->mode }}</td><td class="px-5 py-3.5"><x-status-badge :value="$paiement->statut" /></td><td class="whitespace-nowrap px-5 py-3 text-right space-x-1.5"><x-icon-button :href="route('scolarite.paiements.show', $paiement)" icon="eye" label="Consulter" tone="slate" /></td></tr>
                @empty
                    <tr><td colspan="6"><x-empty-state message="Aucun paiement à afficher." /></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <x-pagination :paginator="$paiements" />
    </div>
@endsection
