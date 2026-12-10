@extends('layouts.app')
@section('title', 'Détail du paiement')
@section('content')
    <x-page-heading title="Détail du paiement" />
    <div class="max-w-3xl rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card">
        <dl class="grid gap-5 sm:grid-cols-2">
            <div><dt class="text-sm text-slate-500">Élève</dt><dd class="mt-1 font-semibold">{{ $paiement->eleve?->prenom }} {{ $paiement->eleve?->nom }}</dd></div>
            <div><dt class="text-sm text-slate-500">Montant</dt><dd class="mt-1 font-semibold">{{ number_format((float) $paiement->montant, 2, ',', ' ') }} DT</dd></div>
            <div><dt class="text-sm text-slate-500">Date</dt><dd class="mt-1">{{ $paiement->date_paiement->format('d/m/Y') }}</dd></div>
            <div><dt class="text-sm text-slate-500">Mode</dt><dd class="mt-1">{{ $paiement->mode }}</dd></div>
            <div><dt class="text-sm text-slate-500">Échéance</dt><dd class="mt-1">{{ $paiement->echeancier?->date_echeance?->format('d/m/Y') ?? 'Non précisée' }}</dd></div>
            <div><dt class="text-sm text-slate-500">Statut</dt><dd class="mt-1"><x-status-badge :value="$paiement->statut" /></dd></div>
        </dl>
        <p class="mt-6 rounded-lg bg-slate-50 p-4 text-sm text-slate-600">Le justificatif transmis est conservé dans l’espace privé de l’application. La scolarité mettra à jour le statut après vérification.</p>
        <a href="{{ route('parent.paiements.index') }}" class="mt-5 inline-flex font-semibold text-indigo-700">← Retour aux paiements</a>
    </div>
@endsection
