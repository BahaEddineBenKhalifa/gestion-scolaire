@extends('layouts.app')
@section('title', 'Mes paiements')
@section('content')
    <x-page-heading title="Mes paiements" description="Consultez les déclarations de règlement de vos enfants." :action-url="route('parent.paiements.create')" action-label="Déclarer un paiement" />
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">Élève</th><th class="px-5 py-3">Date</th><th class="px-5 py-3">Montant</th><th class="px-5 py-3">Mode</th><th class="px-5 py-3">Statut</th><th class="px-5 py-3 text-right">Détail</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($paiements as $paiement)
                    <tr><td class="px-5 py-4 font-medium">{{ $paiement->eleve?->prenom }} {{ $paiement->eleve?->nom }}</td><td class="px-5 py-4 text-slate-600">{{ $paiement->date_paiement->format('d/m/Y') }}</td><td class="px-5 py-4 font-semibold">{{ number_format((float) $paiement->montant, 2, ',', ' ') }} DT</td><td class="px-5 py-4 text-slate-600">{{ $paiement->mode }}</td><td class="px-5 py-4"><x-status-badge :value="$paiement->statut" /></td><td class="px-5 py-4 text-right"><a class="font-semibold text-indigo-700" href="{{ route('parent.paiements.show', $paiement) }}">Consulter →</a></td></tr>
                @empty
                    <tr><td colspan="6"><x-empty-state message="Aucun paiement déclaré." /></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <x-pagination :paginator="$paiements" />
    </div>
@endsection
